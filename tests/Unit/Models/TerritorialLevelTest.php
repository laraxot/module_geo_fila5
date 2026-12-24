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
test('il caricamento dei livelli scrive la fonte dichiarata, e una correzione la ridichiara', function (): void {
    $import = app(ImportTerritorialLevelsAction::class);
    $csv = "tipo;codice;nome;valid_from;valid_to\nato;A1;Ambito Uno;2020-01-01;\n";

    $import->execute('levels', $csv, true, 'Consiglio di bacino di prova, delibera 1/2020');

    // Secondo giro #142: anche una correzione scrive, quindi ridichiara la
    // fonte; senza, l'Action rifiuta e la riga resta com'era.
    expect(fn () => $import->execute('levels', str_replace('Ambito Uno', 'Ambito Uno corretto', $csv), true))
        ->toThrow(\InvalidArgumentException::class);
    expect(TerritorialLevel::query()->sole()->name)->toBe('Ambito Uno');

    $import->execute('levels', str_replace('Ambito Uno', 'Ambito Uno corretto', $csv), true, 'Consiglio di bacino di prova, delibera 1/2020');

    $level = TerritorialLevel::query()->where('type', 'ato')->where('code', 'A1')->sole();

    expect($level->name)->toBe('Ambito Uno corretto')
        ->and($level->source)->toBe('Consiglio di bacino di prova, delibera 1/2020');
});

