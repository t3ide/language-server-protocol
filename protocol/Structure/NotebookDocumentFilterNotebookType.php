<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structure;

use T3IDE\LanguageServerProtocol\Utility\Deserializer;

/**
 * A notebook document filter where `notebookType` is required field.
 *
 * @since 3.18.0
 */
class NotebookDocumentFilterNotebookType extends LspBaseStructure
{
    public const PROPERTIES_DEFINITION = [
        'notebookType' => ['required' => true],
        'scheme' => [],
        'pattern' => [
            'types' => [RelativePattern::class],
            'iterable' => false,
            'required' => false,
        ],
    ];

    /**
     * The type of the enclosing notebook.
     *
     * @var string
     */
    public string $notebookType;

    /**
     * A Uri {@link Uri.scheme scheme}, like `file` or `untitled`.
     *
     * @var string|null
     */
    public ?string $scheme;

    /**
     * A glob pattern.
     *
     * @var RelativePattern|string|null
     */
    public string|RelativePattern|null $pattern;

    /**
     * @param string $notebookType the type of the enclosing notebook
     * @param string $scheme A Uri {@link Uri.scheme scheme}, like `file` or `untitled`.
     * @param RelativePattern|string $pattern a glob pattern
     */
    public function __construct(
        string $notebookType,
        ?string $scheme = null,
        string|RelativePattern|null $pattern = null,
    ) {
        $this->notebookType = $notebookType;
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
