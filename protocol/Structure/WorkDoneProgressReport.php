<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structure;

use T3IDE\LanguageServerProtocol\Utility\Deserializer;

class WorkDoneProgressReport extends LspBaseStructure
{
    public const PROPERTIES_DEFINITION = [
        'kind' => ['required' => true],
        'cancellable' => [],
        'message' => [],
        'percentage' => [],
    ];

    /**
     * @var 'report'
     */
    public string $kind;

    /**
     * Controls enablement state of a cancel button.
     *
     * Clients that don't support cancellation or don't support controlling the button's
     * enablement state are allowed to ignore the property.
     *
     * @var bool|null
     */
    public ?bool $cancellable;

    /**
     * Optional, more detailed associated progress message. Contains
     * complementary information to the `title`.
     *
     * Examples: "3/25 files", "project/src/module2", "node_modules/some_dep".
     * If unset, the previous progress message (if any) is still valid.
     *
     * @var string|null
     */
    public ?string $message;

    /**
     * Optional progress percentage to display (value 100 is considered 100%).
     * If not provided infinite progress is assumed and clients are allowed
     * to ignore the `percentage` value in subsequent in report notifications.
     *
     * The value should be steadily rising. Clients are free to ignore values
     * that are not following this rule. The value range is [0, 100]
     *
     * @var int<0,max>|null
     */
    public ?int $percentage;

    /**
     * @param 'report' $kind
     * @param bool $cancellable Controls enablement state of a cancel button.
     *
     * Clients that don't support cancellation or don't support controlling the button's
     * enablement state are allowed to ignore the property.
     * @param string $message Optional, more detailed associated progress message. Contains
     *                        complementary information to the `title`.
     *
     * Examples: "3/25 files", "project/src/module2", "node_modules/some_dep".
     * If unset, the previous progress message (if any) is still valid.
     * @param int<0,max> $percentage Optional progress percentage to display (value 100 is considered 100%).
     *                               If not provided infinite progress is assumed and clients are allowed
     *                               to ignore the `percentage` value in subsequent in report notifications.
     *
     * The value should be steadily rising. Clients are free to ignore values
     * that are not following this rule. The value range is [0, 100]
     */
    public function __construct(
        string $kind,
        ?bool $cancellable = null,
        ?string $message = null,
        ?int $percentage = null,
    ) {
        $this->kind = $kind;
        $this->cancellable = $cancellable;
        $this->message = $message;
        $this->percentage = $percentage;
    }

    /**
     * @param array<string,mixed> $array
     */
    public static function fromArray(array $array, bool $allowUnknownKeys = false): self
    {
        return Deserializer::fromArray(self::class, $array, $allowUnknownKeys);
    }
}
