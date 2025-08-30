<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structure;

use T3IDE\LanguageServerProtocol\Enumeration\InlineCompletionTriggerKind;
use T3IDE\LanguageServerProtocol\Utility\Deserializer;

/**
 * Provides information about the context in which an inline completion was requested.
 *
 * @since 3.18.0
 *
 * @proposed
 *
 * @todo is proposed and may be changed
 */
class InlineCompletionContext extends LspBaseStructure
{
    public const PROPERTIES_DEFINITION = [
        'triggerKind' => [
            'enum' => InlineCompletionTriggerKind::class,
            'iterable' => false,
            'required' => true,
        ],
        'selectedCompletionInfo' => [
            'types' => [SelectedCompletionInfo::class],
            'iterable' => false,
            'required' => false,
        ],
    ];

    /**
     * Describes how the inline completion was triggered.
     *
     * @var InlineCompletionTriggerKind
     */
    public InlineCompletionTriggerKind $triggerKind;

    /**
     * Provides information about the currently selected item in the autocomplete widget if it is visible.
     *
     * @var SelectedCompletionInfo|null
     */
    public ?SelectedCompletionInfo $selectedCompletionInfo;

    /**
     * @param InlineCompletionTriggerKind $triggerKind describes how the inline completion was triggered
     * @param SelectedCompletionInfo $selectedCompletionInfo provides information about the currently selected item in the autocomplete widget if it is visible
     */
    public function __construct(
        InlineCompletionTriggerKind $triggerKind,
        ?SelectedCompletionInfo $selectedCompletionInfo = null,
    ) {
        $this->triggerKind = $triggerKind;
        $this->selectedCompletionInfo = $selectedCompletionInfo;
    }

    /**
     * @param array<string,mixed> $array
     */
    public static function fromArray(array $array, bool $allowUnknownKeys = false): self
    {
        return Deserializer::fromArray(self::class, $array, $allowUnknownKeys);
    }
}
