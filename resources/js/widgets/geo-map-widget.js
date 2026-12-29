import { LitElement, css, html, unsafeCSS } from 'lit';
import L from 'leaflet';
// leaflet.markercluster 2.x e' un modulo ES: non aggiunge piu' `L.markerClusterGroup` a Leaflet,
// la classe si importa per nome (#1284).
import { MarkerClusterGroup } from 'leaflet.markercluster';
import '../opening_hours+deps.min.js';
import { osmTileUrl } from '../components/map/endpoints.js';
import leafletCss from 'leaflet/dist/leaflet.css?inline';
// La 2.x non distribuisce piu' `dist/MarkerCluster.css` (animazioni e linee dello spiderfy): si usa
// la copia del modulo. Le icone dei gruppi sono disegnate da createClusterIcon(), quindi
// MarkerCluster.Default.css non serve (#1284).
import markerClusterCss from '../../css/MarkerCluster.css?inline';

const HOF_ICON = new URL('../../img/hof.png', import.meta.url).href;
const MARKT_ICON = new URL('../../img/markt.png', import.meta.url).href;
const AUTOMAT_ICON = new URL('../../img/automat.png', import.meta.url).href;
const IMKER_ICON = new URL('../../img/imker.png', import.meta.url).href;

const CATEGORY_IMAGES = {
    farm: HOF_ICON,
    marketplace: MARKT_ICON,
    vending_machine: AUTOMAT_ICON,
    beekeeper: IMKER_ICON,
};

class GeoMapWidgetElement extends LitElement {
    static styles = css`
        ${unsafeCSS(leafletCss)}
        ${unsafeCSS(markerClusterCss)}

        geo-map-widget {
            display: block;
            color: #222;
            font-family: Verdana, Geneva, Tahoma, sans-serif;
        }

        .geo-map {
            position: relative;
            min-height: 48rem;
            border: 1px solid #d1d5db;
            overflow: hidden;
            background: #fff;
        }













        .map {
            min-height: 48rem;
        }





        .popup-headline {
            width: 100%;
            background: #4ca7ce;
        }

        .popup-headline h1 {
            margin: 0;
            padding: 8px 40px 8px 8px;
            font-size: 20px;
            color: #f2f2f2;
            text-align: center;
            background: #4ca7ce;
        }

        .leaflet-popup-content-wrapper {
            border-radius: 0;
            font-size: 10px;
            padding: 0;
            overflow: hidden;
        }

        .leaflet-popup-content {
            margin: 0;
        }

        .popup-wrapper {
            padding: 8px;
        }

        .popup-address {
            float: left;
            max-width: 110px;
            margin-bottom: 6px;
        }

        .popup-links {
            float: right;
            padding: 2px;
            border-left: 2px solid #4ca7ce;
        }

        .popup-times,
        .popup-table {
            clear: both;
            margin-bottom: 6px;
        }

        .popup-table table {
            width: 100%;
            min-width: 250px;
            font-size: 10px;
            overflow-wrap: break-word;
        }

        .popup-table th {
            color: white;
            background-color: #4ca7ce;
        }

        .popup-table td {
            padding: 2px;
            text-align: left;
        }

        .popup-table tr:nth-child(even) {
            background-color: #f2f2f2;
        }

        .popup-button {
            display: inline-block;
            padding: 4px;
            margin: 4px;
            font-size: 10px;
            font-weight: bold;
            line-height: 30px;
            color: #f2f2f2;
            text-decoration: none;
            background: #4ca7ce;
        }

        .circle {
            display: grid;
            place-items: center;
            min-width: 80px;
            min-height: 80px;
            padding: 4px;
            font-family: Verdana, Geneva, Tahoma, sans-serif;
            font-size: 16px;
            line-height: 1;
            color: #f2f2f2;
            text-align: center;
            background: #4ca7ce;
            border: 3px solid #f2f2f2;
            border-radius: 100px / 100px;
            opacity: 0.8;
        }

        .cluster-icons {
            padding-top: 2px;
        }

        .cluster-icons img {
            height: 14px;
            margin: 0 1px;
        }


        @media (max-width: 900px) {
            .geo-map,
            .map {
                min-height: 42rem;
            }
        }
    `;

    constructor() {
        super();
        this.geoDataset = { type: 'FeatureCollection', features: [] };
        this.config = {};
        this.map = null;
        this.markers = null;
        this.streetLayer = null;
        this.satelliteLayer = null;
        this.resizeObserver = null;
    }

    // Light DOM: Leaflet lavora sul DOM della pagina. Gli stili statici di Lit valgono solo nello
    // shadow DOM, quindi si aggiungono una volta al <head>.
    createRenderRoot() {
        if (!document.getElementById('geo-map-widget-styles')) {
            const style = document.createElement('style');
            style.id = 'geo-map-widget-styles';
            style.textContent = GeoMapWidgetElement.styles.cssText;
            document.head.append(style);
        }

        return this;
    }

