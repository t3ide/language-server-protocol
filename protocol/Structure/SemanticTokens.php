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
class SemanticTokens extends LspBaseStructure
{
    public const PROPERTIES_DEFINITION = ['data' => ['required' => true], 'resultId' => []];

    /**
     * The actual tokens.
     *
     * @var list<int<0,max>>
     */
    public array $data;

    /**
     * An optional result id. If provided and clients support delta updating
     * the client will include the result id in the next semantic token request.
     * A server can then instead of computing all semantic tokens again simply
     * send a delta.
     *
     * @var string|null
     */
    public ?string $resultId;

    /**
     * @param list<int<0,max>> $data the actual tokens
     * @param string $resultId An optional result id. If provided and clients support delta updating
     *                         the client will include the result id in the next semantic token request.
     *                         A server can then instead of computing all semantic tokens again simply
     *                         send a delta.
     */
    public function __construct(array $data, ?string $resultId = null)
    {
        $this->data = $data;
        $this->resultId = $resultId;
    }

    /**
     * @param array<string,mixed> $array
     */
    public static function fromArray(array $array, bool $allowUnknownKeys = false): self
    {
        return Deserializer::fromArray(self::class, $array, $allowUnknownKeys);
    }
}
