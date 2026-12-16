---
status: active
updated: 2026-12-16
title: "Chiavi di configurazione del modulo Geo"
type: decision
module: Geo
qmd: "geo.config prefisso configurazione marker icona"
related:
  - ../config/config.php
  - ../app/Models/Place.php
  - ./map-vista-di-default-e-posizione-non-disponibile.md
  - ./adr/0002-geocoding-preferred-provider-with-fallback.md
---

# Perché la chiave è geo.config

Il file di configurazione del modulo si chiama `config.php`. `XotBaseServiceProvider::registerConfig()` registra un file di modulo con il nome del file, quindi Laravel espone quelle chiavi come `geo.config.*`.

Chi legge `config('geo.cache')`, `config('geo.driver')` o `config('geo.api_keys')` chiede un nome che il provider non ha pubblicato. La lettura torna `null`: cache, timeout, rate limit, driver e chiave Google restano ai fallback del codice anche quando il file li dichiara.

La convenzione è una sola, il nome con cui il file è registrato. Un secondo `Config::set` che copia `geo.config.*` su `geo.*` terrebbe due nomi per gli stessi valori: il file e la copia divergono, e il disallineamento non si vede. Issue [laraxot/module_quaeris_fila5#180](https://github.com/laraxot/module_quaeris_fila5/issues/180).

`config('geo.name')` in `resources/views/index.blade.php` è il nome del modulo pubblicato da nwidart. È un altro spazio, e resta dov'è.

## Chiavi del file

Si leggono con il prefisso `geo.config.`:

| Chiave | A cosa serve |
|---|---|
| `api_keys.google_maps`, `api_keys.bing_maps` | Chiavi API Google (`GOOGLE_MAPS_API_KEY`) e Bing (`BING_MAPS_API_KEY`). Sono l'unica copia delle credenziali: nessuna lettura da `services.google.maps*` o `services.bing.maps_api_key`, che la configurazione base non definisce. |
| `google_maps.language`, `google_maps.region` | Lingua e regione delle richieste di `GetGeocodingDataAction`. Default espliciti `it` e `IT`. |
| `driver` | Provider di geocodifica preferito (`GEO_DRIVER`, default `google_maps`). |
| `comuni_json_path` | Override del catalogo comuni. Lo risolve solo `GetItalianMunicipalitiesPathAction`. |
| `rate_limits`, `cache`, `http_client` | Quota, cache, timeout e retry delle chiamate ai provider. `http_client.retry.when` elenca i nomi completi delle eccezioni del client HTTP di Laravel (`Illuminate\Http\Client\ConnectionException`, `...\RequestException`). |
| `map.default_view` | Vista di partenza della mappa quando non c'è un punto salvato. |
| `osm_proxy` | Proxy di tile e Nominatim. |

`google_maps` sta accanto a `api_keys` e contiene solo lingua e regione: la chiave API resta in `api_keys.google_maps`.

## Perché i marker non sono configurati

`Place::getMapIcon()` leggeva `geo.markers.types.*`. Quella chiave non è nel file, quindi l'icona era sempre `null`. Un elenco di icone aggiunto solo per far tornare una stringa sarebbe un catalogo che nessuno ha deciso: l'ente non ha scelto quali marker mostrare. Il metodo restituisce `null`. Quando un catalogo sarà una decisione di prodotto, entrerà nel file e si leggerà come `geo.config.markers`.

## Collegamenti

- [File di configurazione](../config/config.php)
- [Place](../app/Models/Place.php)
- [Vista di default della mappa](./map-vista-di-default-e-posizione-non-disponibile.md)
- [Provider di geocodifica preferito](./adr/0002-geocoding-preferred-provider-with-fallback.md)
