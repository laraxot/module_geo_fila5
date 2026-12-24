<?php

declare(strict_types=1);

namespace Modules\Geo\Models;

use Illuminate\Support\Collection;
use Modules\Geo\Actions\GeoData\GetItalianMunicipalitiesPathAction;

use function Safe\file_get_contents;
use function Safe\filemtime;
use function Safe\filesize;
use function Safe\json_decode;

/**
 * Base model readonly per dati geografici statici (ispirato a Squire).
 * Carica e cache-izza i dati da json.
 */
abstract class GeoJsonModel
{
    /**
     * Percorso relativo al file json. Vuoto (default) = catalogo nazionale
     * risolto da `GetItalianMunicipalitiesPathAction`, l'unico punto che
     * decide quale sia il catalogo dei comuni (#146). Una sottoclasse puo'
     * impostarlo per leggere un file diverso dal catalogo.
     */
    protected static string $jsonFile = '';

    /**
     * Restituisce tutti i dati come collection.
     */
    /**
     * @return Collection<int, array<string, mixed>>
     */
    public static function all(): Collection
    {
        return static::loadData();
    }

    /**
     * Filtra la collection per chiave/valore.
     *
     * @param  string|int|bool|null  $value
     * @return Collection<int, array<string, mixed>>
     */
    public static function where(string $key, mixed $value): Collection
    {
        /** @var Collection<int, array<string, mixed>> $all */
        $all = static::all();

        return $all->where($key, $value);
    }

    /**
     * Impronta del catalogo corrente: path, mtime e dimensione, come la
     * cache codici di `ComuneIstatCode`. D71 (#146): la chiave era il
     * solo path con `rememberForever`, quindi un catalogo aggiornato in
     * loco non veniva mai riletto e questa gerarchia divergeva per
     * sempre da `Comune`, che segue il file.
     */
    protected static function catalogCacheStamp(): string
    {
        $path = static::$jsonFile !== ''
            ? module_path('Geo', static::$jsonFile)
            : app(GetItalianMunicipalitiesPathAction::class)->execute();
        try {
            $stamp = is_file($path) ? filemtime($path).'|'.filesize($path) : 'missing';
        } catch (\Throwable) {
            $stamp = 'missing';
        }

        return md5($path.'|'.$stamp);
    }

    /**
     * Carica e cache-izza i dati dal file json.
     *
     * @return Collection<int, array<string, mixed>>
     */
    protected static function loadData(): Collection
    {
        $path = static::$jsonFile !== ''
            ? module_path('Geo', static::$jsonFile)
            : app(GetItalianMunicipalitiesPathAction::class)->execute();
        $cacheKey = 'geo_comuni_json_'.static::catalogCacheStamp();

        /** @var array<int, array<string, mixed>>|mixed $data */
        $data = cache()->rememberForever($cacheKey, fn () => json_decode(file_get_contents($path), true));

        if (! is_array($data)) {
            /** @var Collection<int, array<string, mixed>> $emptyResult */
            $emptyResult = collect();

            return $emptyResult;
        }

        /** @var Collection<int, array<string, mixed>> $result */
        $result = collect($data)->values();

        return $result;
    }
}
