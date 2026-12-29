<?php

declare(strict_types=1);

namespace Modules\Geo\Tests\Unit\Actions;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Http;
use Modules\Geo\Actions\GetComuneByCapAction;
use Modules\Geo\Datas\ComuneByCapResult;
use Modules\Geo\Enums\ComuneByCapOutcomeEnum;
use Modules\Geo\Enums\ComuneByCapRuleEnum;
use Modules\Geo\Models\Comune;
use Modules\Geo\Tests\TestCase;
use PHPUnit\Framework\Assert;

use function Safe\json_encode;

/*
 * Fixture temporanea come ComuneModelTest: il catalogo Sushi va su un JSON
 * dedicato, mai su quello versionato. Milano e Sesto San Giovanni condividono
 * il CAP 20100: e' il caso ambiguo che la classificazione deve dichiarare,
 * mai risolvere col primo risultato (module_quaeris_fila5#144).
 */

/**
 * @return list<array<string, mixed>>
 */
function comuneByCapActionFixtures(): array
{
    $now = now()->toIso8601String();

    $base = [
        'regione' => ['codice' => '03', 'nome' => 'Lombardia'],
        'provincia' => ['codice' => '015', 'nome' => 'Milano'],
        'created_at' => $now,
        'updated_at' => $now,
    ];

    return [
        $base + ['id' => 1, 'codice' => '015146', 'nome' => 'Milano', 'cap' => ['20100']],
        $base + ['id' => 2, 'codice' => '015185', 'nome' => 'Sesto San Giovanni', 'cap' => ['20100']],
        $base + ['id' => 3, 'codice' => '015032', 'nome' => 'Bresso', 'cap' => ['20091']],
        // CAP concatenati in un solo valore: la sequenza a cavallo (09120)
        // non deve risultare una corrispondenza (#144, confronto esatto).
        $base + ['id' => 4, 'codice' => '015999', 'nome' => 'Concatenato', 'cap' => ['2009120100']],
        // Omonimo di Bresso con altro CAP: il solo nome e' ambiguo (#144).
        $base + ['id' => 5, 'codice' => '015998', 'nome' => 'Bresso', 'cap' => ['20092']],
        // Codice catalogo malformato: un CAP univoco non deve assegnarlo come ISTAT.
        $base + ['id' => 6, 'codice' => 'ABC1234', 'nome' => 'Malformato', 'cap' => ['20093']],
        // CAP a frammenti: "2 0094" non contiene il CAP 02094 ne' 00002.
        $base + ['id' => 7, 'codice' => '015997', 'nome' => 'Frammentato', 'cap' => ['2 0094']],
    ];
}

function comuneByCapActionFixturePath(): string
{
    return storage_path('framework/testing/geo/comuni-cap-action-test.json');
}

uses(TestCase::class);

beforeEach(function (): void {
    File::ensureDirectoryExists(\dirname(comuneByCapActionFixturePath()));
    File::put(comuneByCapActionFixturePath(), json_encode(comuneByCapActionFixtures(), JSON_PRETTY_PRINT));
    config(['geo.config.comuni_json_path' => comuneByCapActionFixturePath()]);
    // Sushi crea la tabella in memoria al boot del modello: forza un nuovo boot sul fixture.
    Model::clearBootedModels();
});

afterEach(function (): void {
    File::delete(comuneByCapActionFixturePath());
    config(['geo.config.comuni_json_path' => null]);
    Model::clearBootedModels();
});

it('classifies a unique CAP to its ISTAT code', function (): void {
    $result = (new GetComuneByCapAction)->classify('20091');

    Assert::assertTrue($result->isUnique());
    Assert::assertSame(ComuneByCapOutcomeEnum::UNIQUE, $result->outcome);
    Assert::assertSame('20091', $result->cap);
    Assert::assertSame('015032', $result->istatCode);
    Assert::assertSame([['codice' => '015032', 'nome' => 'Bresso']], $result->candidates);
    Assert::assertSame(ComuneByCapRuleEnum::CAP, $result->rule);
    Assert::assertSame(ComuneByCapResult::SOURCE_COMUNE_CATALOG, $result->source);
});

