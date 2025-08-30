<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structure;

use T3IDE\LanguageServerProtocol\Utility\Deserializer;

/**
 * Client capabilities specific to diagnostic pull requests.
 *
 * @since 3.17.0
 */
class DiagnosticClientCapabilities extends DiagnosticsCapabilities
{
    public const PROPERTIES_DEFINITION = [
        'dynamicRegistration' => [],
        'relatedDocumentSupport' => [],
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
     * Whether implementation supports dynamic registration. If this is set to `true`
     * the client supports the new `(TextDocumentRegistrationOptions & StaticRegistrationOptions)`
     * return value for the corresponding server capability as well.
     *
     * @var bool|null
     */
    public ?bool $dynamicRegistration;

    /**
     * Whether the clients supports related documents for document diagnostic pulls.
     *
     * @var bool|null
     */
    public ?bool $relatedDocumentSupport;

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
     * @param bool $dynamicRegistration Whether implementation supports dynamic registration. If this is set to `true`
     *                                  the client supports the new `(TextDocumentRegistrationOptions & StaticRegistrationOptions)`
     *                                  return value for the corresponding server capability as well.
     * @param bool $relatedDocumentSupport whether the clients supports related documents for document diagnostic pulls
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
        ?bool $dynamicRegistration = null,
        ?bool $relatedDocumentSupport = null,
        ?bool $relatedInformation = null,
        ?ClientDiagnosticsTagOptions $tagSupport = null,
        ?bool $codeDescriptionSupport = null,
        ?bool $dataSupport = null,
    ) {
        $this->dynamicRegistration = $dynamicRegistration;
        $this->relatedDocumentSupport = $relatedDocumentSupport;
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
