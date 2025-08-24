<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Enumerations;

/**
 * A symbol kind.
 */
enum SymbolKind: int
{
    case KindFile = 1;
    case KindModule = 2;
    case KindNamespace = 3;
    case KindPackage = 4;
    case KindClass = 5;
    case KindMethod = 6;
    case KindProperty = 7;
    case KindField = 8;
    case KindConstructor = 9;
    case KindEnum = 10;
    case KindInterface = 11;
    case KindFunction = 12;
    case KindVariable = 13;
    case KindConstant = 14;
    case KindString = 15;
    case KindNumber = 16;
    case KindBoolean = 17;
    case KindArray = 18;
    case KindObject = 19;
    case KindKey = 20;
    case KindNull = 21;
    case KindEnumMember = 22;
    case KindStruct = 23;
    case KindEvent = 24;
    case KindOperator = 25;
    case KindTypeParameter = 26;
}
