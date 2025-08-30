<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structure;

use T3IDE\LanguageServerProtocol\Enumeration\CompletionItemTag;
use T3IDE\LanguageServerProtocol\Utility\Deserializer;

/**
 * @since 3.18.0
 */
class CompletionItemTagOptions extends LspBaseStructure
{
    public const PROPERTIES_DEFINITION = ['valueSet' => ['required' => true]];

    /**
     * The tags supported by the client.
     *
     * @var list<CompletionItemTag>
     */
    public array $valueSet;

    /**
     * @param list<CompletionItemTag> $valueSet the tags supported by the client
     */
    public function __construct(array $valueSet)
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
