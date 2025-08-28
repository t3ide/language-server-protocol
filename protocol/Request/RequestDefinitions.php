<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Request;

use T3IDE\LanguageServerProtocol\MessageDirection;
use T3IDE\LanguageServerProtocol\Structure\ApplyWorkspaceEditParams;
use T3IDE\LanguageServerProtocol\Structure\ApplyWorkspaceEditResult;
use T3IDE\LanguageServerProtocol\Structure\CallHierarchyIncomingCallsParams;
use T3IDE\LanguageServerProtocol\Structure\CallHierarchyOutgoingCallsParams;
use T3IDE\LanguageServerProtocol\Structure\CallHierarchyPrepareParams;
use T3IDE\LanguageServerProtocol\Structure\CallHierarchyRegistrationOptions;
use T3IDE\LanguageServerProtocol\Structure\CodeAction;
use T3IDE\LanguageServerProtocol\Structure\CodeActionParams;
use T3IDE\LanguageServerProtocol\Structure\CodeActionRegistrationOptions;
use T3IDE\LanguageServerProtocol\Structure\CodeLens;
use T3IDE\LanguageServerProtocol\Structure\CodeLensParams;
use T3IDE\LanguageServerProtocol\Structure\CodeLensRegistrationOptions;
use T3IDE\LanguageServerProtocol\Structure\ColorPresentationParams;
use T3IDE\LanguageServerProtocol\Structure\CompletionItem;
use T3IDE\LanguageServerProtocol\Structure\CompletionList;
use T3IDE\LanguageServerProtocol\Structure\CompletionParams;
use T3IDE\LanguageServerProtocol\Structure\CompletionRegistrationOptions;
use T3IDE\LanguageServerProtocol\Structure\ConfigurationParams;
use T3IDE\LanguageServerProtocol\Structure\CreateFilesParams;
use T3IDE\LanguageServerProtocol\Structure\DeclarationParams;
use T3IDE\LanguageServerProtocol\Structure\DeclarationRegistrationOptions;
use T3IDE\LanguageServerProtocol\Structure\DefinitionParams;
use T3IDE\LanguageServerProtocol\Structure\DefinitionRegistrationOptions;
use T3IDE\LanguageServerProtocol\Structure\DeleteFilesParams;
use T3IDE\LanguageServerProtocol\Structure\DiagnosticRegistrationOptions;
use T3IDE\LanguageServerProtocol\Structure\DiagnosticServerCancellationData;
use T3IDE\LanguageServerProtocol\Structure\DocumentColorParams;
use T3IDE\LanguageServerProtocol\Structure\DocumentColorRegistrationOptions;
use T3IDE\LanguageServerProtocol\Structure\DocumentDiagnosticParams;
use T3IDE\LanguageServerProtocol\Structure\DocumentDiagnosticReportPartialResult;
use T3IDE\LanguageServerProtocol\Structure\DocumentFormattingParams;
use T3IDE\LanguageServerProtocol\Structure\DocumentFormattingRegistrationOptions;
use T3IDE\LanguageServerProtocol\Structure\DocumentHighlightParams;
use T3IDE\LanguageServerProtocol\Structure\DocumentHighlightRegistrationOptions;
use T3IDE\LanguageServerProtocol\Structure\DocumentLink;
use T3IDE\LanguageServerProtocol\Structure\DocumentLinkParams;
use T3IDE\LanguageServerProtocol\Structure\DocumentLinkRegistrationOptions;
use T3IDE\LanguageServerProtocol\Structure\DocumentOnTypeFormattingParams;
use T3IDE\LanguageServerProtocol\Structure\DocumentOnTypeFormattingRegistrationOptions;
use T3IDE\LanguageServerProtocol\Structure\DocumentRangeFormattingParams;
use T3IDE\LanguageServerProtocol\Structure\DocumentRangeFormattingRegistrationOptions;
use T3IDE\LanguageServerProtocol\Structure\DocumentRangesFormattingParams;
use T3IDE\LanguageServerProtocol\Structure\DocumentSymbolParams;
use T3IDE\LanguageServerProtocol\Structure\DocumentSymbolRegistrationOptions;
use T3IDE\LanguageServerProtocol\Structure\ExecuteCommandParams;
use T3IDE\LanguageServerProtocol\Structure\ExecuteCommandRegistrationOptions;
use T3IDE\LanguageServerProtocol\Structure\FileOperationRegistrationOptions;
use T3IDE\LanguageServerProtocol\Structure\FoldingRangeParams;
use T3IDE\LanguageServerProtocol\Structure\FoldingRangeRegistrationOptions;
use T3IDE\LanguageServerProtocol\Structure\Hover;
use T3IDE\LanguageServerProtocol\Structure\HoverParams;
use T3IDE\LanguageServerProtocol\Structure\HoverRegistrationOptions;
use T3IDE\LanguageServerProtocol\Structure\ImplementationParams;
use T3IDE\LanguageServerProtocol\Structure\ImplementationRegistrationOptions;
use T3IDE\LanguageServerProtocol\Structure\InitializeError;
use T3IDE\LanguageServerProtocol\Structure\InitializeParams;
use T3IDE\LanguageServerProtocol\Structure\InitializeResult;
use T3IDE\LanguageServerProtocol\Structure\InlayHint;
use T3IDE\LanguageServerProtocol\Structure\InlayHintParams;
use T3IDE\LanguageServerProtocol\Structure\InlayHintRegistrationOptions;
use T3IDE\LanguageServerProtocol\Structure\InlineCompletionList;
use T3IDE\LanguageServerProtocol\Structure\InlineCompletionParams;
use T3IDE\LanguageServerProtocol\Structure\InlineCompletionRegistrationOptions;
use T3IDE\LanguageServerProtocol\Structure\InlineValueParams;
use T3IDE\LanguageServerProtocol\Structure\InlineValueRegistrationOptions;
use T3IDE\LanguageServerProtocol\Structure\LinkedEditingRangeParams;
use T3IDE\LanguageServerProtocol\Structure\LinkedEditingRangeRegistrationOptions;
use T3IDE\LanguageServerProtocol\Structure\LinkedEditingRanges;
use T3IDE\LanguageServerProtocol\Structure\Location;
use T3IDE\LanguageServerProtocol\Structure\MessageActionItem;
use T3IDE\LanguageServerProtocol\Structure\MonikerParams;
use T3IDE\LanguageServerProtocol\Structure\MonikerRegistrationOptions;
use T3IDE\LanguageServerProtocol\Structure\PrepareRenameDefaultBehavior;
use T3IDE\LanguageServerProtocol\Structure\PrepareRenameParams;
use T3IDE\LanguageServerProtocol\Structure\PrepareRenamePlaceholder;
use T3IDE\LanguageServerProtocol\Structure\Range;
use T3IDE\LanguageServerProtocol\Structure\ReferenceParams;
use T3IDE\LanguageServerProtocol\Structure\ReferenceRegistrationOptions;
use T3IDE\LanguageServerProtocol\Structure\RegistrationParams;
use T3IDE\LanguageServerProtocol\Structure\RelatedFullDocumentDiagnosticReport;
use T3IDE\LanguageServerProtocol\Structure\RelatedUnchangedDocumentDiagnosticReport;
use T3IDE\LanguageServerProtocol\Structure\RenameFilesParams;
use T3IDE\LanguageServerProtocol\Structure\RenameParams;
use T3IDE\LanguageServerProtocol\Structure\RenameRegistrationOptions;
use T3IDE\LanguageServerProtocol\Structure\SelectionRangeParams;
use T3IDE\LanguageServerProtocol\Structure\SelectionRangeRegistrationOptions;
use T3IDE\LanguageServerProtocol\Structure\SemanticTokens;
use T3IDE\LanguageServerProtocol\Structure\SemanticTokensDelta;
use T3IDE\LanguageServerProtocol\Structure\SemanticTokensDeltaParams;
use T3IDE\LanguageServerProtocol\Structure\SemanticTokensDeltaPartialResult;
use T3IDE\LanguageServerProtocol\Structure\SemanticTokensParams;
use T3IDE\LanguageServerProtocol\Structure\SemanticTokensPartialResult;
use T3IDE\LanguageServerProtocol\Structure\SemanticTokensRangeParams;
use T3IDE\LanguageServerProtocol\Structure\SemanticTokensRegistrationOptions;
use T3IDE\LanguageServerProtocol\Structure\ShowDocumentParams;
use T3IDE\LanguageServerProtocol\Structure\ShowDocumentResult;
use T3IDE\LanguageServerProtocol\Structure\ShowMessageRequestParams;
use T3IDE\LanguageServerProtocol\Structure\SignatureHelp;
use T3IDE\LanguageServerProtocol\Structure\SignatureHelpParams;
use T3IDE\LanguageServerProtocol\Structure\SignatureHelpRegistrationOptions;
use T3IDE\LanguageServerProtocol\Structure\TextDocumentContentParams;
use T3IDE\LanguageServerProtocol\Structure\TextDocumentContentRefreshParams;
use T3IDE\LanguageServerProtocol\Structure\TextDocumentContentRegistrationOptions;
use T3IDE\LanguageServerProtocol\Structure\TextDocumentContentResult;
use T3IDE\LanguageServerProtocol\Structure\TextDocumentRegistrationOptions;
use T3IDE\LanguageServerProtocol\Structure\TypeDefinitionParams;
use T3IDE\LanguageServerProtocol\Structure\TypeDefinitionRegistrationOptions;
use T3IDE\LanguageServerProtocol\Structure\TypeHierarchyPrepareParams;
use T3IDE\LanguageServerProtocol\Structure\TypeHierarchyRegistrationOptions;
use T3IDE\LanguageServerProtocol\Structure\TypeHierarchySubtypesParams;
use T3IDE\LanguageServerProtocol\Structure\TypeHierarchySupertypesParams;
use T3IDE\LanguageServerProtocol\Structure\UnregistrationParams;
use T3IDE\LanguageServerProtocol\Structure\WillSaveTextDocumentParams;
use T3IDE\LanguageServerProtocol\Structure\WorkDoneProgressCreateParams;
use T3IDE\LanguageServerProtocol\Structure\WorkDoneProgressOptions;
use T3IDE\LanguageServerProtocol\Structure\WorkspaceDiagnosticParams;
use T3IDE\LanguageServerProtocol\Structure\WorkspaceDiagnosticReport;
use T3IDE\LanguageServerProtocol\Structure\WorkspaceDiagnosticReportPartialResult;
use T3IDE\LanguageServerProtocol\Structure\WorkspaceEdit;
use T3IDE\LanguageServerProtocol\Structure\WorkspaceSymbol;
use T3IDE\LanguageServerProtocol\Structure\WorkspaceSymbolParams;
use T3IDE\LanguageServerProtocol\Structure\WorkspaceSymbolRegistrationOptions;

