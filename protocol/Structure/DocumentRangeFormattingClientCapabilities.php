<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structure;

use T3IDE\LanguageServerProtocol\Utility\Deserializer;

/**
 * Client capabilities of a {@link DocumentRangeFormattingRequest}.
 */
class DocumentRangeFormattingClientCapabilities extends LspBaseStructure
{
    public const PROPERTIES_DEFINITION = ['dynamicRegistration' => [], 'rangesSupport' => []];

    /**
     * Whether range formatting supports dynamic registration.
     *
     * @var bool|null
     */
    public ?bool $dynamicRegistration;

    /**
     * Whether the client supports formatting multiple ranges at once.
     *
     * @since 3.18.0
     *
     * @proposed
     *
     * @todo is proposed and may be changed
     *
     * @var bool|null
     */
    public ?bool $rangesSupport;

    /**
     * @param bool $dynamicRegistration whether range formatting supports dynamic registration
     * @param bool $rangesSupport whether the client supports formatting multiple ranges at once
     *
     * @since 3.18.0
     *
     * @proposed
     */
    public function __construct(?bool $dynamicRegistration = null, ?bool $rangesSupport = null)
    {
        $this->dynamicRegistration = $dynamicRegistration;
        $this->rangesSupport = $rangesSupport;
    }

    /**
     * @param array<string,mixed> $array
     */
    public static function fromArray(array $array, bool $allowUnknownKeys = false): self
    {
        return Deserializer::fromArray(self::class, $array, $allowUnknownKeys);
    }
}
