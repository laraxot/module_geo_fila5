<?php

declare(strict_types=1);

namespace Modules\Geo\Filament\Forms\Components;

use Filament\Forms\Components\Concerns\CanBeReadOnly;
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
 * @method bool hasReverseGeocoding()
 * @method string getHeight()
=======
>>>>>>> laraxot/dev
 * CoordinatePicker - Senior Architectural Core for geographic selection.
 *
 * Rule: Extends XotBaseField.
 * Rule: No "Default" prefixes.
 * Rule: Unified state.
 */
<<<<<<< HEAD
class CoordinatePicker extends XotBaseField
=======
class CoordinatePicker extends XotBaseField implements CoordinatePickerArrayShapes
>>>>>>> laraxot/dev
{
    use CanBeReadOnly;
    use HasCoordinatePicker;

    /**
     * La mappa e' di sola lettura se il campo e' disabled o readOnly: il Blade passa `readonly` al Lit
     * (marker non trascinabile, nessun click che scrive lo stato, niente ricerca/geolocalizzazione).
     */
    public function isMapReadonly(): bool
    {
        return $this->isDisabled() || $this->isReadOnly();
    }

    protected function setUp(): void
    {
        parent::setUp();
        $this->setUpCoordinatePicker();
        $this->dehydrated();
    }
}
