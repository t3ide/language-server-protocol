<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Enumeration;

/**
 * How a signature help was triggered.
 *
 * @since 3.15.0
 */
enum SignatureHelpTriggerKind: int
{
    /**
     * Signature help was invoked manually by the user or by a command.
     */
    case KindInvoked = 1;

    /**
     * Signature help was triggered by a trigger character.
     */
    case KindTriggerCharacter = 2;

    /**
     * Signature help was triggered by the cursor moving or by the document content changing.
     */
    case KindContentChange = 3;
}
