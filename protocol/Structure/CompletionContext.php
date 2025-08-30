<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structure;

use T3IDE\LanguageServerProtocol\Enumeration\CompletionTriggerKind;
use T3IDE\LanguageServerProtocol\Utility\Deserializer;

/**
 * Contains additional information about the context in which a completion request is triggered.
 */
class CompletionContext extends LspBaseStructure
{
    public const PROPERTIES_DEFINITION = [
        'triggerKind' => [
            'enum' => CompletionTriggerKind::class,
            'iterable' => false,
            'required' => true,
        ],
        'triggerCharacter' => [],
    ];

    /**
     * How the completion was triggered.
     *
     * @var CompletionTriggerKind
     */
    public CompletionTriggerKind $triggerKind;

    /**
     * The trigger character (a single character) that has trigger code complete.
     * Is undefined if `triggerKind !== CompletionTriggerKind.TriggerCharacter`.
     *
     * @var string|null
     */
    public ?string $triggerCharacter;

    /**
     * @param CompletionTriggerKind $triggerKind how the completion was triggered
     * @param string $triggerCharacter The trigger character (a single character) that has trigger code complete.
     *                                 Is undefined if `triggerKind !== CompletionTriggerKind.TriggerCharacter`
     */
    public function __construct(
        CompletionTriggerKind $triggerKind,
        ?string $triggerCharacter = null,
    ) {
        $this->triggerKind = $triggerKind;
        $this->triggerCharacter = $triggerCharacter;
    }

    /**
     * @param array<string,mixed> $array
     */
    public static function fromArray(array $array, bool $allowUnknownKeys = false): self
    {
        return Deserializer::fromArray(self::class, $array, $allowUnknownKeys);
    }
}
