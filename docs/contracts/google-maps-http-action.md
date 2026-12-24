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

[GoogleMapsHttpAction](../../app/Actions/GoogleMaps/GoogleMapsHttpAction.php) gestisce le richieste a Google Maps. Per la migrazione da `GoogleMapsService` consultare [ADR 0004](../adr/0004-no-service-geo-integrations.md). Il [test del client](../../tests/Unit/Actions/GoogleMaps/GoogleMapsHttpActionTest.php) verifica il container, la visibilità dei tre metodi e il caso della chiave assente.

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
