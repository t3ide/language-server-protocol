<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structure;

use T3IDE\LanguageServerProtocol\Utility\Deserializer;

/**
 * A relative pattern is a helper to construct glob patterns that are matched
 * relatively to a base URI. The common value for a `baseUri` is a workspace
 * folder root, but it can be another absolute URI as well.
 *
 * @since 3.17.0
 */
class RelativePattern extends LspBaseStructure
{
    public const PROPERTIES_DEFINITION = [
        'baseUri' => [
            'types' => [WorkspaceFolder::class],
            'iterable' => false,
            'required' => true,
        ],
        'pattern' => ['required' => true],
    ];

    /**
     * A workspace folder or a base URI to which this pattern will be matched
     * against relatively.
     *
     * @var string|WorkspaceFolder
     */
    public WorkspaceFolder|string $baseUri;

    /**
     * The actual glob pattern;.
     *
     * @var string
     */
    public string $pattern;

    /**
     * @param string|WorkspaceFolder $baseUri a workspace folder or a base URI to which this pattern will be matched
     *                                        against relatively
     * @param string $pattern The actual glob pattern;
     */
    public function __construct(WorkspaceFolder|string $baseUri, string $pattern)
    {
        $this->baseUri = $baseUri;
        $this->pattern = $pattern;
    }

    /**
     * @param array<string,mixed> $array
     */
    public static function fromArray(array $array, bool $allowUnknownKeys = false): self
    {
        return Deserializer::fromArray(self::class, $array, $allowUnknownKeys);
    }
}
