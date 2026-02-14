<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Enumeration;

/**
 * A set of predefined code action kinds.
 */
enum CodeActionKind: string
{
    /**
     * Empty kind.
     */
    case KindEmpty = '';

    /**
     * Base kind for quickfix actions: 'quickfix'.
     */
    case KindQuickFix = 'quickfix';

    /**
     * Base kind for refactoring actions: 'refactor'.
     */
    case KindRefactor = 'refactor';

    /**
     * Base kind for refactoring extraction actions: 'refactor.extract'.
     *
     * Example extract actions:
     *
     * - Extract method
     * - Extract function
     * - Extract variable
     * - Extract interface from class
     * - ...
     */
    case KindRefactorExtract = 'refactor.extract';

    /**
     * Base kind for refactoring inline actions: 'refactor.inline'.
     *
     * Example inline actions:
     *
     * - Inline function
     * - Inline variable
     * - Inline constant
     * - ...
     */
    case KindRefactorInline = 'refactor.inline';

    /**
     * Base kind for refactoring move actions: `refactor.move`.
     *
     * Example move actions:
     *
     * - Move a function to a new file
     * - Move a property between classes
     * - Move method to base class
     * - ...
     *
     * @since 3.18.0
     *
     * @proposed
     *
     * @todo is proposed and may be changed
     */
    case KindRefactorMove = 'refactor.move';

    /**
     * Base kind for refactoring rewrite actions: 'refactor.rewrite'.
     *
     * Example rewrite actions:
     *
     * - Convert JavaScript function to class
     * - Add or remove parameter
     * - Encapsulate field
     * - Make method static
     * - Move method to base class
     * - ...
     */
    case KindRefactorRewrite = 'refactor.rewrite';

    /**
     * Base kind for source actions: `source`.
     *
     * Source code actions apply to the entire file.
     */
    case KindSource = 'source';

    /**
     * Base kind for an organize imports source action: `source.organizeImports`.
     */
    case KindSourceOrganizeImports = 'source.organizeImports';

    /**
     * Base kind for auto-fix source actions: `source.fixAll`.
     *
     * Fix all actions automatically fix errors that have a clear fix that do not require user input.
     * They should not suppress errors or perform unsafe fixes such as generating new types or classes.
     *
     * @since 3.15.0
     */
    case KindSourceFixAll = 'source.fixAll';

    /**
     * Base kind for all code actions applying to the entire notebook's scope. CodeActionKinds using
     * this should always begin with `notebook.`.
     *
     * @since 3.18.0
     */
    case KindNotebook = 'notebook';
}
