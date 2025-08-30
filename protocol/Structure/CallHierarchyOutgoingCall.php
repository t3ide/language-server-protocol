<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structure;

use T3IDE\LanguageServerProtocol\Utility\Deserializer;

/**
 * Represents an outgoing call, e.g. calling a getter from a method or a method from a constructor etc.
 *
 * @since 3.16.0
 */
class CallHierarchyOutgoingCall extends LspBaseStructure
{
    public const PROPERTIES_DEFINITION = [
        'to' => [
            'types' => [CallHierarchyItem::class],
            'iterable' => false,
            'required' => true,
        ],
        'fromRanges' => [
            'types' => [Range::class],
            'iterable' => true,
            'required' => true,
        ],
    ];

    /**
     * The item that is called.
     *
     * @var CallHierarchyItem
     */
    public CallHierarchyItem $to;

    /**
     * The range at which this item is called. This is the range relative to the caller, e.g the item
     * passed to {@link CallHierarchyItemProvider.provideCallHierarchyOutgoingCalls `provideCallHierarchyOutgoingCalls`}
     * and not {@link CallHierarchyOutgoingCall.to `this.to`}.
     *
     * @var list<Range>
     */
    public array $fromRanges;

    /**
     * @param CallHierarchyItem $to the item that is called
     * @param list<Range> $fromRanges The range at which this item is called. This is the range relative to the caller, e.g the item
     *                                passed to {@link CallHierarchyItemProvider.provideCallHierarchyOutgoingCalls `provideCallHierarchyOutgoingCalls`}
     *                                and not {@link CallHierarchyOutgoingCall.to `this.to`}.
     */
    public function __construct(CallHierarchyItem $to, array $fromRanges)
    {
        $this->to = $to;
        $this->fromRanges = $fromRanges;
    }

    /**
     * @param array<string,mixed> $array
     */
    public static function fromArray(array $array, bool $allowUnknownKeys = false): self
    {
        return Deserializer::fromArray(self::class, $array, $allowUnknownKeys);
    }
}
