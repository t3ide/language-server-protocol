<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structure;

use T3IDE\LanguageServerProtocol\Utility\Deserializer;

class WorkDoneProgressEnd extends LspBaseStructure
{
    public const PROPERTIES_DEFINITION = ['kind' => ['required' => true], 'message' => []];

    /**
     * @var 'end'
     */
    public string $kind;

    /**
     * Optional, a final message indicating to for example indicate the outcome
     * of the operation.
     *
     * @var string|null
     */
    public ?string $message;

    /**
     * @param 'end' $kind
     * @param string $message optional, a final message indicating to for example indicate the outcome
     *                        of the operation
     */
    public function __construct(string $kind, ?string $message = null)
    {
        $this->kind = $kind;
        $this->message = $message;
    }

    /**
     * @param array<string,mixed> $array
     */
    public static function fromArray(array $array, bool $allowUnknownKeys = false): self
    {
        return Deserializer::fromArray(self::class, $array, $allowUnknownKeys);
    }
}
