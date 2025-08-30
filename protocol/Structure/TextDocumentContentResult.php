<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structure;

use T3IDE\LanguageServerProtocol\Utility\Deserializer;

/**
 * Result of the `workspace/textDocumentContent` request.
 *
 * @since 3.18.0
 *
 * @proposed
 *
 * @todo is proposed and may be changed
 */
class TextDocumentContentResult extends LspBaseStructure
{
    public const PROPERTIES_DEFINITION = ['text' => ['required' => true]];

    /**
     * The text content of the text document. Please note, that the content of
     * any subsequent open notifications for the text document might differ
     * from the returned content due to whitespace and line ending
     * normalizations done on the client.
     *
     * @var string
     */
    public string $text;

    /**
     * @param string $text The text content of the text document. Please note, that the content of
     *                     any subsequent open notifications for the text document might differ
     *                     from the returned content due to whitespace and line ending
     *                     normalizations done on the client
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
