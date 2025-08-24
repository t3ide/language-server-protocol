<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structures;

use T3IDE\LanguageServerProtocol\Utility\Deserializer;

/**
 * Code Lens provider options of a {@link CodeLensRequest}.
 */
readonly class CodeLensOptions
{
    public const PROPERTIES_DEFINITION = ['resolveProvider' => [], 'workDoneProgress' => []];

    /**
     * Code lens has a resolve provider as well.
     */
    public ?bool $resolveProvider;
    public ?bool $workDoneProgress;

    /**
     * @param bool $resolveProvider code lens has a resolve provider as well
     */
    public function __construct(?bool $resolveProvider = null, ?bool $workDoneProgress = null)
    {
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
