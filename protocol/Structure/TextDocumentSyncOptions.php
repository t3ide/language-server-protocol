<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structure;

use T3IDE\LanguageServerProtocol\Enumeration\TextDocumentSyncKind;
use T3IDE\LanguageServerProtocol\Utility\Deserializer;

class TextDocumentSyncOptions extends LspBaseStructure
{
    public const PROPERTIES_DEFINITION = [
        'openClose' => [],
        'change' => [
            'enum' => TextDocumentSyncKind::class,
            'iterable' => false,
            'required' => false,
        ],
        'willSave' => [],
        'willSaveWaitUntil' => [],
        'save' => [
            'types' => [SaveOptions::class],
            'iterable' => false,
            'required' => false,
        ],
    ];

    /**
     * Open and close notifications are sent to the server. If omitted open close notification should not
     * be sent.
     *
     * @var bool|null
     */
    public ?bool $openClose;

    /**
     * Change notifications are sent to the server. See TextDocumentSyncKind.None, TextDocumentSyncKind.Full
     * and TextDocumentSyncKind.Incremental. If omitted it defaults to TextDocumentSyncKind.None.
     *
     * @var TextDocumentSyncKind|null
     */
    public ?TextDocumentSyncKind $change;

    /**
     * If present will save notifications are sent to the server. If omitted the notification should not be
     * sent.
     *
     * @var bool|null
     */
    public ?bool $willSave;

    /**
     * If present will save wait until requests are sent to the server. If omitted the request should not be
     * sent.
     *
     * @var bool|null
     */
    public ?bool $willSaveWaitUntil;

    /**
     * If present save notifications are sent to the server. If omitted the notification should not be
     * sent.
     *
     * @var bool|SaveOptions|null
     */
    public bool|SaveOptions|null $save;

    /**
     * @param bool $openClose Open and close notifications are sent to the server. If omitted open close notification should not
     *                        be sent.
     * @param TextDocumentSyncKind $change Change notifications are sent to the server. See TextDocumentSyncKind.None, TextDocumentSyncKind.Full
     *                                     and TextDocumentSyncKind.Incremental. If omitted it defaults to TextDocumentSyncKind.None.
     * @param bool $willSave If present will save notifications are sent to the server. If omitted the notification should not be
     *                       sent.
     * @param bool $willSaveWaitUntil If present will save wait until requests are sent to the server. If omitted the request should not be
     *                                sent.
     * @param bool|SaveOptions $save If present save notifications are sent to the server. If omitted the notification should not be
     *                               sent.
     */
    public function __construct(
        ?bool $openClose = null,
        ?TextDocumentSyncKind $change = null,
        ?bool $willSave = null,
        ?bool $willSaveWaitUntil = null,
        bool|SaveOptions|null $save = null,
    ) {
        $this->openClose = $openClose;
        $this->change = $change;
        $this->willSave = $willSave;
        $this->willSaveWaitUntil = $willSaveWaitUntil;
        $this->save = $save;
    }

    /**
     * @param array<string,mixed> $array
     */
    public static function fromArray(array $array, bool $allowUnknownKeys = false): self
    {
        return Deserializer::fromArray(self::class, $array, $allowUnknownKeys);
    }
}
