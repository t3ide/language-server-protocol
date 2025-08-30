<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structure;

use T3IDE\LanguageServerProtocol\Utility\Deserializer;

/**
 * A diagnostic report with a full set of problems.
 *
 * @since 3.17.0
 */
class FullDocumentDiagnosticReport extends LspBaseStructure
{
    public const PROPERTIES_DEFINITION = [
        'kind' => ['required' => true],
        'items' => [
            'types' => [Diagnostic::class],
            'iterable' => true,
            'required' => true,
        ],
        'resultId' => [],
    ];

    /**
     * A full document diagnostic report.
     *
     * @var 'full'
     */
    public string $kind;

    /**
     * The actual items.
     *
     * @var list<Diagnostic>
     */
    public array $items;

    /**
     * An optional result id. If provided it will
     * be sent on the next diagnostic request for the
     * same document.
     *
     * @var string|null
     */
    public ?string $resultId;

    /**
     * @param 'full' $kind a full document diagnostic report
     * @param list<Diagnostic> $items the actual items
     * @param string $resultId An optional result id. If provided it will
     *                         be sent on the next diagnostic request for the
     *                         same document.
     */
    public function __construct(string $kind, array $items, ?string $resultId = null)
    {
        $this->kind = $kind;
        $this->items = $items;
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
