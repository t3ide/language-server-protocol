<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Notification;

use T3IDE\LanguageServerProtocol\MessageDirection;
use T3IDE\LanguageServerProtocol\Structure\CancelParams;
use T3IDE\LanguageServerProtocol\Structure\CreateFilesParams;
use T3IDE\LanguageServerProtocol\Structure\DeleteFilesParams;
use T3IDE\LanguageServerProtocol\Structure\DidChangeConfigurationParams;
use T3IDE\LanguageServerProtocol\Structure\DidChangeConfigurationRegistrationOptions;
use T3IDE\LanguageServerProtocol\Structure\DidChangeNotebookDocumentParams;
use T3IDE\LanguageServerProtocol\Structure\DidChangeTextDocumentParams;
use T3IDE\LanguageServerProtocol\Structure\DidChangeWatchedFilesParams;
use T3IDE\LanguageServerProtocol\Structure\DidChangeWatchedFilesRegistrationOptions;
use T3IDE\LanguageServerProtocol\Structure\DidChangeWorkspaceFoldersParams;
use T3IDE\LanguageServerProtocol\Structure\DidCloseNotebookDocumentParams;
use T3IDE\LanguageServerProtocol\Structure\DidCloseTextDocumentParams;
use T3IDE\LanguageServerProtocol\Structure\DidOpenNotebookDocumentParams;
use T3IDE\LanguageServerProtocol\Structure\DidOpenTextDocumentParams;
use T3IDE\LanguageServerProtocol\Structure\DidSaveNotebookDocumentParams;
use T3IDE\LanguageServerProtocol\Structure\DidSaveTextDocumentParams;
use T3IDE\LanguageServerProtocol\Structure\FileOperationRegistrationOptions;
use T3IDE\LanguageServerProtocol\Structure\InitializedParams;
use T3IDE\LanguageServerProtocol\Structure\LogMessageParams;
use T3IDE\LanguageServerProtocol\Structure\LogTraceParams;
use T3IDE\LanguageServerProtocol\Structure\NotebookDocumentSyncRegistrationOptions;
use T3IDE\LanguageServerProtocol\Structure\ProgressParams;
use T3IDE\LanguageServerProtocol\Structure\PublishDiagnosticsParams;
use T3IDE\LanguageServerProtocol\Structure\RenameFilesParams;
use T3IDE\LanguageServerProtocol\Structure\SetTraceParams;
use T3IDE\LanguageServerProtocol\Structure\ShowMessageParams;
use T3IDE\LanguageServerProtocol\Structure\TextDocumentChangeRegistrationOptions;
use T3IDE\LanguageServerProtocol\Structure\TextDocumentRegistrationOptions;
use T3IDE\LanguageServerProtocol\Structure\TextDocumentSaveRegistrationOptions;
use T3IDE\LanguageServerProtocol\Structure\WillSaveTextDocumentParams;
use T3IDE\LanguageServerProtocol\Structure\WorkDoneProgressCancelParams;

