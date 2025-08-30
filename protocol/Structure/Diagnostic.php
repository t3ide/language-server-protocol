<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structure;

use T3IDE\LanguageServerProtocol\Enumeration\DiagnosticSeverity;
use T3IDE\LanguageServerProtocol\Enumeration\DiagnosticTag;
use T3IDE\LanguageServerProtocol\Utility\Deserializer;

/**
 * Represents a diagnostic, such as a compiler error or warning. Diagnostic objects
 * are only valid in the scope of a resource.
 */
class Diagnostic extends LspBaseStructure
{
    public const PROPERTIES_DEFINITION = [
        'range' => [
            'types' => [Range::class],
            'iterable' => false,
            'required' => true,
        ],
        'message' => ['required' => true],
        'severity' => [
            'enum' => DiagnosticSeverity::class,
            'iterable' => false,
            'required' => false,
        ],
        'code' => [],
        'codeDescription' => [
            'types' => [CodeDescription::class],
            'iterable' => false,
            'required' => false,
        ],
        'source' => [],
        'tags' => [],
        'relatedInformation' => [
            'types' => [DiagnosticRelatedInformation::class],
            'iterable' => true,
            'required' => false,
        ],
        'data' => [],
    ];

    /**
     * The range at which the message applies.
     *
     * @var Range
     */
    public Range $range;

    /**
     * The diagnostic's message. It usually appears in the user interface.
     *
     * @var string
     */
    public string $message;

    /**
     * The diagnostic's severity. To avoid interpretation mismatches when a
     * server is used with different clients it is highly recommended that servers
     * always provide a severity value.
     *
     * @var DiagnosticSeverity|null
     */
    public ?DiagnosticSeverity $severity;

    /**
     * The diagnostic's code, which usually appear in the user interface.
     *
     * @var int|string|null
     */
    public int|string|null $code;

    /**
     * An optional property to describe the error code.
     * Requires the code field (above) to be present/not null.
     *
     * @since 3.16.0
     *
     * @var CodeDescription|null
     */
    public ?CodeDescription $codeDescription;

    /**
     * A human-readable string describing the source of this
     * diagnostic, e.g. 'typescript' or 'super lint'. It usually
     * appears in the user interface.
     *
     * @var string|null
     */
    public ?string $source;

    /**
     * Additional metadata about the diagnostic.
     *
     * @since 3.15.0
     *
     * @var list<DiagnosticTag>|null
     */
    public ?array $tags;

    /**
     * An array of related diagnostic information, e.g. when symbol-names within
     * a scope collide all definitions can be marked via this property.
     *
     * @var list<DiagnosticRelatedInformation>|null
     */
    public ?array $relatedInformation;

    /**
     * A data entry field that is preserved between a `textDocument/publishDiagnostics`
     * notification and `textDocument/codeAction` request.
     *
     * @since 3.16.0
     *
     * @var mixed|null
     */
    public mixed $data;

    /**
     * @param Range $range The range at which the message applies
     * @param string $message The diagnostic's message. It usually appears in the user interface
     * @param DiagnosticSeverity $severity The diagnostic's severity. To avoid interpretation mismatches when a
     *                                     server is used with different clients it is highly recommended that servers
     *                                     always provide a severity value.
     * @param int|string $code the diagnostic's code, which usually appear in the user interface
     * @param CodeDescription $codeDescription An optional property to describe the error code.
     *                                         Requires the code field (above) to be present/not null.
     *
     * @since 3.16.0
     *
     * @param string $source A human-readable string describing the source of this
     *                       diagnostic, e.g. 'typescript' or 'super lint'. It usually
     *                       appears in the user interface.
     * @param list<DiagnosticTag> $tags additional metadata about the diagnostic
     *
     * @since 3.15.0
     *
     * @param list<DiagnosticRelatedInformation> $relatedInformation An array of related diagnostic information, e.g. when symbol-names within
     *                                                               a scope collide all definitions can be marked via this property.
     * @param mixed $data a data entry field that is preserved between a `textDocument/publishDiagnostics`
     *                    notification and `textDocument/codeAction` request
     *
     * @since 3.16.0
     */
    public function __construct(
        Range $range,
        string $message,
        ?DiagnosticSeverity $severity = null,
        int|string|null $code = null,
        ?CodeDescription $codeDescription = null,
        ?string $source = null,
        ?array $tags = null,
        ?array $relatedInformation = null,
        mixed $data = null,
    ) {
        $this->range = $range;
        $this->message = $message;
        $this->severity = $severity;
        $this->code = $code;
        $this->codeDescription = $codeDescription;
        $this->source = $source;
        $this->tags = $tags;
        $this->relatedInformation = $relatedInformation;
        $this->data = $data;
    }

    /**
     * @param array<string,mixed> $array
     */
    public static function fromArray(array $array, bool $allowUnknownKeys = false): self
    {
        return Deserializer::fromArray(self::class, $array, $allowUnknownKeys);
    }
}
