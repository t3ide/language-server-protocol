<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structure;

use T3IDE\LanguageServerProtocol\Enumeration\PositionEncodingKind;
use T3IDE\LanguageServerProtocol\Enumeration\TextDocumentSyncKind;
use T3IDE\LanguageServerProtocol\Utility\Deserializer;

/**
 * Defines the capabilities provided by a language
 * server.
 */
class ServerCapabilities extends LspBaseStructure
{
    public const PROPERTIES_DEFINITION = [
        'positionEncoding' => [],
        'textDocumentSync' => [
            'types' => [TextDocumentSyncOptions::class],
            'iterable' => false,
            'required' => false,
        ],
        'notebookDocumentSync' => [
            'types' => [
                NotebookDocumentSyncOptions::class,
                NotebookDocumentSyncRegistrationOptions::class,
            ],
            'iterable' => false,
            'required' => false,
        ],
        'completionProvider' => [
            'types' => [CompletionOptions::class],
            'iterable' => false,
            'required' => false,
        ],
        'hoverProvider' => [
            'types' => [HoverOptions::class],
            'iterable' => false,
            'required' => false,
        ],
        'signatureHelpProvider' => [
            'types' => [SignatureHelpOptions::class],
            'iterable' => false,
            'required' => false,
        ],
        'declarationProvider' => [
            'types' => [
                DeclarationOptions::class,
                DeclarationRegistrationOptions::class,
            ],
            'iterable' => false,
            'required' => false,
        ],
        'definitionProvider' => [
            'types' => [DefinitionOptions::class],
            'iterable' => false,
            'required' => false,
        ],
        'typeDefinitionProvider' => [
            'types' => [
                TypeDefinitionOptions::class,
                TypeDefinitionRegistrationOptions::class,
            ],
            'iterable' => false,
            'required' => false,
        ],
        'implementationProvider' => [
            'types' => [
                ImplementationOptions::class,
                ImplementationRegistrationOptions::class,
            ],
            'iterable' => false,
            'required' => false,
        ],
        'referencesProvider' => [
            'types' => [ReferenceOptions::class],
            'iterable' => false,
            'required' => false,
        ],
        'documentHighlightProvider' => [
            'types' => [DocumentHighlightOptions::class],
            'iterable' => false,
            'required' => false,
        ],
        'documentSymbolProvider' => [
            'types' => [DocumentSymbolOptions::class],
            'iterable' => false,
            'required' => false,
        ],
        'codeActionProvider' => [
            'types' => [CodeActionOptions::class],
            'iterable' => false,
            'required' => false,
        ],
        'codeLensProvider' => [
            'types' => [CodeLensOptions::class],
            'iterable' => false,
            'required' => false,
        ],
        'documentLinkProvider' => [
            'types' => [DocumentLinkOptions::class],
            'iterable' => false,
            'required' => false,
        ],
        'colorProvider' => [
            'types' => [
                DocumentColorOptions::class,
                DocumentColorRegistrationOptions::class,
            ],
            'iterable' => false,
            'required' => false,
        ],
        'workspaceSymbolProvider' => [
            'types' => [WorkspaceSymbolOptions::class],
            'iterable' => false,
            'required' => false,
        ],
        'documentFormattingProvider' => [
            'types' => [DocumentFormattingOptions::class],
            'iterable' => false,
            'required' => false,
        ],
        'documentRangeFormattingProvider' => [
            'types' => [DocumentRangeFormattingOptions::class],
            'iterable' => false,
            'required' => false,
        ],
        'documentOnTypeFormattingProvider' => [
            'types' => [DocumentOnTypeFormattingOptions::class],
            'iterable' => false,
            'required' => false,
        ],
        'renameProvider' => [
            'types' => [RenameOptions::class],
            'iterable' => false,
            'required' => false,
        ],
        'foldingRangeProvider' => [
            'types' => [
                FoldingRangeOptions::class,
                FoldingRangeRegistrationOptions::class,
            ],
            'iterable' => false,
            'required' => false,
        ],
        'selectionRangeProvider' => [
            'types' => [
                SelectionRangeOptions::class,
                SelectionRangeRegistrationOptions::class,
            ],
            'iterable' => false,
            'required' => false,
        ],
        'executeCommandProvider' => [
            'types' => [ExecuteCommandOptions::class],
            'iterable' => false,
            'required' => false,
        ],
        'callHierarchyProvider' => [
            'types' => [
                CallHierarchyOptions::class,
                CallHierarchyRegistrationOptions::class,
            ],
            'iterable' => false,
            'required' => false,
        ],
        'linkedEditingRangeProvider' => [
            'types' => [
                LinkedEditingRangeOptions::class,
                LinkedEditingRangeRegistrationOptions::class,
            ],
            'iterable' => false,
            'required' => false,
        ],
        'semanticTokensProvider' => [
            'types' => [
                SemanticTokensOptions::class,
                SemanticTokensRegistrationOptions::class,
            ],
            'iterable' => false,
            'required' => false,
        ],
        'monikerProvider' => [
            'types' => [
                MonikerOptions::class,
                MonikerRegistrationOptions::class,
            ],
            'iterable' => false,
            'required' => false,
        ],
        'typeHierarchyProvider' => [
            'types' => [
                TypeHierarchyOptions::class,
                TypeHierarchyRegistrationOptions::class,
            ],
            'iterable' => false,
            'required' => false,
        ],
        'inlineValueProvider' => [
            'types' => [
                InlineValueOptions::class,
                InlineValueRegistrationOptions::class,
            ],
            'iterable' => false,
            'required' => false,
        ],
        'inlayHintProvider' => [
            'types' => [
                InlayHintOptions::class,
                InlayHintRegistrationOptions::class,
            ],
            'iterable' => false,
            'required' => false,
        ],
        'diagnosticProvider' => [
            'types' => [
                DiagnosticOptions::class,
                DiagnosticRegistrationOptions::class,
            ],
            'iterable' => false,
            'required' => false,
        ],
        'inlineCompletionProvider' => [
            'types' => [InlineCompletionOptions::class],
            'iterable' => false,
            'required' => false,
        ],
        'workspace' => [
            'types' => [WorkspaceOptions::class],
            'iterable' => false,
            'required' => false,
        ],
        'experimental' => [],
    ];

