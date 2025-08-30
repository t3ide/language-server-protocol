<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structure;

use T3IDE\LanguageServerProtocol\Utility\Deserializer;

/**
 * The change text document notification's parameters.
 */
class DidChangeTextDocumentParams extends LspBaseStructure
{
    public const PROPERTIES_DEFINITION = [
        'textDocument' => [
            'types' => [VersionedTextDocumentIdentifier::class],
            'iterable' => false,
            'required' => true,
        ],
        'contentChanges' => [
            'types' => [
                TextDocumentContentChangePartial::class,
                TextDocumentContentChangeWholeDocument::class,
            ],
            'iterable' => true,
            'required' => true,
        ],
    ];

    /**
     * The document that did change. The version number points
     * to the version after all provided content changes have
     * been applied.
     *
     * @var VersionedTextDocumentIdentifier
     */
    public VersionedTextDocumentIdentifier $textDocument;

    /**
     * The actual content changes. The content changes describe single state changes
     * to the document. So if there are two content changes c1 (at array index 0) and
     * c2 (at array index 1) for a document in state S then c1 moves the document from
     * S to S' and c2 from S' to S''. So c1 is computed on the state S and c2 is computed
     * on the state S'.
     *
     * To mirror the content of a document using change events use the following approach:
     * - start with the same initial content
     * - apply the 'textDocument/didChange' notifications in the order you receive them.
     * - apply the `TextDocumentContentChangeEvent`s in a single notification in the order
     *   you receive them.
     *
     * @var list<TextDocumentContentChangePartial|TextDocumentContentChangeWholeDocument>
     */
    public array $contentChanges;

    /**
     * @param VersionedTextDocumentIdentifier $textDocument The document that did change. The version number points
     *                                                      to the version after all provided content changes have
     *                                                      been applied.
     * @param list<TextDocumentContentChangePartial|TextDocumentContentChangeWholeDocument> $contentChanges The actual content changes. The content changes describe single state changes
     *                                                                                                      to the document. So if there are two content changes c1 (at array index 0) and
     *                                                                                                      c2 (at array index 1) for a document in state S then c1 moves the document from
     *                                                                                                      S to S' and c2 from S' to S''. So c1 is computed on the state S and c2 is computed
     *                                                                                                      on the state S'.
     *
     * To mirror the content of a document using change events use the following approach:
     * - start with the same initial content
     * - apply the 'textDocument/didChange' notifications in the order you receive them.
     * - apply the `TextDocumentContentChangeEvent`s in a single notification in the order
     *   you receive them.
     */
    public function __construct(VersionedTextDocumentIdentifier $textDocument, array $contentChanges)
    {
        $this->textDocument = $textDocument;
        $this->contentChanges = $contentChanges;
    }

    /**
     * @param array<string,mixed> $array
     */
    public static function fromArray(array $array, bool $allowUnknownKeys = false): self
    {
        return Deserializer::fromArray(self::class, $array, $allowUnknownKeys);
    }
}
