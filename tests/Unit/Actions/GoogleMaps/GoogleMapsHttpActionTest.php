<?php

declare(strict_types=1);

namespace Modules\Geo\Tests\Unit\Actions\GoogleMaps;

use Illuminate\Support\Facades\Http;
use Modules\Geo\Actions\GoogleMaps\GoogleMapsHttpAction;
use Modules\Geo\Exceptions\GoogleMaps\GoogleMapsApiException;
use Modules\Geo\Tests\TestCase;
use PHPUnit\Framework\Assert;

uses(TestCase::class);

it('can be resolved from container', function (): void {
    $action = app(GoogleMapsHttpAction::class);

    Assert::assertInstanceOf(GoogleMapsHttpAction::class, $action);
});

it('exposes all three public Google Maps operations', function (): void {
    $reflection = new \ReflectionClass(GoogleMapsHttpAction::class);
    foreach (['executeElevation', 'executeReverseGeocode', 'executeDistanceMatrix'] as $method) {
        Assert::assertTrue($reflection->hasMethod($method));
        Assert::assertTrue($reflection->getMethod($method)->isPublic());
    }
});

it('rejects all three operations before sending HTTP requests without a key', function (): void {
    config(['geo.config.api_keys.google_maps' => null]);
    Http::fake();
    $action = new GoogleMapsHttpAction;

    foreach ([
        fn (): array => $action->executeElevation(45.0, 9.0),
        fn (): array => $action->executeReverseGeocode(45.0, 9.0),
        fn (): array => $action->executeDistanceMatrix(['Milano'], ['Roma']),
    ] as $operation) {
        expect($operation)->toThrow(GoogleMapsApiException::class, 'API key non configurata per google_maps');
    }
    Http::assertNothingSent();
})->group('GEO-GMHTTP-INV-1');
