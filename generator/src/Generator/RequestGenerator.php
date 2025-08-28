<?php

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocolGenerator\Generator;

use Nette\PhpGenerator\Literal;
use Nette\PhpGenerator\PhpFile;
use T3IDE\LanguageServerProtocol\MessageDirection;
use T3IDE\LanguageServerProtocolGenerator\Dto\LspRequest;
use T3IDE\LanguageServerProtocolGenerator\GeneratorConfig;
use T3IDE\LanguageServerProtocolGenerator\Types\LspTypeHelperTrait;
use T3IDE\LanguageServerProtocolGenerator\Types\TypeFactory;

class RequestGenerator implements GeneratorInterface
{
    use LspTypeHelperTrait;

    private const PATH = GeneratorConfig::PATH_PROTOCOL . 'Request';
    private const CLASS_NAME = 'RequestDefinitions';

    /**
     * @var LspRequest[]
     */
    private array $requests = [];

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
        foreach ($json['requests'] as $request) {
            $lspRequest = new LspRequest(...$request);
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
        $this->writeRequestDefinitions();
    }

    private function writeRequestDefinitions(): void
    {
        $file = new PhpFile();
        $file->addComment(GeneratorConfig::AUTO_GENERATED_COMMENT);
        $file->setStrictTypes();

        $namespace = $file->addNamespace(GeneratorConfig::NAMESPACE_REQUESTS);
        $class = $namespace->addClass(self::CLASS_NAME);

        $requestsMapping = $class
            ->addConstant('REQUESTS_MAPPING', '')
            ->addComment('Maps request methods to class constants')
        ;

        $typeNameMapping = $class
            ->addConstant('TYPENAMES_MAPPING', '')
            ->addComment('Maps request type names to class constants')
        ;

        $requests = [];
        $typeNames = [];

        foreach ($this->requests as $request) {
            $requestConstant = strtoupper(GeneratorConfig::camelCaseToLowerCaseUnderscored($request->typeName));
            $requests[$request->method] = $typeNames[$request->typeName] = new Literal('self::' . $requestConstant);
            $constant = $class->addConstant($requestConstant, array_filter([
                'method' => $request->method,
                'typeName' => $request->typeName,
                'clientCapability' => $request->clientCapability,
                'errorData' => $this->lspTypeToPhpTypeOrNull($request->errorData),
                'messageDirection' => $request->messageDirection ? new Literal(
                    '\\' . MessageDirection::class . '::' . ucfirst($request->messageDirection)
                ) : null,
                'partialResult' => $this->lspTypeToPhpTypeOrNull($request->partialResult),
                'registrationOptions' => $this->lspTypeToPhpTypeOrNull($request->registrationOptions),
                'registrationMethod' => $request->registrationMethod,
                'result' => $this->lspTypeToPhpTypeOrNull($request->result),
                'serverCapability' => $request->serverCapability,
                'params' => $this->lspTypeToPhpTypeOrNull($request->params),
            ]));
            $constant->addComment(sprintf('Request "%s"' . PHP_EOL, $request->method));
            GeneratorConfig::addDocumentation($constant, $request);
        }
        $requestsMapping->setValue($requests);
        $typeNameMapping->setValue($typeNames);

        file_put_contents(
            rtrim(self::PATH, '/') . '/' . self::CLASS_NAME . '.php',
            (string)$file
        );
    }
}
