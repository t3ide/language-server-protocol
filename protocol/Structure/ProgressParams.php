<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structure;

use T3IDE\LanguageServerProtocol\Utility\Deserializer;

class ProgressParams extends LspBaseStructure
{
    public const PROPERTIES_DEFINITION = ['token' => ['required' => true], 'value' => ['required' => true]];

    /**
     * The progress token provided by the client or server.
     *
     * @var int|string
     */
    public int|string $token;

    /**
     * The progress data.
     *
     * @var mixed
     */
    public mixed $value;

    /**
     * @param int|string $token the progress token provided by the client or server
     * @param mixed $value the progress data
     */
    public function __construct(int|string $token, mixed $value)
    {
        $this->token = $token;
        $this->value = $value;
    }

    /**
     * @param array<string,mixed> $array
     */
    public static function fromArray(array $array, bool $allowUnknownKeys = false): self
    {
        return Deserializer::fromArray(self::class, $array, $allowUnknownKeys);
    }
}
