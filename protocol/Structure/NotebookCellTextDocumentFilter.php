<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structure;

use T3IDE\LanguageServerProtocol\Utility\Deserializer;

/**
 * A notebook cell text document filter denotes a cell text
 * document by different properties.
 *
 * @since 3.17.0
 */
class NotebookCellTextDocumentFilter extends LspBaseStructure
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
        'language' => [],
    ];

    /**
     * A filter that matches against the notebook
     * containing the notebook cell. If a string
     * value is provided it matches against the
     * notebook type. '*' matches every notebook.
     *
     * @var NotebookDocumentFilterNotebookType|NotebookDocumentFilterPattern|NotebookDocumentFilterScheme|string
     */
    public string|NotebookDocumentFilterNotebookType|NotebookDocumentFilterScheme|NotebookDocumentFilterPattern $notebook;

    /**
     * A language id like `python`.
     *
     * Will be matched against the language id of the
     * notebook cell document. '*' matches every language.
     *
     * @var string|null
     */
    public ?string $language;

    /**
     * @param NotebookDocumentFilterNotebookType|NotebookDocumentFilterPattern|NotebookDocumentFilterScheme|string $notebook A filter that matches against the notebook
     *                                                                                                                       containing the notebook cell. If a string
     *                                                                                                                       value is provided it matches against the
     *                                                                                                                       notebook type. '*' matches every notebook.
     * @param string $language A language id like `python`.
     *
     * Will be matched against the language id of the
     * notebook cell document. '*' matches every language.
     */
    public function __construct(
        string|NotebookDocumentFilterNotebookType|NotebookDocumentFilterScheme|NotebookDocumentFilterPattern $notebook,
        ?string $language = null,
    ) {
        $this->notebook = $notebook;
        $this->language = $language;
    }

    /**
     * @param array<string,mixed> $array
     */
    public static function fromArray(array $array, bool $allowUnknownKeys = false): self
    {
        return Deserializer::fromArray(self::class, $array, $allowUnknownKeys);
    }
}
