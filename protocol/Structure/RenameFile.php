<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structure;

use T3IDE\LanguageServerProtocol\Utility\Deserializer;

/**
 * Rename file operation.
 */
class RenameFile extends ResourceOperation
{
    public const PROPERTIES_DEFINITION = [
        'kind' => ['required' => true],
        'oldUri' => ['required' => true],
        'newUri' => ['required' => true],
        'options' => [
            'types' => [RenameFileOptions::class],
            'iterable' => false,
            'required' => false,
        ],
        'annotationId' => [],
    ];

    /**
     * A rename.
     *
     * @var 'rename'
     */
    public string $kind;

    /**
     * The old (existing) location.
     *
     * @var string
     */
    public string $oldUri;

    /**
     * The new location.
     *
     * @var string
     */
    public string $newUri;

    /**
     * Rename options.
     *
     * @var RenameFileOptions|null
     */
    public ?RenameFileOptions $options;

    /**
     * An optional annotation identifier describing the operation.
     *
     * @since 3.16.0
     *
     * @var string|null
     */
    public ?string $annotationId;

    /**
     * @param 'rename' $kind A rename
     * @param string $oldUri the old (existing) location
     * @param string $newUri the new location
     * @param RenameFileOptions $options rename options
     * @param string $annotationId an optional annotation identifier describing the operation
     *
     * @since 3.16.0
     */
    public function __construct(
        string $kind,
        string $oldUri,
        string $newUri,
        ?RenameFileOptions $options = null,
        ?string $annotationId = null,
    ) {
        $this->kind = $kind;
        $this->oldUri = $oldUri ? urldecode($oldUri) : $oldUri;
        $this->newUri = $newUri ? urldecode($newUri) : $newUri;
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
