<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structure;

use T3IDE\LanguageServerProtocol\Utility\Deserializer;

/**
 * @since 3.17.0
 */
class InlineValueContext extends LspBaseStructure
{
    public const PROPERTIES_DEFINITION = [
        'frameId' => ['required' => true],
        'stoppedLocation' => [
            'types' => [Range::class],
            'iterable' => false,
            'required' => true,
        ],
    ];

    /**
     * The stack frame (as a DAP Id) where the execution has stopped.
     *
     * @var int
     */
    public int $frameId;

    /**
     * The document range where execution has stopped.
     * Typically the end position of the range denotes the line where the inline values are shown.
     *
     * @var Range
     */
    public Range $stoppedLocation;

    /**
     * @param int $frameId the stack frame (as a DAP Id) where the execution has stopped
     * @param Range $stoppedLocation The document range where execution has stopped.
     *                               Typically the end position of the range denotes the line where the inline values are shown.
     */
    public function __construct(int $frameId, Range $stoppedLocation)
    {
        $this->frameId = $frameId;
        $this->stoppedLocation = $stoppedLocation;
    }

    /**
     * @param array<string,mixed> $array
     */
    public static function fromArray(array $array, bool $allowUnknownKeys = false): self
    {
        return Deserializer::fromArray(self::class, $array, $allowUnknownKeys);
    }
}
