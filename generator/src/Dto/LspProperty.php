<?php

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocolGenerator\Dto;

class LspProperty
{
    public readonly LspType $type;

    /**
     * @param array<string,mixed> $type
     * @param string[] $sinceTags
     */
    public function __construct(
        public readonly string $name,
        array $type,
        public readonly ?string $documentation = null,
        public readonly bool $optional = false,
        public readonly ?string $since = null,
        public readonly bool $proposed = false,
        public readonly ?string $deprecated = null,
        public readonly ?array $sinceTags = null
    ) {
        $this->type = new LspType(...$type);
    }
}
