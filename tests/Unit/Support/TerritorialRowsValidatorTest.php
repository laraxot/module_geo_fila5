<?php

declare(strict_types=1);

use Modules\Geo\Support\TerritorialCsv;
use Modules\Geo\Support\TerritorialRowsValidator;

/*
 * laraxot/module_quaeris_fila5#142, #145: il controllo delle righe dei perimetri, prima di scrivere.
 * Tutti i dati sono SINTETICI (ambiti e comuni inventati): la tabella vera parte vuota.
 */

/** @return list<array{line: int, values: array<string, string>}> */
function righeLivelli(string ...$lines): array
{
    return TerritorialCsv::parse("tipo;codice;nome;valid_from;valid_to\n".implode("\n", $lines), TerritorialRowsValidator::LEVEL_COLUMNS)['rows'];
}

/** @return list<array{line: int, values: array<string, string>}> */
function righeMembri(string ...$lines): array
{
    return TerritorialCsv::parse("tipo;codice;comune;valid_from;valid_to\n".implode("\n", $lines), TerritorialRowsValidator::MEMBER_COLUMNS)['rows'];
}

/** @return array<string, true> */
function comuniSintetici(): array
{
    return ['001001' => true, '001002' => true, '000007' => true];
}

test('livelli: crea le righe valide e le numera come il file', function (): void {
    $out = TerritorialRowsValidator::levels(righeLivelli('ato;A1;Ambito Sintetico Uno;2020-01-01;', 'ATO;A2;Ambito Sintetico Due;2020-01-01;2025-12-31'), []);

    expect($out['rejected'])->toBe([])
        ->and(array_column($out['rows'], 'action'))->toBe(['create', 'create'])
        ->and($out['rows'][1]['level'])->toBe(['type' => 'ato', 'code' => 'A2', 'name' => 'Ambito Sintetico Due', 'valid_from' => '2020-01-01', 'valid_to' => '2025-12-31'])
        ->and($out['rows'][0]['level']['valid_to'])->toBeNull();
});

test('livelli: rilanciare lo stesso file non cambia niente', function (): void {
    $existing = [['id' => 1, 'type' => 'ato', 'code' => 'A1', 'name' => 'Ambito Sintetico Uno', 'valid_from' => '2020-01-01', 'valid_to' => null]];
    $out = TerritorialRowsValidator::levels(righeLivelli('ato;A1;Ambito Sintetico Uno;2020-01-01;'), $existing);

    expect($out['rejected'])->toBe([])
        ->and(array_column($out['rows'], 'action'))->toBe(['unchanged']);
});

test('livelli: chiudere una versione con valid_to e aprirne un altra e un update piu un create', function (): void {
    $existing = [['id' => 1, 'type' => 'ato', 'code' => 'A1', 'name' => 'Ambito Sintetico Uno', 'valid_from' => '2020-01-01', 'valid_to' => null]];
    $out = TerritorialRowsValidator::levels(righeLivelli(
        'ato;A1;Ambito Sintetico Uno;2020-01-01;2023-12-31',
        'ato;A1;Ambito Sintetico Uno bis;2024-01-01;',
    ), $existing);

    expect($out['rejected'])->toBe([])
        ->and(array_column($out['rows'], 'action'))->toBe(['update', 'create']);
});

test('livelli: una versione che si sovrappone a un altra dello stesso codice e scartata', function (): void {
    $existing = [['id' => 1, 'type' => 'ato', 'code' => 'A1', 'name' => 'Ambito Sintetico Uno', 'valid_from' => '2020-01-01', 'valid_to' => null]];
    $out = TerritorialRowsValidator::levels(righeLivelli('ato;A1;Ambito Sintetico Uno bis;2024-01-01;'), $existing);

    expect($out['rows'])->toBe([])
        ->and($out['rejected'])->toBe([['line' => 2, 'reason' => 'overlaps_other_version']]);
});

