<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structure;

use T3IDE\LanguageServerProtocol\Utility\Deserializer;

/**
 * The parameters of a change configuration notification.
 */
class DidChangeConfigurationParams extends LspBaseStructure
{
    public const PROPERTIES_DEFINITION = ['settings' => ['required' => true]];

    /**
     * The actual changed settings.
     *
     * @var mixed
     */
    public mixed $settings;

    /**
     * @param mixed $settings The actual changed settings
     */
    public function __construct(mixed $settings)
    {
        $this->settings = $settings;
    }

    /**
     * @param array<string,mixed> $array
     */
    public static function fromArray(array $array, bool $allowUnknownKeys = false): self
    {
        return Deserializer::fromArray(self::class, $array, $allowUnknownKeys);
    }
}
