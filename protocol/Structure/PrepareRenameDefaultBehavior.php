<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structure;

use T3IDE\LanguageServerProtocol\Utility\Deserializer;

/**
 * @since 3.18.0
 */
class PrepareRenameDefaultBehavior extends LspBaseStructure
{
    public const PROPERTIES_DEFINITION = ['defaultBehavior' => ['required' => true]];

    /**
     * @var bool
     */
    public bool $defaultBehavior;

    /**
     * @param bool $defaultBehavior
     */
    public function __construct(bool $defaultBehavior)
    {
        $this->defaultBehavior = $defaultBehavior;
    }

    /**
     * @param array<string,mixed> $array
     */
    public static function fromArray(array $array, bool $allowUnknownKeys = false): self
    {
        return Deserializer::fromArray(self::class, $array, $allowUnknownKeys);
    }
}
