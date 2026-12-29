<?php

declare(strict_types=1);

namespace Modules\Geo\Tests\Feature;

use Carbon\CarbonInterval;
use GuzzleHttp\Psr7\Response as PsrResponse;
use Illuminate\Http\Client\Request;
use Illuminate\Http\Client\RequestException;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Sleep;
use Modules\Geo\Actions\Osm\QueryNominatimAction;
use Modules\Geo\Support\OsmTiles;
use Modules\Geo\Tests\TestCase;
use Modules\Tenant\Actions\Config\GetTenantConfigArrayAction;

uses(TestCase::class);

/*
 * Proxy OpenStreetMap del modulo Geo (config geo.config.osm_proxy, issue laraxot/theme_sixteen_fila5#106): il browser
 * chiede tile e geocoding al nostro dominio; il server rispetta le policy di OSMF (User-Agent con contatto, Referer,
 * cache, richieste condizionali, 1 richiesta al secondo a Nominatim, niente parametri arbitrari).
 */

beforeEach(function (): void {
    Storage::fake('local');
    Cache::flush();
    RateLimiter::clear(QueryNominatimAction::RATE_LIMIT_KEY);
    RateLimiter::clear(QueryNominatimAction::CLIENT_RATE_LIMIT_PREFIX.hash('xxh128', '127.0.0.1'));
    RateLimiter::clear(QueryNominatimAction::CLIENT_RATE_LIMIT_PREFIX.hash('xxh128', '10.0.0.9'));
    Sleep::fake();
    config([
        'app.name' => 'CivicApp',
        'app.url' => 'https://civic.example',
        'geo.config.osm_proxy.contact' => 'ops@civic.example',
        'geo.config.osm_proxy.nominatim.enabled' => true,
    ]);
});

afterEach(function (): void {
    Carbon::setTestNow();
});

function osmPng(): string
{
    return "\x89PNG\r\n\x1a\nfake-tile";
}

it('serves a tile from our domain with a contactable User-Agent, the forwarded Referer and no cookie', function (): void {
    Http::fake(['tile.openstreetmap.org/*' => Http::response(osmPng(), 200, ['Content-Type' => 'image/png', 'ETag' => '"abc"', 'Cache-Control' => 'max-age=3600'])]);

    $response = $this->get('/api/geo/tiles/osm/13/4350/2985.png', ['Referer' => 'https://civic.example/it/tickets']);

    $response->assertOk()
        ->assertHeader('Content-Type', 'image/png')
        ->assertHeader('ETag', '"abc"')
        ->assertHeaderMissing('Set-Cookie');
    expect($response->getContent())->toBe(osmPng());
    Http::assertSent(fn (Request $request): bool => $request->url() === 'https://tile.openstreetmap.org/13/4350/2985.png'
        && $request->header('User-Agent')[0] === 'CivicApp/osm-proxy (+https://civic.example; ops@civic.example)'
        && $request->header('Referer')[0] === 'https://civic.example/it/tickets');
})->group('GEO-TILE-INV-3');

it('keeps a tile at least 7 days even when OSM says one hour, then revalidates it with a conditional request', function (): void {
    Http::fakeSequence('tile.openstreetmap.org/*')
        ->push(osmPng(), 200, ['Content-Type' => 'image/png', 'ETag' => '"v1"', 'Cache-Control' => 'max-age=3600'])
        ->push('', 304, ['ETag' => '"v1"']);

    $this->get('/api/geo/tiles/osm/5/10/12.png')->assertOk();
    Carbon::setTestNow(now()->addDays(6));
    $this->get('/api/geo/tiles/osm/5/10/12.png')->assertOk();
    Http::assertSentCount(1);

    Carbon::setTestNow(now()->addDays(2));
    $response = $this->get('/api/geo/tiles/osm/5/10/12.png');

    $response->assertOk();
    expect($response->getContent())->toBe(osmPng());
    Http::assertSentCount(2);
    Http::assertSent(fn (Request $request): bool => $request->hasHeader('If-None-Match', '"v1"'));
})->group('GEO-TILE-INV-1', 'GEO-TILE-INV-2', 'GEO-TILE-INV-4');

it('serves the stale copy when OSM is down', function (): void {
    Http::fakeSequence('tile.openstreetmap.org/*')
        ->push(osmPng(), 200, ['Content-Type' => 'image/png'])
        ->push('down', 503);

    $this->get('/api/geo/tiles/osm/3/1/1.png')->assertOk();
    Carbon::setTestNow(now()->addDays(8));

    $response = $this->get('/api/geo/tiles/osm/3/1/1.png');
    $response->assertOk();
    expect($response->getContent())->toBe(osmPng());
})->group('GEO-TILE-INV-5');

it('answers 404 outside the tile grid without asking OSM', function (string $path): void {
    Http::fake();

    $this->get($path)->assertNotFound();
    Http::assertNothingSent();
})->with([
    'x beyond the grid' => ['/api/geo/tiles/osm/2/4/0.png'],
    'zoom above 19' => ['/api/geo/tiles/osm/20/1/1.png'],
]);