class RequestDefinitions
{
    /**
     * Maps request methods to class constants.
     */
    public const REQUESTS_MAPPING = [
        'initialize' => self::INITIALIZE_REQUEST,
        'shutdown' => self::SHUTDOWN_REQUEST,
        'callHierarchy/incomingCalls' => self::CALL_HIERARCHY_INCOMING_CALLS_REQUEST,
        'callHierarchy/outgoingCalls' => self::CALL_HIERARCHY_OUTGOING_CALLS_REQUEST,
        'client/registerCapability' => self::REGISTRATION_REQUEST,
        'client/unregisterCapability' => self::UNREGISTRATION_REQUEST,
        'codeAction/resolve' => self::CODE_ACTION_RESOLVE_REQUEST,
        'codeLens/resolve' => self::CODE_LENS_RESOLVE_REQUEST,
        'completionItem/resolve' => self::COMPLETION_RESOLVE_REQUEST,
        'documentLink/resolve' => self::DOCUMENT_LINK_RESOLVE_REQUEST,
        'inlayHint/resolve' => self::INLAY_HINT_RESOLVE_REQUEST,
        'textDocument/codeAction' => self::CODE_ACTION_REQUEST,
        'textDocument/codeLens' => self::CODE_LENS_REQUEST,
        'textDocument/colorPresentation' => self::COLOR_PRESENTATION_REQUEST,
        'textDocument/completion' => self::COMPLETION_REQUEST,
        'textDocument/declaration' => self::DECLARATION_REQUEST,
        'textDocument/definition' => self::DEFINITION_REQUEST,
        'textDocument/diagnostic' => self::DOCUMENT_DIAGNOSTIC_REQUEST,
        'textDocument/documentColor' => self::DOCUMENT_COLOR_REQUEST,
        'textDocument/documentHighlight' => self::DOCUMENT_HIGHLIGHT_REQUEST,
        'textDocument/documentLink' => self::DOCUMENT_LINK_REQUEST,
        'textDocument/documentSymbol' => self::DOCUMENT_SYMBOL_REQUEST,
        'textDocument/foldingRange' => self::FOLDING_RANGE_REQUEST,
        'textDocument/formatting' => self::DOCUMENT_FORMATTING_REQUEST,
        'textDocument/hover' => self::HOVER_REQUEST,
        'textDocument/implementation' => self::IMPLEMENTATION_REQUEST,
        'textDocument/inlayHint' => self::INLAY_HINT_REQUEST,
        'textDocument/inlineCompletion' => self::INLINE_COMPLETION_REQUEST,
        'textDocument/inlineValue' => self::INLINE_VALUE_REQUEST,
        'textDocument/linkedEditingRange' => self::LINKED_EDITING_RANGE_REQUEST,
        'textDocument/moniker' => self::MONIKER_REQUEST,
        'textDocument/onTypeFormatting' => self::DOCUMENT_ON_TYPE_FORMATTING_REQUEST,
        'textDocument/prepareCallHierarchy' => self::CALL_HIERARCHY_PREPARE_REQUEST,
        'textDocument/prepareRename' => self::PREPARE_RENAME_REQUEST,
        'textDocument/prepareTypeHierarchy' => self::TYPE_HIERARCHY_PREPARE_REQUEST,
        'textDocument/rangeFormatting' => self::DOCUMENT_RANGE_FORMATTING_REQUEST,
        'textDocument/rangesFormatting' => self::DOCUMENT_RANGES_FORMATTING_REQUEST,
        'textDocument/references' => self::REFERENCES_REQUEST,
        'textDocument/rename' => self::RENAME_REQUEST,
        'textDocument/selectionRange' => self::SELECTION_RANGE_REQUEST,
        'textDocument/semanticTokens/full' => self::SEMANTIC_TOKENS_REQUEST,
        'textDocument/semanticTokens/full/delta' => self::SEMANTIC_TOKENS_DELTA_REQUEST,
        'textDocument/semanticTokens/range' => self::SEMANTIC_TOKENS_RANGE_REQUEST,
        'textDocument/signatureHelp' => self::SIGNATURE_HELP_REQUEST,
        'textDocument/typeDefinition' => self::TYPE_DEFINITION_REQUEST,
        'textDocument/willSaveWaitUntil' => self::WILL_SAVE_TEXT_DOCUMENT_WAIT_UNTIL_REQUEST,
        'typeHierarchy/subtypes' => self::TYPE_HIERARCHY_SUBTYPES_REQUEST,
        'typeHierarchy/supertypes' => self::TYPE_HIERARCHY_SUPERTYPES_REQUEST,
        'window/showDocument' => self::SHOW_DOCUMENT_REQUEST,
        'window/showMessageRequest' => self::SHOW_MESSAGE_REQUEST,
        'window/workDoneProgress/create' => self::WORK_DONE_PROGRESS_CREATE_REQUEST,
        'workspace/applyEdit' => self::APPLY_WORKSPACE_EDIT_REQUEST,
        'workspace/codeLens/refresh' => self::CODE_LENS_REFRESH_REQUEST,
        'workspace/configuration' => self::CONFIGURATION_REQUEST,
        'workspace/diagnostic' => self::WORKSPACE_DIAGNOSTIC_REQUEST,
        'workspace/diagnostic/refresh' => self::DIAGNOSTIC_REFRESH_REQUEST,
        'workspace/executeCommand' => self::EXECUTE_COMMAND_REQUEST,
        'workspace/foldingRange/refresh' => self::FOLDING_RANGE_REFRESH_REQUEST,
        'workspace/inlayHint/refresh' => self::INLAY_HINT_REFRESH_REQUEST,
        'workspace/inlineValue/refresh' => self::INLINE_VALUE_REFRESH_REQUEST,
        'workspace/semanticTokens/refresh' => self::SEMANTIC_TOKENS_REFRESH_REQUEST,
        'workspace/symbol' => self::WORKSPACE_SYMBOL_REQUEST,
        'workspace/textDocumentContent' => self::TEXT_DOCUMENT_CONTENT_REQUEST,
        'workspace/textDocumentContent/refresh' => self::TEXT_DOCUMENT_CONTENT_REFRESH_REQUEST,
        'workspace/willCreateFiles' => self::WILL_CREATE_FILES_REQUEST,
        'workspace/willDeleteFiles' => self::WILL_DELETE_FILES_REQUEST,
        'workspace/willRenameFiles' => self::WILL_RENAME_FILES_REQUEST,
        'workspace/workspaceFolders' => self::WORKSPACE_FOLDERS_REQUEST,
        'workspaceSymbol/resolve' => self::WORKSPACE_SYMBOL_RESOLVE_REQUEST,
    ];

