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

test('un comune in due livelli dello stesso tipo alla stessa data e un errore, non una scelta silenziosa', function (): void {
    // Dati incoerenti gia in tabella (import aggirato, correzione retroattiva, riga manuale):
    // il validator di import li rifiuta, ma il lettore non deve contare il comune due volte
    // ne attribuirlo al primo livello che il database restituisce (chains() prende [0]).
    $rows = perimetroSintetico();
    $rows[] = ['level_id' => 5, 'type' => 'ato', 'code' => 'A2', 'name' => 'Ambito Due', 'level_from' => '2020-01-01', 'level_to' => null, 'comune_code' => '001002', 'member_from' => '2024-01-01', 'member_to' => null];

    expect(fn () => ResolvePerimeterAtDateAction::filterAtDate($rows, '2024-03-01'))
        ->toThrow(InvalidArgumentException::class, '001002');
});

test('due versioni sovrapposte dello stesso livello alla stessa data sono un errore', function (): void {
    $rows = perimetroSintetico();
    // La v1 di A1 non e stata chiusa: alla data valgono v1 e v2 insieme, nome e perimetro ambigui.
    $rows[0] = ['level_id' => 1, 'type' => 'ato', 'code' => 'A1', 'name' => 'Ambito Uno v1', 'level_from' => '2020-01-01', 'level_to' => null, 'comune_code' => '001001', 'member_from' => '2020-01-01', 'member_to' => null];

    expect(fn () => ResolvePerimeterAtDateAction::filterAtDate($rows, '2024-03-01'))
        ->toThrow(InvalidArgumentException::class, 'ato');
});

test('una appartenenza duplicata alla stessa data e un errore, anche nelle viste aggregate', function (): void {
    $rows = ResolvePerimeterAtDateAction::filterAtDate(perimetroSintetico(), '2024-03-01');
    $rows[] = $rows[0];

    expect(fn () => ResolvePerimeterAtDateAction::comuniByLevel($rows))
        ->toThrow(InvalidArgumentException::class)
        ->and(fn () => ResolvePerimeterAtDateAction::levelsByComune($rows))
        ->toThrow(InvalidArgumentException::class);
});

test('lo stesso comune in tipi diversi alla stessa data resta legittimo', function (): void {
    $rows = ResolvePerimeterAtDateAction::filterAtDate(perimetroSintetico(), '2024-03-01');
    $rows[] = ['level_id' => 9, 'type' => 'distretto', 'code' => 'D1', 'name' => 'Distretto Uno', 'level_from' => '2020-01-01', 'level_to' => null, 'comune_code' => '001001', 'member_from' => '2020-01-01', 'member_to' => null];

    $levels = ResolvePerimeterAtDateAction::levelsByComune($rows);

    expect(array_column($levels['001001'], 'type'))->toBe(['ato', 'distretto']);
});

/*
 * Terzo giro #145 (QA avversaria): righe gia' in tabella scritte fuori
 * dall'import (maiuscole, codice comune senza zero, versioni sovrapposte
 * con comuni disgiunti) non devono aggirare il fail-closed alla data.
 */

/** @return array{level_id: int, type: string, code: string, name: string, level_from: string, level_to: string|null, comune_code: string, member_from: string, member_to: string|null} */
function rigaPerimetro(int $levelId, string $type, string $code, string $comune): array
{
    return ['level_id' => $levelId, 'type' => $type, 'code' => $code, 'name' => $code, 'level_from' => '2020-01-01', 'level_to' => null, 'comune_code' => $comune, 'member_from' => '2020-01-01', 'member_to' => null];
}

test('un tipo scritto maiuscolo in tabella non aggira la partizione alla data', function (): void {
    $rows = [rigaPerimetro(1, 'ato', 'A1', '001001'), rigaPerimetro(3, 'ATO', 'A2', '001001')];

    expect(fn () => ResolvePerimeterAtDateAction::filterAtDate($rows, '2024-06-01'))
        ->toThrow(InvalidArgumentException::class, 'Perimetro ambiguo');
});

test('un codice comune senza lo zero iniziale e lo stesso comune, non un altro', function (): void {
    $rows = [rigaPerimetro(1, 'ato', 'A1', '001001'), rigaPerimetro(3, 'ato', 'A2', '1001')];

    expect(fn () => ResolvePerimeterAtDateAction::filterAtDate($rows, '2024-06-01'))
        ->toThrow(InvalidArgumentException::class, 'Perimetro ambiguo');
});

