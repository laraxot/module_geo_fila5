<?php

declare(strict_types=1);

use function Safe\file_get_contents;
use function Safe\preg_match_all;

/*
 * module_quaeris_fila5#180, secondo giro.
 *
 * Le chiavi Maps hardcoded nelle config tenant versionate vanno ruotate e
 * spostate in env (dichiarato nella story, valori mai ripetuti). Nel modulo
 * la regola e' gia' questa e deve restare: geo.config.api_keys.* legge solo
 * da env, nessun letterale nel file di configurazione del modulo.
 */

test('le api_keys di Geo vengono solo da env, nessun letterale nel modulo', function (): void {
    $module = dirname(__DIR__, 2);
    $contents = file_get_contents($module.'/config/config.php');

    foreach (['google_maps' => 'GOOGLE_MAPS_API_KEY', 'bing_maps' => 'BING_MAPS_API_KEY', 'mapbox' => 'MAPBOX_API_KEY'] as $key => $env) {
        expect($contents)->toContain("'{$key}' => Env::get('{$env}')");
    }

    $literals = [];
    preg_match_all("/'(?:google_maps|bing_maps|mapbox|maps_key)'\s*=>\s*'[^']+'/", $contents, $matches);
    foreach ($matches[0] ?? [] as $match) {
        // Solo il nome della chiave: il valore non si ripete mai.
        $literals[] = explode(' ', $match)[0];
    }

    expect($literals)->toBe([]);
});
