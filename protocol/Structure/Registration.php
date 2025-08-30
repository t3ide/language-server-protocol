<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structure;

use T3IDE\LanguageServerProtocol\Utility\Deserializer;

/**
 * General parameters to register for a notification or to register a provider.
 */
class Registration extends LspBaseStructure
{
    public const PROPERTIES_DEFINITION = [
        'id' => ['required' => true],
        'method' => ['required' => true],
        'registerOptions' => [],
    ];

    /**
     * The id used to register the request. The id can be used to deregister
     * the request again.
     *
     * @var string
     */
    public string $id;

    /**
     * The method / capability to register for.
     *
     * @var string
     */
    public string $method;

    /**
     * Options necessary for the registration.
     *
     * @var mixed|null
     */
    public mixed $registerOptions;

    /**
     * @param string $id The id used to register the request. The id can be used to deregister
     *                   the request again.
     * @param string $method the method / capability to register for
     * @param mixed $registerOptions options necessary for the registration
     */
    public function __construct(string $id, string $method, mixed $registerOptions = null)
    {
        $this->id = $id;
        $this->method = $method;
        $this->registerOptions = $registerOptions;
    }

    /**
     * @param array<string,mixed> $array
     */
    public static function fromArray(array $array, bool $allowUnknownKeys = false): self
    {
        return Deserializer::fromArray(self::class, $array, $allowUnknownKeys);
    }
}
