<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structure;

use T3IDE\LanguageServerProtocol\Utility\Deserializer;

/**
 * Capabilities relating to events from file operations by the user in the client.
 *
 * These events do not come from the file system, they come from user operations
 * like renaming a file in the UI.
 *
 * @since 3.16.0
 */
class FileOperationClientCapabilities extends LspBaseStructure
{
    public const PROPERTIES_DEFINITION = [
        'dynamicRegistration' => [],
        'didCreate' => [],
        'willCreate' => [],
        'didRename' => [],
        'willRename' => [],
        'didDelete' => [],
        'willDelete' => [],
    ];

    /**
     * Whether the client supports dynamic registration for file requests/notifications.
     *
     * @var bool|null
     */
    public ?bool $dynamicRegistration;

    /**
     * The client has support for sending didCreateFiles notifications.
     *
     * @var bool|null
     */
    public ?bool $didCreate;

    /**
     * The client has support for sending willCreateFiles requests.
     *
     * @var bool|null
     */
    public ?bool $willCreate;

    /**
     * The client has support for sending didRenameFiles notifications.
     *
     * @var bool|null
     */
    public ?bool $didRename;

    /**
     * The client has support for sending willRenameFiles requests.
     *
     * @var bool|null
     */
    public ?bool $willRename;

    /**
     * The client has support for sending didDeleteFiles notifications.
     *
     * @var bool|null
     */
    public ?bool $didDelete;

    /**
     * The client has support for sending willDeleteFiles requests.
     *
     * @var bool|null
     */
    public ?bool $willDelete;

    /**
     * @param bool $dynamicRegistration whether the client supports dynamic registration for file requests/notifications
     * @param bool $didCreate the client has support for sending didCreateFiles notifications
     * @param bool $willCreate the client has support for sending willCreateFiles requests
     * @param bool $didRename the client has support for sending didRenameFiles notifications
     * @param bool $willRename the client has support for sending willRenameFiles requests
     * @param bool $didDelete the client has support for sending didDeleteFiles notifications
     * @param bool $willDelete the client has support for sending willDeleteFiles requests
     */
    public function __construct(
        ?bool $dynamicRegistration = null,
        ?bool $didCreate = null,
        ?bool $willCreate = null,
        ?bool $didRename = null,
        ?bool $willRename = null,
        ?bool $didDelete = null,
        ?bool $willDelete = null,
    ) {
        $this->dynamicRegistration = $dynamicRegistration;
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
