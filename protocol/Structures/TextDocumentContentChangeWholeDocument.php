<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structures;

use T3IDE\LanguageServerProtocol\Utility\Deserializer;

/**
 * @since 3.18.0
 */
readonly class TextDocumentContentChangeWholeDocument
{
    public const PROPERTIES_DEFINITION = ['text' => []];

    /**
     * The new text of the whole document.
     */
    public string $text;

    /**
     * @param string $text the new text of the whole document
     */
    public function __construct(string $text)
    {
        $this->text = $text;
    }

    /**
     * @param array<string,mixed> $array
     */
    public static function fromArray(array $array, bool $allowUnknownKeys = false): self
    {
        return Deserializer::fromArray(self::class, $array, $allowUnknownKeys);
    }
}
