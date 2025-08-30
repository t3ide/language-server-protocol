<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structure;

use T3IDE\LanguageServerProtocol\Utility\Deserializer;

/**
 * A code lens represents a {@link Command command} that should be shown along with
 * source text, like the number of references, a way to run tests, etc.
 *
 * A code lens is _unresolved_ when no command is associated to it. For performance
 * reasons the creation of a code lens and resolving should be done in two stages.
 */
class CodeLens extends LspBaseStructure
{
    public const PROPERTIES_DEFINITION = [
        'range' => [
            'types' => [Range::class],
            'iterable' => false,
            'required' => true,
        ],
        'command' => [
            'types' => [Command::class],
            'iterable' => false,
            'required' => false,
        ],
        'data' => [],
    ];

    /**
     * The range in which this code lens is valid. Should only span a single line.
     *
     * @var Range
     */
    public Range $range;

    /**
     * The command this code lens represents.
     *
     * @var Command|null
     */
    public ?Command $command;

    /**
     * A data entry field that is preserved on a code lens item between
     * a {@link CodeLensRequest} and a {@link CodeLensResolveRequest}.
     *
     * @var mixed|null
     */
    public mixed $data;

    /**
     * @param Range $range The range in which this code lens is valid. Should only span a single line.
     * @param Command $command the command this code lens represents
     * @param mixed $data A data entry field that is preserved on a code lens item between
     *                    a {@link CodeLensRequest} and a {@link CodeLensResolveRequest}
     */
    public function __construct(Range $range, ?Command $command = null, mixed $data = null)
    {
        $this->range = $range;
        $this->command = $command;
        $this->data = $data;
    }

    /**
     * @param array<string,mixed> $array
     */
    public static function fromArray(array $array, bool $allowUnknownKeys = false): self
    {
        return Deserializer::fromArray(self::class, $array, $allowUnknownKeys);
    }
}
