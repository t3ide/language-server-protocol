<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structure;

use T3IDE\LanguageServerProtocol\Utility\Deserializer;

/**
 * Workspace specific client capabilities.
 */
class WorkspaceClientCapabilities extends LspBaseStructure
{
    public const PROPERTIES_DEFINITION = [
        'applyEdit' => [],
        'workspaceEdit' => [
            'types' => [WorkspaceEditClientCapabilities::class],
            'iterable' => false,
            'required' => false,
        ],
        'didChangeConfiguration' => [
            'types' => [DidChangeConfigurationClientCapabilities::class],
            'iterable' => false,
            'required' => false,
        ],
        'didChangeWatchedFiles' => [
            'types' => [DidChangeWatchedFilesClientCapabilities::class],
            'iterable' => false,
            'required' => false,
        ],
        'symbol' => [
            'types' => [WorkspaceSymbolClientCapabilities::class],
            'iterable' => false,
            'required' => false,
        ],
        'executeCommand' => [
            'types' => [ExecuteCommandClientCapabilities::class],
            'iterable' => false,
            'required' => false,
        ],
        'workspaceFolders' => [],
        'configuration' => [],
        'semanticTokens' => [
            'types' => [SemanticTokensWorkspaceClientCapabilities::class],
            'iterable' => false,
            'required' => false,
        ],
        'codeLens' => [
            'types' => [CodeLensWorkspaceClientCapabilities::class],
            'iterable' => false,
            'required' => false,
        ],
        'fileOperations' => [
            'types' => [FileOperationClientCapabilities::class],
            'iterable' => false,
            'required' => false,
        ],
        'inlineValue' => [
            'types' => [InlineValueWorkspaceClientCapabilities::class],
            'iterable' => false,
            'required' => false,
        ],
        'inlayHint' => [
            'types' => [InlayHintWorkspaceClientCapabilities::class],
            'iterable' => false,
            'required' => false,
        ],
        'diagnostics' => [
            'types' => [DiagnosticWorkspaceClientCapabilities::class],
            'iterable' => false,
            'required' => false,
        ],
        'foldingRange' => [
            'types' => [FoldingRangeWorkspaceClientCapabilities::class],
            'iterable' => false,
            'required' => false,
        ],
        'textDocumentContent' => [
            'types' => [TextDocumentContentClientCapabilities::class],
            'iterable' => false,
            'required' => false,
        ],
    ];

    /**
     * The client supports applying batch edits
     * to the workspace by supporting the request
     * 'workspace/applyEdit'.
     *
     * @var bool|null
     */
    public ?bool $applyEdit;

    /**
     * Capabilities specific to `WorkspaceEdit`s.
     *
     * @var WorkspaceEditClientCapabilities|null
     */
    public ?WorkspaceEditClientCapabilities $workspaceEdit;

    /**
     * Capabilities specific to the `workspace/didChangeConfiguration` notification.
     *
     * @var DidChangeConfigurationClientCapabilities|null
     */
    public ?DidChangeConfigurationClientCapabilities $didChangeConfiguration;

    /**
     * Capabilities specific to the `workspace/didChangeWatchedFiles` notification.
     *
     * @var DidChangeWatchedFilesClientCapabilities|null
     */
    public ?DidChangeWatchedFilesClientCapabilities $didChangeWatchedFiles;

    /**
     * Capabilities specific to the `workspace/symbol` request.
     *
     * @var WorkspaceSymbolClientCapabilities|null
     */
    public ?WorkspaceSymbolClientCapabilities $symbol;

    /**
     * Capabilities specific to the `workspace/executeCommand` request.
     *
     * @var ExecuteCommandClientCapabilities|null
     */
    public ?ExecuteCommandClientCapabilities $executeCommand;

    /**
     * The client has support for workspace folders.
     *
     * @since 3.6.0
     *
     * @var bool|null
     */
    public ?bool $workspaceFolders;

    /**
     * The client supports `workspace/configuration` requests.
     *
     * @since 3.6.0
     *
     * @var bool|null
     */
    public ?bool $configuration;

    /**
     * Capabilities specific to the semantic token requests scoped to the
     * workspace.
     *
     * @since 3.16.0.
     *
     * @var SemanticTokensWorkspaceClientCapabilities|null
     */
    public ?SemanticTokensWorkspaceClientCapabilities $semanticTokens;

    /**
     * Capabilities specific to the code lens requests scoped to the
     * workspace.
     *
     * @since 3.16.0.
     *
     * @var CodeLensWorkspaceClientCapabilities|null
     */
    public ?CodeLensWorkspaceClientCapabilities $codeLens;

    /**
     * The client has support for file notifications/requests for user operations on files.
     *
     * Since 3.16.0
     *
     * @var FileOperationClientCapabilities|null
     */
    public ?FileOperationClientCapabilities $fileOperations;

    /**
     * Capabilities specific to the inline values requests scoped to the
     * workspace.
     *
     * @since 3.17.0.
     *
     * @var InlineValueWorkspaceClientCapabilities|null
     */
    public ?InlineValueWorkspaceClientCapabilities $inlineValue;

    /**
     * Capabilities specific to the inlay hint requests scoped to the
     * workspace.
     *
     * @since 3.17.0.
     *
     * @var InlayHintWorkspaceClientCapabilities|null
     */
    public ?InlayHintWorkspaceClientCapabilities $inlayHint;

