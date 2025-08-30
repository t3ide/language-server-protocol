<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structure;

use T3IDE\LanguageServerProtocol\Utility\Deserializer;

/**
 * A filter to describe in which file operation requests or notifications
 * the server is interested in receiving.
 *
 * @since 3.16.0
 */
class FileOperationFilter extends LspBaseStructure
{
    public const PROPERTIES_DEFINITION = [
        'pattern' => [
            'types' => [FileOperationPattern::class],
            'iterable' => false,
            'required' => true,
        ],
        'scheme' => [],
    ];

    /**
     * The actual file operation pattern.
     *
     * @var FileOperationPattern
     */
    public FileOperationPattern $pattern;

    /**
     * A Uri scheme like `file` or `untitled`.
     *
     * @var string|null
     */
    public ?string $scheme;

    /**
     * @param FileOperationPattern $pattern the actual file operation pattern
     * @param string $scheme a Uri scheme like `file` or `untitled`
     */
    public function __construct(FileOperationPattern $pattern, ?string $scheme = null)
    {
        $this->pattern = $pattern;
        $this->scheme = $scheme;
    }

    /**
     * @param array<string,mixed> $array
     */
    public static function fromArray(array $array, bool $allowUnknownKeys = false): self
    {
        return Deserializer::fromArray(self::class, $array, $allowUnknownKeys);
    }
}
