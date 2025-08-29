<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structure;

use T3IDE\LanguageServerProtocol\Utility\Deserializer;

class ConfigurationItem extends LspBaseStructure
{
    public const PROPERTIES_DEFINITION = ['scopeUri' => [], 'section' => []];

    /**
     * The scope to get the configuration section for.
     *
     * @var string|null
     */
    public ?string $scopeUri;

    /**
     * The configuration section asked for.
     *
     * @var string|null
     */
    public ?string $section;

    /**
     * @param string $scopeUri the scope to get the configuration section for
     * @param string $section the configuration section asked for
     */
    public function __construct(?string $scopeUri = null, ?string $section = null)
    {
        $this->scopeUri = $scopeUri ? urldecode($scopeUri) : $scopeUri;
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