test('due versioni sovrapposte dello stesso livello sono un errore anche con comuni disgiunti', function (): void {
    // L'import rifiuta versioni sovrapposte dello stesso codice: alla data
    // non deve diventare unione silenziosa solo perche' i comuni differiscono.
    $rows = [rigaPerimetro(1, 'ato', 'A1', '001001'), rigaPerimetro(2, 'ato', 'A1', '001002')];

    expect(fn () => ResolvePerimeterAtDateAction::filterAtDate($rows, '2024-06-01'))
        ->toThrow(InvalidArgumentException::class, 'versioni sovrapposte');
    expect(fn () => ResolvePerimeterAtDateAction::comuniByLevel($rows))
        ->toThrow(InvalidArgumentException::class, 'versioni sovrapposte');
});

test('validita aperta (null) contro chiusura lo stesso giorno: il confine e incluso', function (): void {
    $chiusa = rigaPerimetro(1, 'ato', 'A1', '001001');
    $chiusa['member_to'] = '2024-06-01';
    $aperta = rigaPerimetro(3, 'ato', 'A2', '001001');
    $aperta['member_from'] = '2024-06-01';

    // Il 2024-06-01 il comune sta in entrambi: errore. Il giorno dopo, solo in A2.
    expect(fn () => ResolvePerimeterAtDateAction::filterAtDate([$chiusa, $aperta], '2024-06-01'))
        ->toThrow(InvalidArgumentException::class, 'Perimetro ambiguo');
    expect(ResolvePerimeterAtDateAction::filterAtDate([$chiusa, $aperta], '2024-06-02'))->toHaveCount(1);
});

test('versioni sovrapposte con codice in maiuscole diverse sono un errore, non due livelli', function (): void {
    $rows = [rigaPerimetro(1, 'ato', 'A1', '001001'), rigaPerimetro(2, 'ato', 'a1', '001002')];

    expect(fn () => ResolvePerimeterAtDateAction::comuniByLevel($rows))
        ->toThrow(InvalidArgumentException::class, 'versioni sovrapposte');
});

test('il comune senza zero iniziale esce canonico a sei cifre da livelli e appartenenze', function (): void {
    // Riga scritta a mano con comune 1001: aggregazione e comuni non
    // assegnati cercano 001001 nel catalogo. Se la chiave resta 1001 il
    // comune risulta insieme assegnato e non assegnato (#142).
    $rows = [rigaPerimetro(1, 'ato', 'A1', '1001')];

    expect(ResolvePerimeterAtDateAction::levelsByComune($rows))->toHaveKey('001001')
        ->and(ResolvePerimeterAtDateAction::comuniByLevel($rows)['ato|A1']['comuni'])->toBe(['001001'])
        ->and(ListUnassignedComuniAction::diff(
            [['codice' => '001001', 'nome' => 'Uno'], ['codice' => '001002', 'nome' => 'Due']],
            ['1001'],
        ))->toBe([['codice' => '001002', 'nome' => 'Due']]);
});

/* Quarto giro #81/#145: spazi attorno a tipo/codice/nome/comune in righe
 * scritte a mano sono la stessa identita', non un livello gemello che il
 * selettore offre e il filtro non trova. */

test('quarto giro: data non valida con perimetro vuoto e un errore, non un vuoto silenzioso', function (): void {
    expect(fn () => ResolvePerimeterAtDateAction::filterAtDate([], '2026-02-30'))
        ->toThrow(InvalidArgumentException::class)
        ->and(fn () => ResolvePerimeterAtDateAction::filterAtDate([], 'oggi'))
        ->toThrow(InvalidArgumentException::class);
});

test('quarto giro: tipo e codice con spazi sono la stessa identita nel resolver', function (): void {
    $rows = [rigaPerimetro(1, ' ato ', ' A1 ', ' 001001 '), rigaPerimetro(2, 'ATO', 'a1', '001002')];

    // Due versioni dello stesso livello: gli spazi non le sdoppiano.
    expect(fn () => ResolvePerimeterAtDateAction::filterAtDate($rows, '2024-06-01'))
        ->toThrow(InvalidArgumentException::class, 'versioni sovrapposte');

    $single = [rigaPerimetro(1, ' ato ', ' A1 ', ' 1001 ')];
    $single[0]['name'] = ' Ambito Uno ';
    $filtered = ResolvePerimeterAtDateAction::filterAtDate($single, '2024-06-01');

    expect($filtered[0]['type'])->toBe('ato')
        ->and($filtered[0]['code'])->toBe('A1')
        ->and($filtered[0]['name'])->toBe('Ambito Uno')
        ->and($filtered[0]['comune_code'])->toBe('001001')
        ->and(ResolvePerimeterAtDateAction::comuniByLevel($single))->toHaveKey('ato|A1')
        ->and(ResolvePerimeterAtDateAction::levelsByComune($single)['001001'][0])
        ->toBe(['type' => 'ato', 'code' => 'A1', 'name' => 'Ambito Uno']);
});

