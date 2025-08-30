<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structure;

use T3IDE\LanguageServerProtocol\Utility\Deserializer;

/**
 * Client Capabilities for a {@link DocumentSymbolRequest}.
 */
class DocumentSymbolClientCapabilities extends LspBaseStructure
{
    public const PROPERTIES_DEFINITION = [
        'dynamicRegistration' => [],
        'symbolKind' => [
            'types' => [ClientSymbolKindOptions::class],
            'iterable' => false,
            'required' => false,
        ],
        'hierarchicalDocumentSymbolSupport' => [],
        'tagSupport' => [
            'types' => [ClientSymbolTagOptions::class],
            'iterable' => false,
            'required' => false,
        ],
        'labelSupport' => [],
    ];

    /**
     * Whether document symbol supports dynamic registration.
     *
     * @var bool|null
     */
    public ?bool $dynamicRegistration;

    /**
     * Specific capabilities for the `SymbolKind` in the
     * `textDocument/documentSymbol` request.
     *
     * @var ClientSymbolKindOptions|null
     */
    public ?ClientSymbolKindOptions $symbolKind;

    /**
     * The client supports hierarchical document symbols.
     *
     * @var bool|null
     */
    public ?bool $hierarchicalDocumentSymbolSupport;

    /**
     * The client supports tags on `SymbolInformation`. Tags are supported on
     * `DocumentSymbol` if `hierarchicalDocumentSymbolSupport` is set to true.
     * Clients supporting tags have to handle unknown tags gracefully.
     *
     * @since 3.16.0
     *
     * @var ClientSymbolTagOptions|null
     */
    public ?ClientSymbolTagOptions $tagSupport;

    /**
     * The client supports an additional label presented in the UI when
     * registering a document symbol provider.
     *
     * @since 3.16.0
     *
     * @var bool|null
     */
    public ?bool $labelSupport;

    /**
     * @param bool $dynamicRegistration whether document symbol supports dynamic registration
     * @param ClientSymbolKindOptions $symbolKind specific capabilities for the `SymbolKind` in the
     *                                            `textDocument/documentSymbol` request
     * @param bool $hierarchicalDocumentSymbolSupport the client supports hierarchical document symbols
     * @param ClientSymbolTagOptions $tagSupport The client supports tags on `SymbolInformation`. Tags are supported on
     *                                           `DocumentSymbol` if `hierarchicalDocumentSymbolSupport` is set to true.
     *                                           Clients supporting tags have to handle unknown tags gracefully.
     *
     * @since 3.16.0
     *
     * @param bool $labelSupport the client supports an additional label presented in the UI when
     *                           registering a document symbol provider
     *
     * @since 3.16.0
     */
    public function __construct(
        ?bool $dynamicRegistration = null,
        ?ClientSymbolKindOptions $symbolKind = null,
        ?bool $hierarchicalDocumentSymbolSupport = null,
        ?ClientSymbolTagOptions $tagSupport = null,
        ?bool $labelSupport = null,
    ) {
        $this->dynamicRegistration = $dynamicRegistration;
        $this->symbolKind = $symbolKind;
        $this->hierarchicalDocumentSymbolSupport = $hierarchicalDocumentSymbolSupport;
        $this->tagSupport = $tagSupport;
        $this->labelSupport = $labelSupport;
    }

    /**
     * @param array<string,mixed> $array
     */
    public static function fromArray(array $array, bool $allowUnknownKeys = false): self
    {
        return Deserializer::fromArray(self::class, $array, $allowUnknownKeys);
    }
}
