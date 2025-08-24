<?php

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Tests\Unit;

use PHPUnit\Framework\TestCase;
use T3IDE\LanguageServerProtocol\Structures\ApplyWorkspaceEditParams;
use T3IDE\LanguageServerProtocol\Structures\WorkspaceEdit;

class ApplyWorkspaceEditParamsTest extends TestCase
{
    public function testFromArray(): void
    {
        $workspaceParams = ApplyWorkspaceEditParams::fromArray([
            'edit' => [],
            'label' => 'foobar',
        ]);

        self::assertEquals(new ApplyWorkspaceEditParams(
            new WorkspaceEdit(),
            'foobar'
        ), $workspaceParams);
    }

    public function testIgnoresObjects(): void
    {
        $workspaceParams = ApplyWorkspaceEditParams::fromArray([
            'edit' => new WorkspaceEdit(),
            'label' => 'foobar',
        ]);

        self::assertEquals(new ApplyWorkspaceEditParams(
            new WorkspaceEdit(),
            'foobar'
        ), $workspaceParams);
    }
}
