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
class SemanticTokensDeltaPartialResult extends LspBaseStructure
{
    public const PROPERTIES_DEFINITION = [
        'edits' => [
            'types' => [SemanticTokensEdit::class],
            'iterable' => true,
            'required' => true,
        ],
    ];

    /**
     * @var list<SemanticTokensEdit>
     */
    public array $edits;

    /**
     * @param list<SemanticTokensEdit> $edits
     */
    public function __construct(array $edits)
    {
        $this->edits = $edits;
    }

    /**
     * @param array<string,mixed> $array
     */
    public static function fromArray(array $array, bool $allowUnknownKeys = false): self
    {
        return Deserializer::fromArray(self::class, $array, $allowUnknownKeys);
    }
}