    /**
     * Maps request type names to class constants.
     */
    public const TYPENAMES_MAPPING = [
        'InitializeRequest' => self::INITIALIZE_REQUEST,
        'ShutdownRequest' => self::SHUTDOWN_REQUEST,
        'CallHierarchyIncomingCallsRequest' => self::CALL_HIERARCHY_INCOMING_CALLS_REQUEST,
        'CallHierarchyOutgoingCallsRequest' => self::CALL_HIERARCHY_OUTGOING_CALLS_REQUEST,
        'RegistrationRequest' => self::REGISTRATION_REQUEST,
        'UnregistrationRequest' => self::UNREGISTRATION_REQUEST,
        'CodeActionResolveRequest' => self::CODE_ACTION_RESOLVE_REQUEST,
        'CodeLensResolveRequest' => self::CODE_LENS_RESOLVE_REQUEST,
        'CompletionResolveRequest' => self::COMPLETION_RESOLVE_REQUEST,
        'DocumentLinkResolveRequest' => self::DOCUMENT_LINK_RESOLVE_REQUEST,
        'InlayHintResolveRequest' => self::INLAY_HINT_RESOLVE_REQUEST,
        'CodeActionRequest' => self::CODE_ACTION_REQUEST,
        'CodeLensRequest' => self::CODE_LENS_REQUEST,
        'ColorPresentationRequest' => self::COLOR_PRESENTATION_REQUEST,
        'CompletionRequest' => self::COMPLETION_REQUEST,
        'DeclarationRequest' => self::DECLARATION_REQUEST,
        'DefinitionRequest' => self::DEFINITION_REQUEST,
        'DocumentDiagnosticRequest' => self::DOCUMENT_DIAGNOSTIC_REQUEST,
        'DocumentColorRequest' => self::DOCUMENT_COLOR_REQUEST,
        'DocumentHighlightRequest' => self::DOCUMENT_HIGHLIGHT_REQUEST,
        'DocumentLinkRequest' => self::DOCUMENT_LINK_REQUEST,
        'DocumentSymbolRequest' => self::DOCUMENT_SYMBOL_REQUEST,
        'FoldingRangeRequest' => self::FOLDING_RANGE_REQUEST,
        'DocumentFormattingRequest' => self::DOCUMENT_FORMATTING_REQUEST,
        'HoverRequest' => self::HOVER_REQUEST,
        'ImplementationRequest' => self::IMPLEMENTATION_REQUEST,
        'InlayHintRequest' => self::INLAY_HINT_REQUEST,
        'InlineCompletionRequest' => self::INLINE_COMPLETION_REQUEST,
        'InlineValueRequest' => self::INLINE_VALUE_REQUEST,
        'LinkedEditingRangeRequest' => self::LINKED_EDITING_RANGE_REQUEST,
        'MonikerRequest' => self::MONIKER_REQUEST,
        'DocumentOnTypeFormattingRequest' => self::DOCUMENT_ON_TYPE_FORMATTING_REQUEST,
        'CallHierarchyPrepareRequest' => self::CALL_HIERARCHY_PREPARE_REQUEST,
        'PrepareRenameRequest' => self::PREPARE_RENAME_REQUEST,
        'TypeHierarchyPrepareRequest' => self::TYPE_HIERARCHY_PREPARE_REQUEST,
        'DocumentRangeFormattingRequest' => self::DOCUMENT_RANGE_FORMATTING_REQUEST,
        'DocumentRangesFormattingRequest' => self::DOCUMENT_RANGES_FORMATTING_REQUEST,
        'ReferencesRequest' => self::REFERENCES_REQUEST,
        'RenameRequest' => self::RENAME_REQUEST,
        'SelectionRangeRequest' => self::SELECTION_RANGE_REQUEST,
        'SemanticTokensRequest' => self::SEMANTIC_TOKENS_REQUEST,
        'SemanticTokensDeltaRequest' => self::SEMANTIC_TOKENS_DELTA_REQUEST,
        'SemanticTokensRangeRequest' => self::SEMANTIC_TOKENS_RANGE_REQUEST,
        'SignatureHelpRequest' => self::SIGNATURE_HELP_REQUEST,
        'TypeDefinitionRequest' => self::TYPE_DEFINITION_REQUEST,
        'WillSaveTextDocumentWaitUntilRequest' => self::WILL_SAVE_TEXT_DOCUMENT_WAIT_UNTIL_REQUEST,
        'TypeHierarchySubtypesRequest' => self::TYPE_HIERARCHY_SUBTYPES_REQUEST,
        'TypeHierarchySupertypesRequest' => self::TYPE_HIERARCHY_SUPERTYPES_REQUEST,
        'ShowDocumentRequest' => self::SHOW_DOCUMENT_REQUEST,
        'ShowMessageRequest' => self::SHOW_MESSAGE_REQUEST,
        'WorkDoneProgressCreateRequest' => self::WORK_DONE_PROGRESS_CREATE_REQUEST,
        'ApplyWorkspaceEditRequest' => self::APPLY_WORKSPACE_EDIT_REQUEST,
        'CodeLensRefreshRequest' => self::CODE_LENS_REFRESH_REQUEST,
        'ConfigurationRequest' => self::CONFIGURATION_REQUEST,
        'WorkspaceDiagnosticRequest' => self::WORKSPACE_DIAGNOSTIC_REQUEST,
        'DiagnosticRefreshRequest' => self::DIAGNOSTIC_REFRESH_REQUEST,
        'ExecuteCommandRequest' => self::EXECUTE_COMMAND_REQUEST,
        'FoldingRangeRefreshRequest' => self::FOLDING_RANGE_REFRESH_REQUEST,
        'InlayHintRefreshRequest' => self::INLAY_HINT_REFRESH_REQUEST,
        'InlineValueRefreshRequest' => self::INLINE_VALUE_REFRESH_REQUEST,
        'SemanticTokensRefreshRequest' => self::SEMANTIC_TOKENS_REFRESH_REQUEST,
        'WorkspaceSymbolRequest' => self::WORKSPACE_SYMBOL_REQUEST,
        'TextDocumentContentRequest' => self::TEXT_DOCUMENT_CONTENT_REQUEST,
        'TextDocumentContentRefreshRequest' => self::TEXT_DOCUMENT_CONTENT_REFRESH_REQUEST,
        'WillCreateFilesRequest' => self::WILL_CREATE_FILES_REQUEST,
        'WillDeleteFilesRequest' => self::WILL_DELETE_FILES_REQUEST,
        'WillRenameFilesRequest' => self::WILL_RENAME_FILES_REQUEST,
        'WorkspaceFoldersRequest' => self::WORKSPACE_FOLDERS_REQUEST,
        'WorkspaceSymbolResolveRequest' => self::WORKSPACE_SYMBOL_RESOLVE_REQUEST,
    ];

    /**
     * Request "initialize".
     *
     * The initialize request is sent from the client to the server.
     * It is sent once as the request after starting up the server.
     * The requests parameter is of type {@link InitializeParams}
     * the response if of type {@link InitializeResult} of a Thenable that
     * resolves to such.
     */
    public const INITIALIZE_REQUEST = [
        'method' => 'initialize',
        'typeName' => 'InitializeRequest',
        'errorData' => InitializeError::class,
        'messageDirection' => MessageDirection::ClientToServer,
        'result' => InitializeResult::class,
        'params' => InitializeParams::class,
    ];

    /**
     * Request "shutdown".
     *
     * A shutdown request is sent from the client to the server.
     * It is sent once when the client decides to shutdown the
     * server. The only notification that is sent after a shutdown request
     * is the exit event.
     */
    public const SHUTDOWN_REQUEST = [
        'method' => 'shutdown',
        'typeName' => 'ShutdownRequest',
        'messageDirection' => MessageDirection::ClientToServer,
        'result' => 'null',
    ];

    /**
     * Request "callHierarchy/incomingCalls".
     *
     * A request to resolve the incoming calls for a given `CallHierarchyItem`.
     *
     * @since 3.16.0
     */
    public const CALL_HIERARCHY_INCOMING_CALLS_REQUEST = [
        'method' => 'callHierarchy/incomingCalls',
        'typeName' => 'CallHierarchyIncomingCallsRequest',
        'messageDirection' => MessageDirection::ClientToServer,
        'partialResult' => 'array',
        'result' => 'array',
        'params' => CallHierarchyIncomingCallsParams::class,
    ];

    /**
     * Request "callHierarchy/outgoingCalls".
     *
     * A request to resolve the outgoing calls for a given `CallHierarchyItem`.
     *
     * @since 3.16.0
     */
    public const CALL_HIERARCHY_OUTGOING_CALLS_REQUEST = [
        'method' => 'callHierarchy/outgoingCalls',
        'typeName' => 'CallHierarchyOutgoingCallsRequest',
        'messageDirection' => MessageDirection::ClientToServer,
        'partialResult' => 'array',
        'result' => 'array',
        'params' => CallHierarchyOutgoingCallsParams::class,
    ];

    /**
     * Request "client/registerCapability".
     *
     * The `client/registerCapability` request is sent from the server to the client to register a new capability
     * handler on the client side.
     */
    public const REGISTRATION_REQUEST = [
        'method' => 'client/registerCapability',
        'typeName' => 'RegistrationRequest',
        'messageDirection' => MessageDirection::ServerToClient,
        'result' => 'null',
        'params' => RegistrationParams::class,
    ];

