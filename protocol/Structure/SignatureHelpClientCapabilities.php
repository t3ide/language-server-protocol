<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structure;

use T3IDE\LanguageServerProtocol\Utility\Deserializer;

/**
 * Client Capabilities for a {@link SignatureHelpRequest}.
 */
class SignatureHelpClientCapabilities extends LspBaseStructure
{
    public const PROPERTIES_DEFINITION = [
        'dynamicRegistration' => [],
        'signatureInformation' => [
            'types' => [ClientSignatureInformationOptions::class],
            'iterable' => false,
            'required' => false,
        ],
        'contextSupport' => [],
    ];

    /**
     * Whether signature help supports dynamic registration.
     *
     * @var bool|null
     */
    public ?bool $dynamicRegistration;

    /**
     * The client supports the following `SignatureInformation`
     * specific properties.
     *
     * @var ClientSignatureInformationOptions|null
     */
    public ?ClientSignatureInformationOptions $signatureInformation;

    /**
     * The client supports to send additional context information for a
     * `textDocument/signatureHelp` request. A client that opts into
     * contextSupport will also support the `retriggerCharacters` on
     * `SignatureHelpOptions`.
     *
     * @since 3.15.0
     *
     * @var bool|null
     */
    public ?bool $contextSupport;

    /**
     * @param bool $dynamicRegistration whether signature help supports dynamic registration
     * @param ClientSignatureInformationOptions $signatureInformation the client supports the following `SignatureInformation`
     *                                                                specific properties
     * @param bool $contextSupport The client supports to send additional context information for a
     *                             `textDocument/signatureHelp` request. A client that opts into
     *                             contextSupport will also support the `retriggerCharacters` on
     *                             `SignatureHelpOptions`.
     *
     * @since 3.15.0
     */
    public function __construct(
        ?bool $dynamicRegistration = null,
        ?ClientSignatureInformationOptions $signatureInformation = null,
        ?bool $contextSupport = null,
    ) {
        $this->dynamicRegistration = $dynamicRegistration;
        $this->signatureInformation = $signatureInformation;
        $this->contextSupport = $contextSupport;
    }

    /**
     * @param array<string,mixed> $array
     */
    public static function fromArray(array $array, bool $allowUnknownKeys = false): self
    {
        return Deserializer::fromArray(self::class, $array, $allowUnknownKeys);
    }
}
