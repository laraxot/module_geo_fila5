<?php

declare(strict_types=1);

namespace Modules\Geo\Tests\Unit\Models;

use Modules\Geo\Models\Comune;
use Modules\Geo\Tests\UnitTestCase;
use Webmozart\Assert\Assert;

use function Safe\file_get_contents;
use function Safe\json_decode;
use function Safe\preg_match;

/*
 * laraxot/module_quaeris_fila5#81, prima voce: il catalogo completo, codice ISTAT come stringa.
 * Il difetto era Sushi che deduceva `codice` intero: "028060" (Padova) diventava 28060 e lo
 * zero iniziale spariva in 7534 comuni su 7904. Il conteggio si confronta col file, non con
 * 7904 scritto a mano: ISTAT aggiorna l'elenco e il test non deve rompersi per quello.
 */

uses(UnitTestCase::class);

test('il modello legge tutte le righe del catalogo completo', function (): void {
    $path = (new Comune)->getJsonFile();
    $rows = json_decode(file_get_contents($path), true);
    Assert::isArray($rows);

    expect(count($rows))->toBeGreaterThan(7000)
        ->and(Comune::query()->count())->toBe(count($rows));
});

test('ogni codice ISTAT e una stringa di sei cifre, senza doppioni', function (): void {
    $codici = Comune::query()->pluck('codice')->all();

    expect($codici)->each->toBeString()
        ->and(array_filter($codici, static fn (mixed $c): bool => ! is_string($c) || preg_match('/^\d{6}$/', $c) !== 1))->toBe([])
        ->and(count(array_unique(array_filter($codici, is_string(...)))))->toBe(count($codici));
});

test('lo zero iniziale resta: Torino e Padova si trovano con sei cifre, non senza', function (): void {
    expect(Comune::query()->where('codice', '001272')->value('nome'))->toBe('Torino')
        ->and(Comune::query()->where('codice', '028060')->value('nome'))->toBe('Padova')
        ->and(Comune::query()->where('codice', '1272')->exists())->toBeFalse()
        ->and(Comune::query()->where('codice', '28060')->exists())->toBeFalse();
});
