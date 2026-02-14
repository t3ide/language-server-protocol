<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Enumeration;

/**
 * Represents reasons why a text document is saved.
 */
enum TextDocumentSaveReason: int
{
    /**
     * Manually triggered, e.g. by the user pressing save, by starting debugging,
     * or by an API call.
     */
    case ReasonManual = 1;

    /**
     * Automatic after a delay.
     */
    case ReasonAfterDelay = 2;

    /**
     * When the editor lost focus.
     */
    case ReasonFocusOut = 3;
}
