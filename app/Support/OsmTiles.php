<?php

declare(strict_types=1);

namespace Modules\Geo\Support;

/**
 * Indirizzo delle tessere OpenStreetMap per le mappe Leaflet: sempre il nostro proxy (rotta `geo.osm.tile`), mai i
 * server di OpenStreetMap. Chiamati dal browser, riceverebbero indirizzo IP e zona guardata di ogni utente (#1315).
 */
final class OsmTiles
{
    /** Modello Leaflet con i segnaposto `{z}`, `{x}` e `{y}`; percorso relativo, quindi stessa origine della pagina. */
    public static function urlTemplate(): string
    {
        // I vincoli della rotta ammettono solo cifre: si genera con zeri e si rimettono i segnaposto.
        $path = route('geo.osm.tile', ['z' => 0, 'x' => 0, 'y' => 0], false);

        return substr($path, 0, -\strlen('0/0/0.png')).'{z}/{x}/{y}.png';
    }
}
