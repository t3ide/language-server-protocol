<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structure;

use T3IDE\LanguageServerProtocol\Utility\Deserializer;

/**
 * General parameters to unregister a request or notification.
 */
class Unregistration extends LspBaseStructure
{
    public const PROPERTIES_DEFINITION = ['id' => ['required' => true], 'method' => ['required' => true]];

    /**
     * The id used to unregister the request or notification. Usually an id
     * provided during the register request.
     *
     * @var string
     */
    public string $id;

    /**
     * The method to unregister for.
     *
     * @var string
     */
    public string $method;

    /**
     * @param string $id The id used to unregister the request or notification. Usually an id
     *                   provided during the register request.
     * @param string $method the method to unregister for
     */
    public function __construct(string $id, string $method)
    {
        $this->id = $id;
        $this->method = $method;
    }

    /**
     * @param array<string,mixed> $array
     */
    public static function fromArray(array $array, bool $allowUnknownKeys = false): self
    {
        return Deserializer::fromArray(self::class, $array, $allowUnknownKeys);
    }
}
