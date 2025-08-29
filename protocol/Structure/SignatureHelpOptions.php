<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structure;

use T3IDE\LanguageServerProtocol\Utility\Deserializer;

/**
 * Server Capabilities for a {@link SignatureHelpRequest}.
 */
class SignatureHelpOptions extends LspBaseStructure
{
    public const PROPERTIES_DEFINITION = ['triggerCharacters' => [], 'retriggerCharacters' => [], 'workDoneProgress' => []];

    /**
     * List of characters that trigger signature help automatically.
     *
     * @var list<string>|null
     */
    public ?array $triggerCharacters;

    /**
     * List of characters that re-trigger signature help.
     *
     * These trigger characters are only active when signature help is already showing. All trigger characters
     * are also counted as re-trigger characters.
     *
     * @since 3.15.0
     *
     * @var list<string>|null
     */
    public ?array $retriggerCharacters;

    /**
     * @var bool|null
     */
    public ?bool $workDoneProgress;

    /**
     * @param list<string> $triggerCharacters list of characters that trigger signature help automatically
     * @param list<string> $retriggerCharacters List of characters that re-trigger signature help.
     *
     * These trigger characters are only active when signature help is already showing. All trigger characters
     * are also counted as re-trigger characters.
     *
     * @since 3.15.0
     *
     * @param bool $workDoneProgress
     */
    public function __construct(
        ?array $triggerCharacters = null,
        ?array $retriggerCharacters = null,
        ?bool $workDoneProgress = null,
    ) {
        $this->triggerCharacters = $triggerCharacters;
        $this->retriggerCharacters = $retriggerCharacters;
        $this->workDoneProgress = $workDoneProgress;
    }

    /**
     * @param array<string,mixed> $array
     */
    public static function fromArray(array $array, bool $allowUnknownKeys = false): self
    {
        return Deserializer::fromArray(self::class, $array, $allowUnknownKeys);
    }
}
