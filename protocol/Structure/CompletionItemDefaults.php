<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structure;

use T3IDE\LanguageServerProtocol\Enumeration\InsertTextFormat;
use T3IDE\LanguageServerProtocol\Enumeration\InsertTextMode;
use T3IDE\LanguageServerProtocol\Utility\Deserializer;

/**
 * In many cases the items of an actual completion result share the same
 * value for properties like `commitCharacters` or the range of a text
 * edit. A completion list can therefore define item defaults which will
 * be used if a completion item itself doesn't specify the value.
 *
 * If a completion list specifies a default value and a completion item
 * also specifies a corresponding value, the rules for combining these are
 * defined by `applyKinds` (if the client supports it), defaulting to
 * ApplyKind.Replace.
 *
 * Servers are only allowed to return default values if the client
 * signals support for this via the `completionList.itemDefaults`
 * capability.
 *
 * @since 3.17.0
 */
class CompletionItemDefaults extends LspBaseStructure
{
    public const PROPERTIES_DEFINITION = [
        'commitCharacters' => [],
        'editRange' => [
            'types' => [
                Range::class,
                EditRangeWithInsertReplace::class,
            ],
            'iterable' => false,
            'required' => false,
        ],
        'insertTextFormat' => [
            'enum' => InsertTextFormat::class,
            'iterable' => false,
            'required' => false,
        ],
        'insertTextMode' => [
            'enum' => InsertTextMode::class,
            'iterable' => false,
            'required' => false,
        ],
        'data' => [],
    ];

    /**
     * A default commit character set.
     *
     * @since 3.17.0
     *
     * @var list<string>|null
     */
    public ?array $commitCharacters;

    /**
     * A default edit range.
     *
     * @since 3.17.0
     *
     * @var EditRangeWithInsertReplace|Range|null
     */
    public Range|EditRangeWithInsertReplace|null $editRange;

    /**
     * A default insert text format.
     *
     * @since 3.17.0
     *
     * @var InsertTextFormat|null
     */
    public ?InsertTextFormat $insertTextFormat;

    /**
     * A default insert text mode.
     *
     * @since 3.17.0
     *
     * @var InsertTextMode|null
     */
    public ?InsertTextMode $insertTextMode;

    /**
     * A default data value.
     *
     * @since 3.17.0
     *
     * @var mixed|null
     */
    public mixed $data;

    /**
     * @param list<string> $commitCharacters a default commit character set
     *
     * @since 3.17.0
     *
     * @param EditRangeWithInsertReplace|Range $editRange a default edit range
     *
     * @since 3.17.0
     *
     * @param InsertTextFormat $insertTextFormat a default insert text format
     *
     * @since 3.17.0
     *
     * @param InsertTextMode $insertTextMode a default insert text mode
     *
     * @since 3.17.0
     *
     * @param mixed $data a default data value
     *
     * @since 3.17.0
     */
    public function __construct(
        ?array $commitCharacters = null,
        Range|EditRangeWithInsertReplace|null $editRange = null,
        ?InsertTextFormat $insertTextFormat = null,
        ?InsertTextMode $insertTextMode = null,
        mixed $data = null,
    ) {
        $this->commitCharacters = $commitCharacters;
        $this->editRange = $editRange;
        $this->insertTextFormat = $insertTextFormat;
        $this->insertTextMode = $insertTextMode;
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