test('livelli: scarta con la riga e il motivo', function (string $row, string $reason): void {
    $out = TerritorialRowsValidator::levels(righeLivelli($row), []);

    expect($out['rows'])->toBe([])
        ->and($out['rejected'])->toBe([['line' => 2, 'reason' => $reason]]);
})->with([
    'tipo con spazi' => ['at o;A1;Uno;2020-01-01;', 'type_invalid'],
    'tipo vuoto' => [';A1;Uno;2020-01-01;', 'type_invalid'],
    'tipo riservato' => ['provincia;A1;Uno;2020-01-01;', 'type_reserved'],
    'codice vuoto' => ['ato;;Uno;2020-01-01;', 'code_invalid'],
    'nome vuoto' => ['ato;A1;;2020-01-01;', 'name_invalid'],
    'inizio assente' => ['ato;A1;Uno;;', 'valid_from_invalid'],
    'inizio in formato italiano' => ['ato;A1;Uno;01/01/2020;', 'valid_from_invalid'],
    'fine prima dell inizio' => ['ato;A1;Uno;2020-01-01;2019-12-31', 'valid_to_invalid'],
]);

test('livelli: la stessa chiave due volte nello stesso file e scartata la seconda volta', function (): void {
    $out = TerritorialRowsValidator::levels(righeLivelli('ato;A1;Uno;2020-01-01;', 'ato;A1;Uno ancora;2020-01-01;'), []);

    expect($out['rows'])->toHaveCount(1)
        ->and($out['rejected'])->toBe([['line' => 3, 'reason' => 'duplicate_in_file']]);
});

/** @return list<array{id: int, type: string, code: string, name: string, valid_from: string, valid_to: string|null}> */
function livelliSintetici(): array
{
    return [
        ['id' => 1, 'type' => 'ato', 'code' => 'A1', 'name' => 'Ambito Sintetico Uno', 'valid_from' => '2020-01-01', 'valid_to' => '2023-12-31'],
        ['id' => 2, 'type' => 'ato', 'code' => 'A1', 'name' => 'Ambito Sintetico Uno', 'valid_from' => '2024-01-01', 'valid_to' => null],
        ['id' => 3, 'type' => 'ato', 'code' => 'A2', 'name' => 'Ambito Sintetico Due', 'valid_from' => '2020-01-01', 'valid_to' => null],
    ];
}

test('membri: agganciano il comune alla versione del livello valida alla loro data', function (): void {
    $out = TerritorialRowsValidator::members(righeMembri('ato;A1;001001;2022-01-01;2022-12-31', 'ato;A1;001001;2024-06-01;'), livelliSintetici(), [], comuniSintetici());

    expect($out['rejected'])->toBe([])
        ->and(array_column($out['rows'], 'level_id'))->toBe([1, 2]);
});

test('membri: un codice ISTAT senza lo zero iniziale si riporta a sei cifre', function (): void {
    $out = TerritorialRowsValidator::members(righeMembri('ato;A1;1001;2024-06-01;'), livelliSintetici(), [], comuniSintetici());

    expect($out['rejected'])->toBe([])
        ->and($out['rows'][0]['comune_code'])->toBe('001001');
});

test('membri: scarta con la riga e il motivo', function (string $row, string $reason): void {
    $out = TerritorialRowsValidator::members(righeMembri($row), livelliSintetici(), [], comuniSintetici());

    expect($out['rows'])->toBe([])
        ->and($out['rejected'])->toBe([['line' => 2, 'reason' => $reason]]);
})->with([
    'livello inesistente' => ['ato;ZZ;001001;2024-01-01;', 'level_not_found'],
    'livello non valido a quella data' => ['ato;A1;001001;2019-01-01;', 'level_not_found'],
    'comune fuori catalogo' => ['ato;A1;999999;2024-01-01;', 'comune_unknown'],
    'comune non numerico' => ['ato;A1;PD;2024-01-01;', 'comune_unknown'],
    'appartenenza che sopravvive al livello' => ['ato;A1;001001;2022-01-01;', 'outside_level_validity'],
    'data non valida' => ['ato;A1;001001;31/12/2024;', 'valid_from_invalid'],
]);

test('membri: lo stesso comune non puo stare in due ato nello stesso periodo', function (): void {
    $out = TerritorialRowsValidator::members(righeMembri('ato;A1;001001;2024-01-01;', 'ato;A2;001001;2024-06-01;'), livelliSintetici(), [], comuniSintetici());

    expect($out['rows'])->toHaveCount(1)
        ->and($out['rejected'])->toBe([['line' => 3, 'reason' => 'comune_already_in_level_of_type']]);
});

