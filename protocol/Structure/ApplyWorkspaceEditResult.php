<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structure;

use T3IDE\LanguageServerProtocol\Utility\Deserializer;

/**
 * The result returned from the apply workspace edit request.
 *
 * @since 3.17 renamed from ApplyWorkspaceEditResponse
 */
class ApplyWorkspaceEditResult extends LspBaseStructure
{
    public const PROPERTIES_DEFINITION = ['applied' => ['required' => true], 'failureReason' => [], 'failedChange' => []];

    /**
     * Indicates whether the edit was applied or not.
     *
     * @var bool
     */
    public bool $applied;

    /**
     * An optional textual description for why the edit was not applied.
     * This may be used by the server for diagnostic logging or to provide
     * a suitable error for a request that triggered the edit.
     *
     * @var string|null
     */
    public ?string $failureReason;

    /**
     * Depending on the client's failure handling strategy `failedChange` might
     * contain the index of the change that failed. This property is only available
     * if the client signals a `failureHandlingStrategy` in its client capabilities.
     *
     * @var int<0,max>|null
     */
    public ?int $failedChange;

    /**
     * @param bool $applied indicates whether the edit was applied or not
     * @param string $failureReason An optional textual description for why the edit was not applied.
     *                              This may be used by the server for diagnostic logging or to provide
     *                              a suitable error for a request that triggered the edit.
     * @param int<0,max> $failedChange Depending on the client's failure handling strategy `failedChange` might
     *                                 contain the index of the change that failed. This property is only available
     *                                 if the client signals a `failureHandlingStrategy` in its client capabilities.
     */
    public function __construct(bool $applied, ?string $failureReason = null, ?int $failedChange = null)
    {
        $this->applied = $applied;
        $this->failureReason = $failureReason;
        $this->failedChange = $failedChange;
    }

    /**
     * @param array<string,mixed> $array
     */
    public static function fromArray(array $array, bool $allowUnknownKeys = false): self
    {
        return Deserializer::fromArray(self::class, $array, $allowUnknownKeys);
    }
}
