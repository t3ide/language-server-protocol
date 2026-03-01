<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structure;

use T3IDE\LanguageServerProtocol\Enumeration\CodeActionKind;
use T3IDE\LanguageServerProtocol\Utility\Deserializer;

/**
 * Provider options for a {@link CodeActionRequest}.
 */
class CodeActionOptions extends LspBaseStructure
{
    public const PROPERTIES_DEFINITION = ['codeActionKinds' => [], 'resolveProvider' => [], 'workDoneProgress' => []];

    /**
     * CodeActionKinds that this server may return.
     *
     * The list of kinds may be generic, such as `CodeActionKind.Refactor`, or the server
     * may list out every specific kind they provide.
     *
     * @var list<CodeActionKind|string>|null
     */
    public ?array $codeActionKinds;

    /**
     * The server provides support to resolve additional
     * information for a code action.
     *
     * @since 3.16.0
     *
     * @var bool|null
     */
    public ?bool $resolveProvider;

    /**
     * @var bool|null
     */
    public ?bool $workDoneProgress;

    /**
     * @param list<CodeActionKind|string> $codeActionKinds CodeActionKinds that this server may return.
     *
     * The list of kinds may be generic, such as `CodeActionKind.Refactor`, or the server
     * may list out every specific kind they provide.
     * @param bool $resolveProvider the server provides support to resolve additional
     *                              information for a code action
     *
     * @since 3.16.0
     *
     * @param bool $workDoneProgress
     */
    public function __construct(
        ?array $codeActionKinds = null,
        ?bool $resolveProvider = null,
        ?bool $workDoneProgress = null,
    ) {
        $this->codeActionKinds = $codeActionKinds;
        $this->resolveProvider = $resolveProvider;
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
