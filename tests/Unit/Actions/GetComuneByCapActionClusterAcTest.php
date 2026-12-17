<?php

declare(strict_types=1);

namespace Modules\Geo\Tests\Unit\Actions;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\File;
use Modules\Geo\Actions\GetComuneByCapAction;
use Modules\Geo\Tests\TestCase;
use PHPUnit\Framework\Assert;

use function Safe\json_encode;

/*
 * Cluster AC, undicesimo giro (#138): gli invisibili di larghezza zero nel
 * nome erano gia' rimossi, ma dentro le cifre del CAP spezzavano il token
 * (nessuna assegnazione e nessun conflitto con la localita'); e i frammenti
 * con separatori `;`, `|`, `~`, `=` assegnavano come CAP isolato, a
 * differenza di `20091.5` o `20091+1`.
 */

function comuneByCapClusterAcFixturePath(): string
{
    return storage_path('framework/testing/geo/comuni-cap-cluster-ac-test.json');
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
    File::ensureDirectoryExists(\dirname(comuneByCapClusterAcFixturePath()));
    File::put(comuneByCapClusterAcFixturePath(), json_encode([
        $base + ['id' => 1, 'codice' => '015146', 'nome' => 'Milano', 'cap' => ['20100']],
        $base + ['id' => 3, 'codice' => '015032', 'nome' => 'Bresso', 'cap' => ['20091']],
    ], JSON_PRETTY_PRINT));
    config(['geo.config.comuni_json_path' => comuneByCapClusterAcFixturePath()]);
    Model::clearBootedModels();
});

afterEach(function (): void {
    File::delete(comuneByCapClusterAcFixturePath());
    config(['geo.config.comuni_json_path' => null]);
    Model::clearBootedModels();
});

it('cluster AC: un CAP con invisibili dentro le cifre assegna e confligge come quello pulito', function (): void {
    $action = new GetComuneByCapAction;

    $pulito = $action->classifyAddress('Via Roma 1, 20091 Bresso');
    Assert::assertTrue($pulito->isUnique());
    Assert::assertSame('015032', $pulito->istatCode);

    foreach (["20\u{200B}091", "200\u{00AD}91", "20\u{2060}091", "\u{FEFF}20091"] as $cap) {
        $result = $action->classifyAddress('Via Roma 1, '.$cap.' Bresso');
        Assert::assertTrue($result->isUnique(), 'CAP con invisibili non assegnato: '.json_encode($cap));
        Assert::assertSame('015032', $result->istatCode);
    }

    // Localita' diversa dal CAP: il conflitto non si aggira con gli invisibili.
    $conflitto = $action->classifyAddress("Via Roma 1, 20\u{200B}091 Milano");
    Assert::assertFalse($conflitto->isUnique());
    Assert::assertNull($conflitto->istatCode);
});

it('cluster AC: frammenti con separatori punto e virgola, pipe, tilde, uguale non assegnano', function (): void {
    $action = new GetComuneByCapAction;

    foreach (['Via Roma 1, 20091;1 Bresso', 'Via Roma 1, 20091|1 Bresso',
        'Via Roma 1, 20091~1 Bresso', 'Via Roma 1, 20091=1 Bresso',
        'Via Roma 1, 1|20091 Bresso', 'Via Roma 1, 1=20091 Bresso'] as $indirizzo) {
        $result = $action->classifyAddress($indirizzo);
        Assert::assertFalse($result->isUnique(), 'frammento assegnato: '.$indirizzo);
        Assert::assertNull($result->istatCode);
    }

    // Punteggiatura normale d'indirizzo resta valida.
    $normale = $action->classifyAddress('Via Roma 1; 20091 Bresso');
    Assert::assertTrue($normale->isUnique());
    Assert::assertSame('015032', $normale->istatCode);
});
