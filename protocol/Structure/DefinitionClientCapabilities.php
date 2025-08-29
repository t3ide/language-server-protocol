<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structure;

use T3IDE\LanguageServerProtocol\Utility\Deserializer;

/**
 * Client Capabilities for a {@link DefinitionRequest}.
 */
class DefinitionClientCapabilities extends LspBaseStructure
{
    public const PROPERTIES_DEFINITION = ['dynamicRegistration' => [], 'linkSupport' => []];

    /**
     * Whether definition supports dynamic registration.
     *
     * @var bool|null
     */
    public ?bool $dynamicRegistration;

    /**
     * The client supports additional metadata in the form of definition links.
     *
     * @since 3.14.0
     *
     * @var bool|null
     */
    public ?bool $linkSupport;

    /**
     * @param bool $dynamicRegistration whether definition supports dynamic registration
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
