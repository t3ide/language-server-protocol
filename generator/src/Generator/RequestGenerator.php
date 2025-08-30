<?php

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocolGenerator\Generator;

use Nette\PhpGenerator\Literal;
use T3IDE\LanguageServerProtocol\MessageDirection;
use T3IDE\LanguageServerProtocolGenerator\Dto\LspRequest;
use T3IDE\LanguageServerProtocolGenerator\GeneratorConfig;

/**
 * @extends AbstractRequestGenerator<LspRequest>
 */
class RequestGenerator extends AbstractRequestGenerator
{
    protected const PATH = GeneratorConfig::PATH_PROTOCOL . 'Request';
    protected const CLASS_NAME_PREFIX = 'Request';
    protected const CLASS_NAMESPACE = GeneratorConfig::NAMESPACE_REQUESTS;
    protected const JSON_NAME = 'requests';
    protected $jsonClass = LspRequest::class;

    protected function requestToArray($request): array
    {
        return [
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
        ];
    }
}