    connectedCallback() {
        super.connectedCallback();
        this.geoDataset = this.readJsonAttribute('data-dataset');
        this.config = this.readJsonAttribute('data-config');
        popupLabels = { ...popupLabels, ...(this.config.labels ?? {}) };
    }

    render() {
        return html`
            <div class="geo-map">
                <div id="map" class="map"></div>
            </div>
        `;
    }

    firstUpdated() {
        this.initializeMap();
        this.observeResize();
    }

    disconnectedCallback() {
        this.resizeObserver?.disconnect();
        this.map?.remove();
        this.map = null;
        super.disconnectedCallback();
    }

    readJsonAttribute(name) {
        const rawValue = this.getAttribute(name);

        if (!rawValue) {
            return {};
        }

        try {
            return JSON.parse(rawValue);
        } catch {
            return {};
        }
    }


    initializeMap() {
        const canvas = this.querySelector('#map');
        const center = this.getInitialCenter();

        this.streetLayer = L.tileLayer(osmTileUrl(), {
            maxZoom: 19,
            attribution: '&copy; <a href="http://www.openstreetmap.org/copyright">OpenStreetMap</a>',
        });

        this.satelliteLayer = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', {
            attribution: 'Tiles &copy; Esri',
            maxZoom: 19,
        });

        this.map = L.map(canvas, {
            center,
            zoom: this.config.defaultZoom ?? 6,
            minZoom: 2,
            maxZoom: 18,
            zoomControl: false,
        });

        this.streetLayer.addTo(this.map);
        this.markers = new MarkerClusterGroup({
            spiderfyOnMaxZoom: true,
            maxClusterRadius: (zoom) => (zoom < 12 ? 80 : 45),
            showCoverageOnHover: true,
            zoomToBoundsOnClick: true,
            removeOutsideVisibleBounds: true,
            iconCreateFunction: (cluster) => this.createClusterIcon(cluster),
        });

        this.createFeatureLayers();
        this.map.addLayer(this.markers);
        this.installPermalink();
        this.installLocateControl();

        L.control.scale({ position: 'topright' }).addTo(this.map);
        const layersControl = L.control.layers(
            {
                OpenStreetMap: this.streetLayer,
                [popupLabels.satellite]: this.satelliteLayer,
            },
            {
                [popupLabels.markers]: this.markers,
            },
        ).addTo(this.map);
        // Leaflet scrive «Layers» e non ha un'opzione per cambiarlo.
        const layersToggle = layersControl.getContainer().querySelector('.leaflet-control-layers-toggle');
        layersToggle.title = popupLabels.layers;
        layersToggle.setAttribute('aria-label', popupLabels.layers);
        L.control.zoom({
            position: 'bottomright',
            zoomInTitle: popupLabels.zoom_in,
            zoomOutTitle: popupLabels.zoom_out,
        }).addTo(this.map);

        this.map.on('popupopen', (event) => {
            const divmap = this.querySelector('#map');
            event.popup.options.maxHeight = 0.8 * divmap.offsetHeight;
            event.popup.options.maxWidth = 0.95 * divmap.offsetWidth;
            event.popup.update();
        });
    }

    installPermalink() {
        let shouldWriteHash = true;
        const initialLocation = readPermalinkState();

        if (initialLocation !== null) {
            this.map.setView(initialLocation.center, initialLocation.zoom);
        }

        this.map.on('moveend', () => {
            if (!shouldWriteHash) {
                shouldWriteHash = true;

                return;
            }

            const center = this.map.getCenter();
            window.history.replaceState(
                {
                    zoom: this.map.getZoom(),
                    center,
                },
                'map',
                `#${round5(center.lat)},${round5(center.lng)},${this.map.getZoom()}z`,
            );
        });

        window.addEventListener('popstate', (event) => {
            if (event.state !== null) {
                shouldWriteHash = false;
                this.map.setView(event.state.center, event.state.zoom);
            }
        });
    }

    installLocateControl() {
        const LocateControl = L.Control.extend({
            options: { position: 'bottomright' },
            onAdd: (map) => {
                const container = L.DomUtil.create('div', 'leaflet-bar leaflet-control');
                const button = L.DomUtil.create('a', 'leaflet-bar-part leaflet-bar-part-single', container);
                button.href = '#';
                button.title = popupLabels.locate;
                button.setAttribute('role', 'button');
                button.setAttribute('aria-label', popupLabels.locate);
                button.innerHTML = '&#9678;';

                L.DomEvent.on(button, 'click', L.DomEvent.stop)
                    .on(button, 'click', () => {
                        if (!navigator.geolocation) {
                            return;
                        }

                        navigator.geolocation.getCurrentPosition((position) => {
                            const latlng = [position.coords.latitude, position.coords.longitude];
                            map.setView(latlng, 12);
                            L.circle(latlng, {
                                radius: position.coords.accuracy,
                                color: '#136AEC',
                                fillColor: '#136AEC',
                                fillOpacity: 0.15,
                                weight: 2,
                                opacity: 0.5,
                            }).addTo(map);
                            L.circleMarker(latlng, {
                                color: '#136AEC',
                                fillColor: '#2A93EE',
                                fillOpacity: 0.7,
                                weight: 2,
                                opacity: 0.9,
                                radius: 5,
                            }).addTo(map);
                        });
                    });

                return container;
            },
        });

        new LocateControl().addTo(this.map);
    }

    createFeatureLayers() {
        this.getPointFeatures().forEach((feature) => {
            const latlng = [feature.geometry.coordinates[1], feature.geometry.coordinates[0]];
            const marker = L.marker(latlng, {
                icon: this.createCategoryMarker(readCategory(feature)),
            });

            marker.feature = feature;
            marker.bindPopup(renderPopupContent(feature));
            this.markers.addLayer(marker);
        });
    }

    createCategoryMarker(category) {
        const image = CATEGORY_IMAGES[category] ?? HOF_ICON;

        return L.divIcon({
            className: 'geo-map-marker',
            html: `<img src="${image}" alt="${category}" style="width:40px;height:40px;">`,
            iconSize: [40, 40],
            iconAnchor: [20, 40],
            popupAnchor: [0, -32],
        });
    }

    createClusterIcon(cluster) {
        const markers = cluster.getAllChildMarkers();
        const flags = {
            farm: false,
            marketplace: false,
            vending_machine: false,
            beekeeper: false,
        };

        markers.forEach((marker) => {
            const category = readCategory(marker.feature);

            if (category in flags) {
                flags[category] = true;
            }
        });

        const detail = this.map.getZoom() >= 8
            ? `
                <div class="cluster-icons">
                    ${flags.farm ? `<img src="${HOF_ICON}" alt="farm">` : ''}
                    ${flags.marketplace ? `<img src="${MARKT_ICON}" alt="marketplace">` : ''}
                    ${flags.vending_machine ? `<img src="${AUTOMAT_ICON}" alt="vending_machine">` : ''}
                    ${flags.beekeeper ? `<img src="${IMKER_ICON}" alt="beekeeper">` : ''}
                </div>
            `
            : `<div style="padding:8px;">${markers.length}</div>`;

        const body = this.map.getZoom() >= 8 ? `${markers.length}${detail}` : detail;

        return L.divIcon({
            html: `<div class="circle"><strong>${body}</strong></div>`,
            className: 'test',
            iconSize: L.point(80, 80),
        });
    }

    getPointFeatures() {
        return Array.isArray(this.geoDataset.features)
            ? this.geoDataset.features.filter((feature) => feature.geometry?.type === 'Point')
            : [];
    }

    getInitialCenter() {
        const firstFeature = this.getPointFeatures()[0];

        if (!firstFeature) {
            return [51.1657, 10.4515];
        }

        return [
            firstFeature.geometry.coordinates[1],
            firstFeature.geometry.coordinates[0],
        ];
    }

    observeResize() {
        const host = this.querySelector('.geo-map');

        if (!(host instanceof HTMLElement)) {
            return;
        }

        this.resizeObserver = new ResizeObserver(() => {
            requestAnimationFrame(() => this.map?.invalidateSize());
        });

        this.resizeObserver.observe(host);
    }
}

