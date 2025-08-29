<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structure;

use T3IDE\LanguageServerProtocol\Utility\Deserializer;

/**
 * Provider options for a {@link DocumentSymbolRequest}.
 */
class DocumentSymbolOptions extends LspBaseStructure
{
    public const PROPERTIES_DEFINITION = ['label' => [], 'workDoneProgress' => []];

    /**
     * A human-readable string that is shown when multiple outlines trees
     * are shown for the same document.
     *
     * @since 3.16.0
     *
     * @var string|null
     */
    public ?string $label;

    /**
     * @var bool|null
     */
    public ?bool $workDoneProgress;

    /**
     * @param string $label a human-readable string that is shown when multiple outlines trees
     *                      are shown for the same document
     *
     * @since 3.16.0
     *
     * @param bool $workDoneProgress
     */
    public function __construct(?string $label = null, ?bool $workDoneProgress = null)
    {
        $this->label = $label;
        $this->workDoneProgress = $workDoneProgress;
    }

    /**
     * @param array<string,mixed> $array
     */
    public static function fromArray(array $array, bool $allowUnknownKeys = false): self
    {
        return Deserializer::fromArray(self::class, $array, $allowUnknownKeys);
    }
}
