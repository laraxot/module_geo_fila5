<?php

declare(strict_types=1);

use Livewire\Livewire;
use Modules\Geo\Filament\Pages\SettingPage;
use Modules\Geo\Tests\TestCase;
use Modules\User\Models\Role;
use Modules\User\Models\User;

uses(TestCase::class);

/*
 * Una vecchia vista vuota `filament/pages/setting` vinceva per convenzione su quella di BaseSettingPage: la pagina delle
 * impostazioni mostrava solo il titolo (#1314).
 */
test('la pagina delle impostazioni mostra i campi e il pulsante per salvare', function (): void {
    $user = User::factory()->create();
    Role::findOrCreate('super-admin', 'web');
    $user->assignRole('super-admin');
    $this->actingAs($user);

    Livewire::test(SettingPage::class)
        ->assertSeeHtml('nominatim_per_client_per_minute')
        ->assertSee(__('geo::setting.fields.enabled.label'));
});
