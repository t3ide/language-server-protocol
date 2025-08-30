<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structure;

use T3IDE\LanguageServerProtocol\Enumeration\TextDocumentSyncKind;
use T3IDE\LanguageServerProtocol\Utility\Deserializer;

/**
 * Describe options to be used when registered for text document change events.
 */
class TextDocumentChangeRegistrationOptions extends TextDocumentRegistrationOptions
{
    public const PROPERTIES_DEFINITION = [
        'syncKind' => [
            'enum' => TextDocumentSyncKind::class,
            'iterable' => false,
            'required' => true,
        ],
        'documentSelector' => [
            'types' => [
                TextDocumentFilterLanguage::class,
                TextDocumentFilterScheme::class,
                TextDocumentFilterPattern::class,
                NotebookCellTextDocumentFilter::class,
            ],
            'iterable' => true,
            'required' => true,
        ],
    ];

    /**
     * How documents are synced to the server.
     *
     * @var TextDocumentSyncKind
     */
    public TextDocumentSyncKind $syncKind;

    /**
     * A document selector to identify the scope of the registration. If set to null
     * the document selector provided on the client side will be used.
     *
     * @var list<NotebookCellTextDocumentFilter|TextDocumentFilterLanguage|TextDocumentFilterPattern|TextDocumentFilterScheme>
     */
    public array $documentSelector;

    /**
     * @param TextDocumentSyncKind $syncKind how documents are synced to the server
     * @param list<NotebookCellTextDocumentFilter|TextDocumentFilterLanguage|TextDocumentFilterPattern|TextDocumentFilterScheme> $documentSelector A document selector to identify the scope of the registration. If set to null
     *                                                                                                                                             the document selector provided on the client side will be used.
     */
    public function __construct(
        TextDocumentSyncKind $syncKind,
        array $documentSelector,
    ) {
        $this->syncKind = $syncKind;
        $this->documentSelector = $documentSelector;
    }

    /**
     * @param array<string,mixed> $array
     */
    public static function fromArray(array $array, bool $allowUnknownKeys = false): self
    {
        return Deserializer::fromArray(self::class, $array, $allowUnknownKeys);
    }
}