    /**
     * The position encoding the server picked from the encodings offered
     * by the client via the client capability `general.positionEncodings`.
     *
     * If the client didn't provide any position encodings the only valid
     * value that a server can return is 'utf-16'.
     *
     * If omitted it defaults to 'utf-16'.
     *
     * @since 3.17.0
     *
     * @var PositionEncodingKind|string|null
     */
    public string|\T3IDE\LanguageServerProtocol\Enumeration\PositionEncodingKind|null $positionEncoding;

    /**
     * Defines how text documents are synced. Is either a detailed structure
     * defining each notification or for backwards compatibility the
     * TextDocumentSyncKind number.
     *
     * @var TextDocumentSyncKind|TextDocumentSyncOptions|null
     */
    public TextDocumentSyncOptions|\T3IDE\LanguageServerProtocol\Enumeration\TextDocumentSyncKind|null $textDocumentSync;

    /**
     * Defines how notebook documents are synced.
     *
     * @since 3.17.0
     *
     * @var NotebookDocumentSyncOptions|NotebookDocumentSyncRegistrationOptions|null
     */
    public NotebookDocumentSyncOptions|NotebookDocumentSyncRegistrationOptions|null $notebookDocumentSync;

    /**
     * The server provides completion support.
     *
     * @var CompletionOptions|null
     */
    public ?CompletionOptions $completionProvider;

    /**
     * The server provides hover support.
     *
     * @var bool|HoverOptions|null
     */
    public bool|HoverOptions|null $hoverProvider;

    /**
     * The server provides signature help support.
     *
     * @var SignatureHelpOptions|null
     */
    public ?SignatureHelpOptions $signatureHelpProvider;

    /**
     * The server provides Goto Declaration support.
     *
     * @var bool|DeclarationOptions|DeclarationRegistrationOptions|null
     */
    public bool|DeclarationOptions|DeclarationRegistrationOptions|null $declarationProvider;

    /**
     * The server provides goto definition support.
     *
     * @var bool|DefinitionOptions|null
     */
    public bool|DefinitionOptions|null $definitionProvider;

