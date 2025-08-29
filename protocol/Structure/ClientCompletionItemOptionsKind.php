<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structure;

use T3IDE\LanguageServerProtocol\Enumeration\CompletionItemKind;
use T3IDE\LanguageServerProtocol\Utility\Deserializer;

/**
 * @since 3.18.0
 */
class ClientCompletionItemOptionsKind extends LspBaseStructure
{
    public const PROPERTIES_DEFINITION = ['valueSet' => []];

    /**
     * The completion item kind values the client supports. When this
     * property exists the client also guarantees that it will
     * handle values outside its set gracefully and falls back
     * to a default value when unknown.
     *
     * If this property is not present the client only supports
     * the completion items kinds from `Text` to `Reference` as defined in
     * the initial version of the protocol.
     *
     * @var list<CompletionItemKind>|null
     */
    public ?array $valueSet;

    /**
     * @param list<CompletionItemKind> $valueSet The completion item kind values the client supports. When this
     *                                           property exists the client also guarantees that it will
     *                                           handle values outside its set gracefully and falls back
     *                                           to a default value when unknown.
     *
     * If this property is not present the client only supports
     * the completion items kinds from `Text` to `Reference` as defined in
     * the initial version of the protocol.
     */
    public function __construct(?array $valueSet = null)
    {
        $this->valueSet = $valueSet;
    }

    /**
     * @param array<string,mixed> $array
     */
    public static function fromArray(array $array, bool $allowUnknownKeys = false): self
    {
        return Deserializer::fromArray(self::class, $array, $allowUnknownKeys);
    }
}
