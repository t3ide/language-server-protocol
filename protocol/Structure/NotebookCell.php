<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structure;

use T3IDE\LanguageServerProtocol\Enumeration\NotebookCellKind;
use T3IDE\LanguageServerProtocol\Utility\Deserializer;

/**
 * A notebook cell.
 *
 * A cell's document URI must be unique across ALL notebook
 * cells and can therefore be used to uniquely identify a
 * notebook cell or the cell's text document.
 *
 * @since 3.17.0
 */
class NotebookCell extends LspBaseStructure
{
    public const PROPERTIES_DEFINITION = [
        'kind' => [
            'enum' => NotebookCellKind::class,
            'iterable' => false,
            'required' => true,
        ],
        'document' => ['required' => true],
        'metadata' => [],
        'executionSummary' => [
            'types' => [ExecutionSummary::class],
            'iterable' => false,
            'required' => false,
        ],
    ];

    /**
     * The cell's kind.
     *
     * @var NotebookCellKind
     */
    public NotebookCellKind $kind;

    /**
     * The URI of the cell's text document
     * content.
     *
     * @var string
     */
    public string $document;

    /**
     * Additional metadata stored with the cell.
     *
     * Note: should always be an object literal (e.g. LSPObject)
     *
     * @var array<string,mixed>|null
     */
    public ?array $metadata;

    /**
     * Additional execution summary information
     * if supported by the client.
     *
     * @var ExecutionSummary|null
     */
    public ?ExecutionSummary $executionSummary;

    /**
     * @param NotebookCellKind $kind The cell's kind
     * @param string $document the URI of the cell's text document
     *                         content
     * @param array<string,mixed> $metadata Additional metadata stored with the cell.
     *
     * Note: should always be an object literal (e.g. LSPObject)
     * @param ExecutionSummary $executionSummary additional execution summary information
     *                                           if supported by the client
     */
    public function __construct(
        NotebookCellKind $kind,
        string $document,
        ?array $metadata = null,
        ?ExecutionSummary $executionSummary = null,
    ) {
        $this->kind = $kind;
        $this->document = $document ? urldecode($document) : $document;
        $this->metadata = $metadata;
        $this->executionSummary = $executionSummary;
    }

    /**
     * @param array<string,mixed> $array
     */
    public static function fromArray(array $array, bool $allowUnknownKeys = false): self
    {
        return Deserializer::fromArray(self::class, $array, $allowUnknownKeys);
    }
}
