<?php

declare(strict_types=1);

use Modules\Geo\Support\TerritorialCsv;

/*
 * laraxot/module_quaeris_fila5#142: lettura del CSV dei perimetri. Contenuto SINTETICO.
 */

const SINTETICO_COLONNE = ['tipo', 'codice', 'nome'];

test('legge il separatore punto e virgola e numera le righe come nel file', function (): void {
    $out = TerritorialCsv::parse("tipo;codice;nome\nato;A1;Ambito Sintetico Uno\nato;A2;Ambito Sintetico Due\n", SINTETICO_COLONNE);

    expect($out['rejected'])->toBe([])
        ->and($out['rows'])->toHaveCount(2)
        ->and($out['rows'][0])->toBe(['line' => 2, 'values' => ['tipo' => 'ato', 'codice' => 'A1', 'nome' => 'Ambito Sintetico Uno']])
        ->and($out['rows'][1]['line'])->toBe(3);
});

test('accetta la virgola, il BOM, le virgolette e le intestazioni in maiuscolo', function (): void {
    $out = TerritorialCsv::parse("\xEF\xBB\xBFTIPO,Codice,NOME\nato,A1,\"Ambito, con virgola\"\n", SINTETICO_COLONNE);

    expect($out['rejected'])->toBe([])
        ->and($out['rows'][0]['values']['nome'])->toBe('Ambito, con virgola')
        ->and($out['rows'][0]['values']['tipo'])->toBe('ato');
});

test('salta le righe vuote ma conserva la numerazione', function (): void {
    $out = TerritorialCsv::parse("tipo;codice;nome\n\nato;A1;Uno\n\n\nato;A2;Due", SINTETICO_COLONNE);

    expect(array_column($out['rows'], 'line'))->toBe([3, 6]);
});

test('una colonna richiesta che manca scarta tutto il file', function (): void {
    $out = TerritorialCsv::parse("tipo;nome\nato;Uno\n", SINTETICO_COLONNE);

    expect($out['rows'])->toBe([])
        ->and($out['rejected'])->toBe([['line' => 1, 'reason' => 'missing_column:codice']]);
});

test('una riga con un numero di campi sbagliato e scartata con la sua riga', function (): void {
    $out = TerritorialCsv::parse("tipo;codice;nome\nato;A1\nato;A2;Due\n", SINTETICO_COLONNE);

    expect($out['rejected'])->toBe([['line' => 2, 'reason' => 'malformed_row']])
        ->and($out['rows'])->toHaveCount(1);
});
