<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structures;

use T3IDE\LanguageServerProtocol\Utility\Deserializer;

/**
 * @since 3.6.0
 */
readonly class ImplementationClientCapabilities
{
    public const PROPERTIES_DEFINITION = ['dynamicRegistration' => [], 'linkSupport' => []];

    /**
     * Whether implementation supports dynamic registration. If this is set to `true`
     * the client supports the new `ImplementationRegistrationOptions` return value
     * for the corresponding server capability as well.
     */
    public ?bool $dynamicRegistration;

    /**
     * The client supports additional metadata in the form of definition links.
     *
     * @since 3.14.0
     */
    public ?bool $linkSupport;

    /**
     * @param bool $dynamicRegistration Whether implementation supports dynamic registration. If this is set to `true`
     *                                  the client supports the new `ImplementationRegistrationOptions` return value
     *                                  for the corresponding server capability as well.
     * @param bool $linkSupport the client supports additional metadata in the form of definition links
     *
     * @since 3.14.0
     */
    public function __construct(?bool $dynamicRegistration = null, ?bool $linkSupport = null)
    {
        $this->dynamicRegistration = $dynamicRegistration;
        $this->linkSupport = $linkSupport;
    }

    /**
     * @param array<string,mixed> $array
     */
    public static function fromArray(array $array, bool $allowUnknownKeys = false): self
    {
        return Deserializer::fromArray(self::class, $array, $allowUnknownKeys);
    }
}
