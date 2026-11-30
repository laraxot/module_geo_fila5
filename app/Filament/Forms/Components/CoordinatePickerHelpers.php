<?php

declare(strict_types=1);

namespace Modules\Geo\Filament\Forms\Components;

use Illuminate\Support\Facades\Http;
<<<<<<< HEAD
use Modules\Xot\Actions\Cast\SafeStringCastAction;

/**
 * Typed UI helpers for {@see XotBaseCoordinateField}.
 *
 * Extracted from the field trait so PHPStan L10 sees array generics on a
 * concrete coordinate-picker helper without turning UI behavior into an
 * application action.
=======
use Modules\Geo\Filament\Forms\Components\Traits\HasCoordinatePicker;
use Modules\Xot\Actions\Cast\SafeStringCastAction;

/**
 * Single source for Nominatim search/reverse + coordinate normalize/extract.
 *
 * Used by {@see XotBaseCoordinateField} and {@see HasCoordinatePicker}
 * (thin #[Exposed] wrappers). Concrete class keeps array generics for PHPStan L10;
 * large trait bodies lose iterable value types.
 *
 * Nominatim is queried server-side (never from the browser) to respect its
 * rate-limiting and User-Agent policies. These are UI helpers for the field,
 * deliberately not an application action.
 *
 * @see Modules/Geo/docs/geo-sync-marker-repair.md
>>>>>>> laraxot/dev
 */
final class CoordinatePickerHelpers
{
    /**
     * @param  array{latitude?: float|int|string, lat?: float|int|string, longitude?: float|int|string, lng?: float|int|string}  $center
     */
    public static function resolveCenterLatitude(array $center, float $default): float
    {
        $lat = $center['latitude'] ?? $center['lat'] ?? null;

        return is_numeric($lat) ? (float) $lat : $default;
    }

    /**
     * @param  array{latitude?: float|int|string, lat?: float|int|string, longitude?: float|int|string, lng?: float|int|string}  $center
     */
    public static function resolveCenterLongitude(array $center, float $default): float
    {
        $lng = $center['longitude'] ?? $center['lng'] ?? null;

        return is_numeric($lng) ? (float) $lng : $default;
    }

    /**
     * @return list<array<string, mixed>>
     */
    public static function searchAddress(string $query): array
    {
        if (\strlen(trim($query)) < 3) {
            return [];
        }

        try {
            $appName = SafeStringCastAction::cast(config('app.name', 'Laraxot'));
            $appUrl = SafeStringCastAction::cast(config('app.url', 'localhost'));
            $response = Http::withHeaders([
                'User-Agent' => \sprintf('%s/1.0 (%s)', $appName, $appUrl),
            ])
                ->timeout(10)
                ->get('https://nominatim.openstreetmap.org/search', [
                    'q' => $query,
                    'format' => 'json',
                    'addressdetails' => 1,
                    'limit' => 5,
                ]);

            if (! $response->successful()) {
                return [];
            }

            $data = $response->json();

            if (! \is_array($data)) {
                return [];
            }

            $filtered = array_values(array_filter($data, static fn (mixed $item): bool => \is_array($item)));

            /** @var list<array<string, mixed>> $results */
            $results = [];
            foreach ($filtered as $item) {
                if (! \is_array($item)) {
                    continue;
                }

                /** @var array<string, mixed> $row */
                $row = $item;
                $results[] = $row;
            }

            return $results;
        } catch (\Throwable) {
            return [];
        }
    }

