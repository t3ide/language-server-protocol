<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structure;

use T3IDE\LanguageServerProtocol\Utility\Deserializer;

/**
 * Save options.
 */
class SaveOptions extends LspBaseStructure
{
    public const PROPERTIES_DEFINITION = ['includeText' => []];

    /**
     * The client is supposed to include the content on save.
     *
     * @var bool|null
     */
    public ?bool $includeText;

    /**
     * @param bool $includeText the client is supposed to include the content on save
     */
    public function __construct(?bool $includeText = null)
    {
        $this->includeText = $includeText;
    }

    /**
     * @param array<string,mixed> $array
     */
    public static function fromArray(array $array, bool $allowUnknownKeys = false): self
    {
        return Deserializer::fromArray(self::class, $array, $allowUnknownKeys);
    }
}
