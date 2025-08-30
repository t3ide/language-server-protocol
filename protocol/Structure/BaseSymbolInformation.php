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
 * A base for all symbol information.
 */
class BaseSymbolInformation extends LspBaseStructure
{
    public const PROPERTIES_DEFINITION = [
        'name' => ['required' => true],
        'kind' => [
            'enum' => SymbolKind::class,
            'iterable' => false,
            'required' => true,
        ],
        'tags' => [],
        'containerName' => [],
    ];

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
     * @param string $name the name of this symbol
     * @param SymbolKind $kind the kind of this symbol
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
        string $name,
        SymbolKind $kind,
        ?array $tags = null,
        ?string $containerName = null,
    ) {
        $this->name = $name;
        $this->kind = $kind;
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
