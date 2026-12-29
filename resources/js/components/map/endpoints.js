/**
 * Indirizzi dei servizi OpenStreetMap usati dalle mappe: sempre il proxy sul nostro dominio (config
 * `geo.config.osm_proxy`, rotte api/geo), cosi' il browser non consegna a terzi l'IP di chi guarda la mappa (#1315).
 * Un layout puo' indicare percorsi diversi:
 *   <html data-geo-tile-url="/api/geo/tiles/osm/{z}/{x}/{y}.png" data-geo-nominatim-url="/api/geo/nominatim">
 * (su <html>, non su <body>: i temi tengono il body senza attributi).
 */
const PROXY_TILE_URL = '/api/geo/tiles/osm/{z}/{x}/{y}.png';
const PROXY_NOMINATIM_URL = '/api/geo/nominatim';

function rootData(name) {
    const value = typeof document !== 'undefined' ? document.documentElement?.dataset?.[name] : undefined;

    return typeof value === 'string' && value.trim() !== '' ? value.trim() : null;
}

export function osmTileUrl() {
    return rootData('geoTileUrl') ?? PROXY_TILE_URL;
}

/**
 * @param {'search'|'reverse'} endpoint
 * @returns {URL}
 */
export function nominatimUrl(endpoint) {
    const base = (rootData('geoNominatimUrl') ?? PROXY_NOMINATIM_URL).replace(/\/+$/, '');

    return new URL(`${base}/${endpoint}`, window.location.origin);
}
