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
class NotebookDocumentFilterWithNotebook extends LspBaseStructure
{
    public const PROPERTIES_DEFINITION = [
        'notebook' => [
            'types' => [
                NotebookDocumentFilterNotebookType::class,
                NotebookDocumentFilterScheme::class,
                NotebookDocumentFilterPattern::class,
            ],
            'iterable' => false,
            'required' => true,
        ],
        'cells' => [
            'types' => [NotebookCellLanguage::class],
            'iterable' => true,
            'required' => false,
        ],
    ];

    /**
     * The notebook to be synced If a string
     * value is provided it matches against the
     * notebook type. '*' matches every notebook.
     *
     * @var NotebookDocumentFilterNotebookType|NotebookDocumentFilterPattern|NotebookDocumentFilterScheme|string
     */
    public string|NotebookDocumentFilterNotebookType|NotebookDocumentFilterScheme|NotebookDocumentFilterPattern $notebook;

    /**
     * The cells of the matching notebook to be synced.
     *
     * @var list<NotebookCellLanguage>|null
     */
    public ?array $cells;

    /**
     * @param NotebookDocumentFilterNotebookType|NotebookDocumentFilterPattern|NotebookDocumentFilterScheme|string $notebook The notebook to be synced If a string
     *                                                                                                                       value is provided it matches against the
     *                                                                                                                       notebook type. '*' matches every notebook.
     * @param list<NotebookCellLanguage> $cells the cells of the matching notebook to be synced
     */
    public function __construct(
        string|NotebookDocumentFilterNotebookType|NotebookDocumentFilterScheme|NotebookDocumentFilterPattern $notebook,
        ?array $cells = null,
    ) {
        $this->notebook = $notebook;
        $this->cells = $cells;
    }

    /**
     * @param array<string,mixed> $array
     */
    public static function fromArray(array $array, bool $allowUnknownKeys = false): self
    {
        return Deserializer::fromArray(self::class, $array, $allowUnknownKeys);
    }
}
