<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structures;

use T3IDE\LanguageServerProtocol\Utility\Deserializer;

/**
 * @since 3.16.0
 */
readonly class SemanticTokensDelta
{
    public const PROPERTIES_DEFINITION = [
        'edits' => ['types' => [SemanticTokensEdit::class], 'iterable' => true],
        'resultId' => [],
    ];

    /**
     * The semantic token edits to transform a previous result into a new result.
     *
     * @var list<SemanticTokensEdit>
     */
    public array $edits;
    public ?string $resultId;

    /**
     * @param list<SemanticTokensEdit> $edits the semantic token edits to transform a previous result into a new result
     */
    public function __construct(array $edits, ?string $resultId = null)
    {
        $this->edits = $edits;
        $this->resultId = $resultId;
    }

    /**
     * @param array<string,mixed> $array
     */
    public static function fromArray(array $array, bool $allowUnknownKeys = false): self
    {
        return Deserializer::fromArray(self::class, $array, $allowUnknownKeys);
    }
}
