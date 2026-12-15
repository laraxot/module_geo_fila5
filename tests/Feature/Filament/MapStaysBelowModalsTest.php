<?php

declare(strict_types=1);

use Modules\Geo\Tests\LightTestCase;
use PHPUnit\Framework\Assert;

use function Safe\file_get_contents;

uses(LightTestCase::class);

/*
 * Leaflet dà ai suoi pane z-index 400–1000; i modali di Filament stanno a 40. Senza un contesto di
 * impilamento proprio, la mappa copre i modali della stessa pagina (es. «Invia notifiche» sopra la mappa
 * dei clienti): ogni contenitore di mappa deve dichiarare `isolation: isolate`.
 */
test('every leaflet map container isolates its z-index from page modals', function (string $view): void {
    $html = file_get_contents(dirname(__DIR__, 4).'/'.$view);

    Assert::assertStringContainsString('isolation: isolate', $html, $view.' must isolate the Leaflet z-index stack');
})->with([
    'base map widget' => 'Geo/resources/views/filament/widgets/base-map.blade.php',
    'geo map widget' => 'Geo/resources/views/filament/widgets/geo-map-widget.blade.php',
    'location map' => 'Geo/resources/views/filament/forms/components/location-map.blade.php',
    'marker map input' => 'Geo/resources/views/filament/forms/components/leaflet-marker-map-input.blade.php',
    'interactive map' => 'UI/resources/views/livewire/components/map/interactive-map.blade.php',
]);
