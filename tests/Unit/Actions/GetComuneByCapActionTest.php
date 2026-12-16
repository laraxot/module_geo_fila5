<?php

declare(strict_types=1);

namespace Modules\Geo\Tests\Unit\Actions;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Http;
use Modules\Geo\Actions\GetComuneByCapAction;
use Modules\Geo\Datas\ComuneByCapResult;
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
    Assert::assertSame(ComuneByCapResult::OUTCOME_UNIQUE, $result->outcome);
    Assert::assertSame('20091', $result->cap);
    Assert::assertSame('015032', $result->istatCode);
    Assert::assertSame([['codice' => '015032', 'nome' => 'Bresso']], $result->candidates);
    Assert::assertSame(ComuneByCapResult::RULE_CAP, $result->rule);
    Assert::assertSame(ComuneByCapResult::SOURCE_COMUNE_CATALOG, $result->source);
});

it('marks a CAP shared by several comuni as ambiguous, without assigning a code', function (): void {
    $result = (new GetComuneByCapAction)->classify('20100');

    Assert::assertTrue($result->isAmbiguous());
    Assert::assertSame(ComuneByCapResult::OUTCOME_AMBIGUOUS, $result->outcome);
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
    Assert::assertSame(ComuneByCapResult::RULE_CAP_COMUNE, $result->rule);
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
    Assert::assertSame(ComuneByCapResult::RULE_CAP_INDIRIZZO, $result->rule);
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
    Assert::assertSame(ComuneByCapResult::RULE_COMUNE_NOME, $unique->rule);

    $ambiguous = $action->classifyByComuneName('Bresso');
    Assert::assertTrue($ambiguous->isAmbiguous());
    Assert::assertNull($ambiguous->istatCode);

    $unknown = $action->classifyByComuneName('Comune Che Non Esiste');
    Assert::assertTrue($unknown->isNotFound());
    Assert::assertNull($unknown->istatCode);
});
