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
 * Cluster DP, quindicesimo giro (#138): un catalogo legacy con CAP in
 * un solo elemento separati da underscore, punto, due punti, bullet o
 * trattino lungo non assegnava mai (il quattordicesimo giro copriva
 * trattino ASCII, NBSP e fullwidth); `Comune::findByCap` rifiutava il
 * CAP fullwidth in ingresso che l'Action accetta. Gli esonimi francesi
 * e spagnoli (Venise, Florencia, Venecia, Napoles, Padoue, Padua)
 * dichiarati con un CAP di un altro comune erano tollerati come
 * refuso e il conflitto spariva, come gia' per Milan e Mailand.
 */

function comuneByCapClusterDpFixturePath(): string
{
    return storage_path('framework/testing/geo/comuni-cap-cluster-dp-test.json');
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
    File::ensureDirectoryExists(\dirname(comuneByCapClusterDpFixturePath()));
    File::put(comuneByCapClusterDpFixturePath(), json_encode([
        $base + ['id' => 1, 'codice' => '015146', 'nome' => 'Milano', 'cap' => ['20100']],
        $base + ['id' => 3, 'codice' => '015032', 'nome' => 'Bresso', 'cap' => ['20091']],
        $base + ['id' => 7, 'codice' => '027042', 'nome' => 'Venezia', 'cap' => ['30100']],
        $base + ['id' => 8, 'codice' => '048017', 'nome' => 'Firenze', 'cap' => ['50100']],
        $base + ['id' => 9, 'codice' => '063049', 'nome' => 'Napoli', 'cap' => ['80100']],
        $base + ['id' => 10, 'codice' => '028060', 'nome' => 'Padova', 'cap' => ['35100']],
        $base + ['id' => 11, 'codice' => '010025', 'nome' => 'Genova', 'cap' => ['16100']],
        // Catalogo legacy: separatori nuovi in un solo elemento.
        $base + ['id' => 5, 'codice' => '015999', 'nome' => 'Comune Separatori', 'cap' => [
            '20998_20999.20997:20996',
            "20995\u{2013}20994\u{2022}20993",
        ]],
    ], JSON_PRETTY_PRINT));
    config(['geo.config.comuni_json_path' => comuneByCapClusterDpFixturePath()]);
    Model::clearBootedModels();
});

afterEach(function (): void {
    File::delete(comuneByCapClusterDpFixturePath());
    config(['geo.config.comuni_json_path' => null]);
    Model::clearBootedModels();
});

it('cluster DP: catalogo con separatori underscore punto colon bullet assegna', function (): void {
    $action = new GetComuneByCapAction;

    foreach (['20998', '20999', '20997', '20996', '20995', '20994', '20993'] as $cap) {
        $result = $action->classify($cap);
        Assert::assertTrue($result->isUnique(), 'CAP catalogo non assegnato: '.$cap);
        Assert::assertSame('015999', $result->istatCode);
    }
    // Stessa regola sulla seconda superficie, anche CAP fullwidth in ingresso.
    Assert::assertCount(1, Comune::findByCap('20999'));
    Assert::assertCount(1, Comune::findByCap('２０９９９'));
    Assert::assertCount(1, Comune::findByCap("\u{00A0}20993\u{00A0}"));
});

it('cluster DP: esonimi francesi e spagnoli confliggono col CAP', function (): void {
    $action = new GetComuneByCapAction;

    foreach (['Venise', 'Florencia', 'Venecia', 'Napoles', 'Padoue', 'Padua', 'Genes'] as $esonimo) {
        $conflitto = $action->classify('20091', $esonimo);
        Assert::assertFalse($conflitto->isUnique(), 'esonimo tollerato: '.$esonimo);
        Assert::assertNull($conflitto->istatCode);
    }

    $coerente = $action->classify('30100', 'Venise');
    Assert::assertTrue($coerente->isUnique());
    Assert::assertSame('027042', $coerente->istatCode);
});
