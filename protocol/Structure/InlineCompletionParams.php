<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structure;

use T3IDE\LanguageServerProtocol\Utility\Deserializer;

/**
 * A parameter literal used in inline completion requests.
 *
 * @since 3.18.0
 *
 * @proposed
 *
 * @todo is proposed and may be changed
 */
class InlineCompletionParams extends TextDocumentPositionParams
{
    public const PROPERTIES_DEFINITION = [
        'context' => [
            'types' => [InlineCompletionContext::class],
            'iterable' => false,
            'required' => true,
        ],
        'textDocument' => [
            'types' => [TextDocumentIdentifier::class],
            'iterable' => false,
            'required' => true,
        ],
        'position' => [
            'types' => [Position::class],
            'iterable' => false,
            'required' => true,
        ],
        'workDoneToken' => [],
    ];

    /**
     * Additional information about the context in which inline completions were
     * requested.
     *
     * @var InlineCompletionContext
     */
    public InlineCompletionContext $context;

    /**
     * The text document.
     *
     * @var TextDocumentIdentifier
     */
    public TextDocumentIdentifier $textDocument;

    /**
     * The position inside the text document.
     *
     * @var Position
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
