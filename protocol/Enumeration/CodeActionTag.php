<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Enumeration;

/**
 * Code action tags are extra annotations that tweak the behavior of a code action.
 *
 * @since 3.18.0 - proposed
 */
enum CodeActionTag: int
{
    /**
     * Marks the code action as LLM-generated.
     */
    case TagLLMGenerated = 1;
}
