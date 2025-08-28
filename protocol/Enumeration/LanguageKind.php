<?php

/**
 * This file is auto-generated from microsoft/lsprotocol/generator/lsp.json.
 */

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Enumeration;

/**
 * Predefined Language kinds.
 *
 * @since 3.18.0
 */
enum LanguageKind: string
{
    case KindABAP = 'abap';
    case KindWindowsBat = 'bat';
    case KindBibTeX = 'bibtex';
    case KindClojure = 'clojure';
    case KindCoffeescript = 'coffeescript';
    case KindC = 'c';
    case KindCPP = 'cpp';
    case KindCSharp = 'csharp';
    case KindCSS = 'css';

    /**
     * @since 3.18.0
     *
     * @proposed
     *
     * @todo is proposed and may be changed
     */
    case KindD = 'd';

    /**
     * @since 3.18.0
     *
     * @proposed
     *
     * @todo is proposed and may be changed
     */
    case KindDelphi = 'pascal';
    case KindDiff = 'diff';
    case KindDart = 'dart';
    case KindDockerfile = 'dockerfile';
    case KindElixir = 'elixir';
    case KindErlang = 'erlang';
    case KindFSharp = 'fsharp';
    case KindGitCommit = 'git-commit';
    case KindGitRebase = 'rebase';
    case KindGo = 'go';
    case KindGroovy = 'groovy';
    case KindHandlebars = 'handlebars';
    case KindHaskell = 'haskell';
    case KindHTML = 'html';
    case KindIni = 'ini';
    case KindJava = 'java';
    case KindJavaScript = 'javascript';
    case KindJavaScriptReact = 'javascriptreact';
    case KindJSON = 'json';
    case KindLaTeX = 'latex';
    case KindLess = 'less';
    case KindLua = 'lua';
    case KindMakefile = 'makefile';
    case KindMarkdown = 'markdown';
    case KindObjectiveC = 'objective-c';
    case KindObjectiveCPP = 'objective-cpp';
    case KindPerl = 'perl';
    case KindPerl6 = 'perl6';
    case KindPHP = 'php';
    case KindPowershell = 'powershell';
    case KindPug = 'jade';
    case KindPython = 'python';
    case KindR = 'r';
    case KindRazor = 'razor';
    case KindRuby = 'ruby';
    case KindRust = 'rust';
    case KindSCSS = 'scss';
    case KindSASS = 'sass';
    case KindScala = 'scala';
    case KindShaderLab = 'shaderlab';
    case KindShellScript = 'shellscript';
    case KindSQL = 'sql';
    case KindSwift = 'swift';
    case KindTypeScript = 'typescript';
    case KindTypeScriptReact = 'typescriptreact';
    case KindTeX = 'tex';
    case KindVisualBasic = 'vb';
    case KindXML = 'xml';
    case KindXSL = 'xsl';
    case KindYAML = 'yaml';
}
