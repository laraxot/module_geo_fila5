---
title: "Contratti: google maps — modulo Geo"
type: contract-group
module: Geo
owner: Geo
status: accepted
created: 2026-12-24
updated: 2026-12-24
qmd: "Geo Contratti: google maps contratto invarianti"
---

# Contratti: google maps

Contratti di comportamento delle operazioni di questo dominio, uno per sezione, a testo integrale. Il docblock di ogni classe rimanda qui con `@contract`.

- [GetAddressFromGoogleMapsAction](#get-address-from-google-maps-action-838b7601f8) · `contracts/get-address-from-google-maps-action.md` · stato active
- [GoogleMapsHttpAction](#google-maps-http-action-66e8191bf2) · `contracts/google-maps-http-action.md` · stato active

<a id="get-address-from-google-maps-action-838b7601f8"></a>

## GetAddressFromGoogleMapsAction

Fonte `contracts/get-address-from-google-maps-action.md` · stato active

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Contratto — GetAddressFromGoogleMapsAction"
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
~~~

</details>

Geocodifica un indirizzo su Google Maps e lo restituisce come `AddressData` completo (coordinate e componenti). È il
primo provider della catena di [GetAddressDataFromFullAddressAction](operazioni-generali.md#get-address-data-from-full-address-action-83663e6be2)
(`geo.driver` vale `google_maps` di default, riga 59 del dispatcher) ed è il suo unico chiamante di produzione.
Sorgente: `app/Actions/GoogleMaps/GetAddressFromGoogleMapsAction.php`.

Contratto di comportamento (regola: `Modules/Xot/docs/adr/rules/action-behavioral-contract.md`). Prova:
`cd laravel && vendor/bin/pest Modules/Geo/tests/Unit/Actions/GoogleMaps/GetAddressFromGoogleMapsActionTest.php`
(oppure `--group=GEO-GOOGLEADDR-INV-<N>`).

### Input

- `string $address`: indirizzo libero. **È un dato personale**: parte verso Google.
- Configurazione: `geo.config.api_keys.google_maps` (da `GOOGLE_MAPS_API_KEY`); il valore sta solo
  in `.env`.

### Output

- `AddressData` costruito dal **primo** risultato (mai `null`: se non c'è un risultato lancia).

### Invarianti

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

### Effetti collaterali

In ordine:

1. Lettura della chiave; senza chiave si ferma (INV-1).
2. Una richiesta HTTP GET a `https://maps.googleapis.com/maps/api/geocode/json` con `address` e `key` nella query
   string, senza timeout impostato (predefinito del client HTTP), senza cache, senza limite di frequenza.
3. Nessuna scrittura (DB, file, notifiche).

### Errori

- `GoogleMapsApiException` (estende `\RuntimeException`) per INV-1, INV-2, INV-3, con messaggi italiani fissi.
- Un errore di rete non è catturato: esce come `Illuminate\Http\Client\ConnectionException`, il cui messaggio può
  riportare l'URL con la chiave (vedi «Limiti noti» di
  [GetAddressDataFromFullAddressAction](operazioni-generali.md#get-address-data-from-full-address-action-83663e6be2)); il dispatcher lo cattura e lo
  copia in `getErrors()`.

### Non fa

- Non legge il campo `status` di Google: `REQUEST_DENIED` o `OVER_QUERY_LIMIT` con HTTP 200 e `results` vuoto
  diventano «Nessun risultato trovato», indistinguibili da un indirizzo inesistente.
- Non fa geocodifica inversa (`GetAddressByLatLngFromGoogleMapsAction`), distanze né elevazione.
- Non mette in cache né limita la frequenza: il gateway con cache è `GoogleMapsHttpAction`, che questa Action non usa.
- Non sceglie lei di essere il primo provider: lo decide `geo.driver` nel dispatcher.

### Limiti noti

- `city` è `administrative_area_level_3` e non `locality`: giusto per i Comuni italiani, può restare `null` altrove.

<a id="google-maps-http-action-66e8191bf2"></a>

## GoogleMapsHttpAction

Fonte `contracts/google-maps-http-action.md` · stato active

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Contratto — GoogleMapsHttpAction"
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
~~~

</details>

[GoogleMapsHttpAction](../../app/Actions/GoogleMaps/GoogleMapsHttpAction.php) gestisce le richieste a Google Maps. Per la migrazione da `GoogleMapsService` consultare [ADR 0004](../adr/0004-no-service-geo-integrations.md). Il [test del client](../../tests/Unit/Actions/GoogleMaps/GoogleMapsHttpActionTest.php) verifica il container, la visibilità dei tre metodi e il caso della chiave assente.

### Input

| Metodo | Parametri | Endpoint (`GeoApiEndpoints`) |
|---|---|---|
| `executeReverseGeocode` | `float $latitude`, `float $longitude` | `GOOGLE_GEOCODING` (`latlng`, `language=it`) |
| `executeDistanceMatrix` | `array<string> $origins`, `array<string> $destinations` | `GOOGLE_DISTANCE_MATRIX` (unite con `\|`, `language=it`, `units=metric`) |
| `executeElevation` | `float $latitude`, `float $longitude` | `GOOGLE_ELEVATION` |

Configurazione: chiave `geo.config.api_keys.google_maps` (da `GOOGLE_MAPS_API_KEY`, valore solo in `.env`); `geo.config.cache.enabled`
(default `true`), `geo.config.cache.ttl` (86400 s), `geo.config.cache.prefix`; `geo.config.rate_limits.google_maps.requests_per_second` (50);
`geo.config.http_client.timeout` (5 s) e `geo.config.http_client.retry.*`. Le posizioni e gli indirizzi di origine e destinazione sono
dati personali quando riguardano persone.

### Output

- `array<string, mixed>`: il JSON decodificato di Google, tale e quale (compreso il suo campo `status`).

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| GEO-GMHTTP-INV-1 | Senza chiave `geo.config.api_keys.google_maps` nessuna richiesta parte: si lancia `GoogleMapsApiException` (messaggio `API key non configurata per google_maps`). | `GEO-GMHTTP-INV-1` |
| GEO-GMHTTP-INV-2 | Con `geo.config.cache.enabled` vera, una richiesta già vista (stesso metodo, URL e parametri) si serve dalla cache per `geo.config.cache.ttl` secondi, senza chiamare Google. Violata = costi e quota raddoppiati. | — (non dimostrato) |
| GEO-GMHTTP-INV-3 | Ogni errore (chiave mancante, rete, HTTP non 2xx, corpo non array) esce dai tre metodi pubblici come `GoogleMapsApiException`, perché ognuno avvolge `makeRequest()` in `catch (\Throwable)`. | — (non dimostrato) |
| GEO-GMHTTP-INV-4 | In cache finisce solo una risposta 2xx con corpo array; un errore non si memorizza. | — (non dimostrato) |

### Effetti collaterali

In ordine:

1. Lettura della chiave (INV-1) e composizione della chiave di cache `<prefix>google_maps_<md5 di metodo+URL+parametri>`.
2. Lettura della cache; con un valore presente si risponde qui (INV-2).
3. `RateLimiter::attempt('google_maps', …)` (vedi «Limiti noti»: l'esito è ignorato).
4. Una richiesta HTTP GET a Google con `key` nella query string, timeout e retry da `geo.config.http_client`.
5. Con cache attiva, salvataggio per `geo.config.cache.ttl` secondi se `status` vale `OK` oppure è assente o nullo.

### Errori

- Sempre `GoogleMapsApiException` verso il chiamante (INV-3), con il messaggio dell'errore originale.
- Il messaggio originale di un errore di rete cURL può contenere l'URL richiesto con la chiave nella query
  (`vendor/guzzlehttp/guzzle/src/Handler/CurlFactory.php:1128-1139`) e viene copiato nell'eccezione
  (`GoogleMapsApiException::requestFailed($e->getMessage())`): **da verificare con una prova**.

### Non fa

- Non geocodifica un indirizzo in avanti (c'è `GetAddressFromGoogleMapsAction`) né ottimizza percorsi
  (`OptimizeRouteAction`).
- Non trasforma in eccezioni gli errori applicativi di Google. `REQUEST_DENIED` o `OVER_QUERY_LIMIT` con HTTP 200 tornano come risposta valida
  senza essere memorizzati in cache.
- Non scrive sul DB né invia notifiche.

### Limiti noti

- **Difetto di codice**: il limitatore non limita. `RateLimiter::attempt('google_maps', $maxAttempts, fn (): bool => true)`
  restituisce `false` quando il limite è superato, ma il valore è scartato e la richiesta parte comunque.
  In più `attempt()` ha finestra predefinita di 60 secondi, mentre la chiave di configurazione si chiama
  `requests_per_second`.
- La chiave API entra nella chiave di cache (come parte dei parametri serializzati, poi con `md5`): una rotazione della
  chiave invalida tutta la cache; `md5` non è usato per sicurezza ma è nel debito `security` di `tests/Arch/debt.php`.
