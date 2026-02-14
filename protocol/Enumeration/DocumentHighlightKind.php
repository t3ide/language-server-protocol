<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Enumeration;

/**
 * A document highlight kind.
 */
enum DocumentHighlightKind: int
{
    /**
     * A textual occurrence.
     */
    case KindText = 1;

    /**
     * Read-access of a symbol, like reading a variable.
     */
    case KindRead = 2;

    /**
     * Write-access of a symbol, like writing to a variable.
     */
    case KindWrite = 3;
}
