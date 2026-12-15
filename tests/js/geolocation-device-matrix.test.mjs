// Matrice dei telefoni: come risponde la Geolocation API sui modelli e browser con problemi noti, e cosa vede il
// cittadino. Ogni profilo riproduce un comportamento documentato (fonti in docs/adr/0006-mobile-geolocation-strategy.md).
// cd laravel && node --test Modules/Geo/tests/js/geolocation-device-matrix.test.mjs
import { test } from 'node:test';
import assert from 'node:assert/strict';
import {
    APPROXIMATE_METERS, PERMISSION_DENIED, POSITION_UNAVAILABLE, TIMEOUT, explainLocationFailure, locateUser,
} from '../../resources/js/components/map/geolocation-strategy.js';

const NOW = 1_800_000_000_000;
const LABELS = {
    geo_blocked: 'BLOCCATA', location_off: 'SPENTA', location_timeout: 'AL_CHIUSO', location_in_app: 'APP_SOCIAL',
    location_unavailable: 'GENERICO', location_blocked_app: 'APP_NATIVA',
};
const SAFARI = 'Mozilla/5.0 (iPhone; CPU iPhone OS 18_0 like Mac OS X) AppleWebKit/605.1.15 Version/18.0 Mobile/15E148 Safari/604.1';

const fix = (accuracy, { ageMs = 0, lat = 41.117 } = {}) => ({ pos: { coords: { latitude: lat, longitude: 16.871, accuracy }, timestamp: NOW - ageMs } });
const err = (code) => ({ err: code });
const HANG = 'hang';

/**
 * Telefono finto. `fast` risponde a enableHighAccuracy:false, `precise` a enableHighAccuracy:true, `watch` e' la
 * sequenza della sorveglianza (fix o errori). I timer non scattano da soli: `fireTimers()` li fa scattare, come il tempo.
 */
function phone({ fast, precise = HANG, watch = [] }) {
    const timers = new Map();
    let nextTimer = 1;
    const calls = [];
    const answer = (behaviour, ok, ko) => {
        if (behaviour === HANG) return;
        queueMicrotask(() => (behaviour.pos ? ok(behaviour.pos) : ko({ code: behaviour.err, message: 'x' })));
    };
    const geolocation = {
        getCurrentPosition(ok, ko, options) {
            calls.push(options.enableHighAccuracy ? 'precise' : 'fast');
            answer(options.enableHighAccuracy ? precise : fast, ok, ko);
        },
        watchPosition(ok, ko) {
            calls.push('watch');
            watch.forEach((behaviour, i) => setTimeout(() => answer(behaviour, ok, ko), i));
            return 7;
        },
        clearWatch() {},
    };
    return {
        calls,
        locate: () => locateUser({
            geolocation,
            now: () => NOW,
            setTimer: (fn) => { const id = nextTimer++; timers.set(id, fn); return id; },
            clearTimer: (id) => timers.delete(id),
        }),
        fireTimers: () => { [...timers.values()].forEach((fn) => fn()); timers.clear(); },
    };
}

const settle = () => new Promise((resolve) => setTimeout(resolve, 20));
const message = (result, userAgent = SAFARI) => (result.position ? '' : explainLocationFailure(result.errorCode, LABELS, userAgent, {}));

test('iPhone con "Posizione esatta" attiva, al chiuso: prima la rete (65 m), poi il GPS migliora a 8 m', async () => {
    // Il primo punto GPS (120 m) e' peggiore della rete e non sposta il segnaposto; ci si ferma al primo sotto i 50 m.
    const p = phone({ fast: fix(65), watch: [fix(120), fix(8), fix(5)] });
    const { promise } = p.locate();
    await settle();
    const result = await promise;
    assert.equal(result.accuracy, 8);
    assert.deepEqual(p.calls, ['fast', 'watch']);
});