class NotificationDefinitions
{
    /**
     * Maps request methods to class constants.
     */
    public const REQUESTS_MAPPING = [
        NotificationMethods::EXIT_NOTIFICATION => static::EXIT_NOTIFICATION,
        NotificationMethods::INITIALIZED_NOTIFICATION => static::INITIALIZED_NOTIFICATION,
        NotificationMethods::CANCEL_NOTIFICATION => static::CANCEL_NOTIFICATION,
        NotificationMethods::LOG_TRACE_NOTIFICATION => static::LOG_TRACE_NOTIFICATION,
        NotificationMethods::PROGRESS_NOTIFICATION => static::PROGRESS_NOTIFICATION,
        NotificationMethods::SET_TRACE_NOTIFICATION => static::SET_TRACE_NOTIFICATION,
        NotificationMethods::DID_CHANGE_NOTEBOOK_DOCUMENT_NOTIFICATION => static::DID_CHANGE_NOTEBOOK_DOCUMENT_NOTIFICATION,
        NotificationMethods::DID_CLOSE_NOTEBOOK_DOCUMENT_NOTIFICATION => static::DID_CLOSE_NOTEBOOK_DOCUMENT_NOTIFICATION,
        NotificationMethods::DID_OPEN_NOTEBOOK_DOCUMENT_NOTIFICATION => static::DID_OPEN_NOTEBOOK_DOCUMENT_NOTIFICATION,
        NotificationMethods::DID_SAVE_NOTEBOOK_DOCUMENT_NOTIFICATION => static::DID_SAVE_NOTEBOOK_DOCUMENT_NOTIFICATION,
        NotificationMethods::TELEMETRY_EVENT_NOTIFICATION => static::TELEMETRY_EVENT_NOTIFICATION,
        NotificationMethods::DID_CHANGE_TEXT_DOCUMENT_NOTIFICATION => static::DID_CHANGE_TEXT_DOCUMENT_NOTIFICATION,
        NotificationMethods::DID_CLOSE_TEXT_DOCUMENT_NOTIFICATION => static::DID_CLOSE_TEXT_DOCUMENT_NOTIFICATION,
        NotificationMethods::DID_OPEN_TEXT_DOCUMENT_NOTIFICATION => static::DID_OPEN_TEXT_DOCUMENT_NOTIFICATION,
        NotificationMethods::DID_SAVE_TEXT_DOCUMENT_NOTIFICATION => static::DID_SAVE_TEXT_DOCUMENT_NOTIFICATION,
        NotificationMethods::PUBLISH_DIAGNOSTICS_NOTIFICATION => static::PUBLISH_DIAGNOSTICS_NOTIFICATION,
        NotificationMethods::WILL_SAVE_TEXT_DOCUMENT_NOTIFICATION => static::WILL_SAVE_TEXT_DOCUMENT_NOTIFICATION,
        NotificationMethods::LOG_MESSAGE_NOTIFICATION => static::LOG_MESSAGE_NOTIFICATION,
        NotificationMethods::SHOW_MESSAGE_NOTIFICATION => static::SHOW_MESSAGE_NOTIFICATION,
        NotificationMethods::WORK_DONE_PROGRESS_CANCEL_NOTIFICATION => static::WORK_DONE_PROGRESS_CANCEL_NOTIFICATION,
        NotificationMethods::DID_CHANGE_CONFIGURATION_NOTIFICATION => static::DID_CHANGE_CONFIGURATION_NOTIFICATION,
        NotificationMethods::DID_CHANGE_WATCHED_FILES_NOTIFICATION => static::DID_CHANGE_WATCHED_FILES_NOTIFICATION,
        NotificationMethods::DID_CHANGE_WORKSPACE_FOLDERS_NOTIFICATION => static::DID_CHANGE_WORKSPACE_FOLDERS_NOTIFICATION,
        NotificationMethods::DID_CREATE_FILES_NOTIFICATION => static::DID_CREATE_FILES_NOTIFICATION,
        NotificationMethods::DID_DELETE_FILES_NOTIFICATION => static::DID_DELETE_FILES_NOTIFICATION,
        NotificationMethods::DID_RENAME_FILES_NOTIFICATION => static::DID_RENAME_FILES_NOTIFICATION,
    ];

    /**
     * Request "exit".
     *
     * The exit event is sent from the client to the server to
     * ask the server to exit its process.
     */
    public const EXIT_NOTIFICATION = [
        'method' => 'exit',
        'typeName' => 'ExitNotification',
        'messageDirection' => MessageDirection::ClientToServer,
    ];

    /**
     * Request "initialized".
     *
     * The initialized notification is sent from the client to the
     * server after the client is fully initialized and the server
     * is allowed to send requests from the server to the client.
     */
    public const INITIALIZED_NOTIFICATION = [
        'method' => 'initialized',
        'typeName' => 'InitializedNotification',
        'messageDirection' => MessageDirection::ClientToServer,
        'params' => InitializedParams::class,
    ];

    /**
     * Request "$/cancelRequest".
     */
    public const CANCEL_NOTIFICATION = [
        'method' => '$/cancelRequest',
        'typeName' => 'CancelNotification',
        'messageDirection' => MessageDirection::Both,
        'params' => CancelParams::class,
    ];

    /**
     * Request "$/logTrace".
     */
    public const LOG_TRACE_NOTIFICATION = [
        'method' => '$/logTrace',
        'typeName' => 'LogTraceNotification',
        'messageDirection' => MessageDirection::ServerToClient,
        'params' => LogTraceParams::class,
    ];

    /**
     * Request "$/progress".
     */
    public const PROGRESS_NOTIFICATION = [
        'method' => '$/progress',
        'typeName' => 'ProgressNotification',
        'messageDirection' => MessageDirection::Both,
        'params' => ProgressParams::class,
    ];

