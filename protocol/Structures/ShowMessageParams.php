<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structures;

use T3IDE\LanguageServerProtocol\Enumerations\MessageType;
use T3IDE\LanguageServerProtocol\Utility\Deserializer;

/**
 * The parameters of a notification message.
 */
readonly class ShowMessageParams
{
    public const PROPERTIES_DEFINITION = [
        'type' => ['enum' => MessageType::class, 'iterable' => false],
        'message' => [],
    ];

    /**
     * The message type. See {@link MessageType}.
     */
    public MessageType $type;

    /**
     * The actual message.
     */
    public string $message;

    /**
     * @param MessageType $type The message type. See {@link MessageType}
     * @param string $message the actual message
     */
    public function __construct(MessageType $type, string $message)
    {
        $this->type = $type;
        $this->message = $message;
    }

    /**
     * @param array<string,mixed> $array
     */
    public static function fromArray(array $array, bool $allowUnknownKeys = false): self
    {
        return Deserializer::fromArray(self::class, $array, $allowUnknownKeys);
    }
}
