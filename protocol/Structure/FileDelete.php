<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structure;

use T3IDE\LanguageServerProtocol\Utility\Deserializer;

/**
 * Represents information on a file/folder delete.
 *
 * @since 3.16.0
 */
class FileDelete extends LspBaseStructure
{
    public const PROPERTIES_DEFINITION = ['uri' => ['required' => true]];

    /**
     * A file:// URI for the location of the file/folder being deleted.
     *
     * @var string
     */
    public string $uri;

    /**
     * @param string $uri a file:// URI for the location of the file/folder being deleted
     */
    public function __construct(string $uri)
    {
        $this->uri = $uri;
    }

    /**
     * @param array<string,mixed> $array
     */
    public static function fromArray(array $array, bool $allowUnknownKeys = false): self
    {
        return Deserializer::fromArray(self::class, $array, $allowUnknownKeys);
    }
}
