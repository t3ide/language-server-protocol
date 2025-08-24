<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Enumerations;

/**
 * The document diagnostic report kinds.
 *
 * @since 3.17.0
 */
enum DocumentDiagnosticReportKind: string
{
    /**
     * A diagnostic report with a full
     * set of problems.
     */
    case KindFull = 'full';

    /**
     * A report indicating that the last
     * returned report is still accurate.
     */
    case KindUnchanged = 'unchanged';
}
