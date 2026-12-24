<?php

declare(strict_types=1);

namespace Modules\Geo\Filament\Forms\Components;

use Modules\Geo\Filament\Forms\Components\Contracts\CoordinatePickerArrayShapes;
use Modules\Geo\Filament\Forms\Components\Traits\HasCoordinatePicker;
use Modules\Xot\Filament\Forms\Components\XotBaseField;

/**
 * @method static center(float|array{latitude?: float|int|string, lat?: float|int|string, longitude?: float|int|string, lng?: float|int|string} $latitude, ?float $longitude = null)
 * @method array{lat: float, lng: float, zoom: int} getMapDefaultView()
 * @method list<array<string, mixed>> searchAddress(string $query)
 * @method array<string, mixed>|null reverseGeocode(float $latitude, float $longitude)
 * @method static array<string, mixed> extractCoordinates(array<string, mixed> $data, string $field = 'coordinates', string $latColumn = 'latitude', string $lngColumn = 'longitude')
 *                                                                                                                                                                                    GeopointPicker - Specialized for database-centric point extraction.
 *
 * Zen: The absolute source of truth for the database representation.
 * Implementation: Separate Blade and Lit JS.
 */
class GeopointPicker extends XotBaseField implements CoordinatePickerArrayShapes
{
    use HasCoordinatePicker;

    protected function setUp(): void
    {
        parent::setUp();
        $this->setUpCoordinatePicker();
    }
}
