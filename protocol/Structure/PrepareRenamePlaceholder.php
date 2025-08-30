<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structure;

use T3IDE\LanguageServerProtocol\Utility\Deserializer;

/**
 * @since 3.18.0
 */
class PrepareRenamePlaceholder extends LspBaseStructure
{
    public const PROPERTIES_DEFINITION = [
        'range' => [
            'types' => [Range::class],
            'iterable' => false,
            'required' => true,
        ],
        'placeholder' => ['required' => true],
    ];

    /**
     * @var Range
     */
    public Range $range;

    /**
     * @var string
     */
    public string $placeholder;

    /**
     * @param Range $range
     * @param string $placeholder
     */
    public function __construct(Range $range, string $placeholder)
    {
        $this->range = $range;
        $this->placeholder = $placeholder;
    }

    /**
     * @param array<string,mixed> $array
     */
    public static function fromArray(array $array, bool $allowUnknownKeys = false): self
    {
        return Deserializer::fromArray(self::class, $array, $allowUnknownKeys);
    }
}