    /**
     * Request "$/setTrace".
     */
    public const SET_TRACE_NOTIFICATION = [
        'method' => '$/setTrace',
        'typeName' => 'SetTraceNotification',
        'messageDirection' => MessageDirection::ClientToServer,
        'params' => SetTraceParams::class,
    ];

    /**
     * Request "notebookDocument/didChange".
     */
    public const DID_CHANGE_NOTEBOOK_DOCUMENT_NOTIFICATION = [
        'method' => 'notebookDocument/didChange',
        'typeName' => 'DidChangeNotebookDocumentNotification',
        'messageDirection' => MessageDirection::ClientToServer,
        'params' => DidChangeNotebookDocumentParams::class,
        'registrationOptions' => NotebookDocumentSyncRegistrationOptions::class,
        'registrationMethod' => 'notebookDocument/sync',
    ];

    /**
     * Request "notebookDocument/didClose".
     *
     * A notification sent when a notebook closes.
     *
     * @since 3.17.0
     */
    public const DID_CLOSE_NOTEBOOK_DOCUMENT_NOTIFICATION = [
        'method' => 'notebookDocument/didClose',
        'typeName' => 'DidCloseNotebookDocumentNotification',
        'messageDirection' => MessageDirection::ClientToServer,
        'params' => DidCloseNotebookDocumentParams::class,
        'registrationOptions' => NotebookDocumentSyncRegistrationOptions::class,
        'registrationMethod' => 'notebookDocument/sync',
    ];

    /**
     * Request "notebookDocument/didOpen".
     *
     * A notification sent when a notebook opens.
     *
     * @since 3.17.0
     */
    public const DID_OPEN_NOTEBOOK_DOCUMENT_NOTIFICATION = [
        'method' => 'notebookDocument/didOpen',
        'typeName' => 'DidOpenNotebookDocumentNotification',
        'messageDirection' => MessageDirection::ClientToServer,
        'params' => DidOpenNotebookDocumentParams::class,
        'registrationOptions' => NotebookDocumentSyncRegistrationOptions::class,
        'registrationMethod' => 'notebookDocument/sync',
    ];

    /**
     * Request "notebookDocument/didSave".
     *
     * A notification sent when a notebook document is saved.
     *
     * @since 3.17.0
     */
    public const DID_SAVE_NOTEBOOK_DOCUMENT_NOTIFICATION = [
        'method' => 'notebookDocument/didSave',
        'typeName' => 'DidSaveNotebookDocumentNotification',
        'messageDirection' => MessageDirection::ClientToServer,
        'params' => DidSaveNotebookDocumentParams::class,
        'registrationOptions' => NotebookDocumentSyncRegistrationOptions::class,
        'registrationMethod' => 'notebookDocument/sync',
    ];

    /**
     * Request "telemetry/event".
     *
     * The telemetry event notification is sent from the server to the client to ask
     * the client to log telemetry data.
     */
    public const TELEMETRY_EVENT_NOTIFICATION = [
        'method' => 'telemetry/event',
        'typeName' => 'TelemetryEventNotification',
        'messageDirection' => MessageDirection::ServerToClient,
        'params' => 'mixed',
    ];

    /**
     * Request "textDocument/didChange".
     *
     * The document change notification is sent from the client to the server to signal
     * changes to a text document.
     */
    public const DID_CHANGE_TEXT_DOCUMENT_NOTIFICATION = [
        'method' => 'textDocument/didChange',
        'typeName' => 'DidChangeTextDocumentNotification',
        'messageDirection' => MessageDirection::ClientToServer,
        'params' => DidChangeTextDocumentParams::class,
        'clientCapability' => 'textDocument.synchronization',
        'serverCapability' => 'textDocumentSync',
        'registrationOptions' => TextDocumentChangeRegistrationOptions::class,
    ];

    /**
     * Request "textDocument/didClose".
     *
     * The document close notification is sent from the client to the server when
     * the document got closed in the client. The document's truth now exists where
     * the document's uri points to (e.g. if the document's uri is a file uri the
     * truth now exists on disk). As with the open notification the close notification
     * is about managing the document's content. Receiving a close notification
     * doesn't mean that the document was open in an editor before. A close
     * notification requires a previous open notification to be sent.
     */
    public const DID_CLOSE_TEXT_DOCUMENT_NOTIFICATION = [
        'method' => 'textDocument/didClose',
        'typeName' => 'DidCloseTextDocumentNotification',
        'messageDirection' => MessageDirection::ClientToServer,
        'params' => DidCloseTextDocumentParams::class,
        'clientCapability' => 'textDocument.synchronization',
        'serverCapability' => 'textDocumentSync.openClose',
        'registrationOptions' => TextDocumentRegistrationOptions::class,
    ];

