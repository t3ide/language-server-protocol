<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structure;

use T3IDE\LanguageServerProtocol\Utility\Deserializer;

/**
 * A partial result for a workspace diagnostic report.
 *
 * @since 3.17.0
 */
class WorkspaceDiagnosticReportPartialResult extends LspBaseStructure
{
    public const PROPERTIES_DEFINITION = [
        'items' => [
            'types' => [
                WorkspaceFullDocumentDiagnosticReport::class,
                WorkspaceUnchangedDocumentDiagnosticReport::class,
            ],
            'iterable' => true,
            'required' => true,
        ],
    ];

    /**
     * @var list<WorkspaceFullDocumentDiagnosticReport|WorkspaceUnchangedDocumentDiagnosticReport>
     */
    public array $items;

    /**
     * @param list<WorkspaceFullDocumentDiagnosticReport|WorkspaceUnchangedDocumentDiagnosticReport> $items
     */
    public function __construct(array $items)
    {
        $this->items = $items;
    }

    /**
     * @param array<string,mixed> $array
     */
    public static function fromArray(array $array, bool $allowUnknownKeys = false): self
    {
        return Deserializer::fromArray(self::class, $array, $allowUnknownKeys);
    }
}
