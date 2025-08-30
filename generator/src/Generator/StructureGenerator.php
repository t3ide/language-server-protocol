<?php

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocolGenerator\Generator;

use Nette\PhpGenerator\ClassType;
use Nette\PhpGenerator\Literal;
use Nette\PhpGenerator\PhpFile;
use T3IDE\LanguageServerProtocol\Utility\Deserializer;
use T3IDE\LanguageServerProtocolGenerator\Dto\LspProperty;
use T3IDE\LanguageServerProtocolGenerator\Dto\LspStructure;
use T3IDE\LanguageServerProtocolGenerator\GeneratorConfig;
use T3IDE\LanguageServerProtocolGenerator\Types\EnumType;
use T3IDE\LanguageServerProtocolGenerator\Types\ListType;
use T3IDE\LanguageServerProtocolGenerator\Types\MapType;
use T3IDE\LanguageServerProtocolGenerator\Types\OrType;
use T3IDE\LanguageServerProtocolGenerator\Types\StructureType;
use T3IDE\LanguageServerProtocolGenerator\Types\Type;
use T3IDE\LanguageServerProtocolGenerator\Types\TypeFactory;

class StructureGenerator implements GeneratorInterface
{
    private const PATH = GeneratorConfig::PATH_PROTOCOL . 'Structure';
    private const BASE_TYPE = 'LspBaseStructure';

    /**
     * @var array<string,LspStructure>
     */
    private array $structures = [];
    private TypeFactory $typeFactory;

    public function __construct()
    {
        $this->typeFactory = new TypeFactory();
        if (!file_exists(self::PATH)) {
            mkdir(self::PATH, 0o777, true);
        }
    }

    /**
     * @param array<string,mixed> $json
     */
    public function load(array $json): void
    {
        foreach ($json['structures'] as $structure) {
            $struct = new LspStructure(...$structure);
            GeneratorConfig::addStructure($struct->name, $struct);
            $this->structures[$struct->name] = $struct;
        }
    }

    public function writeContentToFiles(): void
    {
        $this->writeLspBaseType();
        foreach ($this->structures as $structure) {
            if (str_starts_with($structure->name, '_')) {
                continue;
            }
            $this->writeContentToFile($structure);
        }
    }

    private function writeContentToFile(LspStructure $structure): void
    {
        file_put_contents(
            rtrim(self::PATH, '/') . '/' . $structure->name . '.php',
            $this->generate($structure)
        );
    }

    private function writeLspBaseType(): void
    {
        $file = new PhpFile();
        $file->addComment(GeneratorConfig::AUTO_GENERATED_COMMENT);
        $file->setStrictTypes();

        $namespace = $file->addNamespace(GeneratorConfig::NAMESPACE_STRUCTURES);
        $namespace->addClass(self::BASE_TYPE)
            ->addComment('Base type for all auto generated structures');

        file_put_contents(rtrim(self::PATH, '/') . '/' . self::BASE_TYPE . '.php', (string)$file);
    }

    private function generate(LspStructure $structure): string
    {
        $file = new PhpFile();
        $file->addComment(GeneratorConfig::AUTO_GENERATED_COMMENT);
        $file->setStrictTypes();

        $namespace = $file->addNamespace(GeneratorConfig::NAMESPACE_STRUCTURES);
        $class = $namespace->addClass($structure->name);

        GeneratorConfig::addDocumentation($class, $structure);

        // Not so clever inheritance
        // use first configured extending class as base class
        // if non, use self::BASE_TYPE
        $extendingClass = '\\' . GeneratorConfig::NAMESPACE_STRUCTURES . '\\' . self::BASE_TYPE;
        foreach ($structure->extends ?? [] as $extend) {
            if (
                $extend->name === null ||
                !isset($this->structures[$extend->name]) ||
                str_starts_with($extend->name, '_')
            ) {
                continue;
            }
            $extendingType = $this->typeFactory->mapType($extend);
            $extendingClass = $extendingType->getPhpType();
            break;
        }
        $class->setExtends($extendingClass);

        $properties = $structure->properties;

        foreach ($this->resolveBaseClasses($structure) as $name => $struct) {
            $properties = array_merge($properties, $struct->properties);
        }

        usort(
            $properties,
            fn(LspProperty $propertyA, LspProperty $propertyB) => $propertyA->optional - $propertyB->optional
        );

        $this->addConstructor($properties, $class);
        $this->addFromArray($properties, $class);
        $this->addPropertiesDefinition($properties, $class);

        return (string)$file;
    }

