<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structure;

use T3IDE\LanguageServerProtocol\Enumeration\CodeActionKind;
use T3IDE\LanguageServerProtocol\Utility\Deserializer;

/**
 * Registration options for a {@link CodeActionRequest}.
 */
class CodeActionRegistrationOptions extends TextDocumentRegistrationOptions
{
    public const PROPERTIES_DEFINITION = [
        'documentSelector' => [
            'types' => [
                TextDocumentFilterLanguage::class,
                TextDocumentFilterScheme::class,
                TextDocumentFilterPattern::class,
                NotebookCellTextDocumentFilter::class,
            ],
            'iterable' => true,
            'required' => true,
        ],
        'codeActionKinds' => [],
        'documentation' => [
            'types' => [CodeActionKindDocumentation::class],
            'iterable' => true,
            'required' => false,
        ],
        'resolveProvider' => [],
        'workDoneProgress' => [],
    ];

    /**
     * A document selector to identify the scope of the registration. If set to null
     * the document selector provided on the client side will be used.
     *
     * @var list<NotebookCellTextDocumentFilter|TextDocumentFilterLanguage|TextDocumentFilterPattern|TextDocumentFilterScheme>
     */
    public array $documentSelector;

    /**
     * CodeActionKinds that this server may return.
     *
     * The list of kinds may be generic, such as `CodeActionKind.Refactor`, or the server
     * may list out every specific kind they provide.
     *
     * @var list<CodeActionKind|string>|null
     */
    public ?array $codeActionKinds;

    /**
     * Static documentation for a class of code actions.
     *
     * Documentation from the provider should be shown in the code actions menu if either:
     *
     * - Code actions of `kind` are requested by the editor. In this case, the editor will show the documentation that
     *   most closely matches the requested code action kind. For example, if a provider has documentation for
     *   both `Refactor` and `RefactorExtract`, when the user requests code actions for `RefactorExtract`,
     *   the editor will use the documentation for `RefactorExtract` instead of the documentation for `Refactor`.
     *
     * - Any code actions of `kind` are returned by the provider.
     *
     * At most one documentation entry should be shown per provider.
     *
     * @since 3.18.0
     *
     * @proposed
     *
     * @todo is proposed and may be changed
     *
     * @var list<CodeActionKindDocumentation>|null
     */
    public ?array $documentation;

    /**
     * The server provides support to resolve additional
     * information for a code action.
     *
     * @since 3.16.0
     *
     * @var bool|null
     */
    public ?bool $resolveProvider;

    /**
     * @var bool|null
     */
    public ?bool $workDoneProgress;

    /**
     * @param list<NotebookCellTextDocumentFilter|TextDocumentFilterLanguage|TextDocumentFilterPattern|TextDocumentFilterScheme> $documentSelector A document selector to identify the scope of the registration. If set to null
     *                                                                                                                                             the document selector provided on the client side will be used.
     * @param list<CodeActionKind|string> $codeActionKinds CodeActionKinds that this server may return.
     *
     * The list of kinds may be generic, such as `CodeActionKind.Refactor`, or the server
     * may list out every specific kind they provide.
     * @param list<CodeActionKindDocumentation> $documentation Static documentation for a class of code actions.
     *
     * Documentation from the provider should be shown in the code actions menu if either:
     *
     * - Code actions of `kind` are requested by the editor. In this case, the editor will show the documentation that
     *   most closely matches the requested code action kind. For example, if a provider has documentation for
     *   both `Refactor` and `RefactorExtract`, when the user requests code actions for `RefactorExtract`,
     *   the editor will use the documentation for `RefactorExtract` instead of the documentation for `Refactor`.
     *
     * - Any code actions of `kind` are returned by the provider.
     *
     * At most one documentation entry should be shown per provider.
     *
     * @since 3.18.0
     *
     * @proposed
     *
     * @param bool $resolveProvider the server provides support to resolve additional
     *                              information for a code action
     *
     * @since 3.16.0
     *
     * @param bool $workDoneProgress
     */
    public function __construct(
        array $documentSelector,
        ?array $codeActionKinds = null,
        ?array $documentation = null,
        ?bool $resolveProvider = null,
        ?bool $workDoneProgress = null,
    ) {
        $this->documentSelector = $documentSelector;
        $this->codeActionKinds = $codeActionKinds;
        $this->documentation = $documentation;
        $this->resolveProvider = $resolveProvider;
        $this->workDoneProgress = $workDoneProgress;
    }

    /**
     * @param array<string,mixed> $array
     */
    public static function fromArray(array $array, bool $allowUnknownKeys = false): self
    {
        return Deserializer::fromArray(self::class, $array, $allowUnknownKeys);
    }
}
