---
title: "ADR — Una sola strategia di geolocalizzazione per i telefoni: prima veloce, poi precisa"
type: decision
status: "accepted"
date: 2026-12-09
module: Geo
decision-makers: [Marco Sottana]
created: 2026-12-09
updated: 2026-12-09
issues:
  - "https://github.com/laraxot/module_geo_fila5/issues/103"
  - "https://github.com/laraxot/module_geo_fila5/issues/104"
  - "https://github.com/laraxot/module_geo_fila5/issues/105"
qmd: "ADR 0006 mobile geolocation strategy quaeris issue 103 issue 104 issue 105"
---

# Una sola strategia di geolocalizzazione per i telefoni

## Context and Problem Statement

Marco (2026-12-09): «su qualche cellulare la geolocalizzazione da' problemi». Nel codice:

- `map/controls/geolocation.js` (selettore del punto della segnalazione) faceva un solo `getCurrentPosition` con
  `enableHighAccuracy: true, timeout: 10000`. Al chiuso, su Firefox Android, con il risparmio energetico o senza
  «Precisione della posizione Google» il GPS non fornisce un punto in 10 s: TIMEOUT, e il cittadino resta senza
  posizione anche se quella di rete (Wi-Fi, celle) era pronta subito.
- iOS con «Posizione esatta» disattivata restituisce posizioni con precisione di chilometri; il segnaposto finiva li'
  come se fosse il punto del problema.
- La mappa pubblica (`map-lit.js`) e l'elenco (`Fixcity ticket_list`) chiedevano la posizione all'apertura della pagina,
  senza un gesto; `ticket_list` senza timeout, quindi su alcuni telefoni in attesa per sempre.
- A permesso negato un messaggio generico, nessuna indicazione su come riattivarlo.
- 14 copie di `getCurrentPosition` fra i moduli; `map/map-lit-ticket-layer-ui.js` non era importato da nessuno.

## Decision Drivers

- il cittadino deve avere un punto in pochi secondi su qualsiasi telefono, anche al chiuso;
- nessun prompt di posizione non chiesto (consensi persi, Chrome che smette di chiedere);
- quando la posizione non arriva, il cittadino deve sapere perche' e cosa fare;
- un solo codice per sito e app, nessun servizio esterno con i dati del cittadino.

## Considered Options

- **Alzare il timeout del GPS** (30 s): il cittadino aspetta mezzo minuto e al chiuso il GPS non arriva comunque.
- **Solo `enableHighAccuracy: false`:** punti a centinaia di metri anche all'aperto.
- **Elemento `<geolocation>` di Chrome subito:** solo Chrome 144+, serve comunque il percorso per Safari e Firefox;
  rimandato (issue da aprire quando altri browser lo adottano).
- **Geolocalizzazione per indirizzo IP:** servizio esterno con i dati del cittadino e precisione da citta'.

## Decision Outcome

Chosen option: "la decisione descritta di seguito", because le ragioni sono quelle dichiarate nelle sezioni di questo ADR e nel testo che segue.

`resources/js/components/map/geolocation-strategy.js` e' l'unico punto che chiama la Geolocation API:

1. **Prima veloce:** `getCurrentPosition({ enableHighAccuracy: false, timeout: 8000, maximumAge: 600000 })`. Il punto
   compare subito, anche al chiuso.
2. **Poi precisa:** se l'incertezza supera 50 m, `watchPosition({ enableHighAccuracy: true })` per al massimo 15 s;
   si aggiorna solo se la precisione migliora e se l'utente non ha gia' spostato il segnaposto; poi `clearWatch`.
3. **Secondo tentativo:** se la veloce va in TIMEOUT o POSITION_UNAVAILABLE (Firefox Android, Safari dopo un
   ricaricamento), un `getCurrentPosition` con il GPS (timeout 15 s). PERMISSION_DENIED ferma tutto.
