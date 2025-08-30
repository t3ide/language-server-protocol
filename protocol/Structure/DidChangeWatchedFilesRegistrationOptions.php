<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structure;

use T3IDE\LanguageServerProtocol\Utility\Deserializer;

/**
 * Describe options to be used when registered for text document change events.
 */
class DidChangeWatchedFilesRegistrationOptions extends LspBaseStructure
{
    public const PROPERTIES_DEFINITION = [
        'watchers' => [
            'types' => [FileSystemWatcher::class],
            'iterable' => true,
            'required' => true,
        ],
    ];

    /**
     * The watchers to register.
     *
     * @var list<FileSystemWatcher>
     */
    public array $watchers;

    /**
     * @param list<FileSystemWatcher> $watchers the watchers to register
     */
    public function __construct(array $watchers)
    {
        $this->watchers = $watchers;
    }

    /**
     * @param array<string,mixed> $array
     */
    public static function fromArray(array $array, bool $allowUnknownKeys = false): self
    {
        return Deserializer::fromArray(self::class, $array, $allowUnknownKeys);
    }
}
