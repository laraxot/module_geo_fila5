<?php

declare(strict_types=1);

use Modules\Geo\Models\TerritorialLevel;
use Modules\Geo\Models\TerritorialLevelMember;
use Modules\Geo\Tests\UnitTestCase;

use function Safe\file_get_contents;
use function Safe\glob;

/*
 * laraxot/module_quaeris_fila5#142 e #145.
 *
 * Il 2026-12-15 `ResolvePerimeterAtDateAction` importava `Modules\Geo\Models\TerritorialLevel` e
 * `TerritorialLevelMember`, e nessuna delle due classi esisteva nel repository: `find Modules -iname
 * '*TerritorialLevel*'` non trovava niente. L'Action era l'unico file del progetto a nominarle, quindi
 * chiamarla era un errore fatale e il perimetro ATO alla data — REQ-11 e REQ-12 — non poteva
 * funzionare in nessun caso.
 *
 * I test esistenti non se ne accorgevano, e **non se ne accorgono tuttora**: anche nella loro forma
 * attuale `ResolvePerimeterAtDateActionTest` costruisce righe sintetiche come array e non istanzia mai
 * i model. Era quella la lacuna, e questo test copre solo quella: che le due classi si carichino e che
 * i loro `$fillable` combacino con le colonne che le migrazioni creano davvero.
 *
 * Quel che questo test **non** fa, perche' lo fanno gia' meglio altrove: la semantica degli intervalli
 * di validita' (estremi compresi, versioni consecutive che non si sovrappongono, `valid_to` prima di
 * `valid_from`) e' provata da `Unit/Support/ValidityPeriodTest`, e le regole d'importazione da
 * `Unit/Support/TerritorialRowsValidatorTest`. Ripeterle qui sarebbe una seconda fonte di verita'
 * sulla stessa regola.
 *
 * `UnitTestCase` e non `TestCase`: serve l'applicazione (per `base_path()` e per costruire i model),
 * **non** il database — la connessione `geo` non e' configurata per questo tenant, e qui non si legge
 * nessuna riga.
 */

uses(UnitTestCase::class);

/**
 * Il testo della migrazione che crea una tabella, cercata per nome invece che per data: la data nel
 * nome del file cambia quando la migrazione viene rinumerata, e un percorso scritto a mano renderebbe
 * verde questo test il giorno in cui non trova piu' niente.
 */
function territorialMigrationSource(string $table): string
{
    $matches = array_values(array_filter(
        glob(base_path('Modules/Geo/database/migrations/*_create_'.$table.'_table.php')),
        'is_string',
    ));

    expect($matches)->toHaveCount(1, sprintf(
        'Attese esattamente una migrazione per `%s`, trovate %d: due migrazioni che creano la stessa tabella si applicano due volte.',
        $table,
        count($matches),
    ));

    return file_get_contents($matches[0]);
}

test('i due model che ResolvePerimeterAtDateAction importa esistono davvero', function (): void {
    expect(class_exists(TerritorialLevel::class))->toBeTrue()
        ->and(class_exists(TerritorialLevelMember::class))->toBeTrue()
        ->and((new TerritorialLevel)->getTable())->toBe('territorial_levels')
        ->and((new TerritorialLevelMember)->getTable())->toBe('territorial_level_members');
});

test('ogni colonna che i model dichiarano scrivibile esiste nella migrazione', function (): void {
    // Rinominare una colonna da una parte sola rompe il perimetro a runtime e non altrove: un
    // `$fillable` che nomina una colonna inesistente non da' errore finche' qualcuno non salva.
    //
    // Le colonne mancanti si raccolgono e si asseriscono con `toBe`: `toContain()` prende piu'
    // **aghi**, non un messaggio, quindi un testo di spiegazione passato come secondo argomento
    // diventa un'altra stringa da cercare e il test fallisce per il motivo sbagliato.
    $mancanti = [];

    foreach ([
        [TerritorialLevel::class, (new TerritorialLevel)->getFillable(), territorialMigrationSource('territorial_levels')],
        [TerritorialLevelMember::class, (new TerritorialLevelMember)->getFillable(), territorialMigrationSource('territorial_level_members')],
    ] as [$classe, $colonne, $sorgente]) {
        foreach ($colonne as $column) {
            if (! str_contains($sorgente, "'".$column."'")) {
                $mancanti[] = class_basename($classe).'.'.$column;
            }
        }
    }

    expect($mancanti)->toBe([], 'In $fillable ma non nella migrazione: '.implode(', ', $mancanti));
});

test('il periodo di validita del livello e quello dell appartenenza si leggono separatamente', function (): void {
    // Un comune che esce da un ATO il 31/12 senza che il perimetro cambi versione: due validita'
    // distinte, ed e' il motivo per cui le date stanno su tutte e due le tabelle (#145). Qui si prova
    // che i **model** le espongono separatamente, non la semantica dell'intervallo.
    $level = new TerritorialLevel(['type' => 'ato', 'code' => 'A1', 'name' => 'Ambito Uno', 'valid_from' => '2024-01-01', 'valid_to' => null]);
    $member = new TerritorialLevelMember(['territorial_level_id' => 1, 'comune_code' => '028060', 'valid_from' => '2024-01-01', 'valid_to' => '2024-12-31']);

    expect($level->validity()->contains('2025-06-01'))->toBeTrue()
        ->and($member->validity()->contains('2025-06-01'))->toBeFalse()
        ->and($member->validity()->contains('2024-12-31'))->toBeTrue();
});
