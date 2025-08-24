<?php

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocolGenerator\Generator;

use Nette\PhpGenerator\PhpFile;
use T3IDE\LanguageServerProtocolGenerator\Dto\LspEnumeration;
use T3IDE\LanguageServerProtocolGenerator\GeneratorConfig;
use T3IDE\LanguageServerProtocolGenerator\Types\TypeFactory;

class EnumGenerator
{
    private TypeFactory $typeFactory;

    public function __construct()
    {
        $this->typeFactory = new TypeFactory();
        if (!file_exists(GeneratorConfig::PATH_ENUMERATIONS)) {
            mkdir(GeneratorConfig::PATH_ENUMERATIONS, 0o777, true);
        }
    }

    /**
     * @param array<string,mixed> $json
     */
    public function load(array $json): void
    {
        foreach ($json['enumerations'] as $enumeration) {
            GeneratorConfig::addEnumeration($enumeration['name'], new LspEnumeration(...$enumeration));
        }
    }

    public function writeContentToFile(LspEnumeration $enumeration): void
    {
        file_put_contents(
            rtrim(GeneratorConfig::PATH_ENUMERATIONS, '/') . '/' . $enumeration->name . '.php',
            $this->generate($enumeration)
        );
    }

    public function generate(LspEnumeration $enumeration): string
    {
        $file = new PhpFile();
        $file->addComment(GeneratorConfig::AUTO_GENERATED_COMMENT);
        $file->setStrictTypes();

        $namespace = $file->addNamespace(GeneratorConfig::NAMESPACE_ENUMERATIONS);
        $enum = $namespace->addEnum($enumeration->name);
        $enumType = $this->typeFactory->mapType($enumeration->type)->getPhpType();
        $enum->setType($enumType);

        if ($enumeration->documentation) {
            $enum->addComment($enumeration->documentation);
        }
        if ($enumeration->since && !str_contains($enumeration->documentation ?? '', '@since ' . $enumeration->since)) {
            $enum->addComment('@since ' . $enumeration->since);
        }

        // We could check if any of the values contains reserved words
        // But this could change the names in the future, if "invalid" new items are added
        // We could change only the "invalid" names, but I think it's prettier, if they all
        // have the same prefix.
        // So to have some kind of stable interface, we add the prefix to all items.
        $prefix = $this->getLastWordFromUpperCamel($enumeration->name);

        $handled = [];
        foreach ($enumeration->values as $value) {
            $enumValue = $enumType === 'int' ? (int)$value->value : $value->value;
            if (in_array($enumValue, $handled)) {
                continue;
            }
            $handled[] = $enumValue;
            $case = $enum->addCase($prefix . ucfirst($value->name), $enumValue);
            if ($value->documentation) {
                $case->addComment($value->documentation);
            }
            if ($value->since && !str_contains($value->documentation ?? '', '@since ' . $value->since)) {
                $case->addComment('@since ' . $value->since);
            }
        }

        return (string)$file;
    }

    public function getLastWordFromUpperCamel(string $name): string
    {
        $ret = $name;
        if (preg_match_all('/[A-Z][a-z0-9]*/', $name, $matches)) {
            $ret = end($matches[0]) ?: $ret;
        }
        // naive check if it's plural and make it singular
        return str_ends_with($ret, 's') ? substr($ret, 0, -1) : $ret;
    }
}
