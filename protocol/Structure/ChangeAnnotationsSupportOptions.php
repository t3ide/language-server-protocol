<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structure;

use T3IDE\LanguageServerProtocol\Utility\Deserializer;

/**
 * @since 3.18.0
 */
class ChangeAnnotationsSupportOptions extends LspBaseStructure
{
    public const PROPERTIES_DEFINITION = ['groupsOnLabel' => []];

    /**
     * Whether the client groups edits with equal labels into tree nodes,
     * for instance all edits labelled with "Changes in Strings" would
     * be a tree node.
     *
     * @var bool|null
     */
    public ?bool $groupsOnLabel;

    /**
     * @param bool $groupsOnLabel whether the client groups edits with equal labels into tree nodes,
     *                            for instance all edits labelled with "Changes in Strings" would
     *                            be a tree node
     */
    public function __construct(?bool $groupsOnLabel = null)
    {
        $this->groupsOnLabel = $groupsOnLabel;
    }

    /**
     * @param array<string,mixed> $array
     */
    public static function fromArray(array $array, bool $allowUnknownKeys = false): self
    {
        return Deserializer::fromArray(self::class, $array, $allowUnknownKeys);
    }
}
