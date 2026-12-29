---
title: "Contratti: operazioni generali — modulo Geo"
type: contract-group
module: Geo
owner: Geo
status: accepted
created: 2026-12-24
updated: 2026-12-24
qmd: "Geo Contratti: operazioni generali contratto invarianti"
---

# Contratti: operazioni generali

Contratti di comportamento delle operazioni di questo dominio, uno per sezione, a testo integrale. Il docblock di ogni classe rimanda qui con `@contract`.

- [<operazione> — contratto comportamentale](_template.md) · `contracts/_template.md` · stato proposed
- [GetAddressDataFromFullAddressAction](#get-address-data-from-full-address-action-83663e6be2) · `contracts/get-address-data-from-full-address-action.md` · stato active
- [GetAddressFromNominatimAction](#get-address-from-nominatim-action-a6461c3b17) · `contracts/get-address-from-nominatim-action.md` · stato active
- [GetCoordinatesAction](#get-coordinates-action-38e3c1cfb0) · `contracts/get-coordinates-action.md` · stato active
- [GetCoordinatesByAddressAction](#get-coordinates-by-address-action-9d2358e6d0) · `contracts/get-coordinates-by-address-action.md` · stato active
- [Esito anonimo di una richiesta di posizione — contratto comportamentale](#record-geolocation-report-action-6205e51d98) · `contracts/record-geolocation-report-action.md` · stato accepted
- [UpdateClientCoordinatesBulkAction](#update-client-coordinates-bulk-action-d2fc56c5a0) · `contracts/update-client-coordinates-bulk-action.md` · stato active
- [UpdateCoordinatesAction](#update-coordinates-action-6af97cb8ad) · `contracts/update-coordinates-action.md` · stato active
- [UpdateCoordinatesFromAddressAction](#update-coordinates-from-address-action-ed9dc66b46) · `contracts/update-coordinates-from-address-action.md` · stato active

<a id="get-address-data-from-full-address-action-83663e6be2"></a>

## GetAddressDataFromFullAddressAction

Fonte `contracts/get-address-data-from-full-address-action.md` · stato active

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Contratto — GetAddressDataFromFullAddressAction"
action: "Modules\\Geo\\Actions\\GetAddressDataFromFullAddressAction"
module: Geo
status: active
tags: [contract, action, geocoding, providers, privacy]
created: 2026-11-24
updated: 2026-11-26
related:
  - ../adr/0002-geocoding-preferred-provider-with-fallback.md
  - ../../app/Actions/GetAddressDataFromFullAddressAction.php
  - ../../tests/Unit/Actions/GetAddressDataFromFullAddressActionTest.php
~~~

</details>

Dispatcher della geocodifica lato server: prova il provider preferito (`geo.driver`), poi gli altri in ordine fisso, e
restituisce il primo risultato. Perché è fatto così: [ADR provider preferito con fallback](../adr/0002-geocoding-preferred-provider-with-fallback.md).
Sorgente: `app/Actions/GetAddressDataFromFullAddressAction.php`. Chiamanti di produzione:
[UpdateCoordinatesFromAddressAction](#update-coordinates-from-address-action-ed9dc66b46) (riga 75) e
[UpdateClientCoordinatesBulkAction](#update-client-coordinates-bulk-action-d2fc56c5a0) (riga 38); nessun chiamante dal front office.

Contratto di comportamento (regola: `Modules/Xot/docs/adr/rules/action-behavioral-contract.md`). Prova:
`cd laravel && vendor/bin/pest Modules/Geo/tests/Unit/Actions/GetAddressDataFromFullAddressActionTest.php`
(oppure `--group=GEO-GEOCODE-INV-<N>`).

### Input

- `string $fullAddress`: indirizzo libero. **È un dato personale** e parte così com'è verso i provider esterni.
- Configurazione: `geo.driver` (`GEO_DRIVER`, default `google_maps`; chiavi valide: `google_maps`, `photon`, `nominatim`,
  `bing_maps`, `here`, `mapbox`, `opencage`). Le credenziali dei provider stanno solo in `.env` e si leggono da
  `geo.config.api_keys` (`google_maps`, `bing_maps`, `here`, `mapbox`, `opencage`); Photon e Nominatim non vogliono chiavi.

### Output

- `AddressData` del primo provider che ne restituisce uno; `null` se nessuno risponde.
- `getErrors()`: `Collection<int, string>` con i messaggi delle eccezioni dei provider falliti nell'ultima `execute()`
  (azzerata a ogni chiamata, riga 46). È stato dell'istanza: leggerla subito dopo la propria `execute()` sulla stessa istanza.

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| GEO-GEOCODE-INV-1 | Il provider di `geo.driver` (se è una chiave nota) è interrogato per primo; al primo `AddressData` la catena si ferma e i provider successivi non sono interrogati. Violata = ogni geocodifica spende richieste (e quota) su provider non scelti. | `GEO-GEOCODE-INV-1` |
| GEO-GEOCODE-INV-2 | Un provider che lancia un'eccezione non interrompe la catena: il suo messaggio va in `getErrors()` e si passa al successivo. | `GEO-GEOCODE-INV-2` |
| GEO-GEOCODE-INV-3 | Se tutti i provider falliscono il risultato è `null`, mai un'eccezione verso il chiamante. | `GEO-GEOCODE-INV-3` |
| GEO-GEOCODE-INV-4 | Ordine di fallback fisso: `google_maps, photon, nominatim, bing_maps, here, mapbox, opencage`; `geo.driver` ne sposta uno in testa senza cambiare l'ordine degli altri (righe 58-73). | — (non dimostrato) |
| GEO-GEOCODE-INV-5 | Un provider che risponde `null` («nessun risultato») non è un errore: la catena prosegue e `getErrors()` non riceve nessun messaggio (righe 81-88). | — (non dimostrato) |

**Dimostrato** (`GetAddressDataFromFullAddressActionTest.php`): INV-1 con `geo.driver = photon` e due provider
sostituiti nel container (Photon risponde, Google non è chiamato); INV-2 con Photon che lancia e Google che risponde
(messaggio `photon down` in `getErrors()`); INV-2 e INV-3 insieme con tutti i provider a 503 (`null` e
`getErrors()` non vuota). **Promesso ma non coperto**: INV-4 e INV-5. I test «returns AddressData when first service
succeeds» e «initializes with empty errors collection» controllano solo che `getErrors()` parta vuota.

### Effetti collaterali

- Per ogni provider provato: risoluzione dal container (`app($service)`) e una richiesta HTTP a un servizio esterno:
  Google Maps, Photon (`photon.komoot.io`), Nominatim (`nominatim.openstreetmap.org`), Bing, HERE, Mapbox, OpenCage;
  fino a sette richieste, una per provider, con le credenziali lette da `geo.config.api_keys.*`.
- `$this->errors` riceve il messaggio di ogni `\Exception` catturata.
- Nessuna scrittura sul DB, nessuna cache, nessuna notifica inviata (vedi «Non fa»).

### Errori

- Nessuna eccezione per provider falliti: ritorno `null` e messaggi in `getErrors()` (INV-2, INV-3).
- Si cattura solo `\Exception`: un `\Error` (es. `TypeError`) di un provider esce dall'Action.
- Provider senza chiave: di norma lancia (es. `GoogleMapsApiException::missingApiKey()`), il messaggio finisce in
  `getErrors()` e la catena prosegue.
- Il docblock di `execute()` dichiarava `@throws \RuntimeException`, ma l'Action non lancia: vale questo
  contratto, l'Action non lancia.

### Non fa

- Non mostra notifiche: chi vuole avvisare l'utente legge `getErrors()`.
- Non mette in cache i risultati né rispetta i limiti di frequenza dei provider: la chiamata a Nominatim di questa
  catena (`Nominatim\GetAddressFromNominatimAction`) **non** passa dal limitatore di `QueryNominatimAction`
  ([contratto](#get-address-from-nominatim-action-a6461c3b17)). Per geocodifiche dal browser si usa il proxy
  `/api/geo/nominatim`, non questa Action.
- Non scrive sul DB: lo fa `UpdateCoordinatesFromAddressAction`.
- Non legge la lista dei provider da config: la mappa è letterale nel metodo per un vincolo di PHPStan (vedi ADR).
- Non chiede consenso né anonimizza l'indirizzo prima di inviarlo ai provider.

### Limiti noti

- Dati personali verso terzi: l'indirizzo completo può arrivare fino a sette fornitori diversi (uno solo se risponde il
  primo). Oggi le Action chiamanti sono azioni di back office (Filament); un uso dal front office richiede una
  decisione sulla base giuridica.
- I messaggi delle eccezioni sono copiati in `getErrors()` senza filtro, e i chiamanti li mostrano in una notifica
  (`CoordinatesSection.php`, `UpdateCoordinatesBulkAction.php`). Un errore di rete di cURL accoda l'URL richiesto, query
  string compresa (`vendor/guzzlehttp/guzzle/src/Handler/CurlFactory.php:1128-1139`), e Google, Bing e Mapbox
  mettono la chiave nella query (`GetAddressFromGoogleMapsAction.php:59-62`): **da verificare con una prova** se la
  chiave può finire a schermo.
- `app(GetAddressDataFromFullAddressAction::class)` crea un'istanza nuova a ogni chiamata (nessun `singleton` in
  `GeoServiceProvider`): `getErrors()` si legge solo sull'istanza che ha eseguito.


<a id="get-address-from-nominatim-action-a6461c3b17"></a>

## GetAddressFromNominatimAction

Fonte `contracts/get-address-from-nominatim-action.md` · stato active

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Contratto — GetAddressFromNominatimAction"
action: "Modules\\Geo\\Actions\\Nominatim\\GetAddressFromNominatimAction"
module: Geo
status: active
tags: [contract, action, geocoding, nominatim, openstreetmap, privacy]
created: 2026-11-26
updated: 2026-11-26
related:
  - query-nominatim-action.md
  - get-address-data-from-full-address-action.md
  - ../adr/0003-osm-proxy-tile-nominatim.md
  - ../../app/Actions/Nominatim/GetAddressFromNominatimAction.php
~~~

</details>

Geocodifica un indirizzo su Nominatim (OpenStreetMap) e lo restituisce come `AddressData`. È il ramo `nominatim` della
catena di [GetAddressDataFromFullAddressAction](#get-address-data-from-full-address-action-83663e6be2) (riga 61 del dispatcher) ed è
l'unico chiamante di produzione. Sorgente: `app/Actions/Nominatim/GetAddressFromNominatimAction.php`. Nessun test la
esercita (`rg -l GetAddressFromNominatimAction Modules/Geo/tests` non trova nulla).

**Non è il proxy OpenStreetMap.** Il progetto prescrive che il geocoding OSM passi dal proxy del modulo
([ADR](../adr/0003-osm-proxy-tile-nominatim.md), [QueryNominatimAction](osm.md#query-nominatim-action-5a4d79e088)); questa Action chiama
Nominatim direttamente dal server, senza le garanzie del proxy.

Contratto di comportamento (regola: `Modules/Xot/docs/adr/rules/action-behavioral-contract.md`).

### Input

- `string $address`: indirizzo libero. **È un dato personale**: parte verso OSMF.

### Output

- `AddressData` costruito dal primo risultato; `null` se la risposta non è 2xx o la lista è vuota.

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| GEO-NOMCHAIN-INV-1 | Per esecuzione parte una sola richiesta GET a `https://nominatim.openstreetmap.org/search` con `format=json`, `addressdetails=1`, `limit=1` (righe 35-42). | — (non dimostrato) |
| GEO-NOMCHAIN-INV-2 | Una risposta non 2xx o senza risultati dà `null`, non un'eccezione (righe 50-59). | — (non dimostrato) |

Nessuna invariante è dimostrata (vedi «Backlog test» nel README).

### Effetti collaterali

- Una richiesta HTTP GET a Nominatim con lo User-Agent fisso `Xot/1.0`. Nessuna cache, nessun limite di frequenza,
  nessuna scrittura locale.

### Errori

- Status non 2xx = `null`.
- Un errore di rete (`ConnectionException`) non è catturato: esce dall'Action; nella catena lo cattura
  `GetAddressDataFromFullAddressAction` (che lo registra in `getErrors()` e prosegue), altrove esce al chiamante.

### Non fa

- Non rispetta la Nominatim Usage Policy come fa il proxy: 1 richiesta al secondo per tutta l'applicazione, User-Agent con
  contatto, cache dei risultati, interruttore `geo.config.osm_proxy.nominatim.enabled`.
- Non filtra né limita i parametri: `q` è l'indirizzo così com'è.
- Non passa dalla rotta `/api/geo/nominatim` né condivide il limitatore `geo:nominatim:upstream` di `QueryNominatimAction`.

### Limiti noti

- Aggira l'ADR del proxy lato server: se la catena arriva al ramo `nominatim` più volte al secondo (per esempio in una
  bulk action) OSMF riceve più di una richiesta al secondo dallo stesso IP e può bloccarlo. Lo spegnimento da
  configurazione (`nominatim.enabled`) non ha effetto su questo percorso. Proposta: far passare questa Action da
  `QueryNominatimAction` (decisione del lead, non presa in questa passata).
- Valori inventati quando il risultato è incompleto: `latitude`/`longitude` valgono `0` se mancano (riga 65-66),
  `country` vale `Italia` e `country_code` vale `IT` (riga 67, 69), `postal_code` è testo, con gli zeri iniziali, e `null` se manca.
  Chi scrive le coordinate (`UpdateCoordinatesFromAddressAction`) potrebbe scrivere `0,0`.
- `locality` e `district` sono entrambi `address.suburb` (righe 71 e 75).


<a id="get-coordinates-action-38e3c1cfb0"></a>

## GetCoordinatesAction

Fonte `contracts/get-coordinates-action.md` · stato active

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Contratto — GetCoordinatesAction"
action: "Modules\\Geo\\Actions\\GetCoordinatesAction"
module: Geo
status: active
tags: [contract, action, geocoding, google-maps, external-services, privacy]
created: 2026-11-26
updated: 2026-11-26
related:
  - update-coordinates-action.md
  - ../../app/Actions/GetCoordinatesAction.php
  - ../../tests/Unit/Actions/GetCoordinatesActionTest.php
~~~

</details>

Coordinate di un indirizzo dalla Google Maps Geocoding API. Sorgente: `app/Actions/GetCoordinatesAction.php`. Chiamante
di produzione al 2026-11-26: solo `UpdateCoordinatesAction` (riga 32, [contratto](#update-coordinates-action-6af97cb8ad)).

Contratto di comportamento (regola: `Modules/Xot/docs/adr/rules/action-behavioral-contract.md`). Prova:
`cd laravel && vendor/bin/pest Modules/Geo/tests/Unit/Actions/GetCoordinatesActionTest.php`
(oppure `--group=GEO-GETCOORDS-INV-<N>`).

### Input

- `string $formattedAddress`: indirizzo libero. **È un dato personale**: parte verso Google.
- Configurazione: chiave `geo.config.api_keys.google_maps` (da `GOOGLE_MAPS_API_KEY`).
  Il valore, quando c'è, sta solo in `.env`.

### Output

- `Modules\Geo\Datas\LocationData` con `latitude`, `longitude` (float) del **primo** risultato e `address` uguale
  all'indirizzo ricevuto; `null` se Google non trova nulla.

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| GEO-GETCOORDS-INV-1 | Senza chiave configurata lancia `\RuntimeException('Google Maps API key not found')` prima di ogni richiesta (righe 35-38). | `GEO-GETCOORDS-INV-1` |
| GEO-GETCOORDS-INV-2 | Una risposta HTTP non 2xx lancia `\RuntimeException('Failed to get coordinates from Google Maps API')`. | `GEO-GETCOORDS-INV-2` |
| GEO-GETCOORDS-INV-3 | Un corpo non JSON lancia `\RuntimeException('Invalid JSON response from Google Maps API')`. | `GEO-GETCOORDS-INV-3` |
| GEO-GETCOORDS-INV-4 | Se `status` non è `OK` o `results` è vuoto restituisce `null`, mai un'eccezione: `ZERO_RESULTS`, `OVER_QUERY_LIMIT` e `REQUEST_DENIED` sono indistinguibili. | `GEO-GETCOORDS-INV-4` |
| GEO-GETCOORDS-INV-5 | Con più risultati si usa il primo; le coordinate sono `float` e `address` è l'indirizzo in ingresso, non quello normalizzato da Google. | `GEO-GETCOORDS-INV-5` |

**Dimostrato** (`GetCoordinatesActionTest.php`, `Http::fake` su `maps.googleapis.com`, chiave impostata a mano nel test):
INV-1 con chiave `null`; INV-2 con 500 e 408; INV-3 con corpo `Invalid JSON`; INV-4 con `ZERO_RESULTS`,
`OVER_QUERY_LIMIT`, `REQUEST_DENIED` e `results` vuoto; INV-5 con due risultati. **Non coperto**: che la richiesta
non parta senza chiave (il test controlla solo l'eccezione) e il comportamento con un errore di rete vero (il test
«network timeout» simula un 408, non una `ConnectionException`).

### Effetti collaterali

In ordine:

1. Lettura della configurazione; senza chiave si ferma (INV-1).
2. Una richiesta HTTP GET a `https://maps.googleapis.com/maps/api/geocode/json` con `address` e `key` nella query
   string, senza timeout impostato (vale il predefinito del client HTTP), senza cache, senza limite di frequenza.
3. Nessuna scrittura (DB, file, notifiche).

### Errori

- `\RuntimeException` con messaggio fisso per chiave mancante, HTTP non 2xx, JSON non valido (INV-1, INV-2, INV-3): i
  messaggi non contengono URL né chiave.
- Un errore di rete (rete assente, timeout) **non** è catturato: esce come `Illuminate\Http\Client\ConnectionException`,
  il cui messaggio può riportare l'URL con la chiave (stesso meccanismo descritto in
  [GetAddressDataFromFullAddressAction](#get-address-data-from-full-address-action-83663e6be2), «Limiti noti»).

### Non fa

- Non distingue quota esaurita e credenziali rifiutate da «indirizzo non trovato» (INV-4).
- Non restituisce componenti dell'indirizzo (città, CAP, via): per quelli c'è `GoogleMaps\GetAddressFromGoogleMapsAction`.
- Non usa il provider configurato in `geo.driver` né i fallback.
- Non scrive sul DB: lo fa `UpdateCoordinatesAction`.

### Limiti noti

- La tipizzazione dichiara `status` e `results` sempre presenti: un JSON valido senza quei campi dà un errore PHP
  (`Undefined array key`), non `null`.


<a id="get-coordinates-by-address-action-9d2358e6d0"></a>

## GetCoordinatesByAddressAction

Fonte `contracts/get-coordinates-by-address-action.md` · stato active

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Contratto — GetCoordinatesByAddressAction"
action: "Modules\\Geo\\Actions\\GetCoordinatesByAddressAction"
module: Geo
status: active
tags: [contract, action, geocoding, coordinates, privacy, external-services]
created: 2026-11-26
updated: 2026-11-26
related:
  - get-address-data-from-full-address-action.md
  - get-address-from-nominatim-action.md
  - ../adr/0003-osm-proxy-tile-nominatim.md
  - ../../app/Actions/GetCoordinatesByAddressAction.php
  - ../../tests/Unit/Actions/GetCoordinatesByAddressActionTest.php
~~~

</details>

Da un indirizzo libero a una coppia di coordinate (`CoordinatesData`), provando fino a cinque servizi esterni in cascata.
Sorgente: `app/Actions/GetCoordinatesByAddressAction.php`. **È un secondo dispatcher di geocodifica, distinto da
[GetAddressDataFromFullAddressAction](#get-address-data-from-full-address-action-83663e6be2)**: provider, ordine, chiavi di
configurazione e gestione degli errori sono diversi. Chiamanti di produzione al 2026-11-26: nessuno
(`rg "GetCoordinatesByAddressAction" Modules Themes app`, esclusi test e docs); si risolve solo dal container.

Contratto di comportamento (regola: `Modules/Xot/docs/adr/rules/action-behavioral-contract.md`). Prova:
`cd laravel && vendor/bin/pest Modules/Geo/tests/Unit/Actions/GetCoordinatesByAddressActionTest.php`
(oppure `--group=GEO-BYADDRESS-INV-<N>`).

### Input

- `string $address`: indirizzo libero. **È un dato personale** e parte verso i servizi elencati sotto.
- Chiavi di configurazione (solo i nomi; i valori stanno in `.env`): `google_maps`, `bing_maps` e `opencage` sotto
  `geo.config.api_keys`. Nominatim e Open-Meteo non vogliono chiavi.

### Output

- `CoordinatesData` (`latitude`, `longitude`) del primo servizio che trova un risultato; `null` se nessuno lo trova o se
  l'indirizzo è vuoto.

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| GEO-BYADDRESS-INV-1 | Un indirizzo vuoto o di soli spazi dà `null` senza alcuna richiesta e senza notifica (ritorno anticipato, righe 28-31). Violata = quota e richieste spese per una domanda senza risposta. | `GEO-BYADDRESS-INV-1` |
| GEO-BYADDRESS-INV-2 | Google, Bing e OpenCage senza chiave configurata (assente o stringa vuota) sono saltati senza richiesta. | — (non dimostrato) |
| GEO-BYADDRESS-INV-3 | Ordine fisso Google, Bing, OpenCage, Nominatim, Open-Meteo; il primo risultato vince e i successivi non sono interrogati (catena di `??`, righe 34-38). | — (non dimostrato) |
| GEO-BYADDRESS-INV-4 | Se nessun servizio restituisce coordinate (risposte vuote, `ZERO_RESULTS`, status HTTP non 2xx) il risultato è `null`, non un'eccezione. | `GEO-BYADDRESS-INV-4` |

**Dimostrato** (`GetCoordinatesByAddressActionTest.php`, rete bloccata con `Http::preventStrayRequests()`): INV-1 con
`Http::assertNothingSent()`; INV-4 con Google che risponde `ZERO_RESULTS` e tutti gli altri a `[]`. **Promesso ma non
coperto**: INV-2 (il test «google api key not configured» controlla solo che il risultato sia `null`, non che Google
non sia stato chiamato) e INV-3.

### Effetti collaterali

In ordine, fermandosi al primo risultato:

1. Con indirizzo vuoto: nessuno (INV-1).
2. Google (`maps.googleapis.com`), Bing (`dev.virtualearth.net`, **in `http://`**, `GeoApiEndpoints::BING_LOCATIONS`),
   OpenCage (`api.opencagedata.com`): una richiesta GET ciascuno, solo se la chiave c'è. La chiave viaggia nella query
   string.
3. Nominatim (`nominatim.openstreetmap.org/search`, `limit=1`): richiesta GET diretta, **senza** passare da
   `QueryNominatimAction`, senza limite di frequenza, senza cache, con lo User-Agent predefinito del client HTTP.
4. Open-Meteo (`api.open-meteo.com/v1/geocoding`, `count=1`): richiesta GET, nessuna chiave.
5. Se nessuno risponde: una `Notification` Filament `danger` e `persistent` con testo inglese fisso, **inviata** (`send()`).

### Errori

- Status HTTP non 2xx, JSON senza i campi attesi o lista vuota di un servizio = si passa al servizio successivo.
- Nessun errore di rete è catturato: una `ConnectionException` (rete assente, timeout) esce dall'Action e **interrompe**
  la catena senza provare i servizi successivi.
- L'esito «nessuno ha risposto» non distingue «indirizzo non trovato» da «tutti i servizi in errore».

### Non fa

- Non sceglie il provider da configurazione (`geo.driver` vale per `GetAddressDataFromFullAddressAction`, non qui).
- Non restituisce città, CAP o via: solo latitudine e longitudine.
- Non scrive sul DB, non mette in cache, non limita le richieste.
- Non passa dal proxy OpenStreetMap (`/api/geo/nominatim`) né rispetta la Nominatim Usage Policy (1 richiesta al
  secondo, User-Agent con contatto): [ADR proxy](../adr/0003-osm-proxy-tile-nominatim.md).
- Non chiede consenso né anonimizza l'indirizzo.

### Limiti noti

- Dato personale verso fino a cinque terzi (Google, Bing, OpenCage, OSMF, Open-Meteo); Bing è chiamato in chiaro
  (`http://`), con la chiave nell'URL.
- Open-Meteo è un geocoder di nomi di luogo, non di indirizzi civici: un indirizzo con via e numero ottiene al
  più il Comune, e quel punto approssimato viene restituito come se fosse esatto.
- La notifica di errore è inviata anche fuori da un contesto Filament (CLI, coda) e il suo testo non è tradotto.
- Codice morto di produzione: nessun chiamante, nessun contratto di uso. Prima di riusarla, valutare di sostituirla con
  `GetAddressDataFromFullAddressAction`, che ha provider configurabile e gestione delle eccezioni.


<a id="record-geolocation-report-action-6205e51d98"></a>

## Esito anonimo di una richiesta di posizione — contratto comportamentale

Fonte `contracts/record-geolocation-report-action.md` · stato accepted

<details><summary>Metadati della fonte</summary>

~~~yaml
status: accepted
action: Modules\Geo\Actions\Geolocation\RecordGeolocationReportAction
created: 2026-12-09
updated: 2026-12-10
~~~

</details>

Classe o superficie: `Modules\Geo\Actions\Geolocation\RecordGeolocationReportAction`, esposta da
`POST /api/geo/location-reports` (`GeolocationReportController`, gruppo `api`, `throttle:20,1`).
Riferimento nel codice: `@see ../../../docs/contracts/record-geolocation-report-action.md`.
Perche': [ADR 0006](../adr/0006-mobile-geolocation-strategy.md), punto «sapere quali telefoni falliscono».

### Input

- Corpo JSON mandato da `reportLocationOutcome()` (`geolocation-strategy.js`): `outcome` (`precise`, `approximate`,
  `error`), `error_code` (1-3), `accuracy` (metri), `stage` (`fast`, `precise`, `refine`), `permission` (`granted`,
  `prompt`, `denied`, `unknown`), `duration_ms` (0-120000), `in_app`, `native`, `explicit` (booleani).
- Gli elenchi ammessi sono backed enum (ADR Xot 0053): `GeolocationOutcomeEnum`, `GeolocationStageEnum`,
  `GeolocationPermissionEnum` in `app/Enums/`. Nel log va il valore stringa (`->value`), identico a prima; etichette in
  `lang/{it,en,de,es,fr,pl}/geolocation_*_enum.php`, verificate da `tests/Unit/Enums/GeolocationReportEnumsTest.php`.
- User agent dall'intestazione della richiesta.
- Qualsiasi altro campo (anche coordinate) viene ignorato.

### Output

- La riga scritta (array), oppure `null` se `outcome` non e' riconoscibile (niente scritto).
- HTTP: sempre `204` senza corpo.

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| `GEO-REPORT-INV-1` | Mai coordinate, IP o utente nel log: solo i campi elencati. | `GEO-REPORT-INV-1` |
| `GEO-REPORT-INV-2` | Valori fuori elenco o fuori limite diventano `null` o `false`; user agent al massimo 300 caratteri. | `GEO-REPORT-INV-2` |
| `GEO-REPORT-INV-3` | Precisione arrotondata a due cifre significative sopra 100 m; `error_code` solo con `outcome = error`. | `GEO-REPORT-INV-3` |

### Effetti collaterali

- Una riga `info` `geo.location_report` nel canale di log predefinito.

### Errori

- Nessuna eccezione verso il chiamante: input sbagliato → niente scritto, risposta comunque `204`.
- Oltre 20 richieste al minuto dallo stesso IP: `429` (throttle), la pagina lo ignora.

### Non fa

- Non salva su database, non aggrega, non manda nulla a servizi esterni.
- Non registra l'IP (il log di Laravel non lo aggiunge; il throttle lo usa solo in cache, per un minuto).

### Come leggere i dati

```bash
grep 'geo.location_report' storage/logs/laravel*.log | grep '"outcome":"error"'
```


<a id="update-client-coordinates-bulk-action-d2fc56c5a0"></a>

## UpdateClientCoordinatesBulkAction

Fonte `contracts/update-client-coordinates-bulk-action.md` · stato active

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Contratto — UpdateClientCoordinatesBulkAction"
action: "Modules\\Geo\\Actions\\UpdateClientCoordinatesBulkAction"
module: Geo
status: active
tags: [contract, action, geocoding, coordinates, db-write, bulk, transaction]
created: 2026-11-26
updated: 2026-11-26
related:
  - get-address-data-from-full-address-action.md
  - update-coordinates-from-address-action.md
  - ../../app/Actions/UpdateClientCoordinatesBulkAction.php
~~~

</details>

Geocodifica in lotto una collezione di indirizzi (`Modules\Geo\Models\Address`) e ne scrive latitudine e longitudine,
dentro un'unica transazione. Sorgente: `app/Actions/UpdateClientCoordinatesBulkAction.php`. Chiamanti di produzione al
2026-11-26: nessuno (`rg "UpdateClientCoordinatesBulkAction" Modules Themes app`, esclusi test e docs); la bulk action
Filament `app/Filament/Actions/UpdateCoordinatesBulkAction.php` **non** la usa: chiama
[UpdateCoordinatesFromAddressAction](#update-coordinates-from-address-action-ed9dc66b46) una volta per record, senza transazione.
Nessun test la esercita (`rg -l UpdateClientCoordinatesBulkAction Modules/Geo/tests` non trova nulla).

Contratto di comportamento (regola: `Modules/Xot/docs/adr/rules/action-behavioral-contract.md`).

### Input

- `Illuminate\Database\Eloquent\Collection<int, Address>`: ogni `Address` ha l'attributo `full_address` (accessor
  `Address::getFullAddressAttribute()`) e le colonne `latitude`, `longitude` fillable.

### Output

- `array{success_count: int, error_messages: array<string>}`: quanti indirizzi sono stati aggiornati e un messaggio
  `Errore per <nome>: <motivo>` per ciascuno non geocodificato.

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| GEO-BULKCOORDS-INV-1 | Per ogni indirizzo geocodificato si scrivono solo `latitude` e `longitude` (`Arr::only`, riga 43); gli altri campi restituiti dal geocoding non si toccano. Violata = sovrascrittura di dati anagrafici. | — (non dimostrato) |
| GEO-BULKCOORDS-INV-2 | Tutto il lotto sta in una sola `DB::transaction` (riga 35): se esce un'eccezione (da `update()` o da un `\Error` del geocoding) nessun indirizzo resta aggiornato. | — (non dimostrato) |
| GEO-BULKCOORDS-INV-3 | Un indirizzo non geocodificabile non interrompe il lotto: finisce in `error_messages` e si passa al successivo. | — (non dimostrato) |
| GEO-BULKCOORDS-INV-4 | Senza eccezioni, `success_count + count(error_messages)` è uguale al numero di indirizzi ricevuti (ogni iterazione incrementa il contatore o aggiunge un messaggio, righe 36-60). | — (non dimostrato) |

`UpdateClientCoordinatesBulkActionTest.php` dimostra che il motivo riportato è quello del geocoder che ha eseguito e che
il lotto prosegue (INV-3, INV-4). INV-1 e INV-2 restano senza test.

### Effetti collaterali

In ordine, dentro `DB::transaction`, per ogni indirizzo:

1. Una geocodifica con `GetAddressDataFromFullAddressAction` ([contratto](#get-address-data-from-full-address-action-83663e6be2)):
   fino a sette richieste HTTP verso servizi esterni, con l'indirizzo (dato personale) come parametro.
2. Se c'è un risultato: `Address::update(['latitude' => …, 'longitude' => …])` (scrittura DB, eventi Eloquent).
3. Altrimenti: compone il messaggio di errore e passa oltre.

La transazione resta aperta per tutta la durata delle chiamate di rete di tutti gli indirizzi.

### Errori

- Indirizzo non geocodificato = voce in `error_messages`, nessuna eccezione.
- Un'eccezione dell'`update()` esce dall'Action e annulla l'intera transazione (INV-2).

### Non fa

- Non salta gli indirizzi che hanno già coordinate né quelli con `full_address` vuota: anche l'indirizzo vuoto è
  inviato al geocoder (a differenza di `UpdateCoordinatesFromAddressAction`, che si ferma prima).
- Non limita la dimensione del lotto né la frequenza delle richieste ai provider.
- Non notifica l'utente: restituisce solo il riepilogo.
- Non è usata dalla bulk action Filament di Geo.

### Limiti noti

- Una transazione lunga su chiamate HTTP: con molti indirizzi tiene aperto un lock di scrittura sul DB per minuti e un
  errore a metà annulla anche gli aggiornamenti già riusciti.
- Se `latitude`/`longitude` non sono fillable, `update()` le scarta in silenzio e il contatore sale lo stesso.


<a id="update-coordinates-action-6af97cb8ad"></a>

## UpdateCoordinatesAction

Fonte `contracts/update-coordinates-action.md` · stato active

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Contratto — UpdateCoordinatesAction"
action: "Modules\\Geo\\Actions\\UpdateCoordinatesAction"
module: Geo
status: active
tags: [contract, action, geocoding, coordinates, db-write, place]
created: 2026-11-26
updated: 2026-11-26
related:
  - get-coordinates-action.md
  - update-coordinates-from-address-action.md
  - ../../app/Actions/UpdateCoordinatesAction.php
  - ../../tests/Unit/Actions/UpdateCoordinatesActionTest.php
~~~

</details>

Aggiorna latitudine e longitudine di un `Place` geocodificando l'indirizzo collegato (`$place->address->formatted_address`).
Sorgente: `app/Actions/UpdateCoordinatesAction.php`. Chiamanti di produzione al 2026-11-26: nessuno
(`rg "UpdateCoordinatesAction" Modules Themes app`, esclusi test e docs). **Non va confusa** con
[UpdateCoordinatesFromAddressAction](#update-coordinates-from-address-action-ed9dc66b46), che lavora su qualunque modello,
non lancia eccezioni e usa il dispatcher con provider configurabile.

Contratto di comportamento (regola: `Modules/Xot/docs/adr/rules/action-behavioral-contract.md`). Il file di test
`tests/Unit/Actions/UpdateCoordinatesActionTest.php` contiene solo `uses(TestCase::class)`: nessun test.

### Input

- `Modules\Geo\Models\Place` con la relazione `address` (`BelongsTo`) valorizzata e `address->formatted_address`
  stringa; le colonne `latitude` e `longitude` di `Place` sono fillable (`Place.php:175-176`).

### Output

- `void`. L'esito è nel `Place` aggiornato o in un'eccezione.

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| GEO-PLACECOORDS-INV-1 | Senza indirizzo (relazione assente o `formatted_address` non stringa) lancia `\RuntimeException('Place address is required')` prima di ogni chiamata esterna (righe 28-30). | — (non dimostrato) |
| GEO-PLACECOORDS-INV-2 | Se la geocodifica non dà un risultato lancia `\RuntimeException('Could not get coordinates for address: …')` e il `Place` non è modificato (righe 32-36). | — (non dimostrato) |
| GEO-PLACECOORDS-INV-3 | A geocodifica riuscita scrive solo `latitude` e `longitude`, con un solo `update()` (righe 38-41). | — (non dimostrato) |

Nessuna invariante è dimostrata (vedi «Backlog test» nel README).

### Effetti collaterali

In ordine:

1. Legge `$place->address` (query sulla relazione se non già caricata).
2. Chiama [GetCoordinatesAction](#get-coordinates-action-38e3c1cfb0): una richiesta HTTP a Google Maps Geocoding con l'indirizzo
   (dato personale) e la chiave API.
3. `Place::update(['latitude' => …, 'longitude' => …])`: scrittura DB, eventi Eloquent del modello.

### Errori

- `\RuntimeException` per indirizzo mancante (INV-1) o geocodifica senza risultato (INV-2).
- Le eccezioni di `GetCoordinatesAction` (chiave mancante, HTTP non 2xx, JSON non valido) escono invariate.
- Un errore di rete esce come `Illuminate\Http\Client\ConnectionException`, non come `RuntimeException`
  (nessun `try/catch` in nessuna delle due Action).

### Non fa

- Non usa il provider configurato (`geo.driver`) né i fallback: solo Google Maps.
- Non scrive città, CAP o via sull'indirizzo.
- Non cattura le eccezioni: chi la accoda (`onQueue`) le vede come job falliti.
- Non salta i `Place` che hanno già coordinate.

### Limiti noti

- `GetCoordinatesAction` risponde `null` anche per `OVER_QUERY_LIMIT` e `REQUEST_DENIED`: l'Action le riporta come
  «Could not get coordinates», nascondendo un problema di quota o di credenziali.


<a id="update-coordinates-from-address-action-ed9dc66b46"></a>

## UpdateCoordinatesFromAddressAction

Fonte `contracts/update-coordinates-from-address-action.md` · stato active

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Contratto — UpdateCoordinatesFromAddressAction"
action: "Modules\\Geo\\Actions\\UpdateCoordinatesFromAddressAction"
module: Geo
status: active
tags: [contract, action, geocoding, coordinates, db-write]
created: 2026-11-24
updated: 2026-11-26
related:
  - get-address-data-from-full-address-action.md
  - ../../app/Actions/UpdateCoordinatesFromAddressAction.php
  - ../../tests/Unit/Actions/UpdateCoordinatesFromAddressActionTest.php
~~~

</details>

Geocodifica l'indirizzo di un modello qualsiasi e ne scrive `latitude` e `longitude`. Sorgente:
`app/Actions/UpdateCoordinatesFromAddressAction.php`. Chiamanti di produzione: `app/Filament/Actions/UpdateCoordinatesBulkAction.php`
(riga 129, azione bulk sulle tabelle) e `app/Filament/Forms/Components/CoordinatesSection.php` (riga 43, pulsante
«geocodifica» del form); entrambi mostrano gli errori in una notifica Filament.

Contratto di comportamento (regola: `Modules/Xot/docs/adr/rules/action-behavioral-contract.md`). Prova:
`cd laravel && vendor/bin/pest Modules/Geo/tests/Unit/Actions/UpdateCoordinatesFromAddressActionTest.php`
(oppure `--group=GEO-COORDS-INV-<N>`).

### Input

- `Model $model` con l'attributo `full_address` (o l'accessor `getFullAddressAttribute()`, che ha la precedenza,
  righe 120-126) e le colonne `latitude`, `longitude` fillable.

### Output

- `true` se le coordinate sono state scritte; `false` altrimenti, con i motivi in `getErrors()`
  (`Collection<int, string>`, azzerata a ogni `execute()`, riga 63).

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| GEO-COORDS-INV-1 | A geocodifica riuscita si scrivono solo `latitude` e `longitude`, con un solo `update()`; gli altri campi restituiti dal geocoding (città, CAP, via) non si toccano. Violata = sovrascrittura di dati anagrafici del modello. | `GEO-COORDS-INV-1` |
| GEO-COORDS-INV-2 | Indirizzo vuoto = `false` con un errore tradotto (`geo::actions.update_coordinates.errors.empty_address`), senza interrogare alcun provider. | `GEO-COORDS-INV-2` |
| GEO-COORDS-INV-3 | Se nessun provider risponde, gli errori dei provider arrivano in `getErrors()` così come sono (non sostituiti da un messaggio generico); il messaggio generico `geocoding_failed` compare solo se i provider non hanno lasciato errori. | `GEO-COORDS-INV-3` |
| GEO-COORDS-INV-4 | Un'eccezione dell'`update()` non esce: `false`, messaggio in `getErrors()` e `Log::error('Errore aggiornamento coordinate')` con classe e chiave del modello (righe 137-158). | — (non dimostrato) |

**Dimostrato** (`UpdateCoordinatesFromAddressActionTest.php`, geocoding sostituito con un mock nel container):
INV-1 (`update()` chiamato una volta con esattamente `['latitude' => 45.4642, 'longitude' => 9.19]`); INV-2
(modello senza indirizzo: `false` e `getErrors()` non vuota; il mock del geocoding non ha aspettative, quindi una
chiamata al provider farebbe fallire il test); INV-3 (i due errori dei provider ritornano identici). **Promesso ma non
coperto**: INV-4, il messaggio generico `geocoding_failed`, la precedenza dell'accessor.

### Effetti collaterali

In ordine:

1. Legge `full_address` dal modello (accessor se esiste, altrimenti attributo).
2. Con indirizzo vuoto si ferma qui (INV-2): nessuna chiamata esterna.
3. Una o più richieste HTTP ai provider di geocoding tramite `GetAddressDataFromFullAddressAction`
   (vedi il [suo contratto](#get-address-data-from-full-address-action-83663e6be2): l'indirizzo è un dato personale).
4. `Model::update(['latitude' => …, 'longitude' => …])`: scrive sul DB e scatena gli eventi Eloquent del modello
   (`saving`, `updated`, observer).
5. `Log::error('Errore aggiornamento coordinate', …)` solo se l'`update()` lancia.

### Errori

- Nessuna eccezione per indirizzo mancante, geocodifica fallita o `update()` fallito: tutto finisce in `false` +
  `getErrors()`; il chiamante decide se notificare.
- Cattura solo `\Exception` nell'`update()`: un `\Error` esce.
- Stato nell'istanza (`$errors`): leggere `getErrors()` subito dopo il proprio `execute()`.

### Non fa

- Non sceglie il provider: lo fa `GetAddressDataFromFullAddressAction` con `geo.driver`.
- Non scrive gli altri campi restituiti dal geocoding (città, CAP, via): solo le coordinate.
- Non invia notifiche né mostra messaggi all'utente.
- Non salta i modelli che hanno già coordinate: chi chiama decide se ricalcolarle.
- Non apre transazioni: per molti record c'è `UpdateClientCoordinatesBulkAction` ([contratto](#update-client-coordinates-bulk-action-d2fc56c5a0))
  o la bulk action Filament, che chiama questa Action una volta per record.
- Non verifica che il risultato sia plausibile (es. dentro il Comune): scrive le coordinate del primo risultato.

### Limiti noti

- Il `true` non prova che le colonne siano state scritte: se `latitude`/`longitude` non sono fillable, `update()` le scarta
  in silenzio (salvo `Model::preventSilentlyDiscardingAttributes()`) e l'Action risponde comunque `true`.
- `empty($fullAddress)` (riga 68) tratta come vuota anche la stringa `"0"`.
- Le chiavi di traduzione `geo::actions.update_coordinates.errors.*` esistono solo in `lang/it/actions.php`:
  `lang/en`, `lang/de` e `lang/es` non hanno `actions.php`, quindi INV-2 produce un messaggio tradotto solo per `it`
  (negli altri casi vale il fallback di locale dell'app).
