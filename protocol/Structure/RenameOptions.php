<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structure;

use T3IDE\LanguageServerProtocol\Utility\Deserializer;

/**
 * Provider options for a {@link RenameRequest}.
 */
class RenameOptions extends LspBaseStructure
{
    public const PROPERTIES_DEFINITION = ['prepareProvider' => [], 'workDoneProgress' => []];

    /**
     * Renames should be checked and tested before being executed.
     *
     * @since version 3.12.0
     *
     * @var bool|null
     */
    public ?bool $prepareProvider;

    /**
     * @var bool|null
     */
    public ?bool $workDoneProgress;

    /**
     * @param bool $prepareProvider renames should be checked and tested before being executed
     *
     * @since version 3.12.0
     *
     * @param bool $workDoneProgress
     */
    public function __construct(?bool $prepareProvider = null, ?bool $workDoneProgress = null)
    {
        $this->prepareProvider = $prepareProvider;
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
