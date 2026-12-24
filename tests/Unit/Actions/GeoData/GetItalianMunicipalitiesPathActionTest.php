<?php

declare(strict_types=1);

namespace Modules\Geo\Tests\Unit\Actions\GeoData;

use Modules\Geo\Actions\GeoData\GetItalianMunicipalitiesPathAction;
use Modules\Geo\Models\Comune;
use Modules\Geo\Tests\LightTestCase;
use PHPUnit\Framework\Assert;

uses(LightTestCase::class);

/*
 * Unico resolver del catalogo dei comuni (module_quaeris_fila5#146):
 * `Comune::getJsonFile()` e il resolver devono dare lo stesso percorso,
 * con e senza override `geo.config.comuni_json_path`.
 */
describe('GetItalianMunicipalitiesPathAction (#146)', function (): void {
    beforeEach(function (): void {
        config(['geo.config.comuni_json_path' => null]);
    });

    test('senza override risolve il catalogo ISTAT del modulo', function (): void {
        $path = app(GetItalianMunicipalitiesPathAction::class)->execute();

        Assert::assertStringEndsWith('resources/json/comuni-istat.json', $path);
        Assert::assertFileExists($path);
    });

    test('Comune::getJsonFile delega al resolver', function (): void {
        Assert::assertSame(
            app(GetItalianMunicipalitiesPathAction::class)->execute(),
            (new Comune)->getJsonFile()
        );
    });

    test('l override di configurazione vince, per resolver e Comune', function (): void {
        config(['geo.config.comuni_json_path' => '/tmp/fixture-comuni.json']);

        Assert::assertSame('/tmp/fixture-comuni.json', app(GetItalianMunicipalitiesPathAction::class)->execute());
        Assert::assertSame('/tmp/fixture-comuni.json', (new Comune)->getJsonFile());
    });
});
