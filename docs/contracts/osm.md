---
title: "Contratti: osm — modulo Geo"
type: contract-group
module: Geo
owner: Geo
status: accepted
created: 2026-12-24
updated: 2026-12-24
qmd: "Geo Contratti: osm contratto invarianti"
---

# Contratti: osm

Contratti di comportamento delle operazioni di questo dominio, uno per sezione, a testo integrale. Il docblock di ogni classe rimanda qui con `@contract`.

- [FetchOsmTileAction](#fetch-osm-tile-action-ecaf1879a5) · `contracts/fetch-osm-tile-action.md` · stato active
- [QueryNominatimAction](#query-nominatim-action-5a4d79e088) · `contracts/query-nominatim-action.md` · stato active

<a id="fetch-osm-tile-action-ecaf1879a5"></a>

## FetchOsmTileAction

Fonte `contracts/fetch-osm-tile-action.md` · stato active

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Contratto — FetchOsmTileAction"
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
~~~

</details>

Un tile OpenStreetMap servito dal nostro server, con cache su disco, nel rispetto della Tile Usage Policy di OSMF.
Perché esiste: [ADR proxy tile e Nominatim](../adr/0003-osm-proxy-tile-nominatim.md). Sorgente:
`app/Actions/Osm/FetchOsmTileAction.php`; unico chiamante: `app/Http/Controllers/OsmTileController.php`
(rotta `GET /api/geo/tiles/osm/{z}/{x}/{y}.png`, nome `geo.osm.tile`, gruppo `api`, senza sessione).

Contratto di comportamento (regola: `Modules/Xot/docs/adr/rules/action-behavioral-contract.md`). Prova:
`cd laravel && vendor/bin/pest Modules/Geo/tests/Feature/OsmProxyTest.php` (oppure `--group=GEO-TILE-INV-<N>`).

### Input

| Parametro | Tipo | Note |
|---|---|---|
| `$z`, `$x`, `$y` | `int` | coordinate del tile **già validate** dal chiamante (griglia `2^z`, `z <= tiles.max_zoom`): qui si assume un tile esistente |
| `$referer` | `?string` | Referer della pagina che ha chiesto il tile; inoltrato a OSM solo se non vuoto |

Configurazione letta (`config/config.php`, chiave `geo.config.osm_proxy`): `tiles.upstream` (default
`https://tile.openstreetmap.org/{z}/{x}/{y}.png`), `tiles.min_cache_days` (default 7, mai sotto 7), `timeout`
(default 10 s, minimo 1), `contact` (`GEO_OSM_CONTACT`, usato da `BuildOsmUserAgentAction`; se manca si usa
`mail.from.address`).

### Output

- `array{body: string, etag: ?string, last_modified: ?string}`: il PNG e i validatori da girare al browser.
- `null` solo se il tile non è in cache **e** OSM non lo fornisce (il controller risponde 502,
  `OsmTileController.php:28`).

### Invarianti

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

### Effetti collaterali

In ordine:

1. Legge dal disco `local` `geo/osm-tiles/{z}/{x}/{y}.png` e `geo/osm-tiles/{z}/{x}/{y}.png.json`
   (`expires_at`, `etag`, `last_modified`); con copia fresca risponde qui e non scrive nulla.
2. Una richiesta HTTP GET a `tiles.upstream` (timeout `osm_proxy.timeout`), condizionale se esistono copia e metadati.
3. `Log::warning('OSM tile upstream unreachable')` su `ConnectionException`, oppure
   `Log::warning('OSM tile upstream error')` su status non 2xx o contenuto non immagine.
4. Su 304 riscrive solo il `.json`; su 2xx immagine scrive prima il PNG e poi il `.json` (due `put` separati).

### Errori

- Nessuna eccezione verso il chiamante per errori di rete o di OSM (`ConnectionException` catturata; status non 2xx o
  contenuto non immagine gestiti): copia scaduta se c'è, altrimenti `null` (INV-5).
- Metadati `.json` illeggibili o senza `expires_at` intero = cache considerata non fresca: il tile si riscarica senza
  richiesta condizionale (`readMeta`, righe 135-154).
- Errori del disco (`Storage::put`) non sono catturati: arrivano al chiamante.

### Non fa

- Non valida z/x/y né applica il limite di richieste per IP: lo fanno `OsmTileController` (404 fuori griglia, senza
  chiamare OSM, riga 25) e la rotta (`throttle:1200,1` in `routes/api.php`).
- Non risponde al browser con 304 né imposta `Cache-Control`: lo fa il controller (righe 30-43).
- Non pulisce la cache su disco (cresce con le zone viste): debito dichiarato nell'ADR.
- Non pre-scarica zone né fa da tile server per terzi (vietato dalla policy).
- Non usa altri strati (Esri, OSM France, OpenTopoMap): restano diretti dal browser, solo su scelta esplicita del cittadino.

### Limiti noti

- Nessun lock «single flight»: due richieste simultanee per lo stesso tile a cache vuota o scaduta fanno due richieste a
  OSM. INV-1 vale per richieste sequenziali.
- Nessuna cache negativa: con OSM giù, ogni richiesta di un tile scaduto ritenta l'upstream (fino al timeout, 10 s di
  default) prima di servire la copia scaduta.
- Una copia scaduta viene servita senza limite di età.
- PNG e metadati sono scritti con due `put`: se il secondo fallisce resta un PNG senza metadati, che alla richiesta
  successiva viene riscaricato.

<a id="query-nominatim-action-5a4d79e088"></a>

## QueryNominatimAction

Fonte `contracts/query-nominatim-action.md` · stato active

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Contratto — QueryNominatimAction"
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
~~~

</details>

Ricerca indirizzi e geocodifica inversa su Nominatim passando dal nostro server, nel rispetto della Nominatim Usage
Policy. Perché esiste: [ADR proxy tile e Nominatim](../adr/0003-osm-proxy-tile-nominatim.md). Sorgente:
`app/Actions/Osm/QueryNominatimAction.php`; unico chiamante: `app/Http/Controllers/NominatimController.php`
(rotta `GET /api/geo/nominatim/{search|reverse}`, nome `geo.nominatim`, `throttle:30,1`).

Contratto di comportamento (regola: `Modules/Xot/docs/adr/rules/action-behavioral-contract.md`). Prova:
`cd laravel && vendor/bin/pest Modules/Geo/tests/Feature/OsmProxyTest.php` (oppure `--group=GEO-NOMINATIM-INV-<N>`).

### Input

| Parametro | Tipo | Note |
|---|---|---|
| `$endpoint` | `'search'\|'reverse'` | altro valore = 422 (la rotta ammette già solo questi due: `whereIn` in `routes/api.php`) |
| `$input` | `array<string, mixed>` | query string grezza; passano solo `search`: `q, limit, addressdetails, countrycodes, viewbox, bounded`; `reverse`: `lat, lon, zoom, addressdetails` |
| `$language` | `string` | lingua della pagina; si tengono le prime 2 lettere minuscole, altrimenti `it` |

Configurazione (`geo.config.osm_proxy`): `nominatim.enabled` (interruttore senza deploy, env `GEO_NOMINATIM_ENABLED`),
`nominatim.upstream` (default `https://nominatim.openstreetmap.org`), `nominatim.cache_days` (default 30, minimo 1),
`timeout` (default 10 s), `contact` (per lo User-Agent).

### Output

`array{status: int, data: mixed}`, che il controller gira tale e quale come JSON:

| status | data |
|---|---|
| 200 | il JSON di Nominatim (dalla cache o appena ricevuto) |
| 422 | `{error: 'invalid parameters'}` |
| 429 | `{error: 'busy, retry'}` |
| 502 | `{error: 'upstream unreachable'}` o `{error: 'upstream error'}` |
| 503 | `{error: 'geocoding disabled'}` |

### Invarianti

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

**Dimostrato** (`OsmProxyTest.php`): INV-2, INV-3, INV-4 e INV-6 da un'unica richiesta con `limit=50` e
`polygon_geojson=1` (a Nominatim arriva `limit=10`, nessun `polygon_geojson`, `accept-language=it`, due richieste
del cliente = una sola upstream); INV-1 con la seconda richiesta nello stesso secondo (429, una sola upstream, una
sola attesa di 1 s con `Sleep::fake()`); INV-5 con `q` di 2 caratteri, `lat=95` ed endpoint `lookup` (404 dalla
rotta); INV-7 con `enabled=false`. **Promesso ma non coperto da test**: il tetto di `zoom` a 18 (INV-3), la
lunghezza massima di `q` (200), INV-8.

### Effetti collaterali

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

### Errori

- Nessuna eccezione verso il chiamante: ogni esito è uno `status` (tabella Output). `ConnectionException` = 502.
- Il servizio spento e l'input non valido si riconoscono **prima** di toccare cache e rate limiter (INV-5, INV-7).

### Non fa

- Non fa autocompletamento: la ricerca parte da un'azione esplicita (Invio o pulsante) nel JS delle mappe;
  aggiungere una ricerca «mentre si digita» viola la policy di Nominatim.
- Non geocodifica in blocco né in coda: per i modelli c'è `GetAddressDataFromFullAddressAction` (provider configurabile).
- Non salva né inoltra l'IP del richiedente; il limite per IP è della rotta (`throttle:30,1`), non dell'Action.
- Non sceglie la lingua dalla sessione: la passa il controller (`accept-language` in query, poi `Accept-Language`).
- Non espone `lookup`, `details` o altri endpoint di Nominatim.

### Limiti noti

- Il «posto» del rate limiter si prende con `tooManyAttempts` seguito da `hit` (due operazioni, `takeSlot`, righe
  138-146): sotto concorrenza reale due richieste possono passare nello stesso secondo. INV-1 è provato in sequenza.
- Una risposta 2xx con corpo non JSON viene memorizzata come `null`, e `Cache::get` restituisce `null` anche per «assente»:
  quella richiesta non risulta mai in cache.
- Il percorso server-side `GetAddressFromNominatimAction` (catena di `GetAddressDataFromFullAddressAction`) **non** passa
  da questa Action né dal suo limitatore: vedi [contratto](operazioni-generali.md#get-address-from-nominatim-action-a6461c3b17).
