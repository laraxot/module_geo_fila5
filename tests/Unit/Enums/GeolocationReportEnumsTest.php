<?php

declare(strict_types=1);

namespace Modules\Geo\Tests\Unit\Enums;

use Illuminate\Support\Facades\App;
use Modules\Geo\Enums\GeolocationOutcomeEnum;
use Modules\Geo\Enums\GeolocationPermissionEnum;
use Modules\Geo\Enums\GeolocationStageEnum;
use Modules\Geo\Tests\LightTestCase;
use PHPUnit\Framework\Assert;

uses(LightTestCase::class);

/*
 * Gli elenchi ammessi dall'esito anonimo di geolocalizzazione (docs/contracts/record-geolocation-report-action.md) sono
 * backed enum (ADR Xot 0053): i valori restano quelli scritti nel log, ogni caso ha l'etichetta in ogni lingua del modulo.
 */

it('tiene nel log gli stessi valori del contratto', function (): void {
    Assert::assertSame(['precise', 'approximate', 'error'], array_column(GeolocationOutcomeEnum::cases(), 'value'));
    Assert::assertSame(['fast', 'precise', 'refine'], array_column(GeolocationStageEnum::cases(), 'value'));
    Assert::assertSame(
        ['granted', 'prompt', 'denied', 'unknown'],
        array_column(GeolocationPermissionEnum::cases(), 'value'),
    );
});

it('ha l etichetta di ogni caso in ogni lingua del modulo', function (string $locale): void {
    App::setLocale($locale);
    $cases = [
        ...GeolocationOutcomeEnum::cases(),
        ...GeolocationStageEnum::cases(),
        ...GeolocationPermissionEnum::cases(),
    ];

    foreach ($cases as $case) {
        $label = $case->getLabel();
        Assert::assertStringStartsNotWith('fix:', $label, $case::class.'::'.$case->name.' in '.$locale);
        Assert::assertNotSame('', $label);
    }
})->with(['it', 'en', 'de', 'es', 'fr', 'pl']);
