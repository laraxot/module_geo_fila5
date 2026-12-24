<?php

declare(strict_types=1);

namespace Modules\Geo\Tests\Unit\Models;

use Modules\Geo\Models\ComuneJson;
use Modules\Geo\Tests\UnitTestCase;

/*
 * `ComuneJson` deve leggere il catalogo nella forma che i suoi accessor pretendono
 * (module_quaeris_fila5#146, REQ-12).
 *
 * ## Cosa era rotto
 *
 * `GeoJsonModel` aveva il percorso scritto dentro: `resources/json/comuni.json`, il campione da 4
 * righe in cui `regione` e `provincia` sono stringhe (`"Sicilia"`, `"Palermo"`). Ma ogni accessor
 * di `ComuneJson` lavora su chiavi annidate — `pluck('regione.nome', 'regione.codice')`,
 * `where('provincia.codice', ...)` — che sono quelle di `comuni-istat.json`. Il risultato non era
 * un errore: era il vuoto. `LocationForm`, form Filament in produzione, apriva la tendina delle
 * regioni senza nessuna opzione, e con essa moriva tutta la cascata regione -> provincia -> comune
 * -> CAP.
 *
 * ## Perche' le asserzioni sono queste
 *
 * Non si conta il numero esatto di regioni: il catalogo e' un dato, e un test che fissa 20 fallisce
 * il giorno di una fusione invece di segnalare un difetto. Si asserisce quel che il difetto
 * negava — che la cascata non sia vuota e che le chiavi siano codici ISTAT, non nomi — e che il
 * campione da 4 righe non sia piu' quello che si legge.
 *
 * `UnitTestCase`: serve l'applicazione (il percorso passa dal container), non il database.
 */

uses(UnitTestCase::class);

beforeEach(function (): void {
    // Gli accessor mettono in cache per una settimana con chiavi proprie: senza questo, un test
    // leggerebbe il risultato calcolato da un altro, e su un catalogo che intanto e' cambiato.
    ComuneJson::clearCache(false);
});

test('il catalogo letto e quello completo, non il campione da quattro righe', function (): void {
    expect(ComuneJson::all()->count())->toBeGreaterThan(7000);
});

test('la cascata regione -> provincia -> comune -> CAP di LocationForm non e vuota', function (): void {
    $regioni = ComuneJson::allRegions();
    expect($regioni->isEmpty())->toBeFalse('La tendina delle regioni di LocationForm resta vuota.');

    /** @var string $codiceRegione */
    $codiceRegione = (string) $regioni->keys()->first();
    $province = ComuneJson::getProvincesByRegion($codiceRegione);
    expect($province->isEmpty())->toBeFalse("Nessuna provincia per la regione {$codiceRegione}.");

    /** @var string $codiceProvincia */
    $codiceProvincia = (string) $province->keys()->first();
    $comuni = ComuneJson::byProvince($codiceProvincia);
    expect($comuni->isEmpty())->toBeFalse("Nessun comune per la provincia {$codiceProvincia}.");

    $caps = $comuni->first()['cap'] ?? null;
    expect($caps)->toBeArray('Il CAP del catalogo completo e una lista, non una stringa.');
    expect($caps)->not->toBeEmpty();
});

test('le chiavi delle tendine sono codici e non nomi', function (): void {
    // Sul campione da 4 righe `pluck('regione.nome', 'regione.codice')` produceva chiavi numeriche
    // progressive, perche' la chiave richiesta non esisteva: e' il sintomo da cui si riconosce la
    // regressione.
    foreach (ComuneJson::allRegions()->keys() as $codice) {
        expect((string) $codice)->toMatch('/^\d{2}$/');
    }
});
