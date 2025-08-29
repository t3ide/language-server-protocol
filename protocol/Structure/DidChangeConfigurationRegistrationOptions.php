<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structure;

use T3IDE\LanguageServerProtocol\Utility\Deserializer;

class DidChangeConfigurationRegistrationOptions extends LspBaseStructure
{
    public const PROPERTIES_DEFINITION = ['section' => []];

    /** @var list<string>|string|null */
    public string|array|null $section;

    /**
     * @param list<string>|string $section
     */
    public function __construct(string|array|null $section = null)
    {
        $this->section = $section;
    }

    /**
     * @param array<string,mixed> $array
     */
    public static function fromArray(array $array, bool $allowUnknownKeys = false): self
    {
        return Deserializer::fromArray(self::class, $array, $allowUnknownKeys);
    }
}
