<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structure;

use T3IDE\LanguageServerProtocol\Utility\Deserializer;

/**
 * The parameters sent in notifications/requests for user-initiated renames of
 * files.
 *
 * @since 3.16.0
 */
class RenameFilesParams extends LspBaseStructure
{
    public const PROPERTIES_DEFINITION = [
        'files' => [
            'types' => [FileRename::class],
            'iterable' => true,
            'required' => true,
        ],
    ];

    /**
     * An array of all files/folders renamed in this operation. When a folder is renamed, only
     * the folder will be included, and not its children.
     *
     * @var list<FileRename>
     */
    public array $files;

    /**
     * @param list<FileRename> $files An array of all files/folders renamed in this operation. When a folder is renamed, only
     *                                the folder will be included, and not its children.
     */
    public function __construct(array $files)
    {
        $this->files = $files;
    }

    /**
     * @param array<string,mixed> $array
     */
    public static function fromArray(array $array, bool $allowUnknownKeys = false): self
    {
        return Deserializer::fromArray(self::class, $array, $allowUnknownKeys);
    }
}