test('quarto giro: una riga valida alla data con codice o nome vuoto e un errore nominato', function (): void {
    $rows = [rigaPerimetro(1, 'ato', '  ', '001001')];
    expect(fn () => ResolvePerimeterAtDateAction::filterAtDate($rows, '2024-06-01'))
        ->toThrow(InvalidArgumentException::class, 'Perimetro non valido');

    $rows = [rigaPerimetro(1, 'ato', 'A1', '001001')];
    $rows[0]['name'] = ' ';
    expect(fn () => ResolvePerimeterAtDateAction::comuniByLevel($rows))
        ->toThrow(InvalidArgumentException::class, 'Perimetro non valido');
});

test('quarto giro: una versione chiusa incoerente non blocca il perimetro di oggi', function (): void {
    $rows = [rigaPerimetro(1, 'ato', 'A1', '001001'), rigaPerimetro(2, 'ato', 'A2', '001002')];
    $rows[0]['name'] = ' ';
    $rows[0]['level_to'] = '2020-12-31';
    $rows[0]['member_to'] = '2020-12-31';

    expect(ResolvePerimeterAtDateAction::filterAtDate($rows, '2024-06-01'))->toHaveCount(1);
});

test('quinto giro #142: non assegnati di un tipo riservato o invalido sono un errore, non tutti i comuni', function (): void {
    // `comune`/`provincia`/`regione` stanno nel catalogo ISTAT: chiedere i
    // non assegnati di quel tipo tornava TUTTI i comuni, un buco falso.
    // Il tipo si normalizza come ovunque (spazi e maiuscole).
    expect(ListUnassignedComuniAction::normalizeType(' ATO '))->toBe('ato');
    foreach (['comune', 'Provincia', 'regione', '', 'a', 'ato!', 'ato-1'] as $type) {
        expect(fn () => ListUnassignedComuniAction::normalizeType($type))
            ->toThrow(InvalidArgumentException::class);
    }
});

test('sesto giro #145: uno zero in piu davanti al comune e lo stesso comune', function (): void {
    // Una riga manuale `0001001` (sette cifre) non si canonizzava: il
    // resolver la teneva distinta da `001001`, l aggregazione cercava
    // `001001` e il comune risultava non assegnato pur essendo nel
    // perimetro; e due appartenenze sovrapposte nelle due forme non si
    // vedevano come ambiguita.
    $rows = [
        ['level_id' => 1, 'type' => 'ato', 'code' => 'A1', 'name' => 'Ambito Uno', 'level_from' => '2020-01-01', 'level_to' => null, 'comune_code' => '0001001', 'member_from' => '2020-01-01', 'member_to' => null],
    ];
    $levels = ResolvePerimeterAtDateAction::levelsByComune(ResolvePerimeterAtDateAction::filterAtDate($rows, '2024-03-01'));
    expect($levels)->toHaveKey('001001')
        ->and($levels)->not->toHaveKey('0001001');

    $rows[] = ['level_id' => 2, 'type' => 'ato', 'code' => 'A2', 'name' => 'Ambito Due', 'level_from' => '2020-01-01', 'level_to' => null, 'comune_code' => '001001', 'member_from' => '2020-01-01', 'member_to' => null];
    expect(fn (): array => ResolvePerimeterAtDateAction::filterAtDate($rows, '2024-03-01'))
        ->toThrow(InvalidArgumentException::class);
});

test('undicesimo giro #145: codice livello fullwidth o minuscolo non sdoppia il livello nel resolver', function (): void {
    // Stesso level_id, codice scritto in due forme che il validatore
    // dichiara la stessa identita: comuniByLevel li teneva due livelli
    // e i comuni si dividevano fra le due chiavi.
    $rows = [
        ['level_id' => 1, 'type' => 'ato', 'code' => "\u{FF21}1", 'name' => 'Ambito Uno', 'level_from' => '2020-01-01', 'level_to' => null, 'comune_code' => '001001', 'member_from' => '2020-01-01', 'member_to' => null],
        ['level_id' => 1, 'type' => 'ato', 'code' => 'a1', 'name' => 'Ambito Uno', 'level_from' => '2020-01-01', 'level_to' => null, 'comune_code' => '001002', 'member_from' => '2020-01-01', 'member_to' => null],
    ];

    $levels = ResolvePerimeterAtDateAction::comuniByLevel(ResolvePerimeterAtDateAction::filterAtDate($rows, '2024-03-01'));
    expect($levels)->toHaveCount(1)
        ->and($levels['ato|A1']['comuni'])->toBe(['001001', '001002']);
});

