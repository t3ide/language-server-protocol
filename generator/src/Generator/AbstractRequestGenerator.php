<?php

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocolGenerator\Generator;

use Nette\PhpGenerator\Literal;
use Nette\PhpGenerator\PhpFile;
use T3IDE\LanguageServerProtocolGenerator\Dto\LspNotification;
use T3IDE\LanguageServerProtocolGenerator\Dto\LspRequest;
use T3IDE\LanguageServerProtocolGenerator\GeneratorConfig;
use T3IDE\LanguageServerProtocolGenerator\Types\LspTypeHelperTrait;
use T3IDE\LanguageServerProtocolGenerator\Types\TypeFactory;

/**
 * @template T of LspRequest|LspNotification
 */
abstract class AbstractRequestGenerator implements GeneratorInterface
{
    use LspTypeHelperTrait;

    protected const PATH = self::PATH;
    protected const CLASS_NAMESPACE = self::CLASS_NAMESPACE;
    protected const CLASS_NAME_PREFIX = self::CLASS_NAME_PREFIX;
    protected const JSON_NAME = self::JSON_NAME;

    /**
     * @var ?class-string<T>
     */
    protected $jsonClass;

    /**
     * @var T[]
     */
    private array $requests = [];

    protected readonly string $methodsClass;
    protected readonly string $definitionsClass;

    public function __construct()
    {
        $this->typeFactory = new TypeFactory();
        if (!file_exists(static::PATH)) {
            mkdir(static::PATH, 0o777, true);
        }
        $this->methodsClass = static::CLASS_NAME_PREFIX . 'Methods';
        $this->definitionsClass = static::CLASS_NAME_PREFIX . 'Definitions';
    }

    /**
     * @param array<string,mixed> $json
     */
    public function load(array $json): void
    {
        if (!$this->jsonClass || !class_exists($this->jsonClass)) {
            throw new \RuntimeException('JSON_CLASS ' . $this->jsonClass . ' is not set or not found');
        }
        $jsonClass = $this->jsonClass;
        foreach ($json[static::JSON_NAME] as $request) {
            $lspRequest = new $jsonClass(...$request);
            $this->requests[$lspRequest->method] = $lspRequest;
        }

        uksort($this->requests, function (string $a, string $b) {
            $countA = min(1, substr_count($a, '/'));
            $countB = min(1, substr_count($b, '/'));
            if ($countA !== $countB) {
                return $countA - $countB;
            }
            return strcmp($a, $b);
        });
    }

    public function writeContentToFiles(): void
    {
        $this->writeRequestMethods();
        $this->writeRequestDefinitions();
    }

    private function writeRequestDefinitions(): void
    {
        $file = new PhpFile();
        $file->addComment(GeneratorConfig::AUTO_GENERATED_COMMENT);
        $file->setStrictTypes();

        $namespace = $file->addNamespace(static::CLASS_NAMESPACE);
        $class = $namespace->addClass($this->definitionsClass);

        $requestsMapping = $class
            ->addConstant('REQUESTS_MAPPING', '')
            ->addComment('Maps request methods to class constants')
        ;

        $requests = [];

        foreach ($this->requests as $request) {
            $requestConstant = $this->getRequestConstant($request);
            $requests[] = new Literal($this->methodsClass . '::' . $requestConstant . ' => static::' . $requestConstant);
            $constant = $class->addConstant($requestConstant, array_filter($this->requestToArray($request)));
            $constant->addComment(sprintf('Request "%s"' . PHP_EOL, $request->method));
            GeneratorConfig::addDocumentation($constant, $request);
        }
        $requestsMapping->setValue($requests);

        $this->writeFile($file);
    }

    private function writeRequestMethods(): void
    {
        $file = new PhpFile();
        $file->addComment(GeneratorConfig::AUTO_GENERATED_COMMENT);
        $file->setStrictTypes();

        $namespace = $file->addNamespace(static::CLASS_NAMESPACE);
        $class = $namespace->addClass($this->methodsClass);

        foreach ($this->requests as $request) {
            $requestConstant = $this->getRequestConstant($request);
            $constant = $class->addConstant($requestConstant, $request->method);
            $constant->addComment(sprintf('%s "%s"' . PHP_EOL, $request->typeName, $request->method));
            GeneratorConfig::addDocumentation($constant, $request);
        }

        $this->writeFile($file);
    }

    protected function writeFile(PhpFile $file): void
    {
        $classes = $file->getClasses();
        if (count($classes) > 1) {
            throw new \RuntimeException('File contains more than one class');
        }
        $class = $classes[array_key_first($classes)];
        file_put_contents(
            rtrim(static::PATH, '/') . '/' . $class->getName() . '.php',
            (string)$file
        );
    }

    /**
     * @param T $request
     */
    private function getRequestConstant($request): string
    {
        return strtoupper(GeneratorConfig::camelCaseToLowerCaseUnderscored($request->typeName));
    }

    /**
     * @param T $request
     *
     * @return array<string,mixed>
     */
    abstract protected function requestToArray($request): array;
}
