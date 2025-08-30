<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structure;

use T3IDE\LanguageServerProtocol\Utility\Deserializer;

class UnregistrationParams extends LspBaseStructure
{
    public const PROPERTIES_DEFINITION = [
        'unregisterations' => [
            'types' => [Unregistration::class],
            'iterable' => true,
            'required' => true,
        ],
    ];

    /**
     * @var list<Unregistration>
     */
    public array $unregisterations;

    /**
     * @param list<Unregistration> $unregisterations
     */
    public function __construct(array $unregisterations)
    {
        $this->unregisterations = $unregisterations;
    }

    /**
     * @param array<string,mixed> $array
     */
    public static function fromArray(array $array, bool $allowUnknownKeys = false): self
    {
        return Deserializer::fromArray(self::class, $array, $allowUnknownKeys);
    }
}
