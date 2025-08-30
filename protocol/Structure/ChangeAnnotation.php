<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structure;

use T3IDE\LanguageServerProtocol\Utility\Deserializer;

/**
 * Additional information that describes document changes.
 *
 * @since 3.16.0
 */
class ChangeAnnotation extends LspBaseStructure
{
    public const PROPERTIES_DEFINITION = ['label' => ['required' => true], 'needsConfirmation' => [], 'description' => []];

    /**
     * A human-readable string describing the actual change. The string
     * is rendered prominent in the user interface.
     *
     * @var string
     */
    public string $label;

    /**
     * A flag which indicates that user confirmation is needed
     * before applying the change.
     *
     * @var bool|null
     */
    public ?bool $needsConfirmation;

    /**
     * A human-readable string which is rendered less prominent in
     * the user interface.
     *
     * @var string|null
     */
    public ?string $description;

    /**
     * @param string $label A human-readable string describing the actual change. The string
     *                      is rendered prominent in the user interface.
     * @param bool $needsConfirmation a flag which indicates that user confirmation is needed
     *                                before applying the change
     * @param string $description a human-readable string which is rendered less prominent in
     *                            the user interface
     */
    public function __construct(string $label, ?bool $needsConfirmation = null, ?string $description = null)
    {
        $this->label = $label;
        $this->needsConfirmation = $needsConfirmation;
        $this->description = $description;
    }

    /**
     * @param array<string,mixed> $array
     */
    public static function fromArray(array $array, bool $allowUnknownKeys = false): self
    {
        return Deserializer::fromArray(self::class, $array, $allowUnknownKeys);
    }
}
