<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structure;

use T3IDE\LanguageServerProtocol\Utility\Deserializer;

/**
 * A document filter where `language` is required field.
 *
 * @since 3.18.0
 */
class TextDocumentFilterLanguage extends LspBaseStructure
{
    public const PROPERTIES_DEFINITION = ['language' => ['required' => true], 'scheme' => []];

    /**
     * A language id, like `typescript`.
     *
     * @var string
     */
    public string $language;

    /**
     * A Uri {@link Uri.scheme scheme}, like `file` or `untitled`.
     *
     * @var string|null
     */
    public ?string $scheme;

    /**
     * @param string $language a language id, like `typescript`
     * @param string $scheme A Uri {@link Uri.scheme scheme}, like `file` or `untitled`.
     */
    public function __construct(string $language, ?string $scheme = null)
    {
        $this->language = $language;
        $this->scheme = $scheme;
    }

    /**
     * @param array<string,mixed> $array
     */
    public static function fromArray(array $array, bool $allowUnknownKeys = false): self
    {
        return Deserializer::fromArray(self::class, $array, $allowUnknownKeys);
    }
}
