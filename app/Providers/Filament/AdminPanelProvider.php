<?php

declare(strict_types=1);

namespace Modules\Geo\Providers\Filament;

use Filament\Panel;
use Filament\Support\Assets\Css;
use Filament\Support\Assets\Js;
use Filament\Support\Facades\FilamentAsset;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Vite;
use Modules\Xot\Providers\Filament\XotBasePanelProvider;

use function Safe\json_decode;

/**
 * Pannello Filament del modulo Geo.
 *
 * Registra gli asset del coordinate picker solo quando la build Vite è disponibile.
 */
class AdminPanelProvider extends XotBasePanelProvider
{
    public const string BUILD_DIRECTORY = 'assets/geo';

    /**
     * Entry Vite registrate nel pannello: il manifest deve contenerle tutte,
     * altrimenti Vite::asset() solleva e ogni pannello risponde 500 (REQ-10).
     *
     * @var list<string>
     */
    public const array VITE_ENTRIES = [
        'resources/js/components/coordinate-picker-lit.js',
        'resources/js/widgets/geo-map-widget.js',
    ];

    protected string $module = 'Geo';

    #[\Override]
    public function panel(Panel $panel): Panel
    {
        $panel = parent::panel($panel);

        if (! inAdmin()) {
            return $panel;
        }

        if (! static::assetsAreAvailable()) {
if (Cache::add('geo-vite-missing', true, now()->addHour())) {
    Log::warning('Geo: build Vite assente, coordinate picker non registrato.', [
                'manifest' => public_path(self::BUILD_DIRECTORY.'/manifest.json'),
            ]);
        }

            return $panel;
        }

        FilamentAsset::register([
            Js::make('coordinate-picker', Vite::asset(self::VITE_ENTRIES[0], self::BUILD_DIRECTORY))->module(),
            Css::make('coordinate-picker', asset(self::BUILD_DIRECTORY.'/assets/coordinate-picker-lit.css')),
            // `<geo-map-widget>` della dashboard: compilato da vite.config.js con gli altri componenti (#114).
            Js::make('geo-map-widget', Vite::asset(self::VITE_ENTRIES[1], self::BUILD_DIRECTORY))->module(),
        ]);

        return $panel;
    }

    public static function assetsAreAvailable(?string $publicRoot = null): bool
    {
        $root = rtrim($publicRoot ?? public_path(), DIRECTORY_SEPARATOR);

        if (File::exists($root.DIRECTORY_SEPARATOR.'hot')) {
            return true;
        }

        $manifestPath = $root.DIRECTORY_SEPARATOR.self::BUILD_DIRECTORY.'/manifest.json';
        if (! File::exists($manifestPath)) {
            return false;
        }

        // Un manifest presente ma stantio (entry mancanti) faceva comunque 500 su
        // ogni pannello: la build e' disponibile solo se dichiara ogni entry.
        // Anche un manifest illeggibile (build interrotta) vuol dire build assente.
        try {
            $manifest = json_decode(File::get($manifestPath), true);
        } catch (\JsonException) {
            return false;
        }
        if (! is_array($manifest)) {
            return false;
        }

        foreach (self::VITE_ENTRIES as $entry) {
            if (! isset($manifest[$entry])) {
                return false;
            }
        }

        return true;
    }
}
