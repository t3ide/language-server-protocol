<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structures;

use T3IDE\LanguageServerProtocol\Utility\Deserializer;

/**
 * Parameters for the `workspace/textDocumentContent` request.
 *
 * @since 3.18.0
 *
 * @proposed
 */
readonly class TextDocumentContentParams
{
    public const PROPERTIES_DEFINITION = ['uri' => []];

    /**
     * The uri of the text document.
     */
    public string $uri;

    /**
     * @param string $uri the uri of the text document
     */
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