    /**
     * @return array<string, mixed>|null
<<<<<<< HEAD
=======
     *
     * @see Modules/Geo/docs/adr/0002-geocoding-preferred-provider-with-fallback.md
>>>>>>> laraxot/dev
     */
    public static function reverseGeocode(float $latitude, float $longitude): ?array
    {
        try {
            $response = Http::withHeaders([
                'User-Agent' => 'Laraxot/1.0',
            ])
                ->get('https://nominatim.openstreetmap.org/reverse', [
                    'lat' => $latitude,
                    'lon' => $longitude,
                    'format' => 'jsonv2',
                    'addressdetails' => 1,
                    'zoom' => 18,
                ]);

            if (! $response->successful()) {
                return null;
            }

<<<<<<< HEAD
            $data = $response->json();
            if (! \is_array($data)) {
                return null;
            }

            /** @var array<string, mixed> $address */
            $address = $data['address'] ?? [];
            if (! \is_array($address)) {
                $address = [];
            }

            return [
                'display_name' => \is_string($data['display_name'] ?? null) ? $data['display_name'] : '',
                'address' => \is_string($data['display_name'] ?? null) ? $data['display_name'] : '',
=======
            $json = $response->json();
            if (! \is_array($json)) {
                return null;
            }

            /** @var array<string, mixed> $data */
            $data = $json;

            $rawAddress = $data['address'] ?? [];
            /** @var array<string, mixed> $address */
            $address = \is_array($rawAddress) ? $rawAddress : [];

            /** @var list<mixed>|null $boundingBox */
            $boundingBox = isset($data['boundingbox']) && \is_array($data['boundingbox'])
                ? array_values($data['boundingbox'])
                : null;

            return [
                'display_name' => \is_string($data['display_name'] ?? null) ? $data['display_name'] : '',
                'address' => $address,
>>>>>>> laraxot/dev
                'provider' => 'nominatim',
                'place_id' => $data['place_id'] ?? null,
                'osm_type' => $data['osm_type'] ?? null,
                'osm_id' => $data['osm_id'] ?? null,
                'licence' => $data['licence'] ?? null,
                'importance' => is_numeric($data['importance'] ?? null) ? (float) $data['importance'] : null,
                'type' => $data['type'] ?? null,
                'class' => $data['category'] ?? $data['class'] ?? null,
<<<<<<< HEAD
                'boundingbox' => isset($data['boundingbox']) && \is_array($data['boundingbox']) ? $data['boundingbox'] : null,
=======
                'boundingbox' => $boundingBox,
>>>>>>> laraxot/dev
                'street' => self::firstString($address, ['road', 'pedestrian', 'footway', 'path', 'residential', 'highway']),
                'street_number' => self::firstString($address, ['house_number', 'street_number']),
                'zip' => self::firstString($address, ['postcode']),
                'postcode' => self::firstString($address, ['postcode']),
                'city' => self::firstString($address, ['city', 'town', 'village', 'municipality', 'hamlet', 'county']),
                'suburb' => self::firstString($address, ['suburb', 'neighbourhood', 'quarter', 'city_district']),
                'province' => self::firstString($address, ['province', 'county', 'state_district']),
                'state' => self::firstString($address, ['state', 'region']),
                'country' => self::firstString($address, ['country']),
                'country_code' => self::firstString($address, ['country_code']),
                'structured' => [
                    'road' => self::firstString($address, ['road', 'pedestrian', 'footway', 'path', 'residential', 'highway']),
                    'house_number' => self::firstString($address, ['house_number', 'street_number']),
                    'city' => self::firstString($address, ['city', 'town', 'village', 'municipality', 'county']),
                    'postcode' => self::firstString($address, ['postcode']),
                    'state' => self::firstString($address, ['state', 'region']),
                    'country' => self::firstString($address, ['country']),
                    'city_district' => self::firstString($address, ['city_district', 'suburb', 'neighbourhood', 'quarter']),
                ],
                'address_details' => $address,
                'raw' => $data,
            ];
        } catch (\Throwable) {
            return null;
        }
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    public static function extractCoordinates(array $data, string $field = 'coordinates', string $latColumn = 'latitude', string $lngColumn = 'longitude'): array
    {
        $coordinates = $data[$field] ?? null;
        if (\is_array($coordinates)) {
<<<<<<< HEAD
=======
            /** @var array<string, mixed> $coordinates */
>>>>>>> laraxot/dev
            $data[$latColumn] = self::normalizeCoordinate($coordinates['latitude'] ?? null);
            $data[$lngColumn] = self::normalizeCoordinate($coordinates['longitude'] ?? null);
        }

        return $data;
    }

    public static function normalizeCoordinate(mixed $value): ?float
    {
        if ($value === null || $value === '') {
            return null;
        }

        return is_numeric($value) ? (float) $value : null;
    }

    /**
<<<<<<< HEAD
=======
     * Validates the configuration boundary before the view is normalized.
     *
     * Lives here (not on the trait): PHPStan L10 drops iterable value types on
     * private trait methods when analysed in class context.
     *
     * @param  array<string, mixed>  $view
     * @return array{lat: float|int|string, lng: float|int|string, zoom: float|int|string}|null
     *
     * @see Modules/Geo/docs/coordinate-picker-purpose.md
     */
    public static function mapDefaultViewInput(array $view): ?array
    {
        $lat = $view['lat'] ?? null;
        $lng = $view['lng'] ?? null;
        $zoom = $view['zoom'] ?? null;

        if (! is_numeric($lat) || ! is_numeric($lng) || ! is_numeric($zoom)) {
            return null;
        }

        return ['lat' => $lat, 'lng' => $lng, 'zoom' => $zoom];
    }

    /**
>>>>>>> laraxot/dev
     * @param  array<string, mixed>  $data
     * @param  list<string>  $keys
     */
    private static function firstString(array $data, array $keys): string
    {
        foreach ($keys as $key) {
            if (! \is_string($key)) {
                continue;
            }

            $value = $data[$key] ?? null;
            if (\is_string($value) && trim($value) !== '') {
                return $value;
            }
        }

        return '';
    }
}
