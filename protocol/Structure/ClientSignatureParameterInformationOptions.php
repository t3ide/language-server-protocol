<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structure;

use T3IDE\LanguageServerProtocol\Utility\Deserializer;

/**
 * @since 3.18.0
 */
class ClientSignatureParameterInformationOptions extends LspBaseStructure
{
    public const PROPERTIES_DEFINITION = ['labelOffsetSupport' => []];

    /**
     * The client supports processing label offsets instead of a
     * simple label string.
     *
     * @since 3.14.0
     *
     * @var bool|null
     */
    public ?bool $labelOffsetSupport;

    /**
     * @param bool $labelOffsetSupport the client supports processing label offsets instead of a
     *                                 simple label string
     *
     * @since 3.14.0
     */
    public function __construct(?bool $labelOffsetSupport = null)
    {
        $this->labelOffsetSupport = $labelOffsetSupport;
    }

    /**
     * @param array<string,mixed> $array
     */
    public static function fromArray(array $array, bool $allowUnknownKeys = false): self
    {
        return Deserializer::fromArray(self::class, $array, $allowUnknownKeys);
    }
}
