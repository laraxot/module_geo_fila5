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
 * Cluster AS, dodicesimo giro (#138): invisibili fuori dalla lista
 * (U+2061-U+2064, variation selector U+FE0F) spezzavano CAP e nome;
 * la localita' con sigla provincia davanti («20091 (MI) Milano»,
 * «20091 MI Milano») non confliggeva col CAP di un altro comune;
 * «S. Angelo» non corrispondeva a Sant'Angelo; frammenti con `&`, `%`,
 * `*`, `\` assegnavano come CAP isolato.
 */

function comuneByCapClusterAsFixturePath(): string
{
    return storage_path('framework/testing/geo/comuni-cap-cluster-as-test.json');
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
    File::ensureDirectoryExists(\dirname(comuneByCapClusterAsFixturePath()));
    File::put(comuneByCapClusterAsFixturePath(), json_encode([
        $base + ['id' => 1, 'codice' => '015146', 'nome' => 'Milano', 'cap' => ['20100']],
        $base + ['id' => 3, 'codice' => '015032', 'nome' => 'Bresso', 'cap' => ['20091']],
        $base + ['id' => 4, 'codice' => '098049', 'nome' => "Sant'Angelo Lodigiano", 'cap' => ['26866']],
    ], JSON_PRETTY_PRINT));
    config(['geo.config.comuni_json_path' => comuneByCapClusterAsFixturePath()]);
    Model::clearBootedModels();
});

afterEach(function (): void {
    File::delete(comuneByCapClusterAsFixturePath());
    config(['geo.config.comuni_json_path' => null]);
    Model::clearBootedModels();
});

it('cluster AS: invisibili U+2061-U+2064 e variation selector non spezzano CAP e nome', function (): void {
    $action = new GetComuneByCapAction;

    foreach (["20\u{2061}091", "20\u{2064}091", "20\u{FE0F}091"] as $cap) {
        $result = $action->classifyAddress('Via Roma 1, '.$cap.' Bresso');
        Assert::assertTrue($result->isUnique(), 'CAP con invisibili non assegnato: '.json_encode($cap));
        Assert::assertSame('015032', $result->istatCode);
    }

    $conflitto = $action->classifyAddress("Via Roma 1, 20091 Mil\u{2064}ano");
    Assert::assertFalse($conflitto->isUnique());
    Assert::assertNull($conflitto->istatCode);
});

it('cluster AS: localita con sigla provincia davanti confligge col CAP', function (): void {
    $action = new GetComuneByCapAction;

    foreach (['Via Roma 1, 20091 (MI) Milano', 'Via Roma 1, 20091 MI Milano'] as $indirizzo) {
        $result = $action->classifyAddress($indirizzo);
        Assert::assertFalse($result->isUnique(), 'conflitto aggirato: '.$indirizzo);
        Assert::assertNull($result->istatCode);
    }

    $coerente = $action->classifyAddress('Via Roma 1, 20091 (MI) Bresso');
    Assert::assertTrue($coerente->isUnique());
    Assert::assertSame('015032', $coerente->istatCode);
});

it('cluster AS: S. Angelo corrisponde a Sant Angelo Lodigiano', function (): void {
    $action = new GetComuneByCapAction;

    $result = $action->classify('26866', 'S. Angelo Lodigiano');
    Assert::assertTrue($result->isUnique());
    Assert::assertSame('098049', $result->istatCode);

    // E come nome dichiarato in conflitto con un CAP di un altro comune.
    $conflitto = $action->classify('20091', 'S. Angelo Lodigiano');
    Assert::assertFalse($conflitto->isUnique());
    Assert::assertNull($conflitto->istatCode);
});

it('cluster AS: frammenti con e commerciale, percento, asterisco, backslash non assegnano', function (): void {
    $action = new GetComuneByCapAction;

    foreach (['Via Roma 1, 20091&1 Bresso', 'Via Roma 1, 1&20091 Bresso',
        'Via Roma 1, 20091%1 Bresso', 'Via Roma 1, 20091*1 Bresso',
        'Via Roma 1, 1\\20091 Bresso'] as $indirizzo) {
        $result = $action->classifyAddress($indirizzo);
        Assert::assertFalse($result->isUnique(), 'frammento assegnato: '.$indirizzo);
        Assert::assertNull($result->istatCode);
    }

    // Query string normale: il CAP resta valido se dopo & non c'e' una cifra.
    $normale = $action->classifyAddress('Via Roma 1, 20091 Bresso');
    Assert::assertTrue($normale->isUnique());
});
