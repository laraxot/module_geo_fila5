import { html } from 'lit';
import { geoIcon } from '../heroicons.js';
import { scheduleMapInvalidate } from '../resize-after-action.js';
import { getMapLabels } from '../labels.js';
import {
    APPROXIMATE_METERS, PRECISE_METERS, canUseGeolocation, explainLocationFailure, geolocationPermissionState, locateUser,
    mayLocateAutomatically, reportLocationOutcome,
} from '../geolocation-strategy.js';

/**
 * Posizione non disponibile (origine non sicura, timeout, nessun sensore): mai un vicolo cieco.
 * Su richiesta esplicita (pulsante) torna al punto salvato o alla vista di partenza e spiega, in modo neutro, cosa fare;
 * all'apertura (auto) lascia solo l'invito a indicare il punto. Nessun messaggio su HTTPS: l'utente non puo' risolverlo.
 * Su richiesta esplicita requestGeolocation sostituisce poi il messaggio con la causa (`explainLocationFailure`).
 */
function fallBackToApproximate(ctx, explicitRequest) {
    const labels = { ...getMapLabels(), ...(ctx.labels || {}) };
    if (explicitRequest) {
        ctx._locationError = labels.location_unavailable || '';
    } else {
        ctx._locationError = ctx._lat == null ? (labels.no_position || '') : '';
    }
    // Se il GPS ha gia' centrato la mappa (_isUserCentered) non si riporta indietro.
    if (explicitRequest && ctx._map && !ctx._isUserCentered) {
        const view = ctx._initialView;
        if (ctx._lat != null && ctx._lng != null) {
            ctx._map.setView([ctx._lat, ctx._lng], Math.max(ctx._map.getZoom(), ctx.zoom), { animate: false });
        } else if (view) {
            ctx._map.setView([view.lat, view.lng], view.zoom, { animate: false });
        }
    }
    ctx.requestUpdate?.();
}

/**
 * Zoom adatto all'incertezza: vicino se il punto e' preciso, piu' largo se e' solo indicativo.
 */
function zoomFor(accuracy, current) {
    const base = Number.isFinite(current) ? current : 14;
    if (accuracy <= PRECISE_METERS) return Math.max(base, 18);
    if (accuracy <= APPROXIMATE_METERS) return Math.max(base, 16);
    return Math.max(base, 14);
}

/**
 * Posizione del telefono con la strategia comune (`geolocation-strategy.js`): prima quella veloce, poi migliorata col
 * GPS finche' l'utente non sposta il segnaposto. Se e' solo indicativa lo dice; se il permesso e' bloccato, su
 * richiesta esplicita, spiega come riattivarlo; altrimenti la mappa resta utilizzabile (`fallBackToApproximate`).
 *
 * @param {Object} ctx - CoordinatePickerField instance
 * @param {{showLoading?: boolean, auto?: boolean}} [options] `auto`: avvio automatico (campo vuoto), non un clic dell'utente
 * @returns {Promise<void>} si risolve a ricerca conclusa
 */
export async function requestGeolocation(ctx, options = {}) {
    const { showLoading = true, auto = false } = options;

    // Senza API di posizione (origine HTTP, browser senza supporto) non si chiede il GPS: su HTTP fallirebbe comunque,
    // senza prompt. Nessun servizio esterno: la mappa resta sulla zona di partenza e l'utente indica il punto.
    if (!canUseGeolocation()) {
        fallBackToApproximate(ctx, !auto);
        return;
    }
    if (ctx.isLocating) return;
    if (ctx._geolocRequested && !showLoading && ctx._geoTask) return;
    // In automatico solo se il permesso non e' stato negato: altrimenti un errore senza che l'utente abbia chiesto nulla.
    if (auto && !(await mayLocateAutomatically({ whenPrompt: true }))) {
        fallBackToApproximate(ctx, false);
        return;
    }

    ctx._geolocRequested = true;
    ctx._geoPin = null;
    if (showLoading) {
        ctx.isLocating = true;
        ctx.requestUpdate?.();
    }
    const labels = { ...getMapLabels(), ...(ctx.labels || {}) };

    // Un nuovo tocco sul pulsante sostituisce il miglioramento ancora in corso.
    ctx._geoTask?.cancel();
    const startedAt = Date.now();
    const permission = geolocationPermissionState();
    let lastStage = null;
    const task = locateUser({
        onUpdate: (pos, { accuracy, stage }) => {
            lastStage = stage;
            // Un miglioramento del GPS non sposta un segnaposto che l'utente ha gia' messo altrove.
            const tracksPin = typeof ctx._handleMapInteraction === 'function';
            const movedByUser = tracksPin && ctx._geoPin !== null && (ctx._lat !== ctx._geoPin.lat || ctx._lng !== ctx._geoPin.lng);
            if (movedByUser) return;

            const lat = pos.coords.latitude;
            const lng = pos.coords.longitude;
            if (typeof ctx._handleMapInteraction === 'function') {
                ctx._handleMapInteraction(lat, lng, 'geolocation');
            }
            ctx._geoPin = { lat: ctx._lat ?? lat, lng: ctx._lng ?? lng };
            ctx._locationAccuracy = accuracy;
            ctx.geolocated = true;
            ctx._locationError = accuracy > APPROXIMATE_METERS
                ? (labels.location_approximate || '').replace(':meters', String(Math.round(accuracy)))
                : '';
            if (ctx._map) {
                ctx._map.setView([lat, lng], zoomFor(accuracy, ctx.zoom), { animate: false });
                ctx._isUserCentered = true;
                scheduleMapInvalidate(ctx, [150]);
            }
            // Il punto c'e': il pulsante torna disponibile mentre il GPS, in silenzio, prova a migliorarlo.
            if (showLoading) ctx.isLocating = false;
            ctx.requestUpdate?.();
        },
    });
    ctx._geoTask = task;
    const result = await task.promise;
    if (ctx._geoTask !== task) return;
    ctx._geoTask = null;
    // Esito anonimo al server (nessuna coordinata): dice su quali telefoni la posizione fallisce davvero.
    permission.then((state) => reportLocationOutcome(result, {
        stage: lastStage, permission: state, durationMs: Date.now() - startedAt, explicit: !auto,
    }));

    ctx._geolocRequested = false;
    if (showLoading) ctx.isLocating = false;
    if (result.position === null) {
        ctx.geolocated = false;
        // La posizione precisa e' un di piu': la mappa resta utilizzabile e si indica il punto con un tocco o la ricerca.
        fallBackToApproximate(ctx, !auto);
        if (!auto) {
            // Su richiesta esplicita si dice perche' non e' arrivata e come rimediare (permesso, localizzazione spenta...).
            ctx._locationError = explainLocationFailure(result.errorCode, labels);
            ctx.requestUpdate?.();
        }
        return;
    }
    ctx.requestUpdate?.();
}

/**
 * Geolocation button — self-contained.
 * @param {Object} ctx
 */
export function renderButton(ctx) {
    return html`<button class="ctrl-btn" type="button"
        @click=${() => requestGeolocation(ctx)}
        ?disabled=${ctx.isLocating}
        aria-label="${ctx.labels?.use_location || 'Mia posizione'}"
        title="${ctx.labels?.use_location || 'Mia posizione'}">
        ${ctx.isLocating
            ? html`<svg class="animate-spin" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10" opacity=".25"/><path d="M4 12a8 8 0 018-8" opacity=".75"/></svg>`
            : geoIcon('map-pin')
        }
    </button>`;
}
