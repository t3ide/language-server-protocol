<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Request;

class RequestMethods
{
    /**
     * InitializeRequest "initialize".
     *
     * The initialize request is sent from the client to the server.
     * It is sent once as the request after starting up the server.
     * The requests parameter is of type {@link InitializeParams}
     * the response if of type {@link InitializeResult} of a Thenable that
     * resolves to such.
     */
    public const INITIALIZE_REQUEST = 'initialize';

    /**
     * ShutdownRequest "shutdown".
     *
     * A shutdown request is sent from the client to the server.
     * It is sent once when the client decides to shutdown the
     * server. The only notification that is sent after a shutdown request
     * is the exit event.
     */
    public const SHUTDOWN_REQUEST = 'shutdown';

    /**
     * CallHierarchyIncomingCallsRequest "callHierarchy/incomingCalls".
     *
     * A request to resolve the incoming calls for a given `CallHierarchyItem`.
     *
     * @since 3.16.0
     */
    public const CALL_HIERARCHY_INCOMING_CALLS_REQUEST = 'callHierarchy/incomingCalls';

    /**
     * CallHierarchyOutgoingCallsRequest "callHierarchy/outgoingCalls".
     *
     * A request to resolve the outgoing calls for a given `CallHierarchyItem`.
     *
     * @since 3.16.0
     */
    public const CALL_HIERARCHY_OUTGOING_CALLS_REQUEST = 'callHierarchy/outgoingCalls';

    /**
     * RegistrationRequest "client/registerCapability".
     *
     * The `client/registerCapability` request is sent from the server to the client to register a new capability
     * handler on the client side.
     */
    public const REGISTRATION_REQUEST = 'client/registerCapability';

    /**
     * UnregistrationRequest "client/unregisterCapability".
     *
     * The `client/unregisterCapability` request is sent from the server to the client to unregister a previously registered capability
     * handler on the client side.
     */
    public const UNREGISTRATION_REQUEST = 'client/unregisterCapability';

    /**
     * CodeActionResolveRequest "codeAction/resolve".
     *
     * Request to resolve additional information for a given code action.The request's
     * parameter is of type {@link CodeAction} the response
     * is of type {@link CodeAction} or a Thenable that resolves to such.
     */
    public const CODE_ACTION_RESOLVE_REQUEST = 'codeAction/resolve';

    /**
     * CodeLensResolveRequest "codeLens/resolve".
     *
     * A request to resolve a command for a given code lens.
     */
    public const CODE_LENS_RESOLVE_REQUEST = 'codeLens/resolve';

    /**
     * CompletionResolveRequest "completionItem/resolve".
     *
     * Request to resolve additional information for a given completion item.The request's
     * parameter is of type {@link CompletionItem} the response
     * is of type {@link CompletionItem} or a Thenable that resolves to such.
     */
    public const COMPLETION_RESOLVE_REQUEST = 'completionItem/resolve';

    /**
     * DocumentLinkResolveRequest "documentLink/resolve".
     *
     * Request to resolve additional information for a given document link. The request's
     * parameter is of type {@link DocumentLink} the response
     * is of type {@link DocumentLink} or a Thenable that resolves to such.
     */
    public const DOCUMENT_LINK_RESOLVE_REQUEST = 'documentLink/resolve';

    /**
     * InlayHintResolveRequest "inlayHint/resolve".
     *
     * A request to resolve additional properties for an inlay hint.
     * The request's parameter is of type {@link InlayHint}, the response is
     * of type {@link InlayHint} or a Thenable that resolves to such.
     *
     * @since 3.17.0
     */
    public const INLAY_HINT_RESOLVE_REQUEST = 'inlayHint/resolve';

    /**
     * CodeActionRequest "textDocument/codeAction".
     *
     * A request to provide commands for the given text document and range.
     */
    public const CODE_ACTION_REQUEST = 'textDocument/codeAction';

    /**
     * CodeLensRequest "textDocument/codeLens".
     *
     * A request to provide code lens for the given text document.
     */
    public const CODE_LENS_REQUEST = 'textDocument/codeLens';

