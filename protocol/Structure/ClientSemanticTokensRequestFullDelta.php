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
class ClientSemanticTokensRequestFullDelta extends LspBaseStructure
{
    public const PROPERTIES_DEFINITION = ['delta' => []];

    /**
     * The client will send the `textDocument/semanticTokens/full/delta` request if
     * the server provides a corresponding handler.
     *
     * @var bool|null
     */
    public ?bool $delta;

    /**
     * @param bool $delta the client will send the `textDocument/semanticTokens/full/delta` request if
     *                    the server provides a corresponding handler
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
