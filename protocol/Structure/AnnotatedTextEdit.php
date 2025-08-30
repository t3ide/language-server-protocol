<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structure;

use T3IDE\LanguageServerProtocol\Utility\Deserializer;

/**
 * A special text edit with an additional change annotation.
 *
 * @since 3.16.0.
 */
class AnnotatedTextEdit extends TextEdit
{
    public const PROPERTIES_DEFINITION = [
        'annotationId' => ['required' => true],
        'range' => [
            'types' => [Range::class],
            'iterable' => false,
            'required' => true,
        ],
        'newText' => ['required' => true],
    ];

    /**
     * The actual identifier of the change annotation.
     *
     * @var string
     */
    public string $annotationId;

    /**
     * The range of the text document to be manipulated. To insert
     * text into a document create a range where start === end.
     *
     * @var Range
     */
    public Range $range;

    /**
     * The string to be inserted. For delete operations use an
     * empty string.
     *
     * @var string
     */
    public string $newText;

    /**
     * @param string $annotationId The actual identifier of the change annotation
     * @param Range $range The range of the text document to be manipulated. To insert
     *                     text into a document create a range where start === end.
     * @param string $newText The string to be inserted. For delete operations use an
     *                        empty string.
     */
    public function __construct(string $annotationId, Range $range, string $newText)
    {
        $this->annotationId = $annotationId;
        $this->range = $range;
        $this->newText = $newText;
    }

    /**
     * @param array<string,mixed> $array
     */
    public static function fromArray(array $array, bool $allowUnknownKeys = false): self
    {
        return Deserializer::fromArray(self::class, $array, $allowUnknownKeys);
    }
}
