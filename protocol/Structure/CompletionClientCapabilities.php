<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structure;

use T3IDE\LanguageServerProtocol\Enumeration\InsertTextMode;
use T3IDE\LanguageServerProtocol\Utility\Deserializer;

/**
 * Completion client capabilities.
 */
class CompletionClientCapabilities extends LspBaseStructure
{
    public const PROPERTIES_DEFINITION = [
        'dynamicRegistration' => [],
        'completionItem' => [
            'types' => [ClientCompletionItemOptions::class],
            'iterable' => false,
            'required' => false,
        ],
        'completionItemKind' => [
            'types' => [ClientCompletionItemOptionsKind::class],
            'iterable' => false,
            'required' => false,
        ],
        'insertTextMode' => [
            'enum' => InsertTextMode::class,
            'iterable' => false,
            'required' => false,
        ],
        'contextSupport' => [],
        'completionList' => [
            'types' => [CompletionListCapabilities::class],
            'iterable' => false,
            'required' => false,
        ],
    ];

    /**
     * Whether completion supports dynamic registration.
     *
     * @var bool|null
     */
    public ?bool $dynamicRegistration;

    /**
     * The client supports the following `CompletionItem` specific
     * capabilities.
     *
     * @var ClientCompletionItemOptions|null
     */
    public ?ClientCompletionItemOptions $completionItem;

    /**
     * @var ClientCompletionItemOptionsKind|null
     */
    public ?ClientCompletionItemOptionsKind $completionItemKind;

    /**
     * Defines how the client handles whitespace and indentation
     * when accepting a completion item that uses multi line
     * text in either `insertText` or `textEdit`.
     *
     * @since 3.17.0
     *
     * @var InsertTextMode|null
     */
    public ?InsertTextMode $insertTextMode;

    /**
     * The client supports to send additional context information for a
     * `textDocument/completion` request.
     *
     * @var bool|null
     */
    public ?bool $contextSupport;

    /**
     * The client supports the following `CompletionList` specific
     * capabilities.
     *
     * @since 3.17.0
     *
     * @var CompletionListCapabilities|null
     */
    public ?CompletionListCapabilities $completionList;

    /**
     * @param bool $dynamicRegistration whether completion supports dynamic registration
     * @param ClientCompletionItemOptions $completionItem the client supports the following `CompletionItem` specific
     *                                                    capabilities
     * @param ClientCompletionItemOptionsKind $completionItemKind
     * @param InsertTextMode $insertTextMode defines how the client handles whitespace and indentation
     *                                       when accepting a completion item that uses multi line
     *                                       text in either `insertText` or `textEdit`
     *
     * @since 3.17.0
     *
     * @param bool $contextSupport the client supports to send additional context information for a
     *                             `textDocument/completion` request
     * @param CompletionListCapabilities $completionList the client supports the following `CompletionList` specific
     *                                                   capabilities
     *
     * @since 3.17.0
     */
    public function __construct(
        ?bool $dynamicRegistration = null,
        ?ClientCompletionItemOptions $completionItem = null,
        ?ClientCompletionItemOptionsKind $completionItemKind = null,
        ?InsertTextMode $insertTextMode = null,
        ?bool $contextSupport = null,
        ?CompletionListCapabilities $completionList = null,
    ) {
        $this->dynamicRegistration = $dynamicRegistration;
        $this->completionItem = $completionItem;
        $this->completionItemKind = $completionItemKind;
        $this->insertTextMode = $insertTextMode;
        $this->contextSupport = $contextSupport;
        $this->completionList = $completionList;
    }

    /**
     * @param array<string,mixed> $array
     */
    public static function fromArray(array $array, bool $allowUnknownKeys = false): self
    {
        return Deserializer::fromArray(self::class, $array, $allowUnknownKeys);
    }
}
