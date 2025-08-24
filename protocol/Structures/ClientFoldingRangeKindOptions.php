<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structures;

use T3IDE\LanguageServerProtocol\Enumerations\FoldingRangeKind;
use T3IDE\LanguageServerProtocol\Utility\Deserializer;

/**
 * @since 3.18.0
 */
readonly class ClientFoldingRangeKindOptions
{
    public const PROPERTIES_DEFINITION = ['valueSet' => []];

    /**
     * The folding range kind values the client supports. When this
     * property exists the client also guarantees that it will
     * handle values outside its set gracefully and falls back
     * to a default value when unknown.
     *
     * @var list<FoldingRangeKind>|null
     */
    public ?array $valueSet;

    /**
     * @param list<FoldingRangeKind> $valueSet The folding range kind values the client supports. When this
     *                                         property exists the client also guarantees that it will
     *                                         handle values outside its set gracefully and falls back
     *                                         to a default value when unknown.
     */
    public function __construct(?array $valueSet = null)
    {
        $this->valueSet = $valueSet;
    }

    /**
     * @param array<string,mixed> $array
     */
    public static function fromArray(array $array, bool $allowUnknownKeys = false): self
    {
        return Deserializer::fromArray(self::class, $array, $allowUnknownKeys);
    }
}
