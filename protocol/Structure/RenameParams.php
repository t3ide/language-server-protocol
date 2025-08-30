<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structure;

use T3IDE\LanguageServerProtocol\Utility\Deserializer;

/**
 * The parameters of a {@link RenameRequest}.
 */
class RenameParams extends LspBaseStructure
{
    public const PROPERTIES_DEFINITION = [
        'textDocument' => [
            'types' => [TextDocumentIdentifier::class],
            'iterable' => false,
            'required' => true,
        ],
        'position' => [
            'types' => [Position::class],
            'iterable' => false,
            'required' => true,
        ],
        'newName' => ['required' => true],
        'workDoneToken' => [],
    ];

    /**
     * The document to rename.
     *
     * @var TextDocumentIdentifier
     */
    public TextDocumentIdentifier $textDocument;

    /**
     * The position at which this request was sent.
     *
     * @var Position
     */
    public Position $position;

    /**
     * The new name of the symbol. If the given name is not valid the
     * request must return a {@link ResponseError} with an
     * appropriate message set.
     *
     * @var string
     */
    public string $newName;

    /**
     * An optional token that a server can use to report work done progress.
     *
     * @var int|string|null
     */
    public int|string|null $workDoneToken;

    /**
     * @param TextDocumentIdentifier $textDocument the document to rename
     * @param Position $position the position at which this request was sent
     * @param string $newName The new name of the symbol. If the given name is not valid the
     *                        request must return a {@link ResponseError} with an
     *                        appropriate message set.
     * @param int|string $workDoneToken an optional token that a server can use to report work done progress
     */
    public function __construct(
        TextDocumentIdentifier $textDocument,
        Position $position,
        string $newName,
        int|string|null $workDoneToken = null,
    ) {
        $this->textDocument = $textDocument;
        $this->position = $position;
        $this->newName = $newName;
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
