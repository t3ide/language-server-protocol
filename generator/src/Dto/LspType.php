<?php

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocolGenerator\Dto;

class LspType
{
    public readonly ?LspType $element;

    /**
     * @var LspType[]
     */
    public readonly ?array $items;

    public readonly ?LspType $key;
    public readonly ?LspType $valueType;

    /**
     * @var LspProperty[]
     */
    public readonly ?array $valueProperties;

    public readonly ?string $valueLiteral;

    /**
     * @param array<string,mixed> $element
     * @param list<array<string,mixed>> $items
     * @param array<string,mixed> $key
     * @param array<string,mixed>|string|null $value
     */
    public function __construct(
        public readonly string $kind,
        public readonly ?string $name = null,
        ?array $element = null,
        ?array $items = null,
        ?array $key = null,
        array|string|null $value = null,
    ) {
        $this->element = $element !== null ? new self(...$element) : null;
        $this->items = $items !== null ? array_map(fn($item) => new LspType(...$item), $items) : null;
        $this->key = $key !== null ? new self(...$key) : null;
        if (is_array($value)) {
            if ($this->kind === 'literal' && isset($value['properties'])) {
                $this->valueProperties = array_map(fn($property) => new LspProperty(...$property), $value['properties']);
                $this->valueType = null;
                $this->valueLiteral = null;
            } else {
                $this->valueType = new self(...$value);
                $this->valueLiteral = null;
                $this->valueProperties = null;
            }
        } else {
            $this->valueLiteral = $value;
            $this->valueType = null;
            $this->valueProperties = null;
        }
    }
}
