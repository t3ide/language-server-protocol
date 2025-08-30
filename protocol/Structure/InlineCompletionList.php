<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structure;

use T3IDE\LanguageServerProtocol\Utility\Deserializer;

/**
 * Represents a collection of {@link InlineCompletionItem inline completion items} to be presented in the editor.
 *
 * @since 3.18.0
 *
 * @proposed
 *
 * @todo is proposed and may be changed
 */
class InlineCompletionList extends LspBaseStructure
{
    public const PROPERTIES_DEFINITION = [
        'items' => [
            'types' => [InlineCompletionItem::class],
            'iterable' => true,
            'required' => true,
        ],
    ];

    /**
     * The inline completion items.
     *
     * @var list<InlineCompletionItem>
     */
    public array $items;

    /**
     * @param list<InlineCompletionItem> $items The inline completion items
     */
    public function __construct(array $items)
    {
        $this->items = $items;
    }

    /**
     * @param array<string,mixed> $array
     */
    public static function fromArray(array $array, bool $allowUnknownKeys = false): self
    {
        return Deserializer::fromArray(self::class, $array, $allowUnknownKeys);
    }
}
