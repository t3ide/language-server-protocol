<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structure;

use T3IDE\LanguageServerProtocol\Utility\Deserializer;

/**
 * A full diagnostic report with a set of related documents.
 *
 * @since 3.17.0
 */
class RelatedFullDocumentDiagnosticReport extends FullDocumentDiagnosticReport
{
    public const PROPERTIES_DEFINITION = [
        'kind' => ['required' => true],
        'items' => [
            'types' => [Diagnostic::class],
            'iterable' => true,
            'required' => true,
        ],
        'relatedDocuments' => [
            'types' => [
                FullDocumentDiagnosticReport::class,
                UnchangedDocumentDiagnosticReport::class,
            ],
            'iterable' => true,
            'required' => false,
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
     * Diagnostics of related documents. This information is useful
     * in programming languages where code in a file A can generate
     * diagnostics in a file B which A depends on. An example of
     * such a language is C/C++ where marco definitions in a file
     * a.cpp and result in errors in a header file b.hpp.
     *
     * @since 3.17.0
     *
     * @var array<string,FullDocumentDiagnosticReport|UnchangedDocumentDiagnosticReport>|null
     */
    public ?array $relatedDocuments;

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
     * @param array<string,FullDocumentDiagnosticReport|UnchangedDocumentDiagnosticReport> $relatedDocuments Diagnostics of related documents. This information is useful
     *                                                                                                       in programming languages where code in a file A can generate
     *                                                                                                       diagnostics in a file B which A depends on. An example of
     *                                                                                                       such a language is C/C++ where marco definitions in a file
     *                                                                                                       a.cpp and result in errors in a header file b.hpp.
     *
     * @since 3.17.0
     *
     * @param string $resultId An optional result id. If provided it will
     *                         be sent on the next diagnostic request for the
     *                         same document.
     */
    public function __construct(string $kind, array $items, ?array $relatedDocuments = null, ?string $resultId = null)
    {
        $this->kind = $kind;
        $this->items = $items;
        $this->relatedDocuments = $relatedDocuments;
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
