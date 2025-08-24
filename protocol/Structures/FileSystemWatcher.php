<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structures;

use T3IDE\LanguageServerProtocol\Enumerations\WatchKind;
use T3IDE\LanguageServerProtocol\Utility\Deserializer;

readonly class FileSystemWatcher
{
    public const PROPERTIES_DEFINITION = [
        'globPattern' => [
            'types' => [RelativePattern::class],
            'iterable' => false,
        ],
        'kind' => ['enum' => WatchKind::class, 'iterable' => false],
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
     */
    public ?WatchKind $kind;

    /**
     * @param RelativePattern|string $globPattern The glob pattern to watch. See {@link GlobPattern glob pattern} for more detail.
     *
     * @since 3.17.0 support for relative patterns.
     *
     * @param WatchKind $kind The kind of events of interest. If omitted it defaults
     *                        to WatchKind.Create | WatchKind.Change | WatchKind.Delete
     *                        which is 7.
     */
    public function __construct(
        string|RelativePattern $globPattern,
        ?WatchKind $kind = null,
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
