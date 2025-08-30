<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structure;

use T3IDE\LanguageServerProtocol\Utility\Deserializer;

/**
 * Represents the connection of two locations. Provides additional metadata over normal {@link Location locations},
 * including an origin range.
 */
class LocationLink extends LspBaseStructure
{
    public const PROPERTIES_DEFINITION = [
        'targetUri' => ['required' => true],
        'targetRange' => [
            'types' => [Range::class],
            'iterable' => false,
            'required' => true,
        ],
        'targetSelectionRange' => [
            'types' => [Range::class],
            'iterable' => false,
            'required' => true,
        ],
        'originSelectionRange' => [
            'types' => [Range::class],
            'iterable' => false,
            'required' => false,
        ],
    ];

    /**
     * The target resource identifier of this link.
     *
     * @var string
     */
    public string $targetUri;

    /**
     * The full target range of this link. If the target for example is a symbol then target range is the
     * range enclosing this symbol not including leading/trailing whitespace but everything else
     * like comments. This information is typically used to highlight the range in the editor.
     *
     * @var Range
     */
    public Range $targetRange;

    /**
     * The range that should be selected and revealed when this link is being followed, e.g the name of a function.
     * Must be contained by the `targetRange`. See also `DocumentSymbol#range`.
     *
     * @var Range
     */
    public Range $targetSelectionRange;

    /**
     * Span of the origin of this link.
     *
     * Used as the underlined span for mouse interaction. Defaults to the word range at
     * the definition position.
     *
     * @var Range|null
     */
    public ?Range $originSelectionRange;

    /**
     * @param string $targetUri the target resource identifier of this link
     * @param Range $targetRange The full target range of this link. If the target for example is a symbol then target range is the
     *                           range enclosing this symbol not including leading/trailing whitespace but everything else
     *                           like comments. This information is typically used to highlight the range in the editor.
     * @param Range $targetSelectionRange The range that should be selected and revealed when this link is being followed, e.g the name of a function.
     *                                    Must be contained by the `targetRange`. See also `DocumentSymbol#range`
     * @param Range $originSelectionRange Span of the origin of this link.
     *
     * Used as the underlined span for mouse interaction. Defaults to the word range at
     * the definition position.
     */
    public function __construct(
        string $targetUri,
        Range $targetRange,
        Range $targetSelectionRange,
        ?Range $originSelectionRange = null,
    ) {
        $this->targetUri = $targetUri ? urldecode($targetUri) : $targetUri;
        $this->targetRange = $targetRange;
        $this->targetSelectionRange = $targetSelectionRange;
        $this->originSelectionRange = $originSelectionRange;
    }

    /**
     * @param array<string,mixed> $array
     */
    public static function fromArray(array $array, bool $allowUnknownKeys = false): self
    {
        return Deserializer::fromArray(self::class, $array, $allowUnknownKeys);
    }
}