test('membri: il comune puo cambiare ato se la prima appartenenza si chiude prima', function (): void {
    $out = TerritorialRowsValidator::members(righeMembri('ato;A1;001001;2024-01-01;2024-05-31', 'ato;A2;001001;2024-06-01;'), livelliSintetici(), [], comuniSintetici());

    expect($out['rejected'])->toBe([])
        ->and(array_column($out['rows'], 'level_id'))->toBe([2, 3]);
});

test('membri: un comune sta in un ato e in un distretto insieme (tipi diversi)', function (): void {
    $levels = [...livelliSintetici(), ['id' => 9, 'type' => 'distretto', 'code' => 'D1', 'name' => 'Distretto Sintetico', 'valid_from' => '2020-01-01', 'valid_to' => null]];
    $out = TerritorialRowsValidator::members(righeMembri('ato;A1;001001;2024-01-01;', 'distretto;D1;001001;2024-01-01;'), $levels, [], comuniSintetici());

    expect($out['rejected'])->toBe([])
        ->and($out['rows'])->toHaveCount(2);
});

test('livelli: una fonte nuova su una riga identica e un update, la stessa fonte e unchanged', function (): void {
    $existing = [['id' => 1, 'type' => 'ato', 'code' => 'A1', 'name' => 'Ambito Sintetico Uno', 'source' => null, 'valid_from' => '2020-01-01', 'valid_to' => null]];
    $rows = righeLivelli('ato;A1;Ambito Sintetico Uno;2020-01-01;');

    expect(array_column(TerritorialRowsValidator::levels($rows, $existing, 'Ente di prova, atto 1/2020')['rows'], 'action'))->toBe(['update'])
        ->and(array_column(TerritorialRowsValidator::levels($rows, $existing)['rows'], 'action'))->toBe(['unchanged']);

    $existing[0]['source'] = 'Ente di prova, atto 1/2020';
    expect(array_column(TerritorialRowsValidator::levels($rows, $existing, 'Ente di prova, atto 1/2020')['rows'], 'action'))->toBe(['unchanged'])
        ->and(array_column(TerritorialRowsValidator::levels($rows, $existing, 'Ente di prova, atto 2/2021')['rows'], 'action'))->toBe(['update']);
});

test('membri: una fonte nuova su una riga identica e un update, la stessa fonte e unchanged', function (): void {
    $existing = [['level_id' => 2, 'type' => 'ato', 'code' => 'A1', 'comune_code' => '001001', 'source' => null, 'valid_from' => '2024-01-01', 'valid_to' => null]];
    $rows = righeMembri('ato;A1;001001;2024-01-01;');

    expect(array_column(TerritorialRowsValidator::members($rows, livelliSintetici(), $existing, comuniSintetici(), 'Ente di prova, atto 1/2020')['rows'], 'action'))->toBe(['update'])
        ->and(array_column(TerritorialRowsValidator::members($rows, livelliSintetici(), $existing, comuniSintetici())['rows'], 'action'))->toBe(['unchanged']);

    $existing[0]['source'] = 'Ente di prova, atto 1/2020';
    expect(array_column(TerritorialRowsValidator::members($rows, livelliSintetici(), $existing, comuniSintetici(), 'Ente di prova, atto 1/2020')['rows'], 'action'))->toBe(['unchanged']);
});

test('membri: rilanciare il file e idempotente, chiudere con valid_to e un update', function (): void {
    $existing = [['level_id' => 2, 'type' => 'ato', 'code' => 'A1', 'comune_code' => '001001', 'valid_from' => '2024-01-01', 'valid_to' => null]];

    $same = TerritorialRowsValidator::members(righeMembri('ato;A1;001001;2024-01-01;'), livelliSintetici(), $existing, comuniSintetici());
    $closed = TerritorialRowsValidator::members(righeMembri('ato;A1;001001;2024-01-01;2024-12-31'), livelliSintetici(), $existing, comuniSintetici());

    expect(array_column($same['rows'], 'action'))->toBe(['unchanged'])
        ->and(array_column($closed['rows'], 'action'))->toBe(['update'])
        ->and($closed['rejected'])->toBe([]);
});
