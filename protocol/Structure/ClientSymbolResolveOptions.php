<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structure;

use T3IDE\LanguageServerProtocol\Utility\Deserializer;

/**
 * @since 3.18.0
 */
class ClientSymbolResolveOptions extends LspBaseStructure
{
    public const PROPERTIES_DEFINITION = ['properties' => ['required' => true]];

    /**
     * The properties that a client can resolve lazily. Usually
     * `location.range`.
     *
     * @var list<string>
     */
    public array $properties;

    /**
     * @param list<string> $properties The properties that a client can resolve lazily. Usually
     *                                 `location.range`
     */
    public function __construct(array $properties)
    {
        $this->properties = $properties;
    }

    /**
     * @param array<string,mixed> $array
     */
    public static function fromArray(array $array, bool $allowUnknownKeys = false): self
    {
        return Deserializer::fromArray(self::class, $array, $allowUnknownKeys);
    }
}
