<?php

declare(strict_types=1);

namespace Modules\Geo\Tests\Unit\Datas;

use InvalidArgumentException;
use Modules\Geo\Datas\LocationData;
use Modules\Geo\Tests\TestCase;
use PHPUnit\Framework\Assert;

uses(TestCase::class);

/*
 * QA avversaria undicesimo giro cluster AH (#146): il settimo giro diceva
 * "word joiner invisibile rifiutato" ma la regex non lo includeva.
 * U+2060, BOM, soft hyphen, arabic letter mark, variation selector e
 * combining grapheme joiner distinguevano nomi identici a video. ZWJ/ZWNJ
 * in un nome vero restano validi.
 */
/*
 * Il rifiuto si asserisce sull'eccezione catturata, non con un
 * `assertTrue(true)` dentro il `catch`: quella riga e' vera comunque, quindi
 * non provava niente e PHPStan la segnalava (`staticMethod.alreadyNarrowedType`).
 * Il messaggio con l'esadecimale resta, perche' dice quale invisibile e' passato.
 */
test('LocationData rifiuta invisibili di formato oltre i tag (#146)', function (string $invisible): void {
    $caught = null;
    try {
        new LocationData(45.0, 9.0, 'Roma'.$invisible);
    } catch (InvalidArgumentException $exception) {
        $caught = $exception;
    }
    Assert::assertInstanceOf(
        InvalidArgumentException::class,
        $caught,
        'invisibile accettato nel nome: '.bin2hex($invisible),
    );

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
    'word joiner' => ["\u{2060}"],
    'bom' => ["\u{FEFF}"],
    'soft hyphen' => ["\u{00AD}"],
    'arabic letter mark' => ["\u{061C}"],
    'variation selector' => ["\u{FE0F}"],
    'combining grapheme joiner' => ["\u{034F}"],
    'mongolian vowel separator' => ["\u{180E}"],
]);

test('LocationData accetta ancora ZWJ e ZWNJ in un nome vero (#146)', function (): void {
    Assert::assertSame("Famiglia\u{200D}Roma", (new LocationData(45.0, 9.0, "Famiglia\u{200D}Roma"))->name);
    Assert::assertSame("Nome\u{200C}Vero", (new LocationData(45.0, 9.0, "Nome\u{200C}Vero"))->name);
});
