<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structure;

use T3IDE\LanguageServerProtocol\Utility\Deserializer;

/**
 * A versioned notebook document identifier.
 *
 * @since 3.17.0
 */
class VersionedNotebookDocumentIdentifier extends LspBaseStructure
{
    public const PROPERTIES_DEFINITION = ['version' => ['required' => true], 'uri' => ['required' => true]];

    /**
     * The version number of this notebook document.
     *
     * @var int
     */
    public int $version;

    /**
     * The notebook document's uri.
     *
     * @var string
     */
    public string $uri;

    /**
     * @param int $version the version number of this notebook document
     * @param string $uri the notebook document's uri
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
