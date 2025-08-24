<?php

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocolGenerator\Types;

readonly class ListType extends Type
{
    public function __construct(
        private Type $itemType,
        ?string $constructorCode = null,
        bool $isPromotedProperty = true,
    ) {
        parent::__construct(
            'array',
            'list<' . $itemType->getPhpDocTypeOrPhpType() . '>',
            $constructorCode,
            $isPromotedProperty
        );
    }

    public function getItemType(): Type
    {
        return $this->itemType;
    }
}
