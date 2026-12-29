<?php

declare(strict_types=1);

namespace Modules\Geo\Filament\Widgets;

use Illuminate\Support\Str;
use Modules\Geo\Actions\Maps\GetGeoMapDatasetCategoriesAction;
use Modules\Geo\Actions\Maps\GetGeoMapDatasetStatsAction;
use Modules\Geo\Actions\Maps\LoadGeoMapDatasetAction;
use Modules\Xot\Filament\Widgets\XotBaseWidget;

/**
 * @phpstan-type GeoDataset array{type: string, features: list<array{
 *     type: string,
 *     properties: array<string, scalar|null>,
 *     geometry: array{type: string, coordinates: array<mixed>}
 * }>}
 * @phpstan-type GeoMapConfig array{
 *     defaultZoom: int,
 *     detailZoom: int,
 *     aggregateZoom: int,
 *     baseLayers: array{street: string, satellite: string},
 *     layers: array{clusters: bool, points: bool, heatmap: bool, zones: bool},
 *     categories: list<string>,
 *     stats: array{total: int, points: int, zones: int, categories: int},
 *     labels: array<string, string>
 * }
 */
final class GeoMapWidget extends XotBaseWidget
{
    /** Chiavi di `geo::geo_map_widget.controls` usate dai comandi della mappa. */
    private const array CONTROL_LABELS = ['zoom_in', 'zoom_out', 'locate', 'layers', 'satellite', 'markers'];

    /** Chiavi di `geo::geo_map_widget.popup` usate dal popup di `<geo-map-widget>`. */
    private const array POPUP_LABELS = ['address', 'open_on', 'opening_hours', 'more_data', 'unknown', 'probably_open', 'probably_closed', 'place'];

    /**
     * Vista esplicita: la risoluzione per classe di XotBaseWidget non trova `geo-map-widget`
     * e ripiegherebbe su `xot::filament.widgets.base`, senza la mappa.
     *
     * @var view-string
     */
    protected string $view = 'geo::filament.widgets.geo-map-widget';

    protected int|string|array $columnSpan = 'full';

    protected string $datasetRelativePath =
        'resources/data/geo-map-widget.geojson';

    protected int $defaultZoom = 6;

    protected int $aggregateZoom = 8;

    protected int $detailZoom = 12;

    /**
     * @return GeoDataset
     */
    public function getDataset(): array
    {
        return app(LoadGeoMapDatasetAction::class)->execute($this->getDatasetPath());
    }

    /**
     * @return list<string>
     */
    public function getCategories(): array
    {
        return app(GetGeoMapDatasetCategoriesAction::class)->execute($this->getDatasetPath());
    }

    /**
     * Categorie per il riquadro: il dataset usa i codici di OpenStreetMap («vending_machine»).
     *
     * @return list<string>
     */
    public function getCategoryLabels(): array
    {
        return array_map(static function (string $category): string {
            $key = 'geo::geo_map_widget.categories.'.$category;
            $label = trans($key);

            return \is_string($label) && $label !== $key ? $label : Str::headline($category);
        }, $this->getCategories());
    }

    /**
     * @return GeoMapConfig
     */
    public function getMapConfig(): array
    {
        return [
            'defaultZoom' => $this->defaultZoom,
            'detailZoom' => $this->detailZoom,
            'aggregateZoom' => $this->aggregateZoom,
            'baseLayers' => [
                'street' => 'OpenStreetMap',
                'satellite' => 'Esri World Imagery',
            ],
            'layers' => [
                'clusters' => true,
                'points' => true,
                'heatmap' => true,
                'zones' => true,
            ],
            'categories' => $this->getCategories(),
            'stats' => $this->getDatasetStats(),
            // Testi del popup e dei comandi della mappa, tradotti qui: il componente JS non ha testi propri.
            'labels' => array_map(
                static fn (string $key): string => trans_string('geo::geo_map_widget.popup.'.$key),
                array_combine(self::POPUP_LABELS, self::POPUP_LABELS),
            ) + array_map(
                static fn (string $key): string => trans_string('geo::geo_map_widget.controls.'.$key),
                array_combine(self::CONTROL_LABELS, self::CONTROL_LABELS),
            ),
        ];
    }

    /**
     * @return array{
     *     total: int,
     *     points: int,
     *     zones: int,
     *     categories: int
     * }
     */
    public function getDatasetStats(): array
    {
        return app(GetGeoMapDatasetStatsAction::class)->execute($this->getDatasetPath());
    }

    public function getDatasetJson(): string
    {
        return $this->encodeJson(
            $this->getDataset(),
            'Unable to serialize GeoMapWidget dataset.',
        );
    }

    public function getConfigJson(): string
    {
        return $this->encodeJson(
            $this->getMapConfig(),
            'Unable to serialize GeoMapWidget config.',
        );
    }

    protected function getDatasetPath(): string
    {
        return dirname(__DIR__, 3)
            .DIRECTORY_SEPARATOR
            .$this->datasetRelativePath;
    }

    /**
     * @param  array<string, mixed>  $payload
     */
    private function encodeJson(array $payload, string $message): string
    {
        try {
            return json_encode($payload, JSON_THROW_ON_ERROR);
        } catch (\JsonException $exception) {
            throw new \RuntimeException($message, 0, $exception);
        }
    }
}