it('proxies an address search in json, in the page language, and caches it', function (): void {
    Http::fake(['nominatim.openstreetmap.org/*' => Http::response([['display_name' => 'Piazza della Signoria, Firenze', 'lat' => '43.76', 'lon' => '11.25']])]);

    $first = $this->getJson('/api/geo/nominatim/search?q=Piazza+della+Signoria&limit=50&polygon_geojson=1', ['Accept-Language' => 'it-IT']);
    $this->getJson('/api/geo/nominatim/search?q=Piazza+della+Signoria&limit=50&polygon_geojson=1', ['Accept-Language' => 'it-IT'])->assertOk();

    $first->assertOk()->assertJsonPath('0.display_name', 'Piazza della Signoria, Firenze');
    Http::assertSentCount(1);
    Http::assertSent(fn (Request $request): bool => str_starts_with($request->url(), 'https://nominatim.openstreetmap.org/search?')
        && $request['format'] === 'json'
        && $request['accept-language'] === 'it'
        && $request['limit'] === '10'
        && ! isset($request['polygon_geojson'])
        && is_string($userAgent = $request->header('User-Agent')[0] ?? null)
        && str_starts_with($userAgent, 'CivicApp/osm-proxy'));
})->group('GEO-NOMINATIM-INV-2', 'GEO-NOMINATIM-INV-3', 'GEO-NOMINATIM-INV-4', 'GEO-NOMINATIM-INV-6');

it('rejects invalid geocoding requests without calling Nominatim', function (string $path, int $status): void {
    Http::fake();

    $this->getJson($path)->assertStatus($status);
    Http::assertNothingSent();
})->with([
    'query too short' => ['/api/geo/nominatim/search?q=ab', 422],
    'latitude out of range' => ['/api/geo/nominatim/reverse?lat=95&lon=11', 422],
    'unknown endpoint' => ['/api/geo/nominatim/lookup?osm_ids=R1', 404],
])->group('GEO-NOMINATIM-INV-5');

it('can be switched off without a software update, as the Nominatim policy requires', function (): void {
    config(['geo.config.osm_proxy.nominatim.enabled' => false]);
    Http::fake();

    $this->getJson('/api/geo/nominatim/reverse?lat=43.7&lon=11.2')->assertStatus(503);
    Http::assertNothingSent();
})->group('GEO-NOMINATIM-INV-7');

it('never sends Nominatim more than one request per second for the whole site', function (): void {
    Http::fake(['nominatim.openstreetmap.org/*' => Http::response([])]);

    $this->getJson('/api/geo/nominatim/reverse?lat=43.70&lon=11.20')->assertOk();
    // stesso secondo, altra richiesta: si aspetta il secondo dopo; se il posto e' ancora occupato, 429
    $this->getJson('/api/geo/nominatim/reverse?lat=43.71&lon=11.21')->assertStatus(429);

    Http::assertSentCount(1);
    Sleep::assertSlept(fn (CarbonInterval $duration): bool => $duration->totalSeconds === 1.0, 1);
})->group('GEO-NOMINATIM-INV-1');

it('answers 502 and not 500 when a proxy in between refuses the upstream', function (string $path): void {
    Http::fake(static fn () => throw new RequestException(new Response(new PsrResponse(403))));

    $this->getJson($path)->assertStatus(502);
})->with([
    'nominatim' => ['/api/geo/nominatim/reverse?lat=43.7&lon=11.2'],
    'tile' => ['/api/geo/tiles/osm/6/33/22.png'],
]);

it('gives the maps the address of our proxy and never the one of OpenStreetMap', function (): void {
    expect(OsmTiles::urlTemplate())->toBe('/api/geo/tiles/osm/{z}/{x}/{y}.png');

    $files = [
        module_path('Geo', 'public/assets/geo-map-widget.js'),
        module_path('Geo', 'public/assets/coordinate-picker-lit.js'),
        module_path('Geo', 'resources/views/filament/widgets/base-map.blade.php'),
        module_path('Geo', 'resources/views/filament/forms/components/location-map.blade.php'),
        module_path('UI', 'resources/views/livewire/components/map/interactive-map.blade.php'),
    ];
    foreach ($files as $file) {
        expect(str_contains(File::get($file), 'tile.openstreetmap.org'))->toBeFalse($file);
    }
});

it('gives each client its own budget of uncached lookups, before the site-wide slot, and keeps cached answers free', function (): void {
    // Il limite e' un'impostazione del tenant (GeoConfigData): si sostituisce chi legge il file del tenant, senza scriverlo.
    app()->instance(GetTenantConfigArrayAction::class, new class extends GetTenantConfigArrayAction
    {
        public function execute(string $name): array
        {
            return $name === 'geo' ? ['nominatim_per_client_per_minute' => 2] : [];
        }
    });
    Http::fake(['nominatim.openstreetmap.org/*' => Http::response([['display_name' => 'Via Roma']])]);
    $query = app(QueryNominatimAction::class);
    $lookup = static function (string $q, string $client) use ($query): int {
        RateLimiter::clear(QueryNominatimAction::RATE_LIMIT_KEY); // lo slot da 1/s ha il suo test (INV-1)

        return $query->execute('search', ['q' => $q], 'it', $client)['status'];
    };

    expect($lookup('via roma 1', '127.0.0.1'))->toBe(200)
        ->and($lookup('via roma 2', '127.0.0.1'))->toBe(200)
        ->and($lookup('via roma 3', '127.0.0.1'))->toBe(429) // budget finito: non tocca lo slot di tutti
        ->and($lookup('via roma 1', '127.0.0.1'))->toBe(200) // gia' in cache: gratis
        ->and($lookup('via roma 3', '10.0.0.9'))->toBe(200); // un altro client ha il suo budget

    Http::assertSentCount(3);
})->group('GEO-NOMINATIM-INV-9');
