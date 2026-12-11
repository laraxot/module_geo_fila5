---
title: "Geolocalizzazione affidabile sui telefoni"
type: story
tags: [geo, geolocation, mobile, ios, android, ux]
created: 2026-12-09
updated: 2026-12-09
qmd: "geolocalizzazione telefono timeout gps posizione approssimativa permesso negato"
issues:
  - "https://github.com/laraxot/module_geo_fila5/issues/103"
  - "https://github.com/laraxot/module_geo_fila5/issues/104"
  - "https://github.com/laraxot/module_mobile_fila5/issues/6"
  - "https://github.com/laraxot/module_geo_fila5/issues/105"
discussions: []
status: review
---

# Geolocalizzazione affidabile sui telefoni

- BMAD: Quick Flow. Owner: `Modules/Geo` (strategia); consumatori: tema Sixteen (bundle), Fixcity (`ticket_list`).
- Perche' e fonti: [ADR 0006](../adr/0006-mobile-geolocation-strategy.md).

## Fatto

- `resources/js/components/map/geolocation-strategy.js`: posizione veloce, miglioramento col GPS, secondo tentativo,
  regole del prompt automatico; esposta anche come `window.fixcityGeolocation`.
- `map/controls/geolocation.js` (selettore del punto): usa la strategia, non sposta un segnaposto messo dall'utente,
  zoom in base alla precisione, avviso «posizione approssimativa», istruzioni a permesso bloccato, pulsante libero
  appena c'e' il primo punto.
- `map-lit.js` (mappa pubblica): centra sull'utente solo a permesso gia' concesso.
- `Fixcity ticket_list`: stessa regola, mai un'attesa senza fine.
- Etichette `location_approximate` e `location_blocked` (it, en, de, es) nelle view dei picker e in `map/labels.js`.
- Rimosso `map/map-lit-ticket-layer-ui.js`, mixin non importato da nessuno.

## Seconda iterazione (#104, 2026-12-09)

Su fixcity.eu da telefono compariva solo «Non riesco a leggere la tua posizione da questo dispositivo» (produzione con il
bundle precedente: chiede la posizione all'apertura della home).

- `explainLocationFailure`: un messaggio per causa (permesso, localizzazione spenta, al chiuso, browser di un'app social),
  nelle 4 lingue, anche sotto il collegamento «Usa la tua posizione» del modulo di segnalazione (`dc-place-autocomplete`),
  che prima taceva e restava «in caricamento» per tutto il miglioramento GPS.
- `DEADLINE_MS` 45 s: nessuna ricerca appesa sui browser che non rispondono.
- App: `canUseGeolocation()` + posizione nativa del modulo Mobile (ADR Mobile 0003).
- Percorsi iPhone aggiornati a «Privacy e sicurezza» (iOS 16+).

## Terza iterazione: «funziona su tutti i modelli?» (#105, 2026-12-09)

Risposta onesta: nessuno lo puo' garantire per ogni modello; si copre ogni comportamento noto e si misura dal campo.

- Revisione modello per modello contro il codice: trovati due difetti, corretti (posizione in cache vecchia, messaggio
  di permesso negato che non citava la localizzazione spenta di Chrome Android).
- Nel browser: su iPhone SE il messaggio era tagliato sotto la mappa → riquadro in basso, scorrevole, chiudibile.
- Matrice dei telefoni come test automatico (`tests/js/geolocation-device-matrix.test.mjs`, 10 profili).
- Esito anonimo dal campo: `POST /api/geo/location-reports` → log `geo.location_report`
  ([contratto](../contracts/record-geolocation-report-action.md)).
- Sito reale controllato: HTTPS con redirect e HSTS, `Permissions-Policy: geolocation=(self)` (consente la pagina),
  nessun service worker vecchio registrato. fixcity.eu serve ancora il bundle precedente: serve il deploy.

### Prova sul telefono vero (da fare dopo il deploy, 5 minuti)

| Telefono | Browser | Cosa provare | Atteso |
|---|---|---|---|
| iPhone | Safari | Segnala › «Usa la tua posizione», all'aperto e al chiuso | punto in pochi secondi; al chiuso punto indicativo poi preciso |
| iPhone | Safari | Impostazioni › Privacy e sicurezza › Localizzazione, siti web di Safari su «Mai», poi riprova | «Posizione non permessa» con le istruzioni |
| Android | Chrome | Localizzazione spenta dalla tendina, poi riprova | messaggio con «localizzazione del telefono» |
| Android | Firefox o Samsung Internet | come sopra, al chiuso | punto di rete, nessuna attesa senza fine |
| qualsiasi | link aperto da Facebook o Instagram | «Usa la tua posizione» | «Sei nel browser interno di un'app» |

Poi: `grep geo.location_report storage/logs/laravel*.log` sul server per vedere gli esiti veri.

## Quarta iterazione: manuale senza invenzioni, screenshot dal sito vero (2026-12-09)

- Ogni testo dei messaggi e del manuale ricontrollato sulle fonti ufficiali (elenco nell'ADR 0006, «Fonti»): due
  percorsi di menu non confermati sostituiti; messaggi piu' corti.
- Screenshot sulla home vera di fixcity.eu col bundle del repository: la legenda del tema (`.fc-map-shell__legend`,
  Sixteen) copriva il messaggio. Si toglie mentre il messaggio c'e' (`16-homepage-civic-reframe.css`, `:has()`); il
  riquadro ha piu' spazio (`max-height: min(62%, 20rem)`).
- Manuale cittadini: sezioni «Installare FixCity sul telefono» e «Se la posizione non funziona» con 5 screenshot reali
  (`cittadini-12` … `cittadini-16`); corretto: le scorciatoie dell'icona ci sono solo su Android.

## Verifica (2026-12-09)

- `node --test Modules/Geo/tests/js/*.test.mjs`: 27/27 (strategia + matrice dei telefoni); Pest `GeolocationReportTest` 3/3; `node --test Modules/Mobile/tests/js/native-geolocation.test.mjs`: 4/4.
- Playwright (iPhone 13, bundle reale): permesso negato, localizzazione spenta, timeout, browser di Facebook → messaggio giusto.
- Playwright con Pixel 7 e iPhone 13 emulati su pagina di prova con il bundle reale: permesso concesso, precisione 3 km,
  permesso negato; mappa pubblica con permesso da chiedere (0 richieste) e concesso (centrata).
- Pest sui file PHP toccati: i fallimenti trovati (`CoordinatePickerRefactorTest`, `Dcp146StepDatiTest`) sono
  precedenti e non legati a questa story.

## Aperto

- Coordinate di ripiego di `ticket_list` fisse su Bari (41.125278, 16.866667): laraxot/module_fixcity_fila5#281.
- Il sito pubblico va rideployato (`deploy.sh`): fixcity.eu serve ancora il bundle precedente (`theme-map-lEvg4LB1.js`).
- App: posizione nativa solo col plugin `nativephp/mobile-geolocation` (a pagamento, decisione di Marco).
- Valutare l'elemento `<geolocation>` di Chrome come miglioramento progressivo.
