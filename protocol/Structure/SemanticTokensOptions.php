<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structure;

use T3IDE\LanguageServerProtocol\Utility\Deserializer;

/**
 * @since 3.16.0
 */
class SemanticTokensOptions extends LspBaseStructure
{
    public const PROPERTIES_DEFINITION = [
        'legend' => [
            'types' => [SemanticTokensLegend::class],
            'iterable' => false,
            'required' => true,
        ],
        'range' => [],
        'full' => [
            'types' => [SemanticTokensFullDelta::class],
            'iterable' => false,
            'required' => false,
        ],
        'workDoneProgress' => [],
    ];

    /**
     * The legend used by the server.
     *
     * @var SemanticTokensLegend
     */
    public SemanticTokensLegend $legend;

    /**
     * Server supports providing semantic tokens for a specific range
     * of a document.
     *
     * @var array<string,mixed>|bool|null
     */
    public bool|array|null $range;

    /**
     * Server supports providing semantic tokens for a full document.
     *
     * @var bool|SemanticTokensFullDelta|null
     */
    public bool|SemanticTokensFullDelta|null $full;

    /**
     * @var bool|null
     */
    public ?bool $workDoneProgress;

    /**
     * @param SemanticTokensLegend $legend The legend used by the server
     * @param array<string,mixed>|bool $range server supports providing semantic tokens for a specific range
     *                                        of a document
     * @param bool|SemanticTokensFullDelta $full server supports providing semantic tokens for a full document
     * @param bool $workDoneProgress
     */
    public function __construct(
        SemanticTokensLegend $legend,
        bool|array|null $range = null,
        bool|SemanticTokensFullDelta|null $full = null,
        ?bool $workDoneProgress = null,
    ) {
        $this->legend = $legend;
        $this->range = $range;
        $this->full = $full;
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
