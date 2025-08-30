<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structure;

use T3IDE\LanguageServerProtocol\Utility\Deserializer;

/**
 * The parameters sent in a close text document notification.
 */
class DidCloseTextDocumentParams extends LspBaseStructure
{
    public const PROPERTIES_DEFINITION = [
        'textDocument' => [
            'types' => [TextDocumentIdentifier::class],
            'iterable' => false,
            'required' => true,
        ],
    ];

    /**
     * The document that was closed.
     *
     * @var TextDocumentIdentifier
     */
    public TextDocumentIdentifier $textDocument;

    /**
     * @param TextDocumentIdentifier $textDocument the document that was closed
     */
    public function __construct(TextDocumentIdentifier $textDocument)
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
