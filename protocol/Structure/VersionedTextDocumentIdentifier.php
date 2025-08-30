<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structure;

use T3IDE\LanguageServerProtocol\Utility\Deserializer;

/**
 * A text document identifier to denote a specific version of a text document.
 */
class VersionedTextDocumentIdentifier extends TextDocumentIdentifier
{
    public const PROPERTIES_DEFINITION = ['version' => ['required' => true], 'uri' => ['required' => true]];

    /**
     * The version number of this document.
     *
     * @var int
     */
    public int $version;

    /**
     * The text document's uri.
     *
     * @var string
     */
    public string $uri;

    /**
     * @param int $version the version number of this document
     * @param string $uri the text document's uri
     */
    public function __construct(int $version, string $uri)
    {
        $this->version = $version;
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
