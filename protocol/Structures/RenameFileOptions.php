<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structures;

use T3IDE\LanguageServerProtocol\Utility\Deserializer;

/**
 * Rename file options.
 */
readonly class RenameFileOptions
{
    public const PROPERTIES_DEFINITION = ['overwrite' => [], 'ignoreIfExists' => []];

    /**
     * Overwrite target if existing. Overwrite wins over `ignoreIfExists`.
     */
    public ?bool $overwrite;

    /**
     * Ignores if target exists.
     */
    public ?bool $ignoreIfExists;

    /**
     * @param bool $overwrite Overwrite target if existing. Overwrite wins over `ignoreIfExists`
     * @param bool $ignoreIfExists ignores if target exists
     */
    public function __construct(?bool $overwrite = null, ?bool $ignoreIfExists = null)
    {
        $this->overwrite = $overwrite;
        $this->ignoreIfExists = $ignoreIfExists;
    }

    /**
     * @param array<string,mixed> $array
     */
    public static function fromArray(array $array, bool $allowUnknownKeys = false): self
    {
        return Deserializer::fromArray(self::class, $array, $allowUnknownKeys);
    }
}
