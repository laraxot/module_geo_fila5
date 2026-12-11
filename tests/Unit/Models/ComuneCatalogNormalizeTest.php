<?php

declare(strict_types=1);

use Modules\Geo\Models\Comune;
use Modules\Geo\Tests\LightTestCase;
use PHPUnit\Framework\Assert;

uses(LightTestCase::class)->group('no-db');

/**
 * module_quaeris_fila5#139: il JSON ISTAT usa chiavi diverse dal modello.
 */
test('getRows mappa sigla e codiceCatastale alle colonne del modello', function (): void {
    $rows = (new Comune)->getRows();

    Assert::assertNotEmpty($rows);

    $first = $rows[0];
    Assert::assertIsArray($first);
    Assert::assertArrayHasKey('sigla_provincia', $first);
    Assert::assertArrayHasKey('codice_catastale', $first);
    Assert::assertArrayHasKey('id', $first);
    Assert::assertArrayHasKey('codice', $first);
    Assert::assertIsString($first['codice']);
});

test('schema dichiara le colonne normalizzate', function (): void {
    $schema = (new Comune)->getSchema();

    Assert::assertSame('string', $schema['sigla_provincia'] ?? null);
    Assert::assertSame('string', $schema['codice_catastale'] ?? null);
    Assert::assertSame('string', $schema['codice'] ?? null);
    Assert::assertSame('string', $schema['nome'] ?? null);
});