    /**
     * ColorPresentationRequest "textDocument/colorPresentation".
     *
     * A request to list all presentation for a color. The request's
     * parameter is of type {@link ColorPresentationParams} the
     * response is of type {@link ColorInformation ColorInformation[]} or a Thenable
     * that resolves to such.
     */
    public const COLOR_PRESENTATION_REQUEST = 'textDocument/colorPresentation';

    /**
     * CompletionRequest "textDocument/completion".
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
    public const COMPLETION_REQUEST = 'textDocument/completion';

    /**
     * DeclarationRequest "textDocument/declaration".
     *
     * A request to resolve the type definition locations of a symbol at a given text
     * document position. The request's parameter is of type {@link TextDocumentPositionParams}
     * the response is of type {@link Declaration} or a typed array of {@link DeclarationLink}
     * or a Thenable that resolves to such.
     */
    public const DECLARATION_REQUEST = 'textDocument/declaration';

    /**
     * DefinitionRequest "textDocument/definition".
     *
     * A request to resolve the definition location of a symbol at a given text
     * document position. The request's parameter is of type {@link TextDocumentPosition}
     * the response is of either type {@link Definition} or a typed array of
     * {@link DefinitionLink} or a Thenable that resolves to such.
     */
    public const DEFINITION_REQUEST = 'textDocument/definition';

    /**
     * DocumentDiagnosticRequest "textDocument/diagnostic".
     *
     * The document diagnostic request definition.
     *
     * @since 3.17.0
     */
    public const DOCUMENT_DIAGNOSTIC_REQUEST = 'textDocument/diagnostic';

    /**
     * DocumentColorRequest "textDocument/documentColor".
     *
     * A request to list all color symbols found in a given text document. The request's
     * parameter is of type {@link DocumentColorParams} the
     * response is of type {@link ColorInformation ColorInformation[]} or a Thenable
     * that resolves to such.
     */
    public const DOCUMENT_COLOR_REQUEST = 'textDocument/documentColor';

    /**
     * DocumentHighlightRequest "textDocument/documentHighlight".
     *
     * Request to resolve a {@link DocumentHighlight} for a given
     * text document position. The request's parameter is of type {@link TextDocumentPosition}
     * the request response is an array of type {@link DocumentHighlight}
     * or a Thenable that resolves to such.
     */
    public const DOCUMENT_HIGHLIGHT_REQUEST = 'textDocument/documentHighlight';

    /**
     * DocumentLinkRequest "textDocument/documentLink".
     *
     * A request to provide document links
     */
    public const DOCUMENT_LINK_REQUEST = 'textDocument/documentLink';

    /**
     * DocumentSymbolRequest "textDocument/documentSymbol".
     *
     * A request to list all symbols found in a given text document. The request's
     * parameter is of type {@link TextDocumentIdentifier} the
     * response is of type {@link SymbolInformation SymbolInformation[]} or a Thenable
     * that resolves to such.
     */
    public const DOCUMENT_SYMBOL_REQUEST = 'textDocument/documentSymbol';

    /**
     * FoldingRangeRequest "textDocument/foldingRange".
     *
     * A request to provide folding ranges in a document. The request's
     * parameter is of type {@link FoldingRangeParams}, the
     * response is of type {@link FoldingRangeList} or a Thenable
     * that resolves to such.
     */
    public const FOLDING_RANGE_REQUEST = 'textDocument/foldingRange';

    /**
     * DocumentFormattingRequest "textDocument/formatting".
     *
     * A request to format a whole document.
     */
    public const DOCUMENT_FORMATTING_REQUEST = 'textDocument/formatting';

    /**
     * HoverRequest "textDocument/hover".
     *
     * Request to request hover information at a given text document position. The request's
     * parameter is of type {@link TextDocumentPosition} the response is of
     * type {@link Hover} or a Thenable that resolves to such.
     */
    public const HOVER_REQUEST = 'textDocument/hover';

    /**
     * ImplementationRequest "textDocument/implementation".
     *
     * A request to resolve the implementation locations of a symbol at a given text
     * document position. The request's parameter is of type {@link TextDocumentPositionParams}
     * the response is of type {@link Definition} or a Thenable that resolves to such.
     */
    public const IMPLEMENTATION_REQUEST = 'textDocument/implementation';