    /**
     * Request "textDocument/didOpen".
     *
     * The document open notification is sent from the client to the server to signal
     * newly opened text documents. The document's truth is now managed by the client
     * and the server must not try to read the document's truth using the document's
     * uri. Open in this sense means it is managed by the client. It doesn't necessarily
     * mean that its content is presented in an editor. An open notification must not
     * be sent more than once without a corresponding close notification send before.
     * This means open and close notification must be balanced and the max open count
     * is one.
     */
    public const DID_OPEN_TEXT_DOCUMENT_NOTIFICATION = [
        'method' => 'textDocument/didOpen',
        'typeName' => 'DidOpenTextDocumentNotification',
        'messageDirection' => MessageDirection::ClientToServer,
        'params' => DidOpenTextDocumentParams::class,
        'clientCapability' => 'textDocument.synchronization',
        'serverCapability' => 'textDocumentSync.openClose',
        'registrationOptions' => TextDocumentRegistrationOptions::class,
    ];

    /**
     * Request "textDocument/didSave".
     *
     * The document save notification is sent from the client to the server when
     * the document got saved in the client.
     */
    public const DID_SAVE_TEXT_DOCUMENT_NOTIFICATION = [
        'method' => 'textDocument/didSave',
        'typeName' => 'DidSaveTextDocumentNotification',
        'messageDirection' => MessageDirection::ClientToServer,
        'params' => DidSaveTextDocumentParams::class,
        'clientCapability' => 'textDocument.synchronization.didSave',
        'serverCapability' => 'textDocumentSync.save',
        'registrationOptions' => TextDocumentSaveRegistrationOptions::class,
    ];

    /**
     * Request "textDocument/publishDiagnostics".
     *
     * Diagnostics notification are sent from the server to the client to signal
     * results of validation runs.
     */
    public const PUBLISH_DIAGNOSTICS_NOTIFICATION = [
        'method' => 'textDocument/publishDiagnostics',
        'typeName' => 'PublishDiagnosticsNotification',
        'messageDirection' => MessageDirection::ServerToClient,
        'params' => PublishDiagnosticsParams::class,
        'clientCapability' => 'textDocument.publishDiagnostics',
    ];

    /**
     * Request "textDocument/willSave".
     *
     * A document will save notification is sent from the client to the server before
     * the document is actually saved.
     */
    public const WILL_SAVE_TEXT_DOCUMENT_NOTIFICATION = [
        'method' => 'textDocument/willSave',
        'typeName' => 'WillSaveTextDocumentNotification',
        'messageDirection' => MessageDirection::ClientToServer,
        'params' => WillSaveTextDocumentParams::class,
        'clientCapability' => 'textDocument.synchronization.willSave',
        'serverCapability' => 'textDocumentSync.willSave',
        'registrationOptions' => TextDocumentRegistrationOptions::class,
    ];

    /**
     * Request "window/logMessage".
     *
     * The log message notification is sent from the server to the client to ask
     * the client to log a particular message.
     */
    public const LOG_MESSAGE_NOTIFICATION = [
        'method' => 'window/logMessage',
        'typeName' => 'LogMessageNotification',
        'messageDirection' => MessageDirection::ServerToClient,
        'params' => LogMessageParams::class,
    ];

    /**
     * Request "window/showMessage".
     *
     * The show message notification is sent from a server to a client to ask
     * the client to display a particular message in the user interface.
     */
    public const SHOW_MESSAGE_NOTIFICATION = [
        'method' => 'window/showMessage',
        'typeName' => 'ShowMessageNotification',
        'messageDirection' => MessageDirection::ServerToClient,
        'params' => ShowMessageParams::class,
        'clientCapability' => 'window.showMessage',
    ];

