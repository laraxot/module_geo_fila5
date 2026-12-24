<?php

declare(strict_types=1);

use Livewire\Livewire;
use Modules\Geo\Filament\Widgets\LatLngWidget;
use Modules\Geo\Tests\LightTestCase;

uses(LightTestCase::class);

/*
 * La geolocalizzazione del browser va solo su HTTPS (o localhost). Su HTTP la pagina «Lat Lng» mostrava
 * «err_code: 1 / Only secure origins are allowed» con lat e lng a 0. Il widget ora controlla il contesto
 * sicuro prima di chiedere la posizione e mostra un messaggio tradotto per ogni caso (#114).
 */
it('explains in plain words why the position is not available', function (string $locale): void {
    app()->setLocale($locale);

    $html = Livewire::test(LatLngWidget::class)->html();

    expect($html)->toContain('window.isSecureContext')
        ->not->toContain('err_code');
    foreach (['insecure', 'unsupported', 'denied', 'unavailable', 'timeout'] as $error) {
        $key = 'geo::lat_lng.widget.errors.'.$error;
        expect(__($key))->not->toBe($key);
        expect($html)->toContain(e(__($key)));
    }
})->with(['it', 'en']);
