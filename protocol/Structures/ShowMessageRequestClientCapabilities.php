<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structures;

use T3IDE\LanguageServerProtocol\Utility\Deserializer;

/**
 * Show message request client capabilities.
 */
readonly class ShowMessageRequestClientCapabilities
{
    public const PROPERTIES_DEFINITION = [
        'messageActionItem' => [
            'types' => [ClientShowMessageActionItemOptions::class],
            'iterable' => false,
        ],
    ];

    /**
     * Capabilities specific to the `MessageActionItem` type.
     */
    public ?ClientShowMessageActionItemOptions $messageActionItem;

    /**
     * @param ClientShowMessageActionItemOptions $messageActionItem capabilities specific to the `MessageActionItem` type
     */
    public function __construct(?ClientShowMessageActionItemOptions $messageActionItem = null)
    {
        $this->messageActionItem = $messageActionItem;
    }

    /**
     * @param array<string,mixed> $array
     */
    public static function fromArray(array $array, bool $allowUnknownKeys = false): self
    {
        return Deserializer::fromArray(self::class, $array, $allowUnknownKeys);
    }
}
