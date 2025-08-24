<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Enumerations;

/**
 * A set of predefined token modifiers. This set is not fixed
 * an clients can specify additional token types via the
 * corresponding client capabilities.
 *
 * @since 3.16.0
 */
enum SemanticTokenModifiers: string
{
    case ModifierDeclaration = 'declaration';
    case ModifierDefinition = 'definition';
    case ModifierReadonly = 'readonly';
    case ModifierStatic = 'static';
    case ModifierDeprecated = 'deprecated';
    case ModifierAbstract = 'abstract';
    case ModifierAsync = 'async';
    case ModifierModification = 'modification';
    case ModifierDocumentation = 'documentation';
    case ModifierDefaultLibrary = 'defaultLibrary';
}
