<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Enumeration;

/**
 * Describes the content type that a client supports in various
 * result literals like `Hover`, `ParameterInfo` or `CompletionItem`.
 *
 * Please note that `MarkupKinds` must not start with a `$`. This kinds
 * are reserved for internal usage.
 */
enum MarkupKind: string
{
    /**
     * Plain text is supported as a content format.
     */
    case KindPlainText = 'plaintext';

    /**
     * Markdown is supported as a content format.
     */
    case KindMarkdown = 'markdown';
}
