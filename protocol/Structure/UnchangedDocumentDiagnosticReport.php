<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structure;

use T3IDE\LanguageServerProtocol\Utility\Deserializer;

/**
 * A diagnostic report indicating that the last returned
 * report is still accurate.
 *
 * @since 3.17.0
 */
class UnchangedDocumentDiagnosticReport extends LspBaseStructure
{
    public const PROPERTIES_DEFINITION = ['kind' => ['required' => true], 'resultId' => ['required' => true]];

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
     * @param 'unchanged' $kind A document diagnostic report indicating
     *                          no changes to the last result. A server can
     *                          only return `unchanged` if result ids are
     *                          provided.
     * @param string $resultId a result id which will be sent on the next
     *                         diagnostic request for the same document
     */
    public function __construct(string $kind, string $resultId)
    {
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
