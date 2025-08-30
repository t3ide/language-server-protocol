<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structure;

use T3IDE\LanguageServerProtocol\Utility\Deserializer;

/**
 * The publish diagnostic client capabilities.
 */
class PublishDiagnosticsClientCapabilities extends DiagnosticsCapabilities
{
    public const PROPERTIES_DEFINITION = [
        'versionSupport' => [],
        'relatedInformation' => [],
        'tagSupport' => [
            'types' => [ClientDiagnosticsTagOptions::class],
            'iterable' => false,
            'required' => false,
        ],
        'codeDescriptionSupport' => [],
        'dataSupport' => [],
    ];

    /**
     * Whether the client interprets the version property of the
     * `textDocument/publishDiagnostics` notification's parameter.
     *
     * @since 3.15.0
     *
     * @var bool|null
     */
    public ?bool $versionSupport;

    /**
     * Whether the clients accepts diagnostics with related information.
     *
     * @var bool|null
     */
    public ?bool $relatedInformation;

    /**
     * Client supports the tag property to provide meta data about a diagnostic.
     * Clients supporting tags have to handle unknown tags gracefully.
     *
     * @since 3.15.0
     *
     * @var ClientDiagnosticsTagOptions|null
     */
    public ?ClientDiagnosticsTagOptions $tagSupport;

    /**
     * Client supports a codeDescription property.
     *
     * @since 3.16.0
     *
     * @var bool|null
     */
    public ?bool $codeDescriptionSupport;

    /**
     * Whether code action supports the `data` property which is
     * preserved between a `textDocument/publishDiagnostics` and
     * `textDocument/codeAction` request.
     *
     * @since 3.16.0
     *
     * @var bool|null
     */
    public ?bool $dataSupport;

    /**
     * @param bool $versionSupport whether the client interprets the version property of the
     *                             `textDocument/publishDiagnostics` notification's parameter
     *
     * @since 3.15.0
     *
     * @param bool $relatedInformation whether the clients accepts diagnostics with related information
     * @param ClientDiagnosticsTagOptions $tagSupport Client supports the tag property to provide meta data about a diagnostic.
     *                                                Clients supporting tags have to handle unknown tags gracefully.
     *
     * @since 3.15.0
     *
     * @param bool $codeDescriptionSupport Client supports a codeDescription property
     *
     * @since 3.16.0
     *
     * @param bool $dataSupport whether code action supports the `data` property which is
     *                          preserved between a `textDocument/publishDiagnostics` and
     *                          `textDocument/codeAction` request
     *
     * @since 3.16.0
     */
    public function __construct(
        ?bool $versionSupport = null,
        ?bool $relatedInformation = null,
        ?ClientDiagnosticsTagOptions $tagSupport = null,
        ?bool $codeDescriptionSupport = null,
        ?bool $dataSupport = null,
    ) {
        $this->versionSupport = $versionSupport;
        $this->relatedInformation = $relatedInformation;
        $this->tagSupport = $tagSupport;
        $this->codeDescriptionSupport = $codeDescriptionSupport;
        $this->dataSupport = $dataSupport;
    }

    /**
     * @param array<string,mixed> $array
     */
    public static function fromArray(array $array, bool $allowUnknownKeys = false): self
    {
        return Deserializer::fromArray(self::class, $array, $allowUnknownKeys);
    }
}
