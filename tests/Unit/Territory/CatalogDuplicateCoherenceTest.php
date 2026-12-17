<?php

declare(strict_types=1);

namespace Modules\Geo\Tests\Unit\Territory;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\File;
use Modules\Geo\Actions\Territory\ListComuniHierarchyAction;
use Modules\Geo\Rules\ComuneIstatCode;
use Modules\Geo\Tests\TestCase;
use PHPUnit\Framework\Assert;

use function Safe\json_encode;

/*
 * Quinto giro #138: un codice catalogo duplicato o malformato non classifica
 * nella copertura; non deve classificarsi nemmeno come codice gestore valido
 * o come gerarchia territoriale dell'ultima riga letta.
 */

function catalogDuplicateCoherencePath(): string
{
    return storage_path('framework/testing/geo/comuni-duplicate-coherence-test.json');
}

uses(TestCase::class);

beforeEach(function (): void {
    File::ensureDirectoryExists(\dirname(catalogDuplicateCoherencePath()));
    $base = [
        'regione' => ['codice' => '03', 'nome' => 'Lombardia'],
        'provincia' => ['codice' => '015', 'nome' => 'Milano'],
        'cap' => ['20091'],
    ];
    File::put(catalogDuplicateCoherencePath(), json_encode([
        $base + ['id' => 1, 'codice' => '015032', 'nome' => 'Bresso'],
        array_merge($base, ['id' => 2, 'codice' => '015032', 'nome' => 'Altro', 'provincia' => ['codice' => '098', 'nome' => 'Lodi']]),
        $base + ['id' => 3, 'codice' => '15032', 'nome' => 'Malformato'],
        $base + ['id' => 4, 'codice' => '015146', 'nome' => 'Milano'],
    ]));
    config(['geo.config.comuni_json_path' => catalogDuplicateCoherencePath()]);
    Model::clearBootedModels();
});

afterEach(function (): void {
    File::delete(catalogDuplicateCoherencePath());
    config(['geo.config.comuni_json_path' => null]);
    Model::clearBootedModels();
});

it('codice catalogo duplicato o malformato non e un ISTAT conosciuto ne una gerarchia', function (): void {
    Assert::assertFalse(ComuneIstatCode::knows('015032'));
    Assert::assertFalse(ComuneIstatCode::knows('15032'));
    Assert::assertTrue(ComuneIstatCode::knows('015146'));

    $hierarchy = (new ListComuniHierarchyAction)->execute();
    Assert::assertArrayNotHasKey('015032', $hierarchy);
    Assert::assertArrayNotHasKey('15032', $hierarchy);
    Assert::assertSame('Milano', $hierarchy['015146']['nome'] ?? null);
});
