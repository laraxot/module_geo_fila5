<?php

declare(strict_types=1);

namespace Modules\Geo\Filament\Forms\Components\Traits;

use Filament\Support\Components\Attributes\Exposed;
use Illuminate\Database\Eloquent\Model;
use Livewire\Attributes\Renderless;
<<<<<<< HEAD
use Modules\Geo\Filament\Forms\Components\CoordinatePickerHelpers;

/**
 * Trait HasCoordinatePicker - Shared logic for geographic components.
 * Rule: No "Default" prefixes for configuration methods.
 * Rule: Unified state {latitude, longitude}.
 *
=======
use Modules\Geo\Filament\Forms\Components\Contracts\CoordinatePickerArrayShapes;
use Modules\Geo\Filament\Forms\Components\CoordinatePickerHelpers;

/**
 * Shared Filament field behaviour for map/coordinate pickers.
 *
 * Business logic and typed array shapes live in {@see CoordinatePickerHelpers}
 * (concrete class): PHPStan L10 does not reliably keep iterable value types on
 * large trait method bodies. Consumers implement
 * {@see CoordinatePickerArrayShapes}
 * so class-context analysis keeps the shapes. Keep #[Exposed]/#[Renderless] wrappers here.
 *
 * Always `use` CoordinatePickerHelpers: an unqualified call resolves under
 * Traits\ and becomes class.notFound (× every consumer component).
 *
 * Rule: no "Default" prefixes for configuration methods.
 * Rule: unified state `{latitude, longitude}`.
 *
 * @see Modules/Geo/docs/geo-sync-marker-repair.md
>>>>>>> laraxot/dev
 */
trait HasCoordinatePicker
{
    protected ?string $latitude = null;

    protected ?string $longitude = null;

    protected ?float $centerLatitude = null;

    protected ?float $centerLongitude = null;

    protected int $zoom = 13;

    protected string $height = '400px';

    protected bool $hasReverseGeocoding = true;

    protected string $latitudeColumn = 'latitude';

    protected string $longitudeColumn = 'longitude';

    protected bool $geolocateWhenEmpty = false;

