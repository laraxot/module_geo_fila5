<?php

declare(strict_types=1);

namespace Modules\Geo\Tests\Unit\Actions;

use GuzzleHttp\Client;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Promise\Create;
use GuzzleHttp\Promise\PromiseInterface;
use GuzzleHttp\Psr7\Response;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Support\Facades\Http;
use Modules\Geo\Actions\UpdateClientCoordinatesBulkAction;
use Modules\Geo\Models\Address;
use Modules\Geo\Tests\TestCase;
use PHPUnit\Framework\Assert;

uses(TestCase::class);

test('riporta il motivo dato dai fornitori per ogni indirizzo non geocodificato', function (): void {
    Http::preventStrayRequests();
    Http::fake(['*' => Http::response('', 503)]);
    // Photon, Bing e Mapbox ricevono un client Guzzle, che Http::fake non intercetta.
    app()->instance(Client::class, new Client([
        'handler' => HandlerStack::create(static fn (): PromiseInterface => Create::promiseFor(new Response(503))),
    ]));
    config(['geo.config.driver' => null, 'geo.config.api_keys' => ['here' => 'chiave-segreta', 'opencage' => 'chiave-segreta']]);

    $result = app(UpdateClientCoordinatesBulkAction::class)->execute(new EloquentCollection([
        new Address(['name' => 'Sede', 'route' => 'Via Roma', 'street_number' => '1', 'locality' => 'Milano']),
        new Address(['name' => 'Magazzino', 'route' => 'Via Po', 'street_number' => '2', 'locality' => 'Torino']),
    ]));

    Assert::assertSame(0, $result['success_count']);
    Assert::assertCount(2, $result['error_messages']);
    Assert::assertStringStartsWith('Errore per Sede: ', $result['error_messages'][0]);
    Assert::assertStringStartsWith('Errore per Magazzino: ', $result['error_messages'][1]);
    Assert::assertStringNotContainsString('chiave-segreta', implode(' ', $result['error_messages']));
    Assert::assertStringNotContainsString('Errore sconosciuto', implode(' ', $result['error_messages']));
})->group('GEO-BULKCOORDS-INV-3', 'GEO-BULKCOORDS-INV-4');
