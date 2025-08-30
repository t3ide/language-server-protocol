<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structure;

use T3IDE\LanguageServerProtocol\Utility\Deserializer;

/**
 * Registration options for a {@link CompletionRequest}.
 */
class CompletionRegistrationOptions extends TextDocumentRegistrationOptions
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
        'triggerCharacters' => [],
        'allCommitCharacters' => [],
        'resolveProvider' => [],
        'completionItem' => [
            'types' => [ServerCompletionItemOptions::class],
            'iterable' => false,
            'required' => false,
        ],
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
     * Most tools trigger completion request automatically without explicitly requesting
     * it using a keyboard shortcut (e.g. Ctrl+Space). Typically they do so when the user
     * starts to type an identifier. For example if the user types `c` in a JavaScript file
     * code complete will automatically pop up present `console` besides others as a
     * completion item. Characters that make up identifiers don't need to be listed here.
     *
     * If code complete should automatically be trigger on characters not being valid inside
     * an identifier (for example `.` in JavaScript) list them in `triggerCharacters`.
     *
     * @var list<string>|null
     */
    public ?array $triggerCharacters;

    /**
     * The list of all possible characters that commit a completion. This field can be used
     * if clients don't support individual commit characters per completion item. See
     * `ClientCapabilities.textDocument.completion.completionItem.commitCharactersSupport`.
     *
     * If a server provides both `allCommitCharacters` and commit characters on an individual
     * completion item the ones on the completion item win.
     *
     * @since 3.2.0
     *
     * @var list<string>|null
     */
    public ?array $allCommitCharacters;

    /**
     * The server provides support to resolve additional
     * information for a completion item.
     *
     * @var bool|null
     */
    public ?bool $resolveProvider;

    /**
     * The server supports the following `CompletionItem` specific
     * capabilities.
     *
     * @since 3.17.0
     *
     * @var ServerCompletionItemOptions|null
     */
    public ?ServerCompletionItemOptions $completionItem;

    /**
     * @var bool|null
     */
    public ?bool $workDoneProgress;

    /**
     * @param list<NotebookCellTextDocumentFilter|TextDocumentFilterLanguage|TextDocumentFilterPattern|TextDocumentFilterScheme> $documentSelector A document selector to identify the scope of the registration. If set to null
     *                                                                                                                                             the document selector provided on the client side will be used.
     * @param list<string> $triggerCharacters Most tools trigger completion request automatically without explicitly requesting
     *                                        it using a keyboard shortcut (e.g. Ctrl+Space). Typically they do so when the user
     *                                        starts to type an identifier. For example if the user types `c` in a JavaScript file
     *                                        code complete will automatically pop up present `console` besides others as a
     *                                        completion item. Characters that make up identifiers don't need to be listed here.
     *
     * If code complete should automatically be trigger on characters not being valid inside
     * an identifier (for example `.` in JavaScript) list them in `triggerCharacters`.
     * @param list<string> $allCommitCharacters The list of all possible characters that commit a completion. This field can be used
     *                                          if clients don't support individual commit characters per completion item. See
     *                                          `ClientCapabilities.textDocument.completion.completionItem.commitCharactersSupport`
     *
     * If a server provides both `allCommitCharacters` and commit characters on an individual
     * completion item the ones on the completion item win.
     *
     * @since 3.2.0
     *
     * @param bool $resolveProvider the server provides support to resolve additional
     *                              information for a completion item
     * @param ServerCompletionItemOptions $completionItem the server supports the following `CompletionItem` specific
     *                                                    capabilities
     *
     * @since 3.17.0
     *
     * @param bool $workDoneProgress
     */
    public function __construct(
        array $documentSelector,
        ?array $triggerCharacters = null,
        ?array $allCommitCharacters = null,
        ?bool $resolveProvider = null,
        ?ServerCompletionItemOptions $completionItem = null,
        ?bool $workDoneProgress = null,
    ) {
        $this->documentSelector = $documentSelector;
        $this->triggerCharacters = $triggerCharacters;
        $this->allCommitCharacters = $allCommitCharacters;
        $this->resolveProvider = $resolveProvider;
        $this->completionItem = $completionItem;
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
