<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structure;

use T3IDE\LanguageServerProtocol\Enumeration\CodeActionKind;
use T3IDE\LanguageServerProtocol\Utility\Deserializer;

/**
 * Documentation for a class of code actions.
 *
 * @since 3.18.0
 *
 * @proposed
 *
 * @todo is proposed and may be changed
 */
class CodeActionKindDocumentation extends LspBaseStructure
{
    public const PROPERTIES_DEFINITION = [
        'kind' => ['required' => true],
        'command' => [
            'types' => [Command::class],
            'iterable' => false,
            'required' => true,
        ],
    ];

    /**
     * The kind of the code action being documented.
     *
     * If the kind is generic, such as `CodeActionKind.Refactor`, the documentation will be shown whenever any
     * refactorings are returned. If the kind if more specific, such as `CodeActionKind.RefactorExtract`, the
     * documentation will only be shown when extract refactoring code actions are returned.
     *
     * @var CodeActionKind|string
     */
    public string|CodeActionKind $kind;

    /**
     * Command that is ued to display the documentation to the user.
     *
     * The title of this documentation code action is taken from {@linkcode Command.title}
     *
     * @var Command
     */
    public Command $command;

    /**
     * @param CodeActionKind|string $kind The kind of the code action being documented.
     *
     * If the kind is generic, such as `CodeActionKind.Refactor`, the documentation will be shown whenever any
     * refactorings are returned. If the kind if more specific, such as `CodeActionKind.RefactorExtract`, the
     * documentation will only be shown when extract refactoring code actions are returned.
     * @param Command $command Command that is ued to display the documentation to the user.
     *
     * The title of this documentation code action is taken from {@linkcode Command.title}
     */
    public function __construct(string|CodeActionKind $kind, Command $command)
    {
        $this->kind = $kind;
        $this->command = $command;
    }

    /**
     * @param array<string,mixed> $array
     */
    public static function fromArray(array $array, bool $allowUnknownKeys = false): self
    {
        return Deserializer::fromArray(self::class, $array, $allowUnknownKeys);
    }
}
