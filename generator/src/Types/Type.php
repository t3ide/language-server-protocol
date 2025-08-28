<?php

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocolGenerator\Types;

readonly class Type
{
    protected string $phpType;
    protected ?string $phpDocType;

    public function __construct(
        string $phpType,
        ?string $phpDocType = null,
        protected ?string $constructorCode = null,
        protected bool $isPromotedProperty = true,
    ) {
        $this->phpType = implode('|', array_unique(explode('|', $phpType)));
        $this->phpDocType = implode('|', array_unique(explode('|', $phpDocType ?? $phpType)));
    }

    public function getPhpType(): string
    {
        return $this->phpType;
    }

    public function getPhpDocType(): ?string
    {
        return $this->phpDocType;
    }

    public function getPhpDocTypeOrPhpType(): string
    {
        return $this->phpDocType ?? $this->phpType;
    }

    public function getConstructorCode(): ?string
    {
        return $this->constructorCode;
    }

    public function isPromotedProperty(): bool
    {
        return $this->isPromotedProperty;
    }
}
