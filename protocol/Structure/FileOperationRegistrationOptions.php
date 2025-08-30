<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structure;

use T3IDE\LanguageServerProtocol\Utility\Deserializer;

/**
 * The options to register for file operations.
 *
 * @since 3.16.0
 */
class FileOperationRegistrationOptions extends LspBaseStructure
{
    public const PROPERTIES_DEFINITION = [
        'filters' => [
            'types' => [FileOperationFilter::class],
            'iterable' => true,
            'required' => true,
        ],
    ];

    /**
     * The actual filters.
     *
     * @var list<FileOperationFilter>
     */
    public array $filters;

    /**
     * @param list<FileOperationFilter> $filters the actual filters
     */
    public function __construct(array $filters)
    {
        $this->filters = $filters;
    }

    /**
     * @param array<string,mixed> $array
     */
    public static function fromArray(array $array, bool $allowUnknownKeys = false): self
    {
        return Deserializer::fromArray(self::class, $array, $allowUnknownKeys);
    }
}
