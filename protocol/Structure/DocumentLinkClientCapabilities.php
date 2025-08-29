<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structure;

use T3IDE\LanguageServerProtocol\Utility\Deserializer;

/**
 * The client capabilities of a {@link DocumentLinkRequest}.
 */
class DocumentLinkClientCapabilities extends LspBaseStructure
{
    public const PROPERTIES_DEFINITION = ['dynamicRegistration' => [], 'tooltipSupport' => []];

    /**
     * Whether document link supports dynamic registration.
     *
     * @var bool|null
     */
    public ?bool $dynamicRegistration;

    /**
     * Whether the client supports the `tooltip` property on `DocumentLink`.
     *
     * @since 3.15.0
     *
     * @var bool|null
     */
    public ?bool $tooltipSupport;

    /**
     * @param bool $dynamicRegistration whether document link supports dynamic registration
     * @param bool $tooltipSupport whether the client supports the `tooltip` property on `DocumentLink`
     *
     * @since 3.15.0
     */
    public function __construct(?bool $dynamicRegistration = null, ?bool $tooltipSupport = null)
    {
        $this->dynamicRegistration = $dynamicRegistration;
        $this->tooltipSupport = $tooltipSupport;
    }

    /**
     * @param array<string,mixed> $array
     */
    public static function fromArray(array $array, bool $allowUnknownKeys = false): self
    {
        return Deserializer::fromArray(self::class, $array, $allowUnknownKeys);
    }
}
