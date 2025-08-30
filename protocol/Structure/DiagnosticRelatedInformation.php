<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structure;

use T3IDE\LanguageServerProtocol\Utility\Deserializer;

/**
 * Represents a related message and source code location for a diagnostic. This should be
 * used to point to code locations that cause or related to a diagnostics, e.g when duplicating
 * a symbol in a scope.
 */
class DiagnosticRelatedInformation extends LspBaseStructure
{
    public const PROPERTIES_DEFINITION = [
        'location' => [
            'types' => [Location::class],
            'iterable' => false,
            'required' => true,
        ],
        'message' => ['required' => true],
    ];

    /**
     * The location of this related diagnostic information.
     *
     * @var Location
     */
    public Location $location;

    /**
     * The message of this related diagnostic information.
     *
     * @var string
     */
    public string $message;

    /**
     * @param Location $location the location of this related diagnostic information
     * @param string $message the message of this related diagnostic information
     */
    public function __construct(Location $location, string $message)
    {
        $this->location = $location;
        $this->message = $message;
    }

    /**
     * @param array<string,mixed> $array
     */
    public static function fromArray(array $array, bool $allowUnknownKeys = false): self
    {
        return Deserializer::fromArray(self::class, $array, $allowUnknownKeys);
    }
}
