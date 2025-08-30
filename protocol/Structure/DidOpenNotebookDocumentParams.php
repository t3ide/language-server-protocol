<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structure;

use T3IDE\LanguageServerProtocol\Utility\Deserializer;

/**
 * The params sent in an open notebook document notification.
 *
 * @since 3.17.0
 */
class DidOpenNotebookDocumentParams extends LspBaseStructure
{
    public const PROPERTIES_DEFINITION = [
        'notebookDocument' => [
            'types' => [NotebookDocument::class],
            'iterable' => false,
            'required' => true,
        ],
        'cellTextDocuments' => [
            'types' => [TextDocumentItem::class],
            'iterable' => true,
            'required' => true,
        ],
    ];

    /**
     * The notebook document that got opened.
     *
     * @var NotebookDocument
     */
    public NotebookDocument $notebookDocument;

    /**
     * The text documents that represent the content
     * of a notebook cell.
     *
     * @var list<TextDocumentItem>
     */
    public array $cellTextDocuments;

    /**
     * @param NotebookDocument $notebookDocument the notebook document that got opened
     * @param list<TextDocumentItem> $cellTextDocuments the text documents that represent the content
     *                                                  of a notebook cell
     */
    public function __construct(NotebookDocument $notebookDocument, array $cellTextDocuments)
    {
        $this->notebookDocument = $notebookDocument;
        $this->cellTextDocuments = $cellTextDocuments;
    }

    /**
     * @param array<string,mixed> $array
     */
    public static function fromArray(array $array, bool $allowUnknownKeys = false): self
    {
        return Deserializer::fromArray(self::class, $array, $allowUnknownKeys);
    }
}
