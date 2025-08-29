<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structure;

use T3IDE\LanguageServerProtocol\Utility\Deserializer;

/**
 * Provider options for a {@link DocumentRangeFormattingRequest}.
 */
class DocumentRangeFormattingOptions extends LspBaseStructure
{
    public const PROPERTIES_DEFINITION = ['rangesSupport' => [], 'workDoneProgress' => []];

    /**
     * Whether the server supports formatting multiple ranges at once.
     *
     * @since 3.18.0
     *
     * @proposed
     *
     * @todo is proposed and may be changed
     *
     * @var bool|null
     */
    public ?bool $rangesSupport;

    /**
     * @var bool|null
     */
    public ?bool $workDoneProgress;

    /**
     * @param bool $rangesSupport whether the server supports formatting multiple ranges at once
     *
     * @since 3.18.0
     *
     * @proposed
     *
     * @param bool $workDoneProgress
     */
    public function __construct(?bool $rangesSupport = null, ?bool $workDoneProgress = null)
    {
        $this->rangesSupport = $rangesSupport;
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
