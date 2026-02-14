<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Enumeration;

/**
 * The diagnostic's severity.
 */
enum DiagnosticSeverity: int
{
    /**
     * Reports an error.
     */
    case SeverityError = 1;

    /**
     * Reports a warning.
     */
    case SeverityWarning = 2;

    /**
     * Reports an information.
     */
    case SeverityInformation = 3;

    /**
     * Reports a hint.
     */
    case SeverityHint = 4;
}
