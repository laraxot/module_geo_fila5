<?php

declare(strict_types=1);

namespace Modules\Geo\Tests\Unit\Actions\Map;

use Modules\Geo\Actions\Map\ExportMapDataAction;
use Modules\Geo\Actions\Map\GetMapMarkersAction;
use Modules\Geo\Actions\Map\GetMapStatsAction;
use Modules\Geo\Tests\LightTestCase;
use PHPUnit\Framework\Assert;

uses(LightTestCase::class);

test('map markers action accepts typed filters and returns marker list', function (): void {
    $markers = app(GetMapMarkersAction::class)->execute(['category' => 'farm', 'limit' => 10]);

    Assert::assertSame([], $markers);
});

test('map stats action counts nothing on an empty map', function (): void {
    $stats = app(GetMapStatsAction::class)->execute([]);

    Assert::assertSame(['total' => 0, 'categories' => 0], $stats);
});

test('export map data action serializes each supported format', function (): void {
    $action = app(ExportMapDataAction::class);

    Assert::assertSame('[]', $action->execute([], 'json'));
    Assert::assertSame('', $action->execute([], 'csv'));
    Assert::assertStringContainsString('FeatureCollection', $action->execute([], 'geojson'));
    Assert::assertStringContainsString('<kml', $action->execute([], 'kml'));
});

test('export map data action falls back to json when the format is omitted or unknown', function (): void {
    $action = app(ExportMapDataAction::class);

    Assert::assertSame($action->execute([], 'json'), $action->execute());
    Assert::assertSame($action->execute([], 'json'), $action->execute([], 'xlsx'));
});
