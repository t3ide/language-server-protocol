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
class SemanticTokensRegistrationOptions extends TextDocumentRegistrationOptions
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
        'legend' => [
            'types' => [SemanticTokensLegend::class],
            'iterable' => false,
            'required' => true,
        ],
        'id' => [],
        'range' => [],
        'full' => [
            'types' => [SemanticTokensFullDelta::class],
            'iterable' => false,
            'required' => false,
        ],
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
     * The legend used by the server.
     *
     * @var SemanticTokensLegend
     */
    public SemanticTokensLegend $legend;

    /**
     * The id used to register the request. The id can be used to deregister
     * the request again. See also Registration#id.
     *
     * @var string|null
     */
    public ?string $id;

    /**
     * Server supports providing semantic tokens for a specific range
     * of a document.
     *
     * @var array<string,mixed>|bool|null
     */
    public bool|array|null $range;

    /**
     * Server supports providing semantic tokens for a full document.
     *
     * @var bool|SemanticTokensFullDelta|null
     */
    public bool|SemanticTokensFullDelta|null $full;

    /**
     * @var bool|null
     */
    public ?bool $workDoneProgress;

    /**
     * @param list<NotebookCellTextDocumentFilter|TextDocumentFilterLanguage|TextDocumentFilterPattern|TextDocumentFilterScheme> $documentSelector A document selector to identify the scope of the registration. If set to null
     *                                                                                                                                             the document selector provided on the client side will be used.
     * @param SemanticTokensLegend $legend The legend used by the server
     * @param string $id The id used to register the request. The id can be used to deregister
     *                   the request again. See also Registration#id.
     * @param array<string,mixed>|bool $range server supports providing semantic tokens for a specific range
     *                                        of a document
     * @param bool|SemanticTokensFullDelta $full server supports providing semantic tokens for a full document
     * @param bool $workDoneProgress
     */
    public function __construct(
        array $documentSelector,
        SemanticTokensLegend $legend,
        ?string $id = null,
        bool|array|null $range = null,
        bool|SemanticTokensFullDelta|null $full = null,
        ?bool $workDoneProgress = null,
    ) {
        $this->documentSelector = $documentSelector;
        $this->legend = $legend;
        $this->id = $id;
        $this->range = $range;
        $this->full = $full;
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
