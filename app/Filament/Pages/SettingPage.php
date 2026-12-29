<?php

declare(strict_types=1);

namespace Modules\Geo\Filament\Pages;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Modules\Xot\Filament\Pages\BaseSettingPage;
use Modules\Xot\Filament\Widgets\EnvWidget;

/**
 * Impostazioni di Geo (`config/{tenant}/geo.php`), solo super-admin.
 *
 * Un campo per ogni impostazione di GeoConfigData, letta dal codice (QueryNominatimAction).
 *
 * @see GeoConfigData
 */
final class SettingPage extends BaseSettingPage
{
    /**
     * Keep the existing environment diagnostics alongside tenant settings.
     *
     * @return array<int, object>
     */
    public function getHeaderWidgets(): array
    {
        return [
            EnvWidget::make([
                'only' => [
                    'debugbar_enabled',
                    'google_maps_api_key',
                ],
            ]),
        ];
    }

    /**
     * @return array<string, TextInput|Toggle>
     */
    #[\Override]
    protected function getFormSchema(): array
    {
        return [
            'enabled' => Toggle::make('enabled'),
            'nominatim_per_client_per_minute' => TextInput::make('nominatim_per_client_per_minute')
                ->integer()
                ->minValue(1)
                ->maxValue(120)
                ->required(),
        ];
    }
}
