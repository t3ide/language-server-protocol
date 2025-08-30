<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structure;

use T3IDE\LanguageServerProtocol\Enumeration\SymbolKind;
use T3IDE\LanguageServerProtocol\Enumeration\SymbolTag;
use T3IDE\LanguageServerProtocol\Utility\Deserializer;

/**
 * Represents information about programming constructs like variables, classes,
 * interfaces etc.
 */
class SymbolInformation extends BaseSymbolInformation
{
    public const PROPERTIES_DEFINITION = [
        'location' => [
            'types' => [Location::class],
            'iterable' => false,
            'required' => true,
        ],
        'name' => ['required' => true],
        'kind' => [
            'enum' => SymbolKind::class,
            'iterable' => false,
            'required' => true,
        ],
        'deprecated' => [],
        'tags' => [],
        'containerName' => [],
    ];

    /**
     * The location of this symbol. The location's range is used by a tool
     * to reveal the location in the editor. If the symbol is selected in the
     * tool the range's start information is used to position the cursor. So
     * the range usually spans more than the actual symbol's name and does
     * normally include things like visibility modifiers.
     *
     * The range doesn't have to denote a node range in the sense of an abstract
     * syntax tree. It can therefore not be used to re-construct a hierarchy of
     * the symbols.
     *
     * @var Location
     */
    public Location $location;

    /**
     * The name of this symbol.
     *
     * @var string
     */
    public string $name;

    /**
     * The kind of this symbol.
     *
     * @var SymbolKind
     */
    public SymbolKind $kind;

    /**
     * Indicates if this symbol is deprecated.
     *
     * @deprecated Use tags instead
     * @deprecated
     *
     * @var bool|null
     */
    public ?bool $deprecated;

    /**
     * Tags for this symbol.
     *
     * @since 3.16.0
     *
     * @var list<SymbolTag>|null
     */
    public ?array $tags;

    /**
     * The name of the symbol containing this symbol. This information is for
     * user interface purposes (e.g. to render a qualifier in the user interface
     * if necessary). It can't be used to re-infer a hierarchy for the document
     * symbols.
     *
     * @var string|null
     */
    public ?string $containerName;

    /**
     * @param Location $location The location of this symbol. The location's range is used by a tool
     *                           to reveal the location in the editor. If the symbol is selected in the
     *                           tool the range's start information is used to position the cursor. So
     *                           the range usually spans more than the actual symbol's name and does
     *                           normally include things like visibility modifiers.
     *
     * The range doesn't have to denote a node range in the sense of an abstract
     * syntax tree. It can therefore not be used to re-construct a hierarchy of
     * the symbols.
     * @param string $name the name of this symbol
     * @param SymbolKind $kind the kind of this symbol
     * @param bool $deprecated indicates if this symbol is deprecated
     *
     * @deprecated Use tags instead
     *
     * @param list<SymbolTag> $tags tags for this symbol
     *
     * @since 3.16.0
     *
     * @param string $containerName The name of the symbol containing this symbol. This information is for
     *                              user interface purposes (e.g. to render a qualifier in the user interface
     *                              if necessary). It can't be used to re-infer a hierarchy for the document
     *                              symbols.
     */
    public function __construct(
        Location $location,
        string $name,
        SymbolKind $kind,
        ?bool $deprecated = null,
        ?array $tags = null,
        ?string $containerName = null,
    ) {
        $this->location = $location;
        $this->name = $name;
        $this->kind = $kind;
        $this->deprecated = $deprecated;
        $this->tags = $tags;
        $this->containerName = $containerName;
    }

    /**
     * @param array<string,mixed> $array
     */
    public static function fromArray(array $array, bool $allowUnknownKeys = false): self
    {
        return Deserializer::fromArray(self::class, $array, $allowUnknownKeys);
    }
}
