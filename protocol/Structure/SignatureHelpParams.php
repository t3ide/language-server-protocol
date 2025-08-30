<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structure;

use T3IDE\LanguageServerProtocol\Utility\Deserializer;

/**
 * Parameters for a {@link SignatureHelpRequest}.
 */
class SignatureHelpParams extends TextDocumentPositionParams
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
        'context' => [
            'types' => [SignatureHelpContext::class],
            'iterable' => false,
            'required' => false,
        ],
        'workDoneToken' => [],
    ];

    /**
     * The text document.
     *
     * @var TextDocumentIdentifier
     */
    public TextDocumentIdentifier $textDocument;

    /**
     * The position inside the text document.
     *
     * @var Position
     */
    public Position $position;

    /**
     * The signature help context. This is only available if the client specifies
     * to send this using the client capability `textDocument.signatureHelp.contextSupport === true`.
     *
     * @since 3.15.0
     *
     * @var SignatureHelpContext|null
     */
    public ?SignatureHelpContext $context;

    /**
     * An optional token that a server can use to report work done progress.
     *
     * @var int|string|null
     */
    public int|string|null $workDoneToken;

    /**
     * @param TextDocumentIdentifier $textDocument the text document
     * @param Position $position the position inside the text document
     * @param SignatureHelpContext $context The signature help context. This is only available if the client specifies
     *                                      to send this using the client capability `textDocument.signatureHelp.contextSupport === true`
     *
     * @since 3.15.0
     *
     * @param int|string $workDoneToken an optional token that a server can use to report work done progress
     */
    public function __construct(
        TextDocumentIdentifier $textDocument,
        Position $position,
        ?SignatureHelpContext $context = null,
        int|string|null $workDoneToken = null,
    ) {
        $this->textDocument = $textDocument;
        $this->position = $position;
        $this->context = $context;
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
