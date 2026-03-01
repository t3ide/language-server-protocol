<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Enumeration;

/**
 * The message type.
 */
enum MessageType: int
{
    /**
     * An error message.
     */
    case TypeError = 1;

    /**
     * A warning message.
     */
    case TypeWarning = 2;

    /**
     * An information message.
     */
    case TypeInfo = 3;

    /**
     * A log message.
     */
    case TypeLog = 4;
}
