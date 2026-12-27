# decisions-01

Pagina consolidata lossless (cap docs: max 100 .md e 10 sottocartelle ricorsive): ogni sezione riporta il percorso sorgente originale.


---

## Fonte: `docs/adr/0000-template.md`

---
status: proposed
date: YYYY-MM-DD
decision-makers: []
---

# ADR — <decisione in una riga>

## Contesto e problema

Quale fatto verificato rende necessaria la decisione? Chiudi con la domanda a cui risponde.

## Driver della decisione

- <vincolo, rischio o obiettivo>

## Alternative considerate

- <opzione e motivo per cui è seria>
- <opzione e motivo per cui è seria>

## Decisione

Scelta: **<opzione>**, perché <driver principale>.

## Conseguenze

- Positiva: <effetto>
- Negativa/debito: <effetto>

## Conferma

Indica test, static check o controllo ripetibile che dimostra il rispetto della decisione.


---

## Fonte: `docs/adr/0001-map-components-lit-light-dom.md`

---
title: "ADR — Componenti mappa Lit in Light DOM con pane Leaflet protetto"
type: decision
status: accepted
module: Geo
decision-makers: [team back office]
tags: [adr, geo, lit, leaflet, light-dom, livewire, wizard]
created: 2026-04-22
updated: 2026-11-26
related:
  - ../../resources/js/components/coordinate-picker-lit.js
  - ../../resources/js/components/location-picker-lit.js
  - ../../resources/js/components/map-picker-lit.js
---

# ADR: componenti mappa Lit in Light DOM, con il pane Leaflet protetto da `guard`

## Contesto

- I campi mappa del modulo (picker di coordinate, luogo, geopoint, mappa) vivono dentro form Filament a più step (wizard)
  e tab, ridisegnati da Livewire a ogni aggiornamento di stato.
- Con lo Shadow DOM i componenti soffrivano di: mappa grigia quando nascono in uno step nascosto (Leaflet misura un
  contenitore di 0 px), istanza della mappa persa quando Lit ridisegna il template dopo un aggiornamento Livewire, CSS di
  Leaflet e icone non applicati dentro la shadow root.
- Il componente usato dal pannello è `coordinate-picker-lit` (`vite.config.js`, `app/Providers/Filament/AdminPanelProvider.php`,
  viste `resources/views/filament/forms/components/*.blade.php`).

Domanda: come rendere stabili le mappe Leaflet dentro componenti Lit montati e ridisegnati da Livewire?

## Driver della decisione

- La mappa deve sopravvivere a step, tab e ridisegni Livewire senza perdersi o restare grigia.
- Il CSS di Leaflet e del tema deve applicarsi senza workaround di stile iniettato.
- Nessuna dipendenza JavaScript obbligatoria per il rendering della mappa.

## Alternative scartate

- Shadow DOM con `::part` e stili iniettati: era la situazione di partenza, con i difetti sopra.
- `wire:ignore` sul solo wrapper senza `guard`: Livewire smette di toccare il nodo ma Lit continua a ridisegnare il
  proprio template e a ricreare il contenitore della mappa.
- Ricreare la mappa a ogni `updated()`: perde zoom, posizione e marker trascinati dall'utente, e ricarica i tile.

## Decisione

- Light DOM: i componenti mappa definiscono `createRenderRoot() { return this; }`, così CSS di Leaflet e del tema si
  applicano e Livewire vede il markup.
- Il contenitore della mappa è avvolto in `guard([], () => html\`…\`)`: Lit non lo ridisegna mai, l'istanza Leaflet sopravvive.
- `ResizeObserver` + `map.invalidateSize()`: la mappa si ricalcola quando lo step o il tab diventa visibile.
- Le icone sono template `html`, non stringhe, per non essere escapate.
- Classi CSS specifiche (es. `.map-picker-leaflet-pane`) al posto di `:host`/`::part`, perché in Light DOM lo stile è globale.

## Conseguenze

- Pro: mappe stabili negli step e nei tab; lo stile si governa con CSS normale.
- Contro: in Light DOM il CSS è globale: nomi di classe specifici obbligatori.
- Debito misurato (2026-11-26, `rg -l` su `resources/js` da `laravel/Modules/Geo`; il 2026-11-24 i valori erano 22, 17, 9 e 12):
  23 file con `extends LitElement` (uno e' un `.bak`), 18 con `createRenderRoot` (Light DOM), 9 con `guard(` e 14 con
  `ResizeObserver`; restano varianti storiche (`geo-map-lit-new.js`, `geo-map-lit-final.js`,
  `coordinate-picker-lit-stable.js`) da consolidare. Copiare il componente montato dal pannello (`coordinate-picker-lit.js`),
  non le varianti.

## Conferma

Nessuna conferma automatica oggi: nessun test controlla `createRenderRoot`, `guard(` o `invalidateSize`. Da `laravel/Modules/Geo`,
`rg -n "createRenderRoot|guard\(|invalidateSize|shadowRoot" tests/Playwright tests/Browser` non trova nulla: i 16 spec di
`tests/Playwright` e quello di `tests/Browser` provano cluster, legenda, filtri e icone, non la stabilita' della mappa dentro il wizard.

Controllo di review su un componente mappa nuovo o modificato, da `laravel/Modules/Geo`:
`for p in createRenderRoot 'guard\(' ResizeObserver; do rg -c "$p" resources/js/components/<file>.js; done` deve dare un numero
maggiore di zero per tutti e tre; a mano, aprire un wizard con la mappa in uno step non iniziale e verificare che non resti grigia.

Proposta: uno spec Playwright che apre il form con la mappa in uno step nascosto e controlla che `.leaflet-pane` abbia dimensioni
diverse da zero.


---

## Fonte: `docs/adr/0002-geocoding-preferred-provider-with-fallback.md`

---
title: "ADR — Geocodifica: provider preferito da configurazione, poi catena di fallback letterale"
type: decision
status: accepted
module: Geo
decision-makers: [team back office]
tags: [adr, geo, geocoding, providers, config, phpstan]
created: 2026-06-30
updated: 2026-11-26
related:
  - ../../app/Actions/GetAddressDataFromFullAddressAction.php
  - ../../config/config.php
  - ../wiki/reference/raccolta-strumenti.md#chiavi-di-configurazione-2873a9acad
  - ../contracts/get-address-data-from-full-address-action.md
  - ../../tests/Unit/Actions/GetAddressDataFromFullAddressActionTest.php
---

# ADR: geocodifica con provider preferito da configurazione e catena di fallback letterale

## Contesto

- `app/Actions/` contiene un'Action per ciascun provider di geocodifica (Google, Photon, Nominatim, Bing, HERE, Mapbox,
  OpenCage, LocationIQ…): ognuna integra un'API diversa (firma, parsing, campi restituiti).
- Il dispatcher `GetAddressDataFromFullAddressAction` provava sempre gli stessi 7 provider nello stesso ordine, con un
  array scritto nel codice: per cambiare provider bisognava cambiare codice.
- Le chiavi dei provider non stanno nel repository: quale provider sia "vivo" lo sa solo l'installazione.
- Vincolo misurato su PHPStan livello max (Larastan): `app($class)->execute()` è tipizzato come l'Action concreta solo se
  `$class` è un `class-string` letterale risolto nello stesso metodo del `try` che lo usa; passato da `config()` o da un
  metodo helper degrada a `mixed` (riproduzione descritta nel commento in testa al metodo).

Domanda: come scegliere il provider per installazione, senza deploy, mantenendo il codice tipizzato?

## Driver della decisione

