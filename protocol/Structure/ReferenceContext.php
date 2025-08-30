<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structure;

use T3IDE\LanguageServerProtocol\Utility\Deserializer;

/**
 * Value-object that contains additional information when
 * requesting references.
 */
class ReferenceContext extends LspBaseStructure
{
    public const PROPERTIES_DEFINITION = ['includeDeclaration' => ['required' => true]];

    /**
     * Include the declaration of the current symbol.
     *
     * @var bool
     */
    public bool $includeDeclaration;

    /**
     * @param bool $includeDeclaration include the declaration of the current symbol
     */
    public function __construct(bool $includeDeclaration)
    {
        $this->includeDeclaration = $includeDeclaration;
    }

    /**
     * @param array<string,mixed> $array
     */
    public static function fromArray(array $array, bool $allowUnknownKeys = false): self
    {
        return Deserializer::fromArray(self::class, $array, $allowUnknownKeys);
    }
}
