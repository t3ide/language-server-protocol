<?php

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocolGenerator\Types;

readonly class MapType extends Type
{
    public function __construct(
        private Type $keyType,
        private Type $valueType,
        ?string $constructorCode = null,
        bool $isPromotedProperty = true,
    ) {
        parent::__construct(
            'array',
            'array<' . $keyType->getPhpDocTypeOrPhpType() . ',' . $valueType->getPhpDocTypeOrPhpType() . '>',
            $constructorCode,
            $isPromotedProperty
        );
    }

    public function getKeyType(): Type
    {
        return $this->keyType;
    }

    public function getValueType(): Type
    {
        return $this->valueType;
    }
}
