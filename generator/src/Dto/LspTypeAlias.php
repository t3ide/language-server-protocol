<?php

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocolGenerator\Dto;

use T3IDE\LanguageServerProtocolGenerator\Types\Type;

class LspTypeAlias
{
    public readonly LspType $type;

    private ?Type $typeAsType = null;

    /**
     * @var array<string,mixed>
     */
    private readonly array $original;

    /**
     * @param array<string,mixed> $type
     */
    public function __construct(
        public readonly string $name,
        array $type,
        public readonly ?string $documentation = null,
        public readonly ?string $since = null,
        public readonly ?string $deprecated = null,
    ) {
        $this->original = $type;
        $this->type = new LspType(...$type);
    }

    /**
     * @return array<string,mixed>
     */
    public function getOriginal(): array
    {
        return $this->original;
    }

    public function setType(Type $type): void
    {
        $this->typeAsType = $type;
    }

    public function getType(): ?Type
    {
        return $this->typeAsType;
    }
}
