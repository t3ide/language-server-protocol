<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structures;

use T3IDE\LanguageServerProtocol\Utility\Deserializer;

/**
 * Client Capabilities for a {@link DocumentHighlightRequest}.
 */
readonly class DocumentHighlightClientCapabilities
{
    public const PROPERTIES_DEFINITION = ['dynamicRegistration' => []];

    /**
     * Whether document highlight supports dynamic registration.
     */
    public ?bool $dynamicRegistration;

    /**
     * @param bool $dynamicRegistration whether document highlight supports dynamic registration
     */
    public function __construct(?bool $dynamicRegistration = null)
    {
        $this->dynamicRegistration = $dynamicRegistration;
    }

    /**
     * @param array<string,mixed> $array
     */
    public static function fromArray(array $array, bool $allowUnknownKeys = false): self
    {
        return Deserializer::fromArray(self::class, $array, $allowUnknownKeys);
    }
}
