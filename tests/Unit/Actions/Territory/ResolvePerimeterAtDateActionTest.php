<?php

declare(strict_types=1);

use Modules\Geo\Actions\Territory\ListUnassignedComuniAction;
use Modules\Geo\Actions\Territory\ResolvePerimeterAtDateAction;

/*
 * laraxot/module_quaeris_fila5#142, #145: il perimetro dei livelli alla data D e i comuni non assegnati.
 * Righe SINTETICHE. Test senza applicazione e senza database: la lettura dal database (`execute()`) non e'
 * coperta qui, e' coperta solo la parte che decide cosa vale alla data.
 */

/**
 * Un ato A1 con due versioni (la prima chiusa il 31/12/2023) e un comune che passa da A1 a A2 il 1/6/2024.
 *
 * Con `$dopoAggiornamento` il perimetro e' quello dopo un caricamento successivo: il comune 001002 esce da A1
 * il 31/12/2025 (si CHIUDE una riga con valid_to) e dal 1/1/2026 sta in un ato A3 nuovo (si AGGIUNGE una riga).
 * Nessuna riga esistente viene riscritta, ed e' la regola che il test di non regressione deve difendere.
 *
 * @return list<array{level_id: int, type: string, code: string, name: string, level_from: string, level_to: string|null, comune_code: string, member_from: string, member_to: string|null}>
 */
function perimetroSintetico(bool $dopoAggiornamento = false): array
{
    $rows = [
        ['level_id' => 1, 'type' => 'ato', 'code' => 'A1', 'name' => 'Ambito Uno v1', 'level_from' => '2020-01-01', 'level_to' => '2023-12-31', 'comune_code' => '001001', 'member_from' => '2020-01-01', 'member_to' => '2023-12-31'],
        ['level_id' => 2, 'type' => 'ato', 'code' => 'A1', 'name' => 'Ambito Uno v2', 'level_from' => '2024-01-01', 'level_to' => null, 'comune_code' => '001001', 'member_from' => '2024-01-01', 'member_to' => '2024-05-31'],
        ['level_id' => 2, 'type' => 'ato', 'code' => 'A1', 'name' => 'Ambito Uno v2', 'level_from' => '2024-01-01', 'level_to' => null, 'comune_code' => '001002', 'member_from' => '2024-01-01', 'member_to' => $dopoAggiornamento ? '2025-12-31' : null],
        ['level_id' => 3, 'type' => 'ato', 'code' => 'A2', 'name' => 'Ambito Due', 'level_from' => '2020-01-01', 'level_to' => null, 'comune_code' => '001001', 'member_from' => '2024-06-01', 'member_to' => null],
    ];

    if ($dopoAggiornamento) {
        $rows[] = ['level_id' => 4, 'type' => 'ato', 'code' => 'A3', 'name' => 'Ambito Tre', 'level_from' => '2026-01-01', 'level_to' => null, 'comune_code' => '001002', 'member_from' => '2026-01-01', 'member_to' => null];
    }

    return $rows;
}

test('alla data D conta solo cio che vale quel giorno, versione del livello e appartenenza insieme', function (): void {
    $rows = perimetroSintetico();

    $nel2022 = ResolvePerimeterAtDateAction::comuniByLevel(ResolvePerimeterAtDateAction::filterAtDate($rows, '2022-07-01'));
    $nel2024Marzo = ResolvePerimeterAtDateAction::comuniByLevel(ResolvePerimeterAtDateAction::filterAtDate($rows, '2024-03-01'));
    $nel2024Luglio = ResolvePerimeterAtDateAction::comuniByLevel(ResolvePerimeterAtDateAction::filterAtDate($rows, '2024-07-01'));

    expect($nel2022)->toHaveKey('ato|A1')
        ->and($nel2022['ato|A1']['name'])->toBe('Ambito Uno v1')
        ->and($nel2022['ato|A1']['comuni'])->toBe(['001001'])
        ->and($nel2024Marzo['ato|A1']['name'])->toBe('Ambito Uno v2')
        ->and($nel2024Marzo['ato|A1']['comuni'])->toBe(['001001', '001002'])
        ->and($nel2024Luglio['ato|A1']['comuni'])->toBe(['001002'])
        ->and($nel2024Luglio['ato|A2']['comuni'])->toBe(['001001']);
});

test('il giorno del cambio e il giorno prima stanno ciascuno dalla sua parte', function (): void {
    $rows = perimetroSintetico();

    $ultimoGiorno = ResolvePerimeterAtDateAction::levelsByComune(ResolvePerimeterAtDateAction::filterAtDate($rows, '2024-05-31'));
    $primoGiorno = ResolvePerimeterAtDateAction::levelsByComune(ResolvePerimeterAtDateAction::filterAtDate($rows, '2024-06-01'));

    expect($ultimoGiorno['001001'][0]['code'])->toBe('A1')
        ->and($primoGiorno['001001'][0]['code'])->toBe('A2');
});

test('non regressione: dopo un aggiornamento del perimetro lo stesso report alla stessa data da lo stesso risultato', function (): void {
    $prima = perimetroSintetico();
    $dopo = perimetroSintetico(dopoAggiornamento: true);

    foreach (['2021-05-05', '2023-12-31', '2024-03-01', '2024-06-01', '2025-12-31'] as $data) {
        expect(ResolvePerimeterAtDateAction::comuniByLevel(ResolvePerimeterAtDateAction::filterAtDate($dopo, $data)))
            ->toBe(ResolvePerimeterAtDateAction::comuniByLevel(ResolvePerimeterAtDateAction::filterAtDate($prima, $data)));
    }

    // Dalla data nuova il perimetro e' cambiato, ed e' il solo posto dove deve esserlo.
    $dal2026 = ResolvePerimeterAtDateAction::comuniByLevel(ResolvePerimeterAtDateAction::filterAtDate($dopo, '2026-02-01'));
    expect($dal2026)->toHaveKey('ato|A3')
        ->and($dal2026)->not->toHaveKey('ato|A1');
});

test('una data prima di ogni versione da un perimetro vuoto, non un errore', function (): void {
    expect(ResolvePerimeterAtDateAction::filterAtDate(perimetroSintetico(), '2019-12-31'))->toBe([]);
});

test('una data di riferimento non valida e un errore, non un perimetro vuoto', function (): void {
    expect(fn () => ResolvePerimeterAtDateAction::filterAtDate(perimetroSintetico(), 'oggi'))->toThrow(InvalidArgumentException::class);
});

test('i comuni non assegnati sono tutti quelli del catalogo quando non c e nessun perimetro', function (): void {
    $catalogo = [['codice' => '001001', 'nome' => 'Alfa Sintetico'], ['codice' => '001002', 'nome' => 'Beta Sintetico']];

    expect(ListUnassignedComuniAction::diff($catalogo, []))->toBe($catalogo);
});

test('un comune assegnato esce dall elenco dei non assegnati, gli altri restano visibili', function (): void {
    $catalogo = [['codice' => '001001', 'nome' => 'Alfa Sintetico'], ['codice' => '001002', 'nome' => 'Beta Sintetico'], ['codice' => '000007', 'nome' => 'Gamma Sintetico']];
    $assegnati = array_keys(ResolvePerimeterAtDateAction::levelsByComune(ResolvePerimeterAtDateAction::filterAtDate(perimetroSintetico(), '2024-03-01')));

    expect(array_column(ListUnassignedComuniAction::diff($catalogo, $assegnati), 'codice'))->toBe(['000007']);
});
