<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structure;

use T3IDE\LanguageServerProtocol\Utility\Deserializer;

/**
 * A text document identifier to optionally denote a specific version of a text document.
 */
class OptionalVersionedTextDocumentIdentifier extends TextDocumentIdentifier
{
    public const PROPERTIES_DEFINITION = ['version' => ['required' => true], 'uri' => ['required' => true]];

    /**
     * The version number of this document. If a versioned text document identifier
     * is sent from the server to the client and the file is not open in the editor
     * (the server has not received an open notification before) the server can send
     * `null` to indicate that the version is unknown and the content on disk is the
     * truth (as specified with document content ownership).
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
     * @param int $version The version number of this document. If a versioned text document identifier
     *                     is sent from the server to the client and the file is not open in the editor
     *                     (the server has not received an open notification before) the server can send
     *                     `null` to indicate that the version is unknown and the content on disk is the
     *                     truth (as specified with document content ownership).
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
