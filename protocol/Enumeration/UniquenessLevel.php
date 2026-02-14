<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Enumeration;

/**
 * Moniker uniqueness level to define scope of the moniker.
 *
 * @since 3.16.0
 */
enum UniquenessLevel: string
{
    /**
     * The moniker is only unique inside a document.
     */
    case LevelDocument = 'document';

    /**
     * The moniker is unique inside a project for which a dump got created.
     */
    case LevelProject = 'project';

    /**
     * The moniker is unique inside the group to which a project belongs.
     */
    case LevelGroup = 'group';

    /**
     * The moniker is unique inside the moniker scheme.
     */
    case LevelScheme = 'scheme';

    /**
     * The moniker is globally unique.
     */
    case LevelGlobal = 'global';
}
