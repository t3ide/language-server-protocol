<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structure;

use T3IDE\LanguageServerProtocol\Utility\Deserializer;

/**
 * Describes textual changes on a text document. A TextDocumentEdit describes all changes
 * on a document version Si and after they are applied move the document to version Si+1.
 * So the creator of a TextDocumentEdit doesn't need to sort the array of edits or do any
 * kind of ordering. However the edits must be non overlapping.
 */
class TextDocumentEdit extends LspBaseStructure
{
    public const PROPERTIES_DEFINITION = [
        'textDocument' => [
            'types' => [OptionalVersionedTextDocumentIdentifier::class],
            'iterable' => false,
            'required' => true,
        ],
        'edits' => [
            'types' => [
                TextEdit::class,
                AnnotatedTextEdit::class,
                SnippetTextEdit::class,
            ],
            'iterable' => true,
            'required' => true,
        ],
    ];

    /**
     * The text document to change.
     *
     * @var OptionalVersionedTextDocumentIdentifier
     */
    public OptionalVersionedTextDocumentIdentifier $textDocument;

    /**
     * The edits to be applied.
     *
     * @since 3.16.0 - support for AnnotatedTextEdit. This is guarded using a
     * client capability.
     * @since 3.18.0 - support for SnippetTextEdit. This is guarded using a
     * client capability.
     *
     * @var list<AnnotatedTextEdit|SnippetTextEdit|TextEdit>
     */
    public array $edits;

    /**
     * @param OptionalVersionedTextDocumentIdentifier $textDocument the text document to change
     * @param list<AnnotatedTextEdit|SnippetTextEdit|TextEdit> $edits the edits to be applied
     *
     * @since 3.16.0 - support for AnnotatedTextEdit. This is guarded using a
     * client capability.
     * @since 3.18.0 - support for SnippetTextEdit. This is guarded using a
     * client capability.
     */
    public function __construct(OptionalVersionedTextDocumentIdentifier $textDocument, array $edits)
    {
        $this->textDocument = $textDocument;
        $this->edits = $edits;
    }

    /**
     * @param array<string,mixed> $array
     */
    public static function fromArray(array $array, bool $allowUnknownKeys = false): self
    {
        return Deserializer::fromArray(self::class, $array, $allowUnknownKeys);
    }
}
