// Strategia di geolocalizzazione dei telefoni (docs/adr/0006-mobile-geolocation-strategy.md).
// cd laravel && node --test Modules/Geo/tests/js/geolocation-strategy.test.mjs  (nessuna dipendenza, geolocation finta)
import { test } from 'node:test';
import assert from 'node:assert/strict';
import {
    locateUser, mayLocateAutomatically, geolocationPermissionState, isInAppBrowser, explainLocationFailure, canUseGeolocation, reportLocationOutcome,
    FAST_OPTIONS, PRECISE_OPTIONS, PERMISSION_DENIED, POSITION_UNAVAILABLE, TIMEOUT,
} from '../../resources/js/components/map/geolocation-strategy.js';

const pos = (accuracy, lat = 41.9, lng = 12.5) => ({ coords: { latitude: lat, longitude: lng, accuracy } });

/** Geolocation finta: ogni chiamata legge la prossima risposta dello script. */
function fakeGeolocation({ current = [], watch = [] }) {
    const calls = { current: [], watch: [], cleared: [] };
    return {
        calls,
        getCurrentPosition(ok, ko, options) {
            calls.current.push(options);
            const next = current.shift();
            queueMicrotask(() => (next.error ? ko({ code: next.error }) : ok(next)));
        },
        watchPosition(ok, ko, options) {
            calls.watch.push(options);
            queueMicrotask(() => {
                for (const step of watch) {
                    step.error ? ko({ code: step.error }) : ok(step);
                }
            });
            return 7;
        },
        clearWatch(id) { calls.cleared.push(id); },
    };
}

const noTimer = { setTimer: () => 1, clearTimer: () => {} };

test('una posizione veloce gia\' precisa chiude subito, senza accendere il GPS', async () => {
    const geo = fakeGeolocation({ current: [pos(20)] });
    const result = await locateUser({ geolocation: geo, ...noTimer }).promise;
    assert.equal(result.accuracy, 20);
    assert.deepEqual(geo.calls.current, [FAST_OPTIONS]);
    assert.equal(geo.calls.watch.length, 0);
});

test('la posizione di rete compare subito e il GPS la migliora, poi si spegne', async () => {
    const updates = [];
    const geo = fakeGeolocation({ current: [pos(1200)], watch: [pos(300), pos(900), pos(12)] });
    const result = await locateUser({ geolocation: geo, ...noTimer, onUpdate: (_p, info) => updates.push([info.stage, info.accuracy]) }).promise;
    assert.deepEqual(updates, [['fast', 1200], ['refine', 300], ['refine', 12]], 'una lettura peggiore non sposta il punto');
    assert.equal(result.accuracy, 12);
    assert.deepEqual(geo.calls.watch, [PRECISE_OPTIONS]);
    assert.deepEqual(geo.calls.cleared, [7]);
});

test('se il GPS non arriva (al chiuso) resta la posizione veloce', async () => {
    const geo = fakeGeolocation({ current: [pos(800)], watch: [{ error: TIMEOUT }] });
    const result = await locateUser({ geolocation: geo, ...noTimer }).promise;
    assert.equal(result.accuracy, 800);
    assert.equal(result.errorCode, null);
});

test('timeout o posizione non disponibile della rete: un tentativo con il GPS (Firefox Android, Safari dopo un ricaricamento)', async () => {
    for (const code of [TIMEOUT, POSITION_UNAVAILABLE]) {
        const geo = fakeGeolocation({ current: [{ error: code }, pos(15)] });
        const result = await locateUser({ geolocation: geo, ...noTimer }).promise;
        assert.equal(result.accuracy, 15);
        assert.deepEqual(geo.calls.current, [FAST_OPTIONS, PRECISE_OPTIONS]);
    }
});

test('permesso negato: nessun secondo tentativo, errore restituito', async () => {
    const geo = fakeGeolocation({ current: [{ error: PERMISSION_DENIED }] });
    const result = await locateUser({ geolocation: geo, ...noTimer }).promise;
    assert.equal(result.position, null);
    assert.equal(result.errorCode, PERMISSION_DENIED);
    assert.equal(geo.calls.current.length, 1);
});

test('entrambi i tentativi falliti: errore dell\'ultimo', async () => {
    const geo = fakeGeolocation({ current: [{ error: TIMEOUT }, { error: POSITION_UNAVAILABLE }] });
    const result = await locateUser({ geolocation: geo, ...noTimer }).promise;
    assert.equal(result.position, null);
    assert.equal(result.errorCode, POSITION_UNAVAILABLE);
});

test('refineMs 0: solo la posizione veloce (centrare la mappa pubblica)', async () => {
    const geo = fakeGeolocation({ current: [pos(900)] });
    await locateUser({ geolocation: geo, refineMs: 0, ...noTimer }).promise;
    assert.equal(geo.calls.watch.length, 0);
});

test('mai un prompt automatico a permesso negato; sulla mappa pubblica solo a permesso concesso', async () => {
    const nav = (state) => ({ geolocation: {}, permissions: { query: async () => ({ state }) } });
    assert.equal(await mayLocateAutomatically({ nav: nav('granted') }), true);
    assert.equal(await mayLocateAutomatically({ nav: nav('prompt') }), false);
    assert.equal(await mayLocateAutomatically({ nav: nav('prompt'), whenPrompt: true }), true);
    assert.equal(await mayLocateAutomatically({ nav: nav('denied'), whenPrompt: true }), false);
    assert.equal(await geolocationPermissionState({ geolocation: {} }), 'unknown', 'Permissions API assente (vecchi Safari)');
    assert.equal(await geolocationPermissionState({ permissions: { query: async () => { throw new Error('x'); } } }), 'unknown');
});

