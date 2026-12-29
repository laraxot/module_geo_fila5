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

## File per dominio

- [Contratti: google maps](google-maps.md): 2 contratti
- [Contratti: operazioni generali](operazioni-generali.md): 8 contratti
- [Contratti: osm](osm.md): 2 contratti

## Contratto di comportamento di un'Action

Le Action sono riunite in un file per dominio, `type: contract-group`, con una sezione per Action: nei metadati della sezione c'è `action: <FQCN>` e i sei titoli sono di terzo livello. Un contratto può anche restare da solo, nome in kebab-case della classe, frontmatter `type: contract` e `action: <FQCN>`, tabella invarianti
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
Chi cambia il comportamento aggiorna il contratto nello stesso commit. Template: [_template.md](_template.md). Regola:
[action-behavioral-contract](../../../Xot/docs/adr/rules/action-behavioral-contract.md).

## Indice

- [FetchOsmTileAction](osm.md#fetch-osm-tile-action-ecaf1879a5) - tile OSM dal nostro dominio, cache su disco di almeno 7 giorni, richieste condizionali, copia scaduta se OSM e' giu'.
- [RecordGeolocationReportAction](operazioni-generali.md#record-geolocation-report-action-6205e51d98) - esito anonimo delle richieste di posizione nel log (mai coordinate ne' IP), per sapere quali telefoni falliscono.
- [QueryNominatimAction](osm.md#query-nominatim-action-5a4d79e088) - ricerca e geocodifica inversa via proxy: 1 richiesta/s per il sito, parametri filtrati, cache, spegnibile da config.
- [GetAddressDataFromFullAddressAction](operazioni-generali.md#get-address-data-from-full-address-action-83663e6be2) - dispatcher della geocodifica: provider di `geo.driver` per primo, poi fallback; mai eccezioni, errori in `getErrors()`.
- [UpdateCoordinatesFromAddressAction](operazioni-generali.md#update-coordinates-from-address-action-ed9dc66b46) - geocodifica l'indirizzo di un modello e scrive solo `latitude`/`longitude`.
- [UpdateClientCoordinatesBulkAction](operazioni-generali.md#update-client-coordinates-bulk-action-d2fc56c5a0) - geocodifica in lotto una collezione di indirizzi in un'unica transazione.
- [UpdateCoordinatesAction](operazioni-generali.md#update-coordinates-action-6af97cb8ad) - aggiorna le coordinate di un `Place` geocodificando il suo indirizzo (Google).
- [GetCoordinatesAction](operazioni-generali.md#get-coordinates-action-38e3c1cfb0) - coordinate di un indirizzo dalla Google Maps Geocoding API.
- [GetCoordinatesByAddressAction](operazioni-generali.md#get-coordinates-by-address-action-9d2358e6d0) - da un indirizzo libero a `CoordinatesData`, con cascata di fino a cinque servizi.
- [GetAddressFromGoogleMapsAction](google-maps.md#get-address-from-google-maps-action-838b7601f8) - geocodifica un indirizzo su Google Maps e restituisce `AddressData` completo.
- [GetAddressFromNominatimAction](operazioni-generali.md#get-address-from-nominatim-action-a6461c3b17) - geocodifica un indirizzo su Nominatim (OSM) come `AddressData`, senza passare dal proxy.
- [GoogleMapsHttpAction](google-maps.md#google-maps-http-action-66e8191bf2) - gateway HTTP verso Google Maps: reverse geocode, distance matrix, elevazione, con cache e limitatore.

Inventario machine-readable: [index.md](index.md).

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
| `Mapbox/GetAddressFromMapboxAction` | ramo `mapbox` del dispatcher (riga 64): indirizzo a un terzo; chiave `geo.config.api_keys.mapbox` | `tests/Unit/Actions/Mapbox/GetAddressFromMapboxActionTest.php` |
| `Bing/GetAddressFromBingMapsAction` | ramo `bing_maps` del dispatcher (riga 62): indirizzo a un terzo, chiave `services.bing.maps_api_key` | 1 file |
| `Here/GetAddressFromHereMapsAction` | ramo `here` del dispatcher (riga 63): indirizzo a un terzo, chiave `geo.config.api_keys.here` | 2 file |
| `OpenCage/GetAddressFromOpenCageAction` | ramo `opencage` del dispatcher (riga 65); chiave `geo.config.api_keys.opencage` | nessuno |
| `GoogleMaps/CalculateDistanceMatrixAction` | chiamata da `CalculateDistanceAction`: origini e destinazioni a Google | 5 file |
| `GoogleMapsAction` | variante con cache e retry gemella di `GoogleMapsHttpAction`, chiamata da `Elevation/GetElevationAction` | 6 file |
| `GoogleMaps/OptimizeRouteAction` | nessun chiamante di produzione; chiave `geo.config.api_keys.google_maps` | 3 file |
| `Here/GetHereRouteSummaryAction` | nessun chiamante di produzione: coordinate di un percorso a HERE | 1 file |
| `LocationIQ/GetAddressFromLocationIQAction` | nessun chiamante di produzione (non e' nella mappa del dispatcher) | 1 file |
| `Mapbox/GetAddressFromMapboxLatLngAction` | nessun chiamante di produzione; chiave `geo.config.api_keys.mapbox` | 1 file |
| `Weather/GetOpenWeatherDataAction` | nessun chiamante di produzione; chiave `geo.config.api_keys.openweather` | nessuno |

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
| GEO-BULKCOORDS-INV-1, GEO-BULKCOORDS-INV-2 | scrittura delle sole coordinate, transazione unica |
| GEO-PLACECOORDS-INV-1..3 | `UpdateCoordinatesActionTest.php` e' vuoto: indirizzo mancante, geocodifica senza risultato, un solo `update()` |

## Difetti di codice emersi (non corretti, fuori dallo scopo della passata)

- `GoogleMapsHttpAction.php:123`: `RateLimiter::attempt(...)` restituisce `false` oltre il limite ma il risultato e' scartato, la richiesta parte comunque.
- `Nominatim/GetAddressFromNominatimAction.php:65-75`: valori inventati se il risultato e' incompleto (`0`, `Italia`, `IT`).
- `UpdateCoordinatesFromAddressAction.php:68`: `empty($fullAddress)` tratta `"0"` come vuoto.

<!-- harness:owner-map:v1 -->

## Harness: ownership, evidenza e recupero (2026-11-27)

Owner: **Modules/Geo** (repository Git `module_geo_fila5`, potenzialmente indipendente). I contratti restano accanto alle Action, interfacce o superfici di questo package: root e Xot definiscono lo standard, non copiano le promesse. Il formato dei contratti è quello descritto sopra. Ogni ID di invariante è stabile e punta a un `->group('<ID>')` Pest effettivo, oppure è segnato `non dimostrata`; senza classe PHP non si inventano Action o contratti. Ogni promessa nuova richiede riscontro nel codice owner e prova Pest o browser.

Riferimenti: [decisione harness del progetto](https://github.com/festionali/base_restaurant_fila5/blob/dev/docs/adr/harness-adoption.md) · [esecuzione dell'harness](https://github.com/festionali/base_restaurant_fila5/blob/dev/.harness/README.md) · [Xot ADR 0018, harness](https://github.com/festionali/base_restaurant_fila5/blob/dev/laravel/Modules/Xot/docs/adr/0018-agent-harness.md) · [Xot ADR 0012, governance dei contratti](https://github.com/festionali/base_restaurant_fila5/blob/dev/laravel/Modules/Xot/docs/adr/0012-behavioral-contract-governance.md) · [standard di authoring Xot](https://github.com/laraxot/module_xot_fila5/blob/dev/docs/contracts/contract-authoring-standard.md) · [issue #95](https://github.com/festionali/base_restaurant_fila5/issues/95) · [ADR del package](../adr/README.md).

- **BMAD**: la Story dell'owner è il Task Contract; prima di cambiare una decisione o una promessa fissa `scope`, `must_not_change`, `evidence`, `approval_required` nei task rischiosi.
- **Verifica**: `php .harness/bin/verify` dalla root controlla solo la struttura; la prova funzionale (Pest dell'owner, browser E2E) è separata. Senza group Pest o con suite non eseguita lo stato è **NON DIMOSTRATO**, mai PASS presunto.
- **ECC**: un indice con marker di merge è invalido; citare una suite non significa averla eseguita (`pass`, `fail`, `non eseguito`).
- **Second Brain**: QMD/Graphify e `.harness/memory/{facts,lessons}.md` sono puntatori a evidenza datata, non copie dei contratti.
