<?php

declare(strict_types=1);

namespace Modules\Geo\Tests\Unit\Services;

use Modules\Geo\Services\GeoService;
use Modules\Geo\Services\GoogleMapsService;
use Modules\Geo\Tests\TestCase;
use PHPUnit\Framework\Assert;

uses(TestCase::class);

test('GeoService can be instantiated', function () {
    $service = app(GeoService::class);

    Assert::assertInstanceOf(GeoService::class, $service);
});

test('GoogleMapsService can be instantiated', function () {
    $service = app(GoogleMapsService::class);

    Assert::assertInstanceOf(GoogleMapsService::class, $service);
});

/*
 * `HereService` non c'e' piu' (#247): era morta — nessun chiamante di produzione, un solo
 * metodo, `getDurationAndLength()`, e il suo successore `Actions/Here/GetHereRouteSummaryAction`
 * lo dichiara nel proprio docblock. Il test che stava qui asseriva che la classe si potesse
 * istanziare, quindi e' sparito con lei senza perdita di copertura: cio' che conta e' coperto da
 * `tests/Unit/Actions/Here/`.
 */
