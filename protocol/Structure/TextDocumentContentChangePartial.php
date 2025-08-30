<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structure;

use T3IDE\LanguageServerProtocol\Utility\Deserializer;

/**
 * @since 3.18.0
 */
class TextDocumentContentChangePartial extends LspBaseStructure
{
    public const PROPERTIES_DEFINITION = [
        'range' => [
            'types' => [Range::class],
            'iterable' => false,
            'required' => true,
        ],
        'text' => ['required' => true],
        'rangeLength' => [],
    ];

    /**
     * The range of the document that changed.
     *
     * @var Range
     */
    public Range $range;

    /**
     * The new text for the provided range.
     *
     * @var string
     */
    public string $text;

    /**
     * The optional length of the range that got replaced.
     *
     * @deprecated use range instead
     * @deprecated
     *
     * @var int<0,max>|null
     */
    public ?int $rangeLength;

    /**
     * @param Range $range the range of the document that changed
     * @param string $text the new text for the provided range
     * @param int<0,max> $rangeLength the optional length of the range that got replaced
     *
     * @deprecated use range instead
     */
    public function __construct(Range $range, string $text, ?int $rangeLength = null)
    {
        $this->range = $range;
        $this->text = $text;
        $this->rangeLength = $rangeLength;
    }

    /**
     * @param array<string,mixed> $array
     */
    public static function fromArray(array $array, bool $allowUnknownKeys = false): self
    {
        return Deserializer::fromArray(self::class, $array, $allowUnknownKeys);
    }
}
