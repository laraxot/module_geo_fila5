/**
 * Come leggere la posizione del telefono senza bloccare il cittadino. Una sola strategia per tutte le mappe.
 *
 * Problemi reali visti sui telefoni (fonti e prove in docs/adr/0006-mobile-geolocation-strategy.md):
 * - GPS preciso (`enableHighAccuracy: true`) al chiuso o su Firefox Android non arriva entro il timeout → TIMEOUT,
 *   mentre la posizione di rete (Wi-Fi, celle) e' pronta subito.
 * - iOS con "Posizione esatta" disattivata restituisce una posizione a chilometri di precisione: va detto, non
 *   presentata come il punto della segnalazione.
 * - Safari dopo un ricaricamento risponde a volte POSITION_UNAVAILABLE per qualche minuto: un secondo tentativo con
 *   l'altra modalita' spesso riesce.
 * - Chiedere il permesso all'apertura della pagina, senza un gesto, fa negare o ignorare la richiesta; Chrome dopo
 *   alcuni rifiuti smette di mostrarla. Si chiede in automatico solo se il permesso e' gia' concesso (o, dove serve
 *   davvero, se non e' stato negato).
 *
 * Strategia: prima la posizione veloce (rete, cache fino a 10 minuti); poi la si migliora con il GPS per qualche
 * secondo, aggiornando solo se la precisione migliora; se la veloce fallisce per tempo o indisponibilita', un tentativo
 * con il GPS. Il permesso negato ferma tutto subito.
 */

/** Sotto questa incertezza (metri) la posizione e' abbastanza precisa per una segnalazione. */
export const PRECISE_METERS = 50;

/** Sopra questa incertezza la posizione e' solo indicativa: l'utente deve controllare il segnaposto. */
export const APPROXIMATE_METERS = 500;

export const FAST_OPTIONS = Object.freeze({ enableHighAccuracy: false, timeout: 8000, maximumAge: 600000 });
export const PRECISE_OPTIONS = Object.freeze({ enableHighAccuracy: true, timeout: 15000, maximumAge: 0 });
export const REFINE_MS = 15000;
/**
 * Tetto all'intera ricerca. Alcuni browser Android (WebView, Samsung Internet, MIUI) non chiamano mai le callback:
 * senza un tetto il pulsante resterebbe "in caricamento" per sempre. E' largo perche' il `timeout` della Geolocation API
 * parte solo dopo il consenso, e il prompt di sistema non va interrotto mentre l'utente lo legge.
 */
export const DEADLINE_MS = 45000;
/**
 * La posizione veloce puo' venire dalla cache del browser (`maximumAge` 10 min): utile per la velocita', ma chi si e'
 * spostato vedrebbe il punto di prima. Una posizione piu' vecchia di 1 minuto si mostra lo stesso e si migliora sempre,
 * e una piu' recente la sostituisce anche se e' meno precisa.
 */
export const STALE_MS = 60000;

/** Codici di GeolocationPositionError (costanti dello standard, non dipendono dal browser). */
export const PERMISSION_DENIED = 1;
export const POSITION_UNAVAILABLE = 2;
export const TIMEOUT = 3;

/**
 * Stato del permesso senza mai lanciare: 'granted' | 'prompt' | 'denied' | 'unknown'.
 * Safari puo' rispondere 'prompt' anche a permesso concesso: 'prompt' non e' una prova di rifiuto.
 *
 * @param {Navigator} [nav]
 * @returns {Promise<string>}
 */
export async function geolocationPermissionState(nav = globalThis.navigator) {
    try {
        if (!nav?.permissions?.query) {
            return 'unknown';
        }
        const status = await nav.permissions.query({ name: 'geolocation' });
        return typeof status?.state === 'string' ? status.state : 'unknown';
    } catch {
        return 'unknown';
    }
}

/**
 * La pagina puo' leggere la posizione? Il browser la da' solo in un contesto sicuro (HTTPS o localhost); un'app che
 * mette al posto di `navigator.geolocation` la posizione nativa (`isNativeBridge`, modulo Mobile) funziona anche fuori,
 * perche' la pagina dell'app e' servita da uno schema proprio (`php://` su iOS).
 *
 * @param {Navigator} [nav]
 * @returns {boolean}
 */
export function canUseGeolocation(nav = globalThis.navigator) {
    const geolocation = nav?.geolocation;
    if (!geolocation) {
        return false;
    }
    return geolocation.isNativeBridge === true || globalThis.isSecureContext !== false;
}

