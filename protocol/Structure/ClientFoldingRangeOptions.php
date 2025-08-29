<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structure;

use T3IDE\LanguageServerProtocol\Utility\Deserializer;

/**
 * @since 3.18.0
 */
class ClientFoldingRangeOptions extends LspBaseStructure
{
    public const PROPERTIES_DEFINITION = ['collapsedText' => []];

    /**
     * If set, the client signals that it supports setting collapsedText on
     * folding ranges to display custom labels instead of the default text.
     *
     * @since 3.17.0
     *
     * @var bool|null
     */
    public ?bool $collapsedText;

    /**
     * @param bool $collapsedText if set, the client signals that it supports setting collapsedText on
     *                            folding ranges to display custom labels instead of the default text
     *
     * @since 3.17.0
     */
    public function __construct(?bool $collapsedText = null)
    {
        $this->collapsedText = $collapsedText;
    }

    /**
     * @param array<string,mixed> $array
     */
    public static function fromArray(array $array, bool $allowUnknownKeys = false): self
    {
        return Deserializer::fromArray(self::class, $array, $allowUnknownKeys);
    }
}
