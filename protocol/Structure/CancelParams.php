<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structure;

use T3IDE\LanguageServerProtocol\Utility\Deserializer;

class CancelParams extends LspBaseStructure
{
    public const PROPERTIES_DEFINITION = ['id' => ['required' => true]];

    /**
     * The request id to cancel.
     *
     * @var int|string
     */
    public int|string $id;

    /**
     * @param int|string $id the request id to cancel
     */
    public function __construct(int|string $id)
    {
        $this->id = $id;
    }

    /**
     * @param array<string,mixed> $array
     */
    public static function fromArray(array $array, bool $allowUnknownKeys = false): self
    {
        return Deserializer::fromArray(self::class, $array, $allowUnknownKeys);
    }
}
