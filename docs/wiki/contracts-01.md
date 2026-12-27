# contracts-01

Pagina consolidata lossless (cap docs: max 100 .md e 10 sottocartelle ricorsive): ogni sezione riporta il percorso sorgente originale.


---

## Fonte: `docs/contracts/README.md`

---
title: "Contratti del modulo Geo"
type: index
tags: [contracts, actions, interfaces, geo]
created: 2026-11-18
updated: 2026-12-08
---

# Contratti del modulo Geo

Cosa promettono le Action di Geo che parlano con servizi esterni (OpenStreetMap, Nominatim, provider di geocodifica) o
scrivono coordinate nel DB, e soprattutto cosa **non** fanno. Le due Action del proxy OSM sono nell'elenco `REQUIRED` di
`Modules/Xot/tests/Unit/Docs/ActionContractsAreCompleteTest.php`: il loro contratto e' obbligatorio. Vale lo stesso per le
interfacce (`app/Contracts`): promettono la superficie pubblica del pacchetto.

Leggili prima di chiamare, modificare o imitare una di queste Action; le invarianti con un group Pest si verificano con
`cd laravel && vendor/bin/pest Modules/Geo/tests --group=<ID>`, quelle con «- (non dimostrato)» sono debito dichiarato.
Un contratto descrive il comportamento **di oggi**, con i suoi limiti: un comportamento legacy non e' un modello per codice nuovo.

## Contratto di comportamento di un'Action

Un file per Action, nome in kebab-case della classe, frontmatter `type: contract` e `action: <FQCN>`, tabella invarianti
con ID e queste sei sezioni nell'ordine:

```markdown
## Input
## Output
## Invarianti
## Effetti collaterali
## Errori
## Non fa
```

Il docblock dell'Action rimanda al file con `@see docs/contracts/<file>.md` e `@contract docs/contracts/<file>.md`.
Chi cambia il comportamento aggiorna il contratto nello stesso commit. Template: [_template.md](contracts-01.md). Regola:
[action-behavioral-contract](../../../Xot/docs/rules/action-behavioral-contract.md).

## Indice