test('dodicesimo giro #145: comune fullwidth e tipo fullwidth non aggirano la partizione', function (): void {
    // Il validatore canonizza comune e tipo (NFKC), il resolver no:
    // comune in cifre fullwidth restava distinto da 001001 e un comune
    // in due livelli con tipo scritto fullwidth/ascii non era ambiguo.
    $fullwidthComune = "\u{FF10}\u{FF10}\u{FF11}\u{FF10}\u{FF10}\u{FF11}";
    $rows = [
        ['level_id' => 1, 'type' => 'ato', 'code' => 'A1', 'name' => 'Ambito Uno', 'level_from' => '2020-01-01', 'level_to' => null, 'comune_code' => $fullwidthComune, 'member_from' => '2020-01-01', 'member_to' => null],
    ];
    $levels = ResolvePerimeterAtDateAction::levelsByComune(ResolvePerimeterAtDateAction::filterAtDate($rows, '2024-03-01'));
    expect($levels)->toHaveKey('001001')
        ->and($levels)->not->toHaveKey($fullwidthComune);

    $rows[] = ['level_id' => 2, 'type' => "\u{FF41}\u{FF54}\u{FF4F}", 'code' => 'A2', 'name' => 'Ambito Due', 'level_from' => '2020-01-01', 'level_to' => null, 'comune_code' => '001001', 'member_from' => '2020-01-01', 'member_to' => null];
    expect(fn (): array => ResolvePerimeterAtDateAction::filterAtDate($rows, '2024-03-01'))
        ->toThrow(InvalidArgumentException::class);

    expect(ListUnassignedComuniAction::normalizeType("\u{FF41}\u{FF54}\u{FF4F}"))->toBe('ato');
});

test('tredicesimo giro #145: date fullwidth e valid_to di soli spazi Unicode valgono come nel validatore', function (): void {
    // Il validatore perimetri canonizza le date (cifre fullwidth e
    // bordi NBSP sono la stessa data Y-m-d, valid_to vuoto e aperto),
    // il resolver faceva solo trim ASCII: una riga manuale cosi
    // scritta esplodeva come data non valida invece di valere alla
    // data, e il report storico si fermava.
    $rows = [
        ['level_id' => 1, 'type' => 'ato', 'code' => 'A1', 'name' => "Ambito\u{00A0}Uno", 'level_from' => "\u{FF12}\u{FF10}\u{FF12}\u{FF10}-01-01", 'level_to' => "\u{00A0}", 'comune_code' => '001001', 'member_from' => "\u{00A0}2020-01-01\u{2003}", 'member_to' => null],
    ];

    $levels = ResolvePerimeterAtDateAction::comuniByLevel(ResolvePerimeterAtDateAction::filterAtDate($rows, '2024-03-01'));
    expect($levels)->toHaveKey('ato|A1')
        ->and($levels['ato|A1']['name'])->toBe('Ambito Uno')
        ->and($levels['ato|A1']['comuni'])->toBe(['001001']);
});

test('quindicesimo giro #145: una validita invertita non vale a nessuna data e non blocca il report', function (): void {
    // Solo cio che vale alla data deve essere coerente (quarto giro):
    // una versione manuale con valid_to prima di valid_from non vale
    // a nessuna data, ma ValidityPeriod la rifiutava in costruzione
    // prima del filtro e bloccava anche il report di una data in cui
    // quella riga non conta. Stesso per un appartenenza invertita.
    $rows = [
        ['level_id' => 1, 'type' => 'ato', 'code' => 'A1', 'name' => 'Ambito Uno', 'level_from' => '2020-01-01', 'level_to' => null, 'comune_code' => '001001', 'member_from' => '2020-01-01', 'member_to' => null],
        ['level_id' => 2, 'type' => 'ato', 'code' => 'A2', 'name' => 'Ambito Invertito', 'level_from' => '2026-01-01', 'level_to' => '2025-12-31', 'comune_code' => '001001', 'member_from' => '2020-01-01', 'member_to' => null],
        ['level_id' => 3, 'type' => 'ato', 'code' => 'A3', 'name' => 'Ambito Membro Invertito', 'level_from' => '2020-01-01', 'level_to' => null, 'comune_code' => '001001', 'member_from' => '2026-01-01', 'member_to' => '2025-12-31'],
    ];

    $valid = ResolvePerimeterAtDateAction::filterAtDate($rows, '2024-03-01');

    expect($valid)->toHaveCount(1)
        ->and($valid[0]['code'])->toBe('A1');
});
