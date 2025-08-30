<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structure;

use T3IDE\LanguageServerProtocol\Enumeration\MessageType;
use T3IDE\LanguageServerProtocol\Utility\Deserializer;

class ShowMessageRequestParams extends LspBaseStructure
{
    public const PROPERTIES_DEFINITION = [
        'type' => [
            'enum' => MessageType::class,
            'iterable' => false,
            'required' => true,
        ],
        'message' => ['required' => true],
        'actions' => [
            'types' => [MessageActionItem::class],
            'iterable' => true,
            'required' => false,
        ],
    ];

    /**
     * The message type. See {@link MessageType}.
     *
     * @var MessageType
     */
    public MessageType $type;

    /**
     * The actual message.
     *
     * @var string
     */
    public string $message;

    /**
     * The message action items to present.
     *
     * @var list<MessageActionItem>|null
     */
    public ?array $actions;

    /**
     * @param MessageType $type The message type. See {@link MessageType}
     * @param string $message the actual message
     * @param list<MessageActionItem> $actions the message action items to present
     */
    public function __construct(
        MessageType $type,
        string $message,
        ?array $actions = null,
    ) {
        $this->type = $type;
        $this->message = $message;
        $this->actions = $actions;
    }

    /**
     * @param array<string,mixed> $array
     */
    public static function fromArray(array $array, bool $allowUnknownKeys = false): self
    {
        return Deserializer::fromArray(self::class, $array, $allowUnknownKeys);
    }
}
