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
class ServerCompletionItemOptions extends LspBaseStructure
{
    public const PROPERTIES_DEFINITION = ['labelDetailsSupport' => []];

    /**
     * The server has support for completion item label
     * details (see also `CompletionItemLabelDetails`) when
     * receiving a completion item in a resolve call.
     *
     * @since 3.17.0
     *
     * @var bool|null
     */
    public ?bool $labelDetailsSupport;

    /**
     * @param bool $labelDetailsSupport the server has support for completion item label
     *                                  details (see also `CompletionItemLabelDetails`) when
     *                                  receiving a completion item in a resolve call
     *
     * @since 3.17.0
     */
    public function __construct(?bool $labelDetailsSupport = null)
    {
        $this->labelDetailsSupport = $labelDetailsSupport;
    }

    /**
     * @param array<string,mixed> $array
     */
    public static function fromArray(array $array, bool $allowUnknownKeys = false): self
    {
        return Deserializer::fromArray(self::class, $array, $allowUnknownKeys);
    }
}
