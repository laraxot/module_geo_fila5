<?php

declare(strict_types=1);

namespace Modules\Geo\Tests\Unit\Adapters;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Modules\Geo\Adapters\GoogleMapsClient;
use Modules\Geo\Tests\LightTestCase;
use PHPUnit\Framework\Assert;

uses(LightTestCase::class);

/*
 * module_quaeris_fila5#180, residuo retry: http_client.retry.when nominava
 * ConnectionException e RequestException cercandole sotto
 * \GuzzleHttp\Exception\, dove la prima non esiste e la seconda non e'
 * quella che il client HTTP di Laravel lancia. Ora che geo.config si legge
 * davvero, i retry devono scattare sulle eccezioni vere.
 */
it('ritenta dopo una ConnectionException del client HTTP di Laravel', function (): void {
    // La chiave registrata risolve nell'app avviata, non solo nel file.
    Assert::assertSame(
        ['Illuminate\Http\Client\ConnectionException', 'Illuminate\Http\Client\RequestException'],
        config('geo.config.http_client.retry.when'),
    );

    config([
        'geo.config.api_keys.google_maps' => 'test_key',
        'geo.config.cache.enabled' => false,
        'geo.config.http_client.retry.times' => 3,
        'geo.config.http_client.retry.sleep' => 1,
    ]);

    $attempts = 0;
    Http::fake([
        'maps.googleapis.com/*' => function (Request $request) use (&$attempts) {
            $attempts++;
            if ($attempts === 1) {
                throw new ConnectionException('guasto di rete simulato');
            }

            return Http::response(['status' => 'OK', 'results' => [['elevation' => 12.5]]]);
        },
    ]);

    $result = app(GoogleMapsClient::class)->getElevation(45.0, 9.0);

    Assert::assertSame('OK', $result['status']);
    Assert::assertSame(2, $attempts);
});
