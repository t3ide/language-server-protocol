<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Enumerations;

enum PrepareSupportDefaultBehavior: int
{
    /**
     * The client's default behavior is to select the identifier
     * according the to language's syntax rule.
     */
    case BehaviorIdentifier = 1;
}