/**
 * Si puo' chiedere la posizione senza un gesto dell'utente?
 * `whenPrompt`: true dove la posizione e' il motivo della pagina (il passo "dove" di una segnalazione).
 *
 * @param {{ whenPrompt?: boolean, nav?: Navigator }} [options]
 * @returns {Promise<boolean>}
 */
export async function mayLocateAutomatically({ whenPrompt = false, nav = globalThis.navigator } = {}) {
    if (!canUseGeolocation(nav)) {
        return false;
    }
    // Nell'app il permesso e' quello del telefono, che la Permissions API della pagina non vede: vale come "da chiedere".
    if (nav.geolocation.isNativeBridge === true) {
        return whenPrompt;
    }
    const state = await geolocationPermissionState(nav);
    if (state === 'granted') {
        return true;
    }
    return whenPrompt && state !== 'denied';
}

/**
 * Browser interni delle app social: spesso non leggono la posizione (permesso negato o mai chiesto) e l'utente non sa
 * di non essere in Safari o Chrome. Riconoscerli permette di dire "apri nel browser" invece di un errore generico.
 *
 * @param {string} [userAgent]
 * @returns {boolean}
 */
export function isInAppBrowser(userAgent = globalThis.navigator?.userAgent ?? '') {
    return /FBAN|FBAV|FB_IAB|Instagram|BytedanceWebview|musical_ly|TikTok|Snapchat|LinkedInApp|MicroMessenger|\bLine\//i.test(userAgent);
}

/**
 * Il messaggio dice la causa e cosa puo' fare il cittadino: "non riesco a leggere la posizione" da solo, sul telefono,
 * non aiuta. Nel browser interno di un'app (Facebook, Instagram...) la soluzione e' aprire la pagina nel browser.
 *
 * @param {number|null} errorCode codice della Geolocation API
 * @param {Record<string, string>} labels
 * @param {string} [userAgent]
 * @param {Navigator} [nav]
 * @returns {string}
 */
export function explainLocationFailure(errorCode, labels, userAgent, nav = globalThis.navigator) {
    if (isInAppBrowser(userAgent) && labels.location_in_app) return labels.location_in_app;
    // Nell'app il permesso e' quello del telefono, non del sito: si riattiva dalle impostazioni dell'app.
    if (errorCode === PERMISSION_DENIED && nav?.geolocation?.isNativeBridge === true && labels.location_blocked_app) {
        return labels.location_blocked_app;
    }
    if (errorCode === PERMISSION_DENIED) return labels.geo_blocked || labels.location_unavailable || '';
    if (errorCode === POSITION_UNAVAILABLE && labels.location_off) return labels.location_off;
    if (errorCode === TIMEOUT && labels.location_timeout) return labels.location_timeout;
    return labels.location_unavailable || '';
}

/** Incertezza in metri, Infinity se il browser non la dichiara. */
export function accuracyOf(position) {
    const accuracy = Number(position?.coords?.accuracy);
    return Number.isFinite(accuracy) && accuracy >= 0 ? accuracy : Infinity;
}

/**
 * Legge la posizione con la strategia descritta sopra.
 *
 * @param {{
 *   onUpdate?: (position: GeolocationPosition, info: { accuracy: number, stage: 'fast'|'precise'|'refine' }) => void,
 *   geolocation?: Geolocation,
 *   refineMs?: number,
 *   deadlineMs?: number,
 *   now?: () => number,
 *   setTimer?: typeof setTimeout,
 *   clearTimer?: typeof clearTimeout,
 * }} [options]
 * @returns {{ promise: Promise<{ position: GeolocationPosition|null, accuracy: number, errorCode: number|null }>, cancel: () => void }}
 */
