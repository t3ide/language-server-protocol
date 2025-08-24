<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Enumerations;

/**
 * Predefined error codes.
 */
enum ErrorCodes: int
{
    case CodeParseError = -32700;
    case CodeInvalidRequest = -32600;
    case CodeMethodNotFound = -32601;
    case CodeInvalidParams = -32602;
    case CodeInternalError = -32603;

    /**
     * Error code indicating that a server received a notification or
     * request before the server has received the `initialize` request.
     */
    case CodeServerNotInitialized = -32002;
    case CodeUnknownErrorCode = -32001;
}
