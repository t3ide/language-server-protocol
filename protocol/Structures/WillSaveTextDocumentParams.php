<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structures;

use T3IDE\LanguageServerProtocol\Enumerations\TextDocumentSaveReason;
use T3IDE\LanguageServerProtocol\Utility\Deserializer;

/**
 * The parameters sent in a will save text document notification.
 */
readonly class WillSaveTextDocumentParams
{
    public const PROPERTIES_DEFINITION = [
        'textDocument' => [
            'types' => [TextDocumentIdentifier::class],
            'iterable' => false,
        ],
        'reason' => [
            'enum' => TextDocumentSaveReason::class,
            'iterable' => false,
        ],
    ];

    /**
     * The document that will be saved.
     */
    public TextDocumentIdentifier $textDocument;

    /**
     * The 'TextDocumentSaveReason'.
     */
    public TextDocumentSaveReason $reason;

    /**
     * @param TextDocumentIdentifier $textDocument the document that will be saved
     * @param TextDocumentSaveReason $reason the 'TextDocumentSaveReason'
     */
    public function __construct(
        TextDocumentIdentifier $textDocument,
        TextDocumentSaveReason $reason,
    ) {
        $this->textDocument = $textDocument;
        $this->reason = $reason;
    }

    /**
     * @param array<string,mixed> $array
     */
    public static function fromArray(array $array, bool $allowUnknownKeys = false): self
    {
        return Deserializer::fromArray(self::class, $array, $allowUnknownKeys);
    }
}
