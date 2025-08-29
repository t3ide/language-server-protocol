<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structure;

use T3IDE\LanguageServerProtocol\Utility\Deserializer;

class TextDocumentFilterClientCapabilities extends LspBaseStructure
{
    public const PROPERTIES_DEFINITION = ['relativePatternSupport' => []];

    /**
     * The client supports Relative Patterns.
     *
     * @since 3.18.0
     *
     * @var bool|null
     */
    public ?bool $relativePatternSupport;

    /**
     * @param bool $relativePatternSupport the client supports Relative Patterns
     *
     * @since 3.18.0
     */
    public function __construct(?bool $relativePatternSupport = null)
    {
        $this->relativePatternSupport = $relativePatternSupport;
    }

    /**
     * @param array<string,mixed> $array
     */
    public static function fromArray(array $array, bool $allowUnknownKeys = false): self
    {
        return Deserializer::fromArray(self::class, $array, $allowUnknownKeys);
    }
}
