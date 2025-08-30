<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structure;

use T3IDE\LanguageServerProtocol\Utility\Deserializer;

/**
 * A previous result id in a workspace pull request.
 *
 * @since 3.17.0
 */
class PreviousResultId extends LspBaseStructure
{
    public const PROPERTIES_DEFINITION = ['uri' => ['required' => true], 'value' => ['required' => true]];

    /**
     * The URI for which the client knowns a
     * result id.
     *
     * @var string
     */
    public string $uri;

    /**
     * The value of the previous result id.
     *
     * @var string
     */
    public string $value;

    /**
     * @param string $uri the URI for which the client knowns a
     *                    result id
     * @param string $value the value of the previous result id
     */
    public function __construct(string $uri, string $value)
    {
        $this->uri = $uri ? urldecode($uri) : $uri;
        $this->value = $value;
    }

    /**
     * @param array<string,mixed> $array
     */
    public static function fromArray(array $array, bool $allowUnknownKeys = false): self
    {
        return Deserializer::fromArray(self::class, $array, $allowUnknownKeys);
    }
}
