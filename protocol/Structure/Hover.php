<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structure;

use T3IDE\LanguageServerProtocol\Utility\Deserializer;

/**
 * The result of a hover request.
 */
class Hover extends LspBaseStructure
{
    public const PROPERTIES_DEFINITION = [
        'contents' => [
            'types' => [
                MarkupContent::class,
                MarkedStringWithLanguage::class,
                MarkedStringWithLanguage::class,
            ],
            'iterable' => false,
            'required' => true,
        ],
        'range' => [
            'types' => [Range::class],
            'iterable' => false,
            'required' => false,
        ],
    ];

    /**
     * The hover's content.
     *
     * @var list<MarkedStringWithLanguage|string>|MarkedStringWithLanguage|MarkupContent|string
     */
    public MarkupContent|string|MarkedStringWithLanguage|array $contents;

    /**
     * An optional range inside the text document that is used to
     * visualize the hover, e.g. by changing the background color.
     *
     * @var Range|null
     */
    public ?Range $range;

    /**
     * @param list<MarkedStringWithLanguage|string>|MarkedStringWithLanguage|MarkupContent|string $contents The hover's content
     * @param Range $range An optional range inside the text document that is used to
     *                     visualize the hover, e.g. by changing the background color.
     */
    public function __construct(MarkupContent|string|MarkedStringWithLanguage|array $contents, ?Range $range = null)
    {
        $this->contents = $contents;
        $this->range = $range;
    }

    /**
     * @param array<string,mixed> $array
     */
    public static function fromArray(array $array, bool $allowUnknownKeys = false): self
    {
        return Deserializer::fromArray(self::class, $array, $allowUnknownKeys);
    }
}
