<?php

declare(strict_types=1);

namespace Modules\Geo\Models\Traits;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

/**
 * @template TModel of Model
 */
trait GeographicalScopes
{
    private const string DISTANCE_SQL = '6371 * acos(cos(radians(?)) * cos(radians(latitude)) * cos(radians(longitude) - radians(?)) + sin(radians(?)) * sin(radians(latitude)))';

    private const string SELECT_DISTANCE_SQL = '*, 6371 * acos(cos(radians(?)) * cos(radians(latitude)) * cos(radians(longitude) - radians(?)) + sin(radians(?)) * sin(radians(latitude))) AS distance';

    private const string SELECT_DISTANCE_WITH_COLUMNS_SQL = '6371 * acos(cos(radians(?)) * cos(radians(latitude)) * cos(radians(longitude) - radians(?)) + sin(radians(?)) * sin(radians(latitude))) AS distance';

    /**
     * Scope per calcolare la distanza (km, Haversine) da un punto: espone la colonna `distance`.
     *
     * `*` si aggiunge solo se la query non ha gia' colonne: `*, expr` dopo altre colonne e' un syntax error
     * su MariaDB (stessa regola di GeoTrait::scopeWithDistance).
     *
     * @param  Builder<TModel>  $query
     * @return Builder<TModel>
     */
    public function scopeWithDistance(Builder $query, float $latitude, float $longitude): Builder
    {
        $bindings = [$latitude, $longitude, $latitude];

        if (empty($query->getQuery()->columns)) {
            return $query->selectRaw(self::SELECT_DISTANCE_SQL, $bindings);
        }

        return $query->selectRaw(self::SELECT_DISTANCE_WITH_COLUMNS_SQL, $bindings);
    }

    /**
     * Scope per ordinare i risultati per distanza da un punto.
     *
     * @param  Builder<TModel>  $query
     * @return Builder<TModel>
     */
    public function scopeOrderByDistance(Builder $query, float $latitude, float $longitude): Builder
    {
        return $query->orderByRaw(self::DISTANCE_SQL, [$latitude, $longitude, $latitude]);
    }
}
