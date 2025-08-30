<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structure;

use T3IDE\LanguageServerProtocol\Utility\Deserializer;

/**
 * The data type of the ResponseError if the
 * initialize request fails.
 */
class InitializeError extends LspBaseStructure
{
    public const PROPERTIES_DEFINITION = ['retry' => ['required' => true]];

    /**
     * Indicates whether the client execute the following retry logic:
     * (1) show the message provided by the ResponseError to the user
     * (2) user selects retry or cancel
     * (3) if user selected retry the initialize method is sent again.
     *
     * @var bool
     */
    public bool $retry;

    /**
     * @param bool $retry indicates whether the client execute the following retry logic:
     *                    (1) show the message provided by the ResponseError to the user
     *                    (2) user selects retry or cancel
     *                    (3) if user selected retry the initialize method is sent again
     */
    public function __construct(bool $retry)
    {
        $this->retry = $retry;
    }

    /**
     * @param array<string,mixed> $array
     */
    public static function fromArray(array $array, bool $allowUnknownKeys = false): self
    {
        return Deserializer::fromArray(self::class, $array, $allowUnknownKeys);
    }
}
