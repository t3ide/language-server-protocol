<?php

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocolGenerator\Types;

use T3IDE\LanguageServerProtocolGenerator\Dto\LspProperty;
use T3IDE\LanguageServerProtocolGenerator\Dto\LspType;
use T3IDE\LanguageServerProtocolGenerator\GeneratorConfig;

class TypeFactory
{
    public function map(LspProperty $property): Type
    {
        return $this->mapType($property->type);
    }

    public function mapType(?LspType $type): Type
    {
        if (!$type) {
            throw new \UnexpectedValueException('Type is null');
        }
        return match ($type->kind) {
            'reference' => $this->getReferenceType($type),
            'array' => new ListType($this->mapType($type->element)),
            'map' => new MapType($this->mapType($type->key), $this->mapType($type->valueType)),
            'base' => $this->getTypeNameFromBase($type),
            'literal' => $this->getTypeNameFromLiteral($type),
            'stringLiteral' => new Type(
                'string',
                sprintf("'%s'", $type->valueLiteral)
            ),
            'tuple' => $this->getTupleType($type),
            'or' => $this->getOrType($type),
            'and' => $this->getAndType($type),
            default => throw new \UnexpectedValueException('Unknown type kind: ' . $type->kind)
        };
    }

    private function getReferenceType(LspType $type): Type
    {
        if (!$type->name) {
            throw new \UnexpectedValueException('Type name is null');
        }
        $alias = GeneratorConfig::getTypeAlias($type->name);
        if ($alias) {
            if (!$alias->getType()) {
                throw new \UnexpectedValueException(sprintf('Type if type alias %s is null', $type->name));
            }
            return $alias->getType();
        }
        $enum = GeneratorConfig::getEnumeration($type->name);
        $structure = GeneratorConfig::getStructure($type->name);
        if (!$enum && !$structure) {
            throw new \RuntimeException('Unknown type: ' . $type->name);
        }
        if ($enum) {
            $ret = new EnumType('\\' . GeneratorConfig::NAMESPACE_ENUMERATIONS . '\\' . $type->name);
            if ($enum->supportsCustomValues) {
                $enumType = $this->mapType($enum->type);
                return new OrType([$enumType, $ret]);
            }
            return $ret;
        }
        return new StructureType('\\' . GeneratorConfig::NAMESPACE_STRUCTURES . '\\' . $type->name);
    }

    /**
     * @param LspType[] $items
     *
     * @return LspType[]
     */
    private function filterNullBasedType(?array $items): array
    {
        if (!$items) {
            return [];
        }
        return array_values(array_filter($items, function (LspType $item) {
            return !($item->kind === 'base' && $item->name === 'null');
        }));
    }

    private function getOrType(LspType $type): Type
    {
        $subset = array_map(fn(LspType $item) => $this->mapType($item), $this->filterNullBasedType($type->items));
        $subsetCount = count($subset);
        if ($subsetCount === 1) {
            return $subset[0];
        }
        if ($subsetCount >= 2) {
            // TODO: check if literals?
            return new OrType($subset);
        }

        throw new \RuntimeException('Or type without subsets not implemented.');
    }

    private function getAndType(LspType $type): Type
    {
        $subset = array_map(fn(LspType $item) => $this->mapType($item), $this->filterNullBasedType($type->items));
        $subsetCount = count($subset);
        if ($subsetCount === 1) {
            return $subset[0];
        }
        if ($subsetCount >= 2) {
            // TODO: check if literals?
            return new AndType($subset);
        }

        throw new \RuntimeException('Or type without subsets not implemented.');
    }

    private function getTupleType(LspType $type): Type
    {
        $subset = $this->filterNullBasedType($type->items);
        return new Type(
            'array',
            'array{' . implode(',', array_map(fn(LspType $item) => $this->mapType($item)->getPhpDocTypeOrPhpType(), $subset)) . '}'
        );
    }

    private function getTypeNameFromBase(LspType $type): Type
    {
        return match ($type->name) {
            'string', 'RegExp' => new Type('string'),
            'DocumentUri', 'URI' => new Type('string', null, '$this->%1$s = $%1$s ? urldecode($%1$s) : $%1$s;', false),
            'decimal' => new Type('float'),
            'integer' => new Type('int'),
            'uinteger' => new Type(
                'int',
                'int<0,max>',
                null,
                true
            ),
            'boolean' => new Type('bool'),
            'null' => new Type('null'),
            default => throw new \UnexpectedValueException('Unknown base type: ' . $type->name)
        };
    }

    private function getTypeNameFromLiteral(LspType $type): Type
    {
        if (is_array($type->valueProperties) && empty($type->valueProperties)) {
            $typeAlias = GeneratorConfig::getTypeAlias('LSPObject');
            if ($typeAlias && $typeAlias->getType()) {
                return $typeAlias->getType();
            }
        }
        throw new \RuntimeException('Literal without empty properties not implemented.');
    }
}
