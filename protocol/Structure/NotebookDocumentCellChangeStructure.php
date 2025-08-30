<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structure;

use T3IDE\LanguageServerProtocol\Utility\Deserializer;

/**
 * Structural changes to cells in a notebook document.
 *
 * @since 3.18.0
 */
class NotebookDocumentCellChangeStructure extends LspBaseStructure
{
    public const PROPERTIES_DEFINITION = [
        'array' => [
            'types' => [NotebookCellArrayChange::class],
            'iterable' => false,
            'required' => true,
        ],
        'didOpen' => [
            'types' => [TextDocumentItem::class],
            'iterable' => true,
            'required' => false,
        ],
        'didClose' => [
            'types' => [TextDocumentIdentifier::class],
            'iterable' => true,
            'required' => false,
        ],
    ];

    /**
     * The change to the cell array.
     *
     * @var NotebookCellArrayChange
     */
    public NotebookCellArrayChange $array;

    /**
     * Additional opened cell text documents.
     *
     * @var list<TextDocumentItem>|null
     */
    public ?array $didOpen;

    /**
     * Additional closed cell text documents.
     *
     * @var list<TextDocumentIdentifier>|null
     */
    public ?array $didClose;

    /**
     * @param NotebookCellArrayChange $array the change to the cell array
     * @param list<TextDocumentItem> $didOpen additional opened cell text documents
     * @param list<TextDocumentIdentifier> $didClose additional closed cell text documents
     */
    public function __construct(NotebookCellArrayChange $array, ?array $didOpen = null, ?array $didClose = null)
    {
        $this->array = $array;
        $this->didOpen = $didOpen;
        $this->didClose = $didClose;
    }

    /**
     * @param array<string,mixed> $array
     */
    public static function fromArray(array $array, bool $allowUnknownKeys = false): self
    {
        return Deserializer::fromArray(self::class, $array, $allowUnknownKeys);
    }
}
