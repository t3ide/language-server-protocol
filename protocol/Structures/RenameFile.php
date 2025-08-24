<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structures;

use T3IDE\LanguageServerProtocol\Utility\Deserializer;

/**
 * Rename file operation.
 */
readonly class RenameFile
{
    public const PROPERTIES_DEFINITION = [
        'kind' => [],
        'oldUri' => [],
        'newUri' => [],
        'options' => ['types' => [RenameFileOptions::class], 'iterable' => false],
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
     */
    public string $oldUri;

    /**
     * The new location.
     */
    public string $newUri;

    /**
     * Rename options.
     */
    public ?RenameFileOptions $options;

    /**
     * An optional annotation identifier describing the operation.
     *
     * @since 3.16.0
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
