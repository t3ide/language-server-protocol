<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structure;

use T3IDE\LanguageServerProtocol\Utility\Deserializer;

class PartialResultParams extends LspBaseStructure
{
    public const PROPERTIES_DEFINITION = ['partialResultToken' => []];

    /**
     * An optional token that a server can use to report partial results (e.g. streaming) to
     * the client.
     *
     * @var int|string|null
     */
    public int|string|null $partialResultToken;

    /**
     * @param int|string $partialResultToken An optional token that a server can use to report partial results (e.g. streaming) to
     *                                       the client.
     */
    public function __construct(int|string|null $partialResultToken = null)
    {
        $this->partialResultToken = $partialResultToken;
    }

    /**
     * @param array<string,mixed> $array
     */
    public static function fromArray(array $array, bool $allowUnknownKeys = false): self
    {
        return Deserializer::fromArray(self::class, $array, $allowUnknownKeys);
    }
}
