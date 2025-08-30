<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structure;

use T3IDE\LanguageServerProtocol\Utility\Deserializer;

/**
 * The parameters of a {@link DocumentOnTypeFormattingRequest}.
 */
class DocumentOnTypeFormattingParams extends LspBaseStructure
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
        'ch' => ['required' => true],
        'options' => [
            'types' => [FormattingOptions::class],
            'iterable' => false,
            'required' => true,
        ],
    ];

    /**
     * The document to format.
     *
     * @var TextDocumentIdentifier
     */
    public TextDocumentIdentifier $textDocument;

    /**
     * The position around which the on type formatting should happen.
     * This is not necessarily the exact position where the character denoted
     * by the property `ch` got typed.
     *
     * @var Position
     */
    public Position $position;

    /**
     * The character that has been typed that triggered the formatting
     * on type request. That is not necessarily the last character that
     * got inserted into the document since the client could auto insert
     * characters as well (e.g. like automatic brace completion).
     *
     * @var string
     */
    public string $ch;

    /**
     * The formatting options.
     *
     * @var FormattingOptions
     */
    public FormattingOptions $options;

    /**
     * @param TextDocumentIdentifier $textDocument the document to format
     * @param Position $position The position around which the on type formatting should happen.
     *                           This is not necessarily the exact position where the character denoted
     *                           by the property `ch` got typed.
     * @param string $ch The character that has been typed that triggered the formatting
     *                   on type request. That is not necessarily the last character that
     *                   got inserted into the document since the client could auto insert
     *                   characters as well (e.g. like automatic brace completion).
     * @param FormattingOptions $options the formatting options
     */
    public function __construct(
        TextDocumentIdentifier $textDocument,
        Position $position,
        string $ch,
        FormattingOptions $options,
    ) {
        $this->textDocument = $textDocument;
        $this->position = $position;
        $this->ch = $ch;
        $this->options = $options;
    }

    /**
     * @param array<string,mixed> $array
     */
    public static function fromArray(array $array, bool $allowUnknownKeys = false): self
    {
        return Deserializer::fromArray(self::class, $array, $allowUnknownKeys);
    }
}
