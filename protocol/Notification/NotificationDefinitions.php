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
     * Maps notification request methods to class constants.
     */
    public const REQUESTS_MAPPING = [
        'exit' => self::EXIT_NOTIFICATION,
        'initialized' => self::INITIALIZED_NOTIFICATION,
        '$/cancelRequest' => self::CANCEL_NOTIFICATION,
        '$/logTrace' => self::LOG_TRACE_NOTIFICATION,
        '$/progress' => self::PROGRESS_NOTIFICATION,
        '$/setTrace' => self::SET_TRACE_NOTIFICATION,
        'notebookDocument/didChange' => self::DID_CHANGE_NOTEBOOK_DOCUMENT_NOTIFICATION,
        'notebookDocument/didClose' => self::DID_CLOSE_NOTEBOOK_DOCUMENT_NOTIFICATION,
        'notebookDocument/didOpen' => self::DID_OPEN_NOTEBOOK_DOCUMENT_NOTIFICATION,
        'notebookDocument/didSave' => self::DID_SAVE_NOTEBOOK_DOCUMENT_NOTIFICATION,
        'telemetry/event' => self::TELEMETRY_EVENT_NOTIFICATION,
        'textDocument/didChange' => self::DID_CHANGE_TEXT_DOCUMENT_NOTIFICATION,
        'textDocument/didClose' => self::DID_CLOSE_TEXT_DOCUMENT_NOTIFICATION,
        'textDocument/didOpen' => self::DID_OPEN_TEXT_DOCUMENT_NOTIFICATION,
        'textDocument/didSave' => self::DID_SAVE_TEXT_DOCUMENT_NOTIFICATION,
        'textDocument/publishDiagnostics' => self::PUBLISH_DIAGNOSTICS_NOTIFICATION,
        'textDocument/willSave' => self::WILL_SAVE_TEXT_DOCUMENT_NOTIFICATION,
        'window/logMessage' => self::LOG_MESSAGE_NOTIFICATION,
        'window/showMessage' => self::SHOW_MESSAGE_NOTIFICATION,
        'window/workDoneProgress/cancel' => self::WORK_DONE_PROGRESS_CANCEL_NOTIFICATION,
        'workspace/didChangeConfiguration' => self::DID_CHANGE_CONFIGURATION_NOTIFICATION,
        'workspace/didChangeWatchedFiles' => self::DID_CHANGE_WATCHED_FILES_NOTIFICATION,
        'workspace/didChangeWorkspaceFolders' => self::DID_CHANGE_WORKSPACE_FOLDERS_NOTIFICATION,
        'workspace/didCreateFiles' => self::DID_CREATE_FILES_NOTIFICATION,
        'workspace/didDeleteFiles' => self::DID_DELETE_FILES_NOTIFICATION,
        'workspace/didRenameFiles' => self::DID_RENAME_FILES_NOTIFICATION,
    ];

    /**
     * Maps notification request type names to class constants.
     */
    public const TYPENAMES_MAPPING = [
        'ExitNotification' => self::EXIT_NOTIFICATION,
        'InitializedNotification' => self::INITIALIZED_NOTIFICATION,
        'CancelNotification' => self::CANCEL_NOTIFICATION,
        'LogTraceNotification' => self::LOG_TRACE_NOTIFICATION,
        'ProgressNotification' => self::PROGRESS_NOTIFICATION,
        'SetTraceNotification' => self::SET_TRACE_NOTIFICATION,
        'DidChangeNotebookDocumentNotification' => self::DID_CHANGE_NOTEBOOK_DOCUMENT_NOTIFICATION,
        'DidCloseNotebookDocumentNotification' => self::DID_CLOSE_NOTEBOOK_DOCUMENT_NOTIFICATION,
        'DidOpenNotebookDocumentNotification' => self::DID_OPEN_NOTEBOOK_DOCUMENT_NOTIFICATION,
        'DidSaveNotebookDocumentNotification' => self::DID_SAVE_NOTEBOOK_DOCUMENT_NOTIFICATION,
        'TelemetryEventNotification' => self::TELEMETRY_EVENT_NOTIFICATION,
        'DidChangeTextDocumentNotification' => self::DID_CHANGE_TEXT_DOCUMENT_NOTIFICATION,
        'DidCloseTextDocumentNotification' => self::DID_CLOSE_TEXT_DOCUMENT_NOTIFICATION,
        'DidOpenTextDocumentNotification' => self::DID_OPEN_TEXT_DOCUMENT_NOTIFICATION,
        'DidSaveTextDocumentNotification' => self::DID_SAVE_TEXT_DOCUMENT_NOTIFICATION,
        'PublishDiagnosticsNotification' => self::PUBLISH_DIAGNOSTICS_NOTIFICATION,
        'WillSaveTextDocumentNotification' => self::WILL_SAVE_TEXT_DOCUMENT_NOTIFICATION,
        'LogMessageNotification' => self::LOG_MESSAGE_NOTIFICATION,
        'ShowMessageNotification' => self::SHOW_MESSAGE_NOTIFICATION,
        'WorkDoneProgressCancelNotification' => self::WORK_DONE_PROGRESS_CANCEL_NOTIFICATION,
        'DidChangeConfigurationNotification' => self::DID_CHANGE_CONFIGURATION_NOTIFICATION,
        'DidChangeWatchedFilesNotification' => self::DID_CHANGE_WATCHED_FILES_NOTIFICATION,
        'DidChangeWorkspaceFoldersNotification' => self::DID_CHANGE_WORKSPACE_FOLDERS_NOTIFICATION,
        'DidCreateFilesNotification' => self::DID_CREATE_FILES_NOTIFICATION,
        'DidDeleteFilesNotification' => self::DID_DELETE_FILES_NOTIFICATION,
        'DidRenameFilesNotification' => self::DID_RENAME_FILES_NOTIFICATION,
    ];

    /**
     * Notification request "exit".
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
     * Notification request "initialized".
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
     * Notification request "$/cancelRequest".
     */
    public const CANCEL_NOTIFICATION = [
        'method' => '$/cancelRequest',
        'typeName' => 'CancelNotification',
        'messageDirection' => MessageDirection::Both,
        'params' => CancelParams::class,
    ];

    /**
     * Notification request "$/logTrace".
     */
    public const LOG_TRACE_NOTIFICATION = [
        'method' => '$/logTrace',
        'typeName' => 'LogTraceNotification',
        'messageDirection' => MessageDirection::ServerToClient,
        'params' => LogTraceParams::class,
    ];

    /**
     * Notification request "$/progress".
     */
    public const PROGRESS_NOTIFICATION = [
        'method' => '$/progress',
        'typeName' => 'ProgressNotification',
        'messageDirection' => MessageDirection::Both,
        'params' => ProgressParams::class,
    ];

    /**
     * Notification request "$/setTrace".
     */
    public const SET_TRACE_NOTIFICATION = [
        'method' => '$/setTrace',
        'typeName' => 'SetTraceNotification',
        'messageDirection' => MessageDirection::ClientToServer,
        'params' => SetTraceParams::class,
    ];

    /**
     * Notification request "notebookDocument/didChange".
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
     * Notification request "notebookDocument/didClose".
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
     * Notification request "notebookDocument/didOpen".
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
     * Notification request "notebookDocument/didSave".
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
     * Notification request "telemetry/event".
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
     * Notification request "textDocument/didChange".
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
     * Notification request "textDocument/didClose".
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
     * Notification request "textDocument/didOpen".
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
     * Notification request "textDocument/didSave".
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
     * Notification request "textDocument/publishDiagnostics".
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
     * Notification request "textDocument/willSave".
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
     * Notification request "window/logMessage".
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
     * Notification request "window/showMessage".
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
     * Notification request "window/workDoneProgress/cancel".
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
     * Notification request "workspace/didChangeConfiguration".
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
     * Notification request "workspace/didChangeWatchedFiles".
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
     * Notification request "workspace/didChangeWorkspaceFolders".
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
     * Notification request "workspace/didCreateFiles".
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
     * Notification request "workspace/didDeleteFiles".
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
     * Notification request "workspace/didRenameFiles".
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
