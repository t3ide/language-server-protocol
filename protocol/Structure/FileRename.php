<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structure;

use T3IDE\LanguageServerProtocol\Utility\Deserializer;

/**
 * Represents information on a file/folder rename.
 *
 * @since 3.16.0
 */
class FileRename extends LspBaseStructure
{
    public const PROPERTIES_DEFINITION = ['oldUri' => ['required' => true], 'newUri' => ['required' => true]];

    /**
     * A file:// URI for the original location of the file/folder being renamed.
     *
     * @var string
     */
    public string $oldUri;

    /**
     * A file:// URI for the new location of the file/folder being renamed.
     *
     * @var string
     */
    public string $newUri;

    /**
     * @param string $oldUri a file:// URI for the original location of the file/folder being renamed
     * @param string $newUri a file:// URI for the new location of the file/folder being renamed
     */
    public function __construct(string $oldUri, string $newUri)
    {
        $this->oldUri = $oldUri;
        $this->newUri = $newUri;
    }

    /**
     * @param array<string,mixed> $array
     */
    public static function fromArray(array $array, bool $allowUnknownKeys = false): self
    {
        return Deserializer::fromArray(self::class, $array, $allowUnknownKeys);
    }
}
