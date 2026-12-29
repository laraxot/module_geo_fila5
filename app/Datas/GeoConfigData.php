<?php

declare(strict_types=1);

namespace Modules\Geo\Datas;

use Modules\Geo\Actions\Osm\QueryNominatimAction;
use Modules\Xot\Datas\Concerns\MakesFromTenantConfig;
use Spatie\LaravelData\Data;

/**
 * Impostazioni di Geo del tenant corrente (`config/{tenant}/geo.php`), dalla pagina Impostazioni di Geo.
 *
 * Prima c'era solo `enabled`, che nessun codice leggeva: la pagina mostrava un interruttore senza effetto.
 *
 * @see QueryNominatimAction
 * @see Modules/Geo/docs/contracts/query-nominatim-action.md
 */
final class GeoConfigData extends Data
{
    use MakesFromTenantConfig;

    /** Ricerca di un indirizzo completo presso i fornitori di mappe: spenta, non ne viene chiamato nessuno. */
    public bool $enabled = true;

    /**
     * Ricerche di indirizzi non in cache che un client (IP) puo' fare al minuto attraverso il proxy Nominatim, prima del
     * posto globale da 1 al secondo. Era una chiave fissa della config del modulo.
     */
    public int $nominatim_per_client_per_minute = 10;
}
