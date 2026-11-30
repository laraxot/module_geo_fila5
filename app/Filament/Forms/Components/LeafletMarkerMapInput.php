<?php

declare(strict_types=1);

namespace Modules\Geo\Filament\Forms\Components;

<<<<<<< HEAD
=======
use Modules\Geo\Filament\Forms\Components\Contracts\CoordinatePickerArrayShapes;
>>>>>>> laraxot/dev
use Modules\Geo\Filament\Forms\Components\Traits\HasCoordinatePicker;
use Modules\Xot\Filament\Forms\Components\XotBaseField;

/**
<<<<<<< HEAD
 * @method static center(float|array{latitude?: float|int|string, lat?: float|int|string, longitude?: float|int|string, lng?: float|int|string} $latitude, ?float $longitude = null)
 * @method array{lat: float, lng: float, zoom: int} getMapDefaultView()
 * @method list<array<string, mixed>> searchAddress(string $query)
 * @method array<string, mixed>|null reverseGeocode(float $latitude, float $longitude)
 * @method static array<string, mixed> extractCoordinates(array<string, mixed> $data, string $field = 'coordinates', string $latColumn = 'latitude', string $lngColumn = 'longitude')
=======
>>>>>>> laraxot/dev
 * LeafletMarkerMapInput - Technical Leaflet implementation for marker-based input.
 *
 * Zen: The technical soul of marker interaction.
 * Implementation: Separate Blade and Lit JS.
 */
<<<<<<< HEAD
class LeafletMarkerMapInput extends XotBaseField
=======
class LeafletMarkerMapInput extends XotBaseField implements CoordinatePickerArrayShapes
>>>>>>> laraxot/dev
{
    use HasCoordinatePicker;

    protected string $view = 'geo::filament.forms.components.leaflet-marker-map-input';

    protected function setUp(): void
    {
        parent::setUp();
        $this->setUpCoordinatePicker();
    }
}
