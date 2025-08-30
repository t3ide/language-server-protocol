<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structure;

use T3IDE\LanguageServerProtocol\Utility\Deserializer;

/**
 * Defines the capabilities provided by the client.
 */
class ClientCapabilities extends LspBaseStructure
{
    public const PROPERTIES_DEFINITION = [
        'workspace' => [
            'types' => [WorkspaceClientCapabilities::class],
            'iterable' => false,
            'required' => false,
        ],
        'textDocument' => [
            'types' => [TextDocumentClientCapabilities::class],
            'iterable' => false,
            'required' => false,
        ],
        'notebookDocument' => [
            'types' => [NotebookDocumentClientCapabilities::class],
            'iterable' => false,
            'required' => false,
        ],
        'window' => [
            'types' => [WindowClientCapabilities::class],
            'iterable' => false,
            'required' => false,
        ],
        'general' => [
            'types' => [GeneralClientCapabilities::class],
            'iterable' => false,
            'required' => false,
        ],
        'experimental' => [],
    ];

    /**
     * Workspace specific client capabilities.
     *
     * @var WorkspaceClientCapabilities|null
     */
    public ?WorkspaceClientCapabilities $workspace;

    /**
     * Text document specific client capabilities.
     *
     * @var TextDocumentClientCapabilities|null
     */
    public ?TextDocumentClientCapabilities $textDocument;

    /**
     * Capabilities specific to the notebook document support.
     *
     * @since 3.17.0
     *
     * @var NotebookDocumentClientCapabilities|null
     */
    public ?NotebookDocumentClientCapabilities $notebookDocument;

    /**
     * Window specific client capabilities.
     *
     * @var WindowClientCapabilities|null
     */
    public ?WindowClientCapabilities $window;

    /**
     * General client capabilities.
     *
     * @since 3.16.0
     *
     * @var GeneralClientCapabilities|null
     */
    public ?GeneralClientCapabilities $general;

    /**
     * Experimental client capabilities.
     *
     * @var mixed|null
     */
    public mixed $experimental;

    /**
     * @param WorkspaceClientCapabilities $workspace workspace specific client capabilities
     * @param TextDocumentClientCapabilities $textDocument text document specific client capabilities
     * @param NotebookDocumentClientCapabilities $notebookDocument capabilities specific to the notebook document support
     *
     * @since 3.17.0
     *
     * @param WindowClientCapabilities $window window specific client capabilities
     * @param GeneralClientCapabilities $general general client capabilities
     *
     * @since 3.16.0
     *
     * @param mixed $experimental experimental client capabilities
     */
    public function __construct(
        ?WorkspaceClientCapabilities $workspace = null,
        ?TextDocumentClientCapabilities $textDocument = null,
        ?NotebookDocumentClientCapabilities $notebookDocument = null,
        ?WindowClientCapabilities $window = null,
        ?GeneralClientCapabilities $general = null,
        mixed $experimental = null,
    ) {
        $this->workspace = $workspace;
        $this->textDocument = $textDocument;
        $this->notebookDocument = $notebookDocument;
        $this->window = $window;
        $this->general = $general;
        $this->experimental = $experimental;
    }

    /**
     * @param array<string,mixed> $array
     */
    public static function fromArray(array $array, bool $allowUnknownKeys = false): self
    {
        return Deserializer::fromArray(self::class, $array, $allowUnknownKeys);
    }
}
