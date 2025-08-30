<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Structure;

use T3IDE\LanguageServerProtocol\Utility\Deserializer;

/**
 * A notebook document.
 *
 * @since 3.17.0
 */
class NotebookDocument extends LspBaseStructure
{
    public const PROPERTIES_DEFINITION = [
        'uri' => ['required' => true],
        'notebookType' => ['required' => true],
        'version' => ['required' => true],
        'cells' => [
            'types' => [NotebookCell::class],
            'iterable' => true,
            'required' => true,
        ],
        'metadata' => [],
    ];

    /**
     * The notebook document's uri.
     *
     * @var string
     */
    public string $uri;

    /**
     * The type of the notebook.
     *
     * @var string
     */
    public string $notebookType;

    /**
     * The version number of this document (it will increase after each
     * change, including undo/redo).
     *
     * @var int
     */
    public int $version;

    /**
     * The cells of a notebook.
     *
     * @var list<NotebookCell>
     */
    public array $cells;

    /**
     * Additional metadata stored with the notebook
     * document.
     *
     * Note: should always be an object literal (e.g. LSPObject)
     *
     * @var array<string,mixed>|null
     */
    public ?array $metadata;

    /**
     * @param string $uri the notebook document's uri
     * @param string $notebookType the type of the notebook
     * @param int $version the version number of this document (it will increase after each
     *                     change, including undo/redo)
     * @param list<NotebookCell> $cells the cells of a notebook
     * @param array<string,mixed> $metadata Additional metadata stored with the notebook
     *                                      document.
     *
     * Note: should always be an object literal (e.g. LSPObject)
     */
    public function __construct(string $uri, string $notebookType, int $version, array $cells, ?array $metadata = null)
    {
        $this->uri = $uri ? urldecode($uri) : $uri;
        $this->notebookType = $notebookType;
        $this->version = $version;
        $this->cells = $cells;
        $this->metadata = $metadata;
    }

    /**
     * @param array<string,mixed> $array
     */
    public static function fromArray(array $array, bool $allowUnknownKeys = false): self
    {
        return Deserializer::fromArray(self::class, $array, $allowUnknownKeys);
    }
}
