<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structure;

use T3IDE\LanguageServerProtocol\Enumeration\MarkupKind;
use T3IDE\LanguageServerProtocol\Utility\Deserializer;

/**
 * A `MarkupContent` literal represents a string value which content is interpreted base on its
 * kind flag. Currently the protocol supports `plaintext` and `markdown` as markup kinds.
 *
 * If the kind is `markdown` then the value can contain fenced code blocks like in GitHub issues.
 * See https://help.github.com/articles/creating-and-highlighting-code-blocks/#syntax-highlighting
 *
 * Here is an example how such a string can be constructed using JavaScript / TypeScript:
 * ```ts
 * let markdown: MarkdownContent = {
 *  kind: MarkupKind.Markdown,
 *  value: [
 *    '# Header',
 *    'Some text',
 *    '```typescript',
 *    'someCode();',
 *    '```'
 *  ].join('\n')
 * };
 * ```
 *
 * *Please Note* that clients might sanitize the return markdown. A client could decide to
 * remove HTML from the markdown to avoid script execution.
 */
class MarkupContent extends LspBaseStructure
{
    public const PROPERTIES_DEFINITION = [
        'kind' => [
            'enum' => MarkupKind::class,
            'iterable' => false,
            'required' => true,
        ],
        'value' => ['required' => true],
    ];

    /**
     * The type of the Markup.
     *
     * @var MarkupKind
     */
    public MarkupKind $kind;

    /**
     * The content itself.
     *
     * @var string
     */
    public string $value;

    /**
     * @param MarkupKind $kind The type of the Markup
     * @param string $value The content itself
     */
    public function __construct(MarkupKind $kind, string $value)
    {
        $this->kind = $kind;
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
