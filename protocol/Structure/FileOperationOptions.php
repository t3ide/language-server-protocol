<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structure;

use T3IDE\LanguageServerProtocol\Utility\Deserializer;

/**
 * Options for notifications/requests for user operations on files.
 *
 * @since 3.16.0
 */
class FileOperationOptions extends LspBaseStructure
{
    public const PROPERTIES_DEFINITION = [
        'didCreate' => [
            'types' => [FileOperationRegistrationOptions::class],
            'iterable' => false,
            'required' => false,
        ],
        'willCreate' => [
            'types' => [FileOperationRegistrationOptions::class],
            'iterable' => false,
            'required' => false,
        ],
        'didRename' => [
            'types' => [FileOperationRegistrationOptions::class],
            'iterable' => false,
            'required' => false,
        ],
        'willRename' => [
            'types' => [FileOperationRegistrationOptions::class],
            'iterable' => false,
            'required' => false,
        ],
        'didDelete' => [
            'types' => [FileOperationRegistrationOptions::class],
            'iterable' => false,
            'required' => false,
        ],
        'willDelete' => [
            'types' => [FileOperationRegistrationOptions::class],
            'iterable' => false,
            'required' => false,
        ],
    ];

    /**
     * The server is interested in receiving didCreateFiles notifications.
     *
     * @var FileOperationRegistrationOptions|null
     */
    public ?FileOperationRegistrationOptions $didCreate;

    /**
     * The server is interested in receiving willCreateFiles requests.
     *
     * @var FileOperationRegistrationOptions|null
     */
    public ?FileOperationRegistrationOptions $willCreate;

    /**
     * The server is interested in receiving didRenameFiles notifications.
     *
     * @var FileOperationRegistrationOptions|null
     */
    public ?FileOperationRegistrationOptions $didRename;

    /**
     * The server is interested in receiving willRenameFiles requests.
     *
     * @var FileOperationRegistrationOptions|null
     */
    public ?FileOperationRegistrationOptions $willRename;

    /**
     * The server is interested in receiving didDeleteFiles file notifications.
     *
     * @var FileOperationRegistrationOptions|null
     */
    public ?FileOperationRegistrationOptions $didDelete;

    /**
     * The server is interested in receiving willDeleteFiles file requests.
     *
     * @var FileOperationRegistrationOptions|null
     */
    public ?FileOperationRegistrationOptions $willDelete;

    /**
     * @param FileOperationRegistrationOptions $didCreate the server is interested in receiving didCreateFiles notifications
     * @param FileOperationRegistrationOptions $willCreate the server is interested in receiving willCreateFiles requests
     * @param FileOperationRegistrationOptions $didRename the server is interested in receiving didRenameFiles notifications
     * @param FileOperationRegistrationOptions $willRename the server is interested in receiving willRenameFiles requests
     * @param FileOperationRegistrationOptions $didDelete the server is interested in receiving didDeleteFiles file notifications
     * @param FileOperationRegistrationOptions $willDelete the server is interested in receiving willDeleteFiles file requests
     */
    public function __construct(
        ?FileOperationRegistrationOptions $didCreate = null,
        ?FileOperationRegistrationOptions $willCreate = null,
        ?FileOperationRegistrationOptions $didRename = null,
        ?FileOperationRegistrationOptions $willRename = null,
        ?FileOperationRegistrationOptions $didDelete = null,
        ?FileOperationRegistrationOptions $willDelete = null,
    ) {
        $this->didCreate = $didCreate;
        $this->willCreate = $willCreate;
        $this->didRename = $didRename;
        $this->willRename = $willRename;
        $this->didDelete = $didDelete;
        $this->willDelete = $willDelete;
    }

    /**
     * @param array<string,mixed> $array
     */
    public static function fromArray(array $array, bool $allowUnknownKeys = false): self
    {
        return Deserializer::fromArray(self::class, $array, $allowUnknownKeys);
    }
}
