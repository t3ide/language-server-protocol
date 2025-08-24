<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structures;

use T3IDE\LanguageServerProtocol\Utility\Deserializer;

/**
 * Text document specific client capabilities.
 */
readonly class TextDocumentClientCapabilities
{
    public const PROPERTIES_DEFINITION = [
        'synchronization' => [
            'types' => [TextDocumentSyncClientCapabilities::class],
            'iterable' => false,
        ],
        'filters' => [
            'types' => [TextDocumentFilterClientCapabilities::class],
            'iterable' => false,
        ],
        'completion' => [
            'types' => [CompletionClientCapabilities::class],
            'iterable' => false,
        ],
        'hover' => [
            'types' => [HoverClientCapabilities::class],
            'iterable' => false,
        ],
        'signatureHelp' => [
            'types' => [SignatureHelpClientCapabilities::class],
            'iterable' => false,
        ],
        'declaration' => [
            'types' => [DeclarationClientCapabilities::class],
            'iterable' => false,
        ],
        'definition' => [
            'types' => [DefinitionClientCapabilities::class],
            'iterable' => false,
        ],
        'typeDefinition' => [
            'types' => [TypeDefinitionClientCapabilities::class],
            'iterable' => false,
        ],
        'implementation' => [
            'types' => [ImplementationClientCapabilities::class],
            'iterable' => false,
        ],
        'references' => [
            'types' => [ReferenceClientCapabilities::class],
            'iterable' => false,
        ],
        'documentHighlight' => [
            'types' => [DocumentHighlightClientCapabilities::class],
            'iterable' => false,
        ],
        'documentSymbol' => [
            'types' => [DocumentSymbolClientCapabilities::class],
            'iterable' => false,
        ],
        'codeAction' => [
            'types' => [CodeActionClientCapabilities::class],
            'iterable' => false,
        ],
        'codeLens' => [
            'types' => [CodeLensClientCapabilities::class],
            'iterable' => false,
        ],
        'documentLink' => [
            'types' => [DocumentLinkClientCapabilities::class],
            'iterable' => false,
        ],
        'colorProvider' => [
            'types' => [DocumentColorClientCapabilities::class],
            'iterable' => false,
        ],
        'formatting' => [
            'types' => [DocumentFormattingClientCapabilities::class],
            'iterable' => false,
        ],
        'rangeFormatting' => [
            'types' => [DocumentRangeFormattingClientCapabilities::class],
            'iterable' => false,
        ],
        'onTypeFormatting' => [
            'types' => [DocumentOnTypeFormattingClientCapabilities::class],
            'iterable' => false,
        ],
        'rename' => [
            'types' => [RenameClientCapabilities::class],
            'iterable' => false,
        ],
        'foldingRange' => [
            'types' => [FoldingRangeClientCapabilities::class],
            'iterable' => false,
        ],
        'selectionRange' => [
            'types' => [SelectionRangeClientCapabilities::class],
            'iterable' => false,
        ],
        'publishDiagnostics' => [
            'types' => [PublishDiagnosticsClientCapabilities::class],
            'iterable' => false,
        ],
        'callHierarchy' => [
            'types' => [CallHierarchyClientCapabilities::class],
            'iterable' => false,
        ],
        'semanticTokens' => [
            'types' => [SemanticTokensClientCapabilities::class],
            'iterable' => false,
        ],
        'linkedEditingRange' => [
            'types' => [LinkedEditingRangeClientCapabilities::class],
            'iterable' => false,
        ],
        'moniker' => [
            'types' => [MonikerClientCapabilities::class],
            'iterable' => false,
        ],
        'typeHierarchy' => [
            'types' => [TypeHierarchyClientCapabilities::class],
            'iterable' => false,
        ],
        'inlineValue' => [
            'types' => [InlineValueClientCapabilities::class],
            'iterable' => false,
        ],
        'inlayHint' => [
            'types' => [InlayHintClientCapabilities::class],
            'iterable' => false,
        ],
        'diagnostic' => [
            'types' => [DiagnosticClientCapabilities::class],
            'iterable' => false,
        ],
        'inlineCompletion' => [
            'types' => [InlineCompletionClientCapabilities::class],
            'iterable' => false,
        ],
    ];

    /**
     * Defines which synchronization capabilities the client supports.
     */
    public ?TextDocumentSyncClientCapabilities $synchronization;

    /**
     * Defines which filters the client supports.
     *
     * @since 3.18.0
     */
    public ?TextDocumentFilterClientCapabilities $filters;

    /**
     * Capabilities specific to the `textDocument/completion` request.
     */
    public ?CompletionClientCapabilities $completion;

    /**
     * Capabilities specific to the `textDocument/hover` request.
     */
    public ?HoverClientCapabilities $hover;

    /**
     * Capabilities specific to the `textDocument/signatureHelp` request.
     */
    public ?SignatureHelpClientCapabilities $signatureHelp;

    /**
     * Capabilities specific to the `textDocument/declaration` request.
     *
     * @since 3.14.0
     */
    public ?DeclarationClientCapabilities $declaration;

    /**
     * Capabilities specific to the `textDocument/definition` request.
     */
    public ?DefinitionClientCapabilities $definition;

    /**
     * Capabilities specific to the `textDocument/typeDefinition` request.
     *
     * @since 3.6.0
     */
    public ?TypeDefinitionClientCapabilities $typeDefinition;

    /**
     * Capabilities specific to the `textDocument/implementation` request.
     *
     * @since 3.6.0
     */
    public ?ImplementationClientCapabilities $implementation;

    /**
     * Capabilities specific to the `textDocument/references` request.
     */
    public ?ReferenceClientCapabilities $references;

    /**
     * Capabilities specific to the `textDocument/documentHighlight` request.
     */
    public ?DocumentHighlightClientCapabilities $documentHighlight;

    /**
     * Capabilities specific to the `textDocument/documentSymbol` request.
     */
    public ?DocumentSymbolClientCapabilities $documentSymbol;

    /**
     * Capabilities specific to the `textDocument/codeAction` request.
     */
    public ?CodeActionClientCapabilities $codeAction;

    /**
     * Capabilities specific to the `textDocument/codeLens` request.
     */
    public ?CodeLensClientCapabilities $codeLens;

    /**
     * Capabilities specific to the `textDocument/documentLink` request.
     */
    public ?DocumentLinkClientCapabilities $documentLink;

    /**
     * Capabilities specific to the `textDocument/documentColor` and the
     * `textDocument/colorPresentation` request.
     *
     * @since 3.6.0
     */
    public ?DocumentColorClientCapabilities $colorProvider;

    /**
     * Capabilities specific to the `textDocument/formatting` request.
     */
    public ?DocumentFormattingClientCapabilities $formatting;

    /**
     * Capabilities specific to the `textDocument/rangeFormatting` request.
     */
    public ?DocumentRangeFormattingClientCapabilities $rangeFormatting;

    /**
     * Capabilities specific to the `textDocument/onTypeFormatting` request.
     */
    public ?DocumentOnTypeFormattingClientCapabilities $onTypeFormatting;

    /**
     * Capabilities specific to the `textDocument/rename` request.
     */
    public ?RenameClientCapabilities $rename;

    /**
     * Capabilities specific to the `textDocument/foldingRange` request.
     *
     * @since 3.10.0
     */
    public ?FoldingRangeClientCapabilities $foldingRange;

    /**
     * Capabilities specific to the `textDocument/selectionRange` request.
     *
     * @since 3.15.0
     */
    public ?SelectionRangeClientCapabilities $selectionRange;

    /**
     * Capabilities specific to the `textDocument/publishDiagnostics` notification.
     */
    public ?PublishDiagnosticsClientCapabilities $publishDiagnostics;

    /**
     * Capabilities specific to the various call hierarchy requests.
     *
     * @since 3.16.0
     */
    public ?CallHierarchyClientCapabilities $callHierarchy;

    /**
     * Capabilities specific to the various semantic token request.
     *
     * @since 3.16.0
     */
    public ?SemanticTokensClientCapabilities $semanticTokens;

    /**
     * Capabilities specific to the `textDocument/linkedEditingRange` request.
     *
     * @since 3.16.0
     */
    public ?LinkedEditingRangeClientCapabilities $linkedEditingRange;

    /**
     * Client capabilities specific to the `textDocument/moniker` request.
     *
     * @since 3.16.0
     */
    public ?MonikerClientCapabilities $moniker;

    /**
     * Capabilities specific to the various type hierarchy requests.
     *
     * @since 3.17.0
     */
    public ?TypeHierarchyClientCapabilities $typeHierarchy;

    /**
     * Capabilities specific to the `textDocument/inlineValue` request.
     *
     * @since 3.17.0
     */
    public ?InlineValueClientCapabilities $inlineValue;

    /**
     * Capabilities specific to the `textDocument/inlayHint` request.
     *
     * @since 3.17.0
     */
    public ?InlayHintClientCapabilities $inlayHint;

    /**
     * Capabilities specific to the diagnostic pull model.
     *
     * @since 3.17.0
     */
    public ?DiagnosticClientCapabilities $diagnostic;

    /**
     * Client capabilities specific to inline completions.
     *
     * @since 3.18.0
     *
     * @proposed
     */
    public ?InlineCompletionClientCapabilities $inlineCompletion;

    /**
     * @param TextDocumentSyncClientCapabilities $synchronization defines which synchronization capabilities the client supports
     * @param TextDocumentFilterClientCapabilities $filters defines which filters the client supports
     *
     * @since 3.18.0
     *
     * @param CompletionClientCapabilities $completion capabilities specific to the `textDocument/completion` request
     * @param HoverClientCapabilities $hover capabilities specific to the `textDocument/hover` request
     * @param SignatureHelpClientCapabilities $signatureHelp capabilities specific to the `textDocument/signatureHelp` request
     * @param DeclarationClientCapabilities $declaration capabilities specific to the `textDocument/declaration` request
     *
     * @since 3.14.0
     *
     * @param DefinitionClientCapabilities $definition capabilities specific to the `textDocument/definition` request
     * @param TypeDefinitionClientCapabilities $typeDefinition capabilities specific to the `textDocument/typeDefinition` request
     *
     * @since 3.6.0
     *
     * @param ImplementationClientCapabilities $implementation capabilities specific to the `textDocument/implementation` request
     *
     * @since 3.6.0
     *
     * @param ReferenceClientCapabilities $references capabilities specific to the `textDocument/references` request
     * @param DocumentHighlightClientCapabilities $documentHighlight capabilities specific to the `textDocument/documentHighlight` request
     * @param DocumentSymbolClientCapabilities $documentSymbol capabilities specific to the `textDocument/documentSymbol` request
     * @param CodeActionClientCapabilities $codeAction capabilities specific to the `textDocument/codeAction` request
     * @param CodeLensClientCapabilities $codeLens capabilities specific to the `textDocument/codeLens` request
     * @param DocumentLinkClientCapabilities $documentLink capabilities specific to the `textDocument/documentLink` request
     * @param DocumentColorClientCapabilities $colorProvider capabilities specific to the `textDocument/documentColor` and the
     *                                                       `textDocument/colorPresentation` request
     *
     * @since 3.6.0
     *
     * @param DocumentFormattingClientCapabilities $formatting capabilities specific to the `textDocument/formatting` request
     * @param DocumentRangeFormattingClientCapabilities $rangeFormatting capabilities specific to the `textDocument/rangeFormatting` request
     * @param DocumentOnTypeFormattingClientCapabilities $onTypeFormatting capabilities specific to the `textDocument/onTypeFormatting` request
     * @param RenameClientCapabilities $rename capabilities specific to the `textDocument/rename` request
     * @param FoldingRangeClientCapabilities $foldingRange capabilities specific to the `textDocument/foldingRange` request
     *
     * @since 3.10.0
     *
     * @param SelectionRangeClientCapabilities $selectionRange capabilities specific to the `textDocument/selectionRange` request
     *
     * @since 3.15.0
     *
     * @param PublishDiagnosticsClientCapabilities $publishDiagnostics capabilities specific to the `textDocument/publishDiagnostics` notification
     * @param CallHierarchyClientCapabilities $callHierarchy capabilities specific to the various call hierarchy requests
     *
     * @since 3.16.0
     *
     * @param SemanticTokensClientCapabilities $semanticTokens capabilities specific to the various semantic token request
     *
     * @since 3.16.0
     *
     * @param LinkedEditingRangeClientCapabilities $linkedEditingRange capabilities specific to the `textDocument/linkedEditingRange` request
     *
     * @since 3.16.0
     *
     * @param MonikerClientCapabilities $moniker client capabilities specific to the `textDocument/moniker` request
     *
     * @since 3.16.0
     *
     * @param TypeHierarchyClientCapabilities $typeHierarchy capabilities specific to the various type hierarchy requests
     *
     * @since 3.17.0
     *
     * @param InlineValueClientCapabilities $inlineValue capabilities specific to the `textDocument/inlineValue` request
     *
     * @since 3.17.0
     *
     * @param InlayHintClientCapabilities $inlayHint capabilities specific to the `textDocument/inlayHint` request
     *
     * @since 3.17.0
     *
     * @param DiagnosticClientCapabilities $diagnostic capabilities specific to the diagnostic pull model
     *
     * @since 3.17.0
     *
     * @param InlineCompletionClientCapabilities $inlineCompletion client capabilities specific to inline completions
     *
     * @since 3.18.0
     *
     * @proposed
     */
    public function __construct(
        ?TextDocumentSyncClientCapabilities $synchronization = null,
        ?TextDocumentFilterClientCapabilities $filters = null,
        ?CompletionClientCapabilities $completion = null,
        ?HoverClientCapabilities $hover = null,
        ?SignatureHelpClientCapabilities $signatureHelp = null,
        ?DeclarationClientCapabilities $declaration = null,
        ?DefinitionClientCapabilities $definition = null,
        ?TypeDefinitionClientCapabilities $typeDefinition = null,
        ?ImplementationClientCapabilities $implementation = null,
        ?ReferenceClientCapabilities $references = null,
        ?DocumentHighlightClientCapabilities $documentHighlight = null,
        ?DocumentSymbolClientCapabilities $documentSymbol = null,
        ?CodeActionClientCapabilities $codeAction = null,
        ?CodeLensClientCapabilities $codeLens = null,
        ?DocumentLinkClientCapabilities $documentLink = null,
        ?DocumentColorClientCapabilities $colorProvider = null,
        ?DocumentFormattingClientCapabilities $formatting = null,
        ?DocumentRangeFormattingClientCapabilities $rangeFormatting = null,
        ?DocumentOnTypeFormattingClientCapabilities $onTypeFormatting = null,
        ?RenameClientCapabilities $rename = null,
        ?FoldingRangeClientCapabilities $foldingRange = null,
        ?SelectionRangeClientCapabilities $selectionRange = null,
        ?PublishDiagnosticsClientCapabilities $publishDiagnostics = null,
        ?CallHierarchyClientCapabilities $callHierarchy = null,
        ?SemanticTokensClientCapabilities $semanticTokens = null,
        ?LinkedEditingRangeClientCapabilities $linkedEditingRange = null,
        ?MonikerClientCapabilities $moniker = null,
        ?TypeHierarchyClientCapabilities $typeHierarchy = null,
        ?InlineValueClientCapabilities $inlineValue = null,
        ?InlayHintClientCapabilities $inlayHint = null,
        ?DiagnosticClientCapabilities $diagnostic = null,
        ?InlineCompletionClientCapabilities $inlineCompletion = null,
    ) {
        $this->synchronization = $synchronization;
        $this->filters = $filters;
        $this->completion = $completion;
        $this->hover = $hover;
        $this->signatureHelp = $signatureHelp;
        $this->declaration = $declaration;
        $this->definition = $definition;
        $this->typeDefinition = $typeDefinition;
        $this->implementation = $implementation;
        $this->references = $references;
        $this->documentHighlight = $documentHighlight;
        $this->documentSymbol = $documentSymbol;
        $this->codeAction = $codeAction;
        $this->codeLens = $codeLens;
        $this->documentLink = $documentLink;
        $this->colorProvider = $colorProvider;
        $this->formatting = $formatting;
        $this->rangeFormatting = $rangeFormatting;
        $this->onTypeFormatting = $onTypeFormatting;
        $this->rename = $rename;
        $this->foldingRange = $foldingRange;
        $this->selectionRange = $selectionRange;
        $this->publishDiagnostics = $publishDiagnostics;
        $this->callHierarchy = $callHierarchy;
        $this->semanticTokens = $semanticTokens;
        $this->linkedEditingRange = $linkedEditingRange;
        $this->moniker = $moniker;
        $this->typeHierarchy = $typeHierarchy;
        $this->inlineValue = $inlineValue;
        $this->inlayHint = $inlayHint;
        $this->diagnostic = $diagnostic;
        $this->inlineCompletion = $inlineCompletion;
    }

    /**
     * @param array<string,mixed> $array
     */
    public static function fromArray(array $array, bool $allowUnknownKeys = false): self
    {
        return Deserializer::fromArray(self::class, $array, $allowUnknownKeys);
    }
}
