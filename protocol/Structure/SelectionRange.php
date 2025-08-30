<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structure;

use T3IDE\LanguageServerProtocol\Utility\Deserializer;

/**
 * A selection range represents a part of a selection hierarchy. A selection range
 * may have a parent selection range that contains it.
 */
class SelectionRange extends LspBaseStructure
{
    public const PROPERTIES_DEFINITION = [
        'range' => [
            'types' => [Range::class],
            'iterable' => false,
            'required' => true,
        ],
        'parent' => [
            'types' => [self::class],
            'iterable' => false,
            'required' => false,
        ],
    ];

    /**
     * The {@link Range range} of this selection range.
     *
     * @var Range
     */
    public Range $range;

    /**
     * The parent selection range containing this range. Therefore `parent.range` must contain `this.range`.
     *
     * @var SelectionRange|null
     */
    public ?SelectionRange $parent;

    /**
     * @param Range $range the {@link Range range} of this selection range
     * @param SelectionRange $parent The parent selection range containing this range. Therefore `parent.range` must contain `this.range`.
     */
    public function __construct(Range $range, ?self $parent = null)
    {
        $this->range = $range;
        $this->parent = $parent;
    }

    /**
     * @param array<string,mixed> $array
     */
    public static function fromArray(array $array, bool $allowUnknownKeys = false): self
    {
        return Deserializer::fromArray(self::class, $array, $allowUnknownKeys);
    }
}
