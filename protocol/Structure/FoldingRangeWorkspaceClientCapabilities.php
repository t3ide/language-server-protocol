<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structure;

use T3IDE\LanguageServerProtocol\Utility\Deserializer;

/**
 * Client workspace capabilities specific to folding ranges.
 *
 * @since 3.18.0
 *
 * @proposed
 *
 * @todo is proposed and may be changed
 */
class FoldingRangeWorkspaceClientCapabilities extends LspBaseStructure
{
    public const PROPERTIES_DEFINITION = ['refreshSupport' => []];

    /**
     * Whether the client implementation supports a refresh request sent from the
     * server to the client.
     *
     * Note that this event is global and will force the client to refresh all
     * folding ranges currently shown. It should be used with absolute care and is
     * useful for situation where a server for example detects a project wide
     * change that requires such a calculation.
     *
     * @since 3.18.0
     *
     * @proposed
     *
     * @todo is proposed and may be changed
     *
     * @var bool|null
     */
    public ?bool $refreshSupport;

    /**
     * @param bool $refreshSupport Whether the client implementation supports a refresh request sent from the
     *                             server to the client.
     *
     * Note that this event is global and will force the client to refresh all
     * folding ranges currently shown. It should be used with absolute care and is
     * useful for situation where a server for example detects a project wide
     * change that requires such a calculation.
     *
     * @since 3.18.0
     *
     * @proposed
     */
    public function __construct(?bool $refreshSupport = null)
    {
        $this->refreshSupport = $refreshSupport;
    }

    /**
     * @param array<string,mixed> $array
     */
    public static function fromArray(array $array, bool $allowUnknownKeys = false): self
    {
        return Deserializer::fromArray(self::class, $array, $allowUnknownKeys);
    }
}
