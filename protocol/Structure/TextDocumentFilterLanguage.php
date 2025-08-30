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
    public const PROPERTIES_DEFINITION = [
        'language' => ['required' => true],
        'scheme' => [],
        'pattern' => [
            'types' => [RelativePattern::class],
            'iterable' => false,
            'required' => false,
        ],
    ];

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
     * A glob pattern, like **​/*.{ts,js}. See TextDocumentFilter for examples.
     *
     * @since 3.18.0 - support for relative patterns. Whether clients support
     * relative patterns depends on the client capability
     * `textDocuments.filters.relativePatternSupport`.
     *
     * @var RelativePattern|string|null
     */
    public string|RelativePattern|null $pattern;

    /**
     * @param string $language a language id, like `typescript`
     * @param string $scheme A Uri {@link Uri.scheme scheme}, like `file` or `untitled`.
     * @param RelativePattern|string $pattern A glob pattern, like **​/*.{ts,js}. See TextDocumentFilter for examples.
     *
     * @since 3.18.0 - support for relative patterns. Whether clients support
     * relative patterns depends on the client capability
     * `textDocuments.filters.relativePatternSupport`.
     */
    public function __construct(string $language, ?string $scheme = null, string|RelativePattern|null $pattern = null)
    {
        $this->language = $language;
        $this->scheme = $scheme;
        $this->pattern = $pattern;
    }

    /**
     * @param array<string,mixed> $array
     */
    public static function fromArray(array $array, bool $allowUnknownKeys = false): self
    {
        return Deserializer::fromArray(self::class, $array, $allowUnknownKeys);
    }
}
