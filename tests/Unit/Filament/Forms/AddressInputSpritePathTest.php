<?php

declare(strict_types=1);

namespace Modules\Geo\Tests\Unit\Filament\Forms;

use InvalidArgumentException;
use Modules\Geo\Filament\Forms\Components\AddressInput;
use Modules\Geo\Tests\TestCase;
use PHPUnit\Framework\Assert;

uses(TestCase::class);

/*
 * AddressInput::getSpritePath() segue il tema pubblicato del tenant (xra.pub_theme).
 *
 * @see Modules/Xot/docs/stories/0193-phpstan-modules-zero-remediation.story.md
 */

test('AddressInput sprite path follows the tenant theme from xra.pub_theme', function (): void {
    config(['xra.pub_theme' => 'Civic']);

    $path = AddressInput::make('address')->getSpritePath();

    Assert::assertStringStartsWith('/themes/Civic/', $path);
    Assert::assertStringEndsWith('/dist/svg/sprites.svg', $path);
});

test('AddressInput sprite path prefers the explicit path over the theme', function (): void {
    config(['xra.pub_theme' => 'Civic']);

    $path = AddressInput::make('address')->spritePath('/custom/sprites.svg')->getSpritePath();

    Assert::assertSame('/custom/sprites.svg', $path);
});

test('AddressInput sprite path rejects a non-string xra.pub_theme instead of building a themeless URL', function (): void {
    config(['xra.pub_theme' => ['Civic']]);

    $this->expectException(InvalidArgumentException::class);

    AddressInput::make('address')->getSpritePath();
});
