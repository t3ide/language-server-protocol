<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structure;

use T3IDE\LanguageServerProtocol\Enumeration\FoldingRangeKind;
use T3IDE\LanguageServerProtocol\Utility\Deserializer;

/**
 * Represents a folding range. To be valid, start and end line must be bigger than zero and smaller
 * than the number of lines in the document. Clients are free to ignore invalid ranges.
 */
class FoldingRange extends LspBaseStructure
{
    public const PROPERTIES_DEFINITION = [
        'startLine' => ['required' => true],
        'endLine' => ['required' => true],
        'startCharacter' => [],
        'endCharacter' => [],
        'kind' => [],
        'collapsedText' => [],
    ];

    /**
     * The zero-based start line of the range to fold. The folded area starts after the line's last character.
     * To be valid, the end must be zero or larger and smaller than the number of lines in the document.
     *
     * @var int<0,max>
     */
    public int $startLine;

    /**
     * The zero-based end line of the range to fold. The folded area ends with the line's last character.
     * To be valid, the end must be zero or larger and smaller than the number of lines in the document.
     *
     * @var int<0,max>
     */
    public int $endLine;

    /**
     * The zero-based character offset from where the folded range starts. If not defined, defaults to the length of the start line.
     *
     * @var int<0,max>|null
     */
    public ?int $startCharacter;

    /**
     * The zero-based character offset before the folded range ends. If not defined, defaults to the length of the end line.
     *
     * @var int<0,max>|null
     */
    public ?int $endCharacter;

    /**
     * Describes the kind of the folding range such as 'comment' or 'region'. The kind
     * is used to categorize folding ranges and used by commands like 'Fold all comments'.
     * See {@link FoldingRangeKind} for an enumeration of standardized kinds.
     *
     * @var FoldingRangeKind|string|null
     */
    public string|\T3IDE\LanguageServerProtocol\Enumeration\FoldingRangeKind|null $kind;

    /**
     * The text that the client should show when the specified range is
     * collapsed. If not defined or not supported by the client, a default
     * will be chosen by the client.
     *
     * @since 3.17.0
     *
     * @var string|null
     */
    public ?string $collapsedText;

    /**
     * @param int<0,max> $startLine The zero-based start line of the range to fold. The folded area starts after the line's last character.
     *                              To be valid, the end must be zero or larger and smaller than the number of lines in the document.
     * @param int<0,max> $endLine The zero-based end line of the range to fold. The folded area ends with the line's last character.
     *                            To be valid, the end must be zero or larger and smaller than the number of lines in the document.
     * @param int<0,max> $startCharacter The zero-based character offset from where the folded range starts. If not defined, defaults to the length of the start line.
     * @param int<0,max> $endCharacter The zero-based character offset before the folded range ends. If not defined, defaults to the length of the end line.
     * @param FoldingRangeKind|string $kind Describes the kind of the folding range such as 'comment' or 'region'. The kind
     *                                      is used to categorize folding ranges and used by commands like 'Fold all comments'.
     *                                      See {@link FoldingRangeKind} for an enumeration of standardized kinds.
     * @param string $collapsedText The text that the client should show when the specified range is
     *                              collapsed. If not defined or not supported by the client, a default
     *                              will be chosen by the client.
     *
     * @since 3.17.0
     */
    public function __construct(
        int $startLine,
        int $endLine,
        ?int $startCharacter = null,
        ?int $endCharacter = null,
        string|FoldingRangeKind|null $kind = null,
        ?string $collapsedText = null,
    ) {
        $this->startLine = $startLine;
        $this->endLine = $endLine;
        $this->startCharacter = $startCharacter;
        $this->endCharacter = $endCharacter;
        $this->kind = $kind;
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
