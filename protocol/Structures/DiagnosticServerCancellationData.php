<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structures;

use T3IDE\LanguageServerProtocol\Utility\Deserializer;

/**
 * Cancellation data returned from a diagnostic request.
 *
 * @since 3.17.0
 */
readonly class DiagnosticServerCancellationData
{
    public const PROPERTIES_DEFINITION = ['retriggerRequest' => []];

    public bool $retriggerRequest;

    public function __construct(bool $retriggerRequest)
    {
        $this->retriggerRequest = $retriggerRequest;
    }

    /**
     * @param array<string,mixed> $array
     */
    public static function fromArray(array $array, bool $allowUnknownKeys = false): self
    {
        return Deserializer::fromArray(self::class, $array, $allowUnknownKeys);
    }
}
