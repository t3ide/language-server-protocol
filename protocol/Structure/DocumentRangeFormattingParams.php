<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structure;

use T3IDE\LanguageServerProtocol\Utility\Deserializer;

/**
 * The parameters of a {@link DocumentRangeFormattingRequest}.
 */
class DocumentRangeFormattingParams extends LspBaseStructure
{
    public const PROPERTIES_DEFINITION = [
        'textDocument' => [
            'types' => [TextDocumentIdentifier::class],
            'iterable' => false,
            'required' => true,
        ],
        'range' => [
            'types' => [Range::class],
            'iterable' => false,
            'required' => true,
        ],
        'options' => [
            'types' => [FormattingOptions::class],
            'iterable' => false,
            'required' => true,
        ],
        'workDoneToken' => [],
    ];

    /**
     * The document to format.
     *
     * @var TextDocumentIdentifier
     */
    public TextDocumentIdentifier $textDocument;

    /**
     * The range to format.
     *
     * @var Range
     */
    public Range $range;

    /**
     * The format options.
     *
     * @var FormattingOptions
     */
    public FormattingOptions $options;

    /**
     * An optional token that a server can use to report work done progress.
     *
     * @var int|string|null
     */
    public int|string|null $workDoneToken;

    /**
     * @param TextDocumentIdentifier $textDocument the document to format
     * @param Range $range The range to format
     * @param FormattingOptions $options The format options
     * @param int|string $workDoneToken an optional token that a server can use to report work done progress
     */
    public function __construct(
        TextDocumentIdentifier $textDocument,
        Range $range,
        FormattingOptions $options,
        int|string|null $workDoneToken = null,
    ) {
        $this->textDocument = $textDocument;
        $this->range = $range;
        $this->options = $options;
        $this->workDoneToken = $workDoneToken;
    }

    /**
     * @param array<string,mixed> $array
     */
    public static function fromArray(array $array, bool $allowUnknownKeys = false): self
    {
        return Deserializer::fromArray(self::class, $array, $allowUnknownKeys);
    }
}
