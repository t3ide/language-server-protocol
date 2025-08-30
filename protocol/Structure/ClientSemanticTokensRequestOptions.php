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
class ClientSemanticTokensRequestOptions extends LspBaseStructure
{
    public const PROPERTIES_DEFINITION = [
        'range' => [],
        'full' => [
            'types' => [ClientSemanticTokensRequestFullDelta::class],
            'iterable' => false,
            'required' => false,
        ],
    ];

    /**
     * The client will send the `textDocument/semanticTokens/range` request if
     * the server provides a corresponding handler.
     *
     * @var array<string,mixed>|bool|null
     */
    public bool|array|null $range;

    /**
     * The client will send the `textDocument/semanticTokens/full` request if
     * the server provides a corresponding handler.
     *
     * @var bool|ClientSemanticTokensRequestFullDelta|null
     */
    public bool|ClientSemanticTokensRequestFullDelta|null $full;

    /**
     * @param array<string,mixed>|bool $range the client will send the `textDocument/semanticTokens/range` request if
     *                                        the server provides a corresponding handler
     * @param bool|ClientSemanticTokensRequestFullDelta $full the client will send the `textDocument/semanticTokens/full` request if
     *                                                        the server provides a corresponding handler
     */
    public function __construct(
        bool|array|null $range = null,
        bool|ClientSemanticTokensRequestFullDelta|null $full = null,
    ) {
        $this->range = $range;
        $this->full = $full;
    }

    /**
     * @param array<string,mixed> $array
     */
    public static function fromArray(array $array, bool $allowUnknownKeys = false): self
    {
        return Deserializer::fromArray(self::class, $array, $allowUnknownKeys);
    }
}