    /**
     * The server provides Goto Type Definition support.
     *
     * @var bool|TypeDefinitionOptions|TypeDefinitionRegistrationOptions|null
     */
    public bool|TypeDefinitionOptions|TypeDefinitionRegistrationOptions|null $typeDefinitionProvider;

    /**
     * The server provides Goto Implementation support.
     *
     * @var bool|ImplementationOptions|ImplementationRegistrationOptions|null
     */
    public bool|ImplementationOptions|ImplementationRegistrationOptions|null $implementationProvider;

    /**
     * The server provides find references support.
     *
     * @var bool|ReferenceOptions|null
     */
    public bool|ReferenceOptions|null $referencesProvider;

    /**
     * The server provides document highlight support.
     *
     * @var bool|DocumentHighlightOptions|null
     */
    public bool|DocumentHighlightOptions|null $documentHighlightProvider;

    /**
     * The server provides document symbol support.
     *
     * @var bool|DocumentSymbolOptions|null
     */
    public bool|DocumentSymbolOptions|null $documentSymbolProvider;

    /**
     * The server provides code actions. CodeActionOptions may only be
     * specified if the client states that it supports
     * `codeActionLiteralSupport` in its initial `initialize` request.
     *
     * @var bool|CodeActionOptions|null
     */
    public bool|CodeActionOptions|null $codeActionProvider;

    /**
     * The server provides code lens.
     *
     * @var CodeLensOptions|null
     */
    public ?CodeLensOptions $codeLensProvider;

    /**
     * The server provides document link support.
     *
     * @var DocumentLinkOptions|null
     */
    public ?DocumentLinkOptions $documentLinkProvider;

    /**
     * The server provides color provider support.
     *
     * @var bool|DocumentColorOptions|DocumentColorRegistrationOptions|null
     */
    public bool|DocumentColorOptions|DocumentColorRegistrationOptions|null $colorProvider;

    /**
     * The server provides workspace symbol support.
     *
     * @var bool|WorkspaceSymbolOptions|null
     */
    public bool|WorkspaceSymbolOptions|null $workspaceSymbolProvider;

    /**
     * The server provides document formatting.
     *
     * @var bool|DocumentFormattingOptions|null
     */
    public bool|DocumentFormattingOptions|null $documentFormattingProvider;

    /**
     * The server provides document range formatting.
     *
     * @var bool|DocumentRangeFormattingOptions|null
     */
    public bool|DocumentRangeFormattingOptions|null $documentRangeFormattingProvider;

    /**
     * The server provides document formatting on typing.
     *
     * @var DocumentOnTypeFormattingOptions|null
     */
    public ?DocumentOnTypeFormattingOptions $documentOnTypeFormattingProvider;

    /**
     * The server provides rename support. RenameOptions may only be
     * specified if the client states that it supports
     * `prepareSupport` in its initial `initialize` request.
     *
     * @var bool|RenameOptions|null
     */
    public bool|RenameOptions|null $renameProvider;

    /**
     * The server provides folding provider support.
     *
     * @var bool|FoldingRangeOptions|FoldingRangeRegistrationOptions|null
     */
    public bool|FoldingRangeOptions|FoldingRangeRegistrationOptions|null $foldingRangeProvider;

    /**
     * The server provides selection range support.
     *
     * @var bool|SelectionRangeOptions|SelectionRangeRegistrationOptions|null
     */
    public bool|SelectionRangeOptions|SelectionRangeRegistrationOptions|null $selectionRangeProvider;

    /**
     * The server provides execute command support.
     *
     * @var ExecuteCommandOptions|null
     */
    public ?ExecuteCommandOptions $executeCommandProvider;

    /**
     * The server provides call hierarchy support.
     *
     * @since 3.16.0
     *
     * @var bool|CallHierarchyOptions|CallHierarchyRegistrationOptions|null
     */
    public bool|CallHierarchyOptions|CallHierarchyRegistrationOptions|null $callHierarchyProvider;

    /**
     * The server provides linked editing range support.
     *
     * @since 3.16.0
     *
     * @var bool|LinkedEditingRangeOptions|LinkedEditingRangeRegistrationOptions|null
     */
    public bool|LinkedEditingRangeOptions|LinkedEditingRangeRegistrationOptions|null $linkedEditingRangeProvider;

