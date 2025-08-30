<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structure;

use T3IDE\LanguageServerProtocol\Utility\Deserializer;

/**
 * The result of a showDocument request.
 *
 * @since 3.16.0
 */
class ShowDocumentResult extends LspBaseStructure
{
    public const PROPERTIES_DEFINITION = ['success' => ['required' => true]];

    /**
     * A boolean indicating if the show was successful.
     *
     * @var bool
     */
    public bool $success;

    /**
     * @param bool $success a boolean indicating if the show was successful
     */
    public function __construct(bool $success)
    {
        $this->success = $success;
    }

    /**
     * @param array<string,mixed> $array
     */
    public static function fromArray(array $array, bool $allowUnknownKeys = false): self
    {
        return Deserializer::fromArray(self::class, $array, $allowUnknownKeys);
    }
}
