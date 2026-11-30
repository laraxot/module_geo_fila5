<?php

declare(strict_types=1);

namespace Modules\Geo\Models\Traits;

use Illuminate\Database\Eloquent\Builder;
<<<<<<< HEAD
use Illuminate\Database\Eloquent\Model;

/**
 * @template TModel of Model
 */
trait GeographicalScopes
{
    private const string DISTANCE_SQL = '6371 * acos(cos(radians(?)) * cos(radians(latitude)) * cos(radians(longitude) - radians(?)) + sin(radians(?)) * sin(radians(latitude)))';

    private const string SELECT_DISTANCE_SQL = '*, 6371 * acos(cos(radians(?)) * cos(radians(latitude)) * cos(radians(longitude) - radians(?)) + sin(radians(?)) * sin(radians(latitude))) AS distance';

    private const string SELECT_DISTANCE_WITH_COLUMNS_SQL = '6371 * acos(cos(radians(?)) * cos(radians(latitude)) * cos(radians(longitude) - radians(?)) + sin(radians(?)) * sin(radians(latitude))) AS distance';

=======

trait GeographicalScopes
{
>>>>>>> laraxot/dev
    /**
     * Scope per calcolare la distanza (km, Haversine) da un punto: espone la colonna `distance`.
     *
     * `*` si aggiunge solo se la query non ha gia' colonne: `*, expr` dopo altre colonne e' un syntax error
     * su MariaDB (stessa regola di GeoTrait::scopeWithDistance).
     *
<<<<<<< HEAD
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
=======
     * @param  Builder<static>  $query
     * @return Builder<static>
     */
    public function scopeWithDistance(Builder $query, float $latitude, float $longitude): Builder
    {
        $prefix = empty($query->getQuery()->columns) ? '*, ' : '';

        return $query->selectRaw(
            $prefix.$this->distanceSql().' AS distance',
            [$latitude, $longitude, $latitude],
        );
>>>>>>> laraxot/dev
    }

    /**
     * Scope per ordinare i risultati per distanza da un punto.
     *
<<<<<<< HEAD
     * @param  Builder<TModel>  $query
     * @return Builder<TModel>
     */
    public function scopeOrderByDistance(Builder $query, float $latitude, float $longitude): Builder
    {
        return $query->orderByRaw(self::DISTANCE_SQL, [$latitude, $longitude, $latitude]);
=======
     * @param  Builder<static>  $query
     * @return Builder<static>
     */
    public function scopeOrderByDistance(Builder $query, float $latitude, float $longitude): Builder
    {
        return $query->orderByRaw($this->distanceSql(), [$latitude, $longitude, $latitude]);
    }

    /**
     * Formula di Haversine con tre segnaposto (latitudine, longitudine, latitudine): i valori vanno
     * sempre passati come binding, mai interpolati nel testo SQL.
     *
     * @return literal-string
     */
    protected function distanceSql(): string
    {
        return '6371 * acos(cos(radians(?)) * cos(radians(latitude)) * cos(radians(longitude) - radians(?)) + sin(radians(?)) * sin(radians(latitude)))';
>>>>>>> laraxot/dev
    }
}
