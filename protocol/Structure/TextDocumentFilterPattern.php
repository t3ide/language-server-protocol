<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structure;

use T3IDE\LanguageServerProtocol\Utility\Deserializer;

/**
 * A document filter where `pattern` is required field.
 *
 * @since 3.18.0
 */
class TextDocumentFilterPattern extends LspBaseStructure
{
    public const PROPERTIES_DEFINITION = [
        'pattern' => [
            'types' => [RelativePattern::class],
            'iterable' => false,
            'required' => true,
        ],
        'language' => [],
        'scheme' => [],
    ];

    /**
     * A glob pattern, like **​/*.{ts,js}. See TextDocumentFilter for examples.
     *
     * @since 3.18.0 - support for relative patterns. Whether clients support
     * relative patterns depends on the client capability
     * `textDocuments.filters.relativePatternSupport`.
     *
     * @var RelativePattern|string
     */
    public string|RelativePattern $pattern;

    /**
     * A language id, like `typescript`.
     *
     * @var string|null
     */
    public ?string $language;

    /**
     * A Uri {@link Uri.scheme scheme}, like `file` or `untitled`.
     *
     * @var string|null
     */
    public ?string $scheme;

    /**
     * @param RelativePattern|string $pattern A glob pattern, like **​/*.{ts,js}. See TextDocumentFilter for examples.
     *
     * @since 3.18.0 - support for relative patterns. Whether clients support
     * relative patterns depends on the client capability
     * `textDocuments.filters.relativePatternSupport`.
     *
     * @param string $language a language id, like `typescript`
     * @param string $scheme A Uri {@link Uri.scheme scheme}, like `file` or `untitled`.
     */
    public function __construct(string|RelativePattern $pattern, ?string $language = null, ?string $scheme = null)
    {
        $this->pattern = $pattern;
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
