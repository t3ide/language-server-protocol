<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structure;

use T3IDE\LanguageServerProtocol\Utility\Deserializer;

/**
 * A change event for a notebook document.
 *
 * @since 3.17.0
 */
class NotebookDocumentChangeEvent extends LspBaseStructure
{
    public const PROPERTIES_DEFINITION = [
        'metadata' => [],
        'cells' => [
            'types' => [NotebookDocumentCellChanges::class],
            'iterable' => false,
            'required' => false,
        ],
    ];

    /**
     * The changed meta data if any.
     *
     * Note: should always be an object literal (e.g. LSPObject)
     *
     * @var array<string,mixed>|null
     */
    public ?array $metadata;

    /**
     * Changes to cells.
     *
     * @var NotebookDocumentCellChanges|null
     */
    public ?NotebookDocumentCellChanges $cells;

    /**
     * @param array<string,mixed> $metadata The changed meta data if any.
     *
     * Note: should always be an object literal (e.g. LSPObject)
     * @param NotebookDocumentCellChanges $cells Changes to cells
     */
    public function __construct(?array $metadata = null, ?NotebookDocumentCellChanges $cells = null)
    {
        $this->metadata = $metadata;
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
