<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structure;

use T3IDE\LanguageServerProtocol\Utility\Deserializer;

/**
 * The workspace folder change event.
 */
class WorkspaceFoldersChangeEvent extends LspBaseStructure
{
    public const PROPERTIES_DEFINITION = [
        'added' => [
            'types' => [WorkspaceFolder::class],
            'iterable' => true,
            'required' => true,
        ],
        'removed' => [
            'types' => [WorkspaceFolder::class],
            'iterable' => true,
            'required' => true,
        ],
    ];

    /**
     * The array of added workspace folders.
     *
     * @var list<WorkspaceFolder>
     */
    public array $added;

    /**
     * The array of the removed workspace folders.
     *
     * @var list<WorkspaceFolder>
     */
    public array $removed;

    /**
     * @param list<WorkspaceFolder> $added The array of added workspace folders
     * @param list<WorkspaceFolder> $removed The array of the removed workspace folders
     */
    public function __construct(array $added, array $removed)
    {
        $this->added = $added;
        $this->removed = $removed;
    }

    /**
     * @param array<string,mixed> $array
     */
    public static function fromArray(array $array, bool $allowUnknownKeys = false): self
    {
        return Deserializer::fromArray(self::class, $array, $allowUnknownKeys);
    }
}