4. **Prompt automatico:** sul passo «dove» della segnalazione solo se il permesso non e' negato; sulle mappe pubbliche e
   sull'elenco solo se e' gia' concesso. `navigator.permissions` puo' mentire su Safari: per questo `prompt` non vale come
   rifiuto e il pulsante «Usa la mia posizione» resta sempre disponibile.
5. **Messaggi:** sopra 500 m «Posizione approssimativa (circa N m): sposta il segnaposto sul punto esatto»; a permesso
   bloccato, dopo un tocco sul pulsante, come riattivarlo (telefono e iPhone); negli altri casi il messaggio neutro di
   prima. Il pulsante torna disponibile appena c'e' il primo punto.
6. **Il messaggio dice la causa** (`explainLocationFailure`, su richiesta esplicita): permesso bloccato → come
   riattivarlo; POSITION_UNAVAILABLE → accendere la localizzazione del telefono; TIMEOUT → al chiuso, riprovare vicino a
   una finestra; browser interno di Facebook, Instagram, TikTok, LinkedIn, Snapchat, WeChat, Line (`isInAppBrowser`) →
   aprire la pagina in Safari o Chrome. Su fixcity.eu (2026-12-09, iPhone 13 emulato) l'unico messaggio era «Non riesco a
   leggere la tua posizione da questo dispositivo», qualunque fosse la causa.
7. **Tetto di 45 s** all'intera ricerca (`DEADLINE_MS`): alcuni browser Android (WebView, Samsung Internet, MIUI) non
   chiamano mai le callback. Largo perche' il `timeout` della Geolocation API parte solo dopo il consenso.
8. **App NativePHP:** `canUseGeolocation()` accetta una posizione nativa messa al posto di `navigator.geolocation`
   (`isNativeBridge`, [Mobile ADR 0003](../../../Mobile/docs/adr/0003-native-geolocation-bridge.md)) anche fuori da un
   contesto sicuro; nell'app il permesso della pagina non conta, quindi sul passo «dove» si chiede, sulle mappe
   pubbliche no.
9. **Posizione in cache vecchia** (`STALE_MS` 60 s): la veloce puo' arrivare dalla cache del browser (`maximumAge`
   10 min). Se ha piu' di un minuto si mostra ma si migliora sempre, e una posizione fresca la sostituisce anche se meno
   precisa: chi si e' spostato non resta col punto di prima.
10. **Il messaggio sta in basso sulla mappa**, largo, scorrevole e con la chiusura (×): dentro la colonna dei pulsanti,
    su un iPhone SE le istruzioni finivano tagliate sotto il bordo. Il permesso negato cita anche la localizzazione del
    telefono spenta, perche' Chrome Android in quel caso risponde PERMISSION_DENIED.
