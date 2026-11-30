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
 * MapLocationInput - Simple click-on-map to set location.
 *
 * Zen: The primary interface for rapid location setting.
 * Implementation: Separate Blade and Lit JS.
 */
<<<<<<< HEAD
class MapLocationInput extends XotBaseField
=======
class MapLocationInput extends XotBaseField implements CoordinatePickerArrayShapes
>>>>>>> laraxot/dev
{
    use HasCoordinatePicker;

    protected string $view = 'geo::filament.forms.components.map-location-input';

    protected function setUp(): void
    {
        parent::setUp();
        $this->setUpCoordinatePicker();
    }
}