it('marks a CAP shared by several comuni as ambiguous, without assigning a code', function (): void {
    $result = (new GetComuneByCapAction)->classify('20100');

    Assert::assertTrue($result->isAmbiguous());
    Assert::assertSame(ComuneByCapOutcomeEnum::AMBIGUOUS, $result->outcome);
    Assert::assertNull($result->istatCode);
    // Entrambi i candidati, ordinati per nome: la risoluzione manuale parte da qui.
    Assert::assertSame(['015146', '015185'], array_column($result->candidates, 'codice'));
});

it('marks an unknown CAP as not_found', function (): void {
    $result = (new GetComuneByCapAction)->classify('99999');

    Assert::assertTrue($result->isNotFound());
    Assert::assertNull($result->istatCode);
    Assert::assertSame([], $result->candidates);
});

it('marks an invalid CAP as not_found with an empty normalized cap', function (): void {
    $action = new GetComuneByCapAction;

    foreach (['', 'abc', '201'] as $cap) {
        $result = $action->classify($cap);

        Assert::assertTrue($result->isNotFound());
        Assert::assertSame('', $result->cap);
        Assert::assertNull($result->istatCode);
    }
});

it('normalizes noisy CAP input before classifying', function (): void {
    $result = (new GetComuneByCapAction)->classify(' IT-20091 ');

    Assert::assertTrue($result->isUnique());
    Assert::assertSame('20091', $result->cap);
    Assert::assertSame('015032', $result->istatCode);
});

it('matches a CAP exactly, never a sequence spanning concatenated CAPs', function (): void {
    $result = (new GetComuneByCapAction)->classify('09120');

    Assert::assertTrue($result->isNotFound());
    Assert::assertSame([], $result->candidates);
});

it('does not call any external service', function (): void {
    Http::preventStrayRequests();

    (new GetComuneByCapAction)->classify('20091');

    Http::assertNothingSent();
});

it('keeps uniqueIstatCode behaviour: code only for a unique CAP', function (): void {
    $action = new GetComuneByCapAction;

    Assert::assertSame('015032', $action->uniqueIstatCode('20091'));
    Assert::assertNull($action->uniqueIstatCode('20100'));
    Assert::assertNull($action->uniqueIstatCode('99999'));
});

/*
 * Stesso contratto sul catalogo versionato: comuni_json_path null →
 * GetItalianMunicipalitiesPathAction punta a resources/json/comuni-istat.json.
 * CAP noti presi dal file (non inventati); ambiguo senza codice assegnato.
 */
describe('bundled comuni-istat catalog', function (): void {
    beforeEach(function (): void {
        config(['geo.config.comuni_json_path' => null]);
        Model::clearBootedModels();
    });

    it('maps a known CAP to its bundled comune, invents nothing for unknown, and leaves ambiguous without a code', function (): void {
        $action = new GetComuneByCapAction;

        $unique = $action->classify('20091');
        Assert::assertTrue($unique->isUnique());
        Assert::assertSame('015032', $unique->istatCode);
        Assert::assertSame('Bresso', $unique->candidates[0]['nome'] ?? null);

        $unknown = $action->classify('99999');
        Assert::assertTrue($unknown->isNotFound());
        Assert::assertNull($unknown->istatCode);
        Assert::assertSame([], $unknown->candidates);

        $ambiguous = $action->classify('26834');
        Assert::assertTrue($ambiguous->isAmbiguous());
        Assert::assertNull($ambiguous->istatCode);
        Assert::assertSame(['098001', '098024'], array_column($ambiguous->candidates, 'codice'));
    });
});

it('restringe un CAP ambiguo col nome del comune dichiarato', function (): void {
    $result = (new GetComuneByCapAction)->classify('20100', 'sesto san giovanni');

    Assert::assertTrue($result->isUnique());
    Assert::assertSame('015185', $result->istatCode);
    Assert::assertSame(ComuneByCapRuleEnum::CAP_COMUNE, $result->rule);
    // I candidati restano nell'esito: la scelta e' tracciata, non nascosta.
    Assert::assertSame(['015146', '015185'], array_column($result->candidates, 'codice'));
});

