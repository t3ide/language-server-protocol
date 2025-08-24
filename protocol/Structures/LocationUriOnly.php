<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structures;

use T3IDE\LanguageServerProtocol\Utility\Deserializer;

/**
 * Location with only uri and does not include range.
 *
 * @since 3.18.0
 */
readonly class LocationUriOnly
{
    public const PROPERTIES_DEFINITION = ['uri' => []];

    public string $uri;

    public function __construct(string $uri)
    {
        $this->uri = $uri ? urldecode($uri) : $uri;
    }

    /**
     * @param array<string,mixed> $array
     */
    public static function fromArray(array $array, bool $allowUnknownKeys = false): self
    {
        return Deserializer::fromArray(self::class, $array, $allowUnknownKeys);
    }
}
