<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structure;

use T3IDE\LanguageServerProtocol\Utility\Deserializer;

/**
 * Notebook specific client capabilities.
 *
 * @since 3.17.0
 */
class NotebookDocumentSyncClientCapabilities extends LspBaseStructure
{
    public const PROPERTIES_DEFINITION = ['dynamicRegistration' => [], 'executionSummarySupport' => []];

    /**
     * Whether implementation supports dynamic registration. If this is
     * set to `true` the client supports the new
     * `(TextDocumentRegistrationOptions & StaticRegistrationOptions)`
     * return value for the corresponding server capability as well.
     *
     * @var bool|null
     */
    public ?bool $dynamicRegistration;

    /**
     * The client supports sending execution summary data per cell.
     *
     * @var bool|null
     */
    public ?bool $executionSummarySupport;

    /**
     * @param bool $dynamicRegistration Whether implementation supports dynamic registration. If this is
     *                                  set to `true` the client supports the new
     *                                  `(TextDocumentRegistrationOptions & StaticRegistrationOptions)`
     *                                  return value for the corresponding server capability as well.
     * @param bool $executionSummarySupport the client supports sending execution summary data per cell
     */
    public function __construct(?bool $dynamicRegistration = null, ?bool $executionSummarySupport = null)
    {
        $this->dynamicRegistration = $dynamicRegistration;
        $this->executionSummarySupport = $executionSummarySupport;
    }

    /**
     * @param array<string,mixed> $array
     */
    public static function fromArray(array $array, bool $allowUnknownKeys = false): self
    {
        return Deserializer::fromArray(self::class, $array, $allowUnknownKeys);
    }
}
