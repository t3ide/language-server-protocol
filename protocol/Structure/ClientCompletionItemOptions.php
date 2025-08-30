<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structure;

use T3IDE\LanguageServerProtocol\Enumeration\MarkupKind;
use T3IDE\LanguageServerProtocol\Utility\Deserializer;

/**
 * @since 3.18.0
 */
class ClientCompletionItemOptions extends LspBaseStructure
{
    public const PROPERTIES_DEFINITION = [
        'snippetSupport' => [],
        'commitCharactersSupport' => [],
        'documentationFormat' => [],
        'deprecatedSupport' => [],
        'preselectSupport' => [],
        'tagSupport' => [
            'types' => [CompletionItemTagOptions::class],
            'iterable' => false,
            'required' => false,
        ],
        'insertReplaceSupport' => [],
        'resolveSupport' => [
            'types' => [ClientCompletionItemResolveOptions::class],
            'iterable' => false,
            'required' => false,
        ],
        'insertTextModeSupport' => [
            'types' => [ClientCompletionItemInsertTextModeOptions::class],
            'iterable' => false,
            'required' => false,
        ],
        'labelDetailsSupport' => [],
    ];

    /**
     * Client supports snippets as insert text.
     *
     * A snippet can define tab stops and placeholders with `$1`, `$2`
     * and `${3:foo}`. `$0` defines the final tab stop, it defaults to
     * the end of the snippet. Placeholders with equal identifiers are linked,
     * that is typing in one will update others too.
     *
     * @var bool|null
     */
    public ?bool $snippetSupport;

    /**
     * Client supports commit characters on a completion item.
     *
     * @var bool|null
     */
    public ?bool $commitCharactersSupport;

    /**
     * Client supports the following content formats for the documentation
     * property. The order describes the preferred format of the client.
     *
     * @var list<MarkupKind>|null
     */
    public ?array $documentationFormat;

    /**
     * Client supports the deprecated property on a completion item.
     *
     * @var bool|null
     */
    public ?bool $deprecatedSupport;

    /**
     * Client supports the preselect property on a completion item.
     *
     * @var bool|null
     */
    public ?bool $preselectSupport;

    /**
     * Client supports the tag property on a completion item. Clients supporting
     * tags have to handle unknown tags gracefully. Clients especially need to
     * preserve unknown tags when sending a completion item back to the server in
     * a resolve call.
     *
     * @since 3.15.0
     *
     * @var CompletionItemTagOptions|null
     */
    public ?CompletionItemTagOptions $tagSupport;

    /**
     * Client support insert replace edit to control different behavior if a
     * completion item is inserted in the text or should replace text.
     *
     * @since 3.16.0
     *
     * @var bool|null
     */
    public ?bool $insertReplaceSupport;

    /**
     * Indicates which properties a client can resolve lazily on a completion
     * item. Before version 3.16.0 only the predefined properties `documentation`
     * and `details` could be resolved lazily.
     *
     * @since 3.16.0
     *
     * @var ClientCompletionItemResolveOptions|null
     */
    public ?ClientCompletionItemResolveOptions $resolveSupport;

    /**
     * The client supports the `insertTextMode` property on
     * a completion item to override the whitespace handling mode
     * as defined by the client (see `insertTextMode`).
     *
     * @since 3.16.0
     *
     * @var ClientCompletionItemInsertTextModeOptions|null
     */
    public ?ClientCompletionItemInsertTextModeOptions $insertTextModeSupport;

    /**
     * The client has support for completion item label
     * details (see also `CompletionItemLabelDetails`).
     *
     * @since 3.17.0
     *
     * @var bool|null
     */
    public ?bool $labelDetailsSupport;

    /**
     * @param bool $snippetSupport Client supports snippets as insert text.
     *
     * A snippet can define tab stops and placeholders with `$1`, `$2`
     * and `${3:foo}`. `$0` defines the final tab stop, it defaults to
     * the end of the snippet. Placeholders with equal identifiers are linked,
     * that is typing in one will update others too.
     * @param bool $commitCharactersSupport client supports commit characters on a completion item
     * @param list<MarkupKind> $documentationFormat Client supports the following content formats for the documentation
     *                                              property. The order describes the preferred format of the client.
     * @param bool $deprecatedSupport client supports the deprecated property on a completion item
     * @param bool $preselectSupport client supports the preselect property on a completion item
     * @param CompletionItemTagOptions $tagSupport Client supports the tag property on a completion item. Clients supporting
     *                                             tags have to handle unknown tags gracefully. Clients especially need to
     *                                             preserve unknown tags when sending a completion item back to the server in
     *                                             a resolve call.
     *
     * @since 3.15.0
     *
     * @param bool $insertReplaceSupport client support insert replace edit to control different behavior if a
     *                                   completion item is inserted in the text or should replace text
     *
     * @since 3.16.0
     *
     * @param ClientCompletionItemResolveOptions $resolveSupport Indicates which properties a client can resolve lazily on a completion
     *                                                           item. Before version 3.16.0 only the predefined properties `documentation`
     *                                                           and `details` could be resolved lazily.
     *
     * @since 3.16.0
     *
     * @param ClientCompletionItemInsertTextModeOptions $insertTextModeSupport the client supports the `insertTextMode` property on
     *                                                                         a completion item to override the whitespace handling mode
     *                                                                         as defined by the client (see `insertTextMode`)
     *
     * @since 3.16.0
     *
     * @param bool $labelDetailsSupport the client has support for completion item label
     *                                  details (see also `CompletionItemLabelDetails`)
     *
     * @since 3.17.0
     */
    public function __construct(
        ?bool $snippetSupport = null,
        ?bool $commitCharactersSupport = null,
        ?array $documentationFormat = null,
        ?bool $deprecatedSupport = null,
        ?bool $preselectSupport = null,
        ?CompletionItemTagOptions $tagSupport = null,
        ?bool $insertReplaceSupport = null,
        ?ClientCompletionItemResolveOptions $resolveSupport = null,
        ?ClientCompletionItemInsertTextModeOptions $insertTextModeSupport = null,
        ?bool $labelDetailsSupport = null,
    ) {
        $this->snippetSupport = $snippetSupport;
        $this->commitCharactersSupport = $commitCharactersSupport;
        $this->documentationFormat = $documentationFormat;
        $this->deprecatedSupport = $deprecatedSupport;
        $this->preselectSupport = $preselectSupport;
        $this->tagSupport = $tagSupport;
        $this->insertReplaceSupport = $insertReplaceSupport;
        $this->resolveSupport = $resolveSupport;
        $this->insertTextModeSupport = $insertTextModeSupport;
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
