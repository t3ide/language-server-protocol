<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structure;

use T3IDE\LanguageServerProtocol\Utility\Deserializer;

/**
 * Represents a color range from a document.
 */
class ColorInformation extends LspBaseStructure
{
    public const PROPERTIES_DEFINITION = [
        'range' => [
            'types' => [Range::class],
            'iterable' => false,
            'required' => true,
        ],
        'color' => [
            'types' => [Color::class],
            'iterable' => false,
            'required' => true,
        ],
    ];

    /**
     * The range in the document where this color appears.
     *
     * @var Range
     */
    public Range $range;

    /**
     * The actual color value for this color range.
     *
     * @var Color
     */
    public Color $color;

    /**
     * @param Range $range the range in the document where this color appears
     * @param Color $color the actual color value for this color range
     */
    public function __construct(Range $range, Color $color)
    {
        $this->range = $range;
        $this->color = $color;
    }

    /**
     * @param array<string,mixed> $array
     */
    public static function fromArray(array $array, bool $allowUnknownKeys = false): self
    {
        return Deserializer::fromArray(self::class, $array, $allowUnknownKeys);
    }
}
