<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structure;

use T3IDE\LanguageServerProtocol\Utility\Deserializer;

/**
 * @since 3.18.0
 * @deprecated use MarkupContent instead
 * @deprecated
 */
class MarkedStringWithLanguage extends LspBaseStructure
{
    public const PROPERTIES_DEFINITION = ['language' => ['required' => true], 'value' => ['required' => true]];

    /**
     * @var string
     */
    public string $language;

    /**
     * @var string
     */
    public string $value;

    /**
     * @param string $language
     * @param string $value
     */
    public function __construct(string $language, string $value)
    {
        $this->language = $language;
        $this->value = $value;
    }

    /**
     * @param array<string,mixed> $array
     */
    public static function fromArray(array $array, bool $allowUnknownKeys = false): self
    {
        return Deserializer::fromArray(self::class, $array, $allowUnknownKeys);
    }
}
