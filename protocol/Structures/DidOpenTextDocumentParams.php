<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structures;

use T3IDE\LanguageServerProtocol\Utility\Deserializer;

/**
 * The parameters sent in an open text document notification.
 */
readonly class DidOpenTextDocumentParams
{
    public const PROPERTIES_DEFINITION = [
        'textDocument' => [
            'types' => [TextDocumentItem::class],
            'iterable' => false,
        ],
    ];

    /**
     * The document that was opened.
     */
    public TextDocumentItem $textDocument;

    /**
     * @param TextDocumentItem $textDocument the document that was opened
     */
    public function __construct(TextDocumentItem $textDocument)
    {
        $this->textDocument = $textDocument;
    }

    /**
     * @param array<string,mixed> $array
     */
    public static function fromArray(array $array, bool $allowUnknownKeys = false): self
    {
        return Deserializer::fromArray(self::class, $array, $allowUnknownKeys);
    }
}
