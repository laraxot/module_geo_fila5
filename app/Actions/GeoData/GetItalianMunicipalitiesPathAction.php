<?php

declare(strict_types=1);

namespace Modules\Geo\Actions\GeoData;

use Spatie\QueueableAction\QueueableAction;

/**
 * Unico resolver del catalogo dei comuni italiani (module_quaeris_fila5#146).
 *
 * Lo usano `Comune`, `Region`, `Province`, `Locality`, `ComuneJson` (via
 * `GeoJsonModel`), le Actions di gerarchia annidata e `FormatAddressAction`:
 * e' l'unico punto che decide quale file sia il catalogo.
 *
 * Priorita': override `geo.config.comuni_json_path` (test e fixture), altrimenti
 * `comuni-istat.json` (7.904 comuni, formato di matteocontrini/comuni-json:
 * `regione` e `provincia` come {codice, nome}, `cap` come lista). Se il file
 * non c'e' non si ricade sul campione `comuni.json` (4 righe, `regione` come
 * testo): un catalogo mancante deve vedersi vuoto, non come tre regioni.
 */
class GetItalianMunicipalitiesPathAction
{
    use QueueableAction;

    public function execute(): string
    {
        $override = config('geo.config.comuni_json_path');

        return \is_string($override) && $override !== ''
            ? $override
            : module_path('Geo', 'resources/json/comuni-istat.json');
    }
}
