<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structure;

use T3IDE\LanguageServerProtocol\Utility\Deserializer;

/**
 * The result returned from an initialize request.
 */
class InitializeResult extends LspBaseStructure
{
    public const PROPERTIES_DEFINITION = [
        'capabilities' => [
            'types' => [ServerCapabilities::class],
            'iterable' => false,
            'required' => true,
        ],
        'serverInfo' => [
            'types' => [ServerInfo::class],
            'iterable' => false,
            'required' => false,
        ],
    ];

    /**
     * The capabilities the language server provides.
     *
     * @var ServerCapabilities
     */
    public ServerCapabilities $capabilities;

    /**
     * Information about the server.
     *
     * @since 3.15.0
     *
     * @var ServerInfo|null
     */
    public ?ServerInfo $serverInfo;

    /**
     * @param ServerCapabilities $capabilities the capabilities the language server provides
     * @param ServerInfo $serverInfo information about the server
     *
     * @since 3.15.0
     */
    public function __construct(ServerCapabilities $capabilities, ?ServerInfo $serverInfo = null)
    {
        $this->capabilities = $capabilities;
        $this->serverInfo = $serverInfo;
    }

    /**
     * @param array<string,mixed> $array
     */
    public static function fromArray(array $array, bool $allowUnknownKeys = false): self
    {
        return Deserializer::fromArray(self::class, $array, $allowUnknownKeys);
    }
}
