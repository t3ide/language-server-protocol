<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structure;

use T3IDE\LanguageServerProtocol\Enumeration\LanguageKind;
use T3IDE\LanguageServerProtocol\Utility\Deserializer;

/**
 * An item to transfer a text document from the client to the
 * server.
 */
class TextDocumentItem extends LspBaseStructure
{
    public const PROPERTIES_DEFINITION = [
        'uri' => ['required' => true],
        'languageId' => ['required' => true],
        'version' => ['required' => true],
        'text' => ['required' => true],
    ];

    /**
     * The text document's uri.
     *
     * @var string
     */
    public string $uri;

    /**
     * The text document's language identifier.
     *
     * @var LanguageKind|string
     */
    public string|LanguageKind $languageId;

    /**
     * The version number of this document (it will increase after each
     * change, including undo/redo).
     *
     * @var int
     */
    public int $version;

    /**
     * The content of the opened text document.
     *
     * @var string
     */
    public string $text;

    /**
     * @param string $uri the text document's uri
     * @param LanguageKind|string $languageId the text document's language identifier
     * @param int $version the version number of this document (it will increase after each
     *                     change, including undo/redo)
     * @param string $text the content of the opened text document
     */
    public function __construct(
        string $uri,
        string|LanguageKind $languageId,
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
