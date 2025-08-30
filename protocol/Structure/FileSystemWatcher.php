<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structure;

use T3IDE\LanguageServerProtocol\Enumeration\WatchKind;
use T3IDE\LanguageServerProtocol\Utility\Deserializer;

class FileSystemWatcher extends LspBaseStructure
{
    public const PROPERTIES_DEFINITION = [
        'globPattern' => [
            'types' => [RelativePattern::class],
            'iterable' => false,
            'required' => true,
        ],
        'kind' => [],
    ];

    /**
     * The glob pattern to watch. See {@link GlobPattern glob pattern} for more detail.
     *
     * @since 3.17.0 support for relative patterns.
     *
     * @var RelativePattern|string
     */
    public string|RelativePattern $globPattern;

    /**
     * The kind of events of interest. If omitted it defaults
     * to WatchKind.Create | WatchKind.Change | WatchKind.Delete
     * which is 7.
     *
     * @var int<0,max>|WatchKind|null
     */
    public int|\T3IDE\LanguageServerProtocol\Enumeration\WatchKind|null $kind;

    /**
     * @param RelativePattern|string $globPattern The glob pattern to watch. See {@link GlobPattern glob pattern} for more detail.
     *
     * @since 3.17.0 support for relative patterns.
     *
     * @param int<0,max>|WatchKind $kind The kind of events of interest. If omitted it defaults
     *                                   to WatchKind.Create | WatchKind.Change | WatchKind.Delete
     *                                   which is 7.
     */
    public function __construct(
        string|RelativePattern $globPattern,
        int|WatchKind|null $kind = null,
    ) {
        $this->globPattern = $globPattern;
        $this->kind = $kind;
    }

    /**
     * @param array<string,mixed> $array
     */
    public static function fromArray(array $array, bool $allowUnknownKeys = false): self
    {
        return Deserializer::fromArray(self::class, $array, $allowUnknownKeys);
    }
}
