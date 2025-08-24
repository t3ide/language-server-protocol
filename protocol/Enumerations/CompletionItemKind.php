<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Enumerations;

/**
 * The kind of a completion entry.
 */
enum CompletionItemKind: int
{
    case KindText = 1;
    case KindMethod = 2;
    case KindFunction = 3;
    case KindConstructor = 4;
    case KindField = 5;
    case KindVariable = 6;
    case KindClass = 7;
    case KindInterface = 8;
    case KindModule = 9;
    case KindProperty = 10;
    case KindUnit = 11;
    case KindValue = 12;
    case KindEnum = 13;
    case KindKeyword = 14;
    case KindSnippet = 15;
    case KindColor = 16;
    case KindFile = 17;
    case KindReference = 18;
    case KindFolder = 19;
    case KindEnumMember = 20;
    case KindConstant = 21;
    case KindStruct = 22;
    case KindEvent = 23;
    case KindOperator = 24;
    case KindTypeParameter = 25;
}
