<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structure;

use T3IDE\LanguageServerProtocol\Utility\Deserializer;

/**
 * Additional details for a completion item label.
 *
 * @since 3.17.0
 */
class CompletionItemLabelDetails extends LspBaseStructure
{
    public const PROPERTIES_DEFINITION = ['detail' => [], 'description' => []];

    /**
     * An optional string which is rendered less prominently directly after {@link CompletionItem.label label},
     * without any spacing. Should be used for function signatures and type annotations.
     *
     * @var string|null
     */
    public ?string $detail;

    /**
     * An optional string which is rendered less prominently after {@link CompletionItem.detail}. Should be used
     * for fully qualified names and file paths.
     *
     * @var string|null
     */
    public ?string $description;

    /**
     * @param string $detail An optional string which is rendered less prominently directly after {@link CompletionItem.label label},
     *                       without any spacing. Should be used for function signatures and type annotations.
     * @param string $description An optional string which is rendered less prominently after {@link CompletionItem.detail}. Should be used
     *                            for fully qualified names and file paths.
     */
    public function __construct(?string $detail = null, ?string $description = null)
    {
        $this->detail = $detail;
        $this->description = $description;
    }

    /**
     * @param array<string,mixed> $array
     */
    public static function fromArray(array $array, bool $allowUnknownKeys = false): self
    {
        return Deserializer::fromArray(self::class, $array, $allowUnknownKeys);
    }
}
