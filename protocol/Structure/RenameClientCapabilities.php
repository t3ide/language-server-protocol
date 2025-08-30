<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structure;

use T3IDE\LanguageServerProtocol\Enumeration\PrepareSupportDefaultBehavior;
use T3IDE\LanguageServerProtocol\Utility\Deserializer;

class RenameClientCapabilities extends LspBaseStructure
{
    public const PROPERTIES_DEFINITION = [
        'dynamicRegistration' => [],
        'prepareSupport' => [],
        'prepareSupportDefaultBehavior' => [
            'enum' => PrepareSupportDefaultBehavior::class,
            'iterable' => false,
            'required' => false,
        ],
        'honorsChangeAnnotations' => [],
    ];

    /**
     * Whether rename supports dynamic registration.
     *
     * @var bool|null
     */
    public ?bool $dynamicRegistration;

    /**
     * Client supports testing for validity of rename operations
     * before execution.
     *
     * @since 3.12.0
     *
     * @var bool|null
     */
    public ?bool $prepareSupport;

    /**
     * Client supports the default behavior result.
     *
     * The value indicates the default behavior used by the
     * client.
     *
     * @since 3.16.0
     *
     * @var PrepareSupportDefaultBehavior|null
     */
    public ?PrepareSupportDefaultBehavior $prepareSupportDefaultBehavior;

    /**
     * Whether the client honors the change annotations in
     * text edits and resource operations returned via the
     * rename request's workspace edit by for example presenting
     * the workspace edit in the user interface and asking
     * for confirmation.
     *
     * @since 3.16.0
     *
     * @var bool|null
     */
    public ?bool $honorsChangeAnnotations;

    /**
     * @param bool $dynamicRegistration whether rename supports dynamic registration
     * @param bool $prepareSupport client supports testing for validity of rename operations
     *                             before execution
     *
     * @since 3.12.0
     *
     * @param PrepareSupportDefaultBehavior $prepareSupportDefaultBehavior Client supports the default behavior result.
     *
     * The value indicates the default behavior used by the
     * client.
     *
     * @since 3.16.0
     *
     * @param bool $honorsChangeAnnotations whether the client honors the change annotations in
     *                                      text edits and resource operations returned via the
     *                                      rename request's workspace edit by for example presenting
     *                                      the workspace edit in the user interface and asking
     *                                      for confirmation
     *
     * @since 3.16.0
     */
    public function __construct(
        ?bool $dynamicRegistration = null,
        ?bool $prepareSupport = null,
        ?PrepareSupportDefaultBehavior $prepareSupportDefaultBehavior = null,
        ?bool $honorsChangeAnnotations = null,
    ) {
        $this->dynamicRegistration = $dynamicRegistration;
        $this->prepareSupport = $prepareSupport;
        $this->prepareSupportDefaultBehavior = $prepareSupportDefaultBehavior;
        $this->honorsChangeAnnotations = $honorsChangeAnnotations;
    }

    /**
     * @param array<string,mixed> $array
     */
    public static function fromArray(array $array, bool $allowUnknownKeys = false): self
    {
        return Deserializer::fromArray(self::class, $array, $allowUnknownKeys);
    }
}
