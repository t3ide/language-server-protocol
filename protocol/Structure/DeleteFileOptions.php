<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structure;

use T3IDE\LanguageServerProtocol\Utility\Deserializer;

/**
 * Delete file options.
 */
class DeleteFileOptions extends LspBaseStructure
{
    public const PROPERTIES_DEFINITION = ['recursive' => [], 'ignoreIfNotExists' => []];

    /**
     * Delete the content recursively if a folder is denoted.
     *
     * @var bool|null
     */
    public ?bool $recursive;

    /**
     * Ignore the operation if the file doesn't exist.
     *
     * @var bool|null
     */
    public ?bool $ignoreIfNotExists;

    /**
     * @param bool $recursive delete the content recursively if a folder is denoted
     * @param bool $ignoreIfNotExists ignore the operation if the file doesn't exist
     */
    public function __construct(?bool $recursive = null, ?bool $ignoreIfNotExists = null)
    {
        $this->recursive = $recursive;
        $this->ignoreIfNotExists = $ignoreIfNotExists;
    }

    /**
     * @param array<string,mixed> $array
     */
    public static function fromArray(array $array, bool $allowUnknownKeys = false): self
    {
        return Deserializer::fromArray(self::class, $array, $allowUnknownKeys);
    }
}
