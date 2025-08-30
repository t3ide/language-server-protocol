<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structure;

use T3IDE\LanguageServerProtocol\Utility\Deserializer;

class ColorPresentation extends LspBaseStructure
{
    public const PROPERTIES_DEFINITION = [
        'label' => ['required' => true],
        'textEdit' => [
            'types' => [TextEdit::class],
            'iterable' => false,
            'required' => false,
        ],
        'additionalTextEdits' => [
            'types' => [TextEdit::class],
            'iterable' => true,
            'required' => false,
        ],
    ];

    /**
     * The label of this color presentation. It will be shown on the color
     * picker header. By default this is also the text that is inserted when selecting
     * this color presentation.
     *
     * @var string
     */
    public string $label;

    /**
     * An {@link TextEdit edit} which is applied to a document when selecting
     * this presentation for the color.  When `falsy` the {@link ColorPresentation.label label}
     * is used.
     *
     * @var TextEdit|null
     */
    public ?TextEdit $textEdit;

    /**
     * An optional array of additional {@link TextEdit text edits} that are applied when
     * selecting this color presentation. Edits must not overlap with the main {@link ColorPresentation.textEdit edit} nor with themselves.
     *
     * @var list<TextEdit>|null
     */
    public ?array $additionalTextEdits;

    /**
     * @param string $label The label of this color presentation. It will be shown on the color
     *                      picker header. By default this is also the text that is inserted when selecting
     *                      this color presentation.
     * @param TextEdit $textEdit An {@link TextEdit edit} which is applied to a document when selecting
     *                           this presentation for the color.  When `falsy` the {@link ColorPresentation.label label}
     *                           is used.
     * @param list<TextEdit> $additionalTextEdits An optional array of additional {@link TextEdit text edits} that are applied when
     *                                            selecting this color presentation. Edits must not overlap with the main {@link ColorPresentation.textEdit edit} nor with themselves.
     */
    public function __construct(string $label, ?TextEdit $textEdit = null, ?array $additionalTextEdits = null)
    {
        $this->label = $label;
        $this->textEdit = $textEdit;
        $this->additionalTextEdits = $additionalTextEdits;
    }

    /**
     * @param array<string,mixed> $array
     */
    public static function fromArray(array $array, bool $allowUnknownKeys = false): self
    {
        return Deserializer::fromArray(self::class, $array, $allowUnknownKeys);
    }
}
