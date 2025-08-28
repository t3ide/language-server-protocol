<?php

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocolGenerator\Dto;

class LspNotification
{
    public readonly ?LspType $params;
    public readonly ?LspType $registrationOptions;

    /**
     * @param array<string,mixed> $params
     * @param array<string,mixed> $registrationOptions
     */
    public function __construct(
        public readonly string $method,
        public readonly string $typeName,
        public readonly string $messageDirection,
        public readonly ?string $registrationMethod = null,
        public readonly ?string $clientCapability = null,
        public readonly ?string $serverCapability = null,
        ?array $params = null,
        ?array $registrationOptions = null,
        public readonly ?string $documentation = null,
        public readonly ?string $since = null,
        public readonly bool $proposed = false,
    ) {
        $this->params = $params ? new LspType(...$params) : null;
        $this->registrationOptions = $registrationOptions ? new LspType(...$registrationOptions) : null;
    }
}
