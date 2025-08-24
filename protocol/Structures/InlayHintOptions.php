<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structures;

use T3IDE\LanguageServerProtocol\Utility\Deserializer;

/**
 * Inlay hint options used during static registration.
 *
 * @since 3.17.0
 */
readonly class InlayHintOptions
{
    public const PROPERTIES_DEFINITION = ['resolveProvider' => [], 'workDoneProgress' => []];

    /**
     * The server provides support to resolve additional
     * information for an inlay hint item.
     */
    public ?bool $resolveProvider;
    public ?bool $workDoneProgress;

    /**
     * @param bool $resolveProvider the server provides support to resolve additional
     *                              information for an inlay hint item
     */
    public function __construct(?bool $resolveProvider = null, ?bool $workDoneProgress = null)
    {
        $this->resolveProvider = $resolveProvider;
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
