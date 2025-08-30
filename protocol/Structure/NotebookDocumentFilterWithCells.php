<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structure;

use T3IDE\LanguageServerProtocol\Utility\Deserializer;

/**
 * @since 3.18.0
 */
class NotebookDocumentFilterWithCells extends LspBaseStructure
{
    public const PROPERTIES_DEFINITION = [
        'cells' => [
            'types' => [NotebookCellLanguage::class],
            'iterable' => true,
            'required' => true,
        ],
        'notebook' => [
            'types' => [
                NotebookDocumentFilterNotebookType::class,
                NotebookDocumentFilterScheme::class,
                NotebookDocumentFilterPattern::class,
            ],
            'iterable' => false,
            'required' => false,
        ],
    ];

    /**
     * The cells of the matching notebook to be synced.
     *
     * @var list<NotebookCellLanguage>
     */
    public array $cells;

    /**
     * The notebook to be synced If a string
     * value is provided it matches against the
     * notebook type. '*' matches every notebook.
     *
     * @var NotebookDocumentFilterNotebookType|NotebookDocumentFilterPattern|NotebookDocumentFilterScheme|string|null
     */
    public string|NotebookDocumentFilterNotebookType|NotebookDocumentFilterScheme|NotebookDocumentFilterPattern|null $notebook;

    /**
     * @param list<NotebookCellLanguage> $cells the cells of the matching notebook to be synced
     * @param NotebookDocumentFilterNotebookType|NotebookDocumentFilterPattern|NotebookDocumentFilterScheme|string $notebook The notebook to be synced If a string
     *                                                                                                                       value is provided it matches against the
     *                                                                                                                       notebook type. '*' matches every notebook.
     */
    public function __construct(
        array $cells,
        string|NotebookDocumentFilterNotebookType|NotebookDocumentFilterScheme|NotebookDocumentFilterPattern|null $notebook = null,
    ) {
        $this->cells = $cells;
        $this->notebook = $notebook;
    }

    /**
     * @param array<string,mixed> $array
     */
    public static function fromArray(array $array, bool $allowUnknownKeys = false): self
    {
        return Deserializer::fromArray(self::class, $array, $allowUnknownKeys);
    }
}