    /**
     * @param LspProperty[] $properties
     */
    private function addConstructor(array $properties, ClassType $class): void
    {
        $method = $class->addMethod('__construct');

        foreach ($properties as $property) {
            if ($class->hasProperty($property->name)) {
                continue;
            }
            $parameterType = $this->typeFactory->map($property);

            $classProperty = $class
                ->addProperty($property->name)
                ->setType($parameterType->getPhpType())
                ->setPublic()
                ->setNullable($property->optional)
            ;

            $parameter = $method
                ->addParameter($property->name)
                ->setType($parameterType->getPhpType());

            if ($parameterType->getConstructorCode()) {
                $method->addBody(sprintf($parameterType->getConstructorCode(), $property->name));
            } else {
                $method->addBody(sprintf(GeneratorConfig::CONSTRUCTOR_CODE, $property->name));
            }

            if ($property->optional) {
                $parameter
                    ->setNullable()
                    ->setDefaultValue(null);
            }
            $paramDocumentation = '';

            GeneratorConfig::addDocumentation($classProperty, $property);
            if ($parameterType->getPhpDocType()) {
                $comment = '@var ' . $parameterType->getPhpDocType();
                if ($property->optional) {
                    $comment .= '|null';
                }
                $classProperty->addComment($comment);
                $paramDocumentation = '@param ' . $parameterType->getPhpDocType() . ' $' . $property->name;
            }
            if ($property->documentation) {
                if (!$paramDocumentation) {
                    $paramDocumentation = '@param ' . $parameterType->getPhpDocTypeOrPhpType() . ' $' . $property->name;
                }
                $paramDocumentation .= ' ' . $property->documentation;
            }
            if ($paramDocumentation) {
                $method->addComment($paramDocumentation);
            }
        }
    }

    /**
     * @return array<string,LspStructure>
     */
    private function resolveBaseClasses(LspStructure $structure): array
    {
        $structures = [];
        foreach ([$structure->mixins, $structure->extends] as $array) {
            foreach ($array as $extend) {
                if (isset($structures[$extend->name]) || $extend->name === null) {
                    continue;
                }
                if (!($configuredStructure = GeneratorConfig::getStructure($extend->name))) {
                    continue;
                }
                $structures[$extend->name] = $configuredStructure;
                foreach ($this->resolveBaseClasses($configuredStructure) as $name => $struct) {
                    $structures[$name] = $struct;
                }
            }
        }
        return $structures;
    }

    /**
     * @param LspProperty[] $properties
     */
    private function addFromArray(array $properties, ClassType $class): void
    {
        $method = $class
            ->addMethod('fromArray')
            ->setPublic()
            ->setStatic()
            ->setReturnType('self')
        ;

        $method->addComment('@param array<string,mixed> $array');

        $method
            ->addParameter('array')
            ->setType('array');
        $method
            ->addParameter('allowUnknownKeys', false)
            ->setType('bool');

        $method->addBody('return \\' . Deserializer::class . '::fromArray(self::class, $array, $allowUnknownKeys);');
    }

    /**
     * @param LspProperty[] $properties
     */
    private function addPropertiesDefinition(array $properties, ClassType $class): void
    {
        $handled = [];
        $definition = [];
        foreach ($properties as $property) {
            if (in_array($property->name, $handled)) {
                continue;
            }
            $parameterType = $this->typeFactory->map($property);
            $handled[] = $property->name;

            $candidates = [];

            $candidateKey = Deserializer::PROPERTY_CANDIDATES;
            if ($parameterType instanceof EnumType) {
                $candidates = new Literal($parameterType->getPhpType() . '::class');
                $candidateKey = Deserializer::PROPERTY_ENUMERATION;
            } else {
                $candidates = $this->getPropertyCandidatesFromType($parameterType);
            }

            $definition[$property->name] = empty($candidates) ? (
                $property->optional ? [] : [
                    Deserializer::PROPERTY_REQUIRED => !$property->optional,
                ]
            ) : [
                $candidateKey => $candidates,
                Deserializer::PROPERTY_ITERABLE => $parameterType instanceof ListType || $parameterType instanceof MapType,
                Deserializer::PROPERTY_REQUIRED => !$property->optional,
            ];
        }
        $class->addConstant(Deserializer::PROPERTIES_DEFINITION, $definition);
    }

    /**
     * @return Literal[]
     */
    protected function getPropertyCandidatesFromType(Type $type): array
    {
        if ($type instanceof StructureType) {
            return [new Literal($type->getPhpType() . '::class')];
        }
        if ($type instanceof ListType) {
            return static::getPropertyCandidatesFromType($type->getItemType());
        }
        if ($type instanceof MapType) {
            return static::getPropertyCandidatesFromType($type->getValueType());
        }
        if ($type instanceof OrType) {
            $ret = [];
            foreach ($type->getTypes() as $internalType) {
                $candidates = $this->getPropertyCandidatesFromType($internalType);
                if (empty($candidates)) {
                    continue;
                }
                $ret = array_merge($ret, $candidates);
            }
            return $ret;
        }
        return [];
    }
}
