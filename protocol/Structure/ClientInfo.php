<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structure;

use T3IDE\LanguageServerProtocol\Utility\Deserializer;

/**
 * Information about the client.
 *
 * @since 3.15.0
 * @since 3.18.0 ClientInfo type name added.
 */
class ClientInfo extends LspBaseStructure
{
    public const PROPERTIES_DEFINITION = ['name' => ['required' => true], 'version' => []];

    /**
     * The name of the client as defined by the client.
     *
     * @var string
     */
    public string $name;

    /**
     * The client's version as defined by the client.
     *
     * @var string|null
     */
    public ?string $version;

    /**
     * @param string $name the name of the client as defined by the client
     * @param string $version the client's version as defined by the client
     */
    public function __construct(string $name, ?string $version = null)
    {
        $this->name = $name;
        $this->version = $version;
    }

    /**
     * @param array<string,mixed> $array
     */
    public static function fromArray(array $array, bool $allowUnknownKeys = false): self
    {
        return Deserializer::fromArray(self::class, $array, $allowUnknownKeys);
    }
}
