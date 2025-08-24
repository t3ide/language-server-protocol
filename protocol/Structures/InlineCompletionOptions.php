<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structures;

use T3IDE\LanguageServerProtocol\Utility\Deserializer;

/**
 * Inline completion options used during static registration.
 *
 * @since 3.18.0
 *
 * @proposed
 */
readonly class InlineCompletionOptions
{
    public const PROPERTIES_DEFINITION = ['workDoneProgress' => []];

    public ?bool $workDoneProgress;

    public function __construct(?bool $workDoneProgress = null)
    {
        $this->workDoneProgress = $workDoneProgress;
    }

    /**
     * @param array<string,mixed> $array
     */
    public static function fromArray(array $array, bool $allowUnknownKeys = false): self
    {
        return Deserializer::fromArray(self::class, $array, $allowUnknownKeys);
    }
}
