<?php

declare(strict_types=1);

namespace Modules\Geo\Tests\Unit\Traits;

use Mockery\MockInterface;
use Modules\Geo\Models\Address;
use Modules\Geo\Models\Location;
use Modules\Geo\Tests\TestCase;
use PHPUnit\Framework\Assert;

uses(TestCase::class);

/*
 * Livelli di `addresses`: 1 = regione, 2 = provincia, 3 = comune (AddressItemEnum, migrazione, form).
 */
function geoMilanAddress(): Address
{
    return new Address([
        'locality' => 'Milano',
        'administrative_area_level_3' => 'Comune di Milano',
        'administrative_area_level_2' => 'Provincia di Milano',
        'administrative_area_level_1' => 'Lombardia',
    ]);
}

test('getProvince e getRegion leggono provincia e regione dell indirizzo principale', function (): void {
    /** @var Location&MockInterface $location */
    $location = \Mockery::mock(Location::class)->makePartial();
    $location->shouldReceive('primaryAddress')->andReturn(geoMilanAddress());

    Assert::assertSame('Provincia di Milano', $location->getProvince());
    Assert::assertSame('Lombardia', $location->getRegion());
});

test('gli scope inProvince e inRegion filtrano sulla colonna del proprio livello', function (): void {
    $province = Location::query()->inProvince('Provincia di Milano');
    $region = Location::query()->inRegion('Lombardia');

    Assert::assertStringContainsString('administrative_area_level_2', $province->toSql());
    Assert::assertContains('Provincia di Milano', $province->getBindings());
    Assert::assertStringContainsString('administrative_area_level_1', $region->toSql());
    Assert::assertContains('Lombardia', $region->getBindings());
});

test('toSchemaOrg riporta provincia e regione al loro posto', function (): void {
    $schemaOrg = geoMilanAddress()->toSchemaOrg();

    Assert::assertSame('Provincia di Milano', $schemaOrg['addressSubregion']);
    Assert::assertSame('Lombardia', $schemaOrg['addressRegion']);
});