it('un nome che non e fra i candidati non restringe un CAP ambiguo', function (): void {
    $result = (new GetComuneByCapAction)->classify('20100', 'Bresso');

    Assert::assertTrue($result->isAmbiguous());
    Assert::assertNull($result->istatCode);
});

it('ricava il comune da un indirizzo testuale con CAP e nome candidato', function (): void {
    $result = (new GetComuneByCapAction)->classifyAddress('Via Roma 1, 20100 Sesto San Giovanni (MI)');

    Assert::assertTrue($result->isUnique());
    Assert::assertSame('015185', $result->istatCode);
    Assert::assertSame('20100', $result->cap);
    Assert::assertSame(ComuneByCapRuleEnum::CAP_INDIRIZZO, $result->rule);
});

it('un indirizzo col solo CAP ambiguo resta ambiguo, senza nome candidato', function (): void {
    $result = (new GetComuneByCapAction)->classifyAddress('Via Roma 1, 20100');

    Assert::assertTrue($result->isAmbiguous());
    Assert::assertNull($result->istatCode);
});

it('un indirizzo senza CAP non viene geocodificato ne indovinato dal nome di una via', function (): void {
    $result = (new GetComuneByCapAction)->classifyAddress('Via Milano 1, Sesto San Giovanni');

    Assert::assertTrue($result->isNotFound());
    Assert::assertNull($result->istatCode);
    Assert::assertSame([], $result->candidates);
});

it('un indirizzo con due CAP distinti e ambiguo e non assegna niente', function (): void {
    $result = (new GetComuneByCapAction)->classifyAddress('Sede 20091 Bresso, magazzino 20100 Milano');

    Assert::assertTrue($result->isAmbiguous());
    Assert::assertNull($result->istatCode);
});

it('il nome dichiarato assegna solo se esatto e univoco nel catalogo', function (): void {
    $action = new GetComuneByCapAction;

    $unique = $action->classifyByComuneName('  MILANO ');
    Assert::assertTrue($unique->isUnique());
    Assert::assertSame('015146', $unique->istatCode);
    Assert::assertSame(ComuneByCapRuleEnum::COMUNE_NOME, $unique->rule);

    $ambiguous = $action->classifyByComuneName('Bresso');
    Assert::assertTrue($ambiguous->isAmbiguous());
    Assert::assertNull($ambiguous->istatCode);

    $unknown = $action->classifyByComuneName('Comune Che Non Esiste');
    Assert::assertTrue($unknown->isNotFound());
    Assert::assertNull($unknown->istatCode);
});

it('un campo CAP con cifre di troppo o due CAP non assegna un comune a caso (terzo giro #144)', function (): void {
    $action = new GetComuneByCapAction;

    foreach (['200911', '020091', '1220091'] as $cap) {
        $result = $action->classify($cap);
        Assert::assertTrue($result->isNotFound(), $cap);
        Assert::assertSame('', $result->cap, $cap);
        Assert::assertNull($result->istatCode, $cap);
        Assert::assertNull($action->uniqueIstatCode($cap), $cap);
    }

    foreach (['20091/20100', '20091 99999', 'CAP 20091, sede 20100'] as $cap) {
        $result = $action->classify($cap);
        Assert::assertTrue($result->isAmbiguous(), $cap);
        Assert::assertNull($result->istatCode, $cap);
    }

    // Un solo token isolato resta valido anche con rumore testuale intorno.
    foreach (['20091 Bresso', 'CAP 20091 (MI)', 'Via Roma 12, 20091'] as $cap) {
        $result = $action->classify($cap);
        Assert::assertTrue($result->isUnique(), $cap);
        Assert::assertSame('015032', $result->istatCode, $cap);
    }
});

/*
 * Quarto giro #144, QA avversaria: conflitti fra dati dichiarati, nome di via
 * scambiato per localita', catalogo duplicato/malformato, findByCap a LIKE.
 * Solo fixture sintetica, nessun dato reale.
 */

it('una via intitolata a un comune candidato non disambigua il CAP', function (): void {
    // "Via Milano" e' il nome della via, non la localita': la localita' sta
    // dopo il CAP. Prima assegnava Milano con provenienza indirizzo.
    $result = (new GetComuneByCapAction)->classifyAddress('Via Milano 1, 20100');

    Assert::assertTrue($result->isAmbiguous());
    Assert::assertNull($result->istatCode);
});