    /**
     * InlayHintRequest "textDocument/inlayHint".
     *
     * A request to provide inlay hints in a document. The request's parameter is of
     * type {@link InlayHintsParams}, the response is of type
     * {@link InlayHint InlayHint[]} or a Thenable that resolves to such.
     *
     * @since 3.17.0
     */
    public const INLAY_HINT_REQUEST = 'textDocument/inlayHint';

    /**
     * InlineCompletionRequest "textDocument/inlineCompletion".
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
    public const INLINE_COMPLETION_REQUEST = 'textDocument/inlineCompletion';

    /**
     * InlineValueRequest "textDocument/inlineValue".
     *
     * A request to provide inline values in a document. The request's parameter is of
     * type {@link InlineValueParams}, the response is of type
     * {@link InlineValue InlineValue[]} or a Thenable that resolves to such.
     *
     * @since 3.17.0
     */
    public const INLINE_VALUE_REQUEST = 'textDocument/inlineValue';

    /**
     * LinkedEditingRangeRequest "textDocument/linkedEditingRange".
     *
     * A request to provide ranges that can be edited together.
     *
     * @since 3.16.0
     */
    public const LINKED_EDITING_RANGE_REQUEST = 'textDocument/linkedEditingRange';

    /**
     * MonikerRequest "textDocument/moniker".
     *
     * A request to get the moniker of a symbol at a given text document position.
     * The request parameter is of type {@link TextDocumentPositionParams}.
     * The response is of type {@link Moniker Moniker[]} or `null`.
     */
    public const MONIKER_REQUEST = 'textDocument/moniker';

    /**
     * DocumentOnTypeFormattingRequest "textDocument/onTypeFormatting".
     *
     * A request to format a document on type.
     */
    public const DOCUMENT_ON_TYPE_FORMATTING_REQUEST = 'textDocument/onTypeFormatting';

    /**
     * CallHierarchyPrepareRequest "textDocument/prepareCallHierarchy".
     *
     * A request to result a `CallHierarchyItem` in a document at a given position.
     * Can be used as an input to an incoming or outgoing call hierarchy.
     *
     * @since 3.16.0
     */
    public const CALL_HIERARCHY_PREPARE_REQUEST = 'textDocument/prepareCallHierarchy';

    /**
     * PrepareRenameRequest "textDocument/prepareRename".
     *
     * A request to test and perform the setup necessary for a rename.
     *
     * @since 3.16 - support for default behavior
     */
    public const PREPARE_RENAME_REQUEST = 'textDocument/prepareRename';

    /**
     * TypeHierarchyPrepareRequest "textDocument/prepareTypeHierarchy".
     *
     * A request to result a `TypeHierarchyItem` in a document at a given position.
     * Can be used as an input to a subtypes or supertypes type hierarchy.
     *
     * @since 3.17.0
     */
    public const TYPE_HIERARCHY_PREPARE_REQUEST = 'textDocument/prepareTypeHierarchy';

    /**
     * DocumentRangeFormattingRequest "textDocument/rangeFormatting".
     *
     * A request to format a range in a document.
     */
    public const DOCUMENT_RANGE_FORMATTING_REQUEST = 'textDocument/rangeFormatting';

    /**
     * DocumentRangesFormattingRequest "textDocument/rangesFormatting".
     *
     * A request to format ranges in a document.
     *
     * @since 3.18.0
     *
     * @proposed
     *
     * @todo is proposed and may be changed
     */
    public const DOCUMENT_RANGES_FORMATTING_REQUEST = 'textDocument/rangesFormatting';

    /**
     * ReferencesRequest "textDocument/references".
     *
     * A request to resolve project-wide references for the symbol denoted
     * by the given text document position. The request's parameter is of
     * type {@link ReferenceParams} the response is of type
     * {@link Location Location[]} or a Thenable that resolves to such.
     */
    public const REFERENCES_REQUEST = 'textDocument/references';

    /**
     * RenameRequest "textDocument/rename".
     *
     * A request to rename a symbol.
     */
    public const RENAME_REQUEST = 'textDocument/rename';

    /**
     * SelectionRangeRequest "textDocument/selectionRange".
     *
     * A request to provide selection ranges in a document. The request's
     * parameter is of type {@link SelectionRangeParams}, the
     * response is of type {@link SelectionRange SelectionRange[]} or a Thenable
     * that resolves to such.
     */
    public const SELECTION_RANGE_REQUEST = 'textDocument/selectionRange';

