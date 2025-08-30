<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structure;

use T3IDE\LanguageServerProtocol\Utility\Deserializer;

/**
 * Parameters of the document diagnostic request.
 *
 * @since 3.17.0
 */
class DocumentDiagnosticParams extends LspBaseStructure
{
    public const PROPERTIES_DEFINITION = [
        'textDocument' => [
            'types' => [TextDocumentIdentifier::class],
            'iterable' => false,
            'required' => true,
        ],
        'identifier' => [],
        'previousResultId' => [],
        'workDoneToken' => [],
        'partialResultToken' => [],
    ];

    /**
     * The text document.
     *
     * @var TextDocumentIdentifier
     */
    public TextDocumentIdentifier $textDocument;

    /**
     * The additional identifier  provided during registration.
     *
     * @var string|null
     */
    public ?string $identifier;

    /**
     * The result id of a previous response if provided.
     *
     * @var string|null
     */
    public ?string $previousResultId;

    /**
     * An optional token that a server can use to report work done progress.
     *
     * @var int|string|null
     */
    public int|string|null $workDoneToken;

    /**
     * An optional token that a server can use to report partial results (e.g. streaming) to
     * the client.
     *
     * @var int|string|null
     */
    public int|string|null $partialResultToken;

    /**
     * @param TextDocumentIdentifier $textDocument the text document
     * @param string $identifier the additional identifier  provided during registration
     * @param string $previousResultId the result id of a previous response if provided
     * @param int|string $workDoneToken an optional token that a server can use to report work done progress
     * @param int|string $partialResultToken An optional token that a server can use to report partial results (e.g. streaming) to
     *                                       the client.
     */
    public function __construct(
        TextDocumentIdentifier $textDocument,
        ?string $identifier = null,
        ?string $previousResultId = null,
        int|string|null $workDoneToken = null,
        int|string|null $partialResultToken = null,
    ) {
        $this->textDocument = $textDocument;
        $this->identifier = $identifier;
        $this->previousResultId = $previousResultId;
        $this->workDoneToken = $workDoneToken;
        $this->partialResultToken = $partialResultToken;
    }

    /**
     * @param array<string,mixed> $array
     */
    public static function fromArray(array $array, bool $allowUnknownKeys = false): self
    {
        return Deserializer::fromArray(self::class, $array, $allowUnknownKeys);
    }
}