    /**
     * The server provides semantic tokens support.
     *
     * @since 3.16.0
     *
     * @var SemanticTokensOptions|SemanticTokensRegistrationOptions|null
     */
    public SemanticTokensOptions|SemanticTokensRegistrationOptions|null $semanticTokensProvider;

    /**
     * The server provides moniker support.
     *
     * @since 3.16.0
     *
     * @var bool|MonikerOptions|MonikerRegistrationOptions|null
     */
    public bool|MonikerOptions|MonikerRegistrationOptions|null $monikerProvider;

    /**
     * The server provides type hierarchy support.
     *
     * @since 3.17.0
     *
     * @var bool|TypeHierarchyOptions|TypeHierarchyRegistrationOptions|null
     */
    public bool|TypeHierarchyOptions|TypeHierarchyRegistrationOptions|null $typeHierarchyProvider;

    /**
     * The server provides inline values.
     *
     * @since 3.17.0
     *
     * @var bool|InlineValueOptions|InlineValueRegistrationOptions|null
     */
    public bool|InlineValueOptions|InlineValueRegistrationOptions|null $inlineValueProvider;

    /**
     * The server provides inlay hints.
     *
     * @since 3.17.0
     *
     * @var bool|InlayHintOptions|InlayHintRegistrationOptions|null
     */
    public bool|InlayHintOptions|InlayHintRegistrationOptions|null $inlayHintProvider;

    /**
     * The server has support for pull model diagnostics.
     *
     * @since 3.17.0
     *
     * @var DiagnosticOptions|DiagnosticRegistrationOptions|null
     */
    public DiagnosticOptions|DiagnosticRegistrationOptions|null $diagnosticProvider;

    /**
     * Inline completion options used during static registration.
     *
     * @since 3.18.0
     *
     * @proposed
     *
     * @todo is proposed and may be changed
     *
     * @var bool|InlineCompletionOptions|null
     */
    public bool|InlineCompletionOptions|null $inlineCompletionProvider;

    /**
     * Workspace specific server capabilities.
     *
     * @var WorkspaceOptions|null
     */
    public ?WorkspaceOptions $workspace;

    /**
     * Experimental server capabilities.
     *
     * @var mixed|null
     */
    public mixed $experimental;

