<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Enumeration;

/**
 * The moniker kind.
 *
 * @since 3.16.0
 */
enum MonikerKind: string
{
    /**
     * The moniker represent a symbol that is imported into a project.
     */
    case KindImport = 'import';

    /**
     * The moniker represents a symbol that is exported from a project.
     */
    case KindExport = 'export';

    /**
     * The moniker represents a symbol that is local to a project (e.g. a local
     * variable of a function, a class not visible outside the project, ...).
     */
    case KindLocal = 'local';
}
