<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structure;

use T3IDE\LanguageServerProtocol\Utility\Deserializer;

/**
 * Structure to capture a description for an error code.
 *
 * @since 3.16.0
 */
class CodeDescription extends LspBaseStructure
{
    public const PROPERTIES_DEFINITION = ['href' => ['required' => true]];

    /**
     * An URI to open with more information about the diagnostic error.
     *
     * @var string
     */
    public string $href;

    /**
     * @param string $href an URI to open with more information about the diagnostic error
     */
    public function __construct(string $href)
    {
        $this->href = $href ? urldecode($href) : $href;
    }

    /**
     * @param array<string,mixed> $array
     */
    public static function fromArray(array $array, bool $allowUnknownKeys = false): self
    {
        return Deserializer::fromArray(self::class, $array, $allowUnknownKeys);
    }
}
