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
class ClientShowMessageActionItemOptions extends LspBaseStructure
{
    public const PROPERTIES_DEFINITION = ['additionalPropertiesSupport' => []];

    /**
     * Whether the client supports additional attributes which
     * are preserved and send back to the server in the
     * request's response.
     *
     * @var bool|null
     */
    public ?bool $additionalPropertiesSupport;

    /**
     * @param bool $additionalPropertiesSupport whether the client supports additional attributes which
     *                                          are preserved and send back to the server in the
     *                                          request's response
     */
    public function __construct(?bool $additionalPropertiesSupport = null)
    {
        $this->additionalPropertiesSupport = $additionalPropertiesSupport;
    }

    /**
     * @param array<string,mixed> $array
     */
    public static function fromArray(array $array, bool $allowUnknownKeys = false): self
    {
        return Deserializer::fromArray(self::class, $array, $allowUnknownKeys);
    }
}
