<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structure;

use T3IDE\LanguageServerProtocol\Enumeration\InlayHintKind;
use T3IDE\LanguageServerProtocol\Utility\Deserializer;

/**
 * Inlay hint information.
 *
 * @since 3.17.0
 */
class InlayHint extends LspBaseStructure
{
    public const PROPERTIES_DEFINITION = [
        'position' => [
            'types' => [Position::class],
            'iterable' => false,
            'required' => true,
        ],
        'label' => [
            'types' => [InlayHintLabelPart::class],
            'iterable' => false,
            'required' => true,
        ],
        'kind' => [
            'enum' => InlayHintKind::class,
            'iterable' => false,
            'required' => false,
        ],
        'textEdits' => [
            'types' => [TextEdit::class],
            'iterable' => true,
            'required' => false,
        ],
        'tooltip' => [
            'types' => [MarkupContent::class],
            'iterable' => false,
            'required' => false,
        ],
        'paddingLeft' => [],
        'paddingRight' => [],
        'data' => [],
    ];

    /**
     * The position of this hint.
     *
     * If multiple hints have the same position, they will be shown in the order
     * they appear in the response.
     *
     * @var Position
     */
    public Position $position;

    /**
     * The label of this hint. A human readable string or an array of
     * InlayHintLabelPart label parts.
     *
     * *Note* that neither the string nor the label part can be empty.
     *
     * @var list<InlayHintLabelPart>|string
     */
    public string|array $label;

    /**
     * The kind of this hint. Can be omitted in which case the client
     * should fall back to a reasonable default.
     *
     * @var InlayHintKind|null
     */
    public ?InlayHintKind $kind;

    /**
     * Optional text edits that are performed when accepting this inlay hint.
     *
     * *Note* that edits are expected to change the document so that the inlay
     * hint (or its nearest variant) is now part of the document and the inlay
     * hint itself is now obsolete.
     *
     * @var list<TextEdit>|null
     */
    public ?array $textEdits;

    /**
     * The tooltip text when you hover over this item.
     *
     * @var MarkupContent|string|null
     */
    public string|MarkupContent|null $tooltip;

    /**
     * Render padding before the hint.
     *
     * Note: Padding should use the editor's background color, not the
     * background color of the hint itself. That means padding can be used
     * to visually align/separate an inlay hint.
     *
     * @var bool|null
     */
    public ?bool $paddingLeft;

    /**
     * Render padding after the hint.
     *
     * Note: Padding should use the editor's background color, not the
     * background color of the hint itself. That means padding can be used
     * to visually align/separate an inlay hint.
     *
     * @var bool|null
     */
    public ?bool $paddingRight;

    /**
     * A data entry field that is preserved on an inlay hint between
     * a `textDocument/inlayHint` and a `inlayHint/resolve` request.
     *
     * @var mixed|null
     */
    public mixed $data;

    /**
     * @param Position $position The position of this hint.
     *
     * If multiple hints have the same position, they will be shown in the order
     * they appear in the response.
     * @param list<InlayHintLabelPart>|string $label The label of this hint. A human readable string or an array of
     *                                               InlayHintLabelPart label parts.
     *
     * *Note* that neither the string nor the label part can be empty.
     * @param InlayHintKind $kind The kind of this hint. Can be omitted in which case the client
     *                            should fall back to a reasonable default.
     * @param list<TextEdit> $textEdits Optional text edits that are performed when accepting this inlay hint.
     *
     * *Note* that edits are expected to change the document so that the inlay
     * hint (or its nearest variant) is now part of the document and the inlay
     * hint itself is now obsolete.
     * @param MarkupContent|string $tooltip the tooltip text when you hover over this item
     * @param bool $paddingLeft Render padding before the hint.
     *
     * Note: Padding should use the editor's background color, not the
     * background color of the hint itself. That means padding can be used
     * to visually align/separate an inlay hint.
     * @param bool $paddingRight Render padding after the hint.
     *
     * Note: Padding should use the editor's background color, not the
     * background color of the hint itself. That means padding can be used
     * to visually align/separate an inlay hint.
     * @param mixed $data a data entry field that is preserved on an inlay hint between
     *                    a `textDocument/inlayHint` and a `inlayHint/resolve` request
     */
    public function __construct(
        Position $position,
        string|array $label,
        ?InlayHintKind $kind = null,
        ?array $textEdits = null,
        string|MarkupContent|null $tooltip = null,
        ?bool $paddingLeft = null,
        ?bool $paddingRight = null,
        mixed $data = null,
    ) {
        $this->position = $position;
        $this->label = $label;
        $this->kind = $kind;
        $this->textEdits = $textEdits;
        $this->tooltip = $tooltip;
        $this->paddingLeft = $paddingLeft;
        $this->paddingRight = $paddingRight;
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
