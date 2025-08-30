<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structure;

use T3IDE\LanguageServerProtocol\Utility\Deserializer;

/**
 * Provide inline value through a variable lookup.
 * If only a range is specified, the variable name will be extracted from the underlying document.
 * An optional variable name can be used to override the extracted name.
 *
 * @since 3.17.0
 */
class InlineValueVariableLookup extends LspBaseStructure
{
    public const PROPERTIES_DEFINITION = [
        'range' => [
            'types' => [Range::class],
            'iterable' => false,
            'required' => true,
        ],
        'caseSensitiveLookup' => ['required' => true],
        'variableName' => [],
    ];

    /**
     * The document range for which the inline value applies.
     * The range is used to extract the variable name from the underlying document.
     *
     * @var Range
     */
    public Range $range;

    /**
     * How to perform the lookup.
     *
     * @var bool
     */
    public bool $caseSensitiveLookup;

    /**
     * If specified the name of the variable to look up.
     *
     * @var string|null
     */
    public ?string $variableName;

    /**
     * @param Range $range The document range for which the inline value applies.
     *                     The range is used to extract the variable name from the underlying document.
     * @param bool $caseSensitiveLookup how to perform the lookup
     * @param string $variableName if specified the name of the variable to look up
     */
    public function __construct(Range $range, bool $caseSensitiveLookup, ?string $variableName = null)
    {
        $this->range = $range;
        $this->caseSensitiveLookup = $caseSensitiveLookup;
        $this->variableName = $variableName;
    }

    /**
     * @param array<string,mixed> $array
     */
    public static function fromArray(array $array, bool $allowUnknownKeys = false): self
    {
        return Deserializer::fromArray(self::class, $array, $allowUnknownKeys);
    }
}
