<?php

declare(strict_types=1);

use Illuminate\Support\Arr;
use PHPUnit\Framework\Assert;

use function Safe\file_get_contents;
use function Safe\preg_match_all;

/*
 * module_quaeris_fila5#180.
 *
 * config/config.php del modulo e' registrato come geo.config.* da
 * XotBaseServiceProvider::registerConfig(). Una lettura config('geo.
 * seguita da qualcosa che non e' config torna null. config('geo.name')
 * e' il nome nwidart e sta nella vista, non sotto app/.
 * Gli apici doppi sono la stessa lettura: le action HTTP costruiscono
 * la chiave con config("geo.
 */

test('i PHP sotto app leggono geo.config e non la chiave corta', function (): void {
    $app = dirname(__DIR__, 2).'/app';
    $offenders = [];

    $files = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($app, FilesystemIterator::SKIP_DOTS));
    foreach ($files as $file) {
        if (! $file instanceof SplFileInfo || $file->getExtension() !== 'php') {
            continue;
        }

        $contents = file_get_contents($file->getPathname());
        $relative = substr($file->getPathname(), strlen($app) + 1);

        foreach (["config('geo.", 'config("geo.'] as $needle) {
            $offset = 0;
            $needleLength = strlen($needle);
            while (($pos = strpos($contents, $needle, $offset)) !== false) {
                $after = substr($contents, $pos + $needleLength, strlen('config'));
                if ($after !== 'config') {
                    $line = substr_count(substr($contents, 0, $pos), "\n") + 1;
                    $offenders[] = $relative.':'.$line;
                }
                $offset = $pos + $needleLength;
            }
        }
    }

    expect($offenders)->toBe([]);
});

/*
 * Il prefisso giusto non basta: `geo.config.pippo` torna null come la chiave corta.
 * Di una chiave composta (`geo.config.api_keys.{$service}`) si controlla il tratto fisso.
 */
test('ogni chiave geo.config letta sotto app esiste in config/config.php', function (): void {
    $module = dirname(__DIR__, 2);
    $config = require $module.'/config/config.php';
    if (! is_array($config)) {
        throw new RuntimeException('Modules/Geo/config/config.php non restituisce un array.');
    }

    $reads = 0;
    $missing = [];
    $files = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($module.'/app', FilesystemIterator::SKIP_DOTS));
    foreach ($files as $file) {
        if (! $file instanceof SplFileInfo || $file->getExtension() !== 'php') {
            continue;
        }

        $matches = [];
        preg_match_all('/config\(\s*[\'"]geo\.config\.([A-Za-z0-9_.]*[A-Za-z0-9_])/', file_get_contents($file->getPathname()), $matches);
        foreach ($matches[1] ?? [] as $key) {
            $reads++;
            if (! Arr::has($config, $key)) {
                $missing[] = $file->getBasename().': '.$key;
            }
        }
    }

    expect($reads)->toBeGreaterThan(20)
        ->and($missing)->toBe([]);
});

/*
 * Residuo di #180: le chiavi API si leggono da geo.config.api_keys.*, l'unica
 * copia. services.google.maps_api_key / maps.key / maps_key e
 * services.bing.maps_api_key non sono definite da nessun file di
 * configurazione base: tornavano null come le vecchie chiavi corte.
 * Lo stesso valeva per HERE, Mapbox, OpenCage, LocationIQ e OpenWeather (#1314).
 */
test('nessuna chiave API Geo si legge da services.*', function (): void {
    $module = dirname(__DIR__, 2);
    $offenders = [];

    foreach (['app', 'resources/views'] as $dir) {
        $files = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($module.'/'.$dir, FilesystemIterator::SKIP_DOTS));
        foreach ($files as $file) {
            if (! $file instanceof SplFileInfo || ! in_array($file->getExtension(), ['php'], true)) {
                continue;
            }
            $contents = file_get_contents($file->getPathname());
            if (preg_match_all("/(?:config|execute)\(\s*['\"]services\./", $contents, $m, PREG_OFFSET_CAPTURE) > 0) {
                foreach ($m[0] as [, $pos]) {
                    $offenders[] = $dir.'/'.substr($file->getPathname(), strlen($module.'/'.$dir) + 1)
                        .':'.(substr_count(substr($contents, 0, $pos), "\n") + 1);
                }
            }
        }
    }

    expect($offenders)->toBe([]);
});

/*
 * http_client.retry.when deve nominare eccezioni che esistono e che il client
 * HTTP di Laravel lancia davvero: i nomi corti cercati sotto
 * \GuzzleHttp\Exception\ non corrispondevano a nulla e i retry, ora che la
 * chiave si legge, restavano spenti.
 */
test('retry.when nomina classi di eccezione esistenti', function (): void {
    $module = dirname(__DIR__, 2);
    $config = require $module.'/config/config.php';
    $when = data_get($config, 'http_client.retry.when');

    Assert::assertIsArray($when);
    Assert::assertNotEmpty($when);
    foreach ($when as $type) {
        Assert::assertIsString($type);
        $class = ltrim($type, '\\');
        Assert::assertTrue(class_exists($class), $class);
        Assert::assertTrue(is_a($class, Throwable::class, true), $class);
    }
});

test('ogni fornitore con chiave ha la sua voce in geo.config.api_keys', function (): void {
    $config = require dirname(__DIR__, 2).'/config/config.php';
    $keys = data_get($config, 'api_keys');
    Assert::assertIsArray($keys);

    expect(array_keys($keys))->toBe([
        'google_maps', 'bing_maps', 'mapbox', 'here', 'opencage', 'locationiq', 'openweather',
    ]);
});
