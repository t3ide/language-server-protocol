<?php

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocolGenerator\Dto;

class LspEnumeration
{
    public readonly LspType $type;

    /**
     * @var LspEnumerationValue[]
     */
    public readonly array $values;

    /**
     * @param array<string,mixed> $type
     * @param list<array<string,mixed>> $values
     */
    public function __construct(
        public readonly string $name,
        array $type,
        ?array $values = null,
        public readonly ?string $documentation = null,
        public readonly ?string $since = null,
        public readonly bool $proposed = false,
        public readonly bool $supportsCustomValues = false,
    ) {
        $this->type = new LspType(...$type);
        $this->values = $values !== null ? array_map(fn($value) => new LspEnumerationValue(...$value), $values) : [];
    }
}
