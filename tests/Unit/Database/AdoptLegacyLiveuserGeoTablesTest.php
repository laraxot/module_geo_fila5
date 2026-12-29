<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Modules\Geo\Tests\UnitTestCase;
use PHPUnit\Framework\Assert;

use function Safe\tempnam;
use function Safe\unlink;

/*
 * Regressione Ploi 2026-12-29: tabelle Geo create come `liveuser_*`
 * (config tenant legacy con prefisso) e modelli che interrogano i nomi
 * senza prefisso sulla connessione `geo` sintetizzata dalla default
 * ("no such table: addresses (Connection: geo)").
 *
 * Il test gira su un file sqlite usa-e-getta dedicato: mai sul database
 * condiviso della suite (vedi Geo Tests\TestCase).
 */

uses(UnitTestCase::class);

/** @var array<string, mixed>|null */
$originalGeoConfig = null;
$tempDbPath = null;

beforeEach(function () use (&$originalGeoConfig, &$tempDbPath): void {
    $originalGeoConfig = config('database.connections.geo');
    $tempDbPath = tempnam(sys_get_temp_dir(), 'geo-adopt-');

    config()->set('database.connections.geo', [
        'driver' => 'sqlite',
        'database' => $tempDbPath,
        'prefix' => '',
        'foreign_key_constraints' => true,
    ]);
    DB::purge('geo');
});

afterEach(function () use (&$originalGeoConfig, &$tempDbPath): void {
    DB::purge('geo');
    config()->set('database.connections.geo', $originalGeoConfig);
    if (is_string($tempDbPath) && is_file($tempDbPath)) {
        unlink($tempDbPath);
    }
});

function runAdoptLegacyGeoMigration(): void
{
    $path = base_path('Modules/Geo/database/migrations/2026_12_29_000001_adopt_legacy_liveuser_geo_tables.php');
    expect(is_file($path))->toBeTrue('Migrazione di adozione tabelle Geo legacy assente: '.$path);

    $migration = require $path;
    Assert::assertInstanceOf(Migration::class, $migration);
    Assert::assertTrue(method_exists($migration, 'up'));
    $migration->up();
}

test('adotta le tabelle liveuser_ sul nome canonico preservando le righe', function (): void {
    $schema = Schema::connection('geo');
    foreach (['liveuser_addresses', 'liveuser_locations'] as $legacy) {
        $schema->create($legacy, function (Blueprint $table): void {
            $table->id();
            $table->string('name')->nullable();
            $table->softDeletes();
        });
    }
    DB::connection('geo')->table('liveuser_addresses')->insert(['name' => 'sintetico']);
    DB::connection('geo')->table('liveuser_locations')->insert(['name' => 'sintetico']);

    runAdoptLegacyGeoMigration();

    expect($schema->hasTable('addresses'))->toBeTrue()
        ->and($schema->hasTable('locations'))->toBeTrue()
        ->and($schema->hasTable('liveuser_addresses'))->toBeFalse()
        ->and(DB::connection('geo')->table('addresses')->count())->toBe(1)
        ->and(DB::connection('geo')->table('locations')->count())->toBe(1);

    // Idempotente: seconda esecuzione no-op, nessun errore.
    runAdoptLegacyGeoMigration();
    expect(DB::connection('geo')->table('addresses')->count())->toBe(1);
});

test('fail-closed se esistono entrambe le varianti', function (): void {
    $schema = Schema::connection('geo');
    foreach (['addresses', 'liveuser_addresses'] as $table) {
        $schema->create($table, function (Blueprint $table): void {
            $table->id();
        });
    }

    expect(static fn () => runAdoptLegacyGeoMigration())
        ->toThrow(RuntimeException::class, 'liveuser_addresses');
});

test('no-op se la connessione geo dichiara un prefisso', function (): void {
    config()->set('database.connections.geo.prefix', 'liveuser_');
    DB::purge('geo');

    $schema = Schema::connection('geo');
    $schema->create('addresses', function (Blueprint $table): void {
        $table->id();
    });

    runAdoptLegacyGeoMigration();

    // Col prefisso dichiarato hasTable('addresses') guarda liveuser_addresses.
    expect($schema->hasTable('addresses'))->toBeTrue();
});