    /**
     * Capabilities specific to the diagnostic requests scoped to the
     * workspace.
     *
     * @since 3.17.0.
     *
     * @var DiagnosticWorkspaceClientCapabilities|null
     */
    public ?DiagnosticWorkspaceClientCapabilities $diagnostics;

    /**
     * Capabilities specific to the folding range requests scoped to the workspace.
     *
     * @since 3.18.0
     *
     * @proposed
     *
     * @todo is proposed and may be changed
     *
     * @var FoldingRangeWorkspaceClientCapabilities|null
     */
    public ?FoldingRangeWorkspaceClientCapabilities $foldingRange;

    /**
     * Capabilities specific to the `workspace/textDocumentContent` request.
     *
     * @since 3.18.0
     *
     * @proposed
     *
     * @todo is proposed and may be changed
     *
     * @var TextDocumentContentClientCapabilities|null
     */
    public ?TextDocumentContentClientCapabilities $textDocumentContent;

    /**
     * @param bool $applyEdit The client supports applying batch edits
     *                        to the workspace by supporting the request
     *                        'workspace/applyEdit'
     * @param WorkspaceEditClientCapabilities $workspaceEdit capabilities specific to `WorkspaceEdit`s
     * @param DidChangeConfigurationClientCapabilities $didChangeConfiguration capabilities specific to the `workspace/didChangeConfiguration` notification
     * @param DidChangeWatchedFilesClientCapabilities $didChangeWatchedFiles capabilities specific to the `workspace/didChangeWatchedFiles` notification
     * @param WorkspaceSymbolClientCapabilities $symbol capabilities specific to the `workspace/symbol` request
     * @param ExecuteCommandClientCapabilities $executeCommand capabilities specific to the `workspace/executeCommand` request
     * @param bool $workspaceFolders the client has support for workspace folders
     *
     * @since 3.6.0
     *
     * @param bool $configuration the client supports `workspace/configuration` requests
     *
     * @since 3.6.0
     *
     * @param SemanticTokensWorkspaceClientCapabilities $semanticTokens capabilities specific to the semantic token requests scoped to the
     *                                                                  workspace
     *
     * @since 3.16.0.
     *
     * @param CodeLensWorkspaceClientCapabilities $codeLens capabilities specific to the code lens requests scoped to the
     *                                                      workspace
     *
     * @since 3.16.0.
     *
     * @param FileOperationClientCapabilities $fileOperations The client has support for file notifications/requests for user operations on files.
     *
     * Since 3.16.0
     * @param InlineValueWorkspaceClientCapabilities $inlineValue capabilities specific to the inline values requests scoped to the
     *                                                            workspace
     *
     * @since 3.17.0.
     *
     * @param InlayHintWorkspaceClientCapabilities $inlayHint capabilities specific to the inlay hint requests scoped to the
     *                                                        workspace
     *
     * @since 3.17.0.
     *
     * @param DiagnosticWorkspaceClientCapabilities $diagnostics capabilities specific to the diagnostic requests scoped to the
     *                                                           workspace
     *
     * @since 3.17.0.
     *
     * @param FoldingRangeWorkspaceClientCapabilities $foldingRange capabilities specific to the folding range requests scoped to the workspace
     *
     * @since 3.18.0
     *
     * @proposed
     *
     * @param TextDocumentContentClientCapabilities $textDocumentContent capabilities specific to the `workspace/textDocumentContent` request
     *
     * @since 3.18.0
     *
     * @proposed
     */
    public function __construct(
        ?bool $applyEdit = null,
        ?WorkspaceEditClientCapabilities $workspaceEdit = null,
        ?DidChangeConfigurationClientCapabilities $didChangeConfiguration = null,
        ?DidChangeWatchedFilesClientCapabilities $didChangeWatchedFiles = null,
        ?WorkspaceSymbolClientCapabilities $symbol = null,
        ?ExecuteCommandClientCapabilities $executeCommand = null,
        ?bool $workspaceFolders = null,
        ?bool $configuration = null,
        ?SemanticTokensWorkspaceClientCapabilities $semanticTokens = null,
        ?CodeLensWorkspaceClientCapabilities $codeLens = null,
        ?FileOperationClientCapabilities $fileOperations = null,
        ?InlineValueWorkspaceClientCapabilities $inlineValue = null,
        ?InlayHintWorkspaceClientCapabilities $inlayHint = null,
        ?DiagnosticWorkspaceClientCapabilities $diagnostics = null,
        ?FoldingRangeWorkspaceClientCapabilities $foldingRange = null,
        ?TextDocumentContentClientCapabilities $textDocumentContent = null,
    ) {
        $this->applyEdit = $applyEdit;
        $this->workspaceEdit = $workspaceEdit;
        $this->didChangeConfiguration = $didChangeConfiguration;
        $this->didChangeWatchedFiles = $didChangeWatchedFiles;
        $this->symbol = $symbol;
        $this->executeCommand = $executeCommand;
        $this->workspaceFolders = $workspaceFolders;
        $this->configuration = $configuration;
        $this->semanticTokens = $semanticTokens;
        $this->codeLens = $codeLens;
        $this->fileOperations = $fileOperations;
        $this->inlineValue = $inlineValue;
        $this->inlayHint = $inlayHint;
        $this->diagnostics = $diagnostics;
        $this->foldingRange = $foldingRange;
        $this->textDocumentContent = $textDocumentContent;
    }

    /**
     * @param array<string,mixed> $array
     */
    public static function fromArray(array $array, bool $allowUnknownKeys = false): self
    {
        return Deserializer::fromArray(self::class, $array, $allowUnknownKeys);
    }
}
