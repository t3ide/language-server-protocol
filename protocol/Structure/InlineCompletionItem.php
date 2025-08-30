<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structure;

use T3IDE\LanguageServerProtocol\Utility\Deserializer;

/**
 * An inline completion item represents a text snippet that is proposed inline to complete text that is being typed.
 *
 * @since 3.18.0
 *
 * @proposed
 *
 * @todo is proposed and may be changed
 */
class InlineCompletionItem extends LspBaseStructure
{
    public const PROPERTIES_DEFINITION = [
        'insertText' => [
            'types' => [StringValue::class],
            'iterable' => false,
            'required' => true,
        ],
        'filterText' => [],
        'range' => [
            'types' => [Range::class],
            'iterable' => false,
            'required' => false,
        ],
        'command' => [
            'types' => [Command::class],
            'iterable' => false,
            'required' => false,
        ],
    ];

    /**
     * The text to replace the range with. Must be set.
     *
     * @var string|StringValue
     */
    public string|StringValue $insertText;

    /**
     * A text that is used to decide if this inline completion should be shown. When `falsy` the {@link InlineCompletionItem.insertText} is used.
     *
     * @var string|null
     */
    public ?string $filterText;

    /**
     * The range to replace. Must begin and end on the same line.
     *
     * @var Range|null
     */
    public ?Range $range;

    /**
     * An optional {@link Command} that is executed *after* inserting this completion.
     *
     * @var Command|null
     */
    public ?Command $command;

    /**
     * @param string|StringValue $insertText The text to replace the range with. Must be set.
     * @param string $filterText A text that is used to decide if this inline completion should be shown. When `falsy` the {@link InlineCompletionItem.insertText} is used.
     * @param Range $range The range to replace. Must begin and end on the same line.
     * @param Command $command an optional {@link Command} that is executed *after* inserting this completion
     */
    public function __construct(
        string|StringValue $insertText,
        ?string $filterText = null,
        ?Range $range = null,
        ?Command $command = null,
    ) {
        $this->insertText = $insertText;
        $this->filterText = $filterText;
        $this->range = $range;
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
