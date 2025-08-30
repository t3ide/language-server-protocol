<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structure;

use T3IDE\LanguageServerProtocol\Utility\Deserializer;

/**
 * Represents a location inside a resource, such as a line
 * inside a text file.
 */
class Location extends LspBaseStructure
{
    public const PROPERTIES_DEFINITION = [
        'uri' => ['required' => true],
        'range' => [
            'types' => [Range::class],
            'iterable' => false,
            'required' => true,
        ],
    ];

    /**
     * @var string
     */
    public string $uri;

    /**
     * @var Range
     */
    public Range $range;

    /**
     * @param string $uri
     * @param Range $range
     */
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
