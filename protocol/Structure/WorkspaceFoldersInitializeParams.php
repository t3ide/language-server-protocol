<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structure;

use T3IDE\LanguageServerProtocol\Utility\Deserializer;

class WorkspaceFoldersInitializeParams extends LspBaseStructure
{
    public const PROPERTIES_DEFINITION = [
        'workspaceFolders' => [
            'types' => [WorkspaceFolder::class],
            'iterable' => true,
            'required' => false,
        ],
    ];

    /**
     * The workspace folders configured in the client when the server starts.
     *
     * This property is only available if the client supports workspace folders.
     * It can be `null` if the client supports workspace folders but none are
     * configured.
     *
     * @since 3.6.0
     *
     * @var list<WorkspaceFolder>|null
     */
    public ?array $workspaceFolders;

    /**
     * @param list<WorkspaceFolder> $workspaceFolders The workspace folders configured in the client when the server starts.
     *
     * This property is only available if the client supports workspace folders.
     * It can be `null` if the client supports workspace folders but none are
     * configured.
     *
     * @since 3.6.0
     */
    public function __construct(?array $workspaceFolders = null)
    {
        $this->workspaceFolders = $workspaceFolders;
    }

    /**
     * @param array<string,mixed> $array
     */
    public static function fromArray(array $array, bool $allowUnknownKeys = false): self
    {
        return Deserializer::fromArray(self::class, $array, $allowUnknownKeys);
    }
}
