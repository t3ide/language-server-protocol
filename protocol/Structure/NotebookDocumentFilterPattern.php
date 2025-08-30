<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structure;

use T3IDE\LanguageServerProtocol\Utility\Deserializer;

/**
 * A notebook document filter where `pattern` is required field.
 *
 * @since 3.18.0
 */
class NotebookDocumentFilterPattern extends LspBaseStructure
{
    public const PROPERTIES_DEFINITION = [
        'pattern' => [
            'types' => [RelativePattern::class],
            'iterable' => false,
            'required' => true,
        ],
        'notebookType' => [],
        'scheme' => [],
    ];

    /**
     * A glob pattern.
     *
     * @var RelativePattern|string
     */
    public string|RelativePattern $pattern;

    /**
     * The type of the enclosing notebook.
     *
     * @var string|null
     */
    public ?string $notebookType;

    /**
     * A Uri {@link Uri.scheme scheme}, like `file` or `untitled`.
     *
     * @var string|null
     */
    public ?string $scheme;

    /**
     * @param RelativePattern|string $pattern a glob pattern
     * @param string $notebookType the type of the enclosing notebook
     * @param string $scheme A Uri {@link Uri.scheme scheme}, like `file` or `untitled`.
     */
    public function __construct(string|RelativePattern $pattern, ?string $notebookType = null, ?string $scheme = null)
    {
        $this->pattern = $pattern;
        $this->notebookType = $notebookType;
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
