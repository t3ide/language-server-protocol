<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structure;

use T3IDE\LanguageServerProtocol\Utility\Deserializer;

/**
 * The parameters of a {@link ExecuteCommandRequest}.
 */
class ExecuteCommandParams extends LspBaseStructure
{
    public const PROPERTIES_DEFINITION = ['command' => ['required' => true], 'arguments' => [], 'workDoneToken' => []];

    /**
     * The identifier of the actual command handler.
     *
     * @var string
     */
    public string $command;

    /**
     * Arguments that the command should be invoked with.
     *
     * @var list<mixed>|null
     */
    public ?array $arguments;

    /**
     * An optional token that a server can use to report work done progress.
     *
     * @var int|string|null
     */
    public int|string|null $workDoneToken;

    /**
     * @param string $command the identifier of the actual command handler
     * @param list<mixed> $arguments arguments that the command should be invoked with
     * @param int|string $workDoneToken an optional token that a server can use to report work done progress
     */
    public function __construct(string $command, ?array $arguments = null, int|string|null $workDoneToken = null)
    {
        $this->command = $command;
        $this->arguments = $arguments;
        $this->workDoneToken = $workDoneToken;
    }

    /**
     * @param array<string,mixed> $array
     */
    public static function fromArray(array $array, bool $allowUnknownKeys = false): self
    {
        return Deserializer::fromArray(self::class, $array, $allowUnknownKeys);
    }
}
