<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structure;

use T3IDE\LanguageServerProtocol\Enumeration\CompletionItemKind;
use T3IDE\LanguageServerProtocol\Enumeration\CompletionItemTag;
use T3IDE\LanguageServerProtocol\Enumeration\InsertTextFormat;
use T3IDE\LanguageServerProtocol\Enumeration\InsertTextMode;
use T3IDE\LanguageServerProtocol\Utility\Deserializer;

/**
 * A completion item represents a text snippet that is
 * proposed to complete text that is being typed.
 */
class CompletionItem extends LspBaseStructure
{
    public const PROPERTIES_DEFINITION = [
        'label' => ['required' => true],
        'labelDetails' => [
            'types' => [CompletionItemLabelDetails::class],
            'iterable' => false,
            'required' => false,
        ],
        'kind' => [
            'enum' => CompletionItemKind::class,
            'iterable' => false,
            'required' => false,
        ],
        'tags' => [],
        'detail' => [],
        'documentation' => [
            'types' => [MarkupContent::class],
            'iterable' => false,
            'required' => false,
        ],
        'deprecated' => [],
        'preselect' => [],
        'sortText' => [],
        'filterText' => [],
        'insertText' => [],
        'insertTextFormat' => [
            'enum' => InsertTextFormat::class,
            'iterable' => false,
            'required' => false,
        ],
        'insertTextMode' => [
            'enum' => InsertTextMode::class,
            'iterable' => false,
            'required' => false,
        ],
        'textEdit' => [
            'types' => [
                TextEdit::class,
                InsertReplaceEdit::class,
            ],
            'iterable' => false,
            'required' => false,
        ],
        'textEditText' => [],
        'additionalTextEdits' => [
            'types' => [TextEdit::class],
            'iterable' => true,
            'required' => false,
        ],
        'commitCharacters' => [],
        'command' => [
            'types' => [Command::class],
            'iterable' => false,
            'required' => false,
        ],
        'data' => [],
    ];

    /**
     * The label of this completion item.
     *
     * The label property is also by default the text that
     * is inserted when selecting this completion.
     *
     * If label details are provided the label itself should
     * be an unqualified name of the completion item.
     *
     * @var string
     */
    public string $label;

    /**
     * Additional details for the label.
     *
     * @since 3.17.0
     *
     * @var CompletionItemLabelDetails|null
     */
    public ?CompletionItemLabelDetails $labelDetails;

    /**
     * The kind of this completion item. Based of the kind
     * an icon is chosen by the editor.
     *
     * @var CompletionItemKind|null
     */
    public ?CompletionItemKind $kind;

    /**
     * Tags for this completion item.
     *
     * @since 3.15.0
     *
     * @var list<CompletionItemTag>|null
     */
    public ?array $tags;

    /**
     * A human-readable string with additional information
     * about this item, like type or symbol information.
     *
     * @var string|null
     */
    public ?string $detail;

    /**
     * A human-readable string that represents a doc-comment.
     *
     * @var MarkupContent|string|null
     */
    public string|MarkupContent|null $documentation;

    /**
     * Indicates if this item is deprecated.
     *
     * @deprecated use `tags` instead
     * @deprecated
     *
     * @var bool|null
     */
    public ?bool $deprecated;

    /**
     * Select this item when showing.
     *
     * *Note* that only one completion item can be selected and that the
     * tool / client decides which item that is. The rule is that the *first*
     * item of those that match best is selected.
     *
     * @var bool|null
     */
    public ?bool $preselect;

    /**
     * A string that should be used when comparing this item
     * with other items. When `falsy` the {@link CompletionItem.label label}
     * is used.
     *
     * @var string|null
     */
    public ?string $sortText;

    /**
     * A string that should be used when filtering a set of
     * completion items. When `falsy` the {@link CompletionItem.label label}
     * is used.
     *
     * @var string|null
     */
    public ?string $filterText;

    /**
     * A string that should be inserted into a document when selecting
     * this completion. When `falsy` the {@link CompletionItem.label label}
     * is used.
     *
     * The `insertText` is subject to interpretation by the client side.
     * Some tools might not take the string literally. For example
     * VS Code when code complete is requested in this example
     * `con<cursor position>` and a completion item with an `insertText` of
     * `console` is provided it will only insert `sole`. Therefore it is
     * recommended to use `textEdit` instead since it avoids additional client
     * side interpretation.
     *
     * @var string|null
     */
    public ?string $insertText;

    /**
     * The format of the insert text. The format applies to both the
     * `insertText` property and the `newText` property of a provided
     * `textEdit`. If omitted defaults to `InsertTextFormat.PlainText`.
     *
     * Please note that the insertTextFormat doesn't apply to
     * `additionalTextEdits`.
     *
     * @var InsertTextFormat|null
     */
    public ?InsertTextFormat $insertTextFormat;

