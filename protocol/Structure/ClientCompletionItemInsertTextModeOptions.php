<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structure;

use T3IDE\LanguageServerProtocol\Enumeration\InsertTextMode;
use T3IDE\LanguageServerProtocol\Utility\Deserializer;

/**
 * @since 3.18.0
 */
class ClientCompletionItemInsertTextModeOptions extends LspBaseStructure
{
    public const PROPERTIES_DEFINITION = ['valueSet' => ['required' => true]];

    /**
     * @var list<InsertTextMode>
     */
    public array $valueSet;

    /**
     * @param list<InsertTextMode> $valueSet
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
