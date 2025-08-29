<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structure;

use T3IDE\LanguageServerProtocol\Utility\Deserializer;

/**
 * @since 3.14.0
 */
class DeclarationClientCapabilities extends LspBaseStructure
{
    public const PROPERTIES_DEFINITION = ['dynamicRegistration' => [], 'linkSupport' => []];

    /**
     * Whether declaration supports dynamic registration. If this is set to `true`
     * the client supports the new `DeclarationRegistrationOptions` return value
     * for the corresponding server capability as well.
     *
     * @var bool|null
     */
    public ?bool $dynamicRegistration;

    /**
     * The client supports additional metadata in the form of declaration links.
     *
     * @var bool|null
     */
    public ?bool $linkSupport;

    /**
     * @param bool $dynamicRegistration Whether declaration supports dynamic registration. If this is set to `true`
     *                                  the client supports the new `DeclarationRegistrationOptions` return value
     *                                  for the corresponding server capability as well.
     * @param bool $linkSupport the client supports additional metadata in the form of declaration links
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
