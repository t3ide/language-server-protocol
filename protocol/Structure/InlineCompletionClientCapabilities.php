<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structure;

use T3IDE\LanguageServerProtocol\Utility\Deserializer;

/**
 * Client capabilities specific to inline completions.
 *
 * @since 3.18.0
 *
 * @proposed
 *
 * @todo is proposed and may be changed
 */
class InlineCompletionClientCapabilities extends LspBaseStructure
{
    public const PROPERTIES_DEFINITION = ['dynamicRegistration' => []];

    /**
     * Whether implementation supports dynamic registration for inline completion providers.
     *
     * @var bool|null
     */
    public ?bool $dynamicRegistration;

    /**
     * @param bool $dynamicRegistration whether implementation supports dynamic registration for inline completion providers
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
