<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Enumeration;

/**
 * A notebook cell kind.
 *
 * @since 3.17.0
 */
enum NotebookCellKind: int
{
    /**
     * A markup-cell is formatted source that is used for display.
     */
    case KindMarkup = 1;

    /**
     * A code-cell is source code.
     */
    case KindCode = 2;
}