test('rilanciare lo stesso file con una fonte nuova la scrive sulle righe esistenti', function (): void {
    $import = app(ImportTerritorialLevelsAction::class);
    $csv = "tipo;codice;nome;valid_from;valid_to\nato;A1;Ambito Uno;2020-01-01;\n";

    // Riga storica caricata prima che la fonte si potesse dichiarare: si
    // simula scrivendola diretta, perche' dall'Action senza fonte non si
    // scrive piu' (secondo giro #142).
    TerritorialLevel::query()->create([
        'type' => 'ato', 'code' => 'A1', 'name' => 'Ambito Uno',
        'source' => null, 'valid_from' => '2020-01-01', 'valid_to' => null,
    ]);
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

test('la fonte e obbligatoria anche chiamando l Action, non solo dal comando', function (): void {
    // #142 secondo giro: la guardia --source stava solo nel comando; l'Action
    // (pubblica, queueable) con apply=true e source=null scriveva perimetri
    // senza fonte: perimetro aggirabile. La prova senza --apply resta libera.
    $import = app(ImportTerritorialLevelsAction::class);
    $csv = "tipo;codice;nome;valid_from;valid_to\nato;A1;Ambito Uno;2020-01-01;\n";

    $dry = $import->execute('levels', $csv);
    expect($dry['created'])->toBe(1)
        ->and($dry['applied'])->toBeFalse()
        ->and(TerritorialLevel::query()->count())->toBe(0);

    expect(fn () => $import->execute('levels', $csv, true))
        ->toThrow(\InvalidArgumentException::class);
    expect(fn () => $import->execute('levels', $csv, true, '   '))
        ->toThrow(\InvalidArgumentException::class);
    expect(TerritorialLevel::query()->count())->toBe(0);
});

test('una fonte travestita non scrive perimetri: serve ente e data', function (string $source): void {
    // Terzo giro #142: la fonte era obbligatoria ma bastava un carattere.
    // '-', 'n/a' o il solo anno non dichiarano niente: la dichiarazione
    // documentata e' (ente, atto, data), quindi almeno un nome e un anno.
    $import = app(ImportTerritorialLevelsAction::class);
    $csv = "tipo;codice;nome;valid_from;valid_to\nato;A1;Ambito Uno;2020-01-01;\n";

    expect(fn () => $import->execute('levels', $csv, true, $source))
        ->toThrow(\InvalidArgumentException::class);
    expect(TerritorialLevel::query()->count())->toBe(0);
})->with([
    '-', 'n/a', '...', '2020', 'Ente senza data', 'x',
    // Quarto giro #142: il segnaposto con l'anno appeso passava il
    // controllo nome+anno del terzo giro.
    'n/a 2020', 'x 2020', 'TBD 2026', 'da definire 2026', 'xxx 2020',
    'Ente, delibera 1/2099', "Ente\natto 1/2020",
]);

test('il comando rifiuta una fonte travestita senza scrivere', function (): void {
    $file = dirname(__DIR__, 2).'/Fixtures/Territory/livelli-ato-di-test.csv';

    expect(Artisan::call('geo:territory:import', ['kind' => 'levels', 'file' => $file, '--apply' => true, '--source' => '-']))->toBe(1)
        ->and(TerritorialLevel::query()->count())->toBe(0);
});

test('il resolver trova il perimetro anche col tipo chiesto maiuscolo', function (): void {
    $level = TerritorialLevel::factory()->create([
        'type' => 'ato', 'code' => 'A1', 'name' => 'Ambito Uno',
        'valid_from' => '2020-01-01', 'valid_to' => null,
    ]);
    TerritorialLevelMember::factory()->create([
        'territorial_level_id' => $level->id, 'comune_code' => '001001',
        'valid_from' => '2020-01-01', 'valid_to' => null,
    ]);

    $rows = app(ResolvePerimeterAtDateAction::class)->execute('2024-03-01', 'ATO');

    expect($rows)->toHaveCount(1)
        ->and($rows[0]['comune_code'])->toBe('001001');
});

test('chiudere un livello non orfana i membri in silenzio (quarto giro #142)', function (): void {
    // L'import dei membri rifiuta un'appartenenza fuori dalla validita'
    // del livello (outside_level_validity), ma l'import dei livelli
    // accorciava il livello sotto i membri gia' caricati: il resolver li
    // escludeva e il comune risultava non assegnato senza uno scarto.
    // Ordine dichiarato: prima si chiudono i membri, poi il livello.
    $import = app(ImportTerritorialLevelsAction::class);
    $source = 'Ente di prova, atto 1/2020';
    $import->execute('levels', "tipo;codice;nome;valid_from;valid_to\nato;A1;Ambito Uno;2020-01-01;\n", true, $source);
    $import->execute('members', "tipo;codice;comune;valid_from;valid_to\nato;A1;001001;2020-01-01;\n", true, $source);

    $report = $import->execute('levels', "tipo;codice;nome;valid_from;valid_to\nato;A1;Ambito Uno;2020-01-01;2023-12-31\n", true, $source);

    expect($report['applied'])->toBeFalse()
        ->and($report['rejected'])->toBe([['line' => 2, 'reason' => 'members_outside_level_validity']])
        ->and(TerritorialLevel::query()->sole()->valid_to)->toBeNull();

    // Chiuso prima il membro, la stessa chiusura del livello passa.
    $import->execute('members', "tipo;codice;comune;valid_from;valid_to\nato;A1;001001;2020-01-01;2023-12-31\n", true, $source);
    $report = $import->execute('levels', "tipo;codice;nome;valid_from;valid_to\nato;A1;Ambito Uno;2020-01-01;2023-12-31\n", true, $source);

    expect($report['rejected'])->toBe([])
        ->and($report['applied'])->toBeTrue()
        ->and(TerritorialLevel::query()->sole()->valid_to)->toBe('2023-12-31');
});

test('quinto giro #145: import corregge una riga manuale con tipo e date con spazi', function (): void {
    // Il validatore normalizza tipo/date con spazi (quarto giro) e
    // accetta la riscrittura, ma la scrittura cercava il tipo senza
    // trim e la data esatta: l'update non trovava la riga, assert e
    // rollback di tutto il file. La riga manuale deve correggersi.
    TerritorialLevel::query()->create([
        'type' => ' ATO ', 'code' => 'A1', 'name' => 'Ambito Uno',
        'source' => null, 'valid_from' => ' 2020-01-01 ', 'valid_to' => null,
    ]);
    $import = app(ImportTerritorialLevelsAction::class);
    $source = 'Ente di prova, atto 1/2020';

    $report = $import->execute('levels', "tipo;codice;nome;valid_from;valid_to\nato;A1;Ambito Uno corretto;2020-01-01;\n", true, $source);

    expect($report['rejected'])->toBe([])
        ->and($report['updated'])->toBe(1)
        ->and(TerritorialLevel::query()->sole()->name)->toBe('Ambito Uno corretto');

    // Stesso difetto sull'appartenenza: valid_from con spazi in tabella.
    $level = TerritorialLevel::query()->sole();
    TerritorialLevelMember::query()->create([
        'territorial_level_id' => $level->id, 'comune_code' => '001001',
        'source' => null, 'valid_from' => ' 2020-01-01 ', 'valid_to' => null,
    ]);

    $report = $import->execute('members', "tipo;codice;comune;valid_from;valid_to\nato;A1;001001;2020-01-01;2023-12-31\n", true, $source);

    expect($report['rejected'])->toBe([])
        ->and($report['updated'])->toBe(1)
        ->and(TerritorialLevelMember::query()->sole()->valid_to)->toBe('2023-12-31');
});

test('quinto giro #142: un membro orfano gia in tabella blocca l import con uno scarto nominato', function (): void {
    // La FK membro->livello arriva con la migrazione del quinto giro, ma
    // una riga orfana legacy (o scritta con i vincoli spenti) puo gia
    // stare in tabella: l import la saltava in silenzio e scriveva sopra
    // una tabella incoerente; il comune risultava non assegnato senza
    // motivo. Qui si simula la riga legacy spegnendo i vincoli.
    $connection = (new TerritorialLevelMember)->getConnection();
    $sqlite = $connection->getDriverName() === 'sqlite';
    if ($sqlite) {
        // SQLite ignora foreign_keys=OFF in transazione. Differisce il controllo
        // fino al rollback di DatabaseTransactions, limitatamente a questa prova.
        $connection->statement('PRAGMA defer_foreign_keys = ON');
    } else {
        $connection->getSchemaBuilder()->disableForeignKeyConstraints();
    }
    try {
        TerritorialLevelMember::query()->create([
            'territorial_level_id' => 999999, 'comune_code' => '001001',
            'source' => null, 'valid_from' => '2020-01-01', 'valid_to' => null,
        ]);
    } finally {
        if (! $sqlite) {
            $connection->getSchemaBuilder()->enableForeignKeyConstraints();
        }
    }
    $import = app(ImportTerritorialLevelsAction::class);
    $source = 'Ente di prova, atto 1/2020';

    $report = $import->execute('levels', "tipo;codice;nome;valid_from;valid_to\nato;A1;Ambito Uno;2020-01-01;\n", true, $source);

    expect($report['applied'])->toBeFalse()
        ->and($report['rejected'])->toBe([['line' => 0, 'reason' => 'existing_orphan_member']])
        ->and(TerritorialLevel::query()->count())->toBe(0);
});
