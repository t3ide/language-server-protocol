<?php

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Tests\Unit\Protocol;

use PHPUnit\Framework\TestCase;
use T3IDE\LanguageServerProtocol\Structure\DidChangeTextDocumentParams;
use T3IDE\LanguageServerProtocol\Structure\TextDocumentContentChangeWholeDocument;

class DidChangeTextDocumentParamsTest extends TestCase
{
    public function testFromArray()
    {
        $params = DidChangeTextDocumentParams::fromArray([
            'textDocument' => [
                'uri' => 'file:///home/user/test.html',
                'version' => 7,
            ],
            'contentChanges' => [
                [
                    'text' => '<html></html>',
                ],
            ],
        ]);
        self::assertInstanceOf(DidChangeTextDocumentParams::class, $params);
        self::assertIsArray($params->contentChanges);
        self::assertNotEmpty($params->contentChanges[0] ?? null);
        self::assertInstanceOf(TextDocumentContentChangeWholeDocument::class, $params->contentChanges[0]);
    }
}
