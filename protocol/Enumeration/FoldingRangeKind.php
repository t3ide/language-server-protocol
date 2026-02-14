<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Enumeration;

/**
 * A set of predefined range kinds.
 */
enum FoldingRangeKind: string
{
    /**
     * Folding range for a comment.
     */
    case KindComment = 'comment';

    /**
     * Folding range for an import or include.
     */
    case KindImports = 'imports';

    /**
     * Folding range for a region (e.g. `#region`).
     */
    case KindRegion = 'region';
}
