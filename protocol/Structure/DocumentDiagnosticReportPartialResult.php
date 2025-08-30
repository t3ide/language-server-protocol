<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structure;

use T3IDE\LanguageServerProtocol\Utility\Deserializer;

/**
 * A partial result for a document diagnostic report.
 *
 * @since 3.17.0
 */
class DocumentDiagnosticReportPartialResult extends LspBaseStructure
{
    public const PROPERTIES_DEFINITION = [
        'relatedDocuments' => [
            'types' => [
                FullDocumentDiagnosticReport::class,
                UnchangedDocumentDiagnosticReport::class,
            ],
            'iterable' => true,
            'required' => true,
        ],
    ];

    /**
     * @var array<string,FullDocumentDiagnosticReport|UnchangedDocumentDiagnosticReport>
     */
    public array $relatedDocuments;

    /**
     * @param array<string,FullDocumentDiagnosticReport|UnchangedDocumentDiagnosticReport> $relatedDocuments
     */
    public function __construct(array $relatedDocuments)
    {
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
