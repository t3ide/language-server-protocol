<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structure;

use T3IDE\LanguageServerProtocol\Utility\Deserializer;

/**
 * Delete file operation.
 */
class DeleteFile extends ResourceOperation
{
    public const PROPERTIES_DEFINITION = [
        'kind' => ['required' => true],
        'uri' => ['required' => true],
        'options' => [
            'types' => [DeleteFileOptions::class],
            'iterable' => false,
            'required' => false,
        ],
        'annotationId' => [],
    ];

    /**
     * A delete.
     *
     * @var 'delete'
     */
    public string $kind;

    /**
     * The file to delete.
     *
     * @var string
     */
    public string $uri;

    /**
     * Delete options.
     *
     * @var DeleteFileOptions|null
     */
    public ?DeleteFileOptions $options;

    /**
     * An optional annotation identifier describing the operation.
     *
     * @since 3.16.0
     *
     * @var string|null
     */
    public ?string $annotationId;

    /**
     * @param 'delete' $kind A delete
     * @param string $uri the file to delete
     * @param DeleteFileOptions $options delete options
     * @param string $annotationId an optional annotation identifier describing the operation
     *
     * @since 3.16.0
     */
    public function __construct(
        string $kind,
        string $uri,
        ?DeleteFileOptions $options = null,
        ?string $annotationId = null,
    ) {
        $this->kind = $kind;
        $this->uri = $uri ? urldecode($uri) : $uri;
        $this->options = $options;
        $this->annotationId = $annotationId;
    }

    /**
     * @param array<string,mixed> $array
     */
    public static function fromArray(array $array, bool $allowUnknownKeys = false): self
    {
        return Deserializer::fromArray(self::class, $array, $allowUnknownKeys);
    }
}
