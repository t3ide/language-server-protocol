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
class StaleRequestSupportOptions extends LspBaseStructure
{
    public const PROPERTIES_DEFINITION = [
        'cancel' => ['required' => true],
        'retryOnContentModified' => ['required' => true],
    ];

    /**
     * The client will actively cancel the request.
     *
     * @var bool
     */
    public bool $cancel;

    /**
     * The list of requests for which the client
     * will retry the request if it receives a
     * response with error code `ContentModified`.
     *
     * @var list<string>
     */
    public array $retryOnContentModified;

    /**
     * @param bool $cancel the client will actively cancel the request
     * @param list<string> $retryOnContentModified The list of requests for which the client
     *                                             will retry the request if it receives a
     *                                             response with error code `ContentModified`
     */
    public function __construct(bool $cancel, array $retryOnContentModified)
    {
        $this->cancel = $cancel;
        $this->retryOnContentModified = $retryOnContentModified;
    }

    /**
     * @param array<string,mixed> $array
     */
    public static function fromArray(array $array, bool $allowUnknownKeys = false): self
    {
        return Deserializer::fromArray(self::class, $array, $allowUnknownKeys);
    }
}