    /**
     * SemanticTokensRequest "textDocument/semanticTokens/full".
     *
     * @since 3.16.0
     */
    public const SEMANTIC_TOKENS_REQUEST = 'textDocument/semanticTokens/full';

    /**
     * SemanticTokensDeltaRequest "textDocument/semanticTokens/full/delta".
     *
     * @since 3.16.0
     */
    public const SEMANTIC_TOKENS_DELTA_REQUEST = 'textDocument/semanticTokens/full/delta';

    /**
     * SemanticTokensRangeRequest "textDocument/semanticTokens/range".
     *
     * @since 3.16.0
     */
    public const SEMANTIC_TOKENS_RANGE_REQUEST = 'textDocument/semanticTokens/range';

    /**
     * SignatureHelpRequest "textDocument/signatureHelp".
     */
    public const SIGNATURE_HELP_REQUEST = 'textDocument/signatureHelp';

    /**
     * TypeDefinitionRequest "textDocument/typeDefinition".
     *
     * A request to resolve the type definition locations of a symbol at a given text
     * document position. The request's parameter is of type {@link TextDocumentPositionParams}
     * the response is of type {@link Definition} or a Thenable that resolves to such.
     */
    public const TYPE_DEFINITION_REQUEST = 'textDocument/typeDefinition';

    /**
     * WillSaveTextDocumentWaitUntilRequest "textDocument/willSaveWaitUntil".
     *
     * A document will save request is sent from the client to the server before
     * the document is actually saved. The request can return an array of TextEdits
     * which will be applied to the text document before it is saved. Please note that
     * clients might drop results if computing the text edits took too long or if a
     * server constantly fails on this request. This is done to keep the save fast and
     * reliable.
     */
    public const WILL_SAVE_TEXT_DOCUMENT_WAIT_UNTIL_REQUEST = 'textDocument/willSaveWaitUntil';

    /**
     * TypeHierarchySubtypesRequest "typeHierarchy/subtypes".
     *
     * A request to resolve the subtypes for a given `TypeHierarchyItem`.
     *
     * @since 3.17.0
     */
    public const TYPE_HIERARCHY_SUBTYPES_REQUEST = 'typeHierarchy/subtypes';

    /**
     * TypeHierarchySupertypesRequest "typeHierarchy/supertypes".
     *
     * A request to resolve the supertypes for a given `TypeHierarchyItem`.
     *
     * @since 3.17.0
     */
    public const TYPE_HIERARCHY_SUPERTYPES_REQUEST = 'typeHierarchy/supertypes';

    /**
     * ShowDocumentRequest "window/showDocument".
     *
     * A request to show a document. This request might open an
     * external program depending on the value of the URI to open.
     * For example a request to open `https://code.visualstudio.com/`
     * will very likely open the URI in a WEB browser.
     *
     * @since 3.16.0
     */
    public const SHOW_DOCUMENT_REQUEST = 'window/showDocument';

    /**
     * ShowMessageRequest "window/showMessageRequest".
     *
     * The show message request is sent from the server to the client to show a message
     * and a set of options actions to the user.
     */
    public const SHOW_MESSAGE_REQUEST = 'window/showMessageRequest';

    /**
     * WorkDoneProgressCreateRequest "window/workDoneProgress/create".
     *
     * The `window/workDoneProgress/create` request is sent from the server to the client to initiate progress
     * reporting from the server.
     */
    public const WORK_DONE_PROGRESS_CREATE_REQUEST = 'window/workDoneProgress/create';

    /**
     * ApplyWorkspaceEditRequest "workspace/applyEdit".
     *
     * A request sent from the server to the client to modified certain resources.
     */
    public const APPLY_WORKSPACE_EDIT_REQUEST = 'workspace/applyEdit';

    /**
     * CodeLensRefreshRequest "workspace/codeLens/refresh".
     *
     * A request to refresh all code actions
     *
     * @since 3.16.0
     */
    public const CODE_LENS_REFRESH_REQUEST = 'workspace/codeLens/refresh';

