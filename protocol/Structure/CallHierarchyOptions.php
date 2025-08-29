<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structure;

use T3IDE\LanguageServerProtocol\Utility\Deserializer;

/**
 * Call hierarchy options used during static registration.
 *
 * @since 3.16.0
 */
class CallHierarchyOptions extends LspBaseStructure
{
    public const PROPERTIES_DEFINITION = ['workDoneProgress' => []];

    /**
     * @var bool|null
     */
    public ?bool $workDoneProgress;

    /**
     * @param bool $workDoneProgress
     */
    public function __construct(?bool $workDoneProgress = null)
    {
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
