<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structure;

use T3IDE\LanguageServerProtocol\Utility\Deserializer;

/**
 * Registration options for a {@link WorkspaceSymbolRequest}.
 */
class WorkspaceSymbolRegistrationOptions extends WorkspaceSymbolOptions
{
    public const PROPERTIES_DEFINITION = ['resolveProvider' => [], 'workDoneProgress' => []];

    /**
     * The server provides support to resolve additional
     * information for a workspace symbol.
     *
     * @since 3.17.0
     *
     * @var bool|null
     */
    public ?bool $resolveProvider;

    /**
     * @var bool|null
     */
    public ?bool $workDoneProgress;

    /**
     * @param bool $resolveProvider the server provides support to resolve additional
     *                              information for a workspace symbol
     *
     * @since 3.17.0
     *
     * @param bool $workDoneProgress
     */
    public function __construct(?bool $resolveProvider = null, ?bool $workDoneProgress = null)
    {
        $this->resolveProvider = $resolveProvider;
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
