<?php

declare(strict_types=1);

use Modules\Geo\Actions\Territory\GetComuniCatalogVersionAction;

use function Safe\file_get_contents;
use function Safe\file_put_contents;
use function Safe\getmypid;
use function Safe\json_decode;
use function Safe\mkdir;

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

test('il catalogo vero dichiara fonte e data, e il meta parla proprio di quel file', function (): void {
    // #145: fonte e data verificate il 2026-12-17 (copia identica di matteocontrini/comuni-json,
    // dati al 01/01/2020). Lo sha256 nel meta lega la dichiarazione al file: chi sostituisce il
    // catalogo senza aggiornare il meta fa fallire questo test, invece di far citare agli export
    // una data che non e' piu' vera.
    $path = __DIR__.'/../../../../resources/json/comuni-istat.json';
    $meta = json_decode(file_get_contents(__DIR__.'/../../../../resources/json/comuni-istat.meta.json'), true);
    $version = (new GetComuniCatalogVersionAction)->execute($path);

    expect($meta)->toBeArray()
        ->and($version['source'])->toContain('matteocontrini/comuni-json')
        ->and($version['reference_date'])->toBe('2020-01-01')
        ->and(is_array($meta) ? ($meta['sha256'] ?? null) : null)->toBe($version['sha256']);
})->skip(! is_file(__DIR__.'/../../../../resources/json/comuni-istat.json'));

test('quarto giro #81/#145: meta con data non vera non si cita, fonte si ripulisce', function (): void {
    $dir = sys_get_temp_dir().'/quaeris-catalogo-81d-'.getmypid();
    @mkdir($dir, 0777, true);
    file_put_contents($dir.'/catalogo.json', '[{"codice":"001001"}]');
    // D59 (#145): la provenienza si cita solo con impronta coincidente.
    file_put_contents($dir.'/catalogo.meta.json', '{"source":"  Ente sintetico  ","reference_date":"ieri","sha256":"d3bb9338df85031fb6e32c836b673f2b619af4f54d8dab9d5784b898eec5ca1f"}');

    $version = (new GetComuniCatalogVersionAction)->execute($dir.'/catalogo.json');

    expect($version['source'])->toBe('Ente sintetico')
        ->and($version['reference_date'])->toBeNull()
        ->and($version['comuni'])->toBe(1);
});
