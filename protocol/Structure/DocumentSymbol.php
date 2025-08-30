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
 * Represents programming constructs like variables, classes, interfaces etc.
 * that appear in a document. Document symbols can be hierarchical and they
 * have two ranges: one that encloses its definition and one that points to
 * its most interesting range, e.g. the range of an identifier.
 */
class DocumentSymbol extends LspBaseStructure
{
    public const PROPERTIES_DEFINITION = [
        'name' => ['required' => true],
        'kind' => [
            'enum' => SymbolKind::class,
            'iterable' => false,
            'required' => true,
        ],
        'range' => [
            'types' => [Range::class],
            'iterable' => false,
            'required' => true,
        ],
        'selectionRange' => [
            'types' => [Range::class],
            'iterable' => false,
            'required' => true,
        ],
        'detail' => [],
        'tags' => [],
        'deprecated' => [],
        'children' => [
            'types' => [self::class],
            'iterable' => true,
            'required' => false,
        ],
    ];

    /**
     * The name of this symbol. Will be displayed in the user interface and therefore must not be
     * an empty string or a string only consisting of white spaces.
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
     * The range enclosing this symbol not including leading/trailing whitespace but everything else
     * like comments. This information is typically used to determine if the clients cursor is
     * inside the symbol to reveal in the symbol in the UI.
     *
     * @var Range
     */
    public Range $range;

    /**
     * The range that should be selected and revealed when this symbol is being picked, e.g the name of a function.
     * Must be contained by the `range`.
     *
     * @var Range
     */
    public Range $selectionRange;

    /**
     * More detail for this symbol, e.g the signature of a function.
     *
     * @var string|null
     */
    public ?string $detail;

    /**
     * Tags for this document symbol.
     *
     * @since 3.16.0
     *
     * @var list<SymbolTag>|null
     */
    public ?array $tags;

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
     * Children of this symbol, e.g. properties of a class.
     *
     * @var list<DocumentSymbol>|null
     */
    public ?array $children;

    /**
     * @param string $name The name of this symbol. Will be displayed in the user interface and therefore must not be
     *                     an empty string or a string only consisting of white spaces.
     * @param SymbolKind $kind the kind of this symbol
     * @param Range $range The range enclosing this symbol not including leading/trailing whitespace but everything else
     *                     like comments. This information is typically used to determine if the clients cursor is
     *                     inside the symbol to reveal in the symbol in the UI.
     * @param Range $selectionRange The range that should be selected and revealed when this symbol is being picked, e.g the name of a function.
     *                              Must be contained by the `range`.
     * @param string $detail More detail for this symbol, e.g the signature of a function.
     * @param list<SymbolTag> $tags tags for this document symbol
     *
     * @since 3.16.0
     *
     * @param bool $deprecated indicates if this symbol is deprecated
     *
     * @deprecated Use tags instead
     *
     * @param list<DocumentSymbol> $children Children of this symbol, e.g. properties of a class.
     */
    public function __construct(
        string $name,
        SymbolKind $kind,
        Range $range,
        Range $selectionRange,
        ?string $detail = null,
        ?array $tags = null,
        ?bool $deprecated = null,
        ?array $children = null,
    ) {
        $this->name = $name;
        $this->kind = $kind;
        $this->range = $range;
        $this->selectionRange = $selectionRange;
        $this->detail = $detail;
        $this->tags = $tags;
        $this->deprecated = $deprecated;
        $this->children = $children;
    }

    /**
     * @param array<string,mixed> $array
     */
    public static function fromArray(array $array, bool $allowUnknownKeys = false): self
    {
        return Deserializer::fromArray(self::class, $array, $allowUnknownKeys);
    }
}
