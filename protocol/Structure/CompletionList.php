<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structure;

use T3IDE\LanguageServerProtocol\Utility\Deserializer;

/**
 * Represents a collection of {@link CompletionItem completion items} to be presented
 * in the editor.
 */
class CompletionList extends LspBaseStructure
{
    public const PROPERTIES_DEFINITION = [
        'isIncomplete' => ['required' => true],
        'items' => [
            'types' => [CompletionItem::class],
            'iterable' => true,
            'required' => true,
        ],
        'itemDefaults' => [
            'types' => [CompletionItemDefaults::class],
            'iterable' => false,
            'required' => false,
        ],
        'applyKind' => [
            'types' => [CompletionItemApplyKinds::class],
            'iterable' => false,
            'required' => false,
        ],
    ];

    /**
     * This list it not complete. Further typing results in recomputing this list.
     *
     * Recomputed lists have all their items replaced (not appended) in the
     * incomplete completion sessions.
     *
     * @var bool
     */
    public bool $isIncomplete;

    /**
     * The completion items.
     *
     * @var list<CompletionItem>
     */
    public array $items;

    /**
     * In many cases the items of an actual completion result share the same
     * value for properties like `commitCharacters` or the range of a text
     * edit. A completion list can therefore define item defaults which will
     * be used if a completion item itself doesn't specify the value.
     *
     * If a completion list specifies a default value and a completion item
     * also specifies a corresponding value, the rules for combining these are
     * defined by `applyKinds` (if the client supports it), defaulting to
     * ApplyKind.Replace.
     *
     * Servers are only allowed to return default values if the client
     * signals support for this via the `completionList.itemDefaults`
     * capability.
     *
     * @since 3.17.0
     *
     * @var CompletionItemDefaults|null
     */
    public ?CompletionItemDefaults $itemDefaults;

    /**
     * Specifies how fields from a completion item should be combined with those
     * from `completionList.itemDefaults`.
     *
     * If unspecified, all fields will be treated as ApplyKind.Replace.
     *
     * If a field's value is ApplyKind.Replace, the value from a completion item
     * (if provided and not `null`) will always be used instead of the value
     * from `completionItem.itemDefaults`.
     *
     * If a field's value is ApplyKind.Merge, the values will be merged using
     * the rules defined against each field below.
     *
     * Servers are only allowed to return `applyKind` if the client
     * signals support for this via the `completionList.applyKindSupport`
     * capability.
     *
     * @since 3.18.0
     *
     * @var CompletionItemApplyKinds|null
     */
    public ?CompletionItemApplyKinds $applyKind;

    /**
     * @param bool $isIncomplete This list it not complete. Further typing results in recomputing this list.
     *
     * Recomputed lists have all their items replaced (not appended) in the
     * incomplete completion sessions.
     * @param list<CompletionItem> $items the completion items
     * @param CompletionItemDefaults $itemDefaults In many cases the items of an actual completion result share the same
     *                                             value for properties like `commitCharacters` or the range of a text
     *                                             edit. A completion list can therefore define item defaults which will
     *                                             be used if a completion item itself doesn't specify the value.
     *
     * If a completion list specifies a default value and a completion item
     * also specifies a corresponding value, the rules for combining these are
     * defined by `applyKinds` (if the client supports it), defaulting to
     * ApplyKind.Replace.
     *
     * Servers are only allowed to return default values if the client
     * signals support for this via the `completionList.itemDefaults`
     * capability.
     *
     * @since 3.17.0
     *
     * @param CompletionItemApplyKinds $applyKind Specifies how fields from a completion item should be combined with those
     *                                            from `completionList.itemDefaults`.
     *
     * If unspecified, all fields will be treated as ApplyKind.Replace.
     *
     * If a field's value is ApplyKind.Replace, the value from a completion item
     * (if provided and not `null`) will always be used instead of the value
     * from `completionItem.itemDefaults`.
     *
     * If a field's value is ApplyKind.Merge, the values will be merged using
     * the rules defined against each field below.
     *
     * Servers are only allowed to return `applyKind` if the client
     * signals support for this via the `completionList.applyKindSupport`
     * capability.
     *
     * @since 3.18.0
     */
    public function __construct(
        bool $isIncomplete,
        array $items,
        ?CompletionItemDefaults $itemDefaults = null,
        ?CompletionItemApplyKinds $applyKind = null,
    ) {
        $this->isIncomplete = $isIncomplete;
        $this->items = $items;
        $this->itemDefaults = $itemDefaults;
        $this->applyKind = $applyKind;
    }

    /**
     * @param array<string,mixed> $array
     */
    public static function fromArray(array $array, bool $allowUnknownKeys = false): self
    {
        return Deserializer::fromArray(self::class, $array, $allowUnknownKeys);
    }
}
