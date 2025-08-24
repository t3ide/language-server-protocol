<?php

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocolGenerator;

use T3IDE\LanguageServerProtocolGenerator\Dto\LspEnumeration;
use T3IDE\LanguageServerProtocolGenerator\Dto\LspStructure;
use T3IDE\LanguageServerProtocolGenerator\Dto\LspTypeAlias;

class GeneratorConfig
{
    public const NAMESPACE = 'T3IDE\\LanguageServerProtocol';
    public const NAMESPACE_STRUCTURES = self::NAMESPACE . '\\Structures';
    public const NAMESPACE_ENUMERATIONS = self::NAMESPACE . '\\Enumerations';

    public const PATH_PROTOCOL = __DIR__ . '/../../protocol/';
    public const PATH_STRUCTURES = self::PATH_PROTOCOL . 'Structures';
    public const PATH_ENUMERATIONS = self::PATH_PROTOCOL . 'Enumerations';

    public const REPOSITORY = 'microsoft/lsprotocol';
    public const LSP_JSON_URL = 'https://raw.githubusercontent.com/microsoft/lsprotocol/%s/generator/lsp.json';

    public const AUTO_GENERATED_COMMENT = 'This file is auto-generated from microsoft/lsprotocol/generator/lsp.json';

    public const CONSTRUCTOR_CODE = '$this->%1$s = $%1$s;';

    protected static string $commit = '';
    protected static string $tagName = '';

    protected static ?string $since = null;

    /**
     * @var array<string,LspTypeAlias>
     */
    protected static array $typeAlias = [];
    /**
     * @var array<string,LspStructure>
     */
    protected static array $structures = [];
    /**
     * @var array<string,LspEnumeration>
     */
    protected static array $enums = [];

    public static function setSince(string $since): void
    {
        if (static::$since !== null) {
            throw new \RuntimeException('Since already set.');
        }
        static::$since = $since;
    }

    public static function getSince(): string
    {
        if (static::$since === null) {
            throw new \RuntimeException('Since not set.');
        }
        return static::$since;
    }

    public static function addTypeAlias(string $name, LspTypeAlias $type): void
    {
        self::$typeAlias[$name] = $type;
    }

    public static function getTypeAlias(string $name): ?LspTypeAlias
    {
        return self::$typeAlias[$name] ?? null;
    }

    /**
     * @return LspTypeAlias[]
     */
    public static function getTypeAliases(): array
    {
        return self::$typeAlias;
    }

    public static function addStructure(string $name, LspStructure $structure): void
    {
        self::$structures[$name] = $structure;
    }

    public static function getStructure(string $name): ?LspStructure
    {
        return self::$structures[$name] ?? null;
    }

    /**
     * @return LspStructure[]
     */
    public static function getStructures(): array
    {
        return self::$structures;
    }

    public static function addEnumeration(string $name, LspEnumeration $enum): void
    {
        self::$enums[$name] = $enum;
    }

    public static function getEnumeration(string $name): ?LspEnumeration
    {
        return self::$enums[$name] ?? null;
    }

    /**
     * @return LspEnumeration[]
     */
    public static function getEnumerations(): array
    {
        return self::$enums;
    }

    public static function setCommit(string $commit): void
    {
        self::$commit = $commit;
    }

    public static function getCommit(): string
    {
        return self::$commit;
    }

    public static function setTagName(string $tagName): void
    {
        self::$tagName = $tagName;
    }

    public static function getTagName(): string
    {
        return self::$tagName;
    }
}