- La scelta del provider è per installazione (solo l'ambiente sa quali chiavi esistono): non deve richiedere un deploy.
- Il codice deve restare tipizzato per PHPStan livello max.
- Ogni provider ha una API e una risposta diversa: nessuna astrazione può appiattirle senza costo.

## Alternative scartate

- Mappa dei provider in `config/config.php`: configurabile anche l'ordine, ma il tipo di ritorno degrada a `mixed` e
  PHPStan max fallisce; servirebbero cast e assert in ogni ramo.
- Un'unica Action "driver" parametrica per tutti i provider: riscrittura di tutte le integrazioni, che hanno risposte
  diverse; nessun guadagno finché la scelta è per installazione.
- Strategy/Manager alla Laravel (`Manager::driver()`): più codice e un registro da mantenere, per sette rami fissi.
- Lasciare l'ordine fisso: ogni installazione che non ha la chiave Google paga un tentativo fallito a ogni geocodifica.

## Decisione

- Chiave registrata `geo.config.driver` (`GEO_DRIVER`, default `google_maps`) in `config/config.php`. Vedi [chiavi di configurazione](domain-27.md#chiavi-di-configurazione-2873a9acad).
- `GetAddressDataFromFullAddressAction::execute()` tiene la mappa `chiave => Action::class` **letterale nel metodo**, mette
  in testa il provider di `geo.config.driver` se è una chiave nota, e prova gli altri nell'ordine storico
  (`google_maps, photon, nominatim, bing_maps, here, mapbox, opencage`). Il primo `AddressData` vince; le eccezioni dei
  provider finiscono in `getErrors()`.
- Le Action dei singoli provider restano separate: nessuna classe "driver generica".

## Conseguenze

- Pro: provider scelto da env, nessun cambio di comportamento per chi non imposta `GEO_DRIVER`; il codice resta tipizzato.
- Contro: aggiungere un provider vuol dire toccare la mappa nel metodo (e questo ADR); l'ordine dei fallback non è
  configurabile.
- Debito: la `Notification` costruita a fine catena non viene mai inviata (manca `send()`); questa catena non ha cache né
  limite di frequenza, quindi il ramo Nominatim non rispetta la policy come fa il proxy di `QueryNominatimAction`.
- Debito: il duplicato `app/Actions/FilterCoordinatesInRadius.php` (condizione invertita `>= $raggio`, nessun chiamante;
  la regola usa `FilterCoordinatesInRadiusAction`) era stato segnato da togliere ma è ancora nel modulo.

## Conferma

- `cd laravel && vendor/bin/pest Modules/Geo/tests/Unit/Actions/GetAddressDataFromFullAddressActionTest.php` (o
  `--group=GEO-GEOCODE-INV-<N>`): `GEO-GEOCODE-INV-1` prova che con `geo.config.driver = photon` risponde Photon e Google non viene
  interrogato; `GEO-GEOCODE-INV-2` che un provider che lancia non ferma la catena; `GEO-GEOCODE-INV-3` che, se falliscono tutti,
  il risultato e' `null`. Contratto: [GetAddressDataFromFullAddressAction](contracts-01.md).
- `cd laravel && ./vendor/bin/phpstan analyse Modules/Geo` fallisce se la mappa viene spostata fuori dal metodo senza ritipizzarla.
- Solo revisione: l'ordine di fallback (`GEO-GEOCODE-INV-4`) e il fatto che un provider che risponde `null` non sia un errore
  (`GEO-GEOCODE-INV-5`) non hanno un test.

## Stato attuale

Misurato il 2026-11-26. La scelta del provider da `geo.config.driver` vale solo per `GetAddressDataFromFullAddressAction`. Esiste un secondo
dispatcher che la ignora: `GetCoordinatesByAddressAction` prova Google, Bing, OpenCage, Nominatim e Open-Meteo in ordine fisso
(`app/Actions/GetCoordinatesByAddressAction.php:34-38`) e legge la chiave OpenCage da `services.opencage.api_key` (riga 228), mentre
`app/Actions/OpenCage/GetAddressFromOpenCageAction.php:32` legge `services.opencage.key`. Non ha chiamanti di produzione
(`rg -l GetCoordinatesByAddressAction Modules Themes app`, esclusi test e docs, non trova nulla); contratto:
[get-coordinates-by-address-action](contracts-01.md). Decisione che serve (non presa qui, il codice non e'
stato toccato): toglierlo oppure farlo passare dal dispatcher.


---

## Fonte: `docs/adr/0003-osm-proxy-tile-nominatim.md`

---
qmd: "adr proxy openstreetmap tile nominatim privacy consenso"
title: "ADR — Tile e geocoding OpenStreetMap passano dal nostro server"
type: decision
module: Geo
tags: [adr, geo, openstreetmap, nominatim, privacy, gdpr, consenso]
created: 2026-11-17
updated: 2026-11-26
status: accepted
decision-makers: [team back office]
issues:
  - "https://github.com/laraxot/theme_sixteen_fila5/issues/106"
related:
  - ../../../Gdpr/docs/stories/0019-dcp-454-terze-parti-prima-del-consenso-gravatar-e-openstreetmap.story.md
  - ../../app/Actions/Osm/FetchOsmTileAction.php
  - ../../app/Actions/Osm/QueryNominatimAction.php
  - ../contracts/fetch-osm-tile-action.md
  - ../contracts/query-nominatim-action.md
  - ../../tests/Feature/OsmProxyTest.php
---

# ADR: tile e geocoding OpenStreetMap passano dal nostro server

## Contesto

- Le mappe del front office (home, elenco, dettaglio, wizard) chiedevano i tile a `{a,b,c}.tile.openstreetmap.org` e gli
  indirizzi a `nominatim.openstreetmap.org` direttamente dal browser: OSMF riceveva l'IP del cittadino prima di ogni scelta
  sui cookie (misurato con Playwright il 2026-11-17).
- LG Muenchen 3 O 17493/20: passare l'IP a un terzo senza consenso e' illecito quando il terzo non serve, perche' il servizio
  si puo' ottenere senza contattarlo. Il titolare e' un Comune: il rischio e la responsabilita' sono suoi.
- La ricerca indirizzi interrogava Nominatim mentre si digitava: la Nominatim Usage Policy vieta l'autocompletamento e chiede
  al massimo 1 richiesta al secondo per l'intera applicazione.
- La mappa e' il cuore del servizio (dove sta il problema): non puo' sparire finche' il cittadino non accetta.

Domanda: come mostrare una mappa e cercare un indirizzo senza che il browser del cittadino contatti OSMF prima del consenso,
restando dentro le policy d'uso di OSMF?

## Driver della decisione

- Privacy: zero richieste a domini terzi prima di una scelta del cittadino (DCP-454, issue theme_sixteen_fila5#106).
- Policy di OSMF: User-Agent identificabile con contatto, cache di almeno 7 giorni con richieste condizionali, nessun
  pre-scaricamento, 1 richiesta al secondo a Nominatim per tutta l'applicazione, niente autocompletamento.
- La mappa deve restare disponibile anche a chi non accetta i cookie (e' il modo di indicare dove sta il problema).
- Costo e manutenzione proporzionati al traffico di un Comune: niente infrastruttura di tile da gestire per ogni installazione.
- Il geocoding deve potersi spegnere senza deploy, come chiede la Nominatim Usage Policy.

## Alternative scartate

- Mappa dietro il banner dei cookie: il cittadino che non accetta non puo' indicare dove sta il problema, cioe' non puo' usare
  il servizio.
- Lasciare e dichiarare in informativa: per lo stesso schema la giurisprudenza tedesca ha ritenuto illecito il trasferimento
  non necessario; e l'autocompletamento resterebbe vietato dalla policy di Nominatim.
- Server di tile proprio (OpenMapTiles, tileserver): nessun terzo, ma servono decine di GB di dati e un servizio da mantenere
  per ogni installazione; sproporzionato per il traffico di un Comune.
- Fornitore commerciale (Mapbox, MapTiler): sposta l'IP a un altro terzo, aggiunge un contratto e una chiave.

## Decisione

- Tile e Nominatim passano da rotte API del modulo Geo (`/api/geo/tiles/osm/...`, `/api/geo/nominatim/{search,reverse}`),
  senza sessione: il browser parla solo con il nostro dominio.
- Il server rispetta le policy di OSMF: User-Agent con contatto, Referer inoltrato, cache su disco di almeno 7 giorni con
  richieste condizionali, 1 richiesta al secondo a Nominatim, cache dei risultati, parametri filtrati.
- La ricerca parte solo con Invio o con il pulsante.
- Il modulo resta agnostico: il proxy si usa solo se il layout lo dichiara su `<html data-geo-tile-url data-geo-nominatim-url>`;
  Nominatim si spegne da configurazione (`geo.config.osm_proxy.nominatim.enabled`), senza deploy.

## Conseguenze

- Pro: zero richieste a domini terzi prima della scelta (13 pagine misurate); mappa piu' veloce (tile dallo stesso dominio, in
  cache: 0,19 s contro 0,69 s alla prima richiesta); meno carico su OSMF; conformita' alle policy di tile e Nominatim.
- Contro: il nostro server porta il traffico dei tile e occupa disco (`storage/app/geo/osm-tiles`, cresce con le zone viste);
  la Tile Usage Policy dice che un proxy e' «generally not recommended»: se OSMF lo chiedesse, si cambia `tiles.upstream`.
- Gli strati scelti esplicitamente dal cittadino (satellitare e topografico Esri, umanitario OSM France) restano diretti: partono
  solo per una sua scelta, e informativa e cookie policy lo dicono.
- Da fare se il traffico cresce: pulizia periodica della cache dei tile piu' vecchi; valutare un tile server proprio.
- La regola vale solo dove il browser usa gli indirizzi risolti da `endpoints.js`: ogni componente che scrive a mano un URL di
  OSMF la aggira (vedi «Stato attuale»).

## Conferma

- `cd laravel && vendor/bin/pest Modules/Geo/tests/Feature/OsmProxyTest.php` (8 test): tile servito dal nostro dominio
  senza cookie con User-Agent e Referer, cache di almeno 7 giorni con richiesta condizionale, copia scaduta se OSM è giù,
  404 fuori griglia senza chiamare OSM, Nominatim in JSON con parametri filtrati e cache, 422 senza chiamata, spegnimento
  da config (503), mai più di 1 richiesta al secondo. Le singole regole hanno un group: vedi le tabelle Invarianti di
  [FetchOsmTileAction](contracts-01.md) e [QueryNominatimAction](contracts-01.md)
  (`--group=GEO-TILE-INV-<N>`, `--group=GEO-NOMINATIM-INV-<N>`).
- `cd laravel && vendor/bin/pest Themes/Sixteen/tests/Feature/NoThirdPartyBeforeConsentTest.php` (e l'analogo in
  `Themes/Civic/tests/Feature/`): ogni pagina del tema dichiara `data-geo-tile-url` e `data-geo-nominatim-url` su `<html>` e
  non contiene `tile.openstreetmap.org` ne' `nominatim.openstreetmap.org`.
- Throttle delle rotte: `throttle:1200,1` (tile) e `throttle:30,1` (Nominatim) in `Modules/Geo/routes/api.php`.
- Solo revisione: che nessun componente JS o vista Blade chiami OSMF scrivendo l'URL a mano: nessun test controlla le
  richieste del browser ne' i sorgenti JS. Controllo a mano, da `laravel/Modules/Geo`: il comando riportato in «Stato attuale»
  deve elencare solo `resources/js/components/map/endpoints.js` (l'unico che nomina OSMF, come ripiego); oggi ne elenca 45.

## Stato attuale

Misurato il 2026-11-26 sul codice. La decisione vale per il percorso principale e non per tutto il modulo.

- **Rispettata**: il componente montato dal pannello, `resources/js/components/coordinate-picker-lit.js` (entrata Vite in
  `vite.config.js:48`), importa `map/events.js` e `map/controls/search.js`, che risolvono tile e Nominatim con
  `osmTileUrl()` e `nominatimUrl()` di `resources/js/components/map/endpoints.js`. I due layout dei temi (`Themes/Sixteen` e
  `Themes/Civic`, `components/layouts/main.blade.php:57`) dichiarano gli attributi `data-geo-*` su `<html>`.
- **Contraddetta**: `endpoints.js` ricade sugli indirizzi pubblici di OSMF (`endpoints.js:10-11`) quando il layout non
  dichiara gli attributi, e **44 file** sotto `resources/` (oltre a `endpoints.js`: 21 `.js`, 16 `.vue`, 7 `.blade.php`)
  scrivono ancora a mano un URL di OSMF; 13 file nominano Nominatim. Comando (45 risultati, `endpoints.js` incluso):
  `rg -l "https?://(\{s\}\.|[abc]\.)?(tile\.openstreetmap\.org|tile\.osm\.org|nominatim\.openstreetmap\.org)" resources --glob '!**/leaflet-src.js*' --glob '!**/*.min.js' --glob '!**/index.html'`.
  Solo 4 file usano `endpoints.js` (`components/map/layers.js:1`, `components/map-picker-layers.js:1`,
  `components/map/reverse-geocode.js:5`, `components/map/controls/search.js:6`).
- Chiamate dirette a OSMF dal browser (Nominatim e tile), tra le altre: `resources/js/filament/map-picker.js:18` (geocodifica inversa) e
  `:167` (tile); `resources/js/components/map-picker-lit.js:282` (ricerca) e `:183` (tile);
  `resources/js/components/map-positioner-lit.js:394` (ricerca) e `:286` (tile); `resources/js/components/coordinate-picker.js:214`
  e `:161`; `resources/js/components/geo-map-picker-field.js:79`; `resources/js/components/map-picker-search.js:6`; le viste
  `resources/views/filament/forms/components/address-input.blade.php:104`,
  `resources/views/filament/components/address-field.blade.php:60`,
  `resources/views/components/geolocation/address-field.blade.php:76`,
  `resources/views/filament/widgets/base-map.blade.php:233` e `resources/views/filament/forms/components/location-map.blade.php:61`.
- Parte di questi file sono probabili varianti storiche (i 16 componenti `.vue`, `coordinate-picker-lit-stable.js`): questa
  passata non ha verificato se qualche pagina li monta; se lo fanno, il browser contatta OSMF anche con il layout dei temi.
- Lato server la regola «il server rispetta le policy di OSMF» non vale per la catena di geocodifica delle Action:
  `Nominatim/GetAddressFromNominatimAction.php:35-36` (User-Agent fisso `Xot/1.0`) e `GetCoordinatesByAddressAction.php:42,261`
  (`Http::get` senza intestazioni, riga 145) chiamano Nominatim senza il limitatore a 1 richiesta al secondo, senza cache e senza
  l'interruttore `geo.config.osm_proxy.nominatim.enabled`; contratti:
  [GetAddressFromNominatimAction](contracts-01.md),
  [GetCoordinatesByAddressAction](contracts-01.md).
- Decisione che serve (non presa qui, il codice non e' stato toccato): far passare tutti i componenti da `endpoints.js`
  e togliere le varianti non usate, oppure dichiarare che il proxy vale solo per i componenti del front office e
  spostare i restanti in un modulo di back office. Finche' non c'e' un test sui sorgenti, il comando sopra e' l'unico controllo.


---

## Fonte: `docs/adr/0004-no-service-geo-integrations.md`

---
title: "ADR — integrazioni Geo come Actions"
type: decision
status: accepted
module: Geo
decision-makers: [team back office]
created: 2026-11-23
updated: 2026-12-23
---

# Integrazioni Geo come Actions

## Contesto

`BaseGeoService` era una base astratta non referenziata dal codice di
produzione. Le integrazioni operative sono già esposte dalle Queueable Actions
in `app/Actions`, mentre la regola architetturale del progetto vieta di
aggiungere use case nelle cartelle `app/Services`.

Domanda: dove vive la logica d'integrazione geografica, e cosa si fa della base astratta senza chiamanti?

## Driver della decisione

- La regola architetturale vieta use case in `app/Services`: una base lì è una violazione, non un'eccezione.
- Una classe astratta senza chiamanti verificati inganna chi la legge e suggerisce un'estensione che non esiste.
- Le integrazioni esistenti sono già Queueable Actions con contratto: il punto di estensione c'è già.

## Alternative scartate

- Conservare la classe come base futura: avrebbe mantenuto una violazione
  architetturale senza chiamanti verificati.
- Spostarla in `Support`: avrebbe solo nascosto la responsabilità condivisa
  senza risolvere l'assenza di un contratto concreto.
- Reintrodurre un Service wrapper: duplicava le Actions esistenti.

## Decisione

Il codice morto `BaseGeoService` viene rimosso. Le responsabilità HTTP,
cache, rate limiting e trasformazione delle risposte restano nelle Actions
owner, ciascuna con il proprio contratto in `docs/contracts/`.

## Conseguenze

- `Modules/Geo/app/Services` non contiene più questa base obsoleta.
- Le nuove integrazioni devono essere Queueable Actions e documentare input,
  output, invarianti, effetti collaterali, errori e limiti.
- I consumer legacy devono migrare verso l'Action specifica, non verso una
  nuova classe base generica.

## Stato attuale

Nel monorepo i riferimenti eseguibili alle quattro classi residue erano confinati a test e inventario del debito. La chiave `services` in [debt.php](../../tests/Arch/debt.php) è vuota. I pacchetti esterni che importavano direttamente queste classi devono migrare.

| Classe rimossa | Contratto disponibile |
|---|---|
| `GeoService` | `Distance/CalculateGeoDistanceAction` e `Distance/BuildHaversineSqlAction` ricevono i dati per chiamata, inclusi i nomi delle colonne SQL. Per i poligoni usare `Polygon/IsPointInPolygonAction` con array o `Math/CheckPointInPolygonJsonAction` con JSON. |
| `GoogleMapsService` | [GoogleMapsHttpAction](contracts-01.md) espone le tre operazioni HTTP. Il vecchio `execute()` era vuoto. `GoogleMapsAction` conserva anche i nomi originari dei tre metodi. |
| `GeocodingService` | `Geocoding/GeocodeAddressAction` continua a sollevare un'eccezione di funzionalità non implementata. `GetGeocodingSuggestionsAction` restituisce una lista vuota. |
| `MapService` | `Map/GetMapMarkersAction` e `Map/GetMapStatsAction` restituiscono array vuoti. `ExportMapDataAction` serializza il risultato vuoto nel formato richiesto. Il vecchio metodo restituiva sempre un array vuoto. |

## Conferma

- [NoServicesTest](../../../Xot/tests/Unit/Architecture/NoServicesTest.php) controlla cartelle, namespace e import di produzione nell'intero monorepo.
- [GeoActionsSmokeTest](../../tests/Unit/Actions/GeoActionsSmokeTest.php) verifica la risoluzione dal container.
- [GoogleMapsActionTest](../../tests/Unit/Actions/GoogleMapsActionTest.php) verifica gli URL e la visibilità dei metodi originali. [GoogleMapsHttpActionTest](../../tests/Unit/Actions/GoogleMaps/GoogleMapsHttpActionTest.php) controlla i metodi della nuova interfaccia e il rifiuto delle richieste senza chiave.
- [MapActionsTest](../../tests/Unit/Actions/Map/MapActionsTest.php) distingue l'array vuoto dei marker dai formati di esportazione.


---

## Fonte: `docs/adr/0005-route-cache-includes-proxy.md`

---
title: "ADR — Il proxy Geo resta nella cache delle rotte"
type: decision
status: accepted
module: Geo
decision-makers: [team back office]
created: 2026-11-23
updated: 2026-11-26
issues: []
---

# Il proxy Geo resta nella cache delle rotte

## Contesto

Le mappe del front office chiedono tile e geocoding al dominio applicativo.
Le rotte di `Modules/Geo/routes/api.php` sono registrate dal provider del
modulo; una cache delle rotte generata prima della registrazione del provider
nasconde `/api/geo/tiles/osm/...` e restituisce il fallback HTML 404.

## Driver della decisione

- Il proxy OSM esiste solo se la rotta e' registrata: con una cache delle rotte vecchia le tile rispondono 404 HTML, sintomo facile da
  scambiare per una tile fuori griglia.
- Con `mcamara/laravel-localization` il `route:cache` semplice non copre le rotte tradotte: serve `route:trans:cache`.
- Una sola fonte per l'API: nessuna rotta o alias duplicati nel tema per compensare una cache obsoleta.
- La cache delle rotte resta attiva in produzione (prestazioni e prevedibilita').

## Alternative scartate

- Chiamare direttamente `tile.openstreetmap.org` dal browser: viola il proxy
  privacy e aggira il contratto del modulo Geo.
- Aggiungere una rotta duplicata nel tema: crea due owner per la stessa API.
- Disabilitare la cache in produzione: peggiora prestazioni e prevedibilità.

## Decisione

Il deploy rigenera la cache con `php artisan route:trans:cache`, con fallback a
`php artisan route:clear` quando il comando localizzato non è disponibile.
Non si aggiungono alias o controller nel tema per compensare una cache obsoleta.

## Conseguenze

- Dopo modifiche ai provider o alle rotte è necessario rigenerare la cache.
- La rotta deve mantenere `Content-Type: image/png` per le tile valide.
- Un 404 HTML su una tile è un segnale di bootstrap/cache non aggiornato, non
  una tile geografica invalida.

## Conferma

- Rigenerazione al deploy: `deploy.sh` (radice del repository, righe 217-221) esegue
  `php artisan route:trans:cache --quiet || php artisan route:clear --quiet`; `route:trans:cache` e' il comando di
  `mcamara/laravel-localization`.
- Dopo un deploy, da `laravel/`: `php artisan route:list --path=api/geo` deve mostrare `geo.nominatim` e `geo.osm.tile`, definite in
  `Modules/Geo/routes/api.php` (righe 33 e 38).
- `cd laravel && vendor/bin/pest Modules/Geo/tests/Feature/OsmProxyTest.php`: una tile valida risponde 200 con `image/png` sull'URL
  `/api/geo/tiles/osm/...`. Il test non usa la cache delle rotte: con una cache obsoleta il sintomo sarebbe un 404 HTML.
- Nessuna conferma automatica della rigenerazione della cache: e' un controllo di deploy. Proposta: un passo di `deploy.sh` che fallisce
  se `route:list --path=api/geo` e' vuoto.


---

## Fonte: `docs/adr/0006-mobile-geolocation-strategy.md`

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
    [contratto](contracts-01.md)): esito, codice, precisione arrotondata, durata,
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


---

## Fonte: `docs/adr/0007-validita-temporale-catalogo-geografico.md`

---
title: "Validità temporale e versionamento del catalogo geografico"
type: decision
status: "proposed"
date: 2026-12-11
decision-makers:
module: Geo
issue: https://github.com/laraxot/module_quaeris_fila5/issues/145
qmd: "ADR 0007 validita temporale catalogo geografico quaeris issue 145"
---

# Validità temporale del catalogo geografico (REQ-12, issue #145)

## Context and Problem Statement

Decisioni tecniche registrate il 2026-12-11 per le issue #145: il testo originale e' conservato sotto Decision Outcome.

Quali scelte si fissano per le issue #145?

## Decision Drivers

Non dichiarati in forma separata nel testo originale (ADR portato al template MADR il 2026-12-18 senza riscriverne il contenuto).

## Considered Options

Non dichiarate in forma separata nel testo originale: il testo sotto Decision Outcome riporta la decisione adottata.

## Decision Outcome

Chosen option: "le decisioni elencate di seguito", because ogni voce dichiara la scelta adottata e il testo originale e' conservato senza modifiche.



### Contesto

ARERA può cambiare perimetri e livelli di rendicontazione durante il contratto; i comuni
cambiano da soli (fusioni, passaggi di provincia). Oggi `Region`/`Province`/`Locality`
sono tabelle Sushi ricostruite dal JSON di `GetItalianMunicipalitiesPathAction`: cambiare
il file riscrive anche il passato, e nessuna riga dichiara la versione del catalogo usata.
Nessun export cita la versione (`AnswersAggregatedExport::headings()` ha 4 colonne).
Un report rifatto a distanza di tempo deve dare lo stesso numero, oppure dire perché no.

### Decisione proposta

1. **Registro delle versioni**: nuova tabella `geo_catalog_versions`
   (`id`, `version` stringa es. `ISTAT-2026-01`, `source_url`, `checksum`,
   `imported_at`, `notes`). Ogni importazione del catalogo crea una riga; gli aggiornamenti
   non sovrascrivono mai la versione precedente.
2. **Validità sui livelli**: `valid_from`/`valid_to` (`date`, `valid_to` nullable = ancora
   valido) su `Region`, `Province`, `Locality`/`Comune` e sul pivot comune→provincia e
   provincia→regione. Le tabelle Sushi/JSON ricevono gli stessi campi nel payload e la
   versione nel metadato del file.
3. **Data di riferimento nelle query**: le aggregazioni territoriali prendono una data di
   riferimento obbligatoria (default: oggi) e filtrano
   `valid_from <= :date AND (valid_to IS NULL OR valid_to >= :date)`.
   Rieseguire un report con la stessa data deve dare lo stesso risultato anche dopo un
   aggiornamento del catalogo.
4. **Versione citata**: ogni export/report territoriale riporta `catalog_version`
   (coordinato con l'intestazione metadati di #126 in Quaeris).
5. **Correzioni retroattive**: una correzione storica è una **nuova versione** con validità
   retroattiva esplicita e nota in `notes`; mai un update silenzioso della versione
   già citata in un report emesso.

### Migrazioni proposte (NON create in questa ondata)

Da scrivere in centrale dopo l'approvazione, con la convenzione `XotBaseMigration` del
modulo:

- `create_geo_catalog_versions_table`
- `add_validity_to_geo_levels` — `valid_from`, `valid_to`, `catalog_version` (stringa,
  indicizzata) su regioni/province/località e pivot.
- Backfill: la versione corrente importata riceve `valid_from = <data di prima vigenza
  nota>` e `valid_to = NULL`, marcata come versione iniziale.

### Decisioni aperte (blocco dati, non codice)

- Fonte ufficiale e cadenza di aggiornamento del catalogo ISTAT (chi fornisce il file,
  con che frequenza, chi approva le correzioni retroattive).
- Forma del JSON Sushi rispetto alle tabelle: versione e validità vivono nel payload o
  in tabelle relazionali? (Conseguenza diretta di #146: consolidamento dei cataloghi.)

### Verifica

1. Approvare i punti 1–5 e chiudere le decisioni aperte.
2. Test di non-regressione REQ-12 (da scrivere in centrale con un secondo fixture JSON):
   stesso report, stessa data di riferimento, prima/dopo aggiornamento catalogo → stesso
   risultato; report a data diversa → perimetri della nuova versione.
3. Verificare che gli export citino `catalog_version` (Quaeris, #126).

### Consequences

Non dichiarate in forma separata nel testo originale.

### Confirmation

1. Approvare i punti 1–5 e chiudere le decisioni aperte.
2. Test di non-regressione REQ-12 (da scrivere in centrale con un secondo fixture JSON):
   stesso report, stessa data di riferimento, prima/dopo aggiornamento catalogo → stesso
   risultato; report a data diversa → perimetri della nuova versione.
3. Verificare che gli export citino `catalog_version` (Quaeris, #126).


---

## Fonte: `docs/adr/0008-get-by-vs-resolve-naming.md`

---
title: "Lookup per chiave: `Get{Entita}By{Chiave}Action`, non `Resolve{Entita}From{Chiave}Action`"
status: "accepted"
date: 2026-12-11
decision-makers: [owner]
qmd: "ADR 0008 get by vs resolve naming quaeris"
---

# ADR — Lookup per chiave: `Get{Entita}By{Chiave}Action`, non `Resolve{Entita}From{Chiave}Action`

## Context and Problem Statement

Decisioni tecniche registrate il 2026-12-11: il testo originale e' conservato sotto Decision Outcome.

## Decision Drivers

- Ricerca per convenzione: chi cerca "il comune dato il CAP" guarda `GetComuneByCap*`, non `Resolve*From*`.
- `Resolve` promette risoluzione di ambiguità/contesto; `From` promette trasformazione da sorgente (es. `GetPropertiesFromMethodsByModelAction`: From = sorgente, By = chiave).
- La classe era untracked e senza caller: rinominare ora costa zero, dopo il wiring sarebbe breaking.

## Considered Options

- Tenere `ResolveComuneFromCapAction` (nome del problema #144): respinta, descrive l'intento dell'issue, non la semantica dell'Action.
- `GetComuniByCapAction` (plurale, restituisce Collection): respinta per direttiva owner 2026-12-11 — singolare come il modello `Comune` e gli altri prototipi `Get{Entita}By*` (es. `GetModelClassByModelNameAction`).

## Decision Outcome

Chosen option: "le decisioni elencate di seguito", because ogni voce dichiara la scelta adottata e il testo originale e' conservato senza modifiche.

Scelta: **`GetComuneByCapAction`** (`Modules\Geo\app\Actions\GetComuneByCapAction`), perché è un lookup per chiave scalare, prototipo `GetCoordinatesByAddressAction`.

Criterio generale: lookup deterministico per chiave → `Get{Entita}By{Chiave}Action`;
ogni altra lettura o derivazione (fallback, contesto, config) → `Get*Action`, mai `Resolve*` (ADR Xot 0016); estrazione/parse da input →
`Get*From*Action` solo se il valore è derivato, non interrogato.

Audit degli altri 21 `Resolve*Action` (AI, Cms, Lang, Media, Tenant, Activity, UI, Quaeris):
nessuno è un lookup `WHERE campo = chiave`. Questa versione dell'ADR ne concludeva «nessun
rename» e teneva `Resolve*` per le risoluzioni da contesto: **superato**, vedi
«Correzione 2026-12-11» in fondo.

### Contesto e problema

Issue #144 (CAP → Comune): creata `ResolveComuneFromCapAction` perché il problema è
"risolvere" un CAP in comune. Ma l'Action fa un lookup diretto: normalizza la chiave
(`execute(string $cap)`), filtra `Comune` per campo `cap`, restituisce la lista. Stesso
prototipo, stesso namespace: `GetCoordinatesByAddressAction::execute(string $address)`.
Censimento monorepo: ~51 `Get*By*Action` (lookup per chiave) contro 22 `Resolve*Action`,
usati per risoluzione da contesto/configurazione (fallback, default, selezione provider,
derivazioni da request/auth), mai per `WHERE campo = chiave`.

### Correzione 2026-12-11 (issue #320)

Il criterio sopra ammetteva `Resolve*Action` per le risoluzioni da contesto. Non e' consentito:
l'[ADR Xot 0016](../../../Xot/docs/adr/0016-action-names-get-not-resolve.md) (2026-11-25) vieta
`Resolve*` per **ogni** Action e `Resolves*` per trait e concern, e prevale su questo ADR in tutto il
monorepo. La decisione qui presa (`GetComuneByCapAction`) resta valida; il criterio generale e' quello
dell'ADR Xot 0016, piu' `Get{Entita}By{Chiave}Action` per i lookup per chiave scalare.

Le classi `Resolve*Action` che qui si lasciavano in pace non erano "usate per risoluzioni da contesto":
erano rimaste su `dev` perche' il commit `fcacb90d63` (2026-11-30) le aveva **copiate** in `Get*` invece
di spostarle. Il 2026-12-11 le 25 classi ancora presenti (8 con il gemello `Get*` duplicato) sono state
spostate o tolte, e il test guardia di Xot e' stato esteso a trait e concern.

### Consequences

- Positiva: naming allineato al prototipo; `grep GetComuneByCap` ritrova classe, story, backlog, ADR.
- Negativa/debito: il titolo dell'issue/story #144 resta "resolver" (è il nome del problema, non della classe); il wiring di `uniqueIstatCode()` resta decisione aperta (#144 decision-needed invariata).

### Confirmation

- `rg ResolveComuneFromCap` in `app/` e `tests/` → 0 occorrenze (solo menzioni storiche in questo ADR e nella story #144).
- `php -l app/Actions/GetComuneByCapAction.php` OK; PHPStan sul file senza errori.
- Corpo dell'Action invariato: rinomina pura (file untracked, nessun caller/test da aggiornare).


---

## Fonte: `docs/adr/0009-livelli-territoriali-piatti-con-appartenenza-e-validita.md`

---
title: "Livelli territoriali piatti con appartenenza dei comuni e validita' propria"
status: accepted
date: 2026-12-15
decision-makers: [owner]
consulted: [territorio-livelli-decisione.md, territorio-ato-decisione.md, 0007-validita-temporale-catalogo-geografico.md]
issues: [142, 145, 81, 70]
---

# ADR 0009 — Livelli territoriali piatti con appartenenza dei comuni e validita' propria

## Context and Problem Statement

REQ-11 e REQ-12 chiedono di associare il comune a livelli oltre al catalogo ISTAT (ATO, distretti, bacini, perimetri
di rendicontazione) e di rifare un report alla stessa data di riferimento con lo stesso risultato. Tre documenti di
Geo propongono tre schemi diversi e nessuno e' stato scelto: un albero con `parent_id` e `UNIQUE(code, level_type,
valid_from)` (`territorio-livelli-decisione.md`), `territory_levels` piu' pivot `locality_levels` senza validita' sul
pivot (`territorio-ato-decisione.md`), un registro `geo_catalog_versions` con validita' su regioni e province
([0007](decisions-01.md), `proposed`). Intanto il resolver sul ramo `dev`
(`ResolvePerimeterAtDateAction`, `AggregateRespondentsByTerritoryAction`) usa `TerritorialLevel` e
`TerritorialLevelMember`, che non esistevano: 24 errori PHPStan e codice non eseguibile. Quale schema?

## Decision Drivers

- il resolver e l'aggregazione sono gia' scritti e usano due tabelle con validita' su entrambe
- un comune sta in piu' livelli di tipo diverso, e in un ATO che puo' attraversare piu' province
- «un report rifatto con la stessa data da' lo stesso numero» vale per il perimetro, non solo per il livello
- i perimetri ufficiali non si inventano: le tabelle nascono vuote e si caricano da un file della fonte
- reversibile e additivo: nessuna riscrittura dei modelli Sushi di regione, provincia e comune

## Considered Options

- albero `territorial_levels` con `parent_id`
- `territory_levels` piu' pivot senza validita' sul pivot
- registro `geo_catalog_versions` e validita' sui livelli del catalogo
- due tabelle piatte: livelli versionati e appartenenze con validita' propria

## Decision Outcome

Chosen option: "due tabelle piatte: livelli versionati e appartenenze con validita' propria", because e' lo schema
che il codice di `dev` gia' usa e l'unico che regge un ATO a cavallo di province e un comune che cambia ambito a
meta' anno senza cambiare il passato.

- `territorial_levels`: `type` (dato, non classe), `code`, `name`, `valid_from`, `valid_to` nullable; unico su
  `(type, code, valid_from)`. Una riga e' una versione del livello: se il perimetro cambia si chiude con `valid_to` e se
  ne apre un'altra, mai si riscrive.
- `territorial_level_members`: `territorial_level_id`, `comune_code` (`Comune.codice`, sei cifre, stringa), `valid_from`,
  `valid_to`; unico su `(territorial_level_id, comune_code, valid_from)`. Nessuna chiave esterna verso il catalogo: i
  comuni stanno in un file JSON.
- Comune, provincia e regione restano nel catalogo (JSON/Sushi): la gerarchia amministrativa non si duplica in tabella.
  Un ATO e' un livello di `type` `ato`; il suo livello superiore non e' una relazione ma un'aggregazione scelta.
- Dentro lo stesso `type` i livelli sono una partizione: due appartenenze dello stesso comune non si sovrappongono
  (`TerritorialRowsValidator`, prima di scrivere).
- La versione del catalogo ISTAT non ha una tabella: e' l'impronta SHA-256 del file letto
  (`GetComuniCatalogVersionAction`), citata negli export (`catalog_version`). Un registro di versioni si aggiungera'
  solo se arriva uno storico di cataloghi, che oggi non esiste.
- Caricamento: `geo:territory:import` da CSV, tutto-o-niente. Non c'e' nessun seeder: nessun perimetro e' inventato.
  `geo:territory:unassigned` elenca i comuni senza livello di un tipo a una data.

### Consequences

- Good, because il resolver, l'aggregazione per territorio e il comando dei non assegnati diventano eseguibili e
  PHPStan torna a zero; lo schema e' additivo e non tocca il catalogo.
- Good, because la validita' sul pivot permette a un comune di cambiare ATO senza riscrivere il passato.
- Bad, because la gerarchia dei livelli non e' interrogabile con una sola query ad albero; si risale dal catalogo.
- Bad, because senza i perimetri ufficiali le tabelle sono vuote e ogni comune e' «non assegnato»: e' la risposta
  corretta, non un guasto. Il dato esterno che manca e' l'elenco ATO e la mappa comune -> ATO, posseduti
  dall'ente d'ambito o da Viveracqua.
- Neutral, because ADR 0007 resta valida per validita' e versione del catalogo, ma il punto 1 (registro) e il punto 2
  (validita' su regione, provincia, comune) non sono implementati e non servono finche' il catalogo non ha storia.

### Confirmation

PHPStan sui file dei livelli, sul resolver, sull'aggregazione Quaeris e sui loro test: zero errori (erano 24).
`php -l` e Pint puliti. Test Pest NON eseguiti (girano sul database di sviluppo): `ValidityPeriodTest`,
`TerritorialCsvTest`, `TerritorialRowsValidatorTest` sono sul passo puro; `ResolvePerimeterAtDateActionTest` usa
cataloghi sintetici. Le migrazioni sono idempotenti (`tableCreate` con `hasTable`) e non sono state eseguite.


---

## Fonte: `docs/adr/README.md`

---
title: "ADR del modulo Geo"
type: index
tags: [adr, decisioni, geo]
created: 2026-11-18
updated: 2026-12-08
---

# ADR del modulo Geo

Il **perche'** delle forme di codice di Geo che sembrano strane e che un agente rischia di "semplificare": il proxy
OpenStreetMap lato server (privacy e policy di OSMF) e la sua cache delle rotte, la mappa dei provider di geocodifica scritta
dentro l'Action (vincolo di PHPStan), i componenti mappa Lit in Light DOM (stabilita' nei wizard Livewire), le integrazioni
HTTP come Actions invece che Services. Una decisione per file, con le alternative scartate; il nome del file e' `NNNN-argomento.md`,
senza date (la data sta nella frontmatter).

Leggili prima di: far chiamare al browser un servizio di mappe esterno, spostare la scelta dei provider in config o
aggiungerne uno, scrivere o copiare un componente mappa JS, aggiungere una classe in `app/Services`.

## Metodo

Scrivere un ADR solo per una scelta difficile da invertire, sorprendente o fondata su un trade-off reale; non e' un diario ne'
una spiegazione retroattiva inventata. Le decisioni si verificano contro codice e test correnti. Una modifica sostanziale crea
un nuovo ADR e segna il precedente `superseded` o `deprecated`. Se il codice di oggi contraddice la decisione, l'ADR non si
riscrive: si aggiunge `## Stato attuale` con la prova (file e riga). Regole: [action-behavioral-contract](../../../Xot/docs/rules/action-behavioral-contract.md)
e [ADR di Xot](../../../Xot/docs/adr/README.md).

## Formato

Frontmatter: `title`, `type: decision`, `status`, `module`, `decision-makers`, `created`, `updated`. Sezioni in quest'ordine
([modello](decisions-01.md)):

1. `## Contesto` - fatti e vincoli, chiusi dalla domanda a cui l'ADR risponde.
2. `## Driver della decisione`
3. `## Alternative scartate` - ogni alternativa seria con il motivo.
4. `## Decisione` - cosa si fa, in concreto, e dove sta nel codice.
5. `## Conseguenze` - buone e cattive, debito che resta.
6. `## Conferma` - un test esistente, un comando eseguibile da `laravel/`, o «Nessuna conferma automatica oggi; proposta: ...».
7. `## Stato attuale` - solo se il codice contraddice la decisione.

## Indice

| File | Stato | Decisione | Conferma |
|---|---|---|---|
| [0001-map-components-lit-light-dom](decisions-01.md) | accepted | Componenti mappa Lit in Light DOM; il pane Leaflet e' protetto da `guard`, `ResizeObserver` richiama `invalidateSize`. | solo revisione, con proposta di spec Playwright |
| [0002-geocoding-preferred-provider-with-fallback](decisions-01.md) | accepted | `geo.driver` sceglie il primo provider, poi fallback letterale; la mappa resta nel metodo per restare tipizzata. | Pest `--group=GEO-GEOCODE-INV-1`, `-2`, `-3`; PHPStan |
| [0003-osm-proxy-tile-nominatim](decisions-01.md) | accepted | Tile e geocoding OpenStreetMap passano dal nostro server: il browser parla solo con il nostro dominio. | Pest `OsmProxyTest` e `NoThirdPartyBeforeConsentTest` dei temi |
| [0004-no-service-geo-integrations](decisions-01.md) | accepted | Le integrazioni geografiche sono Queueable Actions, non Services; `BaseGeoService` va rimosso. | Pest `NoServicesTest` e Arch (oggi violata, vedi sotto) |
| [0005-route-cache-includes-proxy](decisions-01.md) | accepted | Il deploy rigenera la cache delle rotte con `route:trans:cache`; un 404 HTML su una tile segnala una cache obsoleta. | controllo di deploy (`route:list`) e `OsmProxyTest` |
| [0006-mobile-geolocation-strategy](decisions-01.md) | accepted | Una sola strategia per la posizione: prima quella di rete, poi il GPS per 15 s; prompt automatico solo se il permesso non e' negato; avviso sopra 500 m. | `node --test Modules/Geo/tests/js/geolocation-strategy.test.mjs` |
| [geo-uses-proxy-for-osm](decisions-01.md) | superseded | Stub: la versione breve di 0003, tenuta solo per i link storici. | - |
| [map-components-lit-light-dom](decisions-01.md) | accepted | Variante senza numero di 0001. | - |
| [geocoding-preferred-provider-with-fallback](decisions-01.md) | accepted | Variante senza numero di 0002. | - |
| [osm-proxy-tile-nominatim](decisions-01.md) | accepted | Variante senza numero di 0003. | - |
| [no-service-geo-integrations](decisions-01.md) | accepted | Variante senza numero di 0004. | - |
| [route-cache-includes-proxy](decisions-01.md) | accepted | Variante senza numero di 0005. | - |
| [0000-template](decisions-01.md) | - | Modello per i nuovi ADR. | - |
| [INDEX](decisions-01.md), [index](decisions-01.md) | - | Inventari machine-readable della cartella. | - |

## Stato di copertura

- Al 2026-11-26: 5 ADR vivi e 1 stub superseded (le varianti senza numero della tabella, presenti il 2026-12-08, non sono nel conteggio); tutti hanno le sei sezioni in italiano e la `Conferma` (verificato con
  `python3 -I <scratchpad>/audit_docs.py Modules/Geo`: nessun ADR con sezioni mancanti, salvo la frontmatter dello stub, ora completa).
- Conferma automatica che esiste: 0002 (3 invarianti con group Pest), 0003 (`OsmProxyTest` e i test dei temi), 0004 (Pest e Arch,
  ma la decisione e' violata). 0005 ha solo un controllo di deploy; 0001 nessuna conferma automatica.

## Dove il codice contraddice la decisione

- **0003**: 44 file sotto `resources/` (21 `.js`, 16 `.vue`, 7 `.blade.php`) scrivono a mano un URL di OSMF, e le Action
  `GetAddressFromNominatimAction` e `GetCoordinatesByAddressAction` chiamano Nominatim senza il limitatore del proxy
  (prove e comando in «Stato attuale»).
- **0004**: `app/Services` contiene ancora 8 file e `tests/Arch/debt.php` li tiene in debito (prove in «Stato attuale»).
  Serve una decisione del lead: cancellarli oppure segnare l'ADR superseded.
- **0002**: esiste un secondo dispatcher, `GetCoordinatesByAddressAction`, che ignora `geo.driver` (senza chiamanti di produzione).

## Decisioni precedenti (formato libero, non ancora ADR)

- [geo-geocoding-driver-consolidation](domain-09.md#geo-geocoding-driver-consolidation-8ec9bdc022)
- [standardized-geo-architecture](domain-07.md#standardized-geo-architecture-24ce81b854)

<!-- harness:owner-map:v1 -->

## Harness: ownership, evidenza e recupero (2026-11-27)

Owner: **Modules/Geo** (repository Git `module_geo_fila5`, potenzialmente indipendente). Ogni decisione su codice, dominio o tema di questo package sta in questa cartella; il root registra soltanto i vincoli di composizione. Un ADR richiede una scelta reale, difficile da invertire, con alternative e conseguenze, più una **Conferma** ripetibile (oppure la dichiarazione esplicita che manca). Non creare ADR fittizi per riempire un indice e non sostituire quelli esistenti. Ogni promessa nuova richiede riscontro nel codice owner e prova Pest o browser.

Riferimenti: [decisione harness del progetto](https://github.com/festionali/base_restaurant_fila5/blob/dev/docs/adr/harness-adoption.md) · [esecuzione dell'harness](https://github.com/festionali/base_restaurant_fila5/blob/dev/.harness/README.md) · [Xot ADR 0018, harness](https://github.com/festionali/base_restaurant_fila5/blob/dev/laravel/Modules/Xot/docs/adr/0018-agent-harness.md) · [Xot ADR 0012, governance dei contratti](https://github.com/festionali/base_restaurant_fila5/blob/dev/laravel/Modules/Xot/docs/adr/0012-behavioral-contract-governance.md) · [confine LaravelDay/harness Xot](https://github.com/laraxot/module_xot_fila5/blob/dev/docs/adr/0042-laravel-day-harness-adoption-boundary.md) · [issue #95](https://github.com/festionali/base_restaurant_fila5/issues/95) · [contratti del package](contracts-01.md).

- **BMAD**: la Story dell'owner è il Task Contract; prima di cambiare una decisione o una promessa fissa `scope`, `must_not_change`, `evidence`, `approval_required` nei task rischiosi.
- **Verifica**: `php .harness/bin/verify` dalla root controlla solo la struttura; la prova funzionale (Pest dell'owner, browser E2E) è separata. Senza group Pest o con suite non eseguita lo stato è **NON DIMOSTRATO**, mai PASS presunto.
- **ECC**: un indice con marker di merge è invalido; citare una suite non significa averla eseguita (`pass`, `fail`, `non eseguito`).
- **Second Brain**: QMD/Graphify e `.harness/memory/{facts,lessons}.md` sono puntatori a evidenza datata, non copie degli ADR.

## Altri ADR della cartella

Voci aggiunte il 2026-12-18 perché l'indice non le citava (gate `PackagesHaveContractsAndAdrTest`). Le copie `superseded` rimandano al file numerato.

- [Validità temporale e versionamento del catalogo geografico](decisions-01.md) — proposed
- [0008-get-by-vs-resolve-naming.md](decisions-01.md) — accepted
- [Livelli territoriali piatti con appartenenza dei comuni e validita' propria](decisions-01.md) — accepted


---

## Fonte: `docs/adr/geo-uses-proxy-for-osm.md`

---
title: "Stub — Geo usa un proxy applicativo per OSM (superseded)"
type: decision
status: superseded
module: Geo
decision-makers: [team back office]
created: 2026-11-24
updated: 2026-11-26
superseded_by: ./0003-osm-proxy-tile-nominatim.md
qmd: "stub superseded ADR Geo geo-uses-proxy-for-osm → 0003-osm-proxy-tile-nominatim"
---

# Stub — Geo usa un proxy applicativo per OSM (superseded)

STUB → [0003-osm-proxy-tile-nominatim.md](decisions-01.md)

## Contesto

Esisteva una versione breve della decisione «tile e geocoding OpenStreetMap
passano dal nostro server». Il canone del modulo usa basename `NNNN-slug.md` e
un solo ADR vivo per decisione.

## Driver della decisione

- Un solo ADR vivo per la stessa decisione (DRY): il file breve duplicava
  `0003-osm-proxy-tile-nominatim.md`, che contiene misure, policy OSMF e link.
- Path legacy non devono restare ADR completi duplicati.
- I link storici al kebab devono puntare al canone numerato.

## Alternative scartate

- Tenere due ADR vivi sulla stessa decisione: doppia fonte di verità.
- Cancellare il file senza nota: rompe i link legacy al path kebab.

## Decisione

Questo file è **superseded**. Canonico:
[0003-osm-proxy-tile-nominatim.md](decisions-01.md), che riporta
anche la verifica `OsmProxyTest` e il throttle delle rotte.

## Conseguenze

- Pro: un solo ADR da aggiornare (`0003-…`); il kebab resta un puntatore.
- Contro: chi apre il kebab deve seguire il link al canone.

## Conferma

- Contenuto decisionale solo in `0003-osm-proxy-tile-nominatim.md`.
- Frontmatter `status: superseded` e link relativo al canone presenti.


---

## Fonte: `docs/adr/geocoding-preferred-provider-with-fallback.md`

---
title: "ADR — Geocodifica: provider preferito da configurazione, poi catena di fallback letterale"
type: stub
status: superseded
module: Geo
tags: [adr, geo, geocoding, providers, config, phpstan]
created: 2026-06-30
updated: 2026-11-24
related:
  - ../../app/Actions/GetAddressDataFromFullAddressAction.php
  - ../../config/config.php
  - ../contracts/get-address-data-from-full-address-action.md
  - ../../tests/Unit/Actions/GetAddressDataFromFullAddressActionTest.php
superseded_by: ./0002-geocoding-preferred-provider-with-fallback.md
---

Superseded da [0002-geocoding-preferred-provider-with-fallback.md](decisions-01.md): questa copia senza numero resta solo per i vecchi collegamenti (Xot ADR README, «Duplicati e superseded»).

# ADR: geocodifica con provider preferito da configurazione e catena di fallback letterale

## Contesto

- `app/Actions/` contiene un'Action per ciascun provider di geocodifica (Google, Photon, Nominatim, Bing, HERE, Mapbox,
  OpenCage, LocationIQ…): ognuna integra un'API diversa (firma, parsing, campi restituiti).
- Il dispatcher `GetAddressDataFromFullAddressAction` provava sempre gli stessi 7 provider nello stesso ordine, con un
  array scritto nel codice: per cambiare provider bisognava cambiare codice.
- Le chiavi dei provider non stanno nel repository: quale provider sia "vivo" lo sa solo l'installazione.
- Vincolo misurato su PHPStan livello max (Larastan): `app($class)->execute()` è tipizzato come l'Action concreta solo se
  `$class` è un `class-string` letterale risolto nello stesso metodo del `try` che lo usa; passato da `config()` o da un
  metodo helper degrada a `mixed` (riproduzione descritta nel commento in testa al metodo).

Domanda: come scegliere il provider per installazione, senza deploy, mantenendo il codice tipizzato?

## Decisione

- Chiave `geo.driver` (`GEO_DRIVER`, default `google_maps`) in `config/config.php`.
- `GetAddressDataFromFullAddressAction::execute()` tiene la mappa `chiave => Action::class` **letterale nel metodo**, mette
  in testa il provider di `geo.driver` se è una chiave nota, e prova gli altri nell'ordine storico
  (`google_maps, photon, nominatim, bing_maps, here, mapbox, opencage`). Il primo `AddressData` vince; le eccezioni dei
  provider finiscono in `getErrors()`.
- Le Action dei singoli provider restano separate: nessuna classe "driver generica".

## Alternative scartate

- Mappa dei provider in `config/config.php`: configurabile anche l'ordine, ma il tipo di ritorno degrada a `mixed` e
  PHPStan max fallisce; servirebbero cast e assert in ogni ramo.
- Un'unica Action "driver" parametrica per tutti i provider: riscrittura di tutte le integrazioni, che hanno risposte
  diverse; nessun guadagno finché la scelta è per installazione.
- Strategy/Manager alla Laravel (`Manager::driver()`): più codice e un registro da mantenere, per sette rami fissi.
- Lasciare l'ordine fisso: ogni installazione che non ha la chiave Google paga un tentativo fallito a ogni geocodifica.

## Conseguenze

- Pro: provider scelto da env, nessun cambio di comportamento per chi non imposta `GEO_DRIVER`; il codice resta tipizzato.
- Contro: aggiungere un provider vuol dire toccare la mappa nel metodo (e questo ADR); l'ordine dei fallback non è
  configurabile.
- Debito: la `Notification` costruita a fine catena non viene mai inviata (manca `send()`); questa catena non ha cache né
  limite di frequenza, quindi il ramo Nominatim non rispetta la policy come fa il proxy di `QueryNominatimAction`.
- Debito: il duplicato `app/Actions/FilterCoordinatesInRadius.php` (condizione invertita `>= $raggio`, nessun chiamante;
  la regola usa `FilterCoordinatesInRadiusAction`) era stato segnato da togliere ma è ancora nel modulo.

## Verifica

- `cd laravel && vendor/bin/pest Modules/Geo/tests/Unit/Actions/GetAddressDataFromFullAddressActionTest.php --group=GEO-GEOCODE-INV-1`:
  con `geo.driver = photon` risponde Photon e Google non viene interrogato. `--group=GEO-GEOCODE-INV-2` prova che un
  provider che lancia non ferma la catena.
- `./vendor/bin/phpstan analyse Modules/Geo` fallisce se la mappa viene spostata fuori dal metodo senza ritipizzarla.
- Solo revisione: l'ordine di fallback (GEO-GEOCODE-INV-4) non ha un test.


---

## Fonte: `docs/adr/index.md`

---
title: "Architecture Decision Records — Geo"
type: index
unit: Geo
status: active
created: 2026-11-26
updated: 2026-12-24
---

# Architecture Decision Records — Geo

Indice operativo della cartella owner-local. Il formato e la governance condivisi sono in [Xot](../../../Xot/docs/adr/README.md).

- [0001-map-components-lit-light-dom.md](decisions-01.md)
- [0002-geocoding-preferred-provider-with-fallback.md](decisions-01.md)
- [0003-osm-proxy-tile-nominatim.md](decisions-01.md)
- [0004-no-service-geo-integrations.md](decisions-01.md)
- [0005-route-cache-includes-proxy.md](decisions-01.md)
- [0006-mobile-geolocation-strategy.md](decisions-01.md)
- [0007-validita-temporale-catalogo-geografico.md](decisions-01.md)
- [0008-get-by-vs-resolve-naming.md](decisions-01.md)
- [0009-livelli-territoriali-piatti-con-appartenenza-e-validita.md](decisions-01.md)

Stub superseded (punta al canonico): [geo-uses-proxy-for-osm.md](decisions-01.md) → `0003-osm-proxy-tile-nominatim.md`.


---

## Fonte: `docs/adr/map-components-lit-light-dom.md`

---
title: "ADR — Componenti mappa Lit in Light DOM con pane Leaflet protetto"
type: stub
status: superseded
module: Geo
tags: [adr, geo, lit, leaflet, light-dom, livewire, wizard]
created: 2026-04-22
updated: 2026-11-24
related:
  - ../../resources/js/components/coordinate-picker-lit.js
  - ../../resources/js/components/location-picker-lit.js
  - ../../resources/js/components/map-picker-lit.js
superseded_by: ./0001-map-components-lit-light-dom.md
---

Superseded da [0001-map-components-lit-light-dom.md](decisions-01.md): questa copia senza numero resta solo per i vecchi collegamenti (Xot ADR README, «Duplicati e superseded»).

# ADR: componenti mappa Lit in Light DOM, con il pane Leaflet protetto da `guard`

## Contesto

- I campi mappa del modulo (picker di coordinate, luogo, geopoint, mappa) vivono dentro form Filament a più step (wizard)
  e tab, ridisegnati da Livewire a ogni aggiornamento di stato.
- Con lo Shadow DOM i componenti soffrivano di: mappa grigia quando nascono in uno step nascosto (Leaflet misura un
  contenitore di 0 px), istanza della mappa persa quando Lit ridisegna il template dopo un aggiornamento Livewire, CSS di
  Leaflet e icone non applicati dentro la shadow root.
- Il componente usato dal pannello è `coordinate-picker-lit` (`vite.config.js`, `app/Providers/Filament/AdminPanelProvider.php`,
  viste `resources/views/filament/forms/components/*.blade.php`).

Domanda: come rendere stabili le mappe Leaflet dentro componenti Lit montati e ridisegnati da Livewire?

## Decisione

- Light DOM: i componenti mappa definiscono `createRenderRoot() { return this; }`, così CSS di Leaflet e del tema si
  applicano e Livewire vede il markup.
- Il contenitore della mappa è avvolto in `guard([], () => html\`…\`)`: Lit non lo ridisegna mai, l'istanza Leaflet sopravvive.
- `ResizeObserver` + `map.invalidateSize()`: la mappa si ricalcola quando lo step o il tab diventa visibile.
- Le icone sono template `html`, non stringhe, per non essere escapate.
- Classi CSS specifiche (es. `.map-picker-leaflet-pane`) al posto di `:host`/`::part`, perché in Light DOM lo stile è globale.

## Alternative scartate

- Shadow DOM con `::part` e stili iniettati: era la situazione di partenza, con i difetti sopra.
- `wire:ignore` sul solo wrapper senza `guard`: Livewire smette di toccare il nodo ma Lit continua a ridisegnare il
  proprio template e a ricreare il contenitore della mappa.
- Ricreare la mappa a ogni `updated()`: perde zoom, posizione e marker trascinati dall'utente, e ricarica i tile.

## Conseguenze

- Pro: mappe stabili negli step e nei tab; lo stile si governa con CSS normale.
- Contro: in Light DOM il CSS è globale: nomi di classe specifici obbligatori.
- Debito misurato (2026-11-24, `grep` su `resources/js`): dei 22 file con `extends LitElement`, 17 usano Light DOM,
  9 usano `guard(` e 12 `ResizeObserver`; restano varianti storiche (`geo-map-lit-new.js`, `geo-map-lit-final.js`,
  `coordinate-picker-lit-stable.js`) da consolidare. Copiare il componente montato dal pannello (`coordinate-picker-lit.js`),
  non le varianti.

## Verifica

Solo revisione: nessun test JS né browser controlla la regola (l'unico spec in `tests/Browser` riguarda i cluster della
mappa di elenco). Controllo rapido su un componente nuovo o modificato: `grep -c "createRenderRoot\|guard(\|ResizeObserver"
resources/js/components/<file>.js` deve trovare tutti e tre; a mano, aprire un wizard con la mappa in uno step non
iniziale e verificare che non resti grigia.


---

## Fonte: `docs/adr/no-service-geo-integrations.md`

---
title: "ADR — integrazioni Geo come Actions"
type: stub
status: superseded
module: Geo
created: 2026-11-23
updated: 2026-11-23
superseded_by: ./0004-no-service-geo-integrations.md
---

Superseded da [0004-no-service-geo-integrations.md](decisions-01.md): questa copia senza numero resta solo per i vecchi collegamenti (Xot ADR README, «Duplicati e superseded»).

# Integrazioni Geo come Actions

## Contesto

`BaseGeoService` era una base astratta non referenziata dal codice di
produzione. Le integrazioni operative sono già esposte dalle Queueable Actions
in `app/Actions`, mentre la regola architetturale del progetto vieta di
aggiungere use case nelle cartelle `app/Services`.

## Decisione

Il codice morto `BaseGeoService` viene rimosso. Le responsabilità HTTP,
cache, rate limiting e trasformazione delle risposte restano nelle Actions
owner, ciascuna con il proprio contratto in `docs/contracts/`.

## Alternative scartate

- Conservare la classe come base futura: avrebbe mantenuto una violazione
  architetturale senza chiamanti verificati.
- Spostarla in `Support`: avrebbe solo nascosto la responsabilità condivisa
  senza risolvere l'assenza di un contratto concreto.
- Reintrodurre un Service wrapper: duplicava le Actions esistenti.

## Conseguenze

- `Modules/Geo/app/Services` non contiene più questa base obsoleta.
- Le nuove integrazioni devono essere Queueable Actions e documentare input,
  output, invarianti, effetti collaterali, errori e limiti.
- I consumer legacy devono migrare verso l'Action specifica, non verso una
  nuova classe base generica.

## Verifica

- `Modules/Xot/tests/Arch/ArchitectureTest.php`, regola «a use case is an Action, not a Service»: nessuna classe nel namespace
  `Modules\Geo\Services` oltre a quelle elencate come debito nella chiave `services` di `Modules/Geo/tests/Arch/debt.php`.
- Stato al 2026-11-24, violazione aperta: `Modules/Geo/app/Services/BaseGeoService.php` e le altre sette classi di `app/Services`
  sono ancora sul disco (elencate in `Modules/Geo/tests/Arch/debt.php`); la rimozione descritta nella Decisione e nelle
  Conseguenze non e' completata. Quando le cartelle spariscono, la chiave `services` del debito diventa `[]`.


---

## Fonte: `docs/adr/osm-proxy-tile-nominatim.md`

---
qmd: "adr proxy openstreetmap tile nominatim privacy consenso"
title: "ADR — Tile e geocoding OpenStreetMap passano dal nostro server"
type: stub
module: Geo
tags: [adr, geo, openstreetmap, nominatim, privacy, gdpr, consenso]
created: 2026-11-17
updated: 2026-11-24
status: superseded
issues:
  - "https://github.com/laraxot/theme_sixteen_fila5/issues/106"
related:
  - ../../../Gdpr/docs/stories/0019-dcp-454-terze-parti-prima-del-consenso-gravatar-e-openstreetmap.story.md
  - ../../app/Actions/Osm/FetchOsmTileAction.php
  - ../../app/Actions/Osm/QueryNominatimAction.php
  - ../contracts/fetch-osm-tile-action.md
  - ../contracts/query-nominatim-action.md
  - ../../tests/Feature/OsmProxyTest.php
superseded_by: ./0003-osm-proxy-tile-nominatim.md
---

Superseded da [0003-osm-proxy-tile-nominatim.md](decisions-01.md): questa copia senza numero resta solo per i vecchi collegamenti (Xot ADR README, «Duplicati e superseded»).

# ADR: tile e geocoding OpenStreetMap passano dal nostro server

## Contesto

- Le mappe del front office (home, elenco, dettaglio, wizard) chiedevano i tile a `{a,b,c}.tile.openstreetmap.org` e gli
  indirizzi a `nominatim.openstreetmap.org` direttamente dal browser: OSMF riceveva l'IP del cittadino prima di ogni scelta
  sui cookie (misurato con Playwright il 2026-11-17).
- LG Muenchen 3 O 17493/20: passare l'IP a un terzo senza consenso e' illecito quando il terzo non serve, perche' il servizio
  si puo' ottenere senza contattarlo. Il titolare e' un Comune: il rischio e la responsabilita' sono suoi.
- La ricerca indirizzi interrogava Nominatim mentre si digitava: la Nominatim Usage Policy vieta l'autocompletamento e chiede
  al massimo 1 richiesta al secondo per l'intera applicazione.
- La mappa e' il cuore del servizio (dove sta il problema): non puo' sparire finche' il cittadino non accetta.

## Decisione

- Tile e Nominatim passano da rotte API del modulo Geo (`/api/geo/tiles/osm/...`, `/api/geo/nominatim/{search,reverse}`),
  senza sessione: il browser parla solo con il nostro dominio.
- Il server rispetta le policy di OSMF: User-Agent con contatto, Referer inoltrato, cache su disco di almeno 7 giorni con
  richieste condizionali, 1 richiesta al secondo a Nominatim, cache dei risultati, parametri filtrati.
- La ricerca parte solo con Invio o con il pulsante.
- Il modulo resta agnostico: il proxy si usa solo se il layout lo dichiara su `<html data-geo-tile-url data-geo-nominatim-url>`;
  Nominatim si spegne da configurazione (`geo.config.osm_proxy.nominatim.enabled`), senza deploy.

## Alternative scartate

- Mappa dietro il banner dei cookie: il cittadino che non accetta non puo' indicare dove sta il problema, cioe' non puo' usare
  il servizio.
- Lasciare e dichiarare in informativa: per lo stesso schema la giurisprudenza tedesca ha ritenuto illecito il trasferimento
  non necessario; e l'autocompletamento resterebbe vietato dalla policy di Nominatim.
- Server di tile proprio (OpenMapTiles, tileserver): nessun terzo, ma servono decine di GB di dati e un servizio da mantenere
  per ogni installazione; sproporzionato per il traffico di un Comune.
- Fornitore commerciale (Mapbox, MapTiler): sposta l'IP a un altro terzo, aggiunge un contratto e una chiave.

## Conseguenze

- Pro: zero richieste a domini terzi prima della scelta (13 pagine misurate); mappa piu' veloce (tile dallo stesso dominio, in
  cache: 0,19 s contro 0,69 s alla prima richiesta); meno carico su OSMF; conformita' alle policy di tile e Nominatim.
- Contro: il nostro server porta il traffico dei tile e occupa disco (`storage/app/geo/osm-tiles`, cresce con le zone viste);
  la Tile Usage Policy dice che un proxy e' «generally not recommended»: se OSMF lo chiedesse, si cambia `tiles.upstream`.
- Gli strati scelti esplicitamente dal cittadino (satellitare e topografico Esri, umanitario OSM France) restano diretti: partono
  solo per una sua scelta, e informativa e cookie policy lo dicono.
- Da fare se il traffico cresce: pulizia periodica della cache dei tile piu' vecchi; valutare un tile server proprio.

## Verifica

- `cd laravel && vendor/bin/pest Modules/Geo/tests/Feature/OsmProxyTest.php` (11 test): tile servito dal nostro dominio
  senza cookie con User-Agent e Referer, cache di almeno 7 giorni con richiesta condizionale, copia scaduta se OSM è giù,
  404 fuori griglia senza chiamare OSM, Nominatim in JSON con parametri filtrati e cache, 422 senza chiamata, spegnimento
  da config (503), mai più di 1 richiesta al secondo. Le singole regole hanno un group: vedi le tabelle Invarianti di
  [FetchOsmTileAction](contracts-01.md) e [QueryNominatimAction](contracts-01.md).
- Solo revisione: che i layout che vogliono zero terze parti dichiarino `data-geo-tile-url` / `data-geo-nominatim-url` su
  `<html>` (lettura in `resources/js/components/map/endpoints.js`) e che nessun componente JS chiami Nominatim mentre si
  digita. Nessun test controlla oggi le richieste del browser.


---

## Fonte: `docs/adr/route-cache-includes-proxy.md`

---
title: "ADR — Il proxy Geo resta nella cache delle rotte"
type: stub
status: superseded
module: Geo
created: 2026-11-23
updated: 2026-11-23
issues: []
superseded_by: ./0005-route-cache-includes-proxy.md
---

Superseded da [0005-route-cache-includes-proxy.md](decisions-01.md): questa copia senza numero resta solo per i vecchi collegamenti (Xot ADR README, «Duplicati e superseded»).

# Il proxy Geo resta nella cache delle rotte

## Contesto

Le mappe del front office chiedono tile e geocoding al dominio applicativo.
Le rotte di `Modules/Geo/routes/api.php` sono registrate dal provider del
modulo; una cache delle rotte generata prima della registrazione del provider
nasconde `/api/geo/tiles/osm/...` e restituisce il fallback HTML 404.

## Decisione

Il deploy rigenera la cache con `php artisan route:trans:cache`, con fallback a
`php artisan route:clear` quando il comando localizzato non è disponibile.
Non si aggiungono alias o controller nel tema per compensare una cache obsoleta.

## Alternative scartate

- Chiamare direttamente `tile.openstreetmap.org` dal browser: viola il proxy
  privacy e aggira il contratto del modulo Geo.
- Aggiungere una rotta duplicata nel tema: crea due owner per la stessa API.
- Disabilitare la cache in produzione: peggiora prestazioni e prevedibilità.

## Conseguenze

- Dopo modifiche ai provider o alle rotte è necessario rigenerare la cache.
- La rotta deve mantenere `Content-Type: image/png` per le tile valide.
- Un 404 HTML su una tile è un segnale di bootstrap/cache non aggiornato, non
  una tile geografica invalida.

## Conferma

```bash
cd laravel
php artisan route:trans:cache
php artisan route:list --path=api/geo
```

Devono comparire `geo.nominatim` e `geo.osm.tile`.

## Verifica

- Controllo del deploy (la Conferma sopra): `php artisan route:list --path=api/geo` deve mostrare `geo.osm.tile` e `geo.nominatim`,
  definite in `Modules/Geo/routes/api.php`. `route:trans:cache` e' il comando di `mcamara/laravel-localization`.
- `cd laravel && vendor/bin/pest Modules/Geo/tests/Feature/OsmProxyTest.php` (`Modules/Geo/tests/Feature/OsmProxyTest.php`): una tile
  valida risponde 200 con `image/png` sull'URL `/api/geo/tiles/osm/...`; con la cache obsoleta risponderebbe 404 HTML.
  La rigenerazione della cache resta un controllo di deploy: nessun test citato la copre.


---

## Fonte: `docs/wiki/decisions/README.md`

---
title: "README"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "README"
issues: []
discussions: []
---

# Geo Wiki Decisions

Bucket canonico per decisioni tecniche persistenti del modulo Geo.
# $(basename "$d")

This directory is part of the Geo module LLM wiki.

- concepts: distilled conceptual pages and patterns.
- entities: reference pages for models, components, classes.
- sources: raw sources and original documents (mirrors of docs/raw when needed).
- comparisons: side-by-side comparisons, decisions, diffs.
- decisions: ADRs and architecture choices.
- troubleshooting: operational runbooks and troubleshooting guides.
- _archive: historical content (not used for ingestion).
- _templates: templates & skeletons for wiki pages.