test('iPhone con "Posizione esatta" spenta: solo posizioni da km, il punto c\'e\' ed e\' segnalato come approssimativo', async () => {
    const p = phone({ fast: fix(3000), watch: [fix(3000)] });
    const { promise } = p.locate();
    await settle();
    p.fireTimers();
    const result = await promise;
    assert.equal(result.accuracy, 3000);
    assert.ok(result.accuracy > APPROXIMATE_METERS, 'oltre 500 m la mappa mostra "posizione approssimativa"');
});

test('Safari dopo un ricaricamento (POSITION_UNAVAILABLE per qualche minuto): niente punto, messaggio "localizzazione"', async () => {
    const p = phone({ fast: err(POSITION_UNAVAILABLE), precise: err(POSITION_UNAVAILABLE) });
    const result = await p.locate().promise;
    assert.equal(result.errorCode, POSITION_UNAVAILABLE);
    assert.deepEqual(p.calls, ['fast', 'precise'], 'un secondo tentativo col GPS, non di piu\'');
    assert.equal(message(result), 'SPENTA');
});

test('Firefox Android al chiuso: il GPS va in timeout, resta la posizione di rete', async () => {
    const p = phone({ fast: fix(40), watch: [err(TIMEOUT)] });
    const { promise } = p.locate();
    await settle();
    assert.equal((await promise).accuracy, 40);
});

test('Huawei senza servizi Google: la posizione di rete fallisce, il GPS risponde', async () => {
    const p = phone({ fast: err(POSITION_UNAVAILABLE), precise: fix(8) });
    const result = await p.locate().promise;
    assert.equal(result.accuracy, 8);
});

test('Xiaomi/Samsung con risparmio energetico che non rispondono mai: dopo il tetto, messaggio "al chiuso"', async () => {
    const p = phone({ fast: HANG, precise: HANG });
    const { promise } = p.locate();
    await settle();
    p.fireTimers();
    const result = await promise;
    assert.equal(result.errorCode, TIMEOUT);
    assert.equal(message(result), 'AL_CHIUSO');
});

test('permesso negato (o Chrome Android con la localizzazione spenta): si ferma subito, messaggio con entrambe le cause', async () => {
    const p = phone({ fast: err(PERMISSION_DENIED) });
    const result = await p.locate().promise;
    assert.equal(result.errorCode, PERMISSION_DENIED);
    assert.deepEqual(p.calls, ['fast'], 'nessun altro prompt');
    assert.equal(message(result), 'BLOCCATA');
});

test('posizione in cache di 9 minuti fa (chi si e\' spostato): si migliora lo stesso e vince quella fresca', async () => {
    const p = phone({ fast: fix(10, { ageMs: 9 * 60_000, lat: 45.46 }), watch: [fix(30, { lat: 41.117 })] });
    const { promise } = p.locate();
    await settle();
    p.fireTimers();
    const result = await promise;
    assert.deepEqual(p.calls, ['fast', 'watch']);
    assert.equal(result.position.coords.latitude, 41.117);
    assert.equal(result.accuracy, 30);
});

test('posizione in cache recente e precisa: nessun GPS, risposta immediata', async () => {
    const p = phone({ fast: fix(12, { ageMs: 20_000 }) });
    const result = await p.locate().promise;
    assert.equal(result.accuracy, 12);
    assert.deepEqual(p.calls, ['fast']);
});

test('link aperto da Facebook o Instagram: qualunque errore porta a "apri nel browser"', async () => {
    const p = phone({ fast: err(PERMISSION_DENIED) });
    const result = await p.locate().promise;
    assert.equal(message(result, 'Mozilla/5.0 (Linux; Android 14) Chrome/131 Mobile Safari/537.36 [FB_IAB/FB4A;FBAV/490.0]'), 'APP_SOCIAL');
    assert.equal(message(result, 'Mozilla/5.0 (iPhone) Mobile/15E148 Instagram 360.0'), 'APP_SOCIAL');
});
