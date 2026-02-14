<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Enumeration;

enum WatchKind: int
{
    /**
     * Interested in create events.
     */
    case KindCreate = 1;

    /**
     * Interested in change events.
     */
    case KindChange = 2;

    /**
     * Interested in delete events.
     */
    case KindDelete = 4;
}
