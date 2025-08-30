<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structure;

use T3IDE\LanguageServerProtocol\Utility\Deserializer;

/**
 * Client capabilities for a {@link WorkspaceSymbolRequest}.
 */
class WorkspaceSymbolClientCapabilities extends LspBaseStructure
{
    public const PROPERTIES_DEFINITION = [
        'dynamicRegistration' => [],
        'symbolKind' => [
            'types' => [ClientSymbolKindOptions::class],
            'iterable' => false,
            'required' => false,
        ],
        'tagSupport' => [
            'types' => [ClientSymbolTagOptions::class],
            'iterable' => false,
            'required' => false,
        ],
        'resolveSupport' => [
            'types' => [ClientSymbolResolveOptions::class],
            'iterable' => false,
            'required' => false,
        ],
    ];

    /**
     * Symbol request supports dynamic registration.
     *
     * @var bool|null
     */
    public ?bool $dynamicRegistration;

    /**
     * Specific capabilities for the `SymbolKind` in the `workspace/symbol` request.
     *
     * @var ClientSymbolKindOptions|null
     */
    public ?ClientSymbolKindOptions $symbolKind;

    /**
     * The client supports tags on `SymbolInformation`.
     * Clients supporting tags have to handle unknown tags gracefully.
     *
     * @since 3.16.0
     *
     * @var ClientSymbolTagOptions|null
     */
    public ?ClientSymbolTagOptions $tagSupport;

    /**
     * The client support partial workspace symbols. The client will send the
     * request `workspaceSymbol/resolve` to the server to resolve additional
     * properties.
     *
     * @since 3.17.0
     *
     * @var ClientSymbolResolveOptions|null
     */
    public ?ClientSymbolResolveOptions $resolveSupport;

    /**
     * @param bool $dynamicRegistration symbol request supports dynamic registration
     * @param ClientSymbolKindOptions $symbolKind specific capabilities for the `SymbolKind` in the `workspace/symbol` request
     * @param ClientSymbolTagOptions $tagSupport The client supports tags on `SymbolInformation`.
     *                                           Clients supporting tags have to handle unknown tags gracefully.
     *
     * @since 3.16.0
     *
     * @param ClientSymbolResolveOptions $resolveSupport The client support partial workspace symbols. The client will send the
     *                                                   request `workspaceSymbol/resolve` to the server to resolve additional
     *                                                   properties.
     *
     * @since 3.17.0
     */
    public function __construct(
        ?bool $dynamicRegistration = null,
        ?ClientSymbolKindOptions $symbolKind = null,
        ?ClientSymbolTagOptions $tagSupport = null,
        ?ClientSymbolResolveOptions $resolveSupport = null,
    ) {
        $this->dynamicRegistration = $dynamicRegistration;
        $this->symbolKind = $symbolKind;
        $this->tagSupport = $tagSupport;
        $this->resolveSupport = $resolveSupport;
    }

    /**
     * @param array<string,mixed> $array
     */
    public static function fromArray(array $array, bool $allowUnknownKeys = false): self
    {
        return Deserializer::fromArray(self::class, $array, $allowUnknownKeys);
    }
}
