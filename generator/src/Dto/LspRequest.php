<?php

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocolGenerator\Dto;

class LspRequest
{
    public readonly LspType $result;
    public readonly ?LspType $partialResult;
    public readonly ?LspType $params;
    public readonly ?LspType $registrationOptions;
    public readonly ?LspType $errorData;

    /**
     * @param array<string,mixed> $result
     * @param array<string,mixed> $partialResult
     * @param array<string,mixed> $params
     * @param array<string,mixed> $registrationOptions
     * @param array<string,mixed> $errorData
     */
    public function __construct(
        public readonly string $method,
        public readonly string $typeName,
        public readonly string $messageDirection,
        array $result,
        public readonly ?string $registrationMethod = null,
        public readonly ?string $clientCapability = null,
        public readonly ?string $serverCapability = null,
        ?array $partialResult = null,
        ?array $params = null,
        ?array $registrationOptions = null,
        ?array $errorData = null,
        public readonly ?string $documentation = null,
        public readonly ?string $since = null,
        public readonly bool $proposed = false,
    ) {
        $this->result = new LspType(...$result);
        $this->partialResult = $partialResult ? new LspType(...$partialResult) : null;
        $this->params = $params ? new LspType(...$params) : null;
        $this->registrationOptions = $registrationOptions ? new LspType(...$registrationOptions) : null;
        $this->errorData = $errorData ? new LspType(...$errorData) : null;
    }
}
