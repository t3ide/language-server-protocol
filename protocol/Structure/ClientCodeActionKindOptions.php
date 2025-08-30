<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structure;

use T3IDE\LanguageServerProtocol\Enumeration\CodeActionKind;
use T3IDE\LanguageServerProtocol\Utility\Deserializer;

/**
 * @since 3.18.0
 */
class ClientCodeActionKindOptions extends LspBaseStructure
{
    public const PROPERTIES_DEFINITION = ['valueSet' => ['required' => true]];

    /**
     * The code action kind values the client supports. When this
     * property exists the client also guarantees that it will
     * handle values outside its set gracefully and falls back
     * to a default value when unknown.
     *
     * @var list<CodeActionKind|string>
     */
    public array $valueSet;

    /**
     * @param list<CodeActionKind|string> $valueSet The code action kind values the client supports. When this
     *                                              property exists the client also guarantees that it will
     *                                              handle values outside its set gracefully and falls back
     *                                              to a default value when unknown.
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
