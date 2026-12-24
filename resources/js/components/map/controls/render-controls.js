import { html, nothing } from 'lit';

import { getMapLabels } from '../labels.js';

import { renderButton as renderFullscreenBtn } from './fullscreen.js';
import { renderZoomGroup } from './zoom-in-out.js';
import { renderButton as renderLayerBtn } from './switch-layer.js';
import { renderButton as renderGeolocationBtn } from './geolocation.js';
import { renderToggleButton } from './search.js';

import { renderSearchPanel } from '../search.js';

/**
 * Ordine dei controlli nell’overlay (colonna). Ogni voce è `(ctx) => TemplateResult`
 * definita nel **proprio** modulo (`fullscreen.js`, `search.js`, …).
 *
 * **Non** aggiungere qui `<button>` o markup: solo import + una riga nel registry.
 */
const OVERLAY_PARTS = [
    renderToggleButton,
    renderFullscreenBtn,
    renderGeolocationBtn,
    renderLayerBtn,
    renderZoomGroup,
];

/** Sola lettura: solo lo zoom (niente ricerca, geolocalizzazione, fullscreen, cambio livello). */
const READONLY_PARTS = [renderZoomGroup];

/**
 * Composizione pura della toolbar — tutta la UI dei singoli pulsanti vive nei file dedicati.
 * Lo stato (posizione approssimativa, permesso bloccato...) sta fuori dalla colonna dei pulsanti, in basso sulla mappa:
 * dentro la colonna, su un telefono piccolo, le istruzioni finivano tagliate sotto il bordo (Geo ADR 0006).
 */
export function renderControls(ctx) {
    return html`
        <div class="layer-controls-overlay">
            ${(ctx.readonly ? READONLY_PARTS : OVERLAY_PARTS).map((renderPart) => renderPart(ctx))}
        </div>
        <div class="map-control-status" role="status" aria-live="polite">${ctx._locationError
            ? html`<span>${ctx._locationError}</span><button type="button" class="map-control-status__close"
                aria-label=${{ ...getMapLabels(), ...(ctx.labels || {}) }.close_status}
                @click=${() => { ctx._locationError = ''; ctx.requestUpdate?.(); }}>×</button>`
            : nothing}</div>
    `;
}

export { renderSearchPanel };
