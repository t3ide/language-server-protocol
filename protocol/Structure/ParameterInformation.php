<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structure;

use T3IDE\LanguageServerProtocol\Utility\Deserializer;

/**
 * Represents a parameter of a callable-signature. A parameter can
 * have a label and a doc-comment.
 */
class ParameterInformation extends LspBaseStructure
{
    public const PROPERTIES_DEFINITION = [
        'label' => ['required' => true],
        'documentation' => [
            'types' => [MarkupContent::class],
            'iterable' => false,
            'required' => false,
        ],
    ];

    /**
     * The label of this parameter information.
     *
     * Either a string or an inclusive start and exclusive end offsets within its containing
     * signature label. (see SignatureInformation.label). The offsets are based on a UTF-16
     * string representation as `Position` and `Range` does.
     *
     * To avoid ambiguities a server should use the [start, end] offset value instead of using
     * a substring. Whether a client support this is controlled via `labelOffsetSupport` client
     * capability.
     *
     * *Note*: a label of type string should be a substring of its containing signature label.
     * Its intended use case is to highlight the parameter label part in the `SignatureInformation.label`.
     *
     * @var array{int<0,max>,int<0,max>}|string
     */
    public string|array $label;

    /**
     * The human-readable doc-comment of this parameter. Will be shown
     * in the UI but can be omitted.
     *
     * @var MarkupContent|string|null
     */
    public string|MarkupContent|null $documentation;

    /**
     * @param array{int<0,max>,int<0,max>}|string $label The label of this parameter information.
     *
     * Either a string or an inclusive start and exclusive end offsets within its containing
     * signature label. (see SignatureInformation.label). The offsets are based on a UTF-16
     * string representation as `Position` and `Range` does.
     *
     * To avoid ambiguities a server should use the [start, end] offset value instead of using
     * a substring. Whether a client support this is controlled via `labelOffsetSupport` client
     * capability.
     *
     * *Note*: a label of type string should be a substring of its containing signature label.
     * Its intended use case is to highlight the parameter label part in the `SignatureInformation.label`.
     * @param MarkupContent|string $documentation The human-readable doc-comment of this parameter. Will be shown
     *                                            in the UI but can be omitted.
     */
    public function __construct(string|array $label, string|MarkupContent|null $documentation = null)
    {
        $this->label = $label;
        $this->documentation = $documentation;
    }

    /**
     * @param array<string,mixed> $array
     */
    public static function fromArray(array $array, bool $allowUnknownKeys = false): self
    {
        return Deserializer::fromArray(self::class, $array, $allowUnknownKeys);
    }
}
