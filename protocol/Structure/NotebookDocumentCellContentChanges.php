<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structure;

use T3IDE\LanguageServerProtocol\Utility\Deserializer;

/**
 * Content changes to a cell in a notebook document.
 *
 * @since 3.18.0
 */
class NotebookDocumentCellContentChanges extends LspBaseStructure
{
    public const PROPERTIES_DEFINITION = [
        'document' => [
            'types' => [VersionedTextDocumentIdentifier::class],
            'iterable' => false,
            'required' => true,
        ],
        'changes' => [
            'types' => [
                TextDocumentContentChangePartial::class,
                TextDocumentContentChangeWholeDocument::class,
            ],
            'iterable' => true,
            'required' => true,
        ],
    ];

    /**
     * @var VersionedTextDocumentIdentifier
     */
    public VersionedTextDocumentIdentifier $document;

    /**
     * @var list<TextDocumentContentChangePartial|TextDocumentContentChangeWholeDocument>
     */
    public array $changes;

    /**
     * @param VersionedTextDocumentIdentifier $document
     * @param list<TextDocumentContentChangePartial|TextDocumentContentChangeWholeDocument> $changes
     */
    public function __construct(VersionedTextDocumentIdentifier $document, array $changes)
    {
        $this->document = $document;
        $this->changes = $changes;
    }

    /**
     * @param array<string,mixed> $array
     */
    public static function fromArray(array $array, bool $allowUnknownKeys = false): self
    {
        return Deserializer::fromArray(self::class, $array, $allowUnknownKeys);
    }
}
