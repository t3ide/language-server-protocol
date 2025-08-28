<?php

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocolGenerator\Generator;

use T3IDE\LanguageServerProtocolGenerator\Dto\LspTypeAlias;
use T3IDE\LanguageServerProtocolGenerator\GeneratorConfig;
use T3IDE\LanguageServerProtocolGenerator\Types\Type;
use T3IDE\LanguageServerProtocolGenerator\Types\TypeFactory;

class TypeAliasGenerator implements GeneratorInterface
{
    private TypeFactory $typeFactory;

    public function __construct()
    {
        $this->typeFactory = new TypeFactory();
    }

    /**
     * @param array<string,mixed> $json
     */
    public function load(array $json): void
    {
        foreach ($json['typeAliases'] as $typeAlias) {
            GeneratorConfig::addTypeAlias($typeAlias['name'], new LspTypeAlias(...$typeAlias));
        }

        $array = GeneratorConfig::getTypeAliases();

        // Do some sorting so we create referenced TypeAliases before they are needed
        // TODO: Does only work for the current specification. May break in the future.
        // Should be solved in a more robust way
        uasort($array, function (LspTypeAlias $a, LspTypeAlias $b) {
            if (str_starts_with($a->name, 'LSP') && str_starts_with($b->name, 'LSP')) {
                return strcmp($a->name, $b->name);
            }
            if (str_starts_with($a->name, 'LSP')) {
                return -1;
            }
            if (str_starts_with($b->name, 'LSP')) {
                return 1;
            }
            $aNeedsB = $this->findReferenceRecursive($a->getOriginal(), $b->name);
            $bNeedsA = $this->findReferenceRecursive($b->getOriginal(), $a->name);

            if ($aNeedsB && $bNeedsA) {
                throw new \RuntimeException('Cyclic reference detected.');
            }
            if ($aNeedsB) {
                return 1;
            }
            if ($bNeedsA) {
                return -1;
            }
            return strcmp($a->name, $b->name) * -1;
        });

        foreach ($array as $name => $typeAlias) {
            switch ($name) {
                case 'LSPAny':
                    $typeAlias->setType(new Type('mixed'));
                    break;
                    // case 'LSPArray':
                    //     $typeAlias->setType(new Type('array'));
                    //     break;
                default:
                    $typeAlias->setType($this->typeFactory->mapType($typeAlias->type));
            }
        }
    }

    public function writeContentToFiles(): void
    {
    }

    /**
     * @param array<string,mixed> $typeArray
     */
    private function findReferenceRecursive(array $typeArray, string $name): bool
    {
        if (($typeArray['kind'] ?? false) === 'reference') {
            return $typeArray['name'] === $name;
        }

        $ret = false;
        foreach ($typeArray as $item) {
            if (is_array($item)) {
                $ret = $this->findReferenceRecursive($item, $name);
                if ($ret) {
                    return $ret;
                }
            }
        }
        return $ret;
    }
}
