<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structure;

use T3IDE\LanguageServerProtocol\Utility\Deserializer;

/**
 * Defines workspace specific capabilities of the server.
 *
 * @since 3.18.0
 */
class WorkspaceOptions extends LspBaseStructure
{
    public const PROPERTIES_DEFINITION = [
        'workspaceFolders' => [
            'types' => [WorkspaceFoldersServerCapabilities::class],
            'iterable' => false,
            'required' => false,
        ],
        'fileOperations' => [
            'types' => [FileOperationOptions::class],
            'iterable' => false,
            'required' => false,
        ],
        'textDocumentContent' => [
            'types' => [
                TextDocumentContentOptions::class,
                TextDocumentContentRegistrationOptions::class,
            ],
            'iterable' => false,
            'required' => false,
        ],
    ];

    /**
     * The server supports workspace folder.
     *
     * @since 3.6.0
     *
     * @var WorkspaceFoldersServerCapabilities|null
     */
    public ?WorkspaceFoldersServerCapabilities $workspaceFolders;

    /**
     * The server is interested in notifications/requests for operations on files.
     *
     * @since 3.16.0
     *
     * @var FileOperationOptions|null
     */
    public ?FileOperationOptions $fileOperations;

    /**
     * The server supports the `workspace/textDocumentContent` request.
     *
     * @since 3.18.0
     *
     * @proposed
     *
     * @todo is proposed and may be changed
     *
     * @var TextDocumentContentOptions|TextDocumentContentRegistrationOptions|null
     */
    public TextDocumentContentOptions|TextDocumentContentRegistrationOptions|null $textDocumentContent;

    /**
     * @param WorkspaceFoldersServerCapabilities $workspaceFolders the server supports workspace folder
     *
     * @since 3.6.0
     *
     * @param FileOperationOptions $fileOperations the server is interested in notifications/requests for operations on files
     *
     * @since 3.16.0
     *
     * @param TextDocumentContentOptions|TextDocumentContentRegistrationOptions $textDocumentContent the server supports the `workspace/textDocumentContent` request
     *
     * @since 3.18.0
     *
     * @proposed
     */
    public function __construct(
        ?WorkspaceFoldersServerCapabilities $workspaceFolders = null,
        ?FileOperationOptions $fileOperations = null,
        TextDocumentContentOptions|TextDocumentContentRegistrationOptions|null $textDocumentContent = null,
    ) {
        $this->workspaceFolders = $workspaceFolders;
        $this->fileOperations = $fileOperations;
        $this->textDocumentContent = $textDocumentContent;
    }

    /**
     * @param array<string,mixed> $array
     */
    public static function fromArray(array $array, bool $allowUnknownKeys = false): self
    {
        return Deserializer::fromArray(self::class, $array, $allowUnknownKeys);
    }
}
