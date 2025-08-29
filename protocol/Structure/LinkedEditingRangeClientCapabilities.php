<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structure;

use T3IDE\LanguageServerProtocol\Utility\Deserializer;

/**
 * Client capabilities for the linked editing range request.
 *
 * @since 3.16.0
 */
class LinkedEditingRangeClientCapabilities extends LspBaseStructure
{
    public const PROPERTIES_DEFINITION = ['dynamicRegistration' => []];

    /**
     * Whether implementation supports dynamic registration. If this is set to `true`
     * the client supports the new `(TextDocumentRegistrationOptions & StaticRegistrationOptions)`
     * return value for the corresponding server capability as well.
     *
     * @var bool|null
     */
    public ?bool $dynamicRegistration;

    /**
     * @param bool $dynamicRegistration Whether implementation supports dynamic registration. If this is set to `true`
     *                                  the client supports the new `(TextDocumentRegistrationOptions & StaticRegistrationOptions)`
     *                                  return value for the corresponding server capability as well.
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
