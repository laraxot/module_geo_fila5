<?php

declare(strict_types=1);

namespace Modules\Geo\Tests\Unit\Config;

use Illuminate\Support\Facades\Config;
use Modules\Geo\Tests\UnitTestCase;

use function Safe\file_get_contents;
use function Safe\preg_match_all;

/*
 * Ogni chiave di configurazione letta dal modulo deve esistere (module_quaeris_fila5#180).
 *
 * ## Il difetto che questo test impedisce
 *
 * `XotBaseServiceProvider::registerConfig()` registra ogni file di `Modules/Geo/config/` sotto
 * `<modulo>.<nome del file>`: `config/config.php` diventa `geo.config.*` e `config/sushi.php`
 * diventa `geo.sushi.*`. Non esiste nessuna radice `geo` a parte queste.
 *
 * Fino al 2026-12-15 il modulo leggeva 17 chiavi come `geo.*`: tornavano `null` e il codice
 * proseguiva col ripiego scritto accanto alla lettura, senza errori e senza avvisi. La cache dei
 * risultati di geocodifica era sempre spenta (`geo.cache.enabled` = `null`), il retry HTTP non
 * scattava mai (`retry.when` = `[]`, quindi il callback tornava sempre `false`), la chiave Google
 * non arrivava mai da `api_keys` e `GEO_DRIVER` non aveva effetto. Il file diceva una cosa e il
 * programma ne faceva un'altra.
 *
 * ## Perche' il controllo e' su `Config::has()` e non sul valore
 *
 * Una chiave puo' valere legittimamente `null`: `comuni_json_path` vale `null` e significa «usa il
 * catalogo versionato nel modulo». `Config::has()` distingue «dichiarata e vuota» da «inesistente»,
 * che e' esattamente la differenza che questo test deve sorvegliare.
 *
 * Le letture con interpolazione (`config("geo.config.api_keys.{$service}")`) non sono controllabili
 * staticamente e restano fuori: il test verifica il prefisso di quelle, non la chiave finale.
 */
uses(UnitTestCase::class);

/**
 * @return list<string> percorsi dei file PHP e Blade del modulo
 */
function geoModuleSourceFiles(): array
{
    $roots = [
        module_path('Geo', 'app'),
        module_path('Geo', 'resources/views'),
        module_path('Geo', 'database'),
        module_path('Geo', 'routes'),
    ];

    $files = [];
    foreach ($roots as $root) {
        if (! is_dir($root)) {
            continue;
        }
        /** @var \RecursiveIteratorIterator<\RecursiveDirectoryIterator> $iterator */
        $iterator = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($root, \FilesystemIterator::SKIP_DOTS));
        foreach ($iterator as $file) {
            if (! $file instanceof \SplFileInfo || ! $file->isFile()) {
                continue;
            }
            if (! in_array($file->getExtension(), ['php'], true)) {
                continue;
            }
            $files[] = $file->getPathname();
        }
    }

    sort($files);

    return $files;
}

test('ogni chiave geo.* letta dal modulo esiste nella configurazione registrata', function (): void {
    $mancanti = [];

    foreach (geoModuleSourceFiles() as $path) {
        $source = file_get_contents($path);
        // Solo le letture con chiave letterale: niente `{$...}`, niente concatenazioni.
        preg_match_all('/config\(\s*([\'"])(geo\.[A-Za-z0-9_.]+)\1/', $source, $matches, PREG_SET_ORDER);

        foreach ($matches as $match) {
            $key = $match[2];
            if (Config::has($key)) {
                continue;
            }
            $mancanti[] = $key.'  <- '.str_replace(base_path().'/', '', $path);
        }
    }

    sort($mancanti);

    expect($mancanti)->toBe([], "Chiavi lette e mai dichiarate.\nIl file del modulo si registra sotto `geo.config.*` (e `geo.sushi.*`), non sotto `geo.*`: una lettura senza `config` torna `null` in silenzio.\n".implode("\n", $mancanti));
});

test('le quattro chiavi che prima non esistevano sotto nessun prefisso ora sono dichiarate', function (): void {
    // Erano lette come `geo.google_maps.{api_key,language,region}` e `geo.markers.types.default`:
    // nessun file le definiva. La chiave API non si duplica e resta in `api_keys.google_maps`;
    // lingua e regione sono state dichiarate sotto `google_maps`, cioe' sotto lo stesso nome che
    // l'Action gia' leggeva, cosi' la correzione e' una sola riga di configurazione e non un
    // rinominare chiavi in giro per il modulo.
    $attese = [
        'geo.config.api_keys.google_maps',
        'geo.config.google_maps.language',
        'geo.config.google_maps.region',
        'geo.config.markers.types.default',
    ];

    $mancanti = array_values(array_filter($attese, static fn (string $key): bool => ! Config::has($key)));

    expect($mancanti)->toBe([], 'Chiavi attese e non dichiarate: '.implode(', ', $mancanti));
});

test('la radice geo non ha un file di configurazione proprio: le chiavi stanno sotto geo.config', function (): void {
    // Se un giorno qualcuno pubblica `config/geo.php`, le letture `geo.*` ricomincerebbero a
    // risolvere e tornerebbero le due convenzioni in parallelo. Meglio che il test lo dica.
    expect(Config::has('geo.config'))->toBeTrue();
    expect(Config::get('geo.driver'))->toBeNull();
    expect(Config::get('geo.cache'))->toBeNull();
});
