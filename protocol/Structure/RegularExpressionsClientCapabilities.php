<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structure;

use T3IDE\LanguageServerProtocol\Utility\Deserializer;

/**
 * Client capabilities specific to regular expressions.
 *
 * @since 3.16.0
 */
class RegularExpressionsClientCapabilities extends LspBaseStructure
{
    public const PROPERTIES_DEFINITION = ['engine' => ['required' => true], 'version' => []];

    /**
     * The engine's name.
     *
     * @var string
     */
    public string $engine;

    /**
     * The engine's version.
     *
     * @var string|null
     */
    public ?string $version;

    /**
     * @param string $engine the engine's name
     * @param string $version the engine's version
     */
    public function __construct(string $engine, ?string $version = null)
    {
        $this->engine = $engine;
        $this->version = $version;
    }

    /**
     * @param array<string,mixed> $array
     */
    public static function fromArray(array $array, bool $allowUnknownKeys = false): self
    {
        return Deserializer::fromArray(self::class, $array, $allowUnknownKeys);
    }
}
