<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structure;

use T3IDE\LanguageServerProtocol\Utility\Deserializer;

/**
 * A full document diagnostic report for a workspace diagnostic result.
 *
 * @since 3.17.0
 */
class WorkspaceFullDocumentDiagnosticReport extends FullDocumentDiagnosticReport
{
    public const PROPERTIES_DEFINITION = [
        'uri' => ['required' => true],
        'version' => ['required' => true],
        'kind' => ['required' => true],
        'items' => [
            'types' => [Diagnostic::class],
            'iterable' => true,
            'required' => true,
        ],
        'resultId' => [],
    ];

    /**
     * The URI for which diagnostic information is reported.
     *
     * @var string
     */
    public string $uri;

    /**
     * The version number for which the diagnostics are reported.
     * If the document is not marked as open `null` can be provided.
     *
     * @var int
     */
    public int $version;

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
     * @param string $uri the URI for which diagnostic information is reported
     * @param int $version The version number for which the diagnostics are reported.
     *                     If the document is not marked as open `null` can be provided.
     * @param 'full' $kind a full document diagnostic report
     * @param list<Diagnostic> $items the actual items
     * @param string $resultId An optional result id. If provided it will
     *                         be sent on the next diagnostic request for the
     *                         same document.
     */
    public function __construct(string $uri, int $version, string $kind, array $items, ?string $resultId = null)
    {
        $this->uri = $uri ? urldecode($uri) : $uri;
        $this->version = $version;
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
