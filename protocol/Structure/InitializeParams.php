<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structure;

use T3IDE\LanguageServerProtocol\Enumeration\TraceValue;
use T3IDE\LanguageServerProtocol\Utility\Deserializer;

class InitializeParams extends WorkspaceFoldersInitializeParams
{
    public const PROPERTIES_DEFINITION = [
        'processId' => ['required' => true],
        'rootUri' => ['required' => true],
        'capabilities' => [
            'types' => [ClientCapabilities::class],
            'iterable' => false,
            'required' => true,
        ],
        'clientInfo' => [
            'types' => [ClientInfo::class],
            'iterable' => false,
            'required' => false,
        ],
        'locale' => [],
        'rootPath' => [],
        'initializationOptions' => [],
        'trace' => [
            'enum' => TraceValue::class,
            'iterable' => false,
            'required' => false,
        ],
        'workDoneToken' => [],
        'workspaceFolders' => [
            'types' => [WorkspaceFolder::class],
            'iterable' => true,
            'required' => false,
        ],
    ];

    /**
     * The process Id of the parent process that started
     * the server.
     *
     * Is `null` if the process has not been started by another process.
     * If the parent process is not alive then the server should exit.
     *
     * @var int
     */
    public int $processId;

    /**
     * The rootUri of the workspace. Is null if no
     * folder is open. If both `rootPath` and `rootUri` are set
     * `rootUri` wins.
     *
     * @deprecated in favour of workspaceFolders
     * @deprecated
     *
     * @var string
     */
    public string $rootUri;

    /**
     * The capabilities provided by the client (editor or tool).
     *
     * @var ClientCapabilities
     */
    public ClientCapabilities $capabilities;

    /**
     * Information about the client.
     *
     * @since 3.15.0
     *
     * @var ClientInfo|null
     */
    public ?ClientInfo $clientInfo;

    /**
     * The locale the client is currently showing the user interface
     * in. This must not necessarily be the locale of the operating
     * system.
     *
     * Uses IETF language tags as the value's syntax
     * (See https://en.wikipedia.org/wiki/IETF_language_tag)
     *
     * @since 3.16.0
     *
     * @var string|null
     */
    public ?string $locale;

    /**
     * The rootPath of the workspace. Is null
     * if no folder is open.
     *
     * @deprecated in favour of rootUri
     * @deprecated
     *
     * @var string|null
     */
    public ?string $rootPath;

    /**
     * User provided initialization options.
     *
     * @var mixed|null
     */
    public mixed $initializationOptions;

    /**
     * The initial trace setting. If omitted trace is disabled ('off').
     *
     * @var TraceValue|null
     */
    public ?TraceValue $trace;

    /**
     * An optional token that a server can use to report work done progress.
     *
     * @var int|string|null
     */
    public int|string|null $workDoneToken;

    /**
     * The workspace folders configured in the client when the server starts.
     *
     * This property is only available if the client supports workspace folders.
     * It can be `null` if the client supports workspace folders but none are
     * configured.
     *
     * @since 3.6.0
     *
     * @var list<WorkspaceFolder>|null
     */
    public ?array $workspaceFolders;

    /**
     * @param int $processId The process Id of the parent process that started
     *                       the server.
     *
     * Is `null` if the process has not been started by another process.
     * If the parent process is not alive then the server should exit.
     * @param string $rootUri The rootUri of the workspace. Is null if no
     *                        folder is open. If both `rootPath` and `rootUri` are set
     *                        `rootUri` wins.
     *
     * @deprecated in favour of workspaceFolders
     *
     * @param ClientCapabilities $capabilities The capabilities provided by the client (editor or tool)
     * @param ClientInfo $clientInfo Information about the client
     *
     * @since 3.15.0
     *
     * @param string $locale The locale the client is currently showing the user interface
     *                       in. This must not necessarily be the locale of the operating
     *                       system.
     *
     * Uses IETF language tags as the value's syntax
     * (See https://en.wikipedia.org/wiki/IETF_language_tag)
     *
     * @since 3.16.0
     *
     * @param string $rootPath The rootPath of the workspace. Is null
     *                         if no folder is open.
     *
     * @deprecated in favour of rootUri
     *
     * @param mixed $initializationOptions user provided initialization options
     * @param TraceValue $trace The initial trace setting. If omitted trace is disabled ('off').
     * @param int|string $workDoneToken an optional token that a server can use to report work done progress
     * @param list<WorkspaceFolder> $workspaceFolders The workspace folders configured in the client when the server starts.
     *
     * This property is only available if the client supports workspace folders.
     * It can be `null` if the client supports workspace folders but none are
     * configured.
     *
     * @since 3.6.0
     */
    public function __construct(
        int $processId,
        string $rootUri,
        ClientCapabilities $capabilities,
        ?ClientInfo $clientInfo = null,
        ?string $locale = null,
        ?string $rootPath = null,
        mixed $initializationOptions = null,
        ?TraceValue $trace = null,
        int|string|null $workDoneToken = null,
        ?array $workspaceFolders = null,
    ) {
        $this->processId = $processId;
        $this->rootUri = $rootUri ? urldecode($rootUri) : $rootUri;
        $this->capabilities = $capabilities;
        $this->clientInfo = $clientInfo;
        $this->locale = $locale;
        $this->rootPath = $rootPath;
        $this->initializationOptions = $initializationOptions;
        $this->trace = $trace;
        $this->workDoneToken = $workDoneToken;
        $this->workspaceFolders = $workspaceFolders;
    }

    /**
     * @param array<string,mixed> $array
     */
    public static function fromArray(array $array, bool $allowUnknownKeys = false): self
    {
        return Deserializer::fromArray(self::class, $array, $allowUnknownKeys);
    }
}
