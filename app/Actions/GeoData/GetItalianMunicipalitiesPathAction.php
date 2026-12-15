<?php

declare(strict_types=1);

namespace Modules\Geo\Actions\GeoData;

use Spatie\QueueableAction\QueueableAction;

/**
 * L'unico punto che dice qual e' il file del catalogo dei comuni (module_quaeris_fila5#146).
 *
 * Lo leggono Comune, Region, Province, Locality e FormatAddressAction. `comuni-istat.json` e' l'elenco completo
 * (7.904 comuni, formato di matteocontrini/comuni-json: `regione` e `provincia` come {codice, nome}, `cap` come
 * lista). Il file puo' essere cambiato con `geo.comuni_json_path` (i test). Se il file non c'e' non si ricade sul
 * piccolo `comuni.json` (4 righe, `regione` come testo): con quello un catalogo mancante sembrava presente e
 * proponeva 3 regioni. Il chiamante vede un catalogo vuoto.
 */
class GetItalianMunicipalitiesPathAction
{
    use QueueableAction;

    public function execute(): string
    {
        $override = config('geo.comuni_json_path');

        return \is_string($override) && $override !== ''
            ? $override
            : module_path('Geo', 'resources/json/comuni-istat.json');
    }
}
