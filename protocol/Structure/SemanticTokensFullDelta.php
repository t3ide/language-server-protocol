<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structure;

use T3IDE\LanguageServerProtocol\Utility\Deserializer;

/**
 * Semantic tokens options to support deltas for full documents.
 *
 * @since 3.18.0
 */
class SemanticTokensFullDelta extends LspBaseStructure
{
    public const PROPERTIES_DEFINITION = ['delta' => []];

    /**
     * The server supports deltas for full documents.
     *
     * @var bool|null
     */
    public ?bool $delta;

    /**
     * @param bool $delta the server supports deltas for full documents
     */
    public function __construct(?bool $delta = null)
    {
        $this->delta = $delta;
    }

    /**
     * @param array<string,mixed> $array
     */
    public static function fromArray(array $array, bool $allowUnknownKeys = false): self
    {
        return Deserializer::fromArray(self::class, $array, $allowUnknownKeys);
    }
}
