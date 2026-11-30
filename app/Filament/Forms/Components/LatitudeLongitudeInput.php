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
 * LatitudeLongitudeInput - Dual input fields with map assistance.
 *
 * Zen: The raw guts of the data for direct manipulation.
 * Implementation: Separate Blade and Lit JS.
 */
<<<<<<< HEAD
class LatitudeLongitudeInput extends XotBaseField
=======
class LatitudeLongitudeInput extends XotBaseField implements CoordinatePickerArrayShapes
>>>>>>> laraxot/dev
{
    use HasCoordinatePicker;

    protected string $view = 'geo::filament.forms.components.latitude-longitude-input';

    protected function setUp(): void
    {
        parent::setUp();
        $this->setUpCoordinatePicker();
        $this->dehydrated(false);
    }
}
