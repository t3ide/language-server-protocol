<?php

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol\Tests\Unit\Generator;

use PHPUnit\Framework\TestCase;
use T3IDE\LanguageServerProtocolGenerator\SchemaVersionFilter;

class SchemaVersionFilterTest extends TestCase
{
    public function testFiltersTopLevelAndMembersByVersion(): void
    {
        $filter = new SchemaVersionFilter();

        $json = [
            'metaData' => ['version' => '3.17.0'],
            'structures' => [
                [
                    'name' => 'CurrentStructure',
                    'properties' => [
                        [
                            'name' => 'stable',
                            'type' => ['kind' => 'base', 'name' => 'string'],
                        ],
                        [
                            'name' => 'futureProp',
                            'type' => ['kind' => 'base', 'name' => 'string'],
                            'since' => '3.18.0',
                        ],
                    ],
                    'since' => '3.17.0',
                ],
                [
                    'name' => 'FutureStructure',
                    'properties' => [],
                    'since' => '3.18.0',
                ],
            ],
            'enumerations' => [
                [
                    'name' => 'CurrentEnum',
                    'type' => ['kind' => 'base', 'name' => 'string'],
                    'values' => [
                        ['name' => 'old', 'value' => 'old'],
                        ['name' => 'new', 'value' => 'new', 'since' => '3.18.0'],
                    ],
                    'since' => '3.17.0',
                ],
            ],
            'typeAliases' => [],
            'requests' => [],
            'notifications' => [],
        ];

        $filtered = $filter->filter($json, '3.17.0');

        self::assertSame(['CurrentStructure'], array_column($filtered['structures'], 'name'));
        self::assertSame(['stable'], array_column($filtered['structures'][0]['properties'], 'name'));
        self::assertSame(['old'], array_column($filtered['enumerations'][0]['values'], 'name'));
    }

    public function testReAddsReferencedFutureTypesToKeepSchemaConsistent(): void
    {
        $filter = new SchemaVersionFilter();

        $json = [
            'metaData' => ['version' => '3.17.0'],
            'structures' => [
                [
                    'name' => 'FutureReferencedStructure',
                    'properties' => [],
                    'since' => '3.18.0',
                ],
            ],
            'enumerations' => [],
            'typeAliases' => [
                [
                    'name' => 'CurrentAlias',
                    'type' => [
                        'kind' => 'or',
                        'items' => [
                            ['kind' => 'base', 'name' => 'string'],
                            ['kind' => 'reference', 'name' => 'FutureReferencedStructure'],
                        ],
                    ],
                    'since' => '3.17.0',
                ],
            ],
            'requests' => [],
            'notifications' => [],
        ];

        $filtered = $filter->filter($json, '3.17.0');

        self::assertSame(['FutureReferencedStructure'], array_column($filtered['structures'], 'name'));
    }

    public function testKeepsEntriesWithOlderSinceTags(): void
    {
        $filter = new SchemaVersionFilter();

        $json = [
            'metaData' => ['version' => '3.17.0'],
            'structures' => [
                [
                    'name' => 'RenamedButExistingStructure',
                    'properties' => [],
                    'since' => '3.18.0 name added',
                    'sinceTags' => ['3.15.0', '3.18.0 name added'],
                ],
            ],
            'enumerations' => [],
            'typeAliases' => [],
            'requests' => [],
            'notifications' => [],
        ];

        $filtered = $filter->filter($json, '3.17.0');

        self::assertSame(['RenamedButExistingStructure'], array_column($filtered['structures'], 'name'));
    }
}
