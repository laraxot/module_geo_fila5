<?php

declare(strict_types=1);

namespace Modules\Geo\Tests\Unit\Datas;

use InvalidArgumentException;
use Modules\Geo\Datas\LocationData;
use Modules\Geo\Tests\TestCase;
use PHPUnit\Framework\Assert;

uses(TestCase::class);

/*
 * QA avversaria dodicesimo giro cluster AX (#146): filler Hangul/Braille,
 * uso privato, noncaratteri e speciali distinguevano nomi identici a video
 * o non si rendevano affatto; un segno combinante iniziale e ZWJ/ZWNJ ai
 * bordi erano un vuoto travestito. ZWJ/ZWNJ fra lettere restano validi.
 */
/*
 * Il rifiuto si asserisce sull'eccezione catturata, non con un
 * `assertTrue(true)` dentro il `catch`: quella riga e' vera comunque, quindi
 * non provava niente e PHPStan la segnalava (`staticMethod.alreadyNarrowedType`).
 * Il messaggio con l'esadecimale resta, e qui serve davvero: il ciclo prova due
 * nomi per ogni caso, e il nome del caso da solo non direbbe quale dei due.
 */
test('LocationData rifiuta filler uso privato e noncaratteri (#146)', function (string $invisible): void {
    foreach (['Roma'.$invisible, "\u{3164}"] as $name) {
        $caught = null;
        try {
            new LocationData(45.0, 9.0, $name);
        } catch (InvalidArgumentException $exception) {
            $caught = $exception;
        }
        Assert::assertInstanceOf(
            InvalidArgumentException::class,
            $caught,
            'invisibile accettato nel nome: '.bin2hex($name),
        );
    }

    $caught = null;
    try {
        new LocationData(45.0, 9.0, 'Roma', 'Via Roma'.$invisible.' 1');
    } catch (InvalidArgumentException $exception) {
        $caught = $exception;
    }
    Assert::assertInstanceOf(
        InvalidArgumentException::class,
        $caught,
        'invisibile accettato nell indirizzo: '.bin2hex($invisible),
    );
})->with([
    'hangul filler' => ["\u{3164}"],
    'braille blank' => ["\u{2800}"],
    'choseong filler' => ["\u{115F}"],
    'jungseong filler' => ["\u{1160}"],
    'halfwidth filler' => ["\u{FFA0}"],
    'khmer inherent' => ["\u{17B4}"],
    'mongolian free variation' => ["\u{180B}"],
    'uso privato' => ["\u{E000}"],
    'noncarattere' => ["\u{FDD0}"],
    'noncarattere piano' => ["\u{1FFFE}"],
    'speciale' => ["\u{FFF0}"],
    'object replacement' => ["\u{FFFC}"],
]);

test('LocationData rifiuta combinante iniziale e joiner ai bordi (#146)', function (string $name): void {
    $caught = null;
    try {
        new LocationData(45.0, 9.0, $name);
    } catch (InvalidArgumentException $exception) {
        $caught = $exception;
    }
    Assert::assertInstanceOf(
        InvalidArgumentException::class,
        $caught,
        'nome accettato: '.bin2hex($name),
    );
})->with([
    'combinante iniziale' => ["\u{0301}Roma"],
    'combinante dopo spazio' => ["Roma \u{0301}"],
    'zwj finale' => ["Roma\u{200D}"],
    'zwnj iniziale' => ["\u{200C}Roma"],
    'zwj fra spazi' => ["Roma \u{200D} Milano"],
]);

test('LocationData accetta joiner fra lettere e accento composto (#146)', function (): void {
    Assert::assertSame("Famiglia\u{200D}Roma", (new LocationData(45.0, 9.0, "Famiglia\u{200D}Roma"))->name);
    Assert::assertSame("Cafe\u{0301}", (new LocationData(45.0, 9.0, "Cafe\u{0301}"))->name);
    Assert::assertSame("Milano\u{200F}", (new LocationData(45.0, 9.0, "Milano\u{200F}"))->name);
});
