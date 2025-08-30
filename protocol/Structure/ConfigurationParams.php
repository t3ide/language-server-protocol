<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structure;

use T3IDE\LanguageServerProtocol\Utility\Deserializer;

/**
 * The parameters of a configuration request.
 */
class ConfigurationParams extends LspBaseStructure
{
    public const PROPERTIES_DEFINITION = [
        'items' => [
            'types' => [ConfigurationItem::class],
            'iterable' => true,
            'required' => true,
        ],
    ];

    /**
     * @var list<ConfigurationItem>
     */
    public array $items;

    /**
     * @param list<ConfigurationItem> $items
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
