<?php

declare(strict_types=1);

namespace Modules\Geo\Tests\Unit\Adapters;

use Illuminate\Support\Facades\Http;
use Modules\Geo\Adapters\GoogleMapsClient;
use Modules\Geo\Tests\LightTestCase;
use PHPUnit\Framework\Assert;

uses(LightTestCase::class);

it('can be instantiated as the Google Maps adapter', function (): void {
})->todo();

it('exposes the Google Maps operations', function (): void {
    $methods = get_class_methods(GoogleMapsClient::class);

    Assert::assertContains('reverseGeocode', $methods);
    Assert::assertContains('getDistanceMatrix', $methods);
    Assert::assertContains('getElevation', $methods);
});

it('non conserva in cache le risposte di errore che Google manda con HTTP 200', function (): void {
    config(['geo.config.api_keys.google_maps' => 'test_key']);
    Http::fake([
        'maps.googleapis.com/*' => Http::sequence()
            ->push(['status' => 'OVER_QUERY_LIMIT', 'results' => []])
            ->push(['status' => 'OK', 'results' => [['elevation' => 12.5]]]),
    ]);
    $client = app(GoogleMapsClient::class);

    $status = static fn (): mixed => $client->getElevation(45.0, 9.0)['status'];

    // La terza viene dalla cache: in rete sono andate solo due richieste.
    Assert::assertSame(['OVER_QUERY_LIMIT', 'OK', 'OK'], [$status(), $status(), $status()]);
    Http::assertSentCount(2);
});