test('se il browser non risponde mai (alcuni Android) la ricerca si chiude col tetto, come TIMEOUT', async () => {
    const silent = { getCurrentPosition() {}, watchPosition() { return 1; }, clearWatch() {} };
    let fire = null;
    const located = locateUser({ geolocation: silent, deadlineMs: 45000, setTimer: (fn) => { fire = fn; return 9; }, clearTimer: () => {} });
    fire();
    const result = await located.promise;
    assert.equal(result.position, null);
    assert.equal(result.errorCode, TIMEOUT);
});

test('riconosce i browser interni delle app social, non Safari ne\' Chrome', () => {
    assert.equal(isInAppBrowser('Mozilla/5.0 (iPhone; CPU iPhone OS 17_0 like Mac OS X) Mobile/15E148 [FBAN/FBIOS;FBAV/440.0]'), true);
    assert.equal(isInAppBrowser('Mozilla/5.0 (Linux; Android 14) Chrome/120 Mobile Safari/537.36 Instagram 310.0'), true);
    assert.equal(isInAppBrowser('Mozilla/5.0 (iPhone; CPU iPhone OS 17_0 like Mac OS X) Version/17.0 Mobile/15E148 Safari/604.1'), false);
    assert.equal(isInAppBrowser('Mozilla/5.0 (Linux; Android 14; Pixel 7) Chrome/120.0 Mobile Safari/537.36'), false);
});

test('il messaggio dice la causa: permesso, localizzazione spenta, al chiuso, browser di un\'app', () => {
    const labels = { geo_blocked: 'B', location_off: 'O', location_timeout: 'T', location_in_app: 'A', location_unavailable: 'U' };
    const safari = 'Mozilla/5.0 (iPhone) Version/17.0 Mobile/15E148 Safari/604.1';
    assert.equal(explainLocationFailure(PERMISSION_DENIED, labels, safari), 'B');
    assert.equal(explainLocationFailure(POSITION_UNAVAILABLE, labels, safari), 'O');
    assert.equal(explainLocationFailure(TIMEOUT, labels, safari), 'T');
    assert.equal(explainLocationFailure(null, labels, safari), 'U');
    assert.equal(explainLocationFailure(PERMISSION_DENIED, labels, 'Mozilla/5.0 [FBAN/FBIOS;FBAV/440.0]'), 'A');
    assert.equal(explainLocationFailure(TIMEOUT, { location_unavailable: 'U' }, safari), 'U', 'senza la traduzione resta il messaggio generico');
});

test('nell\'app (posizione nativa al posto del browser) la posizione si usa anche fuori da un contesto sicuro', async () => {
    const native = { geolocation: { isNativeBridge: true, getCurrentPosition() {} }, permissions: { query: async () => ({ state: 'denied' }) } };
    const previous = globalThis.isSecureContext;
    globalThis.isSecureContext = false;
    try {
        assert.equal(canUseGeolocation(native), true);
        assert.equal(canUseGeolocation({ geolocation: { getCurrentPosition() {} } }), false, 'il browser fuori da HTTPS no');
        assert.equal(await mayLocateAutomatically({ whenPrompt: true, nav: native }), true, 'il permesso della pagina non conta nell\'app');
        assert.equal(await mayLocateAutomatically({ whenPrompt: false, nav: native }), false, 'sulle mappe pubbliche nessun prompt all\'apertura');
    } finally {
        globalThis.isSecureContext = previous;
    }
});

test('nell\'app il permesso bloccato si riattiva dalle impostazioni del telefono, non del sito', () => {
    const labels = { geo_blocked: 'SITO', location_blocked_app: 'APP', location_unavailable: 'U' };
    assert.equal(explainLocationFailure(PERMISSION_DENIED, labels, 'Mozilla/5.0 Android', { geolocation: { isNativeBridge: true } }), 'APP');
    assert.equal(explainLocationFailure(PERMISSION_DENIED, labels, 'Mozilla/5.0 Android', { geolocation: {} }), 'SITO');
});

test('l\'esito inviato al server non contiene coordinate e dice il caso', () => {
    const sent = [];
    const fetchImpl = (url, init) => { sent.push([url, JSON.parse(init.body), init.keepalive]); return Promise.resolve(); };
    const nav = { userAgent: 'Mozilla/5.0 [FBAN/FBIOS;FBAV/440.0]', geolocation: {} };
    const ok = reportLocationOutcome({ position: { coords: { latitude: 41.1, longitude: 16.8, accuracy: 3000 } }, accuracy: 3000, errorCode: null },
        { stage: 'fast', permission: 'granted', durationMs: 812.4, explicit: true }, { nav, fetchImpl });
    assert.equal(ok.outcome, 'approximate');
    assert.equal(sent[0][0], '/api/geo/location-reports');
    assert.equal(sent[0][2], true, 'keepalive: arriva anche se la pagina cambia');
    assert.equal(JSON.stringify(sent[0][1]).includes('41.1'), false, 'mai coordinate');
    assert.equal(sent[0][1].in_app, true);
    const ko = reportLocationOutcome({ position: null, accuracy: Infinity, errorCode: 3 }, { permission: 'prompt' }, { nav: {}, fetchImpl });
    assert.deepEqual([ko.outcome, ko.error_code, ko.accuracy], ['error', 3, null]);
    assert.doesNotThrow(() => reportLocationOutcome({ position: null, accuracy: Infinity, errorCode: 1 }, {}, { nav: {}, fetchImpl: () => { throw new Error('offline'); } }));
});