    /**
     * How whitespace and indentation is handled during completion
     * item insertion. If not provided the clients default value depends on
     * the `textDocument.completion.insertTextMode` client capability.
     *
     * @since 3.16.0
     *
     * @var InsertTextMode|null
     */
    public ?InsertTextMode $insertTextMode;

    /**
     * An {@link TextEdit edit} which is applied to a document when selecting
     * this completion. When an edit is provided the value of
     * {@link CompletionItem.insertText insertText} is ignored.
     *
     * Most editors support two different operations when accepting a completion
     * item. One is to insert a completion text and the other is to replace an
     * existing text with a completion text. Since this can usually not be
     * predetermined by a server it can report both ranges. Clients need to
     * signal support for `InsertReplaceEdits` via the
     * `textDocument.completion.insertReplaceSupport` client capability
     * property.
     *
     * *Note 1:* The text edit's range as well as both ranges from an insert
     * replace edit must be a [single line] and they must contain the position
     * at which completion has been requested.
     * *Note 2:* If an `InsertReplaceEdit` is returned the edit's insert range
     * must be a prefix of the edit's replace range, that means it must be
     * contained and starting at the same position.
     *
     * @since 3.16.0 additional type `InsertReplaceEdit`
     *
     * @var InsertReplaceEdit|TextEdit|null
     */
    public TextEdit|InsertReplaceEdit|null $textEdit;

    /**
     * The edit text used if the completion item is part of a CompletionList and
     * CompletionList defines an item default for the text edit range.
     *
     * Clients will only honor this property if they opt into completion list
     * item defaults using the capability `completionList.itemDefaults`.
     *
     * If not provided and a list's default range is provided the label
     * property is used as a text.
     *
     * @since 3.17.0
     *
     * @var string|null
     */
    public ?string $textEditText;

    /**
     * An optional array of additional {@link TextEdit text edits} that are applied when
     * selecting this completion. Edits must not overlap (including the same insert position)
     * with the main {@link CompletionItem.textEdit edit} nor with themselves.
     *
     * Additional text edits should be used to change text unrelated to the current cursor position
     * (for example adding an import statement at the top of the file if the completion item will
     * insert an unqualified type).
     *
     * @var list<TextEdit>|null
     */
    public ?array $additionalTextEdits;

    /**
     * An optional set of characters that when pressed while this completion is active will accept it first and
     * then type that character. *Note* that all commit characters should have `length=1` and that superfluous
     * characters will be ignored.
     *
     * @var list<string>|null
     */
    public ?array $commitCharacters;

    /**
     * An optional {@link Command command} that is executed *after* inserting this completion. *Note* that
     * additional modifications to the current document should be described with the
     * {@link CompletionItem.additionalTextEdits additionalTextEdits}-property.
     *
     * @var Command|null
     */
    public ?Command $command;

    /**
     * A data entry field that is preserved on a completion item between a
     * {@link CompletionRequest} and a {@link CompletionResolveRequest}.
     *
     * @var mixed|null
     */
    public mixed $data;

