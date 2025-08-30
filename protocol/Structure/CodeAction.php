<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structure;

use T3IDE\LanguageServerProtocol\Enumeration\CodeActionKind;
use T3IDE\LanguageServerProtocol\Enumeration\CodeActionTag;
use T3IDE\LanguageServerProtocol\Utility\Deserializer;

/**
 * A code action represents a change that can be performed in code, e.g. to fix a problem or
 * to refactor code.
 *
 * A CodeAction must set either `edit` and/or a `command`. If both are supplied, the `edit` is applied first, then the `command` is executed.
 */
class CodeAction extends LspBaseStructure
{
    public const PROPERTIES_DEFINITION = [
        'title' => ['required' => true],
        'kind' => [],
        'diagnostics' => [
            'types' => [Diagnostic::class],
            'iterable' => true,
            'required' => false,
        ],
        'isPreferred' => [],
        'disabled' => [
            'types' => [CodeActionDisabled::class],
            'iterable' => false,
            'required' => false,
        ],
        'edit' => [
            'types' => [WorkspaceEdit::class],
            'iterable' => false,
            'required' => false,
        ],
        'command' => [
            'types' => [Command::class],
            'iterable' => false,
            'required' => false,
        ],
        'data' => [],
        'tags' => [],
    ];

    /**
     * A short, human-readable, title for this code action.
     *
     * @var string
     */
    public string $title;

    /**
     * The kind of the code action.
     *
     * Used to filter code actions.
     *
     * @var CodeActionKind|string|null
     */
    public string|\T3IDE\LanguageServerProtocol\Enumeration\CodeActionKind|null $kind;

    /**
     * The diagnostics that this code action resolves.
     *
     * @var list<Diagnostic>|null
     */
    public ?array $diagnostics;

    /**
     * Marks this as a preferred action. Preferred actions are used by the `auto fix` command and can be targeted
     * by keybindings.
     *
     * A quick fix should be marked preferred if it properly addresses the underlying error.
     * A refactoring should be marked preferred if it is the most reasonable choice of actions to take.
     *
     * @since 3.15.0
     *
     * @var bool|null
     */
    public ?bool $isPreferred;

    /**
     * Marks that the code action cannot currently be applied.
     *
     * Clients should follow the following guidelines regarding disabled code actions:
     *
     *   - Disabled code actions are not shown in automatic [lightbulbs](https://code.visualstudio.com/docs/editor/editingevolved#_code-action)
     *     code action menus.
     *
     *   - Disabled actions are shown as faded out in the code action menu when the user requests a more specific type
     *     of code action, such as refactorings.
     *
     *   - If the user has a [keybinding](https://code.visualstudio.com/docs/editor/refactoring#_keybindings-for-code-actions)
     *     that auto applies a code action and only disabled code actions are returned, the client should show the user an
     *     error message with `reason` in the editor.
     *
     * @since 3.16.0
     *
     * @var CodeActionDisabled|null
     */
    public ?CodeActionDisabled $disabled;

    /**
     * The workspace edit this code action performs.
     *
     * @var WorkspaceEdit|null
     */
    public ?WorkspaceEdit $edit;

    /**
     * A command this code action executes. If a code action
     * provides an edit and a command, first the edit is
     * executed and then the command.
     *
     * @var Command|null
     */
    public ?Command $command;

    /**
     * A data entry field that is preserved on a code action between
     * a `textDocument/codeAction` and a `codeAction/resolve` request.
     *
     * @since 3.16.0
     *
     * @var mixed|null
     */
    public mixed $data;

    /**
     * Tags for this code action.
     *
     * @since 3.18.0 - proposed
     *
     * @var list<CodeActionTag>|null
     */
    public ?array $tags;

    /**
     * @param string $title a short, human-readable, title for this code action
     * @param CodeActionKind|string $kind The kind of the code action.
     *
     * Used to filter code actions.
     * @param list<Diagnostic> $diagnostics the diagnostics that this code action resolves
     * @param bool $isPreferred Marks this as a preferred action. Preferred actions are used by the `auto fix` command and can be targeted
     *                          by keybindings.
     *
     * A quick fix should be marked preferred if it properly addresses the underlying error.
     * A refactoring should be marked preferred if it is the most reasonable choice of actions to take.
     *
     * @since 3.15.0
     *
     * @param CodeActionDisabled $disabled Marks that the code action cannot currently be applied.
     *
     * Clients should follow the following guidelines regarding disabled code actions:
     *
     *   - Disabled code actions are not shown in automatic [lightbulbs](https://code.visualstudio.com/docs/editor/editingevolved#_code-action)
     *     code action menus.
     *
     *   - Disabled actions are shown as faded out in the code action menu when the user requests a more specific type
     *     of code action, such as refactorings.
     *
     *   - If the user has a [keybinding](https://code.visualstudio.com/docs/editor/refactoring#_keybindings-for-code-actions)
     *     that auto applies a code action and only disabled code actions are returned, the client should show the user an
     *     error message with `reason` in the editor.
     *
     * @since 3.16.0
     *
     * @param WorkspaceEdit $edit the workspace edit this code action performs
     * @param Command $command A command this code action executes. If a code action
     *                         provides an edit and a command, first the edit is
     *                         executed and then the command.
     * @param mixed $data a data entry field that is preserved on a code action between
     *                    a `textDocument/codeAction` and a `codeAction/resolve` request
     *
     * @since 3.16.0
     *
     * @param list<CodeActionTag> $tags tags for this code action
     *
     * @since 3.18.0 - proposed
     */
    public function __construct(
        string $title,
        string|CodeActionKind|null $kind = null,
        ?array $diagnostics = null,
        ?bool $isPreferred = null,
        ?CodeActionDisabled $disabled = null,
        ?WorkspaceEdit $edit = null,
        ?Command $command = null,
        mixed $data = null,
        ?array $tags = null,
    ) {
        $this->title = $title;
        $this->kind = $kind;
        $this->diagnostics = $diagnostics;
        $this->isPreferred = $isPreferred;
        $this->disabled = $disabled;
        $this->edit = $edit;
        $this->command = $command;
        $this->data = $data;
        $this->tags = $tags;
    }

    /**
     * @param array<string,mixed> $array
     */
    public static function fromArray(array $array, bool $allowUnknownKeys = false): self
    {
        return Deserializer::fromArray(self::class, $array, $allowUnknownKeys);
    }
}
