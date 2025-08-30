<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structure;

use T3IDE\LanguageServerProtocol\Utility\Deserializer;

/**
 * Completion parameters.
 */
class CompletionParams extends TextDocumentPositionParams
{
    public const PROPERTIES_DEFINITION = [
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
        'context' => [
            'types' => [CompletionContext::class],
            'iterable' => false,
            'required' => false,
        ],
        'workDoneToken' => [],
        'partialResultToken' => [],
    ];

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
     * The completion context. This is only available it the client specifies
     * to send this using the client capability `textDocument.completion.contextSupport === true`.
     *
     * @var CompletionContext|null
     */
    public ?CompletionContext $context;

    /**
     * An optional token that a server can use to report work done progress.
     *
     * @var int|string|null
     */
    public int|string|null $workDoneToken;

    /**
     * An optional token that a server can use to report partial results (e.g. streaming) to
     * the client.
     *
     * @var int|string|null
     */
    public int|string|null $partialResultToken;

    /**
     * @param TextDocumentIdentifier $textDocument the text document
     * @param Position $position the position inside the text document
     * @param CompletionContext $context The completion context. This is only available it the client specifies
     *                                   to send this using the client capability `textDocument.completion.contextSupport === true`
     * @param int|string $workDoneToken an optional token that a server can use to report work done progress
     * @param int|string $partialResultToken An optional token that a server can use to report partial results (e.g. streaming) to
     *                                       the client.
     */
    public function __construct(
        TextDocumentIdentifier $textDocument,
        Position $position,
        ?CompletionContext $context = null,
        int|string|null $workDoneToken = null,
        int|string|null $partialResultToken = null,
    ) {
        $this->textDocument = $textDocument;
        $this->position = $position;
        $this->context = $context;
        $this->workDoneToken = $workDoneToken;
        $this->partialResultToken = $partialResultToken;
    }

    /**
     * @param array<string,mixed> $array
     */
    public static function fromArray(array $array, bool $allowUnknownKeys = false): self
    {
        return Deserializer::fromArray(self::class, $array, $allowUnknownKeys);
    }
}
