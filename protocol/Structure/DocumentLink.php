<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structure;

use T3IDE\LanguageServerProtocol\Utility\Deserializer;

/**
 * A document link is a range in a text document that links to an internal or external resource, like another
 * text document or a web site.
 */
class DocumentLink extends LspBaseStructure
{
    public const PROPERTIES_DEFINITION = [
        'range' => [
            'types' => [Range::class],
            'iterable' => false,
            'required' => true,
        ],
        'target' => [],
        'tooltip' => [],
        'data' => [],
    ];

    /**
     * The range this link applies to.
     *
     * @var Range
     */
    public Range $range;

    /**
     * The uri this link points to. If missing a resolve request is sent later.
     *
     * @var string|null
     */
    public ?string $target;

    /**
     * The tooltip text when you hover over this link.
     *
     * If a tooltip is provided, is will be displayed in a string that includes instructions on how to
     * trigger the link, such as `{0} (ctrl + click)`. The specific instructions vary depending on OS,
     * user settings, and localization.
     *
     * @since 3.15.0
     *
     * @var string|null
     */
    public ?string $tooltip;

    /**
     * A data entry field that is preserved on a document link between a
     * DocumentLinkRequest and a DocumentLinkResolveRequest.
     *
     * @var mixed|null
     */
    public mixed $data;

    /**
     * @param Range $range the range this link applies to
     * @param string $target The uri this link points to. If missing a resolve request is sent later.
     * @param string $tooltip The tooltip text when you hover over this link.
     *
     * If a tooltip is provided, is will be displayed in a string that includes instructions on how to
     * trigger the link, such as `{0} (ctrl + click)`. The specific instructions vary depending on OS,
     * user settings, and localization.
     *
     * @since 3.15.0
     *
     * @param mixed $data a data entry field that is preserved on a document link between a
     *                    DocumentLinkRequest and a DocumentLinkResolveRequest
     */
    public function __construct(Range $range, ?string $target = null, ?string $tooltip = null, mixed $data = null)
    {
        $this->range = $range;
        $this->target = $target ? urldecode($target) : $target;
        $this->tooltip = $tooltip;
        $this->data = $data;
    }

    /**
     * @param array<string,mixed> $array
     */
    public static function fromArray(array $array, bool $allowUnknownKeys = false): self
    {
        return Deserializer::fromArray(self::class, $array, $allowUnknownKeys);
    }
}
