<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structure;

use T3IDE\LanguageServerProtocol\Utility\Deserializer;

/**
 * Captures why the code action is currently disabled.
 *
 * @since 3.18.0
 */
class CodeActionDisabled extends LspBaseStructure
{
    public const PROPERTIES_DEFINITION = ['reason' => ['required' => true]];

    /**
     * Human readable description of why the code action is currently disabled.
     *
     * This is displayed in the code actions UI.
     *
     * @var string
     */
    public string $reason;

    /**
     * @param string $reason Human readable description of why the code action is currently disabled.
     *
     * This is displayed in the code actions UI.
     */
    public function __construct(string $reason)
    {
        $this->reason = $reason;
    }

    /**
     * @param array<string,mixed> $array
     */
    public static function fromArray(array $array, bool $allowUnknownKeys = false): self
    {
        return Deserializer::fromArray(self::class, $array, $allowUnknownKeys);
    }
}