    /**
     * Request "client/unregisterCapability".
     *
     * The `client/unregisterCapability` request is sent from the server to the client to unregister a previously registered capability
     * handler on the client side.
     */
    public const UNREGISTRATION_REQUEST = [
        'method' => 'client/unregisterCapability',
        'typeName' => 'UnregistrationRequest',
        'messageDirection' => MessageDirection::ServerToClient,
        'result' => 'null',
        'params' => UnregistrationParams::class,
    ];

    /**
     * Request "codeAction/resolve".
     *
     * Request to resolve additional information for a given code action.The request's
     * parameter is of type {@link CodeAction} the response
     * is of type {@link CodeAction} or a Thenable that resolves to such.
     */
    public const CODE_ACTION_RESOLVE_REQUEST = [
        'method' => 'codeAction/resolve',
        'typeName' => 'CodeActionResolveRequest',
        'clientCapability' => 'textDocument.codeAction.resolveSupport',
        'messageDirection' => MessageDirection::ClientToServer,
        'result' => CodeAction::class,
        'serverCapability' => 'codeActionProvider.resolveProvider',
        'params' => CodeAction::class,
    ];

    /**
     * Request "codeLens/resolve".
     *
     * A request to resolve a command for a given code lens.
     */
    public const CODE_LENS_RESOLVE_REQUEST = [
        'method' => 'codeLens/resolve',
        'typeName' => 'CodeLensResolveRequest',
        'clientCapability' => 'textDocument.codeLens.resolveSupport',
        'messageDirection' => MessageDirection::ClientToServer,
        'result' => CodeLens::class,
        'serverCapability' => 'codeLensProvider.resolveProvider',
        'params' => CodeLens::class,
    ];

    /**
     * Request "completionItem/resolve".
     *
     * Request to resolve additional information for a given completion item.The request's
     * parameter is of type {@link CompletionItem} the response
     * is of type {@link CompletionItem} or a Thenable that resolves to such.
     */
    public const COMPLETION_RESOLVE_REQUEST = [
        'method' => 'completionItem/resolve',
        'typeName' => 'CompletionResolveRequest',
        'clientCapability' => 'textDocument.completion.completionItem.resolveSupport',
        'messageDirection' => MessageDirection::ClientToServer,
        'result' => CompletionItem::class,
        'serverCapability' => 'completionProvider.resolveProvider',
        'params' => CompletionItem::class,
    ];

    /**
     * Request "documentLink/resolve".
     *
     * Request to resolve additional information for a given document link. The request's
     * parameter is of type {@link DocumentLink} the response
     * is of type {@link DocumentLink} or a Thenable that resolves to such.
     */
    public const DOCUMENT_LINK_RESOLVE_REQUEST = [
        'method' => 'documentLink/resolve',
        'typeName' => 'DocumentLinkResolveRequest',
        'clientCapability' => 'textDocument.documentLink',
        'messageDirection' => MessageDirection::ClientToServer,
        'result' => DocumentLink::class,
        'serverCapability' => 'documentLinkProvider.resolveProvider',
        'params' => DocumentLink::class,
    ];

    /**
     * Request "inlayHint/resolve".
     *
     * A request to resolve additional properties for an inlay hint.
     * The request's parameter is of type {@link InlayHint}, the response is
     * of type {@link InlayHint} or a Thenable that resolves to such.
     *
     * @since 3.17.0
     */
    public const INLAY_HINT_RESOLVE_REQUEST = [
        'method' => 'inlayHint/resolve',
        'typeName' => 'InlayHintResolveRequest',
        'clientCapability' => 'textDocument.inlayHint.resolveSupport',
        'messageDirection' => MessageDirection::ClientToServer,
        'result' => InlayHint::class,
        'serverCapability' => 'inlayHintProvider.resolveProvider',
        'params' => InlayHint::class,
    ];

    /**
     * Request "textDocument/codeAction".
     *
     * A request to provide commands for the given text document and range.
     */
    public const CODE_ACTION_REQUEST = [
        'method' => 'textDocument/codeAction',
        'typeName' => 'CodeActionRequest',
        'clientCapability' => 'textDocument.codeAction',
        'messageDirection' => MessageDirection::ClientToServer,
        'partialResult' => 'array',
        'registrationOptions' => CodeActionRegistrationOptions::class,
        'result' => 'array',
        'serverCapability' => 'codeActionProvider',
        'params' => CodeActionParams::class,
    ];

    /**
     * Request "textDocument/codeLens".
     *
     * A request to provide code lens for the given text document.
     */
    public const CODE_LENS_REQUEST = [
        'method' => 'textDocument/codeLens',
        'typeName' => 'CodeLensRequest',
        'clientCapability' => 'textDocument.codeLens',
        'messageDirection' => MessageDirection::ClientToServer,
        'partialResult' => 'array',
        'registrationOptions' => CodeLensRegistrationOptions::class,
        'result' => 'array',
        'serverCapability' => 'codeLensProvider',
        'params' => CodeLensParams::class,
    ];

    /**
     * Request "textDocument/colorPresentation".
     *
     * A request to list all presentation for a color. The request's
     * parameter is of type {@link ColorPresentationParams} the
     * response is of type {@link ColorInformation ColorInformation[]} or a Thenable
     * that resolves to such.
     */
    public const COLOR_PRESENTATION_REQUEST = [
        'method' => 'textDocument/colorPresentation',
        'typeName' => 'ColorPresentationRequest',
        'messageDirection' => MessageDirection::ClientToServer,
        'partialResult' => 'array',
        'registrationOptions' => WorkDoneProgressOptions::class . '&' . TextDocumentRegistrationOptions::class,
        'result' => 'array',
        'params' => ColorPresentationParams::class,
    ];

    /**
     * Request "textDocument/completion".
     *
     * Request to request completion at a given text document position. The request's
     * parameter is of type {@link TextDocumentPosition} the response
     * is of type {@link CompletionItem CompletionItem[]} or {@link CompletionList}
     * or a Thenable that resolves to such.
     *
     * The request can delay the computation of the {@link CompletionItem.detail `detail`}
     * and {@link CompletionItem.documentation `documentation`} properties to the `completionItem/resolve`
     * request. However, properties that are needed for the initial sorting and filtering, like `sortText`,
     * `filterText`, `insertText`, and `textEdit`, must not be changed during resolve.
     */
    public const COMPLETION_REQUEST = [
        'method' => 'textDocument/completion',
        'typeName' => 'CompletionRequest',
        'clientCapability' => 'textDocument.completion',
        'messageDirection' => MessageDirection::ClientToServer,
        'partialResult' => 'array',
        'registrationOptions' => CompletionRegistrationOptions::class,
        'result' => 'array|' . CompletionList::class,
        'serverCapability' => 'completionProvider',
        'params' => CompletionParams::class,
    ];

    /**
     * Request "textDocument/declaration".
     *
     * A request to resolve the type definition locations of a symbol at a given text
     * document position. The request's parameter is of type {@link TextDocumentPositionParams}
     * the response is of type {@link Declaration} or a typed array of {@link DeclarationLink}
     * or a Thenable that resolves to such.
     */
    public const DECLARATION_REQUEST = [
        'method' => 'textDocument/declaration',
        'typeName' => 'DeclarationRequest',
        'clientCapability' => 'textDocument.declaration',
        'messageDirection' => MessageDirection::ClientToServer,
        'partialResult' => 'array',
        'registrationOptions' => DeclarationRegistrationOptions::class,
        'result' => Location::class . '|array',
        'serverCapability' => 'declarationProvider',
        'params' => DeclarationParams::class,
    ];

    /**
     * Request "textDocument/definition".
     *
     * A request to resolve the definition location of a symbol at a given text
     * document position. The request's parameter is of type {@link TextDocumentPosition}
     * the response is of either type {@link Definition} or a typed array of
     * {@link DefinitionLink} or a Thenable that resolves to such.
     */
    public const DEFINITION_REQUEST = [
        'method' => 'textDocument/definition',
        'typeName' => 'DefinitionRequest',
        'clientCapability' => 'textDocument.definition',
        'messageDirection' => MessageDirection::ClientToServer,
        'partialResult' => 'array',
        'registrationOptions' => DefinitionRegistrationOptions::class,
        'result' => Location::class . '|array',
        'serverCapability' => 'definitionProvider',
        'params' => DefinitionParams::class,
    ];

    /**
     * Request "textDocument/diagnostic".
     *
     * The document diagnostic request definition.
     *
     * @since 3.17.0
     */
    public const DOCUMENT_DIAGNOSTIC_REQUEST = [
        'method' => 'textDocument/diagnostic',
        'typeName' => 'DocumentDiagnosticRequest',
        'clientCapability' => 'textDocument.diagnostic',
        'errorData' => DiagnosticServerCancellationData::class,
        'messageDirection' => MessageDirection::ClientToServer,
        'partialResult' => DocumentDiagnosticReportPartialResult::class,
        'registrationOptions' => DiagnosticRegistrationOptions::class,
        'result' => RelatedFullDocumentDiagnosticReport::class . '|' . RelatedUnchangedDocumentDiagnosticReport::class,
        'serverCapability' => 'diagnosticProvider',
        'params' => DocumentDiagnosticParams::class,
    ];

