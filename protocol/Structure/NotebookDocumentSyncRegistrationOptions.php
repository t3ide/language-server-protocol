<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structure;

use T3IDE\LanguageServerProtocol\Utility\Deserializer;

/**
 * Registration options specific to a notebook.
 *
 * @since 3.17.0
 */
class NotebookDocumentSyncRegistrationOptions extends NotebookDocumentSyncOptions
{
    public const PROPERTIES_DEFINITION = [
        'notebookSelector' => [
            'types' => [
                NotebookDocumentFilterWithNotebook::class,
                NotebookDocumentFilterWithCells::class,
            ],
            'iterable' => true,
            'required' => true,
        ],
        'id' => [],
        'save' => [],
    ];

    /**
     * The notebooks to be synced.
     *
     * @var list<NotebookDocumentFilterWithCells|NotebookDocumentFilterWithNotebook>
     */
    public array $notebookSelector;

    /**
     * The id used to register the request. The id can be used to deregister
     * the request again. See also Registration#id.
     *
     * @var string|null
     */
    public ?string $id;

    /**
     * Whether save notification should be forwarded to
     * the server. Will only be honored if mode === `notebook`.
     *
     * @var bool|null
     */
    public ?bool $save;

    /**
     * @param list<NotebookDocumentFilterWithCells|NotebookDocumentFilterWithNotebook> $notebookSelector The notebooks to be synced
     * @param string $id The id used to register the request. The id can be used to deregister
     *                   the request again. See also Registration#id.
     * @param bool $save Whether save notification should be forwarded to
     *                   the server. Will only be honored if mode === `notebook`.
     */
    public function __construct(array $notebookSelector, ?string $id = null, ?bool $save = null)
    {
        $this->notebookSelector = $notebookSelector;
        $this->id = $id;
        $this->save = $save;
    }

    /**
     * @param array<string,mixed> $array
     */
    public static function fromArray(array $array, bool $allowUnknownKeys = false): self
    {
        return Deserializer::fromArray(self::class, $array, $allowUnknownKeys);
    }
}