it('CAP univoco e nome dichiarato di un altro comune sono un conflitto, non una scelta', function (): void {
    $result = (new GetComuneByCapAction)->classify('20091', 'Milano');

    Assert::assertTrue($result->isAmbiguous());
    Assert::assertNull($result->istatCode);
});

it('CAP univoco e indirizzo con un altro CAP sono un conflitto', function (): void {
    $result = (new GetComuneByCapAction)->classify('20091', null, 'Via Roma 1, 20100 Milano');

    Assert::assertTrue($result->isAmbiguous());
    Assert::assertNull($result->istatCode);
});

it('il nome dichiarato con sigla provincia tra parentesi resta lo stesso comune', function (): void {
    $action = new GetComuneByCapAction;

    $byName = $action->classifyByComuneName('Milano (MI)');
    Assert::assertTrue($byName->isUnique());
    Assert::assertSame('015146', $byName->istatCode);

    $byCap = $action->classify('20100', 'Sesto San Giovanni (MI)');
    Assert::assertTrue($byCap->isUnique());
    Assert::assertSame('015185', $byCap->istatCode);
    Assert::assertSame(ComuneByCapRuleEnum::CAP_COMUNE, $byCap->rule);
});

it('findByCap e esatto: frammenti e wildcard LIKE non trovano comuni', function (): void {
    Assert::assertCount(2, Comune::findByCap('20100'));
    Assert::assertCount(0, Comune::findByCap('0091'));
    Assert::assertCount(0, Comune::findByCap('%'));
    Assert::assertCount(0, Comune::findByCap('2010_'));
    Assert::assertCount(0, Comune::findByCap('201000'));
});

it('una riga duplicata nel catalogo non assegna da CAP (sesto giro #138)', function (): void {
    // Quarto giro tollerava il duplicato esatto; il quinto lo ha escluso da
    // copertura/gerarchia/codice gestore, quindi assegnarlo da CAP creava un
    // codice che il report dichiarava invalid. Coerenza: non assegna finche'
    // il catalogo non e' ripulito.
    $fixtures = comuneByCapActionFixtures();
    $fixtures[] = $fixtures[2] + [];
    $fixtures[array_key_last($fixtures)]['id'] = 8;
    File::put(comuneByCapActionFixturePath(), json_encode($fixtures, JSON_PRETTY_PRINT));
    Model::clearBootedModels();

    $result = (new GetComuneByCapAction)->classify('20091');

    Assert::assertFalse($result->isUnique());
    Assert::assertNull($result->istatCode);
    Assert::assertCount(0, $result->candidates);
});

it('un comune di catalogo senza codice ISTAT numerico non esce come unique senza codice', function (): void {
    $fixtures = comuneByCapActionFixtures();
    $base = $fixtures[0];
    $fixtures[] = array_merge($base, ['id' => 8, 'codice' => 'ABC', 'nome' => 'Finto', 'cap' => ['20093']]);
    File::put(comuneByCapActionFixturePath(), json_encode($fixtures, JSON_PRETTY_PRINT));
    Model::clearBootedModels();

    $result = (new GetComuneByCapAction)->classify('20093');

    Assert::assertFalse($result->isUnique());
    Assert::assertNull($result->istatCode);
});

it('un indirizzo con CAP univoco e localita di un altro comune e un conflitto', function (): void {
    $result = (new GetComuneByCapAction)->classifyAddress('Via Roma 1, 20091 Milano');

    Assert::assertTrue($result->isAmbiguous());
    Assert::assertNull($result->istatCode);
});

it('un codice catalogo malformato o un CAP a frammenti non assegna nessun comune', function (): void {
    $action = new GetComuneByCapAction;

    $malformed = $action->classify('20093');
    Assert::assertTrue($malformed->isNotFound());
    Assert::assertNull($malformed->istatCode);
    Assert::assertNull($action->uniqueIstatCode('20093'));

    foreach (['02094', '00002'] as $cap) {
        $result = $action->classify($cap);
        Assert::assertTrue($result->isNotFound(), $cap);
        Assert::assertNull($result->istatCode, $cap);
    }
});

