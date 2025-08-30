<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structure;

use T3IDE\LanguageServerProtocol\Utility\Deserializer;

/**
 * @since 3.16.0
 */
class SemanticTokensLegend extends LspBaseStructure
{
    public const PROPERTIES_DEFINITION = ['tokenTypes' => ['required' => true], 'tokenModifiers' => ['required' => true]];

    /**
     * The token types a server uses.
     *
     * @var list<string>
     */
    public array $tokenTypes;

    /**
     * The token modifiers a server uses.
     *
     * @var list<string>
     */
    public array $tokenModifiers;

    /**
     * @param list<string> $tokenTypes the token types a server uses
     * @param list<string> $tokenModifiers the token modifiers a server uses
     */
    public function __construct(array $tokenTypes, array $tokenModifiers)
    {
        $this->tokenTypes = $tokenTypes;
        $this->tokenModifiers = $tokenModifiers;
    }

    /**
     * @param array<string,mixed> $array
     */
    public static function fromArray(array $array, bool $allowUnknownKeys = false): self
    {
        return Deserializer::fromArray(self::class, $array, $allowUnknownKeys);
    }
}
