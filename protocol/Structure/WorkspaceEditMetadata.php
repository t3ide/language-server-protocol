<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structure;

use T3IDE\LanguageServerProtocol\Utility\Deserializer;

/**
 * Additional data about a workspace edit.
 *
 * @since 3.18.0
 *
 * @proposed
 *
 * @todo is proposed and may be changed
 */
class WorkspaceEditMetadata extends LspBaseStructure
{
    public const PROPERTIES_DEFINITION = ['isRefactoring' => []];

    /**
     * Signal to the editor that this edit is a refactoring.
     *
     * @var bool|null
     */
    public ?bool $isRefactoring;

    /**
     * @param bool $isRefactoring signal to the editor that this edit is a refactoring
     */
    public function __construct(?bool $isRefactoring = null)
    {
        $this->isRefactoring = $isRefactoring;
    }

    /**
     * @param array<string,mixed> $array
     */
    public static function fromArray(array $array, bool $allowUnknownKeys = false): self
    {
        return Deserializer::fromArray(self::class, $array, $allowUnknownKeys);
    }
}
