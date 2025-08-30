<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structure;

use T3IDE\LanguageServerProtocol\Enumeration\SignatureHelpTriggerKind;
use T3IDE\LanguageServerProtocol\Utility\Deserializer;

/**
 * Additional information about the context in which a signature help request was triggered.
 *
 * @since 3.15.0
 */
class SignatureHelpContext extends LspBaseStructure
{
    public const PROPERTIES_DEFINITION = [
        'triggerKind' => [
            'enum' => SignatureHelpTriggerKind::class,
            'iterable' => false,
            'required' => true,
        ],
        'isRetrigger' => ['required' => true],
        'triggerCharacter' => [],
        'activeSignatureHelp' => [
            'types' => [SignatureHelp::class],
            'iterable' => false,
            'required' => false,
        ],
    ];

    /**
     * Action that caused signature help to be triggered.
     *
     * @var SignatureHelpTriggerKind
     */
    public SignatureHelpTriggerKind $triggerKind;

    /**
     * `true` if signature help was already showing when it was triggered.
     *
     * Retriggers occurs when the signature help is already active and can be caused by actions such as
     * typing a trigger character, a cursor move, or document content changes.
     *
     * @var bool
     */
    public bool $isRetrigger;

    /**
     * Character that caused signature help to be triggered.
     *
     * This is undefined when `triggerKind !== SignatureHelpTriggerKind.TriggerCharacter`
     *
     * @var string|null
     */
    public ?string $triggerCharacter;

    /**
     * The currently active `SignatureHelp`.
     *
     * The `activeSignatureHelp` has its `SignatureHelp.activeSignature` field updated based on
     * the user navigating through available signatures.
     *
     * @var SignatureHelp|null
     */
    public ?SignatureHelp $activeSignatureHelp;

    /**
     * @param SignatureHelpTriggerKind $triggerKind action that caused signature help to be triggered
     * @param bool $isRetrigger `true` if signature help was already showing when it was triggered.
     *
     * Retriggers occurs when the signature help is already active and can be caused by actions such as
     * typing a trigger character, a cursor move, or document content changes.
     * @param string $triggerCharacter Character that caused signature help to be triggered.
     *
     * This is undefined when `triggerKind !== SignatureHelpTriggerKind.TriggerCharacter`
     * @param SignatureHelp $activeSignatureHelp The currently active `SignatureHelp`.
     *
     * The `activeSignatureHelp` has its `SignatureHelp.activeSignature` field updated based on
     * the user navigating through available signatures.
     */
    public function __construct(
        SignatureHelpTriggerKind $triggerKind,
        bool $isRetrigger,
        ?string $triggerCharacter = null,
        ?SignatureHelp $activeSignatureHelp = null,
    ) {
        $this->triggerKind = $triggerKind;
        $this->isRetrigger = $isRetrigger;
        $this->triggerCharacter = $triggerCharacter;
        $this->activeSignatureHelp = $activeSignatureHelp;
    }

    /**
     * @param array<string,mixed> $array
     */
    public static function fromArray(array $array, bool $allowUnknownKeys = false): self
    {
        return Deserializer::fromArray(self::class, $array, $allowUnknownKeys);
    }
}
