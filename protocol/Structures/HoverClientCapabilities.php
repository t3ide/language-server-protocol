<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structures;

use T3IDE\LanguageServerProtocol\Enumerations\MarkupKind;
use T3IDE\LanguageServerProtocol\Utility\Deserializer;

readonly class HoverClientCapabilities
{
    public const PROPERTIES_DEFINITION = ['dynamicRegistration' => [], 'contentFormat' => []];

    /**
     * Whether hover supports dynamic registration.
     */
    public ?bool $dynamicRegistration;

    /**
     * Client supports the following content formats for the content
     * property. The order describes the preferred format of the client.
     *
     * @var list<MarkupKind>|null
     */
    public ?array $contentFormat;

    /**
     * @param bool $dynamicRegistration whether hover supports dynamic registration
     * @param list<MarkupKind> $contentFormat Client supports the following content formats for the content
     *                                        property. The order describes the preferred format of the client.
     */
    public function __construct(?bool $dynamicRegistration = null, ?array $contentFormat = null)
    {
        $this->dynamicRegistration = $dynamicRegistration;
        $this->contentFormat = $contentFormat;
    }

    /**
     * @param array<string,mixed> $array
     */
    public static function fromArray(array $array, bool $allowUnknownKeys = false): self
    {
        return Deserializer::fromArray(self::class, $array, $allowUnknownKeys);
    }
}
