<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structure;

use T3IDE\LanguageServerProtocol\Utility\Deserializer;

/**
 * The server capabilities of a {@link ExecuteCommandRequest}.
 */
class ExecuteCommandOptions extends LspBaseStructure
{
    public const PROPERTIES_DEFINITION = ['commands' => ['required' => true], 'workDoneProgress' => []];

    /**
     * The commands to be executed on the server.
     *
     * @var list<string>
     */
    public array $commands;

    /**
     * @var bool|null
     */
    public ?bool $workDoneProgress;

    /**
     * @param list<string> $commands The commands to be executed on the server
     * @param bool $workDoneProgress
     */
    public function __construct(array $commands, ?bool $workDoneProgress = null)
    {
        $this->commands = $commands;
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
