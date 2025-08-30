<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structure;

use T3IDE\LanguageServerProtocol\Utility\Deserializer;

/**
 * Provide an inline value through an expression evaluation.
 * If only a range is specified, the expression will be extracted from the underlying document.
 * An optional expression can be used to override the extracted expression.
 *
 * @since 3.17.0
 */
class InlineValueEvaluatableExpression extends LspBaseStructure
{
    public const PROPERTIES_DEFINITION = [
        'range' => [
            'types' => [Range::class],
            'iterable' => false,
            'required' => true,
        ],
        'expression' => [],
    ];

    /**
     * The document range for which the inline value applies.
     * The range is used to extract the evaluatable expression from the underlying document.
     *
     * @var Range
     */
    public Range $range;

    /**
     * If specified the expression overrides the extracted expression.
     *
     * @var string|null
     */
    public ?string $expression;

    /**
     * @param Range $range The document range for which the inline value applies.
     *                     The range is used to extract the evaluatable expression from the underlying document.
     * @param string $expression if specified the expression overrides the extracted expression
     */
    public function __construct(Range $range, ?string $expression = null)
    {
        $this->range = $range;
        $this->expression = $expression;
    }

    /**
     * @param array<string,mixed> $array
     */
    public static function fromArray(array $array, bool $allowUnknownKeys = false): self
    {
        return Deserializer::fromArray(self::class, $array, $allowUnknownKeys);
    }
}
