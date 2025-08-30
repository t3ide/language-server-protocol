<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structure;

use T3IDE\LanguageServerProtocol\Enumeration\FileChangeType;
use T3IDE\LanguageServerProtocol\Utility\Deserializer;

/**
 * An event describing a file change.
 */
class FileEvent extends LspBaseStructure
{
    public const PROPERTIES_DEFINITION = [
        'uri' => ['required' => true],
        'type' => [
            'enum' => FileChangeType::class,
            'iterable' => false,
            'required' => true,
        ],
    ];

    /**
     * The file's uri.
     *
     * @var string
     */
    public string $uri;

    /**
     * The change type.
     *
     * @var FileChangeType
     */
    public FileChangeType $type;

    /**
     * @param string $uri the file's uri
     * @param FileChangeType $type the change type
     */
    public function __construct(string $uri, FileChangeType $type)
    {
        $this->uri = $uri ? urldecode($uri) : $uri;
        $this->type = $type;
    }

    /**
     * @param array<string,mixed> $array
     */
    public static function fromArray(array $array, bool $allowUnknownKeys = false): self
    {
        return Deserializer::fromArray(self::class, $array, $allowUnknownKeys);
    }
}
