<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structure;

use T3IDE\LanguageServerProtocol\Utility\Deserializer;

/**
 * The result of a linked editing range request.
 *
 * @since 3.16.0
 */
class LinkedEditingRanges extends LspBaseStructure
{
    public const PROPERTIES_DEFINITION = [
        'ranges' => [
            'types' => [Range::class],
            'iterable' => true,
            'required' => true,
        ],
        'wordPattern' => [],
    ];

    /**
     * A list of ranges that can be edited together. The ranges must have
     * identical length and contain identical text content. The ranges cannot overlap.
     *
     * @var list<Range>
     */
    public array $ranges;

    /**
     * An optional word pattern (regular expression) that describes valid contents for
     * the given ranges. If no pattern is provided, the client configuration's word
     * pattern will be used.
     *
     * @var string|null
     */
    public ?string $wordPattern;

    /**
     * @param list<Range> $ranges A list of ranges that can be edited together. The ranges must have
     *                            identical length and contain identical text content. The ranges cannot overlap.
     * @param string $wordPattern An optional word pattern (regular expression) that describes valid contents for
     *                            the given ranges. If no pattern is provided, the client configuration's word
     *                            pattern will be used.
     */
    public function __construct(array $ranges, ?string $wordPattern = null)
    {
        $this->ranges = $ranges;
        $this->wordPattern = $wordPattern;
    }

    /**
     * @param array<string,mixed> $array
     */
    public static function fromArray(array $array, bool $allowUnknownKeys = false): self
    {
        return Deserializer::fromArray(self::class, $array, $allowUnknownKeys);
    }
}
