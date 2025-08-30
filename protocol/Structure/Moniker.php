<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structure;

use T3IDE\LanguageServerProtocol\Enumeration\MonikerKind;
use T3IDE\LanguageServerProtocol\Enumeration\UniquenessLevel;
use T3IDE\LanguageServerProtocol\Utility\Deserializer;

/**
 * Moniker definition to match LSIF 0.5 moniker definition.
 *
 * @since 3.16.0
 */
class Moniker extends LspBaseStructure
{
    public const PROPERTIES_DEFINITION = [
        'scheme' => ['required' => true],
        'identifier' => ['required' => true],
        'unique' => [
            'enum' => UniquenessLevel::class,
            'iterable' => false,
            'required' => true,
        ],
        'kind' => [
            'enum' => MonikerKind::class,
            'iterable' => false,
            'required' => false,
        ],
    ];

    /**
     * The scheme of the moniker. For example tsc or .Net.
     *
     * @var string
     */
    public string $scheme;

    /**
     * The identifier of the moniker. The value is opaque in LSIF however
     * schema owners are allowed to define the structure if they want.
     *
     * @var string
     */
    public string $identifier;

    /**
     * The scope in which the moniker is unique.
     *
     * @var UniquenessLevel
     */
    public UniquenessLevel $unique;

    /**
     * The moniker kind if known.
     *
     * @var MonikerKind|null
     */
    public ?MonikerKind $kind;

    /**
     * @param string $scheme The scheme of the moniker. For example tsc or .Net
     * @param string $identifier The identifier of the moniker. The value is opaque in LSIF however
     *                           schema owners are allowed to define the structure if they want.
     * @param UniquenessLevel $unique The scope in which the moniker is unique
     * @param MonikerKind $kind the moniker kind if known
     */
    public function __construct(
        string $scheme,
        string $identifier,
        UniquenessLevel $unique,
        ?MonikerKind $kind = null,
    ) {
        $this->scheme = $scheme;
        $this->identifier = $identifier;
        $this->unique = $unique;
        $this->kind = $kind;
    }

    /**
     * @param array<string,mixed> $array
     */
    public static function fromArray(array $array, bool $allowUnknownKeys = false): self
    {
        return Deserializer::fromArray(self::class, $array, $allowUnknownKeys);
    }
}