    /**
     * Request "textDocument/documentColor".
     *
     * A request to list all color symbols found in a given text document. The request's
     * parameter is of type {@link DocumentColorParams} the
     * response is of type {@link ColorInformation ColorInformation[]} or a Thenable
     * that resolves to such.
     */
    public const DOCUMENT_COLOR_REQUEST = [
        'method' => 'textDocument/documentColor',
        'typeName' => 'DocumentColorRequest',
        'clientCapability' => 'textDocument.colorProvider',
        'messageDirection' => MessageDirection::ClientToServer,
        'partialResult' => 'array',
        'registrationOptions' => DocumentColorRegistrationOptions::class,
        'result' => 'array',
        'serverCapability' => 'colorProvider',
        'params' => DocumentColorParams::class,
    ];

    /**
     * Request "textDocument/documentHighlight".
     *
     * Request to resolve a {@link DocumentHighlight} for a given
     * text document position. The request's parameter is of type {@link TextDocumentPosition}
     * the request response is an array of type {@link DocumentHighlight}
     * or a Thenable that resolves to such.
     */
    public const DOCUMENT_HIGHLIGHT_REQUEST = [
        'method' => 'textDocument/documentHighlight',
        'typeName' => 'DocumentHighlightRequest',
        'clientCapability' => 'textDocument.documentHighlight',
        'messageDirection' => MessageDirection::ClientToServer,
        'partialResult' => 'array',
        'registrationOptions' => DocumentHighlightRegistrationOptions::class,
        'result' => 'array',
        'serverCapability' => 'documentHighlightProvider',
        'params' => DocumentHighlightParams::class,
    ];

    /**
     * Request "textDocument/documentLink".
     *
     * A request to provide document links
     */
    public const DOCUMENT_LINK_REQUEST = [
        'method' => 'textDocument/documentLink',
        'typeName' => 'DocumentLinkRequest',
        'clientCapability' => 'textDocument.documentLink',
        'messageDirection' => MessageDirection::ClientToServer,
        'partialResult' => 'array',
        'registrationOptions' => DocumentLinkRegistrationOptions::class,
        'result' => 'array',
        'serverCapability' => 'documentLinkProvider',
        'params' => DocumentLinkParams::class,
    ];

    /**
     * Request "textDocument/documentSymbol".
     *
     * A request to list all symbols found in a given text document. The request's
     * parameter is of type {@link TextDocumentIdentifier} the
     * response is of type {@link SymbolInformation SymbolInformation[]} or a Thenable
     * that resolves to such.
     */
    public const DOCUMENT_SYMBOL_REQUEST = [
        'method' => 'textDocument/documentSymbol',
        'typeName' => 'DocumentSymbolRequest',
        'clientCapability' => 'textDocument.documentSymbol',
        'messageDirection' => MessageDirection::ClientToServer,
        'partialResult' => 'array',
        'registrationOptions' => DocumentSymbolRegistrationOptions::class,
        'result' => 'array',
        'serverCapability' => 'documentSymbolProvider',
        'params' => DocumentSymbolParams::class,
    ];

    /**
     * Request "textDocument/foldingRange".
     *
     * A request to provide folding ranges in a document. The request's
     * parameter is of type {@link FoldingRangeParams}, the
     * response is of type {@link FoldingRangeList} or a Thenable
     * that resolves to such.
     */
    public const FOLDING_RANGE_REQUEST = [
        'method' => 'textDocument/foldingRange',
        'typeName' => 'FoldingRangeRequest',
        'clientCapability' => 'textDocument.foldingRange',
        'messageDirection' => MessageDirection::ClientToServer,
        'partialResult' => 'array',
        'registrationOptions' => FoldingRangeRegistrationOptions::class,
        'result' => 'array',
        'serverCapability' => 'foldingRangeProvider',
        'params' => FoldingRangeParams::class,
    ];

    /**
     * Request "textDocument/formatting".
     *
     * A request to format a whole document.
     */
    public const DOCUMENT_FORMATTING_REQUEST = [
        'method' => 'textDocument/formatting',
        'typeName' => 'DocumentFormattingRequest',
        'clientCapability' => 'textDocument.formatting',
        'messageDirection' => MessageDirection::ClientToServer,
        'registrationOptions' => DocumentFormattingRegistrationOptions::class,
        'result' => 'array',
        'serverCapability' => 'documentFormattingProvider',
        'params' => DocumentFormattingParams::class,
    ];

    /**
     * Request "textDocument/hover".
     *
     * Request to request hover information at a given text document position. The request's
     * parameter is of type {@link TextDocumentPosition} the response is of
     * type {@link Hover} or a Thenable that resolves to such.
     */
    public const HOVER_REQUEST = [
        'method' => 'textDocument/hover',
        'typeName' => 'HoverRequest',
        'clientCapability' => 'textDocument.hover',
        'messageDirection' => MessageDirection::ClientToServer,
        'registrationOptions' => HoverRegistrationOptions::class,
        'result' => Hover::class,
        'serverCapability' => 'hoverProvider',
        'params' => HoverParams::class,
    ];

    /**
     * Request "textDocument/implementation".
     *
     * A request to resolve the implementation locations of a symbol at a given text
     * document position. The request's parameter is of type {@link TextDocumentPositionParams}
     * the response is of type {@link Definition} or a Thenable that resolves to such.
     */
    public const IMPLEMENTATION_REQUEST = [
        'method' => 'textDocument/implementation',
        'typeName' => 'ImplementationRequest',
        'clientCapability' => 'textDocument.implementation',
        'messageDirection' => MessageDirection::ClientToServer,
        'partialResult' => 'array',
        'registrationOptions' => ImplementationRegistrationOptions::class,
        'result' => Location::class . '|array',
        'serverCapability' => 'implementationProvider',
        'params' => ImplementationParams::class,
    ];

    /**
     * Request "textDocument/inlayHint".
     *
     * A request to provide inlay hints in a document. The request's parameter is of
     * type {@link InlayHintsParams}, the response is of type
     * {@link InlayHint InlayHint[]} or a Thenable that resolves to such.
     *
     * @since 3.17.0
     */
    public const INLAY_HINT_REQUEST = [
        'method' => 'textDocument/inlayHint',
        'typeName' => 'InlayHintRequest',
        'clientCapability' => 'textDocument.inlayHint',
        'messageDirection' => MessageDirection::ClientToServer,
        'partialResult' => 'array',
        'registrationOptions' => InlayHintRegistrationOptions::class,
        'result' => 'array',
        'serverCapability' => 'inlayHintProvider',
        'params' => InlayHintParams::class,
    ];

    /**
     * Request "textDocument/inlineCompletion".
     *
     * A request to provide inline completions in a document. The request's parameter is of
     * type {@link InlineCompletionParams}, the response is of type
     * {@link InlineCompletion InlineCompletion[]} or a Thenable that resolves to such.
     *
     * @since 3.18.0
     *
     * @proposed
     *
     * @todo is proposed and may be changed
     */
    public const INLINE_COMPLETION_REQUEST = [
        'method' => 'textDocument/inlineCompletion',
        'typeName' => 'InlineCompletionRequest',
        'clientCapability' => 'textDocument.inlineCompletion',
        'messageDirection' => MessageDirection::ClientToServer,
        'partialResult' => 'array',
        'registrationOptions' => InlineCompletionRegistrationOptions::class,
        'result' => InlineCompletionList::class . '|array',
        'serverCapability' => 'inlineCompletionProvider',
        'params' => InlineCompletionParams::class,
    ];

    /**
     * Request "textDocument/inlineValue".
     *
     * A request to provide inline values in a document. The request's parameter is of
     * type {@link InlineValueParams}, the response is of type
     * {@link InlineValue InlineValue[]} or a Thenable that resolves to such.
     *
     * @since 3.17.0
     */
    public const INLINE_VALUE_REQUEST = [
        'method' => 'textDocument/inlineValue',
        'typeName' => 'InlineValueRequest',
        'clientCapability' => 'textDocument.inlineValue',
        'messageDirection' => MessageDirection::ClientToServer,
        'partialResult' => 'array',
        'registrationOptions' => InlineValueRegistrationOptions::class,
        'result' => 'array',
        'serverCapability' => 'inlineValueProvider',
        'params' => InlineValueParams::class,
    ];