11. **Esito dal campo** (`reportLocationOutcome` → `POST /api/geo/location-reports`,
    [contratto](../contracts/operazioni-generali.md#record-geolocation-report-action-6205e51d98)): esito, codice, precisione arrotondata, durata,
    permesso e user agent nel log `geo.location_report`, mai coordinate ne' IP. Nessuna emulazione garantisce tutti i
    modelli; questo dice quali falliscono davvero.
12. Le view Blade che non importano moduli usano `window.fixcityGeolocation` (stessa strategia, nessuna copia).

### Fonti consultate (2026-12-09)

- [web.dev, Web permissions best practices](https://web.dev/articles/permissions-best-practices): non chiedere al
  caricamento; dati Chrome: 12% di consensi senza gesto, 30% dopo un'interazione; offrire un'alternativa (indirizzo);
  a permesso negato spiegare come riattivarlo dalle impostazioni del sito.
- [Mozilla bug 1336245](https://bugzilla.mozilla.org/show_bug.cgi?id=1336245): Firefox Android con
  `enableHighAccuracy: true` e timeout 10 s va in timeout al chiuso, Chrome risponde subito con la posizione di rete.
- [Apple Developer Forums 751189](https://developer.apple.com/forums/thread/751189): su alcuni iPhone PERMISSION_DENIED
  anche con permesso concesso; `navigator.permissions.query` risponde `prompt` anche dopo un rifiuto o un consenso.
- [Apple Developer Forums 771778](https://developer.apple.com/forums/thread/771778): Safari restituisce
  POSITION_UNAVAILABLE per alcuni minuti dopo un ricaricamento.
- [Chrome, elemento `<geolocation>`](https://developer.chrome.com/blog/geolocation-html-element) (stabile da Chrome
  144): pulsante del browser che chiede il permesso con un gesto; solo Chrome, valutato come miglioramento futuro.

- [Google, posizione approssimativa in Chrome su Android](https://blog.google/products-and-platforms/products/chrome/approximate-location-chrome-on-android/)
  (5 maggio 2026): il cittadino puo' condividere solo una posizione approssimativa; arriva come una posizione con
  incertezza alta, che il punto 5 tratta come «approssimativa».
- Percorsi nei messaggi, solo da fonti ufficiali: Chrome su Android, icona a sinistra dell'indirizzo > Autorizzazioni
  ([Assistenza Chrome](https://support.google.com/chrome/answer/142065?hl=it)); Android, Impostazioni > Posizione
  ([Assistenza Android](https://support.google.com/android/answer/3467281?hl=en)); iPhone, Impostazioni > Privacy e
  sicurezza > Localizzazione ([Apple](https://support.apple.com/it-it/HT6338)) e la voce dei siti web di Safari
  ([Apple](https://www.apple.com/legal/privacy/data/en/location-services/)).

### Consequences

- Il punto arriva in 1-2 s quasi ovunque; al chiuso resta quello di rete con l'avviso se e' approssimativo.
- Meno prompt negati d'istinto sulle pagine pubbliche (Chrome dopo alcuni rifiuti smette di chiedere).
- Debito: restano copie in componenti non usati dalle pagine attuali (`geo-map-lit*.js`, `map-picker-lit.js`,
  `location-picker-lit.js`, `place-picker-lit.js`, `map-positioner-lit.js`, `map-location-input-lit.js`,
  `geopoint-picker-lit.js`, `coordinate-picker-lit-stable.js`, `geo-latlng-input.js`, `map-picker-controls.js`, script
  degli address field, `Fixcity/resources/js/components/*picker*`): chi li riattiva li porta sulla strategia.
- `Permissions-Policy: geolocation=(self)` (`Xot SecurityMiddleware`): un Comune che incorpora FixCity in un iframe non
  avra' la posizione; serve aprire la pagina, non l'iframe.

### Confirmation

- `cd laravel && node --test Modules/Geo/tests/js/*.test.mjs` — strategia (17 casi) e **matrice dei telefoni** (10 profili:
  iPhone con e senza Posizione esatta, Safari dopo un ricaricamento, Firefox Android al chiuso, Huawei senza servizi Google,
  Xiaomi/Samsung che non rispondono, permesso negato, cache vecchia, Facebook/Instagram).
- `vendor/bin/pest Modules/Geo/tests/Feature/GeolocationReportTest.php` (`GEO-REPORT-INV-1..3`).
- Playwright con il bundle reale su iPhone SE, iPhone 13, Pixel 7, Galaxy S9+ (2026-12-09): gli 8 profili principali,
  nessuno scorrimento orizzontale, messaggio leggibile e chiudibile, esito inviato senza coordinate. Solo Chromium: WebKit
  (Safari) e Gecko (Firefox) sono coperti dai profili e dalla prova sul telefono vero (story).
- Messaggi per causa (permesso, localizzazione spenta, timeout, browser di Facebook) verificati nel browser con il bundle reale
  (Playwright, iPhone 13 emulato, 2026-12-09).
- Prova nel browser (Playwright, Pixel 7 e iPhone 13 emulati, 2026-12-09): permesso concesso → punto a 15 m; precisione
  3 km → punto e avviso; permesso negato → messaggio con le istruzioni; mappa pubblica → nessuna richiesta all'apertura
  senza permesso, centrata sull'utente con permesso concesso.
