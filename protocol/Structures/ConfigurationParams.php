<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structures;

use T3IDE\LanguageServerProtocol\Utility\Deserializer;

/**
 * The parameters of a configuration request.
 */
readonly class ConfigurationParams
{
    public const PROPERTIES_DEFINITION = [
        'items' => ['types' => [ConfigurationItem::class], 'iterable' => true],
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
