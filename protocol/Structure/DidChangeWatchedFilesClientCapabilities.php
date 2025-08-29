<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structure;

use T3IDE\LanguageServerProtocol\Utility\Deserializer;

class DidChangeWatchedFilesClientCapabilities extends LspBaseStructure
{
    public const PROPERTIES_DEFINITION = ['dynamicRegistration' => [], 'relativePatternSupport' => []];

    /**
     * Did change watched files notification supports dynamic registration. Please note
     * that the current protocol doesn't support static configuration for file changes
     * from the server side.
     *
     * @var bool|null
     */
    public ?bool $dynamicRegistration;

    /**
     * Whether the client has support for {@link RelativePattern relative pattern}
     * or not.
     *
     * @since 3.17.0
     *
     * @var bool|null
     */
    public ?bool $relativePatternSupport;

    /**
     * @param bool $dynamicRegistration Did change watched files notification supports dynamic registration. Please note
     *                                  that the current protocol doesn't support static configuration for file changes
     *                                  from the server side.
     * @param bool $relativePatternSupport whether the client has support for {@link RelativePattern relative pattern}
     *                                     or not
     *
     * @since 3.17.0
     */
    public function __construct(?bool $dynamicRegistration = null, ?bool $relativePatternSupport = null)
    {
        $this->dynamicRegistration = $dynamicRegistration;
        $this->relativePatternSupport = $relativePatternSupport;
    }

    /**
     * @param array<string,mixed> $array
     */
    public static function fromArray(array $array, bool $allowUnknownKeys = false): self
    {
        return Deserializer::fromArray(self::class, $array, $allowUnknownKeys);
    }
}
