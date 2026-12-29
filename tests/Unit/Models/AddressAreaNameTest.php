<?php

declare(strict_types=1);

use Filament\Facades\Filament;
use Livewire\Livewire;
use Modules\Geo\Filament\Resources\AddressResource\Pages\ListAddresses;
use Modules\Geo\Models\Address;
use Modules\Geo\Tests\TestCase;
use Modules\User\Models\Role;
use Modules\User\Models\User;
use PHPUnit\Framework\Assert;

uses(TestCase::class);

/*
 * Il form salva i codici ISTAT: elenco e scheda mostravano «26021» invece di «Conegliano» (#1314).
 */
function coneglianoAddress(): Address
{
    return new Address([
        'name' => 'Sede nuova',
        'route' => "Via dell'Olmo",
        'street_number' => '12/b',
        'locality' => '26021',
        'administrative_area_level_2' => '26',
        'administrative_area_level_1' => '5',
        'postal_code' => '31015',
        'country' => 'IT',
    ]);
}

test('i codici ISTAT diventano nomi, i nomi e i codici sconosciuti restano come sono', function (): void {
    $address = coneglianoAddress();

    Assert::assertSame('Conegliano', $address->areaName('locality'));
    Assert::assertSame('Treviso', $address->areaName('administrative_area_level_2'));
    Assert::assertSame('Veneto', $address->areaName('administrative_area_level_1'));
    Assert::assertSame('Conegliano', $address->toSchemaOrg()['addressLocality']);
    Assert::assertSame("Via dell'Olmo 12/b\n31015 Conegliano\nVeneto\nIT", $address->formatted_address);

    Assert::assertSame('Milano', (new Address(['locality' => 'Milano']))->areaName('locality'));
    Assert::assertSame('99999999', (new Address(['locality' => '99999999']))->areaName('locality'));
    Assert::assertNull((new Address)->areaName('locality'));
});

test('l\'elenco del pannello mostra i nomi', function (): void {
    $user = User::factory()->create();
    Role::findOrCreate('super-admin', 'web');
    $user->assignRole('super-admin');
    $this->actingAs($user);
    Filament::setCurrentPanel(Filament::getPanel('geo::admin'));
    coneglianoAddress()->save();

    Livewire::test(ListAddresses::class)
        ->assertSee('Conegliano')
        ->assertSee('Treviso')
        ->assertDontSee('26021')
        ->searchTable('Conegl')
        ->assertSee('Sede nuova')
        ->searchTable('Trevis')
        ->assertSee('Sede nuova')
        ->searchTable('Belluno')
        ->assertDontSee('Sede nuova');
});
