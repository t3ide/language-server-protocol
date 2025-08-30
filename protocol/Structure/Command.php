<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structure;

use T3IDE\LanguageServerProtocol\Utility\Deserializer;

/**
 * Represents a reference to a command. Provides a title which
 * will be used to represent a command in the UI and, optionally,
 * an array of arguments which will be passed to the command handler
 * function when invoked.
 */
class Command extends LspBaseStructure
{
    public const PROPERTIES_DEFINITION = [
        'title' => ['required' => true],
        'command' => ['required' => true],
        'tooltip' => [],
        'arguments' => [],
    ];

    /**
     * Title of the command, like `save`.
     *
     * @var string
     */
    public string $title;

    /**
     * The identifier of the actual command handler.
     *
     * @var string
     */
    public string $command;

    /**
     * An optional tooltip.
     *
     * @since 3.18.0
     *
     * @proposed
     *
     * @todo is proposed and may be changed
     *
     * @var string|null
     */
    public ?string $tooltip;

    /**
     * Arguments that the command handler should be
     * invoked with.
     *
     * @var list<mixed>|null
     */
    public ?array $arguments;

    /**
     * @param string $title title of the command, like `save`
     * @param string $command the identifier of the actual command handler
     * @param string $tooltip an optional tooltip
     *
     * @since 3.18.0
     *
     * @proposed
     *
     * @param list<mixed> $arguments arguments that the command handler should be
     *                               invoked with
     */
    public function __construct(string $title, string $command, ?string $tooltip = null, ?array $arguments = null)
    {
        $this->title = $title;
        $this->command = $command;
        $this->tooltip = $tooltip;
        $this->arguments = $arguments;
    }

    /**
     * @param array<string,mixed> $array
     */
    public static function fromArray(array $array, bool $allowUnknownKeys = false): self
    {
        return Deserializer::fromArray(self::class, $array, $allowUnknownKeys);
    }
}
