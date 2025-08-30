<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structure;

use T3IDE\LanguageServerProtocol\Utility\Deserializer;

/**
 * A workspace folder inside a client.
 */
class WorkspaceFolder extends LspBaseStructure
{
    public const PROPERTIES_DEFINITION = ['uri' => ['required' => true], 'name' => ['required' => true]];

    /**
     * The associated URI for this workspace folder.
     *
     * @var string
     */
    public string $uri;

    /**
     * The name of the workspace folder. Used to refer to this
     * workspace folder in the user interface.
     *
     * @var string
     */
    public string $name;

    /**
     * @param string $uri the associated URI for this workspace folder
     * @param string $name The name of the workspace folder. Used to refer to this
     *                     workspace folder in the user interface.
     */
    public function __construct(string $uri, string $name)
    {
        $this->uri = $uri ? urldecode($uri) : $uri;
        $this->name = $name;
    }

    /**
     * @param array<string,mixed> $array
     */
    public static function fromArray(array $array, bool $allowUnknownKeys = false): self
    {
        return Deserializer::fromArray(self::class, $array, $allowUnknownKeys);
    }
}