    /**
     * Request "textDocument/linkedEditingRange".
     *
     * A request to provide ranges that can be edited together.
     *
     * @since 3.16.0
     */
    public const LINKED_EDITING_RANGE_REQUEST = [
        'method' => 'textDocument/linkedEditingRange',
        'typeName' => 'LinkedEditingRangeRequest',
        'clientCapability' => 'textDocument.linkedEditingRange',
        'messageDirection' => MessageDirection::ClientToServer,
        'registrationOptions' => LinkedEditingRangeRegistrationOptions::class,
        'result' => LinkedEditingRanges::class,
        'serverCapability' => 'linkedEditingRangeProvider',
        'params' => LinkedEditingRangeParams::class,
    ];

    /**
     * Request "textDocument/moniker".
     *
     * A request to get the moniker of a symbol at a given text document position.
     * The request parameter is of type {@link TextDocumentPositionParams}.
     * The response is of type {@link Moniker Moniker[]} or `null`.
     */
    public const MONIKER_REQUEST = [
        'method' => 'textDocument/moniker',
        'typeName' => 'MonikerRequest',
        'clientCapability' => 'textDocument.moniker',
        'messageDirection' => MessageDirection::ClientToServer,
        'partialResult' => 'array',
        'registrationOptions' => MonikerRegistrationOptions::class,
        'result' => 'array',
        'serverCapability' => 'monikerProvider',
        'params' => MonikerParams::class,
    ];

    /**
     * Request "textDocument/onTypeFormatting".
     *
     * A request to format a document on type.
     */
    public const DOCUMENT_ON_TYPE_FORMATTING_REQUEST = [
        'method' => 'textDocument/onTypeFormatting',
        'typeName' => 'DocumentOnTypeFormattingRequest',
        'clientCapability' => 'textDocument.onTypeFormatting',
        'messageDirection' => MessageDirection::ClientToServer,
        'registrationOptions' => DocumentOnTypeFormattingRegistrationOptions::class,
        'result' => 'array',
        'serverCapability' => 'documentOnTypeFormattingProvider',
        'params' => DocumentOnTypeFormattingParams::class,
    ];

    /**
     * Request "textDocument/prepareCallHierarchy".
     *
     * A request to result a `CallHierarchyItem` in a document at a given position.
     * Can be used as an input to an incoming or outgoing call hierarchy.
     *
     * @since 3.16.0
     */
    public const CALL_HIERARCHY_PREPARE_REQUEST = [
        'method' => 'textDocument/prepareCallHierarchy',
        'typeName' => 'CallHierarchyPrepareRequest',
        'clientCapability' => 'textDocument.callHierarchy',
        'messageDirection' => MessageDirection::ClientToServer,
        'registrationOptions' => CallHierarchyRegistrationOptions::class,
        'result' => 'array',
        'serverCapability' => 'callHierarchyProvider',
        'params' => CallHierarchyPrepareParams::class,
    ];

    /**
     * Request "textDocument/prepareRename".
     *
     * A request to test and perform the setup necessary for a rename.
     *
     * @since 3.16 - support for default behavior
     */
    public const PREPARE_RENAME_REQUEST = [
        'method' => 'textDocument/prepareRename',
        'typeName' => 'PrepareRenameRequest',
        'clientCapability' => 'textDocument.rename.prepareSupport',
        'messageDirection' => MessageDirection::ClientToServer,
        'result' => Range::class . '|' . PrepareRenamePlaceholder::class . '|' . PrepareRenameDefaultBehavior::class,
        'serverCapability' => 'renameProvider.prepareProvider',
        'params' => PrepareRenameParams::class,
    ];

    /**
     * Request "textDocument/prepareTypeHierarchy".
     *
     * A request to result a `TypeHierarchyItem` in a document at a given position.
     * Can be used as an input to a subtypes or supertypes type hierarchy.
     *
     * @since 3.17.0
     */
    public const TYPE_HIERARCHY_PREPARE_REQUEST = [
        'method' => 'textDocument/prepareTypeHierarchy',
        'typeName' => 'TypeHierarchyPrepareRequest',
        'clientCapability' => 'textDocument.typeHierarchy',
        'messageDirection' => MessageDirection::ClientToServer,
        'registrationOptions' => TypeHierarchyRegistrationOptions::class,
        'result' => 'array',
        'serverCapability' => 'typeHierarchyProvider',
        'params' => TypeHierarchyPrepareParams::class,
    ];

    /**
     * Request "textDocument/rangeFormatting".
     *
     * A request to format a range in a document.
     */
    public const DOCUMENT_RANGE_FORMATTING_REQUEST = [
        'method' => 'textDocument/rangeFormatting',
        'typeName' => 'DocumentRangeFormattingRequest',
        'clientCapability' => 'textDocument.rangeFormatting',
        'messageDirection' => MessageDirection::ClientToServer,
        'registrationOptions' => DocumentRangeFormattingRegistrationOptions::class,
        'result' => 'array',
        'serverCapability' => 'documentRangeFormattingProvider',
        'params' => DocumentRangeFormattingParams::class,
    ];

    /**
     * Request "textDocument/rangesFormatting".
     *
     * A request to format ranges in a document.
     *
     * @since 3.18.0
     *
     * @proposed
     *
     * @todo is proposed and may be changed
     */
    public const DOCUMENT_RANGES_FORMATTING_REQUEST = [
        'method' => 'textDocument/rangesFormatting',
        'typeName' => 'DocumentRangesFormattingRequest',
        'clientCapability' => 'textDocument.rangeFormatting.rangesSupport',
        'messageDirection' => MessageDirection::ClientToServer,
        'registrationOptions' => DocumentRangeFormattingRegistrationOptions::class,
        'result' => 'array',
        'serverCapability' => 'documentRangeFormattingProvider.rangesSupport',
        'params' => DocumentRangesFormattingParams::class,
    ];

    /**
     * Request "textDocument/references".
     *
     * A request to resolve project-wide references for the symbol denoted
     * by the given text document position. The request's parameter is of
     * type {@link ReferenceParams} the response is of type
     * {@link Location Location[]} or a Thenable that resolves to such.
     */
    public const REFERENCES_REQUEST = [
        'method' => 'textDocument/references',
        'typeName' => 'ReferencesRequest',
        'clientCapability' => 'textDocument.references',
        'messageDirection' => MessageDirection::ClientToServer,
        'partialResult' => 'array',
        'registrationOptions' => ReferenceRegistrationOptions::class,
        'result' => 'array',
        'serverCapability' => 'referencesProvider',
        'params' => ReferenceParams::class,
    ];

    /**
     * Request "textDocument/rename".
     *
     * A request to rename a symbol.
     */
    public const RENAME_REQUEST = [
        'method' => 'textDocument/rename',
        'typeName' => 'RenameRequest',
        'clientCapability' => 'textDocument.rename',
        'messageDirection' => MessageDirection::ClientToServer,
        'registrationOptions' => RenameRegistrationOptions::class,
        'result' => WorkspaceEdit::class,
        'serverCapability' => 'renameProvider',
        'params' => RenameParams::class,
    ];

    /**
     * Request "textDocument/selectionRange".
     *
     * A request to provide selection ranges in a document. The request's
     * parameter is of type {@link SelectionRangeParams}, the
     * response is of type {@link SelectionRange SelectionRange[]} or a Thenable
     * that resolves to such.
     */
    public const SELECTION_RANGE_REQUEST = [
        'method' => 'textDocument/selectionRange',
        'typeName' => 'SelectionRangeRequest',
        'clientCapability' => 'textDocument.selectionRange',
        'messageDirection' => MessageDirection::ClientToServer,
        'partialResult' => 'array',
        'registrationOptions' => SelectionRangeRegistrationOptions::class,
        'result' => 'array',
        'serverCapability' => 'selectionRangeProvider',
        'params' => SelectionRangeParams::class,
    ];

    /**
     * Request "textDocument/semanticTokens/full".
     *
     * @since 3.16.0
     */
    public const SEMANTIC_TOKENS_REQUEST = [
        'method' => 'textDocument/semanticTokens/full',
        'typeName' => 'SemanticTokensRequest',
        'clientCapability' => 'textDocument.semanticTokens',
        'messageDirection' => MessageDirection::ClientToServer,
        'partialResult' => SemanticTokensPartialResult::class,
        'registrationOptions' => SemanticTokensRegistrationOptions::class,
        'registrationMethod' => 'textDocument/semanticTokens',
        'result' => SemanticTokens::class,
        'serverCapability' => 'semanticTokensProvider',
        'params' => SemanticTokensParams::class,
    ];

    /**
     * Request "textDocument/semanticTokens/full/delta".
     *
     * @since 3.16.0
     */
    public const SEMANTIC_TOKENS_DELTA_REQUEST = [
        'method' => 'textDocument/semanticTokens/full/delta',
        'typeName' => 'SemanticTokensDeltaRequest',
        'clientCapability' => 'textDocument.semanticTokens.requests.full.delta',
        'messageDirection' => MessageDirection::ClientToServer,
        'partialResult' => SemanticTokensPartialResult::class . '|' . SemanticTokensDeltaPartialResult::class,
        'registrationOptions' => SemanticTokensRegistrationOptions::class,
        'registrationMethod' => 'textDocument/semanticTokens',
        'result' => SemanticTokens::class . '|' . SemanticTokensDelta::class,
        'serverCapability' => 'semanticTokensProvider.full.delta',
        'params' => SemanticTokensDeltaParams::class,
    ];