    /**
     * ConfigurationRequest "workspace/configuration".
     *
     * The 'workspace/configuration' request is sent from the server to the client to fetch a certain
     * configuration setting.
     *
     * This pull model replaces the old push model were the client signaled configuration change via an
     * event. If the server still needs to react to configuration changes (since the server caches the
     * result of `workspace/configuration` requests) the server should register for an empty configuration
     * change event and empty the cache if such an event is received.
     */
    public const CONFIGURATION_REQUEST = 'workspace/configuration';

    /**
     * WorkspaceDiagnosticRequest "workspace/diagnostic".
     *
     * The workspace diagnostic request definition.
     *
     * @since 3.17.0
     */
    public const WORKSPACE_DIAGNOSTIC_REQUEST = 'workspace/diagnostic';

    /**
     * DiagnosticRefreshRequest "workspace/diagnostic/refresh".
     *
     * The diagnostic refresh request definition.
     *
     * @since 3.17.0
     */
    public const DIAGNOSTIC_REFRESH_REQUEST = 'workspace/diagnostic/refresh';

    /**
     * ExecuteCommandRequest "workspace/executeCommand".
     *
     * A request send from the client to the server to execute a command. The request might return
     * a workspace edit which the client will apply to the workspace.
     */
    public const EXECUTE_COMMAND_REQUEST = 'workspace/executeCommand';

    /**
     * FoldingRangeRefreshRequest "workspace/foldingRange/refresh".
     *
     * @since 3.18.0
     *
     * @proposed
     *
     * @todo is proposed and may be changed
     */
    public const FOLDING_RANGE_REFRESH_REQUEST = 'workspace/foldingRange/refresh';

    /**
     * InlayHintRefreshRequest "workspace/inlayHint/refresh".
     *
     * @since 3.17.0
     */
    public const INLAY_HINT_REFRESH_REQUEST = 'workspace/inlayHint/refresh';

    /**
     * InlineValueRefreshRequest "workspace/inlineValue/refresh".
     *
     * @since 3.17.0
     */
    public const INLINE_VALUE_REFRESH_REQUEST = 'workspace/inlineValue/refresh';

    /**
     * SemanticTokensRefreshRequest "workspace/semanticTokens/refresh".
     *
     * @since 3.16.0
     */
    public const SEMANTIC_TOKENS_REFRESH_REQUEST = 'workspace/semanticTokens/refresh';

    /**
     * WorkspaceSymbolRequest "workspace/symbol".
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
    public const WORKSPACE_SYMBOL_REQUEST = 'workspace/symbol';

    /**
     * TextDocumentContentRequest "workspace/textDocumentContent".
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
    public const TEXT_DOCUMENT_CONTENT_REQUEST = 'workspace/textDocumentContent';

    /**
     * TextDocumentContentRefreshRequest "workspace/textDocumentContent/refresh".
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
    public const TEXT_DOCUMENT_CONTENT_REFRESH_REQUEST = 'workspace/textDocumentContent/refresh';

    /**
     * WillCreateFilesRequest "workspace/willCreateFiles".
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
    public const WILL_CREATE_FILES_REQUEST = 'workspace/willCreateFiles';

    /**
     * WillDeleteFilesRequest "workspace/willDeleteFiles".
     *
     * The did delete files notification is sent from the client to the server when
     * files were deleted from within the client.
     *
     * @since 3.16.0
     */
    public const WILL_DELETE_FILES_REQUEST = 'workspace/willDeleteFiles';

    /**
     * WillRenameFilesRequest "workspace/willRenameFiles".
     *
     * The will rename files request is sent from the client to the server before files are actually
     * renamed as long as the rename is triggered from within the client.
     *
     * @since 3.16.0
     */
    public const WILL_RENAME_FILES_REQUEST = 'workspace/willRenameFiles';

    /**
     * WorkspaceFoldersRequest "workspace/workspaceFolders".
     *
     * The `workspace/workspaceFolders` is sent from the server to the client to fetch the open workspace folders.
     */
    public const WORKSPACE_FOLDERS_REQUEST = 'workspace/workspaceFolders';

    /**
     * WorkspaceSymbolResolveRequest "workspaceSymbol/resolve".
     *
     * A request to resolve the range inside the workspace
     * symbol's location.
     *
     * @since 3.17.0
     */
    public const WORKSPACE_SYMBOL_RESOLVE_REQUEST = 'workspaceSymbol/resolve';
}
