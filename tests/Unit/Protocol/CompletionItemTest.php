<?php

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Tests\Unit\Protocol;

use PHPUnit\Framework\TestCase;
use T3IDE\LanguageServerProtocol\Enumeration\CompletionItemKind;
use T3IDE\LanguageServerProtocol\Enumeration\MarkupKind;
use T3IDE\LanguageServerProtocol\Structure\Command;
use T3IDE\LanguageServerProtocol\Structure\CompletionItem;
use T3IDE\LanguageServerProtocol\Structure\MarkupContent;
use T3IDE\LanguageServerProtocol\Structure\Position;
use T3IDE\LanguageServerProtocol\Structure\Range;
use T3IDE\LanguageServerProtocol\Structure\TextEdit;

class CompletionItemTest extends TestCase
{
    public function testExeptionOnUnknownKey(): void
    {
        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage('Unknown parameter "foobar"');
        CompletionItem::fromArray([
            'label' => 'Barfoo',
            'foobar' => 'barfoo',
        ]);
    }

    public function testIgnoreUnknownFields(): void
    {
        $item = CompletionItem::fromArray([
            'label' => 'Barfoo',
            'foobar' => 'barfoo',
        ], true);

        self::assertEquals('Barfoo', $item->label);
    }

    public function testNull(): void
    {
        $item = CompletionItem::fromArray([
            'tags' => null,
            'label' => 'Barfoo',
            'foobar' => 'barfoo',
        ], true);

        self::assertEquals('Barfoo', $item->label);
    }

    public function testIterableNull(): void
    {
        $item = CompletionItem::fromArray([
            'additionalTextEdits' => null,
            'label' => 'Barfoo',
            'foobar' => 'barfoo',
        ], true);

        self::assertEquals('Barfoo', $item->label);
    }

    public function testFromArray(): void
    {
        $item = CompletionItem::fromArray([
            'label' => 'Foobar',
            'kind' => 1,
            'detail' => 'This is foobar',
            'documentation' => [
                'kind' => 'markdown',
                'value' => 'Foobar',
            ],
            'additionalTextEdits' => [
                [
                    'range' => [
                        'start' => [
                            'line' => 5,
                            'character' => 10,
                        ],
                        'end' => [
                            'line' => 10,
                            'character' => 10,
                        ],
                    ],
                    'newText' => 'Foobar',
                ],
            ],
            'command' => [
                'title' => 'Foobar',
                'command' => 'my.command',
            ],
        ]);
        self::assertEquals(new CompletionItem(
            label: 'Foobar',
            kind: CompletionItemKind::KindText,
            tags: null,
            detail: 'This is foobar',
            documentation: new MarkupContent(MarkupKind::KindMarkdown, 'Foobar'),
            deprecated: null,
            preselect: null,
            sortText: null,
            filterText: null,
            insertText: null,
            insertTextFormat: null,
            textEdit: null,
            additionalTextEdits: [
                new TextEdit(
                    new Range(
                        new Position(5, 10),
                        new Position(10, 10),
                    ),
                    'Foobar'
                ),
            ],
            commitCharacters: null,
            command: new Command('Foobar', 'my.command')
        ), $item);
    }
}
