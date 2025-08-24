<?php

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocolGenerator\Dto;

class LspEnumerationValue
{
    public function __construct(
        public readonly string $name,
        public readonly int|string $value,
        public readonly ?string $documentation = null,
        public readonly ?string $since = null,
        public readonly bool $proposed = false,
    ) {
    }
}
