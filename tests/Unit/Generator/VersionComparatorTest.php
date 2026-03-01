<?php

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Tests\Unit\Generator;

use PHPUnit\Framework\TestCase;
use T3IDE\LanguageServerProtocolGenerator\Version\VersionComparator;

class VersionComparatorTest extends TestCase
{
    public function testAllowsWhenSinceIsBelowOrEqualMaxVersion(): void
    {
        $comparator = new VersionComparator();

        self::assertTrue($comparator->isAllowed('3.17.0', null, '3.17.0'));
        self::assertTrue($comparator->isAllowed('3.17', null, '3.17.0'));
        self::assertFalse($comparator->isAllowed('3.18.0', null, '3.17.0'));
    }

    public function testUsesSinceTagsAsFallbackVersionSource(): void
    {
        $comparator = new VersionComparator();

        self::assertTrue($comparator->isAllowed('3.18.0 renamed', ['3.15.0', '3.18.0 renamed'], '3.17.0'));
    }

    public function testAllowsUnknownSinceValues(): void
    {
        $comparator = new VersionComparator();

        self::assertTrue($comparator->isAllowed('future', null, '3.17.0'));
    }
}