it('CAP univoco e nome dichiarato ambiguo di altri comuni e un conflitto (quinto giro #144)', function (): void {
    // "Bresso" nel fixture e' ambiguo (due comuni, CAP 20091 e 20092).
    // Dichiarato insieme a un CAP univoco di un terzo comune, e' un
    // conflitto: il nome e' un comune vero (anzi due), nessuno dei due
    // e' quello del CAP, assegnare il CAP in silenzio dichiara una
    // copertura che i dati dichiarati contraddicono.
    $fixtures = comuneByCapActionFixtures();
    $fixtures[] = array_merge($fixtures[0], ['id' => 8, 'codice' => '015097', 'nome' => 'Cusano Milanino', 'cap' => ['20094']]);
    File::put(comuneByCapActionFixturePath(), json_encode($fixtures, JSON_PRETTY_PRINT));
    Model::clearBootedModels();

    $result = (new GetComuneByCapAction)->classify('20094', 'Bresso');

    Assert::assertTrue($result->isAmbiguous());
    Assert::assertNull($result->istatCode);
});

it('indirizzo con CAP e nome dichiarato di un altro comune e un conflitto (quinto giro #144)', function (): void {
    $action = new GetComuneByCapAction;

    // Indirizzo risolve Bresso (20091 univoco), nome dichiarato Milano:
    // due dati dichiarati in conflitto, mai scegliere l'indirizzo in silenzio.
    $result = $action->classifyAddress('Via Roma 1, 20091 Bresso', 'Milano');
    Assert::assertTrue($result->isAmbiguous());
    Assert::assertNull($result->istatCode);

    // Nome coerente con l'indirizzo: assegna come prima.
    $ok = $action->classifyAddress('Via Roma 1, 20091 Bresso', 'Bresso');
    Assert::assertTrue($ok->isUnique());
    Assert::assertSame('015032', $ok->istatCode);
});

it('un CAP con frammento numerico attaccato non assegna nessun comune (quinto giro #138)', function (): void {
    $action = new GetComuneByCapAction;

    foreach (['20091.5', '20091/5', '20091-1', '20091,5', '12.20091', '12/20091', '12-20091'] as $cap) {
        $result = $action->classify($cap);
        Assert::assertTrue($result->isNotFound(), $cap);
        Assert::assertNull($result->istatCode, $cap);
        Assert::assertNull($action->uniqueIstatCode($cap), $cap);
    }

    foreach (['Via Roma 12,20091', '20091, Bresso', '20091. Bresso'] as $cap) {
        $result = $action->classify($cap);
        Assert::assertTrue($result->isUnique(), $cap);
        Assert::assertSame('015032', $result->istatCode, $cap);
    }
});

it('un nome comune fullwidth non aggira il conflitto col CAP (quinto giro #138)', function (): void {
    $action = new GetComuneByCapAction;
    $milanoFullwidth = "\u{FF2D}\u{FF49}\u{FF4C}\u{FF41}\u{FF4E}\u{FF4F}";

    $byName = $action->classifyByComuneName($milanoFullwidth);
    Assert::assertTrue($byName->isUnique());
    Assert::assertSame('015146', $byName->istatCode);

    $conflict = $action->classify('20091', $milanoFullwidth);
    Assert::assertTrue($conflict->isAmbiguous());
    Assert::assertNull($conflict->istatCode);
});

