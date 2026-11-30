<?php

declare(strict_types=1);

namespace Modules\Geo\Providers;

use Filament\Support\Assets\Css;
use Filament\Support\Assets\Js;
use Filament\Support\Facades\FilamentAsset;
use Illuminate\Support\Facades\Blade;
<<<<<<< HEAD
=======
use Illuminate\Support\Str;
>>>>>>> laraxot/dev
use Modules\Geo\Actions\CalculateDistanceAction;
use Modules\Geo\Contracts\CalculateDistanceActionContract;
use Modules\Xot\Providers\XotBaseServiceProvider;

use function Safe\file_get_contents;
use function Safe\json_decode;

class GeoServiceProvider extends XotBaseServiceProvider
{
    public string $name = 'Geo';

    protected string $moduleName = 'Geo';

    protected string $namespace = 'geo';

    public function register(): void
    {
        parent::register();

        // Senza $module_ns la base registra il RouteServiceProvider di Xot, non questo: routes/api.php di Geo (proxy
        // OpenStreetMap, OsmTileController e NominatimController) non veniva mai caricato.
        $this->app->register(RouteServiceProvider::class);

        $this->app->bind(CalculateDistanceActionContract::class, CalculateDistanceAction::class);
    }

    public function boot(): void
    {
        parent::boot();

        // GeoServiceProvider non ridefinisce $module_ns: la base lo deriva da Xot e registrerebbe `geo` su
        // Modules\Xot\View\Components. Senza questa riga `<x-geo::point-map>` non trova la classe.
        Blade::componentNamespace('Modules\\Geo\\View\\Components', 'geo');

        // $this->registerMapAssets();
    }

    protected function registerMapAssets(): void
    {
        $assets = [];

        if (is_file(public_path('themes/Geo/css/leaflet.css'))) {
            $assets[] = Css::make('leaflet-css', asset('themes/Geo/css/leaflet.css'));
        }

<<<<<<< HEAD
        $sixteenBundleUrl = $this->getSixteenThemeAppBundleUrl();

        if ($sixteenBundleUrl !== null) {
            // Admin Filament non carica automaticamente il bundle frontoffice del tema,
            // ma il CoordinatePicker Lit e i suoi controlli sono definiti li'.
            $assets[] = Js::make('sixteen-coordinate-picker-bundle', $sixteenBundleUrl)->module();
=======
        $themeBundleUrl = $this->getActiveThemeAppBundleUrl();

        if ($themeBundleUrl !== null) {
            // Admin Filament non carica automaticamente il bundle frontoffice del tema,
            // ma il CoordinatePicker Lit e i suoi controlli sono definiti li'.
            $assets[] = Js::make('theme-coordinate-picker-bundle', $themeBundleUrl)->module();
>>>>>>> laraxot/dev
        }

        if ($assets !== []) {
            FilamentAsset::register($assets, 'geo');
        }
    }

<<<<<<< HEAD
    protected function getSixteenThemeAppBundleUrl(): ?string
    {
        $manifestPath = public_path('themes/Sixteen/manifest.json');

        if (! is_file($manifestPath)) {
            return null;
        }

        $manifestRaw = file_get_contents($manifestPath);

        /** @var array<string, array{file?: string}> $manifest */
        $manifest = json_decode($manifestRaw, true);

        $entry = $manifest['resources/js/app.js']['file'] ?? null;

        if (! is_string($entry) || $entry === '') {
            return null;
        }

        return asset('themes/Sixteen/'.$entry);
=======
    /**
     * URL del bundle JS del tema attivo (poi Sixteen) letto dal suo manifest Vite; null se nessun tema ne ha uno.
     *
     * Il nome del tema e' ripulito dai caratteri fuori da [A-Za-z0-9_-] prima di entrare nel percorso.
     *
     * @see Modules/Xot/docs/stories/phpstan-modules-zero-remediation.story.md perche' config()->string() e Str::replaceMatches()
     */
    protected function getActiveThemeAppBundleUrl(): ?string
    {
        // Il tema pubblicato e' configurabile per tenant (xra.pub_theme): il bundle
        // del coordinate picker segue il tema attivo, con fallback a Sixteen.
        $candidates = array_values(array_unique(array_filter([
            config()->string('xra.pub_theme', 'Sixteen'),
            'Sixteen',
        ])));

        foreach ($candidates as $theme) {
            $theme = Str::of($theme)->replaceMatches('/[^A-Za-z0-9_-]/', '')->toString();

            if ($theme === '') {
                continue;
            }

            $manifestPath = public_path('themes/'.$theme.'/manifest.json');

            if (! is_file($manifestPath)) {
                continue;
            }

            $manifestRaw = file_get_contents($manifestPath);

            /** @var array<string, array{file?: string}>|null $manifest */
            $manifest = json_decode($manifestRaw, true);

            $entry = $manifest['resources/js/app.js']['file'] ?? null;

            if (is_string($entry) && $entry !== '') {
                return asset('themes/'.$theme.'/'.$entry);
            }
        }

        return null;
>>>>>>> laraxot/dev
    }

    // REMOVED: public function register(): void
    // XotBaseServiceProvider gia' gestisce register() con registerBladeIcons().
    // Non sovrascrivere: causa doppia registrazione del prefix "geo" nei BladeIcons.
}
