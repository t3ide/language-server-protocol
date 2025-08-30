<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structure;

use T3IDE\LanguageServerProtocol\Utility\Deserializer;

/**
 * Edit range variant that includes ranges for insert and replace operations.
 *
 * @since 3.18.0
 */
class EditRangeWithInsertReplace extends LspBaseStructure
{
    public const PROPERTIES_DEFINITION = [
        'insert' => [
            'types' => [Range::class],
            'iterable' => false,
            'required' => true,
        ],
        'replace' => [
            'types' => [Range::class],
            'iterable' => false,
            'required' => true,
        ],
    ];

    /**
     * @var Range
     */
    public Range $insert;

    /**
     * @var Range
     */
    public Range $replace;

    /**
     * @param Range $insert
     * @param Range $replace
     */
    public function __construct(Range $insert, Range $replace)
    {
        $this->insert = $insert;
        $this->replace = $replace;
    }

    /**
     * @param array<string,mixed> $array
     */
    public static function fromArray(array $array, bool $allowUnknownKeys = false): self
    {
        return Deserializer::fromArray(self::class, $array, $allowUnknownKeys);
    }
}
