<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structure;

use T3IDE\LanguageServerProtocol\Utility\Deserializer;

class TextDocumentSyncClientCapabilities extends LspBaseStructure
{
    public const PROPERTIES_DEFINITION = [
        'dynamicRegistration' => [],
        'willSave' => [],
        'willSaveWaitUntil' => [],
        'didSave' => [],
    ];

    /**
     * Whether text document synchronization supports dynamic registration.
     *
     * @var bool|null
     */
    public ?bool $dynamicRegistration;

    /**
     * The client supports sending will save notifications.
     *
     * @var bool|null
     */
    public ?bool $willSave;

    /**
     * The client supports sending a will save request and
     * waits for a response providing text edits which will
     * be applied to the document before it is saved.
     *
     * @var bool|null
     */
    public ?bool $willSaveWaitUntil;

    /**
     * The client supports did save notifications.
     *
     * @var bool|null
     */
    public ?bool $didSave;

    /**
     * @param bool $dynamicRegistration whether text document synchronization supports dynamic registration
     * @param bool $willSave the client supports sending will save notifications
     * @param bool $willSaveWaitUntil the client supports sending a will save request and
     *                                waits for a response providing text edits which will
     *                                be applied to the document before it is saved
     * @param bool $didSave the client supports did save notifications
     */
    public function __construct(
        ?bool $dynamicRegistration = null,
        ?bool $willSave = null,
        ?bool $willSaveWaitUntil = null,
        ?bool $didSave = null,
    ) {
        $this->dynamicRegistration = $dynamicRegistration;
        $this->willSave = $willSave;
        $this->willSaveWaitUntil = $willSaveWaitUntil;
        $this->didSave = $didSave;
    }

    /**
     * @param array<string,mixed> $array
     */
    public static function fromArray(array $array, bool $allowUnknownKeys = false): self
    {
        return Deserializer::fromArray(self::class, $array, $allowUnknownKeys);
    }
}