function readCategory(feature) {
    return String(feature.properties?.p ?? feature.properties?.category ?? '');
}

/**
 * Testi del popup: arrivano tradotti dal server (`config.labels`, lang `geo_map_widget.popup`).
 * I valori qui sotto sono solo il ripiego se la configurazione non li passa.
 */
let popupLabels = {
    address: 'Address',
    open_on: 'This place on',
    opening_hours: 'Opening hours',
    more_data: 'More data',
    unknown: 'Unknown',
    probably_open: 'Probably open now',
    probably_closed: 'Probably closed now',
    place: 'Place',
    zoom_in: 'Zoom in',
    zoom_out: 'Zoom out',
    locate: 'Centre the map on my position',
    layers: 'Map layers',
    satellite: 'Satellite',
    markers: 'Places',
};

function renderPopupContent(feature) {
    const properties = feature.properties ?? {};
    const [lng, lat] = feature.geometry.coordinates;
    const osmId = String(properties.id ?? '');
    const osmLink = osmId.includes('/')
        ? `<a target="_blank" rel="noopener" href="https://www.openstreetmap.org/${escapeHtml(osmId)}">OpenStreetMap</a>`
        : `<a target="_blank" rel="noopener" href="https://www.openstreetmap.org/?mlat=${lat}&mlon=${lng}#map=18/${lat}/${lng}">OpenStreetMap</a>`;

    return `
        <div class="popup-headline"><h1>${escapeHtml(properties.name || readCategory(feature) || popupLabels.place)}</h1></div>
        <div class="popup-wrapper">
            <div class="popup-address"><strong>${popupLabels.address}:</strong><br>${renderAddress(properties)}</div>
            <div class="popup-links">
                <strong>${popupLabels.open_on}</strong><br>
                ${osmLink}<br>
                <a target="_blank" rel="noopener" href="https://www.google.com/maps?q=${lat},${lng}">Google Maps</a>
            </div>
            <div class="popup-times"><strong>${popupLabels.opening_hours}:</strong><br>${renderOpeningHours(properties)}</div>
            <div class="popup-table">
                <table>
                    <th colspan="2">${popupLabels.more_data}:</th>
                    ${renderDetailsTable(properties)}
                </table>
            </div>
        </div>
    `;
}

