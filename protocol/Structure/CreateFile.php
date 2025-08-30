<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structure;

use T3IDE\LanguageServerProtocol\Utility\Deserializer;

/**
 * Create file operation.
 */
class CreateFile extends ResourceOperation
{
    public const PROPERTIES_DEFINITION = [
        'kind' => ['required' => true],
        'uri' => ['required' => true],
        'options' => [
            'types' => [CreateFileOptions::class],
            'iterable' => false,
            'required' => false,
        ],
        'annotationId' => [],
    ];

    /**
     * A create.
     *
     * @var 'create'
     */
    public string $kind;

    /**
     * The resource to create.
     *
     * @var string
     */
    public string $uri;

    /**
     * Additional options.
     *
     * @var CreateFileOptions|null
     */
    public ?CreateFileOptions $options;

    /**
     * An optional annotation identifier describing the operation.
     *
     * @since 3.16.0
     *
     * @var string|null
     */
    public ?string $annotationId;

    /**
     * @param 'create' $kind A create
     * @param string $uri the resource to create
     * @param CreateFileOptions $options Additional options
     * @param string $annotationId an optional annotation identifier describing the operation
     *
     * @since 3.16.0
     */
    public function __construct(
        string $kind,
        string $uri,
        ?CreateFileOptions $options = null,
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
