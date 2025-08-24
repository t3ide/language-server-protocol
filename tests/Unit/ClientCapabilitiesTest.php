<?php

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Tests\Unit;

use PHPUnit\Framework\TestCase;
use T3IDE\LanguageServerProtocol\Structures\ClientCapabilities;

class ClientCapabilitiesTest extends TestCase
{
    public function testFromArray()
    {
        $capabilities = ClientCapabilities::fromArray([
            'experimental' => [],
        ]);
        self::assertInstanceOf(ClientCapabilities::class, $capabilities);
    }
}
