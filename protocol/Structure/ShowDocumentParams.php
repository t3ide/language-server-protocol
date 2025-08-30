<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structure;

use T3IDE\LanguageServerProtocol\Utility\Deserializer;

/**
 * Params to show a resource in the UI.
 *
 * @since 3.16.0
 */
class ShowDocumentParams extends LspBaseStructure
{
    public const PROPERTIES_DEFINITION = [
        'uri' => ['required' => true],
        'external' => [],
        'takeFocus' => [],
        'selection' => [
            'types' => [Range::class],
            'iterable' => false,
            'required' => false,
        ],
    ];

    /**
     * The uri to show.
     *
     * @var string
     */
    public string $uri;

    /**
     * Indicates to show the resource in an external program.
     * To show, for example, `https://code.visualstudio.com/`
     * in the default WEB browser set `external` to `true`.
     *
     * @var bool|null
     */
    public ?bool $external;

    /**
     * An optional property to indicate whether the editor
     * showing the document should take focus or not.
     * Clients might ignore this property if an external
     * program is started.
     *
     * @var bool|null
     */
    public ?bool $takeFocus;

    /**
     * An optional selection range if the document is a text
     * document. Clients might ignore the property if an
     * external program is started or the file is not a text
     * file.
     *
     * @var Range|null
     */
    public ?Range $selection;

    /**
     * @param string $uri the uri to show
     * @param bool $external Indicates to show the resource in an external program.
     *                       To show, for example, `https://code.visualstudio.com/`
     *                       in the default WEB browser set `external` to `true`.
     * @param bool $takeFocus An optional property to indicate whether the editor
     *                        showing the document should take focus or not.
     *                        Clients might ignore this property if an external
     *                        program is started.
     * @param Range $selection An optional selection range if the document is a text
     *                         document. Clients might ignore the property if an
     *                         external program is started or the file is not a text
     *                         file.
     */
    public function __construct(string $uri, ?bool $external = null, ?bool $takeFocus = null, ?Range $selection = null)
    {
        $this->uri = $uri ? urldecode($uri) : $uri;
        $this->external = $external;
        $this->takeFocus = $takeFocus;
        $this->selection = $selection;
    }

    /**
     * @param array<string,mixed> $array
     */
    public static function fromArray(array $array, bool $allowUnknownKeys = false): self
    {
        return Deserializer::fromArray(self::class, $array, $allowUnknownKeys);
    }
}
