<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structure;

use T3IDE\LanguageServerProtocol\Utility\Deserializer;

/**
 * A special text edit to provide an insert and a replace operation.
 *
 * @since 3.16.0
 */
class InsertReplaceEdit extends LspBaseStructure
{
    public const PROPERTIES_DEFINITION = [
        'newText' => ['required' => true],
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
     * The string to be inserted.
     *
     * @var string
     */
    public string $newText;

    /**
     * The range if the insert is requested.
     *
     * @var Range
     */
    public Range $insert;

    /**
     * The range if the replace is requested.
     *
     * @var Range
     */
    public Range $replace;

    /**
     * @param string $newText the string to be inserted
     * @param Range $insert The range if the insert is requested
     * @param Range $replace the range if the replace is requested
     */
    public function __construct(string $newText, Range $insert, Range $replace)
    {
        $this->newText = $newText;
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