    /**
     * Request "window/workDoneProgress/cancel".
     *
     * The `window/workDoneProgress/cancel` notification is sent from  the client to the server to cancel a progress
     * initiated on the server side.
     */
    public const WORK_DONE_PROGRESS_CANCEL_NOTIFICATION = [
        'method' => 'window/workDoneProgress/cancel',
        'typeName' => 'WorkDoneProgressCancelNotification',
        'messageDirection' => MessageDirection::ClientToServer,
        'params' => WorkDoneProgressCancelParams::class,
    ];

    /**
     * Request "workspace/didChangeConfiguration".
     *
     * The configuration change notification is sent from the client to the server
     * when the client's configuration has changed. The notification contains
     * the changed configuration as defined by the language client.
     */
    public const DID_CHANGE_CONFIGURATION_NOTIFICATION = [
        'method' => 'workspace/didChangeConfiguration',
        'typeName' => 'DidChangeConfigurationNotification',
        'messageDirection' => MessageDirection::ClientToServer,
        'params' => DidChangeConfigurationParams::class,
        'clientCapability' => 'workspace.didChangeConfiguration',
        'registrationOptions' => DidChangeConfigurationRegistrationOptions::class,
    ];

    /**
     * Request "workspace/didChangeWatchedFiles".
     *
     * The watched files notification is sent from the client to the server when
     * the client detects changes to file watched by the language client.
     */
    public const DID_CHANGE_WATCHED_FILES_NOTIFICATION = [
        'method' => 'workspace/didChangeWatchedFiles',
        'typeName' => 'DidChangeWatchedFilesNotification',
        'messageDirection' => MessageDirection::ClientToServer,
        'params' => DidChangeWatchedFilesParams::class,
        'clientCapability' => 'workspace.didChangeWatchedFiles',
        'registrationOptions' => DidChangeWatchedFilesRegistrationOptions::class,
    ];

    /**
     * Request "workspace/didChangeWorkspaceFolders".
     *
     * The `workspace/didChangeWorkspaceFolders` notification is sent from the client to the server when the workspace
     * folder configuration changes.
     */
    public const DID_CHANGE_WORKSPACE_FOLDERS_NOTIFICATION = [
        'method' => 'workspace/didChangeWorkspaceFolders',
        'typeName' => 'DidChangeWorkspaceFoldersNotification',
        'messageDirection' => MessageDirection::ClientToServer,
        'params' => DidChangeWorkspaceFoldersParams::class,
        'serverCapability' => 'workspace.workspaceFolders.changeNotifications',
    ];

    /**
     * Request "workspace/didCreateFiles".
     *
     * The did create files notification is sent from the client to the server when
     * files were created from within the client.
     *
     * @since 3.16.0
     */
    public const DID_CREATE_FILES_NOTIFICATION = [
        'method' => 'workspace/didCreateFiles',
        'typeName' => 'DidCreateFilesNotification',
        'messageDirection' => MessageDirection::ClientToServer,
        'params' => CreateFilesParams::class,
        'clientCapability' => 'workspace.fileOperations.didCreate',
        'serverCapability' => 'workspace.fileOperations.didCreate',
        'registrationOptions' => FileOperationRegistrationOptions::class,
    ];

    /**
     * Request "workspace/didDeleteFiles".
     *
     * The will delete files request is sent from the client to the server before files are actually
     * deleted as long as the deletion is triggered from within the client.
     *
     * @since 3.16.0
     */
    public const DID_DELETE_FILES_NOTIFICATION = [
        'method' => 'workspace/didDeleteFiles',
        'typeName' => 'DidDeleteFilesNotification',
        'messageDirection' => MessageDirection::ClientToServer,
        'params' => DeleteFilesParams::class,
        'clientCapability' => 'workspace.fileOperations.didDelete',
        'serverCapability' => 'workspace.fileOperations.didDelete',
        'registrationOptions' => FileOperationRegistrationOptions::class,
    ];

    /**
     * Request "workspace/didRenameFiles".
     *
     * The did rename files notification is sent from the client to the server when
     * files were renamed from within the client.
     *
     * @since 3.16.0
     */
    public const DID_RENAME_FILES_NOTIFICATION = [
        'method' => 'workspace/didRenameFiles',
        'typeName' => 'DidRenameFilesNotification',
        'messageDirection' => MessageDirection::ClientToServer,
        'params' => RenameFilesParams::class,
        'clientCapability' => 'workspace.fileOperations.didRename',
        'serverCapability' => 'workspace.fileOperations.didRename',
        'registrationOptions' => FileOperationRegistrationOptions::class,
    ];
}
