<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structure;

use T3IDE\LanguageServerProtocol\Utility\Deserializer;

class WindowClientCapabilities extends LspBaseStructure
{
    public const PROPERTIES_DEFINITION = [
        'workDoneProgress' => [],
        'showMessage' => [
            'types' => [ShowMessageRequestClientCapabilities::class],
            'iterable' => false,
            'required' => false,
        ],
        'showDocument' => [
            'types' => [ShowDocumentClientCapabilities::class],
            'iterable' => false,
            'required' => false,
        ],
    ];

    /**
     * It indicates whether the client supports server initiated
     * progress using the `window/workDoneProgress/create` request.
     *
     * The capability also controls Whether client supports handling
     * of progress notifications. If set servers are allowed to report a
     * `workDoneProgress` property in the request specific server
     * capabilities.
     *
     * @since 3.15.0
     *
     * @var bool|null
     */
    public ?bool $workDoneProgress;

    /**
     * Capabilities specific to the showMessage request.
     *
     * @since 3.16.0
     *
     * @var ShowMessageRequestClientCapabilities|null
     */
    public ?ShowMessageRequestClientCapabilities $showMessage;

    /**
     * Capabilities specific to the showDocument request.
     *
     * @since 3.16.0
     *
     * @var ShowDocumentClientCapabilities|null
     */
    public ?ShowDocumentClientCapabilities $showDocument;

    /**
     * @param bool $workDoneProgress It indicates whether the client supports server initiated
     *                               progress using the `window/workDoneProgress/create` request.
     *
     * The capability also controls Whether client supports handling
     * of progress notifications. If set servers are allowed to report a
     * `workDoneProgress` property in the request specific server
     * capabilities.
     *
     * @since 3.15.0
     *
     * @param ShowMessageRequestClientCapabilities $showMessage capabilities specific to the showMessage request
     *
     * @since 3.16.0
     *
     * @param ShowDocumentClientCapabilities $showDocument capabilities specific to the showDocument request
     *
     * @since 3.16.0
     */
    public function __construct(
        ?bool $workDoneProgress = null,
        ?ShowMessageRequestClientCapabilities $showMessage = null,
        ?ShowDocumentClientCapabilities $showDocument = null,
    ) {
        $this->workDoneProgress = $workDoneProgress;
        $this->showMessage = $showMessage;
        $this->showDocument = $showDocument;
    }

    /**
     * @param array<string,mixed> $array
     */
    public static function fromArray(array $array, bool $allowUnknownKeys = false): self
    {
        return Deserializer::fromArray(self::class, $array, $allowUnknownKeys);
    }
}
