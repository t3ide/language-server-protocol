<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structure;

use T3IDE\LanguageServerProtocol\Utility\Deserializer;

/**
 * Parameters of the workspace diagnostic request.
 *
 * @since 3.17.0
 */
class WorkspaceDiagnosticParams extends LspBaseStructure
{
    public const PROPERTIES_DEFINITION = [
        'previousResultIds' => [
            'types' => [PreviousResultId::class],
            'iterable' => true,
            'required' => true,
        ],
        'identifier' => [],
        'workDoneToken' => [],
        'partialResultToken' => [],
    ];

    /**
     * The currently known diagnostic reports with their
     * previous result ids.
     *
     * @var list<PreviousResultId>
     */
    public array $previousResultIds;

    /**
     * The additional identifier provided during registration.
     *
     * @var string|null
     */
    public ?string $identifier;

    /**
     * An optional token that a server can use to report work done progress.
     *
     * @var int|string|null
     */
    public int|string|null $workDoneToken;

    /**
     * An optional token that a server can use to report partial results (e.g. streaming) to
     * the client.
     *
     * @var int|string|null
     */
    public int|string|null $partialResultToken;

    /**
     * @param list<PreviousResultId> $previousResultIds the currently known diagnostic reports with their
     *                                                  previous result ids
     * @param string $identifier the additional identifier provided during registration
     * @param int|string $workDoneToken an optional token that a server can use to report work done progress
     * @param int|string $partialResultToken An optional token that a server can use to report partial results (e.g. streaming) to
     *                                       the client.
     */
    public function __construct(
        array $previousResultIds,
        ?string $identifier = null,
        int|string|null $workDoneToken = null,
        int|string|null $partialResultToken = null,
    ) {
        $this->previousResultIds = $previousResultIds;
        $this->identifier = $identifier;
        $this->workDoneToken = $workDoneToken;
        $this->partialResultToken = $partialResultToken;
    }

    /**
     * @param array<string,mixed> $array
     */
    public static function fromArray(array $array, bool $allowUnknownKeys = false): self
    {
        return Deserializer::fromArray(self::class, $array, $allowUnknownKeys);
    }
}
