<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structures;

use T3IDE\LanguageServerProtocol\Utility\Deserializer;

/**
 * A parameter literal used in inline completion requests.
 *
 * @since 3.18.0
 *
 * @proposed
 */
readonly class InlineCompletionParams
{
    public const PROPERTIES_DEFINITION = [
        'context' => [
            'types' => [InlineCompletionContext::class],
            'iterable' => false,
        ],
        'textDocument' => [
            'types' => [TextDocumentIdentifier::class],
            'iterable' => false,
        ],
        'position' => ['types' => [Position::class], 'iterable' => false],
        'workDoneToken' => [],
    ];

    /**
     * Additional information about the context in which inline completions were
     * requested.
     */
    public InlineCompletionContext $context;

    /**
     * The text document.
     */
    public TextDocumentIdentifier $textDocument;

    /**
     * The position inside the text document.
     */
    public Position $position;

    /**
     * An optional token that a server can use to report work done progress.
     *
     * @var int|string|null
     */
    public int|string|null $workDoneToken;

    /**
     * @param InlineCompletionContext $context additional information about the context in which inline completions were
     *                                         requested
     * @param TextDocumentIdentifier $textDocument the text document
     * @param Position $position the position inside the text document
     * @param int|string $workDoneToken an optional token that a server can use to report work done progress
     */
    public function __construct(
        InlineCompletionContext $context,
        TextDocumentIdentifier $textDocument,
        Position $position,
        int|string|null $workDoneToken = null,
    ) {
        $this->context = $context;
        $this->textDocument = $textDocument;
        $this->position = $position;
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
