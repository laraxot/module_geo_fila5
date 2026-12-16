<?php

declare(strict_types=1);

namespace Modules\Geo\Tests\Unit\Models;

use Illuminate\Support\Facades\Schema;
use Modules\Geo\Actions\Territory\ResolvePerimeterAtDateAction;
use Modules\Geo\Models\TerritorialLevel;
use Modules\Geo\Models\TerritorialLevelMember;
use Modules\Geo\Tests\Support\EnsuresGeoDatabaseSchema;
use Modules\Geo\Tests\TestCase;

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
});

test('le tabelle territoriali esistono con le colonne che ResolvePerimeterAtDateAction legge', function (): void {
    $schema = Schema::connection('geo');

    expect($schema->hasTable('territorial_levels'))->toBeTrue()
        ->and($schema->hasTable('territorial_level_members'))->toBeTrue()
        ->and($schema->hasColumns('territorial_levels', ['id', 'type', 'code', 'name', 'source', 'valid_from', 'valid_to']))->toBeTrue()
        ->and($schema->hasColumns('territorial_level_members', ['id', 'territorial_level_id', 'comune_code', 'valid_from', 'valid_to']))->toBeTrue();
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
        ->and($member->territorialLevel->is($level))->toBeTrue();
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
