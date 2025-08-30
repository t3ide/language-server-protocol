<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structure;

use T3IDE\LanguageServerProtocol\Utility\Deserializer;

class FoldingRangeClientCapabilities extends LspBaseStructure
{
    public const PROPERTIES_DEFINITION = [
        'dynamicRegistration' => [],
        'rangeLimit' => [],
        'lineFoldingOnly' => [],
        'foldingRangeKind' => [
            'types' => [ClientFoldingRangeKindOptions::class],
            'iterable' => false,
            'required' => false,
        ],
        'foldingRange' => [
            'types' => [ClientFoldingRangeOptions::class],
            'iterable' => false,
            'required' => false,
        ],
    ];

    /**
     * Whether implementation supports dynamic registration for folding range
     * providers. If this is set to `true` the client supports the new
     * `FoldingRangeRegistrationOptions` return value for the corresponding
     * server capability as well.
     *
     * @var bool|null
     */
    public ?bool $dynamicRegistration;

    /**
     * The maximum number of folding ranges that the client prefers to receive
     * per document. The value serves as a hint, servers are free to follow the
     * limit.
     *
     * @var int<0,max>|null
     */
    public ?int $rangeLimit;

    /**
     * If set, the client signals that it only supports folding complete lines.
     * If set, client will ignore specified `startCharacter` and `endCharacter`
     * properties in a FoldingRange.
     *
     * @var bool|null
     */
    public ?bool $lineFoldingOnly;

    /**
     * Specific options for the folding range kind.
     *
     * @since 3.17.0
     *
     * @var ClientFoldingRangeKindOptions|null
     */
    public ?ClientFoldingRangeKindOptions $foldingRangeKind;

    /**
     * Specific options for the folding range.
     *
     * @since 3.17.0
     *
     * @var ClientFoldingRangeOptions|null
     */
    public ?ClientFoldingRangeOptions $foldingRange;

    /**
     * @param bool $dynamicRegistration Whether implementation supports dynamic registration for folding range
     *                                  providers. If this is set to `true` the client supports the new
     *                                  `FoldingRangeRegistrationOptions` return value for the corresponding
     *                                  server capability as well.
     * @param int<0,max> $rangeLimit The maximum number of folding ranges that the client prefers to receive
     *                               per document. The value serves as a hint, servers are free to follow the
     *                               limit.
     * @param bool $lineFoldingOnly If set, the client signals that it only supports folding complete lines.
     *                              If set, client will ignore specified `startCharacter` and `endCharacter`
     *                              properties in a FoldingRange.
     * @param ClientFoldingRangeKindOptions $foldingRangeKind specific options for the folding range kind
     *
     * @since 3.17.0
     *
     * @param ClientFoldingRangeOptions $foldingRange specific options for the folding range
     *
     * @since 3.17.0
     */
    public function __construct(
        ?bool $dynamicRegistration = null,
        ?int $rangeLimit = null,
        ?bool $lineFoldingOnly = null,
        ?ClientFoldingRangeKindOptions $foldingRangeKind = null,
        ?ClientFoldingRangeOptions $foldingRange = null,
    ) {
        $this->dynamicRegistration = $dynamicRegistration;
        $this->rangeLimit = $rangeLimit;
        $this->lineFoldingOnly = $lineFoldingOnly;
        $this->foldingRangeKind = $foldingRangeKind;
        $this->foldingRange = $foldingRange;
    }

    /**
     * @param array<string,mixed> $array
     */
    public static function fromArray(array $array, bool $allowUnknownKeys = false): self
    {
        return Deserializer::fromArray(self::class, $array, $allowUnknownKeys);
    }
}
