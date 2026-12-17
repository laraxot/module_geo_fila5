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
 * Cluster BL, tredicesimo giro (#138): frammenti con parentesi quadre,
 * tonde, angolari e trattini unicode (en-dash, minus) assegnavano come
 * CAP isolato; il nome dichiarato «Provincia di Milano» / «Citta'
 * metropolitana di Milano» e l'esonimo inglese «Milan» non
 * corrispondevano a nessun comune e il conflitto col CAP spariva; un
 * catalogo con CAP separati da spazio o slash non assegnava mai.
 */

function comuneByCapClusterBlFixturePath(): string
{
    return storage_path('framework/testing/geo/comuni-cap-cluster-bl-test.json');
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
    File::ensureDirectoryExists(\dirname(comuneByCapClusterBlFixturePath()));
    File::put(comuneByCapClusterBlFixturePath(), json_encode([
        $base + ['id' => 1, 'codice' => '015146', 'nome' => 'Milano', 'cap' => ['20100']],
        $base + ['id' => 3, 'codice' => '015032', 'nome' => 'Bresso', 'cap' => ['20091']],
        // Catalogo legacy: CAP in una stringa separati da spazio e slash.
        $base + ['id' => 5, 'codice' => '015999', 'nome' => 'Comune Spazi', 'cap' => ['20998 20999/20997']],
    ], JSON_PRETTY_PRINT));
    config(['geo.config.comuni_json_path' => comuneByCapClusterBlFixturePath()]);
    Model::clearBootedModels();
});

afterEach(function (): void {
    File::delete(comuneByCapClusterBlFixturePath());
    config(['geo.config.comuni_json_path' => null]);
    Model::clearBootedModels();
});

it('cluster BL: frammenti con parentesi e trattini unicode non assegnano', function (): void {
    $action = new GetComuneByCapAction;

    foreach (['Via Roma 1, 20091(1) Bresso', 'Via Roma 1, 1(20091) Bresso',
        'Via Roma 1, 20091[1] Bresso', 'Via Roma 1, 20091<1> Bresso',
        "Via Roma 1, 20091\u{2013}1 Bresso", "Via Roma 1, 1\u{2014}20091 Bresso",
        "Via Roma 1, 20091\u{2212}1 Bresso"] as $indirizzo) {
        $result = $action->classifyAddress($indirizzo);
        Assert::assertFalse($result->isUnique(), 'frammento assegnato: '.$indirizzo);
        Assert::assertNull($result->istatCode);
    }

    // Parentesi normale attorno al CAP: resta un CAP isolato valido.
    $normale = $action->classifyAddress('Via Roma 1, (20091) Bresso');
    Assert::assertTrue($normale->isUnique());
    Assert::assertSame('015032', $normale->istatCode);
});

it('cluster BL: provincia di, citta metropolitana di ed esonimo inglese confliggono', function (): void {
    $action = new GetComuneByCapAction;

    foreach (['Provincia di Milano', "Citta' metropolitana di Milano", 'Milan'] as $nome) {
        $conflitto = $action->classify('20091', $nome);
        Assert::assertFalse($conflitto->isUnique(), 'conflitto aggirato: '.$nome);
        Assert::assertNull($conflitto->istatCode);

        $coerente = $action->classify('20100', $nome);
        Assert::assertTrue($coerente->isUnique(), 'nome coerente non assegnato: '.$nome);
        Assert::assertSame('015146', $coerente->istatCode);
    }
});

it('cluster BL: catalogo con CAP separati da spazio o slash assegna', function (): void {
    $action = new GetComuneByCapAction;

    foreach (['20998', '20999', '20997'] as $cap) {
        $result = $action->classify($cap);
        Assert::assertTrue($result->isUnique(), 'CAP catalogo non assegnato: '.$cap);
        Assert::assertSame('015999', $result->istatCode);
    }
    // Stessa regola sulla seconda superficie, Comune::findByCap.
    Assert::assertCount(1, Comune::findByCap('20999'));
});
