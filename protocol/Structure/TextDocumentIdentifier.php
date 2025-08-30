<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structure;

use T3IDE\LanguageServerProtocol\Utility\Deserializer;

/**
 * A literal to identify a text document in the client.
 */
class TextDocumentIdentifier extends LspBaseStructure
{
    public const PROPERTIES_DEFINITION = ['uri' => ['required' => true]];

    /**
     * The text document's uri.
     *
     * @var string
     */
    public string $uri;

    /**
     * @param string $uri the text document's uri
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
