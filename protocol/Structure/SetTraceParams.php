<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structure;

use T3IDE\LanguageServerProtocol\Enumeration\TraceValue;
use T3IDE\LanguageServerProtocol\Utility\Deserializer;

class SetTraceParams extends LspBaseStructure
{
    public const PROPERTIES_DEFINITION = [
        'value' => [
            'enum' => TraceValue::class,
            'iterable' => false,
            'required' => true,
        ],
    ];

    /**
     * @var TraceValue
     */
    public TraceValue $value;

    /**
     * @param TraceValue $value
     */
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
