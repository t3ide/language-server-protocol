<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structure;

use T3IDE\LanguageServerProtocol\Utility\Deserializer;

/**
 * The parameters sent in notifications/requests for user-initiated deletes of
 * files.
 *
 * @since 3.16.0
 */
class DeleteFilesParams extends LspBaseStructure
{
    public const PROPERTIES_DEFINITION = [
        'files' => [
            'types' => [FileDelete::class],
            'iterable' => true,
            'required' => true,
        ],
    ];

    /**
     * An array of all files/folders deleted in this operation.
     *
     * @var list<FileDelete>
     */
    public array $files;

    /**
     * @param list<FileDelete> $files an array of all files/folders deleted in this operation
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
