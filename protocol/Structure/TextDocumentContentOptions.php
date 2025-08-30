<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structure;

use T3IDE\LanguageServerProtocol\Utility\Deserializer;

/**
 * Text document content provider options.
 *
 * @since 3.18.0
 *
 * @proposed
 *
 * @todo is proposed and may be changed
 */
class TextDocumentContentOptions extends LspBaseStructure
{
    public const PROPERTIES_DEFINITION = ['schemes' => ['required' => true]];

    /**
     * The schemes for which the server provides content.
     *
     * @var list<string>
     */
    public array $schemes;

    /**
     * @param list<string> $schemes the schemes for which the server provides content
     */
    public function __construct(array $schemes)
    {
        $this->schemes = $schemes;
    }

    /**
     * @param array<string,mixed> $array
     */
    public static function fromArray(array $array, bool $allowUnknownKeys = false): self
    {
        return Deserializer::fromArray(self::class, $array, $allowUnknownKeys);
    }
}
