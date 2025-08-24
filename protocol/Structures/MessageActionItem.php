<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structures;

use T3IDE\LanguageServerProtocol\Utility\Deserializer;

readonly class MessageActionItem
{
    public const PROPERTIES_DEFINITION = ['title' => []];

    /**
     * A short title like 'Retry', 'Open Log' etc.
     */
    public string $title;

    /**
     * @param string $title a short title like 'Retry', 'Open Log' etc
     */
    public function __construct(string $title)
    {
        $this->title = $title;
    }

    /**
     * @param array<string,mixed> $array
     */
    public static function fromArray(array $array, bool $allowUnknownKeys = false): self
    {
        return Deserializer::fromArray(self::class, $array, $allowUnknownKeys);
    }
}