- [FetchOsmTileAction](contracts-01.md) - tile OSM dal nostro dominio, cache su disco di almeno 7 giorni, richieste condizionali, copia scaduta se OSM e' giu'.
- [RecordGeolocationReportAction](contracts-01.md) - esito anonimo delle richieste di posizione nel log (mai coordinate ne' IP), per sapere quali telefoni falliscono.
- [QueryNominatimAction](contracts-01.md) - ricerca e geocodifica inversa via proxy: 1 richiesta/s per il sito, parametri filtrati, cache, spegnibile da config.
- [GetAddressDataFromFullAddressAction](contracts-01.md) - dispatcher della geocodifica: provider di `geo.driver` per primo, poi fallback; mai eccezioni, errori in `getErrors()`.
- [UpdateCoordinatesFromAddressAction](contracts-01.md) - geocodifica l'indirizzo di un modello e scrive solo `latitude`/`longitude`.
- [UpdateClientCoordinatesBulkAction](contracts-01.md) - geocodifica in lotto una collezione di indirizzi in un'unica transazione.
- [UpdateCoordinatesAction](contracts-01.md) - aggiorna le coordinate di un `Place` geocodificando il suo indirizzo (Google).
- [GetCoordinatesAction](contracts-01.md) - coordinate di un indirizzo dalla Google Maps Geocoding API.
- [GetCoordinatesByAddressAction](contracts-01.md) - da un indirizzo libero a `CoordinatesData`, con cascata di fino a cinque servizi.
- [GetAddressFromGoogleMapsAction](contracts-01.md) - geocodifica un indirizzo su Google Maps e restituisce `AddressData` completo.
- [GetAddressFromNominatimAction](contracts-01.md) - geocodifica un indirizzo su Nominatim (OSM) come `AddressData`, senza passare dal proxy.
- [GoogleMapsHttpAction](contracts-01.md) - gateway HTTP verso Google Maps: reverse geocode, distance matrix, elevazione, con cache e limitatore.

Inventario machine-readable: [index.md](contracts-01.md).

## Stato di copertura

Invarianti dimostrate (con un test Pest `->group('<ID>')`) su totali: **30 su 51** in 11 contratti (misurato il 2026-11-26
leggendo le tabelle `Invarianti` e i `->group()` nei test; Pest non e' stato eseguito in questa passata).

| Contratto | Dimostrate / totali | Test |
|---|---|---|
| FetchOsmTileAction | 5 / 7 | `tests/Feature/OsmProxyTest.php` |
| QueryNominatimAction | 7 / 8 | `tests/Feature/OsmProxyTest.php` |
| GetAddressDataFromFullAddressAction | 3 / 5 | `tests/Unit/Actions/GetAddressDataFromFullAddressActionTest.php` |
| UpdateCoordinatesFromAddressAction | 3 / 4 | `tests/Unit/Actions/UpdateCoordinatesFromAddressActionTest.php` |
| GetAddressFromGoogleMapsAction | 5 / 5 | `tests/Unit/Actions/GoogleMaps/GetAddressFromGoogleMapsActionTest.php` |
| GetCoordinatesAction | 5 / 5 | `tests/Unit/Actions/GetCoordinatesActionTest.php` |
| GetCoordinatesByAddressAction | 2 / 4 | `tests/Unit/Actions/GetCoordinatesByAddressActionTest.php` |
| GetAddressFromNominatimAction | 0 / 2 | nessuno |
| GoogleMapsHttpAction | 0 / 4 | solo reflection (`GoogleMapsHttpActionTest.php`) |
| UpdateClientCoordinatesBulkAction | 0 / 4 | nessuno |
| UpdateCoordinatesAction | 0 / 3 | `UpdateCoordinatesActionTest.php` contiene solo `uses(TestCase::class)` |

## Backlog contract

Action che chiamano servizi esterni e non hanno ancora un contratto (nessuna scrive sul DB). Ordine per rischio: dati personali
verso terzi nella catena di geocodifica, poi servizi senza chiamanti.

| Action | Motivo | Test oggi |
|---|---|---|
| `Photon/GetAddressFromPhotonAction` | ramo `photon` del dispatcher (`GetAddressDataFromFullAddressAction.php:60`): l'indirizzo va a un terzo; usa Guzzle, quindi l'audit non la segnala | nel test del dispatcher |
| `Mapbox/GetAddressFromMapboxAction` | ramo `mapbox` del dispatcher (riga 64): indirizzo a un terzo; chiave `services.mapbox.access_token` | `tests/Unit/Actions/Mapbox/GetAddressFromMapboxActionTest.php` |
| `Bing/GetAddressFromBingMapsAction` | ramo `bing_maps` del dispatcher (riga 62): indirizzo a un terzo, chiave `services.bing.maps_api_key` | 1 file |
| `Here/GetAddressFromHereMapsAction` | ramo `here` del dispatcher (riga 63): indirizzo a un terzo, chiave `services.here.key` | 2 file |
| `OpenCage/GetAddressFromOpenCageAction` | ramo `opencage` del dispatcher (riga 65); legge `services.opencage.key` mentre `GetCoordinatesByAddressAction` legge `services.opencage.api_key` | nessuno |
| `GoogleMaps/CalculateDistanceMatrixAction` | chiamata da `CalculateDistanceAction`: origini e destinazioni a Google | 5 file |
| `GoogleMapsAction` | variante con cache e retry gemella di `GoogleMapsHttpAction`, chiamata da `Elevation/GetElevationAction` | 6 file |
| `GoogleMaps/OptimizeRouteAction` | nessun chiamante di produzione; legge `services.google.maps.key`, non definita (riga 50) | 3 file |
| `Here/GetHereRouteSummaryAction` | nessun chiamante di produzione: coordinate di un percorso a HERE | 1 file |
| `LocationIQ/GetAddressFromLocationIQAction` | nessun chiamante di produzione (non e' nella mappa del dispatcher) | 1 file |
| `Mapbox/GetAddressFromMapboxLatLngAction` | nessun chiamante di produzione; chiave `services.mapbox.api_key`, diversa da `GetAddressFromMapboxAction` | 1 file |
| `Weather/GetOpenWeatherDataAction` | nessun chiamante di produzione; chiave `services.openweather.api_key` | nessuno |

## Backlog test

Invarianti senza test (21 su 51). Non e' stato scritto nessun test in questa passata; la proposta indica cosa dimostrerebbe la regola.

| Invarianti | Cosa manca |
|---|---|
| GEO-TILE-INV-6, GEO-TILE-INV-7 | in `OsmProxyTest`: una sola `Http::get` per esecuzione; una risposta HTML non sovrascrive un tile in cache (`Http::fake` con `text/html`) |
| GEO-NOMINATIM-INV-8 | in `OsmProxyTest`: un 502 e un 429 non finiscono in cache (seconda richiesta richiama l'upstream) |
| GEO-GEOCODE-INV-4, GEO-GEOCODE-INV-5 | nel test del dispatcher: ordine di fallback con tutti i provider sostituiti nel container; provider che risponde `null` senza errori in `getErrors()` |
| GEO-COORDS-INV-4 | un `update()` che lancia: `false`, messaggio in `getErrors()` e `Log::error` |
| GEO-BYADDRESS-INV-2, GEO-BYADDRESS-INV-3 | `Http::assertNotSent` per Google senza chiave; ordine della cascata |
| GEO-NOMCHAIN-INV-1, GEO-NOMCHAIN-INV-2 | nessun test per `GetAddressFromNominatimAction`: una richiesta con i tre parametri; status non 2xx e lista vuota danno `null` |
| GEO-GMHTTP-INV-1..4 | `GoogleMapsHttpActionTest` controlla solo la reflection: chiave mancante, cache, `GoogleMapsApiException`, errori non in cache |
| GEO-BULKCOORDS-INV-1..4 | nessun test: scrittura delle sole coordinate, transazione unica, conteggi |
| GEO-PLACECOORDS-INV-1..3 | `UpdateCoordinatesActionTest.php` e' vuoto: indirizzo mancante, geocodifica senza risultato, un solo `update()` |

## Difetti di codice emersi (non corretti, fuori dallo scopo della passata)

- `GoogleMapsHttpAction.php:123`: `RateLimiter::attempt(...)` restituisce `false` oltre il limite ma il risultato e' scartato, la richiesta parte comunque.
- `GoogleMapsHttpAction.php:163-171`: il retry confronta l'eccezione con `\GuzzleHttp\Exception\ConnectionException`, classe che non esiste in Guzzle (`ConnectException`).
- `GetCoordinatesAction.php:35` e `GoogleMaps/OptimizeRouteAction.php:50`: leggono `services.google.maps.key`, non definita; con la configurazione del repository lanciano sempre «API key not found».
- `UpdateClientCoordinatesBulkAction.php:53`: `getErrors()` su una nuova istanza (`app()` non e' singleton): il messaggio di errore e' sempre «Errore sconosciuto».
- `Nominatim/GetAddressFromNominatimAction.php:65-75`: valori inventati se il risultato e' incompleto (`0`, `Italia`, `IT`).
- `GetAddressDataFromFullAddressAction.php:91-96`: `Notification::make()` senza `send()`, codice morto.
- `UpdateCoordinatesFromAddressAction.php:68`: `empty($fullAddress)` tratta `"0"` come vuoto.
- Chiavi di configurazione incoerenti per la stessa credenziale: Google (`services.google.maps_api_key`, `services.google.maps.key`, `geo.api_keys.google_maps`), OpenCage (`key` e `api_key`), Mapbox (`access_token` e `api_key`).

<!-- harness:owner-map:v1 -->

## Harness: ownership, evidenza e recupero (2026-11-27)

Owner: **Modules/Geo** (repository Git `module_geo_fila5`, potenzialmente indipendente). I contratti restano accanto alle Action, interfacce o superfici di questo package: root e Xot definiscono lo standard, non copiano le promesse. Il formato dei contratti è quello descritto sopra. Ogni ID di invariante è stabile e punta a un `->group('<ID>')` Pest effettivo, oppure è segnato `non dimostrata`; senza classe PHP non si inventano Action o contratti. Ogni promessa nuova richiede riscontro nel codice owner e prova Pest o browser.

Riferimenti: [decisione harness del progetto](https://github.com/festionali/base_restaurant_fila5/blob/dev/docs/adr/harness-adoption.md) · [esecuzione dell'harness](https://github.com/festionali/base_restaurant_fila5/blob/dev/.harness/README.md) · [Xot ADR 0018, harness](https://github.com/festionali/base_restaurant_fila5/blob/dev/laravel/Modules/Xot/docs/adr/0018-agent-harness.md) · [Xot ADR 0012, governance dei contratti](https://github.com/festionali/base_restaurant_fila5/blob/dev/laravel/Modules/Xot/docs/adr/0012-behavioral-contract-governance.md) · [standard di authoring Xot](https://github.com/laraxot/module_xot_fila5/blob/dev/docs/contracts/contract-authoring-standard.md) · [issue #95](https://github.com/festionali/base_restaurant_fila5/issues/95) · [ADR del package](decisions-01.md).

- **BMAD**: la Story dell'owner è il Task Contract; prima di cambiare una decisione o una promessa fissa `scope`, `must_not_change`, `evidence`, `approval_required` nei task rischiosi.
- **Verifica**: `php .harness/bin/verify` dalla root controlla solo la struttura; la prova funzionale (Pest dell'owner, browser E2E) è separata. Senza group Pest o con suite non eseguita lo stato è **NON DIMOSTRATO**, mai PASS presunto.
- **ECC**: un indice con marker di merge è invalido; citare una suite non significa averla eseguita (`pass`, `fail`, `non eseguito`).
- **Second Brain**: QMD/Graphify e `.harness/memory/{facts,lessons}.md` sono puntatori a evidenza datata, non copie dei contratti.


---

## Fonte: `docs/contracts/_template.md`

---
type: contract
status: proposed
action: <FQCN>
---

# <operazione> — contratto comportamentale

Classe o superficie: `<FQCN>`  
Riferimento nel codice: `@contract docs/contracts/<file>.md`

## Input

- <input e validazione>

## Output

- <risultato osservabile>

## Invarianti

| ID | Regola | Verifica |
|---|---|---|
| `<MODULE>-INV-1` | <regola che deve restare vera> | <test o controllo ripetibile> |

Gli ID sono stabili: un test Pest li usa come `group` (`--group=<MODULE>-INV-1`).

## Effetti collaterali

- <scritture, eventi, chiamate esterne o nessuno>

## Errori

- `<eccezione/status>` — <condizione>

## Non fa

- <confine esplicito del contratto>



---

## Fonte: `docs/contracts/fetch-osm-tile-action.md`

---
title: "Contratto — FetchOsmTileAction"
type: contract
action: "Modules\\Geo\\Actions\\Osm\\FetchOsmTileAction"
module: Geo
status: active
tags: [contract, action, openstreetmap, tile, cache, privacy]
created: 2026-11-18
updated: 2026-11-26
related:
  - ../adr/0003-osm-proxy-tile-nominatim.md
  - ../../app/Actions/Osm/FetchOsmTileAction.php
  - ../../app/Http/Controllers/OsmTileController.php
  - ../../tests/Feature/OsmProxyTest.php
---

# FetchOsmTileAction

Un tile OpenStreetMap servito dal nostro server, con cache su disco, nel rispetto della Tile Usage Policy di OSMF.
Perché esiste: [ADR proxy tile e Nominatim](decisions-01.md). Sorgente:
`app/Actions/Osm/FetchOsmTileAction.php`; unico chiamante: `app/Http/Controllers/OsmTileController.php`
(rotta `GET /api/geo/tiles/osm/{z}/{x}/{y}.png`, nome `geo.osm.tile`, gruppo `api`, senza sessione).

Contratto di comportamento (regola: `Modules/Xot/docs/rules/action-behavioral-contract.md`). Prova:
`cd laravel && vendor/bin/pest Modules/Geo/tests/Feature/OsmProxyTest.php` (oppure `--group=GEO-TILE-INV-<N>`).

## Input

| Parametro | Tipo | Note |
|---|---|---|
| `$z`, `$x`, `$y` | `int` | coordinate del tile **già validate** dal chiamante (griglia `2^z`, `z <= tiles.max_zoom`): qui si assume un tile esistente |
| `$referer` | `?string` | Referer della pagina che ha chiesto il tile; inoltrato a OSM solo se non vuoto |

Configurazione letta (`config/config.php`, chiave `geo.config.osm_proxy`): `tiles.upstream` (default
`https://tile.openstreetmap.org/{z}/{x}/{y}.png`), `tiles.min_cache_days` (default 7, mai sotto 7), `timeout`
(default 10 s, minimo 1), `contact` (`GEO_OSM_CONTACT`, usato da `BuildOsmUserAgentAction`; se manca si usa
`mail.from.address`).

## Output

- `array{body: string, etag: ?string, last_modified: ?string}`: il PNG e i validatori da girare al browser.
- `null` solo se il tile non è in cache **e** OSM non lo fornisce (il controller risponde 502,
  `OsmTileController.php:28`).

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| GEO-TILE-INV-1 | Con una copia in cache non scaduta non parte nessuna richiesta a OSM: al massimo una richiesta per tile per periodo di validità. Violata = più richieste di quelle che la policy tollera. | `GEO-TILE-INV-1` |
| GEO-TILE-INV-2 | La scadenza è il massimo tra `max-age`/`Expires` di OSM e `min_cache_days` giorni, e `min_cache_days` non scende mai sotto 7. Violata = tile riscaricati prima di una settimana. | `GEO-TILE-INV-2` |
| GEO-TILE-INV-3 | Ogni richiesta a OSM porta lo User-Agent `<app>/osm-proxy (+<app.url>; <contatto>)` e, se c'è, il Referer della pagina. Violata = il servizio non è identificabile per OSMF e rischia il blocco. | `GEO-TILE-INV-3` |
| GEO-TILE-INV-4 | A cache scaduta la richiesta è condizionale (`If-None-Match` / `If-Modified-Since`); un 304 rinnova i metadati e il PNG in cache viene servito senza riscriverlo. | `GEO-TILE-INV-4` |
| GEO-TILE-INV-5 | OSM irraggiungibile, in errore o con contenuto non immagine: si serve la copia scaduta, se c'è; nessuna eccezione verso il chiamante. | `GEO-TILE-INV-5` |
| GEO-TILE-INV-6 | Si scarica solo il tile chiesto: nessun pre-scaricamento di tile vicini o di zone (una sola `Http::get` per esecuzione, riga 73). | — (non dimostrato) |
| GEO-TILE-INV-7 | In cache finisce solo una risposta 2xx con `Content-Type: image/*`; una pagina d'errore HTML non sovrascrive un tile buono (righe 87-96). | — (non dimostrato) |

**Dimostrato** (`OsmProxyTest.php`): INV-1 e INV-2 con un tile con `max-age=3600` che a 6 giorni non genera richieste e
a 8 giorni sì; INV-3 con User-Agent e Referer esatti; INV-4 con `If-None-Match` e risposta 304; INV-5 con un 503
dopo un tile in cache. **Promesso ma non coperto da test**: il clamp di `min_cache_days` sotto 7 da config,
`If-Modified-Since`, il ramo `ConnectionException` di INV-5, INV-6 e INV-7.

## Effetti collaterali

In ordine:

1. Legge dal disco `local` `geo/osm-tiles/{z}/{x}/{y}.png` e `geo/osm-tiles/{z}/{x}/{y}.png.json`
   (`expires_at`, `etag`, `last_modified`); con copia fresca risponde qui e non scrive nulla.
2. Una richiesta HTTP GET a `tiles.upstream` (timeout `osm_proxy.timeout`), condizionale se esistono copia e metadati.
3. `Log::warning('OSM tile upstream unreachable')` su `ConnectionException`, oppure
   `Log::warning('OSM tile upstream error')` su status non 2xx o contenuto non immagine.
4. Su 304 riscrive solo il `.json`; su 2xx immagine scrive prima il PNG e poi il `.json` (due `put` separati).

## Errori

- Nessuna eccezione verso il chiamante per errori di rete o di OSM (`ConnectionException` catturata; status non 2xx o
  contenuto non immagine gestiti): copia scaduta se c'è, altrimenti `null` (INV-5).
- Metadati `.json` illeggibili o senza `expires_at` intero = cache considerata non fresca: il tile si riscarica senza
  richiesta condizionale (`readMeta`, righe 135-154).
- Errori del disco (`Storage::put`) non sono catturati: arrivano al chiamante.

## Non fa

- Non valida z/x/y né applica il limite di richieste per IP: lo fanno `OsmTileController` (404 fuori griglia, senza
  chiamare OSM, riga 25) e la rotta (`throttle:1200,1` in `routes/api.php`).
- Non risponde al browser con 304 né imposta `Cache-Control`: lo fa il controller (righe 30-43).
- Non pulisce la cache su disco (cresce con le zone viste): debito dichiarato nell'ADR.
- Non pre-scarica zone né fa da tile server per terzi (vietato dalla policy).
- Non usa altri strati (Esri, OSM France, OpenTopoMap): restano diretti dal browser, solo su scelta esplicita del cittadino.

## Limiti noti

- Nessun lock «single flight»: due richieste simultanee per lo stesso tile a cache vuota o scaduta fanno due richieste a
  OSM. INV-1 vale per richieste sequenziali.
- Nessuna cache negativa: con OSM giù, ogni richiesta di un tile scaduto ritenta l'upstream (fino al timeout, 10 s di
  default) prima di servire la copia scaduta.
- Una copia scaduta viene servita senza limite di età.
- PNG e metadati sono scritti con due `put`: se il secondo fallisce resta un PNG senza metadati, che alla richiesta
  successiva viene riscaricato.


---

## Fonte: `docs/contracts/get-address-data-from-full-address-action.md`

---
title: "Contratto — GetAddressDataFromFullAddressAction"
type: contract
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
---

# GetAddressDataFromFullAddressAction

Dispatcher della geocodifica lato server: prova il provider preferito (`geo.driver`), poi gli altri in ordine fisso, e
restituisce il primo risultato. Perché è fatto così: [ADR provider preferito con fallback](decisions-01.md).
Sorgente: `app/Actions/GetAddressDataFromFullAddressAction.php`. Chiamanti di produzione:
[UpdateCoordinatesFromAddressAction](contracts-01.md) (riga 75) e
[UpdateClientCoordinatesBulkAction](contracts-01.md) (riga 38); nessun chiamante dal front office.

Contratto di comportamento (regola: `Modules/Xot/docs/rules/action-behavioral-contract.md`). Prova:
`cd laravel && vendor/bin/pest Modules/Geo/tests/Unit/Actions/GetAddressDataFromFullAddressActionTest.php`
(oppure `--group=GEO-GEOCODE-INV-<N>`).

## Input

- `string $fullAddress`: indirizzo libero. **È un dato personale** e parte così com'è verso i provider esterni.
- Configurazione: `geo.driver` (`GEO_DRIVER`, default `google_maps`; chiavi valide: `google_maps`, `photon`, `nominatim`,
  `bing_maps`, `here`, `mapbox`, `opencage`). Le credenziali dei provider stanno solo in `.env`/`config/services.php`
  (`services.google.maps_api_key`, `services.bing.maps_api_key`, `services.here.key`, `services.mapbox.access_token`,
  `services.opencage.key`); Photon e Nominatim non vogliono chiavi.

## Output

- `AddressData` del primo provider che ne restituisce uno; `null` se nessuno risponde.
- `getErrors()`: `Collection<int, string>` con i messaggi delle eccezioni dei provider falliti nell'ultima `execute()`
  (azzerata a ogni chiamata, riga 46). È stato dell'istanza: leggerla subito dopo la propria `execute()` sulla stessa istanza.

## Invarianti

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

## Effetti collaterali

- Per ogni provider provato: risoluzione dal container (`app($service)`) e una richiesta HTTP a un servizio esterno:
  Google Maps, Photon (`photon.komoot.io`), Nominatim (`nominatim.openstreetmap.org`), Bing, HERE, Mapbox, OpenCage;
  fino a sette richieste, una per provider, con le credenziali lette da `services.*`.
- `$this->errors` riceve il messaggio di ogni `\Exception` catturata.
- Nessuna scrittura sul DB, nessuna cache, nessuna notifica inviata (vedi «Non fa»).

## Errori

- Nessuna eccezione per provider falliti: ritorno `null` e messaggi in `getErrors()` (INV-2, INV-3).
- Si cattura solo `\Exception`: un `\Error` (es. `TypeError`) di un provider esce dall'Action.
- Provider senza chiave: di norma lancia (es. `GoogleMapsApiException::missingApiKey()`), il messaggio finisce in
  `getErrors()` e la catena prosegue.
- Il docblock di `execute()` dichiarava `@throws \RuntimeException`, ma l'eccezione è commentata (riga 91): vale questo
  contratto, l'Action non lancia.

## Non fa

- Non mostra notifiche: costruisce una `Notification` Filament (righe 92-96) ma non chiama `send()`: codice morto,
  l'utente non vede nulla; chi vuole avvisare legge `getErrors()`.
- Non mette in cache i risultati né rispetta i limiti di frequenza dei provider: la chiamata a Nominatim di questa
  catena (`Nominatim\GetAddressFromNominatimAction`) **non** passa dal limitatore di `QueryNominatimAction`
  ([contratto](contracts-01.md)). Per geocodifiche dal browser si usa il proxy
  `/api/geo/nominatim`, non questa Action.
- Non scrive sul DB: lo fa `UpdateCoordinatesFromAddressAction`.
- Non legge la lista dei provider da config: la mappa è letterale nel metodo per un vincolo di PHPStan (vedi ADR).
- Non chiede consenso né anonimizza l'indirizzo prima di inviarlo ai provider.

## Limiti noti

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


---

## Fonte: `docs/contracts/get-address-from-google-maps-action.md`

---
title: "Contratto — GetAddressFromGoogleMapsAction"
type: contract
action: "Modules\\Geo\\Actions\\GoogleMaps\\GetAddressFromGoogleMapsAction"
module: Geo
status: active
tags: [contract, action, geocoding, google-maps, external-services, privacy]
created: 2026-11-26
updated: 2026-11-26
related:
  - get-address-data-from-full-address-action.md
  - ../adr/0002-geocoding-preferred-provider-with-fallback.md
  - ../../app/Actions/GoogleMaps/GetAddressFromGoogleMapsAction.php
  - ../../tests/Unit/Actions/GoogleMaps/GetAddressFromGoogleMapsActionTest.php
---

# GetAddressFromGoogleMapsAction

Geocodifica un indirizzo su Google Maps e lo restituisce come `AddressData` completo (coordinate e componenti). È il
primo provider della catena di [GetAddressDataFromFullAddressAction](contracts-01.md)
(`geo.driver` vale `google_maps` di default, riga 59 del dispatcher) ed è il suo unico chiamante di produzione.
Sorgente: `app/Actions/GoogleMaps/GetAddressFromGoogleMapsAction.php`.

Contratto di comportamento (regola: `Modules/Xot/docs/rules/action-behavioral-contract.md`). Prova:
`cd laravel && vendor/bin/pest Modules/Geo/tests/Unit/Actions/GoogleMaps/GetAddressFromGoogleMapsActionTest.php`
(oppure `--group=GEO-GOOGLEADDR-INV-<N>`).

## Input

- `string $address`: indirizzo libero. **È un dato personale**: parte verso Google.
- Configurazione: `services.google.maps_api_key` (`config/services.php:49`, da `GOOGLE_MAPS_API_KEY`); il valore sta solo
  in `.env`.

## Output

- `AddressData` costruito dal **primo** risultato (mai `null`: se non c'è un risultato lancia).

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| GEO-GOOGLEADDR-INV-1 | Senza chiave (assente o stringa vuota) lancia `GoogleMapsApiException::missingApiKey()` prima di ogni richiesta (righe 46-52). | `GEO-GOOGLEADDR-INV-1` |
| GEO-GOOGLEADDR-INV-2 | Una risposta HTTP non 2xx lancia `GoogleMapsApiException` con messaggio `Richiesta a Google Maps fallita: HTTP <status>`. | `GEO-GOOGLEADDR-INV-2` |
| GEO-GOOGLEADDR-INV-3 | Una risposta senza risultati lancia `GoogleMapsApiException::noResultsFound()`. | `GEO-GOOGLEADDR-INV-3` |
| GEO-GOOGLEADDR-INV-4 | Con un risultato, coordinate e componenti vengono dal primo risultato: `country`/`country_code` da `country` (nome lungo / corto), `city` da `administrative_area_level_3`, `locality` da `locality`, `county` da `administrative_area_level_2`, `state` da `administrative_area_level_1`, `street` da `route`, `street_number`, `district` da `sublocality_level_1`, `postal_code` come intero. | `GEO-GOOGLEADDR-INV-4` |
| GEO-GOOGLEADDR-INV-5 | Un componente assente non rompe la mappatura: `street`, `street_number`, `district`, `locality` diventano stringa vuota; `country`, `city`, `county`, `state` restano `null`, `postal_code` vale `0` (righe 103-118). | `GEO-GOOGLEADDR-INV-5` |

**Dimostrato** (`GetAddressFromGoogleMapsActionTest.php`, `Http::fake`): INV-1 con chiave `null` e con chiave vuota;
INV-2 con HTTP 500; INV-3 con `ZERO_RESULTS`; INV-4 con una risposta completa (tutti i campi tranne `city`);
INV-5 con la sola componente `country` (`street` vuota). **Non coperto**: `city`, e il fatto che senza chiave la
richiesta non parta (il test controlla solo l'eccezione).

## Effetti collaterali

In ordine:

1. Lettura della chiave; senza chiave si ferma (INV-1).
2. Una richiesta HTTP GET a `https://maps.googleapis.com/maps/api/geocode/json` con `address` e `key` nella query
   string, senza timeout impostato (predefinito del client HTTP), senza cache, senza limite di frequenza.
3. Nessuna scrittura (DB, file, notifiche).

## Errori

- `GoogleMapsApiException` (estende `\RuntimeException`) per INV-1, INV-2, INV-3, con messaggi italiani fissi.
- Un errore di rete non è catturato: esce come `Illuminate\Http\Client\ConnectionException`, il cui messaggio può
  riportare l'URL con la chiave (vedi «Limiti noti» di
  [GetAddressDataFromFullAddressAction](contracts-01.md)); il dispatcher lo cattura e lo
  copia in `getErrors()`.

## Non fa

- Non legge il campo `status` di Google: `REQUEST_DENIED` o `OVER_QUERY_LIMIT` con HTTP 200 e `results` vuoto
  diventano «Nessun risultato trovato», indistinguibili da un indirizzo inesistente.
- Non fa geocodifica inversa (`GetAddressByLatLngFromGoogleMapsAction`), distanze né elevazione.
- Non mette in cache né limita la frequenza: il gateway con cache è `GoogleMapsHttpAction`, che questa Action non usa.
- Non sceglie lei di essere il primo provider: lo decide `geo.driver` nel dispatcher.

## Limiti noti

- Il nome della chiave di configurazione per Google Maps non è uniforme nel modulo (`services.google.maps_api_key`,
  `services.google.maps.key`, `geo.api_keys.google_maps`): vedi [GetCoordinatesAction](contracts-01.md).
- `city` è `administrative_area_level_3` e non `locality`: giusto per i Comuni italiani, può restare `null` altrove.


---

## Fonte: `docs/contracts/get-address-from-nominatim-action.md`

---
title: "Contratto — GetAddressFromNominatimAction"
type: contract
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
---

# GetAddressFromNominatimAction

Geocodifica un indirizzo su Nominatim (OpenStreetMap) e lo restituisce come `AddressData`. È il ramo `nominatim` della
catena di [GetAddressDataFromFullAddressAction](contracts-01.md) (riga 61 del dispatcher) ed è
l'unico chiamante di produzione. Sorgente: `app/Actions/Nominatim/GetAddressFromNominatimAction.php`. Nessun test la
esercita (`rg -l GetAddressFromNominatimAction Modules/Geo/tests` non trova nulla).

**Non è il proxy OpenStreetMap.** Il progetto prescrive che il geocoding OSM passi dal proxy del modulo
([ADR](decisions-01.md), [QueryNominatimAction](contracts-01.md)); questa Action chiama
Nominatim direttamente dal server, senza le garanzie del proxy.

Contratto di comportamento (regola: `Modules/Xot/docs/rules/action-behavioral-contract.md`).

## Input

- `string $address`: indirizzo libero. **È un dato personale**: parte verso OSMF.

## Output

- `AddressData` costruito dal primo risultato; `null` se la risposta non è 2xx o la lista è vuota.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| GEO-NOMCHAIN-INV-1 | Per esecuzione parte una sola richiesta GET a `https://nominatim.openstreetmap.org/search` con `format=json`, `addressdetails=1`, `limit=1` (righe 35-42). | — (non dimostrato) |
| GEO-NOMCHAIN-INV-2 | Una risposta non 2xx o senza risultati dà `null`, non un'eccezione (righe 50-59). | — (non dimostrato) |

Nessuna invariante è dimostrata (vedi «Backlog test» nel README).

## Effetti collaterali

- Una richiesta HTTP GET a Nominatim con lo User-Agent fisso `Xot/1.0`. Nessuna cache, nessun limite di frequenza,
  nessuna scrittura locale.

## Errori

- Status non 2xx = `null`.
- Un errore di rete (`ConnectionException`) non è catturato: esce dall'Action; nella catena lo cattura
  `GetAddressDataFromFullAddressAction` (che lo registra in `getErrors()` e prosegue), altrove esce al chiamante.

## Non fa

- Non rispetta la Nominatim Usage Policy come fa il proxy: 1 richiesta al secondo per tutta l'applicazione, User-Agent con
  contatto, cache dei risultati, interruttore `geo.config.osm_proxy.nominatim.enabled`.
- Non filtra né limita i parametri: `q` è l'indirizzo così com'è.
- Non passa dalla rotta `/api/geo/nominatim` né condivide il limitatore `geo:nominatim:upstream` di `QueryNominatimAction`.

## Limiti noti

- Aggira l'ADR del proxy lato server: se la catena arriva al ramo `nominatim` più volte al secondo (per esempio in una
  bulk action) OSMF riceve più di una richiesta al secondo dallo stesso IP e può bloccarlo. Lo spegnimento da
  configurazione (`nominatim.enabled`) non ha effetto su questo percorso. Proposta: far passare questa Action da
  `QueryNominatimAction` (decisione del lead, non presa in questa passata).
- Valori inventati quando il risultato è incompleto: `latitude`/`longitude` valgono `0` se mancano (riga 65-66),
  `country` vale `Italia` e `country_code` vale `IT` (riga 67, 69), `postal_code` vale `0` se manca o non è numerico.
  Chi scrive le coordinate (`UpdateCoordinatesFromAddressAction`) potrebbe scrivere `0,0`.
- `locality` e `district` sono entrambi `address.suburb` (righe 71 e 75).


---

## Fonte: `docs/contracts/get-coordinates-action.md`

---
title: "Contratto — GetCoordinatesAction"
type: contract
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
---

# GetCoordinatesAction

Coordinate di un indirizzo dalla Google Maps Geocoding API. Sorgente: `app/Actions/GetCoordinatesAction.php`. Chiamante
di produzione al 2026-11-26: solo `UpdateCoordinatesAction` (riga 32, [contratto](contracts-01.md)).

Contratto di comportamento (regola: `Modules/Xot/docs/rules/action-behavioral-contract.md`). Prova:
`cd laravel && vendor/bin/pest Modules/Geo/tests/Unit/Actions/GetCoordinatesActionTest.php`
(oppure `--group=GEO-GETCOORDS-INV-<N>`).

## Input

- `string $formattedAddress`: indirizzo libero. **È un dato personale**: parte verso Google.
- Configurazione: chiave `services.google.maps.key` (vedi «Limiti noti»: non è definita da nessun file di configurazione).
  Il valore, quando c'è, sta solo in `.env`.

## Output

- `Modules\Geo\Datas\LocationData` con `latitude`, `longitude` (float) del **primo** risultato e `address` uguale
  all'indirizzo ricevuto; `null` se Google non trova nulla.

## Invarianti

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

## Effetti collaterali

In ordine:

1. Lettura della configurazione; senza chiave si ferma (INV-1).
2. Una richiesta HTTP GET a `https://maps.googleapis.com/maps/api/geocode/json` con `address` e `key` nella query
   string, senza timeout impostato (vale il predefinito del client HTTP), senza cache, senza limite di frequenza.
3. Nessuna scrittura (DB, file, notifiche).

## Errori

- `\RuntimeException` con messaggio fisso per chiave mancante, HTTP non 2xx, JSON non valido (INV-1, INV-2, INV-3): i
  messaggi non contengono URL né chiave.
- Un errore di rete (rete assente, timeout) **non** è catturato: esce come `Illuminate\Http\Client\ConnectionException`,
  il cui messaggio può riportare l'URL con la chiave (stesso meccanismo descritto in
  [GetAddressDataFromFullAddressAction](contracts-01.md), «Limiti noti»).

## Non fa

- Non distingue quota esaurita e credenziali rifiutate da «indirizzo non trovato» (INV-4).
- Non restituisce componenti dell'indirizzo (città, CAP, via): per quelli c'è `GoogleMaps\GetAddressFromGoogleMapsAction`.
- Non usa il provider configurato in `geo.driver` né i fallback.
- Non scrive sul DB: lo fa `UpdateCoordinatesAction`.

## Limiti noti

- **Difetto di codice (configurazione)**: la chiave è letta da `services.google.maps.key` (riga 35) ma
  `config/services.php:49` definisce solo `services.google.maps_api_key` (da `GOOGLE_MAPS_API_KEY`). Con la
  configurazione del repository l'Action lancia sempre INV-1. Lo stesso nome errato è in
  `GoogleMaps\OptimizeRouteAction.php:50`; le altre Action Google leggono `services.google.maps_api_key` e
  `GoogleMapsHttpAction` legge `geo.api_keys.google_maps`: tre nomi per la stessa credenziale.
- La tipizzazione dichiara `status` e `results` sempre presenti: un JSON valido senza quei campi dà un errore PHP
  (`Undefined array key`), non `null`.


---

## Fonte: `docs/contracts/get-coordinates-by-address-action.md`

---
title: "Contratto — GetCoordinatesByAddressAction"
type: contract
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
---

# GetCoordinatesByAddressAction

Da un indirizzo libero a una coppia di coordinate (`CoordinatesData`), provando fino a cinque servizi esterni in cascata.
Sorgente: `app/Actions/GetCoordinatesByAddressAction.php`. **È un secondo dispatcher di geocodifica, distinto da
[GetAddressDataFromFullAddressAction](contracts-01.md)**: provider, ordine, chiavi di
configurazione e gestione degli errori sono diversi. Chiamanti di produzione al 2026-11-26: nessuno
(`rg "GetCoordinatesByAddressAction" Modules Themes app`, esclusi test e docs); si risolve solo dal container.

Contratto di comportamento (regola: `Modules/Xot/docs/rules/action-behavioral-contract.md`). Prova:
`cd laravel && vendor/bin/pest Modules/Geo/tests/Unit/Actions/GetCoordinatesByAddressActionTest.php`
(oppure `--group=GEO-BYADDRESS-INV-<N>`).

## Input

- `string $address`: indirizzo libero. **È un dato personale** e parte verso i servizi elencati sotto.
- Chiavi di configurazione (solo i nomi; i valori stanno in `.env`): `services.google.maps_api_key`,
  `services.bing.maps_api_key`, `services.opencage.api_key`. Nominatim e Open-Meteo non vogliono chiavi.

## Output

- `CoordinatesData` (`latitude`, `longitude`) del primo servizio che trova un risultato; `null` se nessuno lo trova o se
  l'indirizzo è vuoto.

## Invarianti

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

## Effetti collaterali

In ordine, fermandosi al primo risultato:

1. Con indirizzo vuoto: nessuno (INV-1).
2. Google (`maps.googleapis.com`), Bing (`dev.virtualearth.net`, **in `http://`**, `GeoApiEndpoints::BING_LOCATIONS`),
   OpenCage (`api.opencagedata.com`): una richiesta GET ciascuno, solo se la chiave c'è. La chiave viaggia nella query
   string.
3. Nominatim (`nominatim.openstreetmap.org/search`, `limit=1`): richiesta GET diretta, **senza** passare da
   `QueryNominatimAction`, senza limite di frequenza, senza cache, con lo User-Agent predefinito del client HTTP.
4. Open-Meteo (`api.open-meteo.com/v1/geocoding`, `count=1`): richiesta GET, nessuna chiave.
5. Se nessuno risponde: una `Notification` Filament `danger` e `persistent` con testo inglese fisso, **inviata** (`send()`).

## Errori

- Status HTTP non 2xx, JSON senza i campi attesi o lista vuota di un servizio = si passa al servizio successivo.
- Nessun errore di rete è catturato: una `ConnectionException` (rete assente, timeout) esce dall'Action e **interrompe**
  la catena senza provare i servizi successivi.
- L'esito «nessuno ha risposto» non distingue «indirizzo non trovato» da «tutti i servizi in errore».

## Non fa

- Non sceglie il provider da configurazione (`geo.driver` vale per `GetAddressDataFromFullAddressAction`, non qui).
- Non restituisce città, CAP o via: solo latitudine e longitudine.
- Non scrive sul DB, non mette in cache, non limita le richieste.
- Non passa dal proxy OpenStreetMap (`/api/geo/nominatim`) né rispetta la Nominatim Usage Policy (1 richiesta al
  secondo, User-Agent con contatto): [ADR proxy](decisions-01.md).
- Non chiede consenso né anonimizza l'indirizzo.

## Limiti noti

- Dato personale verso fino a cinque terzi (Google, Bing, OpenCage, OSMF, Open-Meteo); Bing è chiamato in chiaro
  (`http://`), con la chiave nell'URL.
- La chiave OpenCage è letta da `services.opencage.api_key`, mentre `GetAddressFromOpenCageAction` legge
  `services.opencage.key` (riga 32): la stessa credenziale richiede due chiavi di configurazione diverse.
- Open-Meteo è un geocoder di nomi di luogo, non di indirizzi civici: un indirizzo con via e numero ottiene al
  più il Comune, e quel punto approssimato viene restituito come se fosse esatto.
- La notifica di errore è inviata anche fuori da un contesto Filament (CLI, coda) e il suo testo non è tradotto.
- Codice morto di produzione: nessun chiamante, nessun contratto di uso. Prima di riusarla, valutare di sostituirla con
  `GetAddressDataFromFullAddressAction`, che ha provider configurabile e gestione delle eccezioni.


---

## Fonte: `docs/contracts/google-maps-http-action.md`

---
title: "Contratto — GoogleMapsHttpAction"
type: contract
action: "Modules\\Geo\\Actions\\GoogleMaps\\GoogleMapsHttpAction"
module: Geo
status: active
tags: [contract, action, google-maps, external-services, cache, rate-limit]
created: 2026-11-26
updated: 2026-12-23
related:
  - get-address-from-google-maps-action.md
  - ../../app/Actions/GoogleMaps/GoogleMapsHttpAction.php
  - ../../tests/Unit/Actions/GoogleMaps/GoogleMapsHttpActionTest.php
---

# GoogleMapsHttpAction

[GoogleMapsHttpAction](../../app/Actions/GoogleMaps/GoogleMapsHttpAction.php) gestisce le richieste a Google Maps. Per la migrazione da `GoogleMapsService` consultare [ADR 0004](decisions-01.md). Il [test del client](../../tests/Unit/Actions/GoogleMaps/GoogleMapsHttpActionTest.php) verifica il container, la visibilità dei tre metodi e il caso della chiave assente.

## Input

| Metodo | Parametri | Endpoint (`GeoApiEndpoints`) |
|---|---|---|
| `executeReverseGeocode` | `float $latitude`, `float $longitude` | `GOOGLE_GEOCODING` (`latlng`, `language=it`) |
| `executeDistanceMatrix` | `array<string> $origins`, `array<string> $destinations` | `GOOGLE_DISTANCE_MATRIX` (unite con `\|`, `language=it`, `units=metric`) |
| `executeElevation` | `float $latitude`, `float $longitude` | `GOOGLE_ELEVATION` |

Configurazione: chiave `geo.config.api_keys.google_maps` (da `GOOGLE_MAPS_API_KEY`, valore solo in `.env`); `geo.config.cache.enabled`
(default `true`), `geo.config.cache.ttl` (86400 s), `geo.config.cache.prefix`; `geo.config.rate_limits.google_maps.requests_per_second` (50);
`geo.config.http_client.timeout` (5 s) e `geo.config.http_client.retry.*`. Le posizioni e gli indirizzi di origine e destinazione sono
dati personali quando riguardano persone.

## Output

- `array<string, mixed>`: il JSON decodificato di Google, tale e quale (compreso il suo campo `status`).

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| GEO-GMHTTP-INV-1 | Senza chiave `geo.config.api_keys.google_maps` nessuna richiesta parte: si lancia `GoogleMapsApiException` (messaggio `API key non configurata per google_maps`). | `GEO-GMHTTP-INV-1` |
| GEO-GMHTTP-INV-2 | Con `geo.config.cache.enabled` vera, una richiesta già vista (stesso metodo, URL e parametri) si serve dalla cache per `geo.config.cache.ttl` secondi, senza chiamare Google. Violata = costi e quota raddoppiati. | — (non dimostrato) |
| GEO-GMHTTP-INV-3 | Ogni errore (chiave mancante, rete, HTTP non 2xx, corpo non array) esce dai tre metodi pubblici come `GoogleMapsApiException`, perché ognuno avvolge `makeRequest()` in `catch (\Throwable)`. | — (non dimostrato) |
| GEO-GMHTTP-INV-4 | In cache finisce solo una risposta 2xx con corpo array; un errore non si memorizza. | — (non dimostrato) |

## Effetti collaterali

In ordine:

1. Lettura della chiave (INV-1) e composizione della chiave di cache `<prefix>google_maps_<md5 di metodo+URL+parametri>`.
2. Lettura della cache; con un valore presente si risponde qui (INV-2).
3. `RateLimiter::attempt('google_maps', …)` (vedi «Limiti noti»: l'esito è ignorato).
4. Una richiesta HTTP GET a Google con `key` nella query string, timeout e retry da `geo.config.http_client`.
5. Con cache attiva, salvataggio per `geo.config.cache.ttl` secondi se `status` vale `OK` oppure è assente o nullo.

## Errori

- Sempre `GoogleMapsApiException` verso il chiamante (INV-3), con il messaggio dell'errore originale.
- Il messaggio originale di un errore di rete cURL può contenere l'URL richiesto con la chiave nella query
  (`vendor/guzzlehttp/guzzle/src/Handler/CurlFactory.php:1128-1139`) e viene copiato nell'eccezione
  (`GoogleMapsApiException::requestFailed($e->getMessage())`): **da verificare con una prova**.

## Non fa

- Non geocodifica un indirizzo in avanti (c'è `GetAddressFromGoogleMapsAction`) né ottimizza percorsi
  (`OptimizeRouteAction`).
- Non trasforma in eccezioni gli errori applicativi di Google. `REQUEST_DENIED` o `OVER_QUERY_LIMIT` con HTTP 200 tornano come risposta valida
  senza essere memorizzati in cache.
- Non scrive sul DB né invia notifiche.

## Limiti noti

- **Difetto di codice**: il limitatore non limita. `RateLimiter::attempt('google_maps', $maxAttempts, fn (): bool => true)`
  restituisce `false` quando il limite è superato, ma il valore è scartato e la richiesta parte comunque.
  In più `attempt()` ha finestra predefinita di 60 secondi, mentre la chiave di configurazione si chiama
  `requests_per_second`.
- La chiave API entra nella chiave di cache (come parte dei parametri serializzati, poi con `md5`): una rotazione della
  chiave invalida tutta la cache; `md5` non è usato per sicurezza ma è nel debito `security` di `tests/Arch/debt.php`.


---

## Fonte: `docs/contracts/index.md`

---
title: "Behavioral and surface contracts — Geo"
type: index
unit: Geo
status: active
created: 2026-11-26
updated: 2026-12-24
---

# Behavioral and surface contracts — Geo

Indice operativo della cartella owner-local. Il formato e la governance condivisi sono in [Xot](../../../Xot/docs/contracts/README.md).

- [fetch-osm-tile-action.md](contracts-01.md)
- [get-address-data-from-full-address-action.md](contracts-01.md)
- [get-address-from-google-maps-action.md](contracts-01.md)
- [get-address-from-nominatim-action.md](contracts-01.md)
- [get-coordinates-action.md](contracts-01.md)
- [get-coordinates-by-address-action.md](contracts-01.md)
- [google-maps-http-action.md](contracts-01.md)
- [query-nominatim-action.md](contracts-01.md)
- [update-client-coordinates-bulk-action.md](contracts-01.md)
- [update-coordinates-action.md](contracts-01.md)
- [update-coordinates-from-address-action.md](contracts-01.md)

## Altre voci

- [record-geolocation-report-action](contracts-01.md)
- Use [Xot contract authoring standard](../../../Xot/docs/contracts/contract-authoring-standard.md) and the shared template. Legacy behavior is documented as-is and is not a model for new code.


---

## Fonte: `docs/contracts/query-nominatim-action.md`

---
title: "Contratto — QueryNominatimAction"
type: contract
action: "Modules\\Geo\\Actions\\Osm\\QueryNominatimAction"
module: Geo
status: active
tags: [contract, action, openstreetmap, nominatim, geocoding, privacy]
created: 2026-11-18
updated: 2026-11-26
related:
  - ../adr/0003-osm-proxy-tile-nominatim.md
  - ../../app/Actions/Osm/QueryNominatimAction.php
  - ../../app/Http/Controllers/NominatimController.php
  - ../../tests/Feature/OsmProxyTest.php
---

# QueryNominatimAction

Ricerca indirizzi e geocodifica inversa su Nominatim passando dal nostro server, nel rispetto della Nominatim Usage
Policy. Perché esiste: [ADR proxy tile e Nominatim](decisions-01.md). Sorgente:
`app/Actions/Osm/QueryNominatimAction.php`; unico chiamante: `app/Http/Controllers/NominatimController.php`
(rotta `GET /api/geo/nominatim/{search|reverse}`, nome `geo.nominatim`, `throttle:30,1`).

Contratto di comportamento (regola: `Modules/Xot/docs/rules/action-behavioral-contract.md`). Prova:
`cd laravel && vendor/bin/pest Modules/Geo/tests/Feature/OsmProxyTest.php` (oppure `--group=GEO-NOMINATIM-INV-<N>`).

## Input

| Parametro | Tipo | Note |
|---|---|---|
| `$endpoint` | `'search'\|'reverse'` | altro valore = 422 (la rotta ammette già solo questi due: `whereIn` in `routes/api.php`) |
| `$input` | `array<string, mixed>` | query string grezza; passano solo `search`: `q, limit, addressdetails, countrycodes, viewbox, bounded`; `reverse`: `lat, lon, zoom, addressdetails` |
| `$language` | `string` | lingua della pagina; si tengono le prime 2 lettere minuscole, altrimenti `it` |

Configurazione (`geo.config.osm_proxy`): `nominatim.enabled` (interruttore senza deploy, env `GEO_NOMINATIM_ENABLED`),
`nominatim.upstream` (default `https://nominatim.openstreetmap.org`), `nominatim.cache_days` (default 30, minimo 1),
`timeout` (default 10 s), `contact` (per lo User-Agent).

## Output

`array{status: int, data: mixed}`, che il controller gira tale e quale come JSON:

| status | data |
|---|---|
| 200 | il JSON di Nominatim (dalla cache o appena ricevuto) |
| 422 | `{error: 'invalid parameters'}` |
| 429 | `{error: 'busy, retry'}` |
| 502 | `{error: 'upstream unreachable'}` o `{error: 'upstream error'}` |
| 503 | `{error: 'geocoding disabled'}` |

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| GEO-NOMINATIM-INV-1 | Al massimo 1 richiesta al secondo a Nominatim per tutto il sito (`RateLimiter`, chiave `geo:nominatim:upstream`): posto occupato = un'attesa di 1 s, poi 429. Violata = rischio di blocco dell'IP del server da parte di OSMF. | `GEO-NOMINATIM-INV-1` |
| GEO-NOMINATIM-INV-2 | A Nominatim arrivano solo i parametri ammessi per l'endpoint, più `format=json` e `accept-language` a due lettere. | `GEO-NOMINATIM-INV-2` |
| GEO-NOMINATIM-INV-3 | `limit` è sempre tra 1 e 10 (default 5); `zoom` tra 0 e 18. | `GEO-NOMINATIM-INV-3` |
| GEO-NOMINATIM-INV-4 | Una richiesta già vista (stessi parametri normalizzati) si serve dalla cache, senza chiamare Nominatim. | `GEO-NOMINATIM-INV-4` |
| GEO-NOMINATIM-INV-5 | Input non valido (`q` sotto 3 o sopra 200 caratteri, lat/lon non numeriche o fuori range) = 422 senza chiamare Nominatim. | `GEO-NOMINATIM-INV-5` |
| GEO-NOMINATIM-INV-6 | Ogni richiesta porta lo User-Agent identificabile di `BuildOsmUserAgentAction` (`<app>/osm-proxy ...`). | `GEO-NOMINATIM-INV-6` |
| GEO-NOMINATIM-INV-7 | Con `nominatim.enabled = false` risponde 503 senza chiamare Nominatim, prima di toccare cache e rate limiter. | `GEO-NOMINATIM-INV-7` |
| GEO-NOMINATIM-INV-8 | Solo le risposte 2xx di Nominatim finiscono in cache; 502 e 429 no (la `Cache::put` sta dopo i `return` di errore, righe 76-92). | — (non dimostrato) |
| GEO-NOMINATIM-INV-9 | Ogni client (IP, chiave `geo:nominatim:client:<xxh128>`) ha un budget di richieste **non in cache** al minuto (`GeoConfigData::$nominatim_per_client_per_minute`, pagina Impostazioni di Geo, default 10, mai sotto 1), controllato prima dello slot globale: chi lo esaurisce riceve 429 senza occupare il posto di tutti; le risposte in cache restano gratis. Aggiunto il 2026-12-26 (audit #783). | `GEO-NOMINATIM-INV-9` |

**Dimostrato** (`OsmProxyTest.php`): INV-2, INV-3, INV-4 e INV-6 da un'unica richiesta con `limit=50` e
`polygon_geojson=1` (a Nominatim arriva `limit=10`, nessun `polygon_geojson`, `accept-language=it`, due richieste
del cliente = una sola upstream); INV-1 con la seconda richiesta nello stesso secondo (429, una sola upstream, una
sola attesa di 1 s con `Sleep::fake()`); INV-5 con `q` di 2 caratteri, `lat=95` ed endpoint `lookup` (404 dalla
rotta); INV-7 con `enabled=false`. **Promesso ma non coperto da test**: il tetto di `zoom` a 18 (INV-3), la
lunghezza massima di `q` (200), INV-8.

## Effetti collaterali

In ordine:

1. Nessun effetto se il servizio è spento (503) o l'input non è valido (422).
2. Lettura della cache `geo:nominatim:<endpoint>:<sha1 dei parametri>`; con un valore presente si risponde qui, senza
   consumare il posto del rate limiter.
3. `RateLimiter::hit('geo:nominatim:upstream', 1)` prima di ogni richiesta reale; con il posto occupato
   `Sleep::for(1)->second()` (blocca la richiesta PHP fino a 1 s) e un solo secondo tentativo.
4. Una richiesta HTTP GET a `<upstream>/<endpoint>` (timeout `osm_proxy.timeout`).
5. `Log::warning` su Nominatim irraggiungibile (`Nominatim upstream unreachable`) o in errore
   (`Nominatim upstream error`).
6. `Cache::put(<chiave>, <json>, cache_days)` dopo una risposta 2xx.

## Errori

- Nessuna eccezione verso il chiamante: ogni esito è uno `status` (tabella Output). `ConnectionException` = 502.
- Il servizio spento e l'input non valido si riconoscono **prima** di toccare cache e rate limiter (INV-5, INV-7).

## Non fa

- Non fa autocompletamento: la ricerca parte da un'azione esplicita (Invio o pulsante) nel JS delle mappe;
  aggiungere una ricerca «mentre si digita» viola la policy di Nominatim.
- Non geocodifica in blocco né in coda: per i modelli c'è `GetAddressDataFromFullAddressAction` (provider configurabile).
- Non salva né inoltra l'IP del richiedente; il limite per IP è della rotta (`throttle:30,1`), non dell'Action.
- Non sceglie la lingua dalla sessione: la passa il controller (`accept-language` in query, poi `Accept-Language`).
- Non espone `lookup`, `details` o altri endpoint di Nominatim.

## Limiti noti

- Il «posto» del rate limiter si prende con `tooManyAttempts` seguito da `hit` (due operazioni, `takeSlot`, righe
  138-146): sotto concorrenza reale due richieste possono passare nello stesso secondo. INV-1 è provato in sequenza.
- Una risposta 2xx con corpo non JSON viene memorizzata come `null`, e `Cache::get` restituisce `null` anche per «assente»:
  quella richiesta non risulta mai in cache.
- Il percorso server-side `GetAddressFromNominatimAction` (catena di `GetAddressDataFromFullAddressAction`) **non** passa
  da questa Action né dal suo limitatore: vedi [contratto](contracts-01.md).


---

## Fonte: `docs/contracts/record-geolocation-report-action.md`

---
type: contract
status: accepted
action: Modules\Geo\Actions\Geolocation\RecordGeolocationReportAction
created: 2026-12-09
updated: 2026-12-10
---

# Esito anonimo di una richiesta di posizione — contratto comportamentale

Classe o superficie: `Modules\Geo\Actions\Geolocation\RecordGeolocationReportAction`, esposta da
`POST /api/geo/location-reports` (`GeolocationReportController`, gruppo `api`, `throttle:20,1`).
Riferimento nel codice: `@see ../../../docs/contracts/record-geolocation-report-action.md`.
Perche': [ADR 0006](decisions-01.md), punto «sapere quali telefoni falliscono».

## Input

- Corpo JSON mandato da `reportLocationOutcome()` (`geolocation-strategy.js`): `outcome` (`precise`, `approximate`,
  `error`), `error_code` (1-3), `accuracy` (metri), `stage` (`fast`, `precise`, `refine`), `permission` (`granted`,
  `prompt`, `denied`, `unknown`), `duration_ms` (0-120000), `in_app`, `native`, `explicit` (booleani).
- Gli elenchi ammessi sono backed enum (ADR Xot 0053): `GeolocationOutcomeEnum`, `GeolocationStageEnum`,
  `GeolocationPermissionEnum` in `app/Enums/`. Nel log va il valore stringa (`->value`), identico a prima; etichette in
  `lang/{it,en,de,es,fr,pl}/geolocation_*_enum.php`, verificate da `tests/Unit/Enums/GeolocationReportEnumsTest.php`.
- User agent dall'intestazione della richiesta.
- Qualsiasi altro campo (anche coordinate) viene ignorato.

## Output

- La riga scritta (array), oppure `null` se `outcome` non e' riconoscibile (niente scritto).
- HTTP: sempre `204` senza corpo.

## Invarianti

| ID | Regola | Verifica |
|---|---|---|
| `GEO-REPORT-INV-1` | Mai coordinate, IP o utente nel log: solo i campi elencati. | `GeolocationReportTest` «scrive nel log…» |
| `GEO-REPORT-INV-2` | Valori fuori elenco o fuori limite diventano `null` o `false`; user agent al massimo 300 caratteri. | «ignora un esito sconosciuto…» |
| `GEO-REPORT-INV-3` | Precisione arrotondata a due cifre significative sopra 100 m; `error_code` solo con `outcome = error`. | «tiene il codice d'errore…» |

## Effetti collaterali

- Una riga `info` `geo.location_report` nel canale di log predefinito.

## Errori

- Nessuna eccezione verso il chiamante: input sbagliato → niente scritto, risposta comunque `204`.
- Oltre 20 richieste al minuto dallo stesso IP: `429` (throttle), la pagina lo ignora.

## Non fa

- Non salva su database, non aggrega, non manda nulla a servizi esterni.
- Non registra l'IP (il log di Laravel non lo aggiunge; il throttle lo usa solo in cache, per un minuto).

## Come leggere i dati

```bash
grep 'geo.location_report' storage/logs/laravel*.log | grep '"outcome":"error"'
```


---

## Fonte: `docs/contracts/update-client-coordinates-bulk-action.md`

---
title: "Contratto — UpdateClientCoordinatesBulkAction"
type: contract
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
---

# UpdateClientCoordinatesBulkAction

Geocodifica in lotto una collezione di indirizzi (`Modules\Geo\Models\Address`) e ne scrive latitudine e longitudine,
dentro un'unica transazione. Sorgente: `app/Actions/UpdateClientCoordinatesBulkAction.php`. Chiamanti di produzione al
2026-11-26: nessuno (`rg "UpdateClientCoordinatesBulkAction" Modules Themes app`, esclusi test e docs); la bulk action
Filament `app/Filament/Actions/UpdateCoordinatesBulkAction.php` **non** la usa: chiama
[UpdateCoordinatesFromAddressAction](contracts-01.md) una volta per record, senza transazione.
Nessun test la esercita (`rg -l UpdateClientCoordinatesBulkAction Modules/Geo/tests` non trova nulla).

Contratto di comportamento (regola: `Modules/Xot/docs/rules/action-behavioral-contract.md`).

## Input

- `Illuminate\Database\Eloquent\Collection<int, Address>`: ogni `Address` ha l'attributo `full_address` (accessor
  `Address::getFullAddressAttribute()`) e le colonne `latitude`, `longitude` fillable.

## Output

- `array{success_count: int, error_messages: array<string>}`: quanti indirizzi sono stati aggiornati e un messaggio
  `Errore per <nome>: <motivo>` per ciascuno non geocodificato.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| GEO-BULKCOORDS-INV-1 | Per ogni indirizzo geocodificato si scrivono solo `latitude` e `longitude` (`Arr::only`, riga 43); gli altri campi restituiti dal geocoding non si toccano. Violata = sovrascrittura di dati anagrafici. | — (non dimostrato) |
| GEO-BULKCOORDS-INV-2 | Tutto il lotto sta in una sola `DB::transaction` (riga 35): se esce un'eccezione (da `update()` o da un `\Error` del geocoding) nessun indirizzo resta aggiornato. | — (non dimostrato) |
| GEO-BULKCOORDS-INV-3 | Un indirizzo non geocodificabile non interrompe il lotto: finisce in `error_messages` e si passa al successivo. | — (non dimostrato) |
| GEO-BULKCOORDS-INV-4 | Senza eccezioni, `success_count + count(error_messages)` è uguale al numero di indirizzi ricevuti (ogni iterazione incrementa il contatore o aggiunge un messaggio, righe 36-60). | — (non dimostrato) |

Nessuna invariante è dimostrata: manca il file di test dell'Action (vedi «Backlog test» nel README).

## Effetti collaterali

In ordine, dentro `DB::transaction`, per ogni indirizzo:

1. Una geocodifica con `GetAddressDataFromFullAddressAction` ([contratto](contracts-01.md)):
   fino a sette richieste HTTP verso servizi esterni, con l'indirizzo (dato personale) come parametro.
2. Se c'è un risultato: `Address::update(['latitude' => …, 'longitude' => …])` (scrittura DB, eventi Eloquent).
3. Altrimenti: compone il messaggio di errore e passa oltre.

La transazione resta aperta per tutta la durata delle chiamate di rete di tutti gli indirizzi.

## Errori

- Indirizzo non geocodificato = voce in `error_messages`, nessuna eccezione.
- Un'eccezione dell'`update()` esce dall'Action e annulla l'intera transazione (INV-2).

## Non fa

- Non salta gli indirizzi che hanno già coordinate né quelli con `full_address` vuota: anche l'indirizzo vuoto è
  inviato al geocoder (a differenza di `UpdateCoordinatesFromAddressAction`, che si ferma prima).
- Non limita la dimensione del lotto né la frequenza delle richieste ai provider.
- Non notifica l'utente: restituisce solo il riepilogo.
- Non è usata dalla bulk action Filament di Geo.

## Limiti noti

- **Difetto di codice**: il motivo dell'errore è sempre vuoto. `app(GetAddressDataFromFullAddressAction::class)` crea
  un'istanza nuova a ogni chiamata (nessun `singleton` in `GeoServiceProvider`): `getErrors()` (riga 53) legge una
  istanza diversa da quella che ha eseguito (riga 38) e restituisce una collezione vuota, quindi il messaggio è sempre
  `Errore sconosciuto`, testo italiano fisso nel codice.
- Una transazione lunga su chiamate HTTP: con molti indirizzi tiene aperto un lock di scrittura sul DB per minuti e un
  errore a metà annulla anche gli aggiornamenti già riusciti.
- Se `latitude`/`longitude` non sono fillable, `update()` le scarta in silenzio e il contatore sale lo stesso.


---

## Fonte: `docs/contracts/update-coordinates-action.md`

---
title: "Contratto — UpdateCoordinatesAction"
type: contract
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
---

# UpdateCoordinatesAction

Aggiorna latitudine e longitudine di un `Place` geocodificando l'indirizzo collegato (`$place->address->formatted_address`).
Sorgente: `app/Actions/UpdateCoordinatesAction.php`. Chiamanti di produzione al 2026-11-26: nessuno
(`rg "UpdateCoordinatesAction" Modules Themes app`, esclusi test e docs). **Non va confusa** con
[UpdateCoordinatesFromAddressAction](contracts-01.md), che lavora su qualunque modello,
non lancia eccezioni e usa il dispatcher con provider configurabile.

Contratto di comportamento (regola: `Modules/Xot/docs/rules/action-behavioral-contract.md`). Il file di test
`tests/Unit/Actions/UpdateCoordinatesActionTest.php` contiene solo `uses(TestCase::class)`: nessun test.

## Input

- `Modules\Geo\Models\Place` con la relazione `address` (`BelongsTo`) valorizzata e `address->formatted_address`
  stringa; le colonne `latitude` e `longitude` di `Place` sono fillable (`Place.php:175-176`).

## Output

- `void`. L'esito è nel `Place` aggiornato o in un'eccezione.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| GEO-PLACECOORDS-INV-1 | Senza indirizzo (relazione assente o `formatted_address` non stringa) lancia `\RuntimeException('Place address is required')` prima di ogni chiamata esterna (righe 28-30). | — (non dimostrato) |
| GEO-PLACECOORDS-INV-2 | Se la geocodifica non dà un risultato lancia `\RuntimeException('Could not get coordinates for address: …')` e il `Place` non è modificato (righe 32-36). | — (non dimostrato) |
| GEO-PLACECOORDS-INV-3 | A geocodifica riuscita scrive solo `latitude` e `longitude`, con un solo `update()` (righe 38-41). | — (non dimostrato) |

Nessuna invariante è dimostrata (vedi «Backlog test» nel README).

## Effetti collaterali

In ordine:

1. Legge `$place->address` (query sulla relazione se non già caricata).
2. Chiama [GetCoordinatesAction](contracts-01.md): una richiesta HTTP a Google Maps Geocoding con l'indirizzo
   (dato personale) e la chiave API.
3. `Place::update(['latitude' => …, 'longitude' => …])`: scrittura DB, eventi Eloquent del modello.

## Errori

- `\RuntimeException` per indirizzo mancante (INV-1) o geocodifica senza risultato (INV-2).
- Le eccezioni di `GetCoordinatesAction` (chiave mancante, HTTP non 2xx, JSON non valido) escono invariate.
- Un errore di rete esce come `Illuminate\Http\Client\ConnectionException`, non come `RuntimeException`
  (nessun `try/catch` in nessuna delle due Action).

## Non fa

- Non usa il provider configurato (`geo.driver`) né i fallback: solo Google Maps.
- Non scrive città, CAP o via sull'indirizzo.
- Non cattura le eccezioni: chi la accoda (`onQueue`) le vede come job falliti.
- Non salta i `Place` che hanno già coordinate.

## Limiti noti

- **Difetto di codice (configurazione)**: `GetCoordinatesAction` legge la chiave da `services.google.maps.key`
  (`GetCoordinatesAction.php:35`), che nessun file di configurazione definisce: `config/services.php:49` espone solo
  `services.google.maps_api_key`. Con la configurazione del repository questa Action lancia sempre
  `Google Maps API key not found`. I test di `GetCoordinatesAction` passano perché impostano la chiave a mano.
- `GetCoordinatesAction` risponde `null` anche per `OVER_QUERY_LIMIT` e `REQUEST_DENIED`: l'Action le riporta come
  «Could not get coordinates», nascondendo un problema di quota o di credenziali.


---

## Fonte: `docs/contracts/update-coordinates-from-address-action.md`

---
title: "Contratto — UpdateCoordinatesFromAddressAction"
type: contract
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
---

# UpdateCoordinatesFromAddressAction

Geocodifica l'indirizzo di un modello qualsiasi e ne scrive `latitude` e `longitude`. Sorgente:
`app/Actions/UpdateCoordinatesFromAddressAction.php`. Chiamanti di produzione: `app/Filament/Actions/UpdateCoordinatesBulkAction.php`
(riga 129, azione bulk sulle tabelle) e `app/Filament/Forms/Components/CoordinatesSection.php` (riga 43, pulsante
«geocodifica» del form); entrambi mostrano gli errori in una notifica Filament.

Contratto di comportamento (regola: `Modules/Xot/docs/rules/action-behavioral-contract.md`). Prova:
`cd laravel && vendor/bin/pest Modules/Geo/tests/Unit/Actions/UpdateCoordinatesFromAddressActionTest.php`
(oppure `--group=GEO-COORDS-INV-<N>`).

## Input

- `Model $model` con l'attributo `full_address` (o l'accessor `getFullAddressAttribute()`, che ha la precedenza,
  righe 120-126) e le colonne `latitude`, `longitude` fillable.

## Output

- `true` se le coordinate sono state scritte; `false` altrimenti, con i motivi in `getErrors()`
  (`Collection<int, string>`, azzerata a ogni `execute()`, riga 63).

## Invarianti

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

## Effetti collaterali

In ordine:

1. Legge `full_address` dal modello (accessor se esiste, altrimenti attributo).
2. Con indirizzo vuoto si ferma qui (INV-2): nessuna chiamata esterna.
3. Una o più richieste HTTP ai provider di geocoding tramite `GetAddressDataFromFullAddressAction`
   (vedi il [suo contratto](contracts-01.md): l'indirizzo è un dato personale).
4. `Model::update(['latitude' => …, 'longitude' => …])`: scrive sul DB e scatena gli eventi Eloquent del modello
   (`saving`, `updated`, observer).
5. `Log::error('Errore aggiornamento coordinate', …)` solo se l'`update()` lancia.

## Errori

- Nessuna eccezione per indirizzo mancante, geocodifica fallita o `update()` fallito: tutto finisce in `false` +
  `getErrors()`; il chiamante decide se notificare.
- Cattura solo `\Exception` nell'`update()`: un `\Error` esce.
- Stato nell'istanza (`$errors`): leggere `getErrors()` subito dopo il proprio `execute()`.

## Non fa

- Non sceglie il provider: lo fa `GetAddressDataFromFullAddressAction` con `geo.driver`.
- Non scrive gli altri campi restituiti dal geocoding (città, CAP, via): solo le coordinate.
- Non invia notifiche né mostra messaggi all'utente.
- Non salta i modelli che hanno già coordinate: chi chiama decide se ricalcolarle.
- Non apre transazioni: per molti record c'è `UpdateClientCoordinatesBulkAction` ([contratto](contracts-01.md))
  o la bulk action Filament, che chiama questa Action una volta per record.
- Non verifica che il risultato sia plausibile (es. dentro il Comune): scrive le coordinate del primo risultato.

## Limiti noti

- Il `true` non prova che le colonne siano state scritte: se `latitude`/`longitude` non sono fillable, `update()` le scarta
  in silenzio (salvo `Model::preventSilentlyDiscardingAttributes()`) e l'Action risponde comunque `true`.
- `empty($fullAddress)` (riga 68) tratta come vuota anche la stringa `"0"`.
- Le chiavi di traduzione `geo::actions.update_coordinates.errors.*` esistono solo in `lang/it/actions.php`:
  `lang/en`, `lang/de` e `lang/es` non hanno `actions.php`, quindi INV-2 produce un messaggio tradotto solo per `it`
  (negli altri casi vale il fallback di locale dell'app).
