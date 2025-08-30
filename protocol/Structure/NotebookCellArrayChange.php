<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structure;

use T3IDE\LanguageServerProtocol\Utility\Deserializer;

/**
 * A change describing how to move a `NotebookCell`
 * array from state S to S'.
 *
 * @since 3.17.0
 */
class NotebookCellArrayChange extends LspBaseStructure
{
    public const PROPERTIES_DEFINITION = [
        'start' => ['required' => true],
        'deleteCount' => ['required' => true],
        'cells' => [
            'types' => [NotebookCell::class],
            'iterable' => true,
            'required' => false,
        ],
    ];

    /**
     * The start oftest of the cell that changed.
     *
     * @var int<0,max>
     */
    public int $start;

    /**
     * The deleted cells.
     *
     * @var int<0,max>
     */
    public int $deleteCount;

    /**
     * The new cells, if any.
     *
     * @var list<NotebookCell>|null
     */
    public ?array $cells;

    /**
     * @param int<0,max> $start the start oftest of the cell that changed
     * @param int<0,max> $deleteCount The deleted cells
     * @param list<NotebookCell> $cells The new cells, if any
     */
    public function __construct(int $start, int $deleteCount, ?array $cells = null)
    {
        $this->start = $start;
        $this->deleteCount = $deleteCount;
        $this->cells = $cells;
    }

    /**
     * @param array<string,mixed> $array
     */
    public static function fromArray(array $array, bool $allowUnknownKeys = false): self
    {
        return Deserializer::fromArray(self::class, $array, $allowUnknownKeys);
    }
}
