<?php

declare(strict_types=1);

use Modules\Geo\Support\ValidityPeriod;

/*
 * laraxot/module_quaeris_fila5#145 (REQ-12): una riga vale fra `valid_from` e `valid_to`, estremi compresi;
 * `valid_to` nullo = ancora valida. Test senza applicazione e senza database.
 */

test('contiene gli estremi e non i giorni fuori', function (): void {
    $period = new ValidityPeriod('2024-01-01', '2024-12-31');

    expect($period->contains('2024-01-01'))->toBeTrue()
        ->and($period->contains('2024-12-31'))->toBeTrue()
        ->and($period->contains('2023-12-31'))->toBeFalse()
        ->and($period->contains('2025-01-01'))->toBeFalse();
});

test('senza valid_to la riga vale da valid_from in poi', function (): void {
    $period = new ValidityPeriod('2024-01-01');

    expect($period->contains('2024-01-01'))->toBeTrue()
        ->and($period->contains('2099-12-31'))->toBeTrue()
        ->and($period->contains('2023-12-31'))->toBeFalse();
});

test('due versioni consecutive, una chiusa il 31/12 e una aperta l 1/1, non si sovrappongono', function (): void {
    $old = new ValidityPeriod('2020-01-01', '2023-12-31');
    $new = new ValidityPeriod('2024-01-01');

    expect($old->overlaps($new))->toBeFalse()
        ->and($new->overlaps($old))->toBeFalse();
});

test('un solo giorno in comune e una sovrapposizione', function (): void {
    expect((new ValidityPeriod('2020-01-01', '2024-01-01'))->overlaps(new ValidityPeriod('2024-01-01')))->toBeTrue()
        ->and((new ValidityPeriod('2020-01-01'))->overlaps(new ValidityPeriod('2030-01-01')))->toBeTrue();
});

test('covers dice se un intervallo sta dentro l altro', function (): void {
    $outer = new ValidityPeriod('2020-01-01', '2024-12-31');

    expect($outer->covers(new ValidityPeriod('2021-01-01', '2021-12-31')))->toBeTrue()
        ->and($outer->covers(new ValidityPeriod('2020-01-01', '2024-12-31')))->toBeTrue()
        ->and($outer->covers(new ValidityPeriod('2019-12-31', '2021-01-01')))->toBeFalse()
        ->and($outer->covers(new ValidityPeriod('2021-01-01')))->toBeFalse()
        ->and((new ValidityPeriod('2020-01-01'))->covers(new ValidityPeriod('2021-01-01')))->toBeTrue();
});

test('rifiuta date non valide e un valid_to prima del valid_from', function (): void {
    expect(fn () => new ValidityPeriod('2024-02-30'))->toThrow(InvalidArgumentException::class)
        ->and(fn () => new ValidityPeriod('01/01/2024'))->toThrow(InvalidArgumentException::class)
        ->and(fn () => new ValidityPeriod('2024-05-01', '2024-04-30'))->toThrow(InvalidArgumentException::class)
        ->and(fn () => (new ValidityPeriod('2024-01-01'))->contains('ieri'))->toThrow(InvalidArgumentException::class);
});
