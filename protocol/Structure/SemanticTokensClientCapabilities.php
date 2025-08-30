<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structure;

use T3IDE\LanguageServerProtocol\Enumeration\TokenFormat;
use T3IDE\LanguageServerProtocol\Utility\Deserializer;

/**
 * @since 3.16.0
 */
class SemanticTokensClientCapabilities extends LspBaseStructure
{
    public const PROPERTIES_DEFINITION = [
        'requests' => [
            'types' => [ClientSemanticTokensRequestOptions::class],
            'iterable' => false,
            'required' => true,
        ],
        'tokenTypes' => ['required' => true],
        'tokenModifiers' => ['required' => true],
        'formats' => ['required' => true],
        'dynamicRegistration' => [],
        'overlappingTokenSupport' => [],
        'multilineTokenSupport' => [],
        'serverCancelSupport' => [],
        'augmentsSyntaxTokens' => [],
    ];

    /**
     * Which requests the client supports and might send to the server
     * depending on the server's capability. Please note that clients might not
     * show semantic tokens or degrade some of the user experience if a range
     * or full request is advertised by the client but not provided by the
     * server. If for example the client capability `requests.full` and
     * `request.range` are both set to true but the server only provides a
     * range provider the client might not render a minimap correctly or might
     * even decide to not show any semantic tokens at all.
     *
     * @var ClientSemanticTokensRequestOptions
     */
    public ClientSemanticTokensRequestOptions $requests;

    /**
     * The token types that the client supports.
     *
     * @var list<string>
     */
    public array $tokenTypes;

    /**
     * The token modifiers that the client supports.
     *
     * @var list<string>
     */
    public array $tokenModifiers;

    /**
     * The token formats the clients supports.
     *
     * @var list<TokenFormat>
     */
    public array $formats;

    /**
     * Whether implementation supports dynamic registration. If this is set to `true`
     * the client supports the new `(TextDocumentRegistrationOptions & StaticRegistrationOptions)`
     * return value for the corresponding server capability as well.
     *
     * @var bool|null
     */
    public ?bool $dynamicRegistration;

    /**
     * Whether the client supports tokens that can overlap each other.
     *
     * @var bool|null
     */
    public ?bool $overlappingTokenSupport;

    /**
     * Whether the client supports tokens that can span multiple lines.
     *
     * @var bool|null
     */
    public ?bool $multilineTokenSupport;

    /**
     * Whether the client allows the server to actively cancel a
     * semantic token request, e.g. supports returning
     * LSPErrorCodes.ServerCancelled. If a server does the client
     * needs to retrigger the request.
     *
     * @since 3.17.0
     *
     * @var bool|null
     */
    public ?bool $serverCancelSupport;

    /**
     * Whether the client uses semantic tokens to augment existing
     * syntax tokens. If set to `true` client side created syntax
     * tokens and semantic tokens are both used for colorization. If
     * set to `false` the client only uses the returned semantic tokens
     * for colorization.
     *
     * If the value is `undefined` then the client behavior is not
     * specified.
     *
     * @since 3.17.0
     *
     * @var bool|null
     */
    public ?bool $augmentsSyntaxTokens;

    /**
     * @param ClientSemanticTokensRequestOptions $requests Which requests the client supports and might send to the server
     *                                                     depending on the server's capability. Please note that clients might not
     *                                                     show semantic tokens or degrade some of the user experience if a range
     *                                                     or full request is advertised by the client but not provided by the
     *                                                     server. If for example the client capability `requests.full` and
     *                                                     `request.range` are both set to true but the server only provides a
     *                                                     range provider the client might not render a minimap correctly or might
     *                                                     even decide to not show any semantic tokens at all.
     * @param list<string> $tokenTypes the token types that the client supports
     * @param list<string> $tokenModifiers the token modifiers that the client supports
     * @param list<TokenFormat> $formats the token formats the clients supports
     * @param bool $dynamicRegistration Whether implementation supports dynamic registration. If this is set to `true`
     *                                  the client supports the new `(TextDocumentRegistrationOptions & StaticRegistrationOptions)`
     *                                  return value for the corresponding server capability as well.
     * @param bool $overlappingTokenSupport whether the client supports tokens that can overlap each other
     * @param bool $multilineTokenSupport whether the client supports tokens that can span multiple lines
     * @param bool $serverCancelSupport Whether the client allows the server to actively cancel a
     *                                  semantic token request, e.g. supports returning
     *                                  LSPErrorCodes.ServerCancelled. If a server does the client
     *                                  needs to retrigger the request.
     *
     * @since 3.17.0
     *
     * @param bool $augmentsSyntaxTokens Whether the client uses semantic tokens to augment existing
     *                                   syntax tokens. If set to `true` client side created syntax
     *                                   tokens and semantic tokens are both used for colorization. If
     *                                   set to `false` the client only uses the returned semantic tokens
     *                                   for colorization.
     *
     * If the value is `undefined` then the client behavior is not
     * specified.
     *
     * @since 3.17.0
     */
    public function __construct(
        ClientSemanticTokensRequestOptions $requests,
        array $tokenTypes,
        array $tokenModifiers,
        array $formats,
        ?bool $dynamicRegistration = null,
        ?bool $overlappingTokenSupport = null,
        ?bool $multilineTokenSupport = null,
        ?bool $serverCancelSupport = null,
        ?bool $augmentsSyntaxTokens = null,
    ) {
        $this->requests = $requests;
        $this->tokenTypes = $tokenTypes;
        $this->tokenModifiers = $tokenModifiers;
        $this->formats = $formats;
        $this->dynamicRegistration = $dynamicRegistration;
        $this->overlappingTokenSupport = $overlappingTokenSupport;
        $this->multilineTokenSupport = $multilineTokenSupport;
        $this->serverCancelSupport = $serverCancelSupport;
        $this->augmentsSyntaxTokens = $augmentsSyntaxTokens;
    }

    /**
     * @param array<string,mixed> $array
     */
    public static function fromArray(array $array, bool $allowUnknownKeys = false): self
    {
        return Deserializer::fromArray(self::class, $array, $allowUnknownKeys);
    }
}
