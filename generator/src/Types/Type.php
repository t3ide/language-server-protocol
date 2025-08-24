<?php

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocolGenerator\Types;

readonly class Type
{
    public function __construct(
        protected string $phpType,
        protected ?string $phpDocType = null,
        protected ?string $constructorCode = null,
        protected bool $isPromotedProperty = true,
    ) {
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
