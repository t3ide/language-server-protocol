<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structure;

use T3IDE\LanguageServerProtocol\Utility\Deserializer;

/**
 * The client supports the following `CompletionList` specific
 * capabilities.
 *
 * @since 3.17.0
 */
class CompletionListCapabilities extends LspBaseStructure
{
    public const PROPERTIES_DEFINITION = ['itemDefaults' => [], 'applyKindSupport' => []];

    /**
     * The client supports the following itemDefaults on
     * a completion list.
     *
     * The value lists the supported property names of the
     * `CompletionList.itemDefaults` object. If omitted
     * no properties are supported.
     *
     * @since 3.17.0
     *
     * @var list<string>|null
     */
    public ?array $itemDefaults;

    /**
     * Specifies whether the client supports `CompletionList.applyKind` to
     * indicate how supported values from `completionList.itemDefaults`
     * and `completion` will be combined.
     *
     * If a client supports `applyKind` it must support it for all fields
     * that it supports that are listed in `CompletionList.applyKind`. This
     * means when clients add support for new/future fields in completion
     * items the MUST also support merge for them if those fields are
     * defined in `CompletionList.applyKind`.
     *
     * @since 3.18.0
     *
     * @var bool|null
     */
    public ?bool $applyKindSupport;

    /**
     * @param list<string> $itemDefaults The client supports the following itemDefaults on
     *                                   a completion list.
     *
     * The value lists the supported property names of the
     * `CompletionList.itemDefaults` object. If omitted
     * no properties are supported.
     *
     * @since 3.17.0
     *
     * @param bool $applyKindSupport Specifies whether the client supports `CompletionList.applyKind` to
     *                               indicate how supported values from `completionList.itemDefaults`
     *                               and `completion` will be combined.
     *
     * If a client supports `applyKind` it must support it for all fields
     * that it supports that are listed in `CompletionList.applyKind`. This
     * means when clients add support for new/future fields in completion
     * items the MUST also support merge for them if those fields are
     * defined in `CompletionList.applyKind`.
     *
     * @since 3.18.0
     */
    public function __construct(?array $itemDefaults = null, ?bool $applyKindSupport = null)
    {
        $this->itemDefaults = $itemDefaults;
        $this->applyKindSupport = $applyKindSupport;
    }

    /**
     * @param array<string,mixed> $array
     */
    public static function fromArray(array $array, bool $allowUnknownKeys = false): self
    {
        return Deserializer::fromArray(self::class, $array, $allowUnknownKeys);
    }
}
