<?php

declare(strict_types=1);

namespace Modules\Geo\Tests\Unit\Territory;

use Illuminate\Support\Facades\DB;
use Modules\Geo\Actions\Territory\CensusLegacyTerritorialTablesAction as Census;
use Modules\Geo\Tests\TestCase;
use PHPUnit\Framework\Assert;

use function Safe\file_get_contents;
use function Safe\json_decode;

/*
 * laraxot/module_quaeris_fila5#146, D46 opzione B: il censimento delle tabelle legacy
 * e' in sola lettura e non chiama mai «vuota» una tabella che non ha letto.
 */

uses(TestCase::class);

test('candidate al drop solo states e counties, il dominio indirizzi resta contesto', function (): void {
    // Il censimento reale marca candidate solo states e counties: e' il flag che il report mostra.
    $census = app(Census::class)->execute(DB::getDefaultConnection());
    Assert::assertSame(
        ['states' => true, 'counties' => true, 'places' => false, 'place_types' => false, 'locations' => false, 'addresses' => false],
        array_column($census, 'candidate', 'table'),
    );
    Assert::assertSame([], array_intersect(Census::CANDIDATES, Census::CONTEXT));
    foreach (['places', 'place_types', 'locations', 'addresses'] as $table) {
        Assert::assertContains($table, Census::CONTEXT);
    }
});

test('il verdetto distingue assente, vuota, con dati e non leggibile', function (): void {
    Assert::assertSame(Census::VERDICT_ABSENT, Census::verdict(true, false, null));
    Assert::assertSame(Census::VERDICT_EMPTY, Census::verdict(true, true, 0));
    Assert::assertSame(Census::VERDICT_HAS_DATA, Census::verdict(true, true, 1));
    Assert::assertSame(Census::VERDICT_UNREADABLE, Census::verdict(true, true, null));
});

test('un conteggio non letto non diventa mai vuota', function (): void {
    Assert::assertNotSame(Census::VERDICT_EMPTY, Census::verdict(true, true, null));
    Assert::assertNotSame(Census::VERDICT_EMPTY, Census::verdict(false, true, null));
});

test('una tabella di contesto non e\' mai candidata, anche se vuota', function (): void {
    Assert::assertSame(Census::VERDICT_IN_USE, Census::verdict(false, true, 0));
    Assert::assertSame(Census::VERDICT_IN_USE, Census::verdict(false, true, 42));
});

test('Action e comando non scrivono nel database', function (): void {
    $root = dirname(__DIR__, 3);
    foreach (['app/Actions/Territory/CensusLegacyTerritorialTablesAction.php', 'app/Console/Commands/LegacyTerritorialTablesCensusCommand.php'] as $file) {
        $code = file_get_contents($root.'/'.$file);
        foreach (['->delete(', '->drop', '->truncate(', '->insert(', '->update(', 'Schema::drop', 'dropIfExists', 'DB::statement', 'DB::unprepared'] as $write) {
            Assert::assertStringNotContainsString($write, $code, $file.' contiene '.$write);
        }
    }
});

test('il comando e\' registrato in _components.json senza perdere gli altri', function (): void {
    $components = json_decode(file_get_contents(dirname(__DIR__, 3).'/app/Console/Commands/_components.json'), true);
    Assert::assertIsArray($components);
    $classes = array_column($components, 'class');
    Assert::assertContains('LegacyTerritorialTablesCensusCommand', $classes);
    Assert::assertContains('ImportTerritorialLevelsCommand', $classes);
    Assert::assertContains('ListUnassignedComuniCommand', $classes);
});