it('un codice duplicato o corto nel catalogo non assegna da CAP ne da nome (sesto giro #138)', function (): void {
    // Stessa coerenza del quinto giro (copertura, gerarchia, codice gestore):
    // la strada CAP/nome era rimasta fuori e assegnava 015032, che poi la
    // copertura dichiarava invalid e la gerarchia non assegnato.
    $fixtures = comuneByCapActionFixtures();
    $fixtures[] = array_merge($fixtures[2], ['id' => 8, 'nome' => 'Altro']);
    $fixtures[] = array_merge($fixtures[2], ['id' => 9, 'codice' => '15032', 'nome' => 'Corto', 'cap' => ['20095']]);
    File::put(comuneByCapActionFixturePath(), json_encode($fixtures, JSON_PRETTY_PRINT));
    Model::clearBootedModels();

    $action = new GetComuneByCapAction;

    $byCap = $action->classify('20091');
    Assert::assertFalse($byCap->isUnique());
    Assert::assertNull($byCap->istatCode);
    Assert::assertNull($action->uniqueIstatCode('20091'));

    $short = $action->classify('20095');
    Assert::assertTrue($short->isNotFound());
    Assert::assertNull($short->istatCode);

    $byName = $action->classifyByComuneName('Corto');
    Assert::assertTrue($byName->isNotFound());
    Assert::assertNull($byName->istatCode);
});

it('un CAP fullwidth in indirizzo e campo CAP assegna come quello ASCII (sesto giro #138)', function (): void {
    $action = new GetComuneByCapAction;
    $capFullwidth = "\u{FF12}\u{FF10}\u{FF10}\u{FF19}\u{FF11}";

    $byAddress = $action->classifyAddress('Via Roma 1, '.$capFullwidth.' Bresso');
    Assert::assertTrue($byAddress->isUnique());
    Assert::assertSame('015032', $byAddress->istatCode);

    $byField = $action->classify($capFullwidth);
    Assert::assertTrue($byField->isUnique());
    Assert::assertSame('20091', $byField->cap);
    Assert::assertSame('015032', $byField->istatCode);
});

it('localita con coda Italia o sigla e Italia non aggira il conflitto (sesto giro #144)', function (): void {
    $action = new GetComuneByCapAction;

    // CAP univoco Bresso (20091), localita' dichiarata Milano con le code
    // normali di un indirizzo completo: prima il nome con coda non
    // corrispondeva a nessun comune del catalogo, veniva tollerato come
    // refuso e il CAP assegnava in silenzio.
    foreach (['Via Roma 1, 20091 Milano, Italia', 'Via Roma 1, 20091 Milano MI Italia', 'Via Roma 1, 20091 Milano (MI), Italia'] as $indirizzo) {
        $result = $action->classifyAddress($indirizzo);
        Assert::assertTrue($result->isAmbiguous(), $indirizzo);
        Assert::assertNull($result->istatCode, $indirizzo);
    }

    // Stessa coda nel nome dichiarato separato.
    $byName = $action->classify('20091', 'Milano, Italia');
    Assert::assertTrue($byName->isAmbiguous());
    Assert::assertNull($byName->istatCode);

    // E la coda coerente assegna come prima.
    $ok = $action->classifyAddress('Via Roma 1, 20091 Bresso MI, Italia');
    Assert::assertTrue($ok->isUnique());
    Assert::assertSame('015032', $ok->istatCode);
});

it('nome che restringe e localita altro candidato sono un conflitto (sesto giro #144)', function (): void {
    $action = new GetComuneByCapAction;

    // CAP 20100 condiviso Milano/Sesto: il nome dichiarato restringe a
    // Milano, ma la localita' nell'indirizzo dice Sesto San Giovanni.
    // Prima il controllo localita' guardava l'intersezione con TUTTI i
    // candidati del CAP (Sesto c'e'), non col comune scelto: assegnava
    // Milano in silenzio contraddicendo l'indirizzo.
    $result = $action->classify('20100', 'Milano', 'Via Roma 1, 20100 Sesto San Giovanni');
    Assert::assertTrue($result->isAmbiguous());
    Assert::assertNull($result->istatCode);

    $byAddress = $action->classifyAddress('Via Roma 1, 20100 Sesto San Giovanni', 'Milano');
    Assert::assertTrue($byAddress->isAmbiguous());
    Assert::assertNull($byAddress->istatCode);

    // Nome e localita' coerenti sullo stesso candidato: assegna.
    $ok = $action->classify('20100', 'Milano', 'Via Roma 1, 20100 Milano');
    Assert::assertTrue($ok->isUnique());
    Assert::assertSame('015146', $ok->istatCode);
});

