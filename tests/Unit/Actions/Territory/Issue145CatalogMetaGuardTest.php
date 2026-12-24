<?php

declare(strict_types=1);

use Modules\Geo\Actions\Territory\GetComuniCatalogVersionAction;
use Webmozart\Assert\Assert;

use function Safe\file_get_contents;
use function Safe\hash_file;
use function Safe\json_decode;

/*
 * laraxot/module_quaeris_fila5#145 (D38): fonte e data del catalogo vero, verificate, non dedotte.
 * Il 2026-12-17 `comuni-istat.json` e' risultato identico byte per byte al `comuni.json` di
 * matteocontrini/comuni-json (ramo master, sha256 6aff6299...), il cui README dichiara la lista
 * aggiornata al 01/01/2020. Questa guardia tiene insieme le tre cose: se qualcuno sostituisce il
 * catalogo senza aggiornare il meta, l'impronta non torna e il test diventa rosso invece di
 * citare negli export una fonte e una data di un altro file.
 */

test('il meta del catalogo vero dichiara fonte, data e impronta coerenti col file', function (): void {
    $path = __DIR__.'/../../../../resources/json/comuni-istat.json';
    $meta = json_decode(file_get_contents(__DIR__.'/../../../../resources/json/comuni-istat.meta.json'), true);

    Assert::isArray($meta, 'comuni-istat.meta.json non e\' un oggetto JSON');

    expect($meta['source'] ?? null)->toBeString()->toContain('matteocontrini/comuni-json')
        ->and($meta['reference_date'] ?? null)->toBe('2020-01-01')
        ->and($meta['sha256'] ?? null)->toBe(hash_file('sha256', $path));

    $version = (new GetComuniCatalogVersionAction)->execute($path);

    expect($version['source'])->toContain('matteocontrini/comuni-json')
        ->and($version['reference_date'])->toBe('2020-01-01')
        ->and($version['sha256'])->toBe($meta['sha256']);
});
