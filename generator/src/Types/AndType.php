<?php

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocolGenerator\Types;

readonly class AndType extends Type
{
    /**
     * @param Type[] $types
     */
    public function __construct(
        private array $types,
        ?string $constructorCode = null,
        bool $isPromotedProperty = true,
    ) {
        parent::__construct(
            implode('&', array_map(fn(Type $item) => $item->getPhpType(), $this->types)),
            implode('&', array_map(fn(Type $item) => $item->getPhpDocTypeOrPhpType(), $this->types)),
            $constructorCode,
            $isPromotedProperty
        );
    }

    /**
     * @return Type[]
     */
    public function getTypes(): array
    {
        return $this->types;
    }
}
