<?php

declare(strict_types=1);

namespace Modules\Geo\Tests\Unit\Models;

use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schema;
use Modules\Geo\Actions\Territory\ImportTerritorialLevelsAction;
use Modules\Geo\Actions\Territory\ResolvePerimeterAtDateAction;
use Modules\Geo\Models\TerritorialLevel;
use Modules\Geo\Models\TerritorialLevelMember;
use Modules\Geo\Tests\Support\EnsuresGeoDatabaseSchema;
use Modules\Geo\Tests\TestCase;

use function Safe\file_put_contents;
use function Safe\tempnam;
use function Safe\unlink;

uses(TestCase::class);

/*
 * Issue #81/#145: schema dei livelli territoriali (`territorial_levels` +
 * `territorial_level_members`) eseguibile e relazioni coerenti con
 * `ResolvePerimeterAtDateAction`, che e' il lettore dello schema (colonne `type`, `code`, `name`,
 * `valid_from`, `valid_to`, `territorial_level_id`, `comune_code`).
 *
 * Lo schema di test viene da `EnsuresGeoDatabaseSchema` (pattern Geo esistente), speculare alle
 * migrazioni `2026_12_15_000001`/`000002`. Il flag statico del trait viene azzerato a ogni test:
 * con sqlite/DDL transazionale il rollback rimuove le tabelle, e `hasTable()` le ricrea; con
 * mysql le tabelle restano e i guardi rendono la creazione idempotente.
 */

$territorialSchema = new class
{
    use EnsuresGeoDatabaseSchema;

    public function ensureTerritorialSchema(): void
    {
        self::$geoSchemaBootstrapped = false;
        $this->ensureGeoSchema();
    }
};

beforeEach(function () use ($territorialSchema): void {
    $territorialSchema->ensureTerritorialSchema();

    // Lo schema di test si crea con DDL: su MySQL e' un commit implicito e rompe il rollback di
    // DatabaseTransactions, quindi le righe di un test restano per il successivo e il secondo giro
    // della suite muore su `territorial_levels_type_code_from_unique`. Le due tabelle qui contengono
    // solo fixture sintetiche: si svuotano prima di ogni test.
    TerritorialLevelMember::query()->delete();
    TerritorialLevel::query()->delete();
});

test('le tabelle territoriali esistono con le colonne che ResolvePerimeterAtDateAction legge', function (): void {
    $schema = Schema::connection('geo');

    expect($schema->hasTable('territorial_levels'))->toBeTrue()
        ->and($schema->hasTable('territorial_level_members'))->toBeTrue()
        ->and($schema->hasColumns('territorial_levels', ['id', 'type', 'code', 'name', 'source', 'valid_from', 'valid_to']))->toBeTrue()
        ->and($schema->hasColumns('territorial_level_members', ['id', 'territorial_level_id', 'comune_code', 'source', 'valid_from', 'valid_to']))->toBeTrue();
});

test('livello e appartenenza si creano e le relazioni si risolvono', function (): void {
    $level = TerritorialLevel::factory()->create([
        'type' => 'ato',
        'code' => 'A1',
        'name' => 'Ambito Uno di test',
        'valid_from' => '2020-01-01',
        'valid_to' => null,
    ]);
    $member = TerritorialLevelMember::factory()->create([
        'territorial_level_id' => $level->id,
        'comune_code' => '001001',
        'valid_from' => '2020-01-01',
        'valid_to' => null,
    ]);

    expect($level->members)->toHaveCount(1)
        ->and($member->level?->is($level))->toBeTrue();
});

test('ResolvePerimeterAtDateAction::execute legge il perimetro dal database alla data', function (): void {
    $current = TerritorialLevel::factory()->create([
        'type' => 'ato',
        'code' => 'A1',
        'name' => 'Ambito Uno v2',
        'valid_from' => '2024-01-01',
        'valid_to' => null,
    ]);
    $closed = TerritorialLevel::factory()->create([
        'type' => 'ato',
        'code' => 'A1',
        'name' => 'Ambito Uno v1',
        'valid_from' => '2020-01-01',
        'valid_to' => '2023-12-31',
    ]);

    TerritorialLevelMember::factory()->create([
        'territorial_level_id' => $current->id,
        'comune_code' => '001001',
        'valid_from' => '2024-01-01',
        'valid_to' => null,
    ]);
    TerritorialLevelMember::factory()->create([
        'territorial_level_id' => $closed->id,
        'comune_code' => '001001',
        'valid_from' => '2020-01-01',
        'valid_to' => '2023-12-31',
    ]);

    $action = app(ResolvePerimeterAtDateAction::class);
    $nel2022 = ResolvePerimeterAtDateAction::comuniByLevel($action->execute('2022-07-01', 'ato'));
    $nel2024 = ResolvePerimeterAtDateAction::comuniByLevel($action->execute('2024-03-01', 'ato'));

    expect($nel2022['ato|A1']['name'])->toBe('Ambito Uno v1')
        ->and($nel2022['ato|A1']['comuni'])->toBe(['001001'])
        ->and($nel2024['ato|A1']['name'])->toBe('Ambito Uno v2')
        ->and($nel2024['ato|A1']['comuni'])->toBe(['001001']);
});

