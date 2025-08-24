<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structures;

use T3IDE\LanguageServerProtocol\Utility\Deserializer;

/**
 * @since 3.18.0
 * @deprecated use MarkupContent instead
 * @deprecated
 */
readonly class MarkedStringWithLanguage
{
    public const PROPERTIES_DEFINITION = ['language' => [], 'value' => []];

    public string $language;
    public string $value;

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
