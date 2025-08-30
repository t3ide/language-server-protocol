<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Notification;

class NotificationMethods
{
    /**
     * ExitNotification "exit".
     *
     * The exit event is sent from the client to the server to
     * ask the server to exit its process.
     */
    public const EXIT_NOTIFICATION = 'exit';

    /**
     * InitializedNotification "initialized".
     *
     * The initialized notification is sent from the client to the
     * server after the client is fully initialized and the server
     * is allowed to send requests from the server to the client.
     */
    public const INITIALIZED_NOTIFICATION = 'initialized';

    /**
     * CancelNotification "$/cancelRequest".
     */
    public const CANCEL_NOTIFICATION = '$/cancelRequest';

    /**
     * LogTraceNotification "$/logTrace".
     */
    public const LOG_TRACE_NOTIFICATION = '$/logTrace';

    /**
     * ProgressNotification "$/progress".
     */
    public const PROGRESS_NOTIFICATION = '$/progress';

    /**
     * SetTraceNotification "$/setTrace".
     */
    public const SET_TRACE_NOTIFICATION = '$/setTrace';

    /**
     * DidChangeNotebookDocumentNotification "notebookDocument/didChange".
     */
    public const DID_CHANGE_NOTEBOOK_DOCUMENT_NOTIFICATION = 'notebookDocument/didChange';

    /**
     * DidCloseNotebookDocumentNotification "notebookDocument/didClose".
     *
     * A notification sent when a notebook closes.
     *
     * @since 3.17.0
     */
    public const DID_CLOSE_NOTEBOOK_DOCUMENT_NOTIFICATION = 'notebookDocument/didClose';

    /**
     * DidOpenNotebookDocumentNotification "notebookDocument/didOpen".
     *
     * A notification sent when a notebook opens.
     *
     * @since 3.17.0
     */
    public const DID_OPEN_NOTEBOOK_DOCUMENT_NOTIFICATION = 'notebookDocument/didOpen';

    /**
     * DidSaveNotebookDocumentNotification "notebookDocument/didSave".
     *
     * A notification sent when a notebook document is saved.
     *
     * @since 3.17.0
     */
    public const DID_SAVE_NOTEBOOK_DOCUMENT_NOTIFICATION = 'notebookDocument/didSave';

    /**
     * TelemetryEventNotification "telemetry/event".
     *
     * The telemetry event notification is sent from the server to the client to ask
     * the client to log telemetry data.
     */
    public const TELEMETRY_EVENT_NOTIFICATION = 'telemetry/event';

    /**
     * DidChangeTextDocumentNotification "textDocument/didChange".
     *
     * The document change notification is sent from the client to the server to signal
     * changes to a text document.
     */
    public const DID_CHANGE_TEXT_DOCUMENT_NOTIFICATION = 'textDocument/didChange';

    /**
     * DidCloseTextDocumentNotification "textDocument/didClose".
     *
     * The document close notification is sent from the client to the server when
     * the document got closed in the client. The document's truth now exists where
     * the document's uri points to (e.g. if the document's uri is a file uri the
     * truth now exists on disk). As with the open notification the close notification
     * is about managing the document's content. Receiving a close notification
     * doesn't mean that the document was open in an editor before. A close
     * notification requires a previous open notification to be sent.
     */
    public const DID_CLOSE_TEXT_DOCUMENT_NOTIFICATION = 'textDocument/didClose';

    /**
     * DidOpenTextDocumentNotification "textDocument/didOpen".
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
    public const DID_OPEN_TEXT_DOCUMENT_NOTIFICATION = 'textDocument/didOpen';

    /**
     * DidSaveTextDocumentNotification "textDocument/didSave".
     *
     * The document save notification is sent from the client to the server when
     * the document got saved in the client.
     */
    public const DID_SAVE_TEXT_DOCUMENT_NOTIFICATION = 'textDocument/didSave';

    /**
     * PublishDiagnosticsNotification "textDocument/publishDiagnostics".
     *
     * Diagnostics notification are sent from the server to the client to signal
     * results of validation runs.
     */
    public const PUBLISH_DIAGNOSTICS_NOTIFICATION = 'textDocument/publishDiagnostics';

    /**
     * WillSaveTextDocumentNotification "textDocument/willSave".
     *
     * A document will save notification is sent from the client to the server before
     * the document is actually saved.
     */
    public const WILL_SAVE_TEXT_DOCUMENT_NOTIFICATION = 'textDocument/willSave';

    /**
     * LogMessageNotification "window/logMessage".
     *
     * The log message notification is sent from the server to the client to ask
     * the client to log a particular message.
     */
    public const LOG_MESSAGE_NOTIFICATION = 'window/logMessage';

    /**
     * ShowMessageNotification "window/showMessage".
     *
     * The show message notification is sent from a server to a client to ask
     * the client to display a particular message in the user interface.
     */
    public const SHOW_MESSAGE_NOTIFICATION = 'window/showMessage';

    /**
     * WorkDoneProgressCancelNotification "window/workDoneProgress/cancel".
     *
     * The `window/workDoneProgress/cancel` notification is sent from  the client to the server to cancel a progress
     * initiated on the server side.
     */
    public const WORK_DONE_PROGRESS_CANCEL_NOTIFICATION = 'window/workDoneProgress/cancel';

    /**
     * DidChangeConfigurationNotification "workspace/didChangeConfiguration".
     *
     * The configuration change notification is sent from the client to the server
     * when the client's configuration has changed. The notification contains
     * the changed configuration as defined by the language client.
     */
    public const DID_CHANGE_CONFIGURATION_NOTIFICATION = 'workspace/didChangeConfiguration';

    /**
     * DidChangeWatchedFilesNotification "workspace/didChangeWatchedFiles".
     *
     * The watched files notification is sent from the client to the server when
     * the client detects changes to file watched by the language client.
     */
    public const DID_CHANGE_WATCHED_FILES_NOTIFICATION = 'workspace/didChangeWatchedFiles';

    /**
     * DidChangeWorkspaceFoldersNotification "workspace/didChangeWorkspaceFolders".
     *
     * The `workspace/didChangeWorkspaceFolders` notification is sent from the client to the server when the workspace
     * folder configuration changes.
     */
    public const DID_CHANGE_WORKSPACE_FOLDERS_NOTIFICATION = 'workspace/didChangeWorkspaceFolders';

    /**
     * DidCreateFilesNotification "workspace/didCreateFiles".
     *
     * The did create files notification is sent from the client to the server when
     * files were created from within the client.
     *
     * @since 3.16.0
     */
    public const DID_CREATE_FILES_NOTIFICATION = 'workspace/didCreateFiles';

    /**
     * DidDeleteFilesNotification "workspace/didDeleteFiles".
     *
     * The will delete files request is sent from the client to the server before files are actually
     * deleted as long as the deletion is triggered from within the client.
     *
     * @since 3.16.0
     */
    public const DID_DELETE_FILES_NOTIFICATION = 'workspace/didDeleteFiles';

    /**
     * DidRenameFilesNotification "workspace/didRenameFiles".
     *
     * The did rename files notification is sent from the client to the server when
     * files were renamed from within the client.
     *
     * @since 3.16.0
     */
    public const DID_RENAME_FILES_NOTIFICATION = 'workspace/didRenameFiles';
}
