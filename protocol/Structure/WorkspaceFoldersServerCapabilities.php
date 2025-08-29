<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structure;

use T3IDE\LanguageServerProtocol\Utility\Deserializer;

class WorkspaceFoldersServerCapabilities extends LspBaseStructure
{
    public const PROPERTIES_DEFINITION = ['supported' => [], 'changeNotifications' => []];

    /**
     * The server has support for workspace folders.
     *
     * @var bool|null
     */
    public ?bool $supported;

    /**
     * Whether the server wants to receive workspace folder
     * change notifications.
     *
     * If a string is provided the string is treated as an ID
     * under which the notification is registered on the client
     * side. The ID can be used to unregister for these events
     * using the `client/unregisterCapability` request.
     *
     * @var bool|string|null
     */
    public string|bool|null $changeNotifications;

    /**
     * @param bool $supported The server has support for workspace folders
     * @param bool|string $changeNotifications Whether the server wants to receive workspace folder
     *                                         change notifications.
     *
     * If a string is provided the string is treated as an ID
     * under which the notification is registered on the client
     * side. The ID can be used to unregister for these events
     * using the `client/unregisterCapability` request.
     */
    public function __construct(?bool $supported = null, string|bool|null $changeNotifications = null)
    {
        $this->supported = $supported;
        $this->changeNotifications = $changeNotifications;
    }

    /**
     * @param array<string,mixed> $array
     */
    public static function fromArray(array $array, bool $allowUnknownKeys = false): self
    {
        return Deserializer::fromArray(self::class, $array, $allowUnknownKeys);
    }
}
