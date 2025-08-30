<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structure;

use T3IDE\LanguageServerProtocol\Utility\Deserializer;

/**
 * Client capabilities specific to the used markdown parser.
 *
 * @since 3.16.0
 */
class MarkdownClientCapabilities extends LspBaseStructure
{
    public const PROPERTIES_DEFINITION = ['parser' => ['required' => true], 'version' => [], 'allowedTags' => []];

    /**
     * The name of the parser.
     *
     * @var string
     */
    public string $parser;

    /**
     * The version of the parser.
     *
     * @var string|null
     */
    public ?string $version;

    /**
     * A list of HTML tags that the client allows / supports in
     * Markdown.
     *
     * @since 3.17.0
     *
     * @var list<string>|null
     */
    public ?array $allowedTags;

    /**
     * @param string $parser the name of the parser
     * @param string $version the version of the parser
     * @param list<string> $allowedTags a list of HTML tags that the client allows / supports in
     *                                  Markdown
     *
     * @since 3.17.0
     */
    public function __construct(string $parser, ?string $version = null, ?array $allowedTags = null)
    {
        $this->parser = $parser;
        $this->version = $version;
        $this->allowedTags = $allowedTags;
    }

    /**
     * @param array<string,mixed> $array
     */
    public static function fromArray(array $array, bool $allowUnknownKeys = false): self
    {
        return Deserializer::fromArray(self::class, $array, $allowUnknownKeys);
    }
}
