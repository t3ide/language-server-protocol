<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structure;

use T3IDE\LanguageServerProtocol\Enumeration\CodeActionKind;
use T3IDE\LanguageServerProtocol\Enumeration\CodeActionTriggerKind;
use T3IDE\LanguageServerProtocol\Utility\Deserializer;

/**
 * Contains additional diagnostic information about the context in which
 * a {@link CodeActionProvider.provideCodeActions code action} is run.
 */
class CodeActionContext extends LspBaseStructure
{
    public const PROPERTIES_DEFINITION = [
        'diagnostics' => [
            'types' => [Diagnostic::class],
            'iterable' => true,
            'required' => true,
        ],
        'only' => [],
        'triggerKind' => [
            'enum' => CodeActionTriggerKind::class,
            'iterable' => false,
            'required' => false,
        ],
    ];

    /**
     * An array of diagnostics known on the client side overlapping the range provided to the
     * `textDocument/codeAction` request. They are provided so that the server knows which
     * errors are currently presented to the user for the given range. There is no guarantee
     * that these accurately reflect the error state of the resource. The primary parameter
     * to compute code actions is the provided range.
     *
     * @var list<Diagnostic>
     */
    public array $diagnostics;

    /**
     * Requested kind of actions to return.
     *
     * Actions not of this kind are filtered out by the client before being shown. So servers
     * can omit computing them.
     *
     * @var list<CodeActionKind|string>|null
     */
    public ?array $only;

    /**
     * The reason why code actions were requested.
     *
     * @since 3.17.0
     *
     * @var CodeActionTriggerKind|null
     */
    public ?CodeActionTriggerKind $triggerKind;

    /**
     * @param list<Diagnostic> $diagnostics An array of diagnostics known on the client side overlapping the range provided to the
     *                                      `textDocument/codeAction` request. They are provided so that the server knows which
     *                                      errors are currently presented to the user for the given range. There is no guarantee
     *                                      that these accurately reflect the error state of the resource. The primary parameter
     *                                      to compute code actions is the provided range.
     * @param list<CodeActionKind|string> $only Requested kind of actions to return.
     *
     * Actions not of this kind are filtered out by the client before being shown. So servers
     * can omit computing them.
     * @param CodeActionTriggerKind $triggerKind the reason why code actions were requested
     *
     * @since 3.17.0
     */
    public function __construct(
        array $diagnostics,
        ?array $only = null,
        ?CodeActionTriggerKind $triggerKind = null,
    ) {
        $this->diagnostics = $diagnostics;
        $this->only = $only;
        $this->triggerKind = $triggerKind;
    }

    /**
     * @param array<string,mixed> $array
     */
    public static function fromArray(array $array, bool $allowUnknownKeys = false): self
    {
        return Deserializer::fromArray(self::class, $array, $allowUnknownKeys);
    }
}
