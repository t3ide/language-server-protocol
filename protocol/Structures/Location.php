<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structures;

use T3IDE\LanguageServerProtocol\Utility\Deserializer;

/**
 * Represents a location inside a resource, such as a line
 * inside a text file.
 */
readonly class Location
{
    public const PROPERTIES_DEFINITION = [
        'uri' => [],
        'range' => ['types' => [Range::class], 'iterable' => false],
    ];

    public string $uri;
    public Range $range;

    public function __construct(string $uri, Range $range)
    {
        $this->uri = $uri ? urldecode($uri) : $uri;
        $this->range = $range;
    }

    /**
     * @param array<string,mixed> $array
     */
    public static function fromArray(array $array, bool $allowUnknownKeys = false): self
    {
        return Deserializer::fromArray(self::class, $array, $allowUnknownKeys);
    }
}
