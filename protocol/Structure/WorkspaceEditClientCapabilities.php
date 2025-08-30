<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structure;

use T3IDE\LanguageServerProtocol\Enumeration\FailureHandlingKind;
use T3IDE\LanguageServerProtocol\Enumeration\ResourceOperationKind;
use T3IDE\LanguageServerProtocol\Utility\Deserializer;

class WorkspaceEditClientCapabilities extends LspBaseStructure
{
    public const PROPERTIES_DEFINITION = [
        'documentChanges' => [],
        'resourceOperations' => [],
        'failureHandling' => [
            'enum' => FailureHandlingKind::class,
            'iterable' => false,
            'required' => false,
        ],
        'normalizesLineEndings' => [],
        'changeAnnotationSupport' => [
            'types' => [ChangeAnnotationsSupportOptions::class],
            'iterable' => false,
            'required' => false,
        ],
        'metadataSupport' => [],
        'snippetEditSupport' => [],
    ];

    /**
     * The client supports versioned document changes in `WorkspaceEdit`s.
     *
     * @var bool|null
     */
    public ?bool $documentChanges;

    /**
     * The resource operations the client supports. Clients should at least
     * support 'create', 'rename' and 'delete' files and folders.
     *
     * @since 3.13.0
     *
     * @var list<ResourceOperationKind>|null
     */
    public ?array $resourceOperations;

    /**
     * The failure handling strategy of a client if applying the workspace edit
     * fails.
     *
     * @since 3.13.0
     *
     * @var FailureHandlingKind|null
     */
    public ?FailureHandlingKind $failureHandling;

    /**
     * Whether the client normalizes line endings to the client specific
     * setting.
     * If set to `true` the client will normalize line ending characters
     * in a workspace edit to the client-specified new line
     * character.
     *
     * @since 3.16.0
     *
     * @var bool|null
     */
    public ?bool $normalizesLineEndings;

    /**
     * Whether the client in general supports change annotations on text edits,
     * create file, rename file and delete file changes.
     *
     * @since 3.16.0
     *
     * @var ChangeAnnotationsSupportOptions|null
     */
    public ?ChangeAnnotationsSupportOptions $changeAnnotationSupport;

    /**
     * Whether the client supports `WorkspaceEditMetadata` in `WorkspaceEdit`s.
     *
     * @since 3.18.0
     *
     * @proposed
     *
     * @todo is proposed and may be changed
     *
     * @var bool|null
     */
    public ?bool $metadataSupport;

    /**
     * Whether the client supports snippets as text edits.
     *
     * @since 3.18.0
     *
     * @proposed
     *
     * @todo is proposed and may be changed
     *
     * @var bool|null
     */
    public ?bool $snippetEditSupport;

    /**
     * @param bool $documentChanges The client supports versioned document changes in `WorkspaceEdit`s
     * @param list<ResourceOperationKind> $resourceOperations The resource operations the client supports. Clients should at least
     *                                                        support 'create', 'rename' and 'delete' files and folders.
     *
     * @since 3.13.0
     *
     * @param FailureHandlingKind $failureHandling the failure handling strategy of a client if applying the workspace edit
     *                                             fails
     *
     * @since 3.13.0
     *
     * @param bool $normalizesLineEndings Whether the client normalizes line endings to the client specific
     *                                    setting.
     *                                    If set to `true` the client will normalize line ending characters
     *                                    in a workspace edit to the client-specified new line
     *                                    character.
     *
     * @since 3.16.0
     *
     * @param ChangeAnnotationsSupportOptions $changeAnnotationSupport whether the client in general supports change annotations on text edits,
     *                                                                 create file, rename file and delete file changes
     *
     * @since 3.16.0
     *
     * @param bool $metadataSupport whether the client supports `WorkspaceEditMetadata` in `WorkspaceEdit`s
     *
     * @since 3.18.0
     *
     * @proposed
     *
     * @param bool $snippetEditSupport whether the client supports snippets as text edits
     *
     * @since 3.18.0
     *
     * @proposed
     */
    public function __construct(
        ?bool $documentChanges = null,
        ?array $resourceOperations = null,
        ?FailureHandlingKind $failureHandling = null,
        ?bool $normalizesLineEndings = null,
        ?ChangeAnnotationsSupportOptions $changeAnnotationSupport = null,
        ?bool $metadataSupport = null,
        ?bool $snippetEditSupport = null,
    ) {
        $this->documentChanges = $documentChanges;
        $this->resourceOperations = $resourceOperations;
        $this->failureHandling = $failureHandling;
        $this->normalizesLineEndings = $normalizesLineEndings;
        $this->changeAnnotationSupport = $changeAnnotationSupport;
        $this->metadataSupport = $metadataSupport;
        $this->snippetEditSupport = $snippetEditSupport;
    }

    /**
     * @param array<string,mixed> $array
     */
    public static function fromArray(array $array, bool $allowUnknownKeys = false): self
    {
        return Deserializer::fromArray(self::class, $array, $allowUnknownKeys);
    }
}
