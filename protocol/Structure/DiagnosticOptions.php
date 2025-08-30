<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structure;

use T3IDE\LanguageServerProtocol\Utility\Deserializer;

/**
 * Diagnostic options.
 *
 * @since 3.17.0
 */
class DiagnosticOptions extends LspBaseStructure
{
    public const PROPERTIES_DEFINITION = [
        'interFileDependencies' => ['required' => true],
        'workspaceDiagnostics' => ['required' => true],
        'identifier' => [],
        'workDoneProgress' => [],
    ];

    /**
     * Whether the language has inter file dependencies meaning that
     * editing code in one file can result in a different diagnostic
     * set in another file. Inter file dependencies are common for
     * most programming languages and typically uncommon for linters.
     *
     * @var bool
     */
    public bool $interFileDependencies;

    /**
     * The server provides support for workspace diagnostics as well.
     *
     * @var bool
     */
    public bool $workspaceDiagnostics;

    /**
     * An optional identifier under which the diagnostics are
     * managed by the client.
     *
     * @var string|null
     */
    public ?string $identifier;

    /**
     * @var bool|null
     */
    public ?bool $workDoneProgress;

    /**
     * @param bool $interFileDependencies Whether the language has inter file dependencies meaning that
     *                                    editing code in one file can result in a different diagnostic
     *                                    set in another file. Inter file dependencies are common for
     *                                    most programming languages and typically uncommon for linters.
     * @param bool $workspaceDiagnostics the server provides support for workspace diagnostics as well
     * @param string $identifier an optional identifier under which the diagnostics are
     *                           managed by the client
     * @param bool $workDoneProgress
     */
    public function __construct(
        bool $interFileDependencies,
        bool $workspaceDiagnostics,
        ?string $identifier = null,
        ?bool $workDoneProgress = null,
    ) {
        $this->interFileDependencies = $interFileDependencies;
        $this->workspaceDiagnostics = $workspaceDiagnostics;
        $this->identifier = $identifier;
        $this->workDoneProgress = $workDoneProgress;
    }

    /**
     * @param array<string,mixed> $array
     */
    public static function fromArray(array $array, bool $allowUnknownKeys = false): self
    {
        return Deserializer::fromArray(self::class, $array, $allowUnknownKeys);
    }
}
