<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structure;

use T3IDE\LanguageServerProtocol\Utility\Deserializer;

/**
 * A notebook document filter where `scheme` is required field.
 *
 * @since 3.18.0
 */
class NotebookDocumentFilterScheme extends LspBaseStructure
{
    public const PROPERTIES_DEFINITION = [
        'scheme' => ['required' => true],
        'notebookType' => [],
        'pattern' => [
            'types' => [RelativePattern::class],
            'iterable' => false,
            'required' => false,
        ],
    ];

    /**
     * A Uri {@link Uri.scheme scheme}, like `file` or `untitled`.
     *
     * @var string
     */
    public string $scheme;

    /**
     * The type of the enclosing notebook.
     *
     * @var string|null
     */
    public ?string $notebookType;

    /**
     * A glob pattern.
     *
     * @var RelativePattern|string|null
     */
    public string|RelativePattern|null $pattern;

    /**
     * @param string $scheme A Uri {@link Uri.scheme scheme}, like `file` or `untitled`.
     * @param string $notebookType the type of the enclosing notebook
     * @param RelativePattern|string $pattern a glob pattern
     */
    public function __construct(
        string $scheme,
        ?string $notebookType = null,
        string|RelativePattern|null $pattern = null,
    ) {
        $this->scheme = $scheme;
        $this->notebookType = $notebookType;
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
