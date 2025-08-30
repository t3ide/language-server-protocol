<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structure;

use T3IDE\LanguageServerProtocol\Utility\Deserializer;

/**
 * Diagnostic registration options.
 *
 * @since 3.17.0
 */
class DiagnosticRegistrationOptions extends TextDocumentRegistrationOptions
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
        'interFileDependencies' => ['required' => true],
        'workspaceDiagnostics' => ['required' => true],
        'id' => [],
        'identifier' => [],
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
     * Whether the language has inter file dependencies meaning that
     * editing code in one file can result in a different diagnostic
     * set in another file. Inter file dependencies are common for
     * most programming languages and typically uncommon for linters.
     *
     * @var bool
     */
    public bool $interFileDependencies;

    /**
     * The server provides support for workspace diagnostics as well.
     *
     * @var bool
     */
    public bool $workspaceDiagnostics;

    /**
     * The id used to register the request. The id can be used to deregister
     * the request again. See also Registration#id.
     *
     * @var string|null
     */
    public ?string $id;

    /**
     * An optional identifier under which the diagnostics are
     * managed by the client.
     *
     * @var string|null
     */
    public ?string $identifier;

    /**
     * @var bool|null
     */
    public ?bool $workDoneProgress;

    /**
     * @param list<NotebookCellTextDocumentFilter|TextDocumentFilterLanguage|TextDocumentFilterPattern|TextDocumentFilterScheme> $documentSelector A document selector to identify the scope of the registration. If set to null
     *                                                                                                                                             the document selector provided on the client side will be used.
     * @param bool $interFileDependencies Whether the language has inter file dependencies meaning that
     *                                    editing code in one file can result in a different diagnostic
     *                                    set in another file. Inter file dependencies are common for
     *                                    most programming languages and typically uncommon for linters.
     * @param bool $workspaceDiagnostics the server provides support for workspace diagnostics as well
     * @param string $id The id used to register the request. The id can be used to deregister
     *                   the request again. See also Registration#id.
     * @param string $identifier an optional identifier under which the diagnostics are
     *                           managed by the client
     * @param bool $workDoneProgress
     */
    public function __construct(
        array $documentSelector,
        bool $interFileDependencies,
        bool $workspaceDiagnostics,
        ?string $id = null,
        ?string $identifier = null,
        ?bool $workDoneProgress = null,
    ) {
        $this->documentSelector = $documentSelector;
        $this->interFileDependencies = $interFileDependencies;
        $this->workspaceDiagnostics = $workspaceDiagnostics;
        $this->id = $id;
        $this->identifier = $identifier;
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
