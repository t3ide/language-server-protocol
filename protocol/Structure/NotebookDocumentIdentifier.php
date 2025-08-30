<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structure;

use T3IDE\LanguageServerProtocol\Utility\Deserializer;

/**
 * A literal to identify a notebook document in the client.
 *
 * @since 3.17.0
 */
class NotebookDocumentIdentifier extends LspBaseStructure
{
    public const PROPERTIES_DEFINITION = ['uri' => ['required' => true]];

    /**
     * The notebook document's uri.
     *
     * @var string
     */
    public string $uri;

    /**
     * @param string $uri the notebook document's uri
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
