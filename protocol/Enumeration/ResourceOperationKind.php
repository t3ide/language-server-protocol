<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Enumeration;

enum ResourceOperationKind: string
{
    /**
     * Supports creating new files and folders.
     */
    case KindCreate = 'create';

    /**
     * Supports renaming existing files and folders.
     */
    case KindRename = 'rename';

    /**
     * Supports deleting existing files and folders.
     */
    case KindDelete = 'delete';
}
