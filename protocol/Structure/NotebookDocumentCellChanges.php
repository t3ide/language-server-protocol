<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structure;

use T3IDE\LanguageServerProtocol\Utility\Deserializer;

/**
 * Cell changes to a notebook document.
 *
 * @since 3.18.0
 */
class NotebookDocumentCellChanges extends LspBaseStructure
{
    public const PROPERTIES_DEFINITION = [
        'structure' => [
            'types' => [NotebookDocumentCellChangeStructure::class],
            'iterable' => false,
            'required' => false,
        ],
        'data' => [
            'types' => [NotebookCell::class],
            'iterable' => true,
            'required' => false,
        ],
        'textContent' => [
            'types' => [NotebookDocumentCellContentChanges::class],
            'iterable' => true,
            'required' => false,
        ],
    ];

    /**
     * Changes to the cell structure to add or
     * remove cells.
     *
     * @var NotebookDocumentCellChangeStructure|null
     */
    public ?NotebookDocumentCellChangeStructure $structure;

    /**
     * Changes to notebook cells properties like its
     * kind, execution summary or metadata.
     *
     * @var list<NotebookCell>|null
     */
    public ?array $data;

    /**
     * Changes to the text content of notebook cells.
     *
     * @var list<NotebookDocumentCellContentChanges>|null
     */
    public ?array $textContent;

    /**
     * @param NotebookDocumentCellChangeStructure $structure changes to the cell structure to add or
     *                                                       remove cells
     * @param list<NotebookCell> $data changes to notebook cells properties like its
     *                                 kind, execution summary or metadata
     * @param list<NotebookDocumentCellContentChanges> $textContent changes to the text content of notebook cells
     */
    public function __construct(
        ?NotebookDocumentCellChangeStructure $structure = null,
        ?array $data = null,
        ?array $textContent = null,
    ) {
        $this->structure = $structure;
        $this->data = $data;
        $this->textContent = $textContent;
    }

    /**
     * @param array<string,mixed> $array
     */
    public static function fromArray(array $array, bool $allowUnknownKeys = false): self
    {
        return Deserializer::fromArray(self::class, $array, $allowUnknownKeys);
    }
}
