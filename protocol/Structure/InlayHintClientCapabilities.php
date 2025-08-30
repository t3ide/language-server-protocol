<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structure;

use T3IDE\LanguageServerProtocol\Utility\Deserializer;

/**
 * Inlay hint client capabilities.
 *
 * @since 3.17.0
 */
class InlayHintClientCapabilities extends LspBaseStructure
{
    public const PROPERTIES_DEFINITION = [
        'dynamicRegistration' => [],
        'resolveSupport' => [
            'types' => [ClientInlayHintResolveOptions::class],
            'iterable' => false,
            'required' => false,
        ],
    ];

    /**
     * Whether inlay hints support dynamic registration.
     *
     * @var bool|null
     */
    public ?bool $dynamicRegistration;

    /**
     * Indicates which properties a client can resolve lazily on an inlay
     * hint.
     *
     * @var ClientInlayHintResolveOptions|null
     */
    public ?ClientInlayHintResolveOptions $resolveSupport;

    /**
     * @param bool $dynamicRegistration whether inlay hints support dynamic registration
     * @param ClientInlayHintResolveOptions $resolveSupport indicates which properties a client can resolve lazily on an inlay
     *                                                      hint
     */
    public function __construct(?bool $dynamicRegistration = null, ?ClientInlayHintResolveOptions $resolveSupport = null)
    {
        $this->dynamicRegistration = $dynamicRegistration;
        $this->resolveSupport = $resolveSupport;
    }

    /**
     * @param array<string,mixed> $array
     */
    public static function fromArray(array $array, bool $allowUnknownKeys = false): self
    {
        return Deserializer::fromArray(self::class, $array, $allowUnknownKeys);
    }
}
