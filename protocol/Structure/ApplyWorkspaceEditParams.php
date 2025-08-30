<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structure;

use T3IDE\LanguageServerProtocol\Utility\Deserializer;

/**
 * The parameters passed via an apply workspace edit request.
 */
class ApplyWorkspaceEditParams extends LspBaseStructure
{
    public const PROPERTIES_DEFINITION = [
        'edit' => [
            'types' => [WorkspaceEdit::class],
            'iterable' => false,
            'required' => true,
        ],
        'label' => [],
        'metadata' => [
            'types' => [WorkspaceEditMetadata::class],
            'iterable' => false,
            'required' => false,
        ],
    ];

    /**
     * The edits to apply.
     *
     * @var WorkspaceEdit
     */
    public WorkspaceEdit $edit;

    /**
     * An optional label of the workspace edit. This label is
     * presented in the user interface for example on an undo
     * stack to undo the workspace edit.
     *
     * @var string|null
     */
    public ?string $label;

    /**
     * Additional data about the edit.
     *
     * @since 3.18.0
     *
     * @proposed
     *
     * @todo is proposed and may be changed
     *
     * @var WorkspaceEditMetadata|null
     */
    public ?WorkspaceEditMetadata $metadata;

    /**
     * @param WorkspaceEdit $edit the edits to apply
     * @param string $label An optional label of the workspace edit. This label is
     *                      presented in the user interface for example on an undo
     *                      stack to undo the workspace edit.
     * @param WorkspaceEditMetadata $metadata additional data about the edit
     *
     * @since 3.18.0
     *
     * @proposed
     */
    public function __construct(WorkspaceEdit $edit, ?string $label = null, ?WorkspaceEditMetadata $metadata = null)
    {
        $this->edit = $edit;
        $this->label = $label;
        $this->metadata = $metadata;
    }

    /**
     * @param array<string,mixed> $array
     */
    public static function fromArray(array $array, bool $allowUnknownKeys = false): self
    {
        return Deserializer::fromArray(self::class, $array, $allowUnknownKeys);
    }
}
