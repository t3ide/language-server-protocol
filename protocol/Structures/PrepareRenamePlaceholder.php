<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structures;

use T3IDE\LanguageServerProtocol\Utility\Deserializer;

/**
 * @since 3.18.0
 */
readonly class PrepareRenamePlaceholder
{
    public const PROPERTIES_DEFINITION = [
        'range' => ['types' => [Range::class], 'iterable' => false],
        'placeholder' => [],
    ];

    public Range $range;
    public string $placeholder;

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
