<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structure;

use T3IDE\LanguageServerProtocol\Utility\Deserializer;

/**
 * Represents an incoming call, e.g. a caller of a method or constructor.
 *
 * @since 3.16.0
 */
class CallHierarchyIncomingCall extends LspBaseStructure
{
    public const PROPERTIES_DEFINITION = [
        'from' => [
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
     * The item that makes the call.
     *
     * @var CallHierarchyItem
     */
    public CallHierarchyItem $from;

    /**
     * The ranges at which the calls appear. This is relative to the caller
     * denoted by {@link CallHierarchyIncomingCall.from `this.from`}.
     *
     * @var list<Range>
     */
    public array $fromRanges;

    /**
     * @param CallHierarchyItem $from the item that makes the call
     * @param list<Range> $fromRanges The ranges at which the calls appear. This is relative to the caller
     *                                denoted by {@link CallHierarchyIncomingCall.from `this.from`}.
     */
    public function __construct(CallHierarchyItem $from, array $fromRanges)
    {
        $this->from = $from;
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
