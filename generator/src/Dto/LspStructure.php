<?php

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocolGenerator\Dto;

class LspStructure
{
    /**
     * @var LspProperty[]
     */
    public readonly array $properties;

    /**
     * @var LspType[]
     */
    public readonly array $extends;

    /**
     * @var LspType[]
     */
    public readonly array $mixins;

    /**
     * @param list<array<string,mixed>> $properties
     * @param list<array<string,mixed>> $extends
     * @param list<array<string,mixed>> $mixins
     * @param string[] $sinceTags
     */
    public function __construct(
        public readonly string $name,
        ?array $properties = null,
        ?array $extends = null,
        ?array $mixins = null,
        public readonly ?string $documentation = null,
        public readonly ?string $since = null,
        public readonly bool $proposed = false,
        public readonly ?string $deprecated = null,
        public readonly ?array $sinceTags = null
    ) {
        $this->properties = $properties !== null ? array_map(fn($property) => new LspProperty(...$property), $properties) : [];
        $this->extends = $extends !== null ? array_map(fn($extend) => new LspType(...$extend), $extends) : [];
        $this->mixins = $mixins !== null ? array_map(fn($mixin) => new LspType(...$mixin), $mixins) : [];
    }
}
