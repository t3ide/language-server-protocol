<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structure;

use T3IDE\LanguageServerProtocol\Utility\Deserializer;

/**
 * Show message request client capabilities.
 */
class ShowMessageRequestClientCapabilities extends LspBaseStructure
{
    public const PROPERTIES_DEFINITION = [
        'messageActionItem' => [
            'types' => [ClientShowMessageActionItemOptions::class],
            'iterable' => false,
            'required' => false,
        ],
    ];

    /**
     * Capabilities specific to the `MessageActionItem` type.
     *
     * @var ClientShowMessageActionItemOptions|null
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
