<?php

declare(strict_types=1);

namespace Modules\Geo\Tests\Unit\Actions;

use Illuminate\Support\Facades\Http;
use Modules\Geo\Actions\Nominatim\GetAddressFromNominatimAction;
use Modules\Geo\Actions\OpenCage\GetAddressFromOpenCageAction;
use Modules\Geo\Tests\TestCase;
use PHPUnit\Framework\Assert;

uses(TestCase::class);

/*
 * Il CAP e' un testo: come intero `00184` diventava `184` e un CAP assente diventava `0` (#1314).
 */
test('OpenCage: il CAP di Roma conserva gli zeri iniziali', function (): void {
    config(['geo.config.api_keys.opencage' => 'test_key']);
    Http::fake(['*' => Http::response(['results' => [[
        'geometry' => ['lat' => 41.89, 'lng' => 12.49],
        'components' => ['city' => 'Roma', 'postcode' => '00184'],
    ]]])]);

    $address = app(GetAddressFromOpenCageAction::class)->execute('Colosseo, Roma');

    Assert::assertSame('00184', $address?->postal_code);
    Assert::assertStringEndsWith('00184', $address->getFormattedAddress());
});

test('Nominatim: senza CAP il valore resta nullo', function (): void {
    Http::fake(['*' => Http::response([[
        'lat' => '41.89',
        'lon' => '12.49',
        'address' => ['city' => 'Roma'],
    ]])]);

    $address = app(GetAddressFromNominatimAction::class)->execute('Roma');

    Assert::assertNotNull($address);
    Assert::assertNull($address->postal_code);
});
