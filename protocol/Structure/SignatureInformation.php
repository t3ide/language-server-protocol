<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structure;

use T3IDE\LanguageServerProtocol\Utility\Deserializer;

/**
 * Represents the signature of something callable. A signature
 * can have a label, like a function-name, a doc-comment, and
 * a set of parameters.
 */
class SignatureInformation extends LspBaseStructure
{
    public const PROPERTIES_DEFINITION = [
        'label' => ['required' => true],
        'documentation' => [
            'types' => [MarkupContent::class],
            'iterable' => false,
            'required' => false,
        ],
        'parameters' => [
            'types' => [ParameterInformation::class],
            'iterable' => true,
            'required' => false,
        ],
        'activeParameter' => [],
    ];

    /**
     * The label of this signature. Will be shown in
     * the UI.
     *
     * @var string
     */
    public string $label;

    /**
     * The human-readable doc-comment of this signature. Will be shown
     * in the UI but can be omitted.
     *
     * @var MarkupContent|string|null
     */
    public string|MarkupContent|null $documentation;

    /**
     * The parameters of this signature.
     *
     * @var list<ParameterInformation>|null
     */
    public ?array $parameters;

    /**
     * The index of the active parameter.
     *
     * If `null`, no parameter of the signature is active (for example a named
     * argument that does not match any declared parameters). This is only valid
     * if the client specifies the client capability
     * `textDocument.signatureHelp.noActiveParameterSupport === true`
     *
     * If provided (or `null`), this is used in place of
     * `SignatureHelp.activeParameter`.
     *
     * @since 3.16.0
     *
     * @var int<0,max>|null
     */
    public ?int $activeParameter;

    /**
     * @param string $label The label of this signature. Will be shown in
     *                      the UI.
     * @param MarkupContent|string $documentation The human-readable doc-comment of this signature. Will be shown
     *                                            in the UI but can be omitted.
     * @param list<ParameterInformation> $parameters the parameters of this signature
     * @param int<0,max> $activeParameter The index of the active parameter.
     *
     * If `null`, no parameter of the signature is active (for example a named
     * argument that does not match any declared parameters). This is only valid
     * if the client specifies the client capability
     * `textDocument.signatureHelp.noActiveParameterSupport === true`
     *
     * If provided (or `null`), this is used in place of
     * `SignatureHelp.activeParameter`.
     *
     * @since 3.16.0
     */
    public function __construct(
        string $label,
        string|MarkupContent|null $documentation = null,
        ?array $parameters = null,
        ?int $activeParameter = null,
    ) {
        $this->label = $label;
        $this->documentation = $documentation;
        $this->parameters = $parameters;
        $this->activeParameter = $activeParameter;
    }

    /**
     * @param array<string,mixed> $array
     */
    public static function fromArray(array $array, bool $allowUnknownKeys = false): self
    {
        return Deserializer::fromArray(self::class, $array, $allowUnknownKeys);
    }
}