    /**
     * @param PositionEncodingKind|string $positionEncoding The position encoding the server picked from the encodings offered
     *                                                      by the client via the client capability `general.positionEncodings`.
     *
     * If the client didn't provide any position encodings the only valid
     * value that a server can return is 'utf-16'.
     *
     * If omitted it defaults to 'utf-16'.
     *
     * @since 3.17.0
     *
     * @param TextDocumentSyncKind|TextDocumentSyncOptions $textDocumentSync Defines how text documents are synced. Is either a detailed structure
     *                                                                       defining each notification or for backwards compatibility the
     *                                                                       TextDocumentSyncKind number.
     * @param NotebookDocumentSyncOptions|NotebookDocumentSyncRegistrationOptions $notebookDocumentSync defines how notebook documents are synced
     *
     * @since 3.17.0
     *
     * @param CompletionOptions $completionProvider the server provides completion support
     * @param bool|HoverOptions $hoverProvider the server provides hover support
     * @param SignatureHelpOptions $signatureHelpProvider the server provides signature help support
     * @param bool|DeclarationOptions|DeclarationRegistrationOptions $declarationProvider the server provides Goto Declaration support
     * @param bool|DefinitionOptions $definitionProvider the server provides goto definition support
     * @param bool|TypeDefinitionOptions|TypeDefinitionRegistrationOptions $typeDefinitionProvider the server provides Goto Type Definition support
     * @param bool|ImplementationOptions|ImplementationRegistrationOptions $implementationProvider the server provides Goto Implementation support
     * @param bool|ReferenceOptions $referencesProvider the server provides find references support
     * @param bool|DocumentHighlightOptions $documentHighlightProvider the server provides document highlight support
     * @param bool|DocumentSymbolOptions $documentSymbolProvider the server provides document symbol support
     * @param bool|CodeActionOptions $codeActionProvider The server provides code actions. CodeActionOptions may only be
     *                                                   specified if the client states that it supports
     *                                                   `codeActionLiteralSupport` in its initial `initialize` request.
     * @param CodeLensOptions $codeLensProvider the server provides code lens
     * @param DocumentLinkOptions $documentLinkProvider the server provides document link support
     * @param bool|DocumentColorOptions|DocumentColorRegistrationOptions $colorProvider the server provides color provider support
     * @param bool|WorkspaceSymbolOptions $workspaceSymbolProvider the server provides workspace symbol support
     * @param bool|DocumentFormattingOptions $documentFormattingProvider the server provides document formatting
     * @param bool|DocumentRangeFormattingOptions $documentRangeFormattingProvider the server provides document range formatting
     * @param DocumentOnTypeFormattingOptions $documentOnTypeFormattingProvider the server provides document formatting on typing
     * @param bool|RenameOptions $renameProvider The server provides rename support. RenameOptions may only be
     *                                           specified if the client states that it supports
     *                                           `prepareSupport` in its initial `initialize` request.
     * @param bool|FoldingRangeOptions|FoldingRangeRegistrationOptions $foldingRangeProvider the server provides folding provider support
     * @param bool|SelectionRangeOptions|SelectionRangeRegistrationOptions $selectionRangeProvider the server provides selection range support
     * @param ExecuteCommandOptions $executeCommandProvider the server provides execute command support
     * @param bool|CallHierarchyOptions|CallHierarchyRegistrationOptions $callHierarchyProvider the server provides call hierarchy support
     *
     * @since 3.16.0
     *
     * @param bool|LinkedEditingRangeOptions|LinkedEditingRangeRegistrationOptions $linkedEditingRangeProvider the server provides linked editing range support
     *
     * @since 3.16.0
     *
     * @param SemanticTokensOptions|SemanticTokensRegistrationOptions $semanticTokensProvider the server provides semantic tokens support
     *
     * @since 3.16.0
     *
     * @param bool|MonikerOptions|MonikerRegistrationOptions $monikerProvider the server provides moniker support
     *
     * @since 3.16.0
     *
     * @param bool|TypeHierarchyOptions|TypeHierarchyRegistrationOptions $typeHierarchyProvider the server provides type hierarchy support
     *
     * @since 3.17.0
     *
     * @param bool|InlineValueOptions|InlineValueRegistrationOptions $inlineValueProvider the server provides inline values
     *
     * @since 3.17.0
     *
     * @param bool|InlayHintOptions|InlayHintRegistrationOptions $inlayHintProvider the server provides inlay hints
     *
     * @since 3.17.0
     *
     * @param DiagnosticOptions|DiagnosticRegistrationOptions $diagnosticProvider the server has support for pull model diagnostics
     *
     * @since 3.17.0
     *
     * @param bool|InlineCompletionOptions $inlineCompletionProvider inline completion options used during static registration
     *
     * @since 3.18.0
     *
     * @proposed
     *
     * @param WorkspaceOptions $workspace workspace specific server capabilities
     * @param mixed $experimental experimental server capabilities
     */
    public function __construct(
        string|PositionEncodingKind|null $positionEncoding = null,
        TextDocumentSyncOptions|TextDocumentSyncKind|null $textDocumentSync = null,
        NotebookDocumentSyncOptions|NotebookDocumentSyncRegistrationOptions|null $notebookDocumentSync = null,
        ?CompletionOptions $completionProvider = null,
        bool|HoverOptions|null $hoverProvider = null,
        ?SignatureHelpOptions $signatureHelpProvider = null,
        bool|DeclarationOptions|DeclarationRegistrationOptions|null $declarationProvider = null,
        bool|DefinitionOptions|null $definitionProvider = null,
        bool|TypeDefinitionOptions|TypeDefinitionRegistrationOptions|null $typeDefinitionProvider = null,
        bool|ImplementationOptions|ImplementationRegistrationOptions|null $implementationProvider = null,
        bool|ReferenceOptions|null $referencesProvider = null,
        bool|DocumentHighlightOptions|null $documentHighlightProvider = null,
        bool|DocumentSymbolOptions|null $documentSymbolProvider = null,
        bool|CodeActionOptions|null $codeActionProvider = null,
        ?CodeLensOptions $codeLensProvider = null,
        ?DocumentLinkOptions $documentLinkProvider = null,
        bool|DocumentColorOptions|DocumentColorRegistrationOptions|null $colorProvider = null,
        bool|WorkspaceSymbolOptions|null $workspaceSymbolProvider = null,
        bool|DocumentFormattingOptions|null $documentFormattingProvider = null,
        bool|DocumentRangeFormattingOptions|null $documentRangeFormattingProvider = null,
        ?DocumentOnTypeFormattingOptions $documentOnTypeFormattingProvider = null,
        bool|RenameOptions|null $renameProvider = null,
        bool|FoldingRangeOptions|FoldingRangeRegistrationOptions|null $foldingRangeProvider = null,
        bool|SelectionRangeOptions|SelectionRangeRegistrationOptions|null $selectionRangeProvider = null,
        ?ExecuteCommandOptions $executeCommandProvider = null,
        bool|CallHierarchyOptions|CallHierarchyRegistrationOptions|null $callHierarchyProvider = null,
        bool|LinkedEditingRangeOptions|LinkedEditingRangeRegistrationOptions|null $linkedEditingRangeProvider = null,
        SemanticTokensOptions|SemanticTokensRegistrationOptions|null $semanticTokensProvider = null,
        bool|MonikerOptions|MonikerRegistrationOptions|null $monikerProvider = null,
        bool|TypeHierarchyOptions|TypeHierarchyRegistrationOptions|null $typeHierarchyProvider = null,
        bool|InlineValueOptions|InlineValueRegistrationOptions|null $inlineValueProvider = null,
        bool|InlayHintOptions|InlayHintRegistrationOptions|null $inlayHintProvider = null,
        DiagnosticOptions|DiagnosticRegistrationOptions|null $diagnosticProvider = null,
        bool|InlineCompletionOptions|null $inlineCompletionProvider = null,
        ?WorkspaceOptions $workspace = null,
        mixed $experimental = null,
    ) {
        $this->positionEncoding = $positionEncoding;
        $this->textDocumentSync = $textDocumentSync;
        $this->notebookDocumentSync = $notebookDocumentSync;
        $this->completionProvider = $completionProvider;
        $this->hoverProvider = $hoverProvider;
        $this->signatureHelpProvider = $signatureHelpProvider;
        $this->declarationProvider = $declarationProvider;
        $this->definitionProvider = $definitionProvider;
        $this->typeDefinitionProvider = $typeDefinitionProvider;
        $this->implementationProvider = $implementationProvider;
        $this->referencesProvider = $referencesProvider;
        $this->documentHighlightProvider = $documentHighlightProvider;
        $this->documentSymbolProvider = $documentSymbolProvider;
        $this->codeActionProvider = $codeActionProvider;
        $this->codeLensProvider = $codeLensProvider;
        $this->documentLinkProvider = $documentLinkProvider;
        $this->colorProvider = $colorProvider;
        $this->workspaceSymbolProvider = $workspaceSymbolProvider;
        $this->documentFormattingProvider = $documentFormattingProvider;
        $this->documentRangeFormattingProvider = $documentRangeFormattingProvider;
        $this->documentOnTypeFormattingProvider = $documentOnTypeFormattingProvider;
        $this->renameProvider = $renameProvider;
        $this->foldingRangeProvider = $foldingRangeProvider;
        $this->selectionRangeProvider = $selectionRangeProvider;
        $this->executeCommandProvider = $executeCommandProvider;
        $this->callHierarchyProvider = $callHierarchyProvider;
        $this->linkedEditingRangeProvider = $linkedEditingRangeProvider;
        $this->semanticTokensProvider = $semanticTokensProvider;
        $this->monikerProvider = $monikerProvider;
        $this->typeHierarchyProvider = $typeHierarchyProvider;
        $this->inlineValueProvider = $inlineValueProvider;
        $this->inlayHintProvider = $inlayHintProvider;
        $this->diagnosticProvider = $diagnosticProvider;
        $this->inlineCompletionProvider = $inlineCompletionProvider;
        $this->workspace = $workspace;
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
