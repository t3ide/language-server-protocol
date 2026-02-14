<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Enumeration;

/**
 * The file event type.
 */
enum FileChangeType: int
{
    /**
     * The file got created.
     */
    case TypeCreated = 1;

    /**
     * The file got changed.
     */
    case TypeChanged = 2;

    /**
     * The file got deleted.
     */
    case TypeDeleted = 3;
}
