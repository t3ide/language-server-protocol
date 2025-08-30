<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structure;

use T3IDE\LanguageServerProtocol\Enumeration\FileOperationPatternKind;
use T3IDE\LanguageServerProtocol\Utility\Deserializer;

/**
 * A pattern to describe in which file operation requests or notifications
 * the server is interested in receiving.
 *
 * @since 3.16.0
 */
class FileOperationPattern extends LspBaseStructure
{
    public const PROPERTIES_DEFINITION = [
        'glob' => ['required' => true],
        'matches' => [
            'enum' => FileOperationPatternKind::class,
            'iterable' => false,
            'required' => false,
        ],
        'options' => [
            'types' => [FileOperationPatternOptions::class],
            'iterable' => false,
            'required' => false,
        ],
    ];

    /**
     * The glob pattern to match. Glob patterns can have the following syntax:
     * - `*` to match one or more characters in a path segment
     * - `?` to match on one character in a path segment
     * - `**` to match any number of path segments, including none
     * - `{}` to group sub patterns into an OR expression. (e.g. `**​/*.{ts,js}` matches all TypeScript and JavaScript files)
     * - `[]` to declare a range of characters to match in a path segment (e.g., `example.[0-9]` to match on `example.0`, `example.1`, …)
     * - `[!...]` to negate a range of characters to match in a path segment (e.g., `example.[!0-9]` to match on `example.a`, `example.b`, but not `example.0`)
     *
     * @var string
     */
    public string $glob;

    /**
     * Whether to match files or folders with this pattern.
     *
     * Matches both if undefined.
     *
     * @var FileOperationPatternKind|null
     */
    public ?FileOperationPatternKind $matches;

    /**
     * Additional options used during matching.
     *
     * @var FileOperationPatternOptions|null
     */
    public ?FileOperationPatternOptions $options;

    /**
     * @param string $glob The glob pattern to match. Glob patterns can have the following syntax:
     *                     - `*` to match one or more characters in a path segment
     *                     - `?` to match on one character in a path segment
     *                     - `**` to match any number of path segments, including none
     *                     - `{}` to group sub patterns into an OR expression. (e.g. `**​/*.{ts,js}` matches all TypeScript and JavaScript files)
     *                     - `[]` to declare a range of characters to match in a path segment (e.g., `example.[0-9]` to match on `example.0`, `example.1`, …)
     *                     - `[!...]` to negate a range of characters to match in a path segment (e.g., `example.[!0-9]` to match on `example.a`, `example.b`, but not `example.0`)
     * @param FileOperationPatternKind $matches Whether to match files or folders with this pattern.
     *
     * Matches both if undefined.
     * @param FileOperationPatternOptions $options additional options used during matching
     */
    public function __construct(
        string $glob,
        ?FileOperationPatternKind $matches = null,
        ?FileOperationPatternOptions $options = null,
    ) {
        $this->glob = $glob;
        $this->matches = $matches;
        $this->options = $options;
    }

    /**
     * @param array<string,mixed> $array
     */
    public static function fromArray(array $array, bool $allowUnknownKeys = false): self
    {
        return Deserializer::fromArray(self::class, $array, $allowUnknownKeys);
    }
}
