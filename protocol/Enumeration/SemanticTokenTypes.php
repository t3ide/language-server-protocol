<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Enumeration;

/**
 * A set of predefined token types. This set is not fixed
 * an clients can specify additional token types via the
 * corresponding client capabilities.
 *
 * @since 3.16.0
 */
enum SemanticTokenTypes: string
{
    case TypeNamespace = 'namespace';

    /**
     * Represents a generic type. Acts as a fallback for types which can't be mapped to
     * a specific type like class or enum.
     */
    case TypeType = 'type';
    case TypeClass = 'class';
    case TypeEnum = 'enum';
    case TypeInterface = 'interface';
    case TypeStruct = 'struct';
    case TypeTypeParameter = 'typeParameter';
    case TypeParameter = 'parameter';
    case TypeVariable = 'variable';
    case TypeProperty = 'property';
    case TypeEnumMember = 'enumMember';
    case TypeEvent = 'event';
    case TypeFunction = 'function';
    case TypeMethod = 'method';
    case TypeMacro = 'macro';
    case TypeKeyword = 'keyword';
    case TypeModifier = 'modifier';
    case TypeComment = 'comment';
    case TypeString = 'string';
    case TypeNumber = 'number';
    case TypeRegexp = 'regexp';
    case TypeOperator = 'operator';

    /**
     * @since 3.17.0
     */
    case TypeDecorator = 'decorator';

    /**
     * @since 3.18.0
     */
    case TypeLabel = 'label';
}
