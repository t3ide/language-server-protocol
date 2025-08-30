<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structure;

use T3IDE\LanguageServerProtocol\Utility\Deserializer;

/**
 * @since 3.18.0
 */
class ClientCodeActionLiteralOptions extends LspBaseStructure
{
    public const PROPERTIES_DEFINITION = [
        'codeActionKind' => [
            'types' => [ClientCodeActionKindOptions::class],
            'iterable' => false,
            'required' => true,
        ],
    ];

    /**
     * The code action kind is support with the following value
     * set.
     *
     * @var ClientCodeActionKindOptions
     */
    public ClientCodeActionKindOptions $codeActionKind;

    /**
     * @param ClientCodeActionKindOptions $codeActionKind the code action kind is support with the following value
     *                                                    set
     */
    public function __construct(ClientCodeActionKindOptions $codeActionKind)
    {
        $this->codeActionKind = $codeActionKind;
    }

    /**
     * @param array<string,mixed> $array
     */
    public static function fromArray(array $array, bool $allowUnknownKeys = false): self
    {
        return Deserializer::fromArray(self::class, $array, $allowUnknownKeys);
    }
}