    /**
     * Request "textDocument/semanticTokens/range".
     *
     * @since 3.16.0
     */
    public const SEMANTIC_TOKENS_RANGE_REQUEST = [
        'method' => 'textDocument/semanticTokens/range',
        'typeName' => 'SemanticTokensRangeRequest',
        'clientCapability' => 'textDocument.semanticTokens.requests.range',
        'messageDirection' => MessageDirection::ClientToServer,
        'partialResult' => SemanticTokensPartialResult::class,
        'registrationMethod' => 'textDocument/semanticTokens',
        'result' => SemanticTokens::class,
        'serverCapability' => 'semanticTokensProvider.range',
        'params' => SemanticTokensRangeParams::class,
    ];

    /**
     * Request "textDocument/signatureHelp".
     */
    public const SIGNATURE_HELP_REQUEST = [
        'method' => 'textDocument/signatureHelp',
        'typeName' => 'SignatureHelpRequest',
        'clientCapability' => 'textDocument.signatureHelp',
        'messageDirection' => MessageDirection::ClientToServer,
        'registrationOptions' => SignatureHelpRegistrationOptions::class,
        'result' => SignatureHelp::class,
        'serverCapability' => 'signatureHelpProvider',
        'params' => SignatureHelpParams::class,
    ];

    /**
     * Request "textDocument/typeDefinition".
     *
     * A request to resolve the type definition locations of a symbol at a given text
     * document position. The request's parameter is of type {@link TextDocumentPositionParams}
     * the response is of type {@link Definition} or a Thenable that resolves to such.
     */
    public const TYPE_DEFINITION_REQUEST = [
        'method' => 'textDocument/typeDefinition',
        'typeName' => 'TypeDefinitionRequest',
        'clientCapability' => 'textDocument.typeDefinition',
        'messageDirection' => MessageDirection::ClientToServer,
        'partialResult' => 'array',
        'registrationOptions' => TypeDefinitionRegistrationOptions::class,
        'result' => Location::class . '|array',
        'serverCapability' => 'typeDefinitionProvider',
        'params' => TypeDefinitionParams::class,
    ];

    /**
     * Request "textDocument/willSaveWaitUntil".
     *
     * A document will save request is sent from the client to the server before
     * the document is actually saved. The request can return an array of TextEdits
     * which will be applied to the text document before it is saved. Please note that
     * clients might drop results if computing the text edits took too long or if a
     * server constantly fails on this request. This is done to keep the save fast and
     * reliable.
     */
    public const WILL_SAVE_TEXT_DOCUMENT_WAIT_UNTIL_REQUEST = [
        'method' => 'textDocument/willSaveWaitUntil',
        'typeName' => 'WillSaveTextDocumentWaitUntilRequest',
        'clientCapability' => 'textDocument.synchronization.willSaveWaitUntil',
        'messageDirection' => MessageDirection::ClientToServer,
        'registrationOptions' => TextDocumentRegistrationOptions::class,
        'result' => 'array',
        'serverCapability' => 'textDocumentSync.willSaveWaitUntil',
        'params' => WillSaveTextDocumentParams::class,
    ];

    /**
     * Request "typeHierarchy/subtypes".
     *
     * A request to resolve the subtypes for a given `TypeHierarchyItem`.
     *
     * @since 3.17.0
     */
    public const TYPE_HIERARCHY_SUBTYPES_REQUEST = [
        'method' => 'typeHierarchy/subtypes',
        'typeName' => 'TypeHierarchySubtypesRequest',
        'messageDirection' => MessageDirection::ClientToServer,
        'partialResult' => 'array',
        'result' => 'array',
        'params' => TypeHierarchySubtypesParams::class,
    ];

    /**
     * Request "typeHierarchy/supertypes".
     *
     * A request to resolve the supertypes for a given `TypeHierarchyItem`.
     *
     * @since 3.17.0
     */
    public const TYPE_HIERARCHY_SUPERTYPES_REQUEST = [
        'method' => 'typeHierarchy/supertypes',
        'typeName' => 'TypeHierarchySupertypesRequest',
        'messageDirection' => MessageDirection::ClientToServer,
        'partialResult' => 'array',
        'result' => 'array',
        'params' => TypeHierarchySupertypesParams::class,
    ];

    /**
     * Request "window/showDocument".
     *
     * A request to show a document. This request might open an
     * external program depending on the value of the URI to open.
     * For example a request to open `https://code.visualstudio.com/`
     * will very likely open the URI in a WEB browser.
     *
     * @since 3.16.0
     */
    public const SHOW_DOCUMENT_REQUEST = [
        'method' => 'window/showDocument',
        'typeName' => 'ShowDocumentRequest',
        'clientCapability' => 'window.showDocument.support',
        'messageDirection' => MessageDirection::ServerToClient,
        'result' => ShowDocumentResult::class,
        'params' => ShowDocumentParams::class,
    ];

    /**
     * Request "window/showMessageRequest".
     *
     * The show message request is sent from the server to the client to show a message
     * and a set of options actions to the user.
     */
    public const SHOW_MESSAGE_REQUEST = [
        'method' => 'window/showMessageRequest',
        'typeName' => 'ShowMessageRequest',
        'clientCapability' => 'window.showMessage',
        'messageDirection' => MessageDirection::ServerToClient,
        'result' => MessageActionItem::class,
        'params' => ShowMessageRequestParams::class,
    ];

    /**
     * Request "window/workDoneProgress/create".
     *
     * The `window/workDoneProgress/create` request is sent from the server to the client to initiate progress
     * reporting from the server.
     */
    public const WORK_DONE_PROGRESS_CREATE_REQUEST = [
        'method' => 'window/workDoneProgress/create',
        'typeName' => 'WorkDoneProgressCreateRequest',
        'clientCapability' => 'window.workDoneProgress',
        'messageDirection' => MessageDirection::ServerToClient,
        'result' => 'null',
        'params' => WorkDoneProgressCreateParams::class,
    ];

    /**
     * Request "workspace/applyEdit".
     *
     * A request sent from the server to the client to modified certain resources.
     */
    public const APPLY_WORKSPACE_EDIT_REQUEST = [
        'method' => 'workspace/applyEdit',
        'typeName' => 'ApplyWorkspaceEditRequest',
        'clientCapability' => 'workspace.applyEdit',
        'messageDirection' => MessageDirection::ServerToClient,
        'result' => ApplyWorkspaceEditResult::class,
        'params' => ApplyWorkspaceEditParams::class,
    ];

    /**
     * Request "workspace/codeLens/refresh".
     *
     * A request to refresh all code actions
     *
     * @since 3.16.0
     */
    public const CODE_LENS_REFRESH_REQUEST = [
        'method' => 'workspace/codeLens/refresh',
        'typeName' => 'CodeLensRefreshRequest',
        'clientCapability' => 'workspace.codeLens',
        'messageDirection' => MessageDirection::ServerToClient,
        'result' => 'null',
    ];

    /**
     * Request "workspace/configuration".
     *
     * The 'workspace/configuration' request is sent from the server to the client to fetch a certain
     * configuration setting.
     *
     * This pull model replaces the old push model were the client signaled configuration change via an
     * event. If the server still needs to react to configuration changes (since the server caches the
     * result of `workspace/configuration` requests) the server should register for an empty configuration
     * change event and empty the cache if such an event is received.
     */
    public const CONFIGURATION_REQUEST = [
        'method' => 'workspace/configuration',
        'typeName' => 'ConfigurationRequest',
        'clientCapability' => 'workspace.configuration',
        'messageDirection' => MessageDirection::ServerToClient,
        'result' => 'array',
        'params' => ConfigurationParams::class,
    ];

    /**
     * Request "workspace/diagnostic".
     *
     * The workspace diagnostic request definition.
     *
     * @since 3.17.0
     */
    public const WORKSPACE_DIAGNOSTIC_REQUEST = [
        'method' => 'workspace/diagnostic',
        'typeName' => 'WorkspaceDiagnosticRequest',
        'clientCapability' => 'workspace.diagnostics',
        'errorData' => DiagnosticServerCancellationData::class,
        'messageDirection' => MessageDirection::ClientToServer,
        'partialResult' => WorkspaceDiagnosticReportPartialResult::class,
        'result' => WorkspaceDiagnosticReport::class,
        'serverCapability' => 'diagnosticProvider.workspaceDiagnostics',
        'params' => WorkspaceDiagnosticParams::class,
    ];

    /**
     * Request "workspace/diagnostic/refresh".
     *
     * The diagnostic refresh request definition.
     *
     * @since 3.17.0
     */
    public const DIAGNOSTIC_REFRESH_REQUEST = [
        'method' => 'workspace/diagnostic/refresh',
        'typeName' => 'DiagnosticRefreshRequest',
        'clientCapability' => 'workspace.diagnostics.refreshSupport',
        'messageDirection' => MessageDirection::ServerToClient,
        'result' => 'null',
    ];