export function locateUser(options = {}) {
    const geolocation = options.geolocation ?? globalThis.navigator?.geolocation;
    const refineMs = options.refineMs ?? REFINE_MS;
    const setTimer = options.setTimer ?? globalThis.setTimeout.bind(globalThis);
    const clearTimer = options.clearTimer ?? globalThis.clearTimeout.bind(globalThis);
    const onUpdate = options.onUpdate ?? (() => {});
    const deadlineMs = options.deadlineMs ?? DEADLINE_MS;
    const now = options.now ?? (() => Date.now());
    const isStale = (position) => Number.isFinite(position?.timestamp) && now() - position.timestamp > STALE_MS;
    const isGoodEnough = (position) => accuracyOf(position) <= PRECISE_METERS && !isStale(position);

    let best = null;
    let watchId = null;
    let timer = null;
    let deadline = null;
    let settled = false;
    let resolveResult;
    const promise = new Promise((resolve) => { resolveResult = resolve; });

    const finish = (errorCode = null) => {
        if (settled) {
            return;
        }
        settled = true;
        if (watchId !== null) {
            geolocation.clearWatch(watchId);
            watchId = null;
        }
        if (timer !== null) {
            clearTimer(timer);
            timer = null;
        }
        if (deadline !== null) {
            clearTimer(deadline);
            deadline = null;
        }
        resolveResult({ position: best, accuracy: accuracyOf(best), errorCode: best ? null : errorCode });
    };

    const accept = (position, stage) => {
        if (settled) {
            return false;
        }
        const replacesStale = best !== null && isStale(best) && !isStale(position);
        if (best !== null && accuracyOf(position) >= accuracyOf(best) && !replacesStale) {
            return false;
        }
        best = position;
        onUpdate(position, { accuracy: accuracyOf(position), stage });
        return true;
    };

    const refine = () => {
        if (refineMs <= 0 || isGoodEnough(best) || typeof geolocation.watchPosition !== 'function') {
            finish();
            return;
        }
        timer = setTimer(() => finish(), refineMs);
        watchId = geolocation.watchPosition(
            (position) => {
                accept(position, 'refine');
                if (isGoodEnough(best)) {
                    finish();
                }
            },
            // Il GPS puo' non arrivare mai (al chiuso): resta la posizione veloce gia' mostrata.
            () => finish(),
            PRECISE_OPTIONS,
        );
    };

    const precise = (previousCode) => {
        geolocation.getCurrentPosition(
            (position) => {
                accept(position, 'precise');
                finish();
            },
            (error) => finish(error?.code ?? previousCode),
            PRECISE_OPTIONS,
        );
    };

    if (!geolocation?.getCurrentPosition) {
        finish(POSITION_UNAVAILABLE);
        return { promise, cancel: () => finish() };
    }

    if (deadlineMs > 0) {
        deadline = setTimer(() => finish(TIMEOUT), deadlineMs);
    }

    geolocation.getCurrentPosition(
        (position) => {
            accept(position, 'fast');
            refine();
        },
        (error) => {
            const code = error?.code ?? POSITION_UNAVAILABLE;
            if (code === PERMISSION_DENIED) {
                finish(code);
                return;
            }
            // Rete non disponibile o lenta, oppure Safari che rifiuta per qualche minuto: si prova il GPS.
            precise(code);
        },
        FAST_OPTIONS,
    );

    return { promise, cancel: () => finish() };
}

export const REPORT_URL = '/api/geo/location-reports';

/**
 * Manda al server l'esito anonimo di una richiesta di posizione (Geo `RecordGeolocationReportAction`): cosi' si sa su
 * quali telefoni fallisce davvero. Niente coordinate: esito, codice d'errore, precisione, durata, permesso. Non blocca
 * mai la pagina e non segnala errori.
 *
 * @param {{ position: GeolocationPosition|null, accuracy: number, errorCode: number|null }} result
 * @param {{ stage?: string|null, permission?: string, durationMs?: number, explicit?: boolean }} meta
 * @param {{ nav?: Navigator, fetchImpl?: typeof fetch }} [env]
 * @returns {Record<string, unknown>} quello che viene inviato
 */
export function reportLocationOutcome(result, meta, { nav = globalThis.navigator, fetchImpl = globalThis.fetch } = {}) {
    const accuracy = Number.isFinite(result.accuracy) ? Math.round(result.accuracy) : null;
    const payload = {
        outcome: result.position ? (accuracy !== null && accuracy <= APPROXIMATE_METERS ? 'precise' : 'approximate') : 'error',
        error_code: result.position ? null : result.errorCode,
        accuracy,
        stage: meta.stage ?? null,
        permission: meta.permission ?? 'unknown',
        duration_ms: Number.isFinite(meta.durationMs) ? Math.round(meta.durationMs) : null,
        in_app: isInAppBrowser(nav?.userAgent ?? ''),
        native: nav?.geolocation?.isNativeBridge === true,
        explicit: meta.explicit === true,
    };
    try {
        fetchImpl?.(REPORT_URL, {
            method: 'POST',
            keepalive: true,
            headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
            body: JSON.stringify(payload),
        })?.catch?.(() => {});
    } catch {
        // Il resoconto e' un di piu': mai un errore in pagina per colpa sua.
    }
    return payload;
}

// Per gli script inline delle view Blade (che non importano moduli): stessa strategia, nessuna copia.
if (typeof window !== 'undefined') {
    window.fixcityGeolocation = Object.freeze({ locateUser, mayLocateAutomatically, isInAppBrowser });
}
