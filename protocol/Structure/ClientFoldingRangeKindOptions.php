<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structure;

use T3IDE\LanguageServerProtocol\Enumeration\FoldingRangeKind;
use T3IDE\LanguageServerProtocol\Utility\Deserializer;

/**
 * @since 3.18.0
 */
class ClientFoldingRangeKindOptions extends LspBaseStructure
{
    public const PROPERTIES_DEFINITION = ['valueSet' => []];

    /**
     * The folding range kind values the client supports. When this
     * property exists the client also guarantees that it will
     * handle values outside its set gracefully and falls back
     * to a default value when unknown.
     *
     * @var list<FoldingRangeKind|string>|null
     */
    public ?array $valueSet;

    /**
     * @param list<FoldingRangeKind|string> $valueSet The folding range kind values the client supports. When this
     *                                                property exists the client also guarantees that it will
     *                                                handle values outside its set gracefully and falls back
     *                                                to a default value when unknown.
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
