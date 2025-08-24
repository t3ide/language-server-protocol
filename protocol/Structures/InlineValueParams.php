<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structures;

use T3IDE\LanguageServerProtocol\Utility\Deserializer;

/**
 * A parameter literal used in inline value requests.
 *
 * @since 3.17.0
 */
readonly class InlineValueParams
{
    public const PROPERTIES_DEFINITION = [
        'textDocument' => [
            'types' => [TextDocumentIdentifier::class],
            'iterable' => false,
        ],
        'range' => ['types' => [Range::class], 'iterable' => false],
        'context' => ['types' => [InlineValueContext::class], 'iterable' => false],
        'workDoneToken' => [],
    ];

    /**
     * The text document.
     */
    public TextDocumentIdentifier $textDocument;

    /**
     * The document range for which inline values should be computed.
     */
    public Range $range;

    /**
     * Additional information about the context in which inline values were
     * requested.
     */
    public InlineValueContext $context;

    /**
     * An optional token that a server can use to report work done progress.
     *
     * @var int|string|null
     */
    public int|string|null $workDoneToken;

    /**
     * @param TextDocumentIdentifier $textDocument the text document
     * @param Range $range the document range for which inline values should be computed
     * @param InlineValueContext $context additional information about the context in which inline values were
     *                                    requested
     * @param int|string $workDoneToken an optional token that a server can use to report work done progress
     */
    public function __construct(
        TextDocumentIdentifier $textDocument,
        Range $range,
        InlineValueContext $context,
        int|string|null $workDoneToken = null,
    ) {
        $this->textDocument = $textDocument;
        $this->range = $range;
        $this->context = $context;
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
