<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structure;

use T3IDE\LanguageServerProtocol\Utility\Deserializer;

/**
 * An interactive text edit.
 *
 * @since 3.18.0
 *
 * @proposed
 *
 * @todo is proposed and may be changed
 */
class SnippetTextEdit extends LspBaseStructure
{
    public const PROPERTIES_DEFINITION = [
        'range' => [
            'types' => [Range::class],
            'iterable' => false,
            'required' => true,
        ],
        'snippet' => [
            'types' => [StringValue::class],
            'iterable' => false,
            'required' => true,
        ],
        'annotationId' => [],
    ];

    /**
     * The range of the text document to be manipulated.
     *
     * @var Range
     */
    public Range $range;

    /**
     * The snippet to be inserted.
     *
     * @var StringValue
     */
    public StringValue $snippet;

    /**
     * The actual identifier of the snippet edit.
     *
     * @var string|null
     */
    public ?string $annotationId;

    /**
     * @param Range $range the range of the text document to be manipulated
     * @param StringValue $snippet the snippet to be inserted
     * @param string $annotationId the actual identifier of the snippet edit
     */
    public function __construct(Range $range, StringValue $snippet, ?string $annotationId = null)
    {
        $this->range = $range;
        $this->snippet = $snippet;
        $this->annotationId = $annotationId;
    }

    /**
     * @param array<string,mixed> $array
     */
    public static function fromArray(array $array, bool $allowUnknownKeys = false): self
    {
        return Deserializer::fromArray(self::class, $array, $allowUnknownKeys);
    }
}
