<?php

declare(strict_types=1);

use Modules\Geo\Models\Comune;
use Modules\Geo\Tests\TestCase;

/*
 * Navigazione regione -> provincia -> comune sul catalogo vero (`comuni-istat.json`),
 * module_quaeris_fila5#140, REQ-10 della gara Viveracqua.
 *
 * Nel catalogo completo `regione` e `provincia` sono oggetti `{codice, nome}`: i metodi che
 * confrontavano la colonna con una stringa non trovavano piu' niente. Si naviga per codice.
 */

uses(TestCase::class);

beforeEach(function (): void {
    config(['geo.config.comuni_json_path' => null]);
});

test('le regioni sono oggetti con codice e nome, e il Veneto e\' fra queste', function (): void {
    $regioni = Comune::getRegioni();

    expect($regioni)->toHaveCount(20)
        ->and($regioni->all())->toContain(['codice' => '05', 'nome' => 'Veneto']);
});

test('dal codice della regione si arriva alle sue province', function (): void {
    $province = Comune::getProvinceByRegione('05');

    expect($province->all())->toContain(['codice' => '028', 'nome' => 'Padova'])
        ->and($province->pluck('codice')->all())->not->toContain('058'); // Roma, Lazio
});

test('dalla provincia si arriva al comune atteso, con il codice ISTAT a sei cifre', function (): void {
    $comuni = Comune::getComuniByProvincia('028');
    $padova = $comuni->firstWhere('nome', 'Padova');

    expect($padova)->not->toBeNull()
        ->and($padova?->codice)->toBe('028060')
        ->and($comuni->pluck('codice')->every(fn (mixed $codice): bool => is_string($codice) && str_starts_with($codice, '028')))->toBeTrue();
});

test('cio\' che getRegioni() restituisce si passa a getProvinceByRegione()', function (): void {
    $veneto = Comune::getRegioni()->firstWhere('nome', 'Veneto');
    expect($veneto)->toBeArray();
    assert(is_array($veneto) && is_string($veneto['codice']));

    expect(Comune::getProvinceByRegione($veneto['codice']))->not->toBeEmpty();
});
