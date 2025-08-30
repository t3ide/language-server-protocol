<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structure;

use T3IDE\LanguageServerProtocol\Utility\Deserializer;

/**
 * Client capabilities for the showDocument request.
 *
 * @since 3.16.0
 */
class ShowDocumentClientCapabilities extends LspBaseStructure
{
    public const PROPERTIES_DEFINITION = ['support' => ['required' => true]];

    /**
     * The client has support for the showDocument
     * request.
     *
     * @var bool
     */
    public bool $support;

    /**
     * @param bool $support the client has support for the showDocument
     *                      request
     */
    public function __construct(bool $support)
    {
        $this->support = $support;
    }

    /**
     * @param array<string,mixed> $array
     */
    public static function fromArray(array $array, bool $allowUnknownKeys = false): self
    {
        return Deserializer::fromArray(self::class, $array, $allowUnknownKeys);
    }
}
