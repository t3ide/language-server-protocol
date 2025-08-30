<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structure;

use T3IDE\LanguageServerProtocol\Utility\Deserializer;

/**
 * The publish diagnostic notification's parameters.
 */
class PublishDiagnosticsParams extends LspBaseStructure
{
    public const PROPERTIES_DEFINITION = [
        'uri' => ['required' => true],
        'diagnostics' => [
            'types' => [Diagnostic::class],
            'iterable' => true,
            'required' => true,
        ],
        'version' => [],
    ];

    /**
     * The URI for which diagnostic information is reported.
     *
     * @var string
     */
    public string $uri;

    /**
     * An array of diagnostic information items.
     *
     * @var list<Diagnostic>
     */
    public array $diagnostics;

    /**
     * Optional the version number of the document the diagnostics are published for.
     *
     * @since 3.15.0
     *
     * @var int|null
     */
    public ?int $version;

    /**
     * @param string $uri the URI for which diagnostic information is reported
     * @param list<Diagnostic> $diagnostics an array of diagnostic information items
     * @param int $version optional the version number of the document the diagnostics are published for
     *
     * @since 3.15.0
     */
    public function __construct(string $uri, array $diagnostics, ?int $version = null)
    {
        $this->uri = $uri ? urldecode($uri) : $uri;
        $this->diagnostics = $diagnostics;
        $this->version = $version;
    }

    /**
     * @param array<string,mixed> $array
     */
    public static function fromArray(array $array, bool $allowUnknownKeys = false): self
    {
        return Deserializer::fromArray(self::class, $array, $allowUnknownKeys);
    }
}
