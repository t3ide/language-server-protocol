<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structure;

use T3IDE\LanguageServerProtocol\Utility\Deserializer;

class RegistrationParams extends LspBaseStructure
{
    public const PROPERTIES_DEFINITION = [
        'registrations' => [
            'types' => [Registration::class],
            'iterable' => true,
            'required' => true,
        ],
    ];

    /**
     * @var list<Registration>
     */
    public array $registrations;

    /**
     * @param list<Registration> $registrations
     */
    public function __construct(array $registrations)
    {
        $this->registrations = $registrations;
    }

    /**
     * @param array<string,mixed> $array
     */
    public static function fromArray(array $array, bool $allowUnknownKeys = false): self
    {
        return Deserializer::fromArray(self::class, $array, $allowUnknownKeys);
    }
}