    /**
     * @param string $label The label of this completion item.
     *
     * The label property is also by default the text that
     * is inserted when selecting this completion.
     *
     * If label details are provided the label itself should
     * be an unqualified name of the completion item.
     * @param CompletionItemLabelDetails $labelDetails Additional details for the label
     *
     * @since 3.17.0
     *
     * @param CompletionItemKind $kind The kind of this completion item. Based of the kind
     *                                 an icon is chosen by the editor.
     * @param list<CompletionItemTag> $tags tags for this completion item
     *
     * @since 3.15.0
     *
     * @param string $detail a human-readable string with additional information
     *                       about this item, like type or symbol information
     * @param MarkupContent|string $documentation a human-readable string that represents a doc-comment
     * @param bool $deprecated indicates if this item is deprecated
     *
     * @deprecated use `tags` instead
     *
     * @param bool $preselect Select this item when showing.
     *
     * *Note* that only one completion item can be selected and that the
     * tool / client decides which item that is. The rule is that the *first*
     * item of those that match best is selected.
     * @param string $sortText A string that should be used when comparing this item
     *                         with other items. When `falsy` the {@link CompletionItem.label label}
     *                         is used.
     * @param string $filterText A string that should be used when filtering a set of
     *                           completion items. When `falsy` the {@link CompletionItem.label label}
     *                           is used.
     * @param string $insertText A string that should be inserted into a document when selecting
     *                           this completion. When `falsy` the {@link CompletionItem.label label}
     *                           is used.
     *
     * The `insertText` is subject to interpretation by the client side.
     * Some tools might not take the string literally. For example
     * VS Code when code complete is requested in this example
     * `con<cursor position>` and a completion item with an `insertText` of
     * `console` is provided it will only insert `sole`. Therefore it is
     * recommended to use `textEdit` instead since it avoids additional client
     * side interpretation.
     * @param InsertTextFormat $insertTextFormat The format of the insert text. The format applies to both the
     *                                           `insertText` property and the `newText` property of a provided
     *                                           `textEdit`. If omitted defaults to `InsertTextFormat.PlainText`.
     *
     * Please note that the insertTextFormat doesn't apply to
     * `additionalTextEdits`.
     * @param InsertTextMode $insertTextMode How whitespace and indentation is handled during completion
     *                                       item insertion. If not provided the clients default value depends on
     *                                       the `textDocument.completion.insertTextMode` client capability.
     *
     * @since 3.16.0
     *
     * @param InsertReplaceEdit|TextEdit $textEdit An {@link TextEdit edit} which is applied to a document when selecting
     *                                             this completion. When an edit is provided the value of
     *                                             {@link CompletionItem.insertText insertText} is ignored.
     *
     * Most editors support two different operations when accepting a completion
     * item. One is to insert a completion text and the other is to replace an
     * existing text with a completion text. Since this can usually not be
     * predetermined by a server it can report both ranges. Clients need to
     * signal support for `InsertReplaceEdits` via the
     * `textDocument.completion.insertReplaceSupport` client capability
     * property.
     *
     * *Note 1:* The text edit's range as well as both ranges from an insert
     * replace edit must be a [single line] and they must contain the position
     * at which completion has been requested.
     * *Note 2:* If an `InsertReplaceEdit` is returned the edit's insert range
     * must be a prefix of the edit's replace range, that means it must be
     * contained and starting at the same position.
     *
     * @since 3.16.0 additional type `InsertReplaceEdit`
     *
     * @param string $textEditText The edit text used if the completion item is part of a CompletionList and
     *                             CompletionList defines an item default for the text edit range.
     *
     * Clients will only honor this property if they opt into completion list
     * item defaults using the capability `completionList.itemDefaults`.
     *
     * If not provided and a list's default range is provided the label
     * property is used as a text.
     *
     * @since 3.17.0
     *
     * @param list<TextEdit> $additionalTextEdits An optional array of additional {@link TextEdit text edits} that are applied when
     *                                            selecting this completion. Edits must not overlap (including the same insert position)
     *                                            with the main {@link CompletionItem.textEdit edit} nor with themselves.
     *
     * Additional text edits should be used to change text unrelated to the current cursor position
     * (for example adding an import statement at the top of the file if the completion item will
     * insert an unqualified type).
     * @param list<string> $commitCharacters An optional set of characters that when pressed while this completion is active will accept it first and
     *                                       then type that character. *Note* that all commit characters should have `length=1` and that superfluous
     *                                       characters will be ignored.
     * @param Command $command An optional {@link Command command} that is executed *after* inserting this completion. *Note* that
     *                         additional modifications to the current document should be described with the
     *                         {@link CompletionItem.additionalTextEdits additionalTextEdits}-property.
     * @param mixed $data a data entry field that is preserved on a completion item between a
     *                    {@link CompletionRequest} and a {@link CompletionResolveRequest}
     */
    public function __construct(
        string $label,
        ?CompletionItemLabelDetails $labelDetails = null,
        ?CompletionItemKind $kind = null,
        ?array $tags = null,
        ?string $detail = null,
        string|MarkupContent|null $documentation = null,
        ?bool $deprecated = null,
        ?bool $preselect = null,
        ?string $sortText = null,
        ?string $filterText = null,
        ?string $insertText = null,
        ?InsertTextFormat $insertTextFormat = null,
        ?InsertTextMode $insertTextMode = null,
        TextEdit|InsertReplaceEdit|null $textEdit = null,
        ?string $textEditText = null,
        ?array $additionalTextEdits = null,
        ?array $commitCharacters = null,
        ?Command $command = null,
        mixed $data = null,
    ) {
        $this->label = $label;
        $this->labelDetails = $labelDetails;
        $this->kind = $kind;
        $this->tags = $tags;
        $this->detail = $detail;
        $this->documentation = $documentation;
        $this->deprecated = $deprecated;
        $this->preselect = $preselect;
        $this->sortText = $sortText;
        $this->filterText = $filterText;
        $this->insertText = $insertText;
        $this->insertTextFormat = $insertTextFormat;
        $this->insertTextMode = $insertTextMode;
        $this->textEdit = $textEdit;
        $this->textEditText = $textEditText;
        $this->additionalTextEdits = $additionalTextEdits;
        $this->commitCharacters = $commitCharacters;
        $this->command = $command;
        $this->data = $data;
    }

    /**
     * @param array<string,mixed> $array
     */
    public static function fromArray(array $array, bool $allowUnknownKeys = false): self
    {
        return Deserializer::fromArray(self::class, $array, $allowUnknownKeys);
    }
}
