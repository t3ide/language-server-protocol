<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structure;

use T3IDE\LanguageServerProtocol\Utility\Deserializer;

/**
 * Provider options for a {@link DocumentOnTypeFormattingRequest}.
 */
class DocumentOnTypeFormattingOptions extends LspBaseStructure
{
    public const PROPERTIES_DEFINITION = ['firstTriggerCharacter' => ['required' => true], 'moreTriggerCharacter' => []];

    /**
     * A character on which formatting should be triggered, like `{`.
     *
     * @var string
     */
    public string $firstTriggerCharacter;

    /**
     * More trigger characters.
     *
     * @var list<string>|null
     */
    public ?array $moreTriggerCharacter;

    /**
     * @param string $firstTriggerCharacter a character on which formatting should be triggered, like `{`
     * @param list<string> $moreTriggerCharacter more trigger characters
     */
    public function __construct(string $firstTriggerCharacter, ?array $moreTriggerCharacter = null)
    {
        $this->firstTriggerCharacter = $firstTriggerCharacter;
        $this->moreTriggerCharacter = $moreTriggerCharacter;
    }

    /**
     * @param array<string,mixed> $array
     */
    public static function fromArray(array $array, bool $allowUnknownKeys = false): self
    {
        return Deserializer::fromArray(self::class, $array, $allowUnknownKeys);
    }
}
