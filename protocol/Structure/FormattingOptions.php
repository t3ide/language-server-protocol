<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structure;

use T3IDE\LanguageServerProtocol\Utility\Deserializer;

/**
 * Value-object describing what options formatting should use.
 */
class FormattingOptions extends LspBaseStructure
{
    public const PROPERTIES_DEFINITION = [
        'tabSize' => ['required' => true],
        'insertSpaces' => ['required' => true],
        'trimTrailingWhitespace' => [],
        'insertFinalNewline' => [],
        'trimFinalNewlines' => [],
    ];

    /**
     * Size of a tab in spaces.
     *
     * @var int<0,max>
     */
    public int $tabSize;

    /**
     * Prefer spaces over tabs.
     *
     * @var bool
     */
    public bool $insertSpaces;

    /**
     * Trim trailing whitespace on a line.
     *
     * @since 3.15.0
     *
     * @var bool|null
     */
    public ?bool $trimTrailingWhitespace;

    /**
     * Insert a newline character at the end of the file if one does not exist.
     *
     * @since 3.15.0
     *
     * @var bool|null
     */
    public ?bool $insertFinalNewline;

    /**
     * Trim all newlines after the final newline at the end of the file.
     *
     * @since 3.15.0
     *
     * @var bool|null
     */
    public ?bool $trimFinalNewlines;

    /**
     * @param int<0,max> $tabSize size of a tab in spaces
     * @param bool $insertSpaces prefer spaces over tabs
     * @param bool $trimTrailingWhitespace trim trailing whitespace on a line
     *
     * @since 3.15.0
     *
     * @param bool $insertFinalNewline insert a newline character at the end of the file if one does not exist
     *
     * @since 3.15.0
     *
     * @param bool $trimFinalNewlines trim all newlines after the final newline at the end of the file
     *
     * @since 3.15.0
     */
    public function __construct(
        int $tabSize,
        bool $insertSpaces,
        ?bool $trimTrailingWhitespace = null,
        ?bool $insertFinalNewline = null,
        ?bool $trimFinalNewlines = null,
    ) {
        $this->tabSize = $tabSize;
        $this->insertSpaces = $insertSpaces;
        $this->trimTrailingWhitespace = $trimTrailingWhitespace;
        $this->insertFinalNewline = $insertFinalNewline;
        $this->trimFinalNewlines = $trimFinalNewlines;
    }

    /**
     * @param array<string,mixed> $array
     */
    public static function fromArray(array $array, bool $allowUnknownKeys = false): self
    {
        return Deserializer::fromArray(self::class, $array, $allowUnknownKeys);
    }
}
