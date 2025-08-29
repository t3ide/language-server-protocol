<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structure;

use T3IDE\LanguageServerProtocol\Utility\Deserializer;

/**
 * Static registration options to be returned in the initialize
 * request.
 */
class StaticRegistrationOptions extends LspBaseStructure
{
    public const PROPERTIES_DEFINITION = ['id' => []];

    /**
     * The id used to register the request. The id can be used to deregister
     * the request again. See also Registration#id.
     *
     * @var string|null
     */
    public ?string $id;

    /**
     * @param string $id The id used to register the request. The id can be used to deregister
     *                   the request again. See also Registration#id.
     */
    public function __construct(?string $id = null)
    {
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
