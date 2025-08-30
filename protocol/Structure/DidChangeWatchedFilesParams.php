<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structure;

use T3IDE\LanguageServerProtocol\Utility\Deserializer;

/**
 * The watched files change notification's parameters.
 */
class DidChangeWatchedFilesParams extends LspBaseStructure
{
    public const PROPERTIES_DEFINITION = [
        'changes' => [
            'types' => [FileEvent::class],
            'iterable' => true,
            'required' => true,
        ],
    ];

    /**
     * The actual file events.
     *
     * @var list<FileEvent>
     */
    public array $changes;

    /**
     * @param list<FileEvent> $changes the actual file events
     */
    public function __construct(array $changes)
    {
        $this->changes = $changes;
    }

    /**
     * @param array<string,mixed> $array
     */
    public static function fromArray(array $array, bool $allowUnknownKeys = false): self
    {
        return Deserializer::fromArray(self::class, $array, $allowUnknownKeys);
    }
}
