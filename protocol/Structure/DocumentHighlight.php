<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structure;

use T3IDE\LanguageServerProtocol\Enumeration\DocumentHighlightKind;
use T3IDE\LanguageServerProtocol\Utility\Deserializer;

/**
 * A document highlight is a range inside a text document which deserves
 * special attention. Usually a document highlight is visualized by changing
 * the background color of its range.
 */
class DocumentHighlight extends LspBaseStructure
{
    public const PROPERTIES_DEFINITION = [
        'range' => [
            'types' => [Range::class],
            'iterable' => false,
            'required' => true,
        ],
        'kind' => [
            'enum' => DocumentHighlightKind::class,
            'iterable' => false,
            'required' => false,
        ],
    ];

    /**
     * The range this highlight applies to.
     *
     * @var Range
     */
    public Range $range;

    /**
     * The highlight kind, default is {@link DocumentHighlightKind.Text text}.
     *
     * @var DocumentHighlightKind|null
     */
    public ?DocumentHighlightKind $kind;

    /**
     * @param Range $range the range this highlight applies to
     * @param DocumentHighlightKind $kind The highlight kind, default is {@link DocumentHighlightKind.Text text}.
     */
    public function __construct(
        Range $range,
        ?DocumentHighlightKind $kind = null,
    ) {
        $this->range = $range;
        $this->kind = $kind;
    }

    /**
     * @param array<string,mixed> $array
     */
    public static function fromArray(array $array, bool $allowUnknownKeys = false): self
    {
        return Deserializer::fromArray(self::class, $array, $allowUnknownKeys);
    }
}
