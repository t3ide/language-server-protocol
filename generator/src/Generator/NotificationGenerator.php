<?php

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocolGenerator\Generator;

use Nette\PhpGenerator\Literal;
use T3IDE\LanguageServerProtocol\MessageDirection;
use T3IDE\LanguageServerProtocolGenerator\Dto\LspNotification;
use T3IDE\LanguageServerProtocolGenerator\GeneratorConfig;

/**
 * @extends AbstractRequestGenerator<LspNotification>
 */
class NotificationGenerator extends AbstractRequestGenerator
{
    protected const PATH = GeneratorConfig::PATH_PROTOCOL . 'Notification';
    protected const CLASS_NAME_PREFIX = 'Notification';
    protected const CLASS_NAMESPACE = GeneratorConfig::NAMESPACE_NOTIFICATIONS;
    protected const JSON_NAME = 'notifications';
    protected $jsonClass = LspNotification::class;

    protected function requestToArray($request): array
    {
        return [
            'method' => $request->method,
            'typeName' => $request->typeName,
            'messageDirection' => $request->messageDirection ? new Literal(
                '\\' . MessageDirection::class . '::' . ucfirst($request->messageDirection)
            ) : null,
            'params' => $this->lspTypeToPhpTypeOrNull($request->params),
            'clientCapability' => $request->clientCapability,
            'serverCapability' => $request->serverCapability,
            'registrationOptions' => $this->lspTypeToPhpTypeOrNull($request->registrationOptions),
            'registrationMethod' => $request->registrationMethod,
        ];
    }
}
