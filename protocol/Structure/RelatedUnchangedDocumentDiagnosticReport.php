<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structure;

use T3IDE\LanguageServerProtocol\Utility\Deserializer;

/**
 * An unchanged diagnostic report with a set of related documents.
 *
 * @since 3.17.0
 */
class RelatedUnchangedDocumentDiagnosticReport extends UnchangedDocumentDiagnosticReport
{
    public const PROPERTIES_DEFINITION = [
        'kind' => ['required' => true],
        'resultId' => ['required' => true],
        'relatedDocuments' => [
            'types' => [
                FullDocumentDiagnosticReport::class,
                UnchangedDocumentDiagnosticReport::class,
            ],
            'iterable' => true,
            'required' => false,
        ],
    ];

    /**
     * A document diagnostic report indicating
     * no changes to the last result. A server can
     * only return `unchanged` if result ids are
     * provided.
     *
     * @var 'unchanged'
     */
    public string $kind;

    /**
     * A result id which will be sent on the next
     * diagnostic request for the same document.
     *
     * @var string
     */
    public string $resultId;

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
     * @param 'unchanged' $kind A document diagnostic report indicating
     *                          no changes to the last result. A server can
     *                          only return `unchanged` if result ids are
     *                          provided.
     * @param string $resultId a result id which will be sent on the next
     *                         diagnostic request for the same document
     * @param array<string,FullDocumentDiagnosticReport|UnchangedDocumentDiagnosticReport> $relatedDocuments Diagnostics of related documents. This information is useful
     *                                                                                                       in programming languages where code in a file A can generate
     *                                                                                                       diagnostics in a file B which A depends on. An example of
     *                                                                                                       such a language is C/C++ where marco definitions in a file
     *                                                                                                       a.cpp and result in errors in a header file b.hpp.
     *
     * @since 3.17.0
     */
    public function __construct(string $kind, string $resultId, ?array $relatedDocuments = null)
    {
        $this->kind = $kind;
        $this->resultId = $resultId;
        $this->relatedDocuments = $relatedDocuments;
    }

    /**
     * @param array<string,mixed> $array
     */
    public static function fromArray(array $array, bool $allowUnknownKeys = false): self
    {
        return Deserializer::fromArray(self::class, $array, $allowUnknownKeys);
    }
}
