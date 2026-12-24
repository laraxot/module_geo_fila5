<?php

declare(strict_types=1);

namespace Modules\Geo\Tests\Unit\Actions;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\File;
use Modules\Geo\Actions\GetComuneByCapAction;
use Modules\Geo\Models\Comune;
use Modules\Geo\Tests\TestCase;
use PHPUnit\Framework\Assert;

use function Safe\json_encode;

/*
 * Cluster CE, quattordicesimo giro (#138): un catalogo legacy con CAP
 * in un solo elemento separati da trattino o NBSP, o scritti in cifre
 * fullwidth, non assegnava mai (il tredicesimo giro copriva spazio e
 * slash); l'esonimo tedesco «Mailand» dichiarato con un CAP di un
 * altro comune era tollerato come refuso e il conflitto spariva, come
 * gia' per l'inglese «Milan».
 */

function comuneByCapClusterCeFixturePath(): string
{
    return storage_path('framework/testing/geo/comuni-cap-cluster-ce-test.json');
}

uses(TestCase::class);

beforeEach(function (): void {
    $now = now()->toIso8601String();
    $base = [
        'regione' => ['codice' => '03', 'nome' => 'Lombardia'],
        'provincia' => ['codice' => '015', 'nome' => 'Milano'],
        'created_at' => $now,
        'updated_at' => $now,
    ];
    File::ensureDirectoryExists(\dirname(comuneByCapClusterCeFixturePath()));
    File::put(comuneByCapClusterCeFixturePath(), json_encode([
        $base + ['id' => 1, 'codice' => '015146', 'nome' => 'Milano', 'cap' => ['20100']],
        $base + ['id' => 3, 'codice' => '015032', 'nome' => 'Bresso', 'cap' => ['20091']],
        // Catalogo legacy: trattino, NBSP e cifre fullwidth in un elemento.
        $base + ['id' => 5, 'codice' => '015999', 'nome' => 'Comune Trattini', 'cap' => ["20998-20999\u{00A0}20997", '２０９９６']],
    ], JSON_PRETTY_PRINT));
    config(['geo.config.comuni_json_path' => comuneByCapClusterCeFixturePath()]);
    Model::clearBootedModels();
});

afterEach(function (): void {
    File::delete(comuneByCapClusterCeFixturePath());
    config(['geo.config.comuni_json_path' => null]);
    Model::clearBootedModels();
});

it('cluster CE: catalogo con trattino NBSP e fullwidth assegna', function (): void {
    $action = new GetComuneByCapAction;

    foreach (['20998', '20999', '20997', '20996'] as $cap) {
        $result = $action->classify($cap);
        Assert::assertTrue($result->isUnique(), 'CAP catalogo non assegnato: '.$cap);
        Assert::assertSame('015999', $result->istatCode);
    }
    // Stessa regola sulla seconda superficie, Comune::findByCap.
    Assert::assertCount(1, Comune::findByCap('20999'));
    Assert::assertCount(1, Comune::findByCap('20996'));
});

it('cluster CE: esonimo tedesco Mailand confligge col CAP', function (): void {
    $action = new GetComuneByCapAction;

    $conflitto = $action->classify('20091', 'Mailand');
    Assert::assertFalse($conflitto->isUnique());
    Assert::assertNull($conflitto->istatCode);

    $coerente = $action->classify('20100', 'Mailand');
    Assert::assertTrue($coerente->isUnique());
    Assert::assertSame('015146', $coerente->istatCode);
});