/*
 * #142, quarto criterio: «dichiarare la fonte». La colonna `source` c'era, ma nessuna strada la scriveva.
 */
test('il caricamento dei livelli scrive la fonte dichiarata, e una correzione senza fonte non la cancella', function (): void {
    $import = app(ImportTerritorialLevelsAction::class);
    $csv = "tipo;codice;nome;valid_from;valid_to\nato;A1;Ambito Uno;2020-01-01;\n";

    $import->execute('levels', $csv, true, 'Consiglio di bacino di prova, delibera 1/2020');
    $import->execute('levels', str_replace('Ambito Uno', 'Ambito Uno corretto', $csv), true);

    $level = TerritorialLevel::query()->where('type', 'ato')->where('code', 'A1')->sole();

    expect($level->name)->toBe('Ambito Uno corretto')
        ->and($level->source)->toBe('Consiglio di bacino di prova, delibera 1/2020');
});

test('rilanciare lo stesso file con una fonte nuova la scrive sulle righe esistenti', function (): void {
    $import = app(ImportTerritorialLevelsAction::class);
    $csv = "tipo;codice;nome;valid_from;valid_to\nato;A1;Ambito Uno;2020-01-01;\n";

    // Caricato prima che la fonte si potesse dichiarare: riga senza fonte.
    $import->execute('levels', $csv, true);
    expect(TerritorialLevel::query()->sole()->source)->toBeNull();

    // Stesso file, fonte dichiarata: non e' `unchanged`, e' l'update che scrive la fonte.
    $report = $import->execute('levels', $csv, true, 'Consiglio di bacino di prova, delibera 1/2020');
    expect($report['updated'])->toBe(1)
        ->and($report['applied'])->toBeTrue()
        ->and(TerritorialLevel::query()->sole()->source)->toBe('Consiglio di bacino di prova, delibera 1/2020');

    // Terzo giro identico, stessa fonte: davvero unchanged, niente da scrivere.
    $report = $import->execute('levels', $csv, true, 'Consiglio di bacino di prova, delibera 1/2020');
    expect($report['unchanged'])->toBe(1)
        ->and($report['applied'])->toBeFalse();
});

test('le appartenenze scrivono la fonte e il comando non le scrive senza --source', function (): void {
    $import = app(ImportTerritorialLevelsAction::class);
    $import->execute('levels', "tipo;codice;nome;valid_from;valid_to\nato;A1;Ambito Uno;2020-01-01;\n", true, 'Ente di prova, atto 1/2020');

    $members = "tipo;codice;comune;valid_from;valid_to\nato;A1;001001;2020-01-01;\n";
    $file = tempnam(sys_get_temp_dir(), 'members-').'.csv';
    file_put_contents($file, $members);

    try {
        expect(Artisan::call('geo:territory:import', ['kind' => 'members', 'file' => $file, '--apply' => true]))->toBe(1)
            ->and(TerritorialLevelMember::query()->count())->toBe(0);

        expect(Artisan::call('geo:territory:import', ['kind' => 'members', 'file' => $file, '--apply' => true, '--source' => 'Ente di prova, atto 1/2020']))->toBe(0)
            ->and(TerritorialLevelMember::query()->sole()->source)->toBe('Ente di prova, atto 1/2020');
    } finally {
        unlink($file);
    }
});

test('il comando non scrive livelli senza --source', function (): void {
    $file = dirname(__DIR__, 2).'/Fixtures/Territory/livelli-ato-di-test.csv';

    expect(Artisan::call('geo:territory:import', ['kind' => 'levels', 'file' => $file, '--apply' => true]))->toBe(1)
        ->and(TerritorialLevel::query()->count())->toBe(0);

    expect(Artisan::call('geo:territory:import', ['kind' => 'levels', 'file' => $file, '--apply' => true, '--source' => 'Fonte di prova, 2020']))->toBe(0)
        ->and(TerritorialLevel::query()->sole()->source)->toBe('Fonte di prova, 2020');
});
