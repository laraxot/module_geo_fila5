<?php

declare(strict_types=1);

namespace Modules\Geo\Tests\Unit\Datas;

use Modules\Geo\Datas\LocationData;
use PHPUnit\Framework\Assert;

/*
 * Contratto della DTO canonica di posizione (module_quaeris_fila5#146).
 * `Datas/LocationData` e' l'unica classe in produzione che rappresenta una posizione:
 * le due copie legacy (`Datas/LocationDTO`, `DataTransferObjects/LocationDTO`) sono
 * referenziate solo dai rispettivi test e vanno rimosse portando i chiamanti su questa.
 */

describe('LocationData (canonica, #146)', function () {
    test('can be instantiated with required fields only', function () {
        $data = new LocationData(
            latitude: 41.9028,
            longitude: 12.4964,
        );

        Assert::assertSame(41.9028, $data->latitude);
        Assert::assertSame(12.4964, $data->longitude);
        Assert::assertNull($data->name);
        Assert::assertNull($data->address);
    });

    test('can be instantiated with optional name and address', function () {
        $data = new LocationData(
            latitude: 45.4654,
            longitude: 9.1866,
            name: 'Milano',
            address: 'Via Roma',
        );

        Assert::assertSame('Milano', $data->name);
        Assert::assertSame('Via Roma', $data->address);
    });

    test('toArray preserves the position contract', function () {
        $data = new LocationData(
            latitude: 45.4654,
            longitude: 9.1866,
            name: 'Milano',
            address: 'Via Roma',
        );

        Assert::assertSame([
            'latitude' => 45.4654,
            'longitude' => 9.1866,
            'name' => 'Milano',
            'address' => 'Via Roma',
        ], $data->toArray());
    });

    test('fromArray builds the DTO and defaults missing optionals to null', function () {
        $data = LocationData::fromArray([
            'latitude' => 41.9028,
            'longitude' => 12.4964,
        ]);

        Assert::assertSame(41.9028, $data->latitude);
        Assert::assertSame(12.4964, $data->longitude);
        Assert::assertNull($data->name);
        Assert::assertNull($data->address);
    });

    test('fromArray/toArray round-trip is lossless', function () {
        $original = new LocationData(
            latitude: 45.4654,
            longitude: 9.1866,
            name: 'Milano',
            address: 'Via Roma',
        );

        $restored = LocationData::fromArray($original->toArray());

        Assert::assertSame($original->toArray(), $restored->toArray());
    });

    test('properties are readonly', function () {
        // L'assegnazione da fuori e' vietata a compile-time (protected set):
        // si verifica il vincolo readonly via reflection, senza forzare un Error.
        $property = new \ReflectionProperty(LocationData::class, 'latitude');

        Assert::assertTrue($property->isReadOnly());
    });
});
