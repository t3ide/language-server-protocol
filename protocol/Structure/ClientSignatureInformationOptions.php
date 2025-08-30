<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structure;

use T3IDE\LanguageServerProtocol\Enumeration\MarkupKind;
use T3IDE\LanguageServerProtocol\Utility\Deserializer;

/**
 * @since 3.18.0
 */
class ClientSignatureInformationOptions extends LspBaseStructure
{
    public const PROPERTIES_DEFINITION = [
        'documentationFormat' => [],
        'parameterInformation' => [
            'types' => [ClientSignatureParameterInformationOptions::class],
            'iterable' => false,
            'required' => false,
        ],
        'activeParameterSupport' => [],
        'noActiveParameterSupport' => [],
    ];

    /**
     * Client supports the following content formats for the documentation
     * property. The order describes the preferred format of the client.
     *
     * @var list<MarkupKind>|null
     */
    public ?array $documentationFormat;

    /**
     * Client capabilities specific to parameter information.
     *
     * @var ClientSignatureParameterInformationOptions|null
     */
    public ?ClientSignatureParameterInformationOptions $parameterInformation;

    /**
     * The client supports the `activeParameter` property on `SignatureInformation`
     * literal.
     *
     * @since 3.16.0
     *
     * @var bool|null
     */
    public ?bool $activeParameterSupport;

    /**
     * The client supports the `activeParameter` property on
     * `SignatureHelp`/`SignatureInformation` being set to `null` to
     * indicate that no parameter should be active.
     *
     * @since 3.18.0
     *
     * @proposed
     *
     * @todo is proposed and may be changed
     *
     * @var bool|null
     */
    public ?bool $noActiveParameterSupport;

    /**
     * @param list<MarkupKind> $documentationFormat Client supports the following content formats for the documentation
     *                                              property. The order describes the preferred format of the client.
     * @param ClientSignatureParameterInformationOptions $parameterInformation client capabilities specific to parameter information
     * @param bool $activeParameterSupport the client supports the `activeParameter` property on `SignatureInformation`
     *                                     literal
     *
     * @since 3.16.0
     *
     * @param bool $noActiveParameterSupport the client supports the `activeParameter` property on
     *                                       `SignatureHelp`/`SignatureInformation` being set to `null` to
     *                                       indicate that no parameter should be active
     *
     * @since 3.18.0
     *
     * @proposed
     */
    public function __construct(
        ?array $documentationFormat = null,
        ?ClientSignatureParameterInformationOptions $parameterInformation = null,
        ?bool $activeParameterSupport = null,
        ?bool $noActiveParameterSupport = null,
    ) {
        $this->documentationFormat = $documentationFormat;
        $this->parameterInformation = $parameterInformation;
        $this->activeParameterSupport = $activeParameterSupport;
        $this->noActiveParameterSupport = $noActiveParameterSupport;
    }

    /**
     * @param array<string,mixed> $array
     */
    public static function fromArray(array $array, bool $allowUnknownKeys = false): self
    {
        return Deserializer::fromArray(self::class, $array, $allowUnknownKeys);
    }
}
