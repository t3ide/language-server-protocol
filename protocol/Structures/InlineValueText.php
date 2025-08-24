<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structures;

use T3IDE\LanguageServerProtocol\Utility\Deserializer;

/**
 * Provide inline value as text.
 *
 * @since 3.17.0
 */
readonly class InlineValueText
{
    public const PROPERTIES_DEFINITION = [
        'range' => ['types' => [Range::class], 'iterable' => false],
        'text' => [],
    ];

    /**
     * The document range for which the inline value applies.
     */
    public Range $range;

    /**
     * The text of the inline value.
     */
    public string $text;

    /**
     * @param Range $range the document range for which the inline value applies
     * @param string $text the text of the inline value
     */
    public function __construct(Range $range, string $text)
    {
        $this->range = $range;
        $this->text = $text;
    }

    /**
     * @param array<string,mixed> $array
     */
    public static function fromArray(array $array, bool $allowUnknownKeys = false): self
    {
        return Deserializer::fromArray(self::class, $array, $allowUnknownKeys);
    }
}
