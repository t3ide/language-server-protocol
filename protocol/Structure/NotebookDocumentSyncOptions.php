<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structure;

use T3IDE\LanguageServerProtocol\Utility\Deserializer;

/**
 * Options specific to a notebook plus its cells
 * to be synced to the server.
 *
 * If a selector provides a notebook document
 * filter but no cell selector all cells of a
 * matching notebook document will be synced.
 *
 * If a selector provides no notebook document
 * filter but only a cell selector all notebook
 * document that contain at least one matching
 * cell will be synced.
 *
 * @since 3.17.0
 */
class NotebookDocumentSyncOptions extends LspBaseStructure
{
    public const PROPERTIES_DEFINITION = [
        'notebookSelector' => [
            'types' => [
                NotebookDocumentFilterWithNotebook::class,
                NotebookDocumentFilterWithCells::class,
            ],
            'iterable' => true,
            'required' => true,
        ],
        'save' => [],
    ];

    /**
     * The notebooks to be synced.
     *
     * @var list<NotebookDocumentFilterWithCells|NotebookDocumentFilterWithNotebook>
     */
    public array $notebookSelector;

    /**
     * Whether save notification should be forwarded to
     * the server. Will only be honored if mode === `notebook`.
     *
     * @var bool|null
     */
    public ?bool $save;

    /**
     * @param list<NotebookDocumentFilterWithCells|NotebookDocumentFilterWithNotebook> $notebookSelector The notebooks to be synced
     * @param bool $save Whether save notification should be forwarded to
     *                   the server. Will only be honored if mode === `notebook`.
     */
    public function __construct(array $notebookSelector, ?bool $save = null)
    {
        $this->notebookSelector = $notebookSelector;
        $this->save = $save;
    }

    /**
     * @param array<string,mixed> $array
     */
    public static function fromArray(array $array, bool $allowUnknownKeys = false): self
    {
        return Deserializer::fromArray(self::class, $array, $allowUnknownKeys);
    }
}
