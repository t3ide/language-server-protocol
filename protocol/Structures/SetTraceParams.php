<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structures;

use T3IDE\LanguageServerProtocol\Enumerations\TraceValue;
use T3IDE\LanguageServerProtocol\Utility\Deserializer;

readonly class SetTraceParams
{
    public const PROPERTIES_DEFINITION = [
        'value' => ['enum' => TraceValue::class, 'iterable' => false],
    ];

    public TraceValue $value;

    public function __construct(TraceValue $value)
    {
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