    /**
     * Request "workspace/executeCommand".
     *
     * A request send from the client to the server to execute a command. The request might return
     * a workspace edit which the client will apply to the workspace.
     */
    public const EXECUTE_COMMAND_REQUEST = [
        'method' => 'workspace/executeCommand',
        'typeName' => 'ExecuteCommandRequest',
        'clientCapability' => 'workspace.executeCommand',
        'messageDirection' => MessageDirection::ClientToServer,
        'registrationOptions' => ExecuteCommandRegistrationOptions::class,
        'result' => 'mixed',
        'serverCapability' => 'executeCommandProvider',
        'params' => ExecuteCommandParams::class,
    ];

    /**
     * Request "workspace/foldingRange/refresh".
     *
     * @since 3.18.0
     *
     * @proposed
     *
     * @todo is proposed and may be changed
     */
    public const FOLDING_RANGE_REFRESH_REQUEST = [
        'method' => 'workspace/foldingRange/refresh',
        'typeName' => 'FoldingRangeRefreshRequest',
        'clientCapability' => 'workspace.foldingRange.refreshSupport',
        'messageDirection' => MessageDirection::ServerToClient,
        'result' => 'null',
    ];

    /**
     * Request "workspace/inlayHint/refresh".
     *
     * @since 3.17.0
     */
    public const INLAY_HINT_REFRESH_REQUEST = [
        'method' => 'workspace/inlayHint/refresh',
        'typeName' => 'InlayHintRefreshRequest',
        'clientCapability' => 'workspace.inlayHint.refreshSupport',
        'messageDirection' => MessageDirection::ServerToClient,
        'result' => 'null',
    ];

    /**
     * Request "workspace/inlineValue/refresh".
     *
     * @since 3.17.0
     */
    public const INLINE_VALUE_REFRESH_REQUEST = [
        'method' => 'workspace/inlineValue/refresh',
        'typeName' => 'InlineValueRefreshRequest',
        'clientCapability' => 'workspace.inlineValue.refreshSupport',
        'messageDirection' => MessageDirection::ServerToClient,
        'result' => 'null',
    ];

    /**
     * Request "workspace/semanticTokens/refresh".
     *
     * @since 3.16.0
     */
    public const SEMANTIC_TOKENS_REFRESH_REQUEST = [
        'method' => 'workspace/semanticTokens/refresh',
        'typeName' => 'SemanticTokensRefreshRequest',
        'clientCapability' => 'workspace.semanticTokens.refreshSupport',
        'messageDirection' => MessageDirection::ServerToClient,
        'result' => 'null',
    ];

    /**
     * Request "workspace/symbol".
     *
     * A request to list project-wide symbols matching the query string given
     * by the {@link WorkspaceSymbolParams}. The response is
     * of type {@link SymbolInformation SymbolInformation[]} or a Thenable that
     * resolves to such.
     *
     * @since 3.17.0 - support for WorkspaceSymbol in the returned data. Clients
     *  need to advertise support for WorkspaceSymbols via the client capability
     *  `workspace.symbol.resolveSupport`.
     * @since 3.17.0 - support for WorkspaceSymbol in the returned data. Clients
     * need to advertise support for WorkspaceSymbols via the client capability
     * `workspace.symbol.resolveSupport`.
     */
    public const WORKSPACE_SYMBOL_REQUEST = [
        'method' => 'workspace/symbol',
        'typeName' => 'WorkspaceSymbolRequest',
        'clientCapability' => 'workspace.symbol',
        'messageDirection' => MessageDirection::ClientToServer,
        'partialResult' => 'array',
        'registrationOptions' => WorkspaceSymbolRegistrationOptions::class,
        'result' => 'array',
        'serverCapability' => 'workspaceSymbolProvider',
        'params' => WorkspaceSymbolParams::class,
    ];

    /**
     * Request "workspace/textDocumentContent".
     *
     * The `workspace/textDocumentContent` request is sent from the client to the
     * server to request the content of a text document.
     *
     * @since 3.18.0
     *
     * @proposed
     *
     * @todo is proposed and may be changed
     */
    public const TEXT_DOCUMENT_CONTENT_REQUEST = [
        'method' => 'workspace/textDocumentContent',
        'typeName' => 'TextDocumentContentRequest',
        'clientCapability' => 'workspace.textDocumentContent',
        'messageDirection' => MessageDirection::ClientToServer,
        'registrationOptions' => TextDocumentContentRegistrationOptions::class,
        'result' => TextDocumentContentResult::class,
        'serverCapability' => 'workspace.textDocumentContent',
        'params' => TextDocumentContentParams::class,
    ];

    /**
     * Request "workspace/textDocumentContent/refresh".
     *
     * The `workspace/textDocumentContent` request is sent from the server to the client to refresh
     * the content of a specific text document.
     *
     * @since 3.18.0
     *
     * @proposed
     *
     * @todo is proposed and may be changed
     */
    public const TEXT_DOCUMENT_CONTENT_REFRESH_REQUEST = [
        'method' => 'workspace/textDocumentContent/refresh',
        'typeName' => 'TextDocumentContentRefreshRequest',
        'messageDirection' => MessageDirection::ServerToClient,
        'result' => 'null',
        'params' => TextDocumentContentRefreshParams::class,
    ];

    /**
     * Request "workspace/willCreateFiles".
     *
     * The will create files request is sent from the client to the server before files are actually
     * created as long as the creation is triggered from within the client.
     *
     * The request can return a `WorkspaceEdit` which will be applied to workspace before the
     * files are created. Hence the `WorkspaceEdit` can not manipulate the content of the file
     * to be created.
     *
     * @since 3.16.0
     */
    public const WILL_CREATE_FILES_REQUEST = [
        'method' => 'workspace/willCreateFiles',
        'typeName' => 'WillCreateFilesRequest',
        'clientCapability' => 'workspace.fileOperations.willCreate',
        'messageDirection' => MessageDirection::ClientToServer,
        'registrationOptions' => FileOperationRegistrationOptions::class,
        'result' => WorkspaceEdit::class,
        'serverCapability' => 'workspace.fileOperations.willCreate',
        'params' => CreateFilesParams::class,
    ];

    /**
     * Request "workspace/willDeleteFiles".
     *
     * The did delete files notification is sent from the client to the server when
     * files were deleted from within the client.
     *
     * @since 3.16.0
     */
    public const WILL_DELETE_FILES_REQUEST = [
        'method' => 'workspace/willDeleteFiles',
        'typeName' => 'WillDeleteFilesRequest',
        'clientCapability' => 'workspace.fileOperations.willDelete',
        'messageDirection' => MessageDirection::ClientToServer,
        'registrationOptions' => FileOperationRegistrationOptions::class,
        'result' => WorkspaceEdit::class,
        'serverCapability' => 'workspace.fileOperations.willDelete',
        'params' => DeleteFilesParams::class,
    ];

    /**
     * Request "workspace/willRenameFiles".
     *
     * The will rename files request is sent from the client to the server before files are actually
     * renamed as long as the rename is triggered from within the client.
     *
     * @since 3.16.0
     */
    public const WILL_RENAME_FILES_REQUEST = [
        'method' => 'workspace/willRenameFiles',
        'typeName' => 'WillRenameFilesRequest',
        'clientCapability' => 'workspace.fileOperations.willRename',
        'messageDirection' => MessageDirection::ClientToServer,
        'registrationOptions' => FileOperationRegistrationOptions::class,
        'result' => WorkspaceEdit::class,
        'serverCapability' => 'workspace.fileOperations.willRename',
        'params' => RenameFilesParams::class,
    ];

    /**
     * Request "workspace/workspaceFolders".
     *
     * The `workspace/workspaceFolders` is sent from the server to the client to fetch the open workspace folders.
     */
    public const WORKSPACE_FOLDERS_REQUEST = [
        'method' => 'workspace/workspaceFolders',
        'typeName' => 'WorkspaceFoldersRequest',
        'clientCapability' => 'workspace.workspaceFolders',
        'messageDirection' => MessageDirection::ServerToClient,
        'result' => 'array',
        'serverCapability' => 'workspace.workspaceFolders',
    ];

    /**
     * Request "workspaceSymbol/resolve".
     *
     * A request to resolve the range inside the workspace
     * symbol's location.
     *
     * @since 3.17.0
     */
    public const WORKSPACE_SYMBOL_RESOLVE_REQUEST = [
        'method' => 'workspaceSymbol/resolve',
        'typeName' => 'WorkspaceSymbolResolveRequest',
        'clientCapability' => 'workspace.symbol.resolveSupport',
        'messageDirection' => MessageDirection::ClientToServer,
        'result' => WorkspaceSymbol::class,
        'serverCapability' => 'workspaceSymbolProvider.resolveProvider',
        'params' => WorkspaceSymbol::class,
    ];
}
