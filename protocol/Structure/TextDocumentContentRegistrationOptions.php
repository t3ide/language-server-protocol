<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structure;

use T3IDE\LanguageServerProtocol\Utility\Deserializer;

/**
 * Text document content provider registration options.
 *
 * @since 3.18.0
 *
 * @proposed
 *
 * @todo is proposed and may be changed
 */
class TextDocumentContentRegistrationOptions extends TextDocumentContentOptions
{
    public const PROPERTIES_DEFINITION = ['schemes' => ['required' => true], 'id' => []];

    /**
     * The schemes for which the server provides content.
     *
     * @var list<string>
     */
    public array $schemes;

    /**
     * The id used to register the request. The id can be used to deregister
     * the request again. See also Registration#id.
     *
     * @var string|null
     */
    public ?string $id;

    /**
     * @param list<string> $schemes the schemes for which the server provides content
     * @param string $id The id used to register the request. The id can be used to deregister
     *                   the request again. See also Registration#id.
     */
    public function __construct(array $schemes, ?string $id = null)
    {
        $this->schemes = $schemes;
        $this->id = $id;
    }

    /**
     * @param array<string,mixed> $array
     */
    public static function fromArray(array $array, bool $allowUnknownKeys = false): self
    {
        return Deserializer::fromArray(self::class, $array, $allowUnknownKeys);
    }
}