    /** Mostra il pannello ricerca indirizzi sul componente Lit (MapPicker / GeopointPicker / …). */
    protected bool $searchVisible = true;

<<<<<<< HEAD
    protected function setUpCoordinatePicker(): void
    {
        $this->default(['latitude' => null, 'longitude' => null]);
        // Note: Removed $this->dehydrated(false) to allow location data to be saved.
        // The component now properly persists coordinates to the form state.
=======
    /**
     * Hydrates the composite latitude/longitude state from the bound model.
     *
     * @see ../../../../../docs/coordinate-picker-purpose.md
     */
    protected function setUpCoordinatePicker(): void
    {
        $this->default(['latitude' => null, 'longitude' => null]);
>>>>>>> laraxot/dev

        $this->afterStateHydrated(static function (self $component, mixed $state): void {
            if (\is_array($state) && isset($state['latitude'], $state['longitude'])) {
                return;
            }

            $record = $component->getRecord();
            if ($record instanceof Model) {
                $component->state([
                    'latitude' => CoordinatePickerHelpers::normalizeCoordinate($record->getAttribute($component->getLatitudeColumn())),
                    'longitude' => CoordinatePickerHelpers::normalizeCoordinate($record->getAttribute($component->getLongitudeColumn())),
                ]);

                return;
            }

            // No coordinates available yet: keep nulls and let the UI decide how to center
            // (e.g. geolocation when enabled, otherwise a JS-level fallback).
            $component->state(['latitude' => null, 'longitude' => null]);
        });
    }

    public function latitudeColumn(string $column): static
    {
        $this->latitudeColumn = $column;

        return $this;
    }

    public function longitudeColumn(string $column): static
    {
        $this->longitudeColumn = $column;

        return $this;
    }

    public function zoom(int $zoom): static
    {
        $this->zoom = $zoom;

        return $this;
    }

    /**
<<<<<<< HEAD
     * @param float|array{latitude?: float|int|string, lat?: float|int|string, longitude?: float|int|string, lng?: float|int|string} $latitude
=======
     * Set the initial map center.
     * Supports both center(lat, lng) and center(['lat' => ..., 'lng' => ...]).
     *
     * @param  float|array{latitude?: float|int|string, lat?: float|int|string, longitude?: float|int|string, lng?: float|int|string}  $latitude
     *
     * @see ../../../../../docs/coordinate-picker-purpose.md
>>>>>>> laraxot/dev
     */
    public function center(float|array $latitude, ?float $longitude = null): static
    {
        if (\is_array($latitude)) {
            $centerLatitude = CoordinatePickerHelpers::normalizeCoordinate($latitude['latitude'] ?? $latitude['lat'] ?? null);
            if ($centerLatitude !== null) {
                $this->centerLatitude = $centerLatitude;
            }

            $centerLongitude = CoordinatePickerHelpers::normalizeCoordinate($latitude['longitude'] ?? $latitude['lng'] ?? null);
            if ($centerLongitude !== null) {
                $this->centerLongitude = $centerLongitude;
            }

            return $this;
        }

        $this->centerLatitude = $latitude;
        $this->centerLongitude = $longitude ?? $this->centerLongitude;

        return $this;
    }

    public function reverseGeocoding(bool $condition = true): static
    {
        $this->hasReverseGeocoding = $condition;

        return $this;
    }

    public function height(string $height): static
    {
        $this->height = $height;

        return $this;
    }

    public function geolocateWhenEmpty(bool $condition = true): static
    {
        $this->geolocateWhenEmpty = $condition;

        return $this;
    }

    public function showSearch(bool $visible = true): static
    {
        $this->searchVisible = $visible;

        return $this;
    }

    public function isSearchVisible(): bool
    {
        return $this->searchVisible;
    }

    public function getLatitudeColumn(): string
    {
        return $this->latitudeColumn;
    }

    public function getLongitudeColumn(): string
    {
        return $this->longitudeColumn;
    }

    public function getZoom(): int
    {
        return $this->zoom;
    }

    /** Centro esplicito del campo (`center()`): se manca la mappa si centra sull'utente o sulla vista di partenza (`getMapDefaultView()`). */
    public function getCenterLatitude(): ?float
    {
        return $this->centerLatitude;
    }

    public function getCenterLongitude(): ?float
    {
        return $this->centerLongitude;
    }

    /**
<<<<<<< HEAD
     * @return array{lat: float, lng: float, zoom: int}
     */
    public function getMapDefaultView(): array
    {
        $view = self::mapDefaultViewInput(config('geo.config.map.default_view'));
        $lat = $view === null ? null : CoordinatePickerHelpers::normalizeCoordinate($view['lat']);
        $lng = $view === null ? null : CoordinatePickerHelpers::normalizeCoordinate($view['lng']);
        $zoom = $view === null ? null : CoordinatePickerHelpers::normalizeCoordinate($view['zoom']);
=======
     * Vista di partenza della mappa quando non c'e' un punto: territorio dell'ente (`geo.config.map.default_view`), mai il mondo.
     * Un valore non valido (env sbagliata, config in cache vecchia) ricade sulla panoramica d'Italia: la pagina non si rompe.
     * Il nome evita `getDefaultView()`, che in Filament e' la vista Blade del componente.
     *
     * @return array{lat: float, lng: float, zoom: int}
     *
     * @see ../../../../../docs/coordinate-picker-purpose.md
     * @see CoordinatePickerArrayShapes::getMapDefaultView()
     */
    public function getMapDefaultView(): array
    {
        $configuredView = config('geo.config.map.default_view');
        if (! \is_array($configuredView)) {
            $view = null;
        } else {
            /** @var array<string, mixed> $configuredView */
            $view = CoordinatePickerHelpers::mapDefaultViewInput($configuredView);
        }
        $lat = $view === null ? null : CoordinatePickerHelpers::normalizeCoordinate($view['lat']);
        $lng = $view === null ? null : CoordinatePickerHelpers::normalizeCoordinate($view['lng']);
        $rawZoom = $view === null ? null : $view['zoom'];
        $zoom = is_numeric($rawZoom) ? (float) $rawZoom : null;
>>>>>>> laraxot/dev

        if ($lat === null || $lng === null || $zoom === null
            || abs($lat) > 90 || abs($lng) > 180 || $zoom !== floor($zoom) || $zoom < 1 || $zoom > 19) {
            return ['lat' => 42.5, 'lng' => 12.5, 'zoom' => 6];
        }

        return ['lat' => $lat, 'lng' => $lng, 'zoom' => (int) $zoom];
    }

    public function hasReverseGeocoding(): bool
    {
        return $this->hasReverseGeocoding;
    }

    public function getHeight(): string
    {
        return $this->height;
    }

    public function getGeolocateWhenEmpty(): bool
    {
        return $this->geolocateWhenEmpty;
    }

<<<<<<< HEAD
    public function getLatitude(): ?float
    {
        return self::normalizeStateCoordinate($this->getState(), 'latitude');
    }

    public function getLongitude(): ?float
    {
        return self::normalizeStateCoordinate($this->getState(), 'longitude');
    }

    /**
     * @return list<array<string, mixed>>
=======
    /**
     * Reads and normalizes the latitude from the composite picker state.
     *
     * @see ../../../../../docs/coordinate-picker-purpose.md
     */
    public function getLatitude(): ?float
    {
        $state = $this->getState();
        if (! \is_array($state)) {
            return null;
        }

        /** @var array<string, mixed> $state */
        return CoordinatePickerHelpers::normalizeCoordinate($state['latitude'] ?? null);
    }

    /**
     * Reads and normalizes the longitude from the composite picker state.
     *
     * @see ../../../../../docs/coordinate-picker-purpose.md
     */
    public function getLongitude(): ?float
    {
        $state = $this->getState();
        if (! \is_array($state)) {
            return null;
        }

        /** @var array<string, mixed> $state */
        return CoordinatePickerHelpers::normalizeCoordinate($state['longitude'] ?? null);
    }

    /**
     * Cerca indirizzi tramite Nominatim lato server (rate limit e User-Agent rispettati).
     * Logica unica in {@see CoordinatePickerHelpers::searchAddress()}, condivisa con XotBaseCoordinateField.
     *
     * @return list<array<string, mixed>>
     *
     * @see ../../../../../docs/coordinate-picker-purpose.md
>>>>>>> laraxot/dev
     */
    #[Exposed]
    #[Renderless]
    public function searchAddress(string $query): array
    {
        return CoordinatePickerHelpers::searchAddress($query);
    }

    /**
<<<<<<< HEAD
     * @return array<string, mixed>|null
=======
     * Geocodifica inversa delle coordinate in un indirizzo strutturato.
     *
     * @return array<string, mixed>|null
     *
     * @see ../../../../../docs/coordinate-picker-purpose.md
>>>>>>> laraxot/dev
     */
    #[Exposed]
    #[Renderless]
    public function reverseGeocode(float $latitude, float $longitude): ?array
    {
        return CoordinatePickerHelpers::reverseGeocode($latitude, $longitude);
    }

    /**
<<<<<<< HEAD
     * @param array<string, mixed> $data
     * @return array<string, mixed>
=======
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     *
     * @see ../../../../../docs/coordinate-picker-purpose.md
>>>>>>> laraxot/dev
     */
    public static function extractCoordinates(array $data, string $field = 'coordinates', string $latColumn = 'latitude', string $lngColumn = 'longitude'): array
    {
        return CoordinatePickerHelpers::extractCoordinates($data, $field, $latColumn, $lngColumn);
    }
<<<<<<< HEAD

    /**
     * @return array{lat: float|int|string, lng: float|int|string, zoom: float|int|string}|null
     */
    private static function mapDefaultViewInput(mixed $view): ?array
    {
        if (! \is_array($view)) {
            return null;
        }

        $lat = $view['lat'] ?? null;
        $lng = $view['lng'] ?? null;
        $zoom = $view['zoom'] ?? null;

        if (! self::isNumericCoordinate($lat)
            || ! self::isNumericCoordinate($lng)
            || ! self::isNumericCoordinate($zoom)) {
            return null;
        }

        return ['lat' => $lat, 'lng' => $lng, 'zoom' => $zoom];
    }

    private static function normalizeStateCoordinate(mixed $state, string $key): ?float
    {
        if (! \is_array($state)) {
            return null;
        }

        $value = $state[$key] ?? null;

        return self::isNumericCoordinate($value)
            ? CoordinatePickerHelpers::normalizeCoordinate($value)
            : null;
    }

    /**
     * @phpstan-assert-if-true float|int|string $value
     */
    private static function isNumericCoordinate(mixed $value): bool
    {
        return \is_int($value) || \is_float($value) || \is_string($value);
    }
=======
>>>>>>> laraxot/dev
}
