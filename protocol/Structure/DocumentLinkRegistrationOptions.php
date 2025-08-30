<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structure;

use T3IDE\LanguageServerProtocol\Utility\Deserializer;

/**
 * Registration options for a {@link DocumentLinkRequest}.
 */
class DocumentLinkRegistrationOptions extends TextDocumentRegistrationOptions
{
    public const PROPERTIES_DEFINITION = [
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
        'resolveProvider' => [],
        'workDoneProgress' => [],
    ];

    /**
     * A document selector to identify the scope of the registration. If set to null
     * the document selector provided on the client side will be used.
     *
     * @var list<NotebookCellTextDocumentFilter|TextDocumentFilterLanguage|TextDocumentFilterPattern|TextDocumentFilterScheme>
     */
    public array $documentSelector;

    /**
     * Document links have a resolve provider as well.
     *
     * @var bool|null
     */
    public ?bool $resolveProvider;

    /**
     * @var bool|null
     */
    public ?bool $workDoneProgress;

    /**
     * @param list<NotebookCellTextDocumentFilter|TextDocumentFilterLanguage|TextDocumentFilterPattern|TextDocumentFilterScheme> $documentSelector A document selector to identify the scope of the registration. If set to null
     *                                                                                                                                             the document selector provided on the client side will be used.
     * @param bool $resolveProvider document links have a resolve provider as well
     * @param bool $workDoneProgress
     */
    public function __construct(array $documentSelector, ?bool $resolveProvider = null, ?bool $workDoneProgress = null)
    {
        $this->documentSelector = $documentSelector;
        $this->resolveProvider = $resolveProvider;
        $this->workDoneProgress = $workDoneProgress;
    }

    /**
     * @param array<string,mixed> $array
     */
    public static function fromArray(array $array, bool $allowUnknownKeys = false): self
    {
        return Deserializer::fromArray(self::class, $array, $allowUnknownKeys);
    }
}
