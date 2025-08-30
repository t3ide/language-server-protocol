<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structure;

use T3IDE\LanguageServerProtocol\Enumeration\TextDocumentSaveReason;
use T3IDE\LanguageServerProtocol\Utility\Deserializer;

/**
 * The parameters sent in a will save text document notification.
 */
class WillSaveTextDocumentParams extends LspBaseStructure
{
    public const PROPERTIES_DEFINITION = [
        'textDocument' => [
            'types' => [TextDocumentIdentifier::class],
            'iterable' => false,
            'required' => true,
        ],
        'reason' => [
            'enum' => TextDocumentSaveReason::class,
            'iterable' => false,
            'required' => true,
        ],
    ];

    /**
     * The document that will be saved.
     *
     * @var TextDocumentIdentifier
     */
    public TextDocumentIdentifier $textDocument;

    /**
     * The 'TextDocumentSaveReason'.
     *
     * @var TextDocumentSaveReason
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
