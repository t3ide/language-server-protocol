<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structure;

use T3IDE\LanguageServerProtocol\Utility\Deserializer;

/**
 * The Client Capabilities of a {@link CodeActionRequest}.
 */
class CodeActionClientCapabilities extends LspBaseStructure
{
    public const PROPERTIES_DEFINITION = [
        'dynamicRegistration' => [],
        'codeActionLiteralSupport' => [
            'types' => [ClientCodeActionLiteralOptions::class],
            'iterable' => false,
            'required' => false,
        ],
        'isPreferredSupport' => [],
        'disabledSupport' => [],
        'dataSupport' => [],
        'resolveSupport' => [
            'types' => [ClientCodeActionResolveOptions::class],
            'iterable' => false,
            'required' => false,
        ],
        'honorsChangeAnnotations' => [],
    ];

    /**
     * Whether code action supports dynamic registration.
     *
     * @var bool|null
     */
    public ?bool $dynamicRegistration;

    /**
     * The client support code action literals of type `CodeAction` as a valid
     * response of the `textDocument/codeAction` request. If the property is not
     * set the request can only return `Command` literals.
     *
     * @since 3.8.0
     *
     * @var ClientCodeActionLiteralOptions|null
     */
    public ?ClientCodeActionLiteralOptions $codeActionLiteralSupport;

    /**
     * Whether code action supports the `isPreferred` property.
     *
     * @since 3.15.0
     *
     * @var bool|null
     */
    public ?bool $isPreferredSupport;

    /**
     * Whether code action supports the `disabled` property.
     *
     * @since 3.16.0
     *
     * @var bool|null
     */
    public ?bool $disabledSupport;

    /**
     * Whether code action supports the `data` property which is
     * preserved between a `textDocument/codeAction` and a
     * `codeAction/resolve` request.
     *
     * @since 3.16.0
     *
     * @var bool|null
     */
    public ?bool $dataSupport;

    /**
     * Whether the client supports resolving additional code action
     * properties via a separate `codeAction/resolve` request.
     *
     * @since 3.16.0
     *
     * @var ClientCodeActionResolveOptions|null
     */
    public ?ClientCodeActionResolveOptions $resolveSupport;

    /**
     * Whether the client honors the change annotations in
     * text edits and resource operations returned via the
     * `CodeAction#edit` property by for example presenting
     * the workspace edit in the user interface and asking
     * for confirmation.
     *
     * @since 3.16.0
     *
     * @var bool|null
     */
    public ?bool $honorsChangeAnnotations;

    /**
     * @param bool $dynamicRegistration whether code action supports dynamic registration
     * @param ClientCodeActionLiteralOptions $codeActionLiteralSupport The client support code action literals of type `CodeAction` as a valid
     *                                                                 response of the `textDocument/codeAction` request. If the property is not
     *                                                                 set the request can only return `Command` literals.
     *
     * @since 3.8.0
     *
     * @param bool $isPreferredSupport whether code action supports the `isPreferred` property
     *
     * @since 3.15.0
     *
     * @param bool $disabledSupport whether code action supports the `disabled` property
     *
     * @since 3.16.0
     *
     * @param bool $dataSupport whether code action supports the `data` property which is
     *                          preserved between a `textDocument/codeAction` and a
     *                          `codeAction/resolve` request
     *
     * @since 3.16.0
     *
     * @param ClientCodeActionResolveOptions $resolveSupport whether the client supports resolving additional code action
     *                                                       properties via a separate `codeAction/resolve` request
     *
     * @since 3.16.0
     *
     * @param bool $honorsChangeAnnotations whether the client honors the change annotations in
     *                                      text edits and resource operations returned via the
     *                                      `CodeAction#edit` property by for example presenting
     *                                      the workspace edit in the user interface and asking
     *                                      for confirmation
     *
     * @since 3.16.0
     */
    public function __construct(
        ?bool $dynamicRegistration = null,
        ?ClientCodeActionLiteralOptions $codeActionLiteralSupport = null,
        ?bool $isPreferredSupport = null,
        ?bool $disabledSupport = null,
        ?bool $dataSupport = null,
        ?ClientCodeActionResolveOptions $resolveSupport = null,
        ?bool $honorsChangeAnnotations = null,
    ) {
        $this->dynamicRegistration = $dynamicRegistration;
        $this->codeActionLiteralSupport = $codeActionLiteralSupport;
        $this->isPreferredSupport = $isPreferredSupport;
        $this->disabledSupport = $disabledSupport;
        $this->dataSupport = $dataSupport;
        $this->resolveSupport = $resolveSupport;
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
