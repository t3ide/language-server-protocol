<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structure;

use T3IDE\LanguageServerProtocol\Utility\Deserializer;

/**
 * A range in a text document expressed as (zero-based) start and end positions.
 *
 * If you want to specify a range that contains a line including the line ending
 * character(s) then use an end position denoting the start of the next line.
 * For example:
 * ```ts
 * {
 *     start: { line: 5, character: 23 }
 *     end : { line 6, character : 0 }
 * }
 * ```
 */
class Range extends LspBaseStructure
{
    public const PROPERTIES_DEFINITION = [
        'start' => [
            'types' => [Position::class],
            'iterable' => false,
            'required' => true,
        ],
        'end' => [
            'types' => [Position::class],
            'iterable' => false,
            'required' => true,
        ],
    ];

    /**
     * The range's start position.
     *
     * @var Position
     */
    public Position $start;

    /**
     * The range's end position.
     *
     * @var Position
     */
    public Position $end;

    /**
     * @param Position $start the range's start position
     * @param Position $end the range's end position
     */
    public function __construct(Position $start, Position $end)
    {
        $this->start = $start;
        $this->end = $end;
    }

    /**
     * @param array<string,mixed> $array
     */
    public static function fromArray(array $array, bool $allowUnknownKeys = false): self
    {
        return Deserializer::fromArray(self::class, $array, $allowUnknownKeys);
    }
}
