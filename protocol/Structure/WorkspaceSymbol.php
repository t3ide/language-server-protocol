<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structure;

use T3IDE\LanguageServerProtocol\Enumeration\SymbolKind;
use T3IDE\LanguageServerProtocol\Enumeration\SymbolTag;
use T3IDE\LanguageServerProtocol\Utility\Deserializer;

/**
 * A special workspace symbol that supports locations without a range.
 *
 * See also SymbolInformation.
 *
 * @since 3.17.0
 */
class WorkspaceSymbol extends BaseSymbolInformation
{
    public const PROPERTIES_DEFINITION = [
        'location' => [
            'types' => [
                Location::class,
                LocationUriOnly::class,
            ],
            'iterable' => false,
            'required' => true,
        ],
        'name' => ['required' => true],
        'kind' => [
            'enum' => SymbolKind::class,
            'iterable' => false,
            'required' => true,
        ],
        'data' => [],
        'tags' => [],
        'containerName' => [],
    ];

    /**
     * The location of the symbol. Whether a server is allowed to
     * return a location without a range depends on the client
     * capability `workspace.symbol.resolveSupport`.
     *
     * See SymbolInformation#location for more details.
     *
     * @var Location|LocationUriOnly
     */
    public Location|LocationUriOnly $location;

    /**
     * The name of this symbol.
     *
     * @var string
     */
    public string $name;

    /**
     * The kind of this symbol.
     *
     * @var SymbolKind
     */
    public SymbolKind $kind;

    /**
     * A data entry field that is preserved on a workspace symbol between a
     * workspace symbol request and a workspace symbol resolve request.
     *
     * @var mixed|null
     */
    public mixed $data;

    /**
     * Tags for this symbol.
     *
     * @since 3.16.0
     *
     * @var list<SymbolTag>|null
     */
    public ?array $tags;

    /**
     * The name of the symbol containing this symbol. This information is for
     * user interface purposes (e.g. to render a qualifier in the user interface
     * if necessary). It can't be used to re-infer a hierarchy for the document
     * symbols.
     *
     * @var string|null
     */
    public ?string $containerName;

    /**
     * @param Location|LocationUriOnly $location The location of the symbol. Whether a server is allowed to
     *                                           return a location without a range depends on the client
     *                                           capability `workspace.symbol.resolveSupport`.
     *
     * See SymbolInformation#location for more details.
     * @param string $name the name of this symbol
     * @param SymbolKind $kind the kind of this symbol
     * @param mixed $data a data entry field that is preserved on a workspace symbol between a
     *                    workspace symbol request and a workspace symbol resolve request
     * @param list<SymbolTag> $tags tags for this symbol
     *
     * @since 3.16.0
     *
     * @param string $containerName The name of the symbol containing this symbol. This information is for
     *                              user interface purposes (e.g. to render a qualifier in the user interface
     *                              if necessary). It can't be used to re-infer a hierarchy for the document
     *                              symbols.
     */
    public function __construct(
        Location|LocationUriOnly $location,
        string $name,
        SymbolKind $kind,
        mixed $data = null,
        ?array $tags = null,
        ?string $containerName = null,
    ) {
        $this->location = $location;
        $this->name = $name;
        $this->kind = $kind;
        $this->data = $data;
        $this->tags = $tags;
        $this->containerName = $containerName;
    }

    /**
     * @param array<string,mixed> $array
     */
    public static function fromArray(array $array, bool $allowUnknownKeys = false): self
    {
        return Deserializer::fromArray(self::class, $array, $allowUnknownKeys);
    }
}
