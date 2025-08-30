<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structure;

use T3IDE\LanguageServerProtocol\Utility\Deserializer;

/**
 * Capabilities specific to the notebook document support.
 *
 * @since 3.17.0
 */
class NotebookDocumentClientCapabilities extends LspBaseStructure
{
    public const PROPERTIES_DEFINITION = [
        'synchronization' => [
            'types' => [NotebookDocumentSyncClientCapabilities::class],
            'iterable' => false,
            'required' => true,
        ],
    ];

    /**
     * Capabilities specific to notebook document synchronization.
     *
     * @since 3.17.0
     *
     * @var NotebookDocumentSyncClientCapabilities
     */
    public NotebookDocumentSyncClientCapabilities $synchronization;

    /**
     * @param NotebookDocumentSyncClientCapabilities $synchronization Capabilities specific to notebook document synchronization
     *
     * @since 3.17.0
     */
    public function __construct(NotebookDocumentSyncClientCapabilities $synchronization)
    {
        $this->synchronization = $synchronization;
    }

    /**
     * @param array<string,mixed> $array
     */
    public static function fromArray(array $array, bool $allowUnknownKeys = false): self
    {
        return Deserializer::fromArray(self::class, $array, $allowUnknownKeys);
    }
}
