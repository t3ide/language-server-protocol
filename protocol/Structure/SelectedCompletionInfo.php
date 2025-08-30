<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structure;

use T3IDE\LanguageServerProtocol\Utility\Deserializer;

/**
 * Describes the currently selected completion item.
 *
 * @since 3.18.0
 *
 * @proposed
 *
 * @todo is proposed and may be changed
 */
class SelectedCompletionInfo extends LspBaseStructure
{
    public const PROPERTIES_DEFINITION = [
        'range' => [
            'types' => [Range::class],
            'iterable' => false,
            'required' => true,
        ],
        'text' => ['required' => true],
    ];

    /**
     * The range that will be replaced if this completion item is accepted.
     *
     * @var Range
     */
    public Range $range;

    /**
     * The text the range will be replaced with if this completion is accepted.
     *
     * @var string
     */
    public string $text;

    /**
     * @param Range $range the range that will be replaced if this completion item is accepted
     * @param string $text the text the range will be replaced with if this completion is accepted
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
