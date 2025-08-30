<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structure;

use T3IDE\LanguageServerProtocol\Enumeration\PositionEncodingKind;
use T3IDE\LanguageServerProtocol\Utility\Deserializer;

/**
 * General client capabilities.
 *
 * @since 3.16.0
 */
class GeneralClientCapabilities extends LspBaseStructure
{
    public const PROPERTIES_DEFINITION = [
        'staleRequestSupport' => [
            'types' => [StaleRequestSupportOptions::class],
            'iterable' => false,
            'required' => false,
        ],
        'regularExpressions' => [
            'types' => [RegularExpressionsClientCapabilities::class],
            'iterable' => false,
            'required' => false,
        ],
        'markdown' => [
            'types' => [MarkdownClientCapabilities::class],
            'iterable' => false,
            'required' => false,
        ],
        'positionEncodings' => [],
    ];

    /**
     * Client capability that signals how the client
     * handles stale requests (e.g. a request
     * for which the client will not process the response
     * anymore since the information is outdated).
     *
     * @since 3.17.0
     *
     * @var StaleRequestSupportOptions|null
     */
    public ?StaleRequestSupportOptions $staleRequestSupport;

    /**
     * Client capabilities specific to regular expressions.
     *
     * @since 3.16.0
     *
     * @var RegularExpressionsClientCapabilities|null
     */
    public ?RegularExpressionsClientCapabilities $regularExpressions;

    /**
     * Client capabilities specific to the client's markdown parser.
     *
     * @since 3.16.0
     *
     * @var MarkdownClientCapabilities|null
     */
    public ?MarkdownClientCapabilities $markdown;

    /**
     * The position encodings supported by the client. Client and server
     * have to agree on the same position encoding to ensure that offsets
     * (e.g. character position in a line) are interpreted the same on both
     * sides.
     *
     * To keep the protocol backwards compatible the following applies: if
     * the value 'utf-16' is missing from the array of position encodings
     * servers can assume that the client supports UTF-16. UTF-16 is
     * therefore a mandatory encoding.
     *
     * If omitted it defaults to ['utf-16'].
     *
     * Implementation considerations: since the conversion from one encoding
     * into another requires the content of the file / line the conversion
     * is best done where the file is read which is usually on the server
     * side.
     *
     * @since 3.17.0
     *
     * @var list<PositionEncodingKind|string>|null
     */
    public ?array $positionEncodings;

    /**
     * @param StaleRequestSupportOptions $staleRequestSupport Client capability that signals how the client
     *                                                        handles stale requests (e.g. a request
     *                                                        for which the client will not process the response
     *                                                        anymore since the information is outdated).
     *
     * @since 3.17.0
     *
     * @param RegularExpressionsClientCapabilities $regularExpressions client capabilities specific to regular expressions
     *
     * @since 3.16.0
     *
     * @param MarkdownClientCapabilities $markdown client capabilities specific to the client's markdown parser
     *
     * @since 3.16.0
     *
     * @param list<PositionEncodingKind|string> $positionEncodings The position encodings supported by the client. Client and server
     *                                                             have to agree on the same position encoding to ensure that offsets
     *                                                             (e.g. character position in a line) are interpreted the same on both
     *                                                             sides.
     *
     * To keep the protocol backwards compatible the following applies: if
     * the value 'utf-16' is missing from the array of position encodings
     * servers can assume that the client supports UTF-16. UTF-16 is
     * therefore a mandatory encoding.
     *
     * If omitted it defaults to ['utf-16'].
     *
     * Implementation considerations: since the conversion from one encoding
     * into another requires the content of the file / line the conversion
     * is best done where the file is read which is usually on the server
     * side.
     *
     * @since 3.17.0
     */
    public function __construct(
        ?StaleRequestSupportOptions $staleRequestSupport = null,
        ?RegularExpressionsClientCapabilities $regularExpressions = null,
        ?MarkdownClientCapabilities $markdown = null,
        ?array $positionEncodings = null,
    ) {
        $this->staleRequestSupport = $staleRequestSupport;
        $this->regularExpressions = $regularExpressions;
        $this->markdown = $markdown;
        $this->positionEncodings = $positionEncodings;
    }

    /**
     * @param array<string,mixed> $array
     */
    public static function fromArray(array $array, bool $allowUnknownKeys = false): self
    {
        return Deserializer::fromArray(self::class, $array, $allowUnknownKeys);
    }
}
