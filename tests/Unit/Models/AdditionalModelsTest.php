<?php

declare(strict_types=1);

namespace Modules\Geo\Tests\Unit\Models;

use Modules\Geo\Models\Locality;
use Modules\Geo\Models\Place;
use Modules\Geo\Models\PlaceType;
use Modules\Geo\Tests\TestCase;
use PHPUnit\Framework\Assert;

uses(TestCase::class);
// D46 (#146 opzione B): State/County rimossi come codice (nessun lettore
// applicativo, censimento altri progetti laraxot vuoto); restano solo le
// tabelle e le loro migrazioni storiche.

test('Locality model can be instantiated', function () {
    $locality = new Locality;

    Assert::assertFalse($locality->exists);
});

test('Place model can be instantiated', function () {
    $place = new Place;

    Assert::assertFalse($place->exists);
});

test('PlaceType model can be instantiated', function () {
    $placeType = new PlaceType;

    Assert::assertFalse($placeType->exists);
});
