<?php

declare(strict_types=1);

use Modules\Geo\Tests\LightTestCase;

use function Safe\file_get_contents;

uses(LightTestCase::class);

/*
 * Menu e titoli di indirizzi e localita': la voce di menu era il segnaposto «address.navigation» e
 * l'elenco delle localita' aveva il titolo inglese «All Locations» scritto nella pagina (#114).
 */
it('translates addresses and locations', function (): void {
    expect(trans('geo::address.navigation.label', [], 'it'))->toBe('Indirizzi')
        ->and(trans('geo::address.navigation.group', [], 'it'))->not->toBe('address.navigation')
        ->and(trans('geo::addresses.fields.postal_code.label', [], 'it'))->toBe('CAP')
        ->and(trans('geo::location.title', [], 'it'))->toBe('Tutte le località')
        ->and(file_get_contents(__DIR__.'/../../../app/Filament/Resources/LocationResource/Pages/ListLocations.php'))->not->toContain('All Locations');
});