it('localita prima del CAP non aggira il conflitto (sesto giro #144)', function (): void {
    $action = new GetComuneByCapAction;

    // Formato "citta', CAP" senza localita' dopo il CAP: prima il segmento
    // localita' era vuoto e il CAP univoco di Bresso assegnava ignorando
    // il Milano dichiarato subito prima.
    $result = $action->classifyAddress('Via Roma 1, Milano, 20091');
    Assert::assertTrue($result->isAmbiguous());
    Assert::assertNull($result->istatCode);

    $ok = $action->classifyAddress('Via Roma 1, Bresso, 20091');
    Assert::assertTrue($ok->isUnique());
    Assert::assertSame('015032', $ok->istatCode);

    // Una via intitolata a un comune resta una via, non una localita'.
    $via = $action->classifyAddress('Via Milano 1, 20091');
    Assert::assertTrue($via->isUnique());
    Assert::assertSame('015032', $via->istatCode);
});

/*
 * Sesto giro (#138): un nome con omoglifi cirillici e' lo stesso comune
 * per chi legge e non deve aggirare il conflitto col CAP; cinque cifre
 * attaccate a lettere o a un altro frammento numerico con separatori
 * nuovi (+, #, @) sono un identificativo, non un CAP isolato.
 */

it('folds Cyrillic and Greek homoglyphs in comune names (sesto giro #138)', function (): void {
    $action = new GetComuneByCapAction;

    // Milano con la a cirillica, Bresso con la o greca.
    $named = $action->classifyByComuneName("Mil\u{0430}no");
    Assert::assertTrue($named->isUnique());
    Assert::assertSame('015146', $named->istatCode);

    $conflict = $action->classify('20091', "Mil\u{0430}no");
    Assert::assertTrue($conflict->isAmbiguous());
    Assert::assertNull($conflict->istatCode);

    $zeroWidth = $action->classify('20091', "Mil\u{200B}ano");
    Assert::assertTrue($zeroWidth->isAmbiguous());
    Assert::assertNull($zeroWidth->istatCode);

    $greek = $action->classifyByComuneName("Bress\u{03BF}");
    Assert::assertTrue($greek->isAmbiguous());
    Assert::assertSame(['015032', '015998'], array_column($greek->candidates, 'codice'));
});

it('does not assign a CAP glued to letters or numeric fragments (sesto giro #138)', function (): void {
    $action = new GetComuneByCapAction;

    foreach (['ABC20091XYZ', '20091MI', '20091+1', '1+20091', '20091#1', '20091@1'] as $cap) {
        $result = $action->classify($cap);
        Assert::assertTrue($result->isNotFound(), $cap);
        Assert::assertNull($result->istatCode, $cap);
    }

    $address = $action->classifyAddress('Via Roma 1, codice ABC20091XYZ');
    Assert::assertNull($address->istatCode);

    $valid = $action->classifyAddress('Via Roma 1, 20091 Bresso');
    Assert::assertTrue($valid->isUnique());
    Assert::assertSame('015032', $valid->istatCode);
});

it('prefisso Comune di e code regione o Italy non aggirano il conflitto (undicesimo giro #144)', function (): void {
    $action = new GetComuneByCapAction;
    foreach (['Comune di Milano', 'Città di Milano', 'Milano, Lombardia', 'Milano, Lombardia, Italia', 'Milano, Italy'] as $nome) {
        $result = $action->classify('20091', $nome);
        Assert::assertTrue($result->isAmbiguous(), $nome);
        Assert::assertNull($result->istatCode, $nome);
    }
    $byAddress = $action->classifyAddress('Via Roma 1, 20091 Comune di Milano');
    Assert::assertTrue($byAddress->isAmbiguous());
    Assert::assertNull($byAddress->istatCode);
    $ok = $action->classify('20091', 'Comune di Bresso');
    Assert::assertTrue($ok->isUnique());
    Assert::assertSame('015032', $ok->istatCode);
});

it('invisibili bidi nel nome e zero-width nel CAP non aggirano la classificazione (undicesimo giro #144)', function (): void {
    $action = new GetComuneByCapAction;
    $conflict = $action->classify('20091', "Mil\u{2066}ano");
    Assert::assertTrue($conflict->isAmbiguous());
    Assert::assertNull($conflict->istatCode);
    $byCap = $action->classify("20\u{200B}091");
    Assert::assertTrue($byCap->isUnique());
    Assert::assertSame('015032', $byCap->istatCode);
});

