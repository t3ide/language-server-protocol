<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structure;

use T3IDE\LanguageServerProtocol\Utility\Deserializer;

/**
 * Represents a color in RGBA space.
 */
class Color extends LspBaseStructure
{
    public const PROPERTIES_DEFINITION = [
        'red' => ['required' => true],
        'green' => ['required' => true],
        'blue' => ['required' => true],
        'alpha' => ['required' => true],
    ];

    /**
     * The red component of this color in the range [0-1].
     *
     * @var float
     */
    public float $red;

    /**
     * The green component of this color in the range [0-1].
     *
     * @var float
     */
    public float $green;

    /**
     * The blue component of this color in the range [0-1].
     *
     * @var float
     */
    public float $blue;

    /**
     * The alpha component of this color in the range [0-1].
     *
     * @var float
     */
    public float $alpha;

    /**
     * @param float $red the red component of this color in the range [0-1]
     * @param float $green the green component of this color in the range [0-1]
     * @param float $blue the blue component of this color in the range [0-1]
     * @param float $alpha the alpha component of this color in the range [0-1]
     */
    public function __construct(float $red, float $green, float $blue, float $alpha)
    {
        $this->red = $red;
        $this->green = $green;
        $this->blue = $blue;
        $this->alpha = $alpha;
    }

    /**
     * @param array<string,mixed> $array
     */
    public static function fromArray(array $array, bool $allowUnknownKeys = false): self
    {
        return Deserializer::fromArray(self::class, $array, $allowUnknownKeys);
    }
}
