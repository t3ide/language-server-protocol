<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structure;

use T3IDE\LanguageServerProtocol\Utility\Deserializer;

/**
 * An inlay hint label part allows for interactive and composite labels
 * of inlay hints.
 *
 * @since 3.17.0
 */
class InlayHintLabelPart extends LspBaseStructure
{
    public const PROPERTIES_DEFINITION = [
        'value' => ['required' => true],
        'tooltip' => [
            'types' => [MarkupContent::class],
            'iterable' => false,
            'required' => false,
        ],
        'location' => [
            'types' => [Location::class],
            'iterable' => false,
            'required' => false,
        ],
        'command' => [
            'types' => [Command::class],
            'iterable' => false,
            'required' => false,
        ],
    ];

    /**
     * The value of this label part.
     *
     * @var string
     */
    public string $value;

    /**
     * The tooltip text when you hover over this label part. Depending on
     * the client capability `inlayHint.resolveSupport` clients might resolve
     * this property late using the resolve request.
     *
     * @var MarkupContent|string|null
     */
    public string|MarkupContent|null $tooltip;

    /**
     * An optional source code location that represents this
     * label part.
     *
     * The editor will use this location for the hover and for code navigation
     * features: This part will become a clickable link that resolves to the
     * definition of the symbol at the given location (not necessarily the
     * location itself), it shows the hover that shows at the given location,
     * and it shows a context menu with further code navigation commands.
     *
     * Depending on the client capability `inlayHint.resolveSupport` clients
     * might resolve this property late using the resolve request.
     *
     * @var Location|null
     */
    public ?Location $location;

    /**
     * An optional command for this label part.
     *
     * Depending on the client capability `inlayHint.resolveSupport` clients
     * might resolve this property late using the resolve request.
     *
     * @var Command|null
     */
    public ?Command $command;

    /**
     * @param string $value the value of this label part
     * @param MarkupContent|string $tooltip The tooltip text when you hover over this label part. Depending on
     *                                      the client capability `inlayHint.resolveSupport` clients might resolve
     *                                      this property late using the resolve request.
     * @param Location $location An optional source code location that represents this
     *                           label part.
     *
     * The editor will use this location for the hover and for code navigation
     * features: This part will become a clickable link that resolves to the
     * definition of the symbol at the given location (not necessarily the
     * location itself), it shows the hover that shows at the given location,
     * and it shows a context menu with further code navigation commands.
     *
     * Depending on the client capability `inlayHint.resolveSupport` clients
     * might resolve this property late using the resolve request.
     * @param Command $command An optional command for this label part.
     *
     * Depending on the client capability `inlayHint.resolveSupport` clients
     * might resolve this property late using the resolve request.
     */
    public function __construct(
        string $value,
        string|MarkupContent|null $tooltip = null,
        ?Location $location = null,
        ?Command $command = null,
    ) {
        $this->value = $value;
        $this->tooltip = $tooltip;
        $this->location = $location;
        $this->command = $command;
    }

    /**
     * @param array<string,mixed> $array
     */
    public static function fromArray(array $array, bool $allowUnknownKeys = false): self
    {
        return Deserializer::fromArray(self::class, $array, $allowUnknownKeys);
    }
}
