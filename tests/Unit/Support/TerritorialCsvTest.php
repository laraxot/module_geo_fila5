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

test('un file senza righe dati e scartato, non un caricamento riuscito a vuoto', function (): void {
    // #142 secondo giro: header-only (o file vuoto) prima tornava rows=[] e
    // rejected=[], quindi il comando rispondeva SUCCESS "0 da creare": un
    // perimetro troncato sembrava caricato. Deve essere uno scarto esplicito.
    foreach (["tipo;codice;nome\n", "tipo;codice;nome\n\n\n", ''] as $content) {
        $out = TerritorialCsv::parse($content, SINTETICO_COLONNE);

        expect($out['rows'])->toBe([])
            ->and($out['rejected'])->not->toBe([]);
    }
});

test('una colonna duplicata in intestazione e scartata, non sovrascrive in silenzio', function (): void {
    $out = TerritorialCsv::parse("tipo;codice;nome;nome\nato;A1;Uno;Due\n", SINTETICO_COLONNE);

    expect($out['rows'])->toBe([])
        ->and($out['rejected'])->toBe([['line' => 1, 'reason' => 'duplicate_column:nome']]);
});

test('csv: una colonna non dichiarata e uno scarto, non un dato perso in silenzio (quarto giro #142)', function (): void {
    // Una colonna `fonte` per riga veniva ignorata: chi caricava credeva
    // di aver dichiarato la fonte riga per riga e invece valeva solo
    // quella del file. L'intestazione e' un'allowlist come il payload.
    $out = TerritorialCsv::parse(
        "tipo;codice;nome;fonte\nato;A1;Uno;Ente, atto 1/2020\n",
        SINTETICO_COLONNE
    );

    expect($out['rows'])->toBe([])
        ->and($out['rejected'])->toBe([['line' => 1, 'reason' => 'unknown_column:fonte']]);
});

test('quinto giro #142: un CSV perimetri non UTF-8 e uno scarto nominato, non un errore di database', function (): void {
    // Excel in italiano salva in Windows-1252: la a accentata e il byte
    // 0xE0. Senza controllo il nome arrivava grezzo alla scrittura.
    $out = TerritorialCsv::parse("tipo;codice;nome\nato;A1;Ambito Citt\xE0\n", SINTETICO_COLONNE);

    expect($out['rows'])->toBe([])
        ->and($out['rejected'])->toBe([['line' => 1, 'reason' => 'invalid_encoding']]);
});
