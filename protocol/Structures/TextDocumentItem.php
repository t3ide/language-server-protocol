<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structures;

use T3IDE\LanguageServerProtocol\Enumerations\LanguageKind;
use T3IDE\LanguageServerProtocol\Utility\Deserializer;

/**
 * An item to transfer a text document from the client to the
 * server.
 */
readonly class TextDocumentItem
{
    public const PROPERTIES_DEFINITION = [
        'uri' => [],
        'languageId' => ['enum' => LanguageKind::class, 'iterable' => false],
        'version' => [],
        'text' => [],
    ];

    /**
     * The text document's uri.
     */
    public string $uri;

    /**
     * The text document's language identifier.
     */
    public LanguageKind $languageId;

    /**
     * The version number of this document (it will increase after each
     * change, including undo/redo).
     */
    public int $version;

    /**
     * The content of the opened text document.
     */
    public string $text;

    /**
     * @param string $uri the text document's uri
     * @param LanguageKind $languageId the text document's language identifier
     * @param int $version the version number of this document (it will increase after each
     *                     change, including undo/redo)
     * @param string $text the content of the opened text document
     */
    public function __construct(
        string $uri,
        LanguageKind $languageId,
        int $version,
        string $text,
    ) {
        $this->uri = $uri ? urldecode($uri) : $uri;
        $this->languageId = $languageId;
        $this->version = $version;
        $this->text = $text;
    }

    /**
     * @param array<string,mixed> $array
     */
    public static function fromArray(array $array, bool $allowUnknownKeys = false): self
    {
        return Deserializer::fromArray(self::class, $array, $allowUnknownKeys);
    }
}
