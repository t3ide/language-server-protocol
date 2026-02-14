<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Enumeration;

/**
 * Defines how the host (editor) should sync
 * document changes to the language server.
 */
enum TextDocumentSyncKind: int
{
    /**
     * Documents should not be synced at all.
     */
    case KindNone = 0;

    /**
     * Documents are synced by always sending the full content
     * of the document.
     */
    case KindFull = 1;

    /**
     * Documents are synced by sending the full content on open.
     * After that only incremental updates to the document are
     * send.
     */
    case KindIncremental = 2;
}
