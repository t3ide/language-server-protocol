<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structure;

use T3IDE\LanguageServerProtocol\Utility\Deserializer;

class LogTraceParams extends LspBaseStructure
{
    public const PROPERTIES_DEFINITION = ['message' => ['required' => true], 'verbose' => []];

    /**
     * @var string
     */
    public string $message;

    /**
     * @var string|null
     */
    public ?string $verbose;

    /**
     * @param string $message
     * @param string $verbose
     */
    public function __construct(string $message, ?string $verbose = null)
    {
        $this->message = $message;
        $this->verbose = $verbose;
    }

    /**
     * @param array<string,mixed> $array
     */
    public static function fromArray(array $array, bool $allowUnknownKeys = false): self
    {
        return Deserializer::fromArray(self::class, $array, $allowUnknownKeys);
    }
}
