<?php

declare(strict_types=1);

use Modules\Geo\Filament\Widgets\GeoMapWidget;
use Modules\Geo\Tests\LightTestCase;
use PHPUnit\Framework\Assert;

uses(LightTestCase::class);

use function Safe\file_get_contents;
use function Safe\json_decode;

test('geo map widget blade renders dataset powered custom element without inline asset tag', function (): void {
    $html = file_get_contents(__DIR__.'/../../../resources/views/filament/widgets/geo-map-widget.blade.php');

    Assert::assertStringContainsString("__('geo::geo_map_widget.sections.title.title')", $html);
    Assert::assertStringContainsString('<geo-map-widget', $html);
    Assert::assertStringContainsString('data-config=', $html);
    Assert::assertStringContainsString('data-dataset=', $html);
    // geo-map-widget.js is bundled by the module assets, never injected inline by the Blade.
    Assert::assertStringNotContainsString('<script', $html);
    Assert::assertStringNotContainsString('geo-map-widget.js', $html);
    /** @var array{sections: array{title: array{title: string}}} $lang */
    $lang = require __DIR__.'/../../../lang/en/geo_map_widget.php';
    Assert::assertSame('Places map', $lang['sections']['title']['title']);
});

/*
 * I moduli sono condivisi fra progetti: la dashboard di Geo non nomina un altro progetto. Il titolo
 * della mappa era «farmshops.eu Replica», il sito da cui e' stato portato il widget (#114).
 */
test('geo map widget texts do not name another project', function (string $locale): void {
    $source = file_get_contents(__DIR__.'/../../../lang/'.$locale.'/geo_map_widget.php');

    Assert::assertStringNotContainsStringIgnoringCase('farmshops', $source);
})->with(['it', 'en', 'de', 'es']);

test('geo map widget uses the expected blade view', function (): void {
    $widget = new GeoMapWidget;
    $reflection = new ReflectionClass($widget);
    $property = $reflection->getProperty('view');
    $property->setAccessible(true);

    Assert::assertSame('geo::filament.widgets.geo-map-widget', $property->getValue($widget));
});

/*
 * La mappa della dashboard e' un componente JS (`<geo-map-widget>`): deve essere compilato con gli asset
 * del modulo (vite.config.js -> public/manifest.json, versionato) e caricato dal pannello. Mancava
 * dalla build e la dashboard mostrava un riquadro vuoto (#114).
 */
test('geo map widget script is built with the module assets and loaded by the panel', function (): void {
    $root = __DIR__.'/../../../';
    $manifest = json_decode(file_get_contents($root.'public/manifest.json'), true);
    Assert::assertIsArray($manifest);
    $entry = $manifest['resources/js/widgets/geo-map-widget.js'] ?? null;
    Assert::assertIsArray($entry);
    Assert::assertIsString($entry['file']);
    Assert::assertFileExists($root.'public/'.$entry['file']);

    Assert::assertStringContainsString('resources/js/widgets/geo-map-widget.js', file_get_contents($root.'vite.config.js'));
    Assert::assertStringContainsString("Js::make('geo-map-widget'", file_get_contents($root.'app/Providers/Filament/AdminPanelProvider.php'));
    Assert::assertStringNotContainsStringIgnoringCase('farmshops', file_get_contents($root.'resources/js/widgets/geo-map-widget.js'));
});
