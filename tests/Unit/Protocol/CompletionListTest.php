<?php

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Tests\Unit\Protocol;

use PHPUnit\Framework\TestCase;
use T3IDE\LanguageServerProtocol\Structure\CompletionItem;
use T3IDE\LanguageServerProtocol\Structure\CompletionList;

class CompletionListTest extends TestCase
{
    public function testFromArray(): void
    {
        $list = CompletionList::fromArray([
            'isIncomplete' => true,
            'items' => [
                [
                    'label' => 'Foobar',
                ],
            ],
        ]);

        self::assertEquals(new CompletionList(
            true,
            [
                new CompletionItem('Foobar'),
            ]
        ), $list);
    }
}