function renderAddress(properties) {
    const line1 = [properties['addr:street'], properties['addr:housenumber']]
        .filter(Boolean)
        .join(' ')
        .trim();
    const line2 = [properties['addr:postcode'], properties['addr:city']]
        .filter(Boolean)
        .join(' ')
        .trim();
    const line3 = properties['addr:place'] ?? '';
    const parts = [line1, line2, line3].filter((item) => item !== '').map(escapeHtml);

    return parts.length > 0 ? parts.join('<br>') : popupLabels.unknown;
}

function renderOpeningHours(properties) {
    const openingHours = properties.opening_hours ?? null;

    if (!openingHours) {
        return popupLabels.unknown;
    }

    return `${escapeHtml(openingHours)}${resolveOpenState(openingHours)}`;
}

function renderDetailsTable(properties) {
    const hiddenKeys = new Set([
        'id',
        'name',
        'p',
        'category',
        'opening_hours',
        'addr:street',
        'addr:housenumber',
        'addr:postcode',
        'addr:city',
        'addr:place',
        'image',
    ]);

    return Object.entries(properties)
        .filter(([key, value]) => !hiddenKeys.has(key) && value !== null && value !== '')
        .map(([key, value]) => `<tr><td><strong>${escapeHtml(key.replaceAll(':', ' '))}:</strong></td><td>${formatValue(key, value)}</td></tr>`)
        .join('');
}

function formatValue(key, value) {
    const stringValue = escapeHtml(String(value));

    if (['website', 'contact:website', 'url'].includes(key) && /^https?:\/\//.test(String(value))) {
        return `<a target="_blank" rel="noopener" href="${stringValue}">${stringValue}</a>`;
    }

    if (['email', 'contact:email'].includes(key)) {
        return `<a href="mailto:${stringValue}">${stringValue}</a>`;
    }

    if (['phone', 'contact:phone'].includes(key)) {
        return `<a href="tel:${stringValue}">${stringValue}</a>`;
    }

    return stringValue.replaceAll(';', ', ');
}

function escapeHtml(value) {
    return String(value)
        .replaceAll('&', '&amp;')
        .replaceAll('<', '&lt;')
        .replaceAll('>', '&gt;')
        .replaceAll('"', '&quot;')
        .replaceAll("'", '&#039;');
}

function resolveOpenState(openingHours) {
    // ZEN: Defensive coding against external library failures.
    if (!openingHours || typeof window === 'undefined' || typeof window.opening_hours !== 'function') {
        return '';
    }

    try {
        const oh = new window.opening_hours(openingHours);
        if (typeof oh.getState !== 'function') return '';
        
        return oh.getState()
            ? `<br><strong><span style="color:green">${popupLabels.probably_open}</span></strong>`
            : `<br><strong><span style="color:red">${popupLabels.probably_closed}</span></strong>`;
    } catch (e) {
        // Silently fail to keep the map working
        return '';
    }
}

function readPermalinkState() {
    if (window.location.hash === '') {
        return null;
    }

    const parts = window.location.hash.replace('#', '').split(',');

    if (parts.length !== 3) {
        return null;
    }

    return {
        center: {
            lat: Number.parseFloat(parts[0]),
            lng: Number.parseFloat(parts[1]),
        },
        zoom: Number.parseInt(parts[2].replace('z', ''), 10),
    };
}

function round5(value) {
    return Math.round(value * 100000) / 100000;
}

if (!customElements.get('geo-map-widget')) {
    customElements.define('geo-map-widget', GeoMapWidgetElement);
}
