<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structure;

use T3IDE\LanguageServerProtocol\Utility\Deserializer;

/**
 * A generic resource operation.
 */
class ResourceOperation extends LspBaseStructure
{
    public const PROPERTIES_DEFINITION = ['kind' => ['required' => true], 'annotationId' => []];

    /**
     * The resource operation kind.
     *
     * @var string
     */
    public string $kind;

    /**
     * An optional annotation identifier describing the operation.
     *
     * @since 3.16.0
     *
     * @var string|null
     */
    public ?string $annotationId;

    /**
     * @param string $kind the resource operation kind
     * @param string $annotationId an optional annotation identifier describing the operation
     *
     * @since 3.16.0
     */
    public function __construct(string $kind, ?string $annotationId = null)
    {
        $this->kind = $kind;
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
