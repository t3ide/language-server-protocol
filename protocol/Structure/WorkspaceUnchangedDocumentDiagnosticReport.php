<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structure;

use T3IDE\LanguageServerProtocol\Utility\Deserializer;

/**
 * An unchanged document diagnostic report for a workspace diagnostic result.
 *
 * @since 3.17.0
 */
class WorkspaceUnchangedDocumentDiagnosticReport extends UnchangedDocumentDiagnosticReport
{
    public const PROPERTIES_DEFINITION = [
        'uri' => ['required' => true],
        'version' => ['required' => true],
        'kind' => ['required' => true],
        'resultId' => ['required' => true],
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
     * @param string $uri the URI for which diagnostic information is reported
     * @param int $version The version number for which the diagnostics are reported.
     *                     If the document is not marked as open `null` can be provided.
     * @param 'unchanged' $kind A document diagnostic report indicating
     *                          no changes to the last result. A server can
     *                          only return `unchanged` if result ids are
     *                          provided.
     * @param string $resultId a result id which will be sent on the next
     *                         diagnostic request for the same document
     */
    public function __construct(string $uri, int $version, string $kind, string $resultId)
    {
        $this->uri = $uri ? urldecode($uri) : $uri;
        $this->version = $version;
        $this->kind = $kind;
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
