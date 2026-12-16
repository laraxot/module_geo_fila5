<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Validator;
use Modules\Geo\Rules\ComuneIstatCode;
use Modules\Geo\Tests\TestCase;

/*
 * Il codice ISTAT del comune della fornitura (REQ-10 della gara Viveracqua,
 * module_quaeris_fila5#143): sei cifre non bastano, il comune deve esistere nel catalogo.
 */

uses(TestCase::class);

beforeEach(function (): void {
    config(['geo.config.comuni_json_path' => null]);
});

test('un codice del catalogo e\' valido, anche con lo zero iniziale', function (string $code): void {
    expect(Validator::make(['istat_code' => $code], ['istat_code' => [new ComuneIstatCode]])->passes())->toBeTrue();
})->with(['028060', '001272']); // Padova, Torino

test('sei cifre che non sono un comune vengono rifiutate', function (mixed $code): void {
    expect(Validator::make(['istat_code' => $code], ['istat_code' => [new ComuneIstatCode]])->fails())->toBeTrue();
})->with(['999999', '28060', 'PD', 28060]);
