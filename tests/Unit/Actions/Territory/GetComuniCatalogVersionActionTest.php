<?php

declare(strict_types=1);

use Modules\Geo\Actions\Territory\GetComuniCatalogVersionAction;

/*
 * laraxot/module_quaeris_fila5#145: la versione del catalogo dei comuni citata negli export. Cataloghi SINTETICI
 * in tests/Fixtures/Territory: la fonte che dichiara il file `.meta.json` e' inventata per il test.
 */

test('l impronta cambia quando cambia il file e il conteggio la segue', function (): void {
    $a = (new GetComuniCatalogVersionAction)->execute(__DIR__.'/../../../Fixtures/Territory/catalogo-sintetico-a.json');
    $b = (new GetComuniCatalogVersionAction)->execute(__DIR__.'/../../../Fixtures/Territory/catalogo-sintetico-b.json');

    expect($a['comuni'])->toBe(2)
        ->and($b['comuni'])->toBe(3)
        ->and($a['version'])->not->toBe($b['version'])
        ->and($a['version'])->toBe('sha256:'.substr($a['sha256'], 0, 12))
        ->and(strlen($a['sha256']))->toBe(64);
});

test('la fonte e la data le dichiara il file meta, se c e', function (): void {
    $a = (new GetComuniCatalogVersionAction)->execute(__DIR__.'/../../../Fixtures/Territory/catalogo-sintetico-a.json');

    expect($a['source'])->toBe('SINTETICO: fonte inventata per il test')
        ->and($a['reference_date'])->toBe('2026-01-01');
});

test('senza file meta fonte e data restano null: non dichiarate, non inventate', function (): void {
    $b = (new GetComuniCatalogVersionAction)->execute(__DIR__.'/../../../Fixtures/Territory/catalogo-sintetico-b.json');

    expect($b['source'])->toBeNull()
        ->and($b['reference_date'])->toBeNull();
});

test('il catalogo vero ha una versione calcolata dal suo contenuto', function (): void {
    $path = __DIR__.'/../../../../resources/json/comuni-istat.json';
    $version = (new GetComuniCatalogVersionAction)->execute($path);

    expect($version['comuni'])->toBeGreaterThan(7000)
        ->and($version['version'])->toStartWith('sha256:');
})->skip(! is_file(__DIR__.'/../../../../resources/json/comuni-istat.json'));
