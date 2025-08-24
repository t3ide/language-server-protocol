<?php

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Tests\Unit;

use PHPUnit\Framework\TestCase;
use T3IDE\LanguageServerProtocol\Structures\CompletionItem;
use T3IDE\LanguageServerProtocol\Structures\CompletionList;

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
