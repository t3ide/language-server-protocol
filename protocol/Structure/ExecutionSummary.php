<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structure;

use T3IDE\LanguageServerProtocol\Utility\Deserializer;

class ExecutionSummary extends LspBaseStructure
{
    public const PROPERTIES_DEFINITION = ['executionOrder' => ['required' => true], 'success' => []];

    /**
     * A strict monotonically increasing value
     * indicating the execution order of a cell
     * inside a notebook.
     *
     * @var int<0,max>
     */
    public int $executionOrder;

    /**
     * Whether the execution was successful or
     * not if known by the client.
     *
     * @var bool|null
     */
    public ?bool $success;

    /**
     * @param int<0,max> $executionOrder a strict monotonically increasing value
     *                                   indicating the execution order of a cell
     *                                   inside a notebook
     * @param bool $success whether the execution was successful or
     *                      not if known by the client
     */
    public function __construct(int $executionOrder, ?bool $success = null)
    {
        $this->executionOrder = $executionOrder;
        $this->success = $success;
    }

    /**
     * @param array<string,mixed> $array
     */
    public static function fromArray(array $array, bool $allowUnknownKeys = false): self
    {
        return Deserializer::fromArray(self::class, $array, $allowUnknownKeys);
    }
}