it('frammento numerico con separatori simmetrici non assegna il comune (dodicesimo giro #144)', function (): void {
    $action = new GetComuneByCapAction;
    foreach (['1;20091', '1\\20091', '1*20091', '20091*1', '1&20091', '20091&1', '1%20091', '20091%1'] as $cap) {
        $result = $action->classify($cap);
        Assert::assertNull($result->istatCode, $cap);
        Assert::assertFalse($result->isUnique(), $cap);
    }
    $ok = $action->classify('Via Roma 1; 20091 Bresso');
    Assert::assertTrue($ok->isUnique());
    Assert::assertSame('015032', $ok->istatCode);
});

it('code provincia e regioni bilingui non aggirano il conflitto (dodicesimo giro #144)', function (): void {
    $action = new GetComuneByCapAction;
    foreach (['Milano, provincia di Milano', 'Milano (Provincia di Milano)', 'Milano, Citta metropolitana di Milano', 'Milano, Trentino-Alto Adige/Südtirol'] as $nome) {
        $result = $action->classify('20091', $nome);
        Assert::assertTrue($result->isAmbiguous(), $nome);
        Assert::assertNull($result->istatCode, $nome);
    }
});

it('frammento numerico con parentesi, virgolette o separatori unicode non assegna (tredicesimo giro #144)', function (): void {
    $action = new GetComuneByCapAction;
    foreach (['1)20091', '20091(1', '(1)20091', '1"20091', '20091"1', "1\u{00B7}20091", "20091\u{2013}1", "1\u{2022}20091"] as $cap) {
        $result = $action->classify($cap);
        Assert::assertNull($result->istatCode, $cap);
        Assert::assertFalse($result->isUnique(), $cap);
    }
    $ok = $action->classify('Via Roma 1, (20091) Bresso');
    Assert::assertTrue($ok->isUnique());
    Assert::assertSame('015032', $ok->istatCode);
});

it('prefissi provincia, code regionali brevi e invisibili tag non aggirano il conflitto (tredicesimo giro #144)', function (): void {
    $action = new GetComuneByCapAction;
    foreach ([
        'Provincia di Milano',
        'Citta metropolitana di Milano',
        'Milano, Alto Adige',
        "Milano, S\u{00FC}dtirol",
        'Milano, Trentino',
        "Milano, Vall\u{00E9}e d'Aoste",
        'Milano, Friuli',
        "Mil\u{E0061}ano",
        "Mil\u{2800}ano",
    ] as $nome) {
        $result = $action->classify('20091', $nome);
        Assert::assertTrue($result->isAmbiguous(), $nome);
        Assert::assertNull($result->istatCode, $nome);
    }
});

it('code regione in inglese, separatori tipografici e invisibili supplementari non aggirano il conflitto (quattordicesimo giro cluster CV #144)', function (): void {
    $action = new GetComuneByCapAction;
    foreach (['Milano, Lombardy', 'Milan, Lombardy', 'Milano, South Tyrol', "Mil\u{E0100}ano", "Mil\u{1160}ano", "Mil\u{180B}ano"] as $nome) {
        $result = $action->classify('20091', $nome);
        Assert::assertTrue($result->isAmbiguous(), $nome);
        Assert::assertNull($result->istatCode, $nome);
    }
    foreach (["1\u{2019}20091", "20091\u{201D}1", "1\u{00AB}20091", "1\u{00D7}20091", "1\u{00A7}20091"] as $cap) {
        $result = $action->classify($cap);
        Assert::assertNull($result->istatCode, $cap);
        Assert::assertFalse($result->isUnique(), $cap);
    }
});

test('i valori di esito e regola salvati sui contatti non cambiano', function (): void {
    Assert::assertSame(['unique', 'ambiguous', 'not_found'], array_column(ComuneByCapOutcomeEnum::cases(), 'value'));
    Assert::assertSame(['cap', 'cap_comune', 'cap_indirizzo', 'comune_nome'], array_column(ComuneByCapRuleEnum::cases(), 'value'));
});
