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
 * @since 3.17.0
 */
class TypeHierarchyItem extends LspBaseStructure
{
    public const PROPERTIES_DEFINITION = [
        'name' => ['required' => true],
        'kind' => [
            'enum' => SymbolKind::class,
            'iterable' => false,
            'required' => true,
        ],
        'uri' => ['required' => true],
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
        'tags' => [],
        'detail' => [],
        'data' => [],
    ];

    /**
     * The name of this item.
     *
     * @var string
     */
    public string $name;

    /**
     * The kind of this item.
     *
     * @var SymbolKind
     */
    public SymbolKind $kind;

    /**
     * The resource identifier of this item.
     *
     * @var string
     */
    public string $uri;

    /**
     * The range enclosing this symbol not including leading/trailing whitespace
     * but everything else, e.g. comments and code.
     *
     * @var Range
     */
    public Range $range;

    /**
     * The range that should be selected and revealed when this symbol is being
     * picked, e.g. the name of a function. Must be contained by the
     * {@link TypeHierarchyItem.range `range`}.
     *
     * @var Range
     */
    public Range $selectionRange;

    /**
     * Tags for this item.
     *
     * @var list<SymbolTag>|null
     */
    public ?array $tags;

    /**
     * More detail for this item, e.g. the signature of a function.
     *
     * @var string|null
     */
    public ?string $detail;

    /**
     * A data entry field that is preserved between a type hierarchy prepare and
     * supertypes or subtypes requests. It could also be used to identify the
     * type hierarchy in the server, helping improve the performance on
     * resolving supertypes and subtypes.
     *
     * @var mixed|null
     */
    public mixed $data;

    /**
     * @param string $name the name of this item
     * @param SymbolKind $kind the kind of this item
     * @param string $uri the resource identifier of this item
     * @param Range $range The range enclosing this symbol not including leading/trailing whitespace
     *                     but everything else, e.g. comments and code.
     * @param Range $selectionRange The range that should be selected and revealed when this symbol is being
     *                              picked, e.g. the name of a function. Must be contained by the
     *                              {@link TypeHierarchyItem.range `range`}.
     * @param list<SymbolTag> $tags tags for this item
     * @param string $detail More detail for this item, e.g. the signature of a function.
     * @param mixed $data A data entry field that is preserved between a type hierarchy prepare and
     *                    supertypes or subtypes requests. It could also be used to identify the
     *                    type hierarchy in the server, helping improve the performance on
     *                    resolving supertypes and subtypes.
     */
    public function __construct(
        string $name,
        SymbolKind $kind,
        string $uri,
        Range $range,
        Range $selectionRange,
        ?array $tags = null,
        ?string $detail = null,
        mixed $data = null,
    ) {
        $this->name = $name;
        $this->kind = $kind;
        $this->uri = $uri ? urldecode($uri) : $uri;
        $this->range = $range;
        $this->selectionRange = $selectionRange;
        $this->tags = $tags;
        $this->detail = $detail;
        $this->data = $data;
    }

    /**
     * @param array<string,mixed> $array
     */
    public static function fromArray(array $array, bool $allowUnknownKeys = false): self
    {
        return Deserializer::fromArray(self::class, $array, $allowUnknownKeys);
    }
}
