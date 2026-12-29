<?php

declare(strict_types=1);

namespace Modules\Geo\Infrastructure\Config;

use Modules\Geo\Actions\GeoData\GetItalianMunicipalitiesPathAction;

use function Safe\filemtime;
use function Safe\filesize;

/**
 * Config condivisa dati geografici (cache). Il catalogo dei comuni lo decide
 * `GetItalianMunicipalitiesPathAction`, unico resolver (module_quaeris_fila5#146).
 * Non e' una QueueableAction: costanti infrastrutturali (ex app/Support).
 */
final class GeoDataConfig
{
    /** Durata cache in secondi (24 ore). */
    public const int CACHE_TTL = 86400;

    public const string CACHE_KEY_REGIONS = 'geo.regions';

    /** Pattern sprintf: codice regione. */
    public const string CACHE_KEY_PROVINCES = 'geo.provinces.%s';

    /** Pattern sprintf: codice provincia. */
    public const string CACHE_KEY_CITIES = 'geo.cities.%s';

    /** Pattern sprintf: codice provincia, codice citta'. */
    public const string CACHE_KEY_CAP = 'geo.cap.%s.%s';

    /**
     * Chiave cache legata all'impronta del catalogo (D84, #146): le
     * chiavi statiche tenevano regioni/province/citta'/CAP del catalogo
     * precedente per 24 ore dopo un aggiornamento in loco, mentre
     * ComuneJson (D71) rileggeva subito: le due gerarchie divergevano
     * sullo stesso file. Stessa impronta path+mtime+dimensione.
     */
    public static function key(string $pattern, string ...$args): string
    {
        $base = $args === [] ? $pattern : sprintf($pattern, ...$args);

        return $base.'.'.self::catalogStamp();
    }

    private static function catalogStamp(): string
    {
        try {
            $path = app(GetItalianMunicipalitiesPathAction::class)->execute();
            $stamp = is_file($path) ? filemtime($path).'|'.filesize($path) : 'missing';
        } catch (\Throwable) {
            $path = '';
            $stamp = 'missing';
        }

        return hash('sha256', $path.'|'.$stamp);
    }
}
