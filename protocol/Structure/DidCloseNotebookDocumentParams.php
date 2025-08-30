<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structure;

use T3IDE\LanguageServerProtocol\Utility\Deserializer;

/**
 * The params sent in a close notebook document notification.
 *
 * @since 3.17.0
 */
class DidCloseNotebookDocumentParams extends LspBaseStructure
{
    public const PROPERTIES_DEFINITION = [
        'notebookDocument' => [
            'types' => [NotebookDocumentIdentifier::class],
            'iterable' => false,
            'required' => true,
        ],
        'cellTextDocuments' => [
            'types' => [TextDocumentIdentifier::class],
            'iterable' => true,
            'required' => true,
        ],
    ];

    /**
     * The notebook document that got closed.
     *
     * @var NotebookDocumentIdentifier
     */
    public NotebookDocumentIdentifier $notebookDocument;

    /**
     * The text documents that represent the content
     * of a notebook cell that got closed.
     *
     * @var list<TextDocumentIdentifier>
     */
    public array $cellTextDocuments;

    /**
     * @param NotebookDocumentIdentifier $notebookDocument the notebook document that got closed
     * @param list<TextDocumentIdentifier> $cellTextDocuments the text documents that represent the content
     *                                                        of a notebook cell that got closed
     */
    public function __construct(NotebookDocumentIdentifier $notebookDocument, array $cellTextDocuments)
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
