<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structure;

use T3IDE\LanguageServerProtocol\Utility\Deserializer;

/**
 * @since 3.16.0
 */
class SemanticTokensEdit extends LspBaseStructure
{
    public const PROPERTIES_DEFINITION = [
        'start' => ['required' => true],
        'deleteCount' => ['required' => true],
        'data' => [],
    ];

    /**
     * The start offset of the edit.
     *
     * @var int<0,max>
     */
    public int $start;

    /**
     * The count of elements to remove.
     *
     * @var int<0,max>
     */
    public int $deleteCount;

    /**
     * The elements to insert.
     *
     * @var list<int<0,max>>|null
     */
    public ?array $data;

    /**
     * @param int<0,max> $start the start offset of the edit
     * @param int<0,max> $deleteCount the count of elements to remove
     * @param list<int<0,max>> $data the elements to insert
     */
    public function __construct(int $start, int $deleteCount, ?array $data = null)
    {
        $this->start = $start;
        $this->deleteCount = $deleteCount;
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
