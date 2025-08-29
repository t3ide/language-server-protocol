<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structure;

use T3IDE\LanguageServerProtocol\Utility\Deserializer;

/**
 * Matching options for the file operation pattern.
 *
 * @since 3.16.0
 */
class FileOperationPatternOptions extends LspBaseStructure
{
    public const PROPERTIES_DEFINITION = ['ignoreCase' => []];

    /**
     * The pattern should be matched ignoring casing.
     *
     * @var bool|null
     */
    public ?bool $ignoreCase;

    /**
     * @param bool $ignoreCase the pattern should be matched ignoring casing
     */
    public function __construct(?bool $ignoreCase = null)
    {
        $this->ignoreCase = $ignoreCase;
    }

    /**
     * @param array<string,mixed> $array
     */
    public static function fromArray(array $array, bool $allowUnknownKeys = false): self
    {
        return Deserializer::fromArray(self::class, $array, $allowUnknownKeys);
    }
}
