<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structure;

use T3IDE\LanguageServerProtocol\Utility\Deserializer;

/**
 * The client capabilities  of a {@link CodeLensRequest}.
 */
class CodeLensClientCapabilities extends LspBaseStructure
{
    public const PROPERTIES_DEFINITION = [
        'dynamicRegistration' => [],
        'resolveSupport' => [
            'types' => [ClientCodeLensResolveOptions::class],
            'iterable' => false,
            'required' => false,
        ],
    ];

    /**
     * Whether code lens supports dynamic registration.
     *
     * @var bool|null
     */
    public ?bool $dynamicRegistration;

    /**
     * Whether the client supports resolving additional code lens
     * properties via a separate `codeLens/resolve` request.
     *
     * @since 3.18.0
     *
     * @var ClientCodeLensResolveOptions|null
     */
    public ?ClientCodeLensResolveOptions $resolveSupport;

    /**
     * @param bool $dynamicRegistration whether code lens supports dynamic registration
     * @param ClientCodeLensResolveOptions $resolveSupport whether the client supports resolving additional code lens
     *                                                     properties via a separate `codeLens/resolve` request
     *
     * @since 3.18.0
     */
    public function __construct(?bool $dynamicRegistration = null, ?ClientCodeLensResolveOptions $resolveSupport = null)
    {
        $this->dynamicRegistration = $dynamicRegistration;
        $this->resolveSupport = $resolveSupport;
    }

    /**
     * @param array<string,mixed> $array
     */
    public static function fromArray(array $array, bool $allowUnknownKeys = false): self
    {
        return Deserializer::fromArray(self::class, $array, $allowUnknownKeys);
    }
}
