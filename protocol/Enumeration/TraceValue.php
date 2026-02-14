<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Enumeration;

enum TraceValue: string
{
    /**
     * Turn tracing off.
     */
    case ValueOff = 'off';

    /**
     * Trace messages only.
     */
    case ValueMessages = 'messages';

    /**
     * Verbose message tracing.
     */
    case ValueVerbose = 'verbose';
}
