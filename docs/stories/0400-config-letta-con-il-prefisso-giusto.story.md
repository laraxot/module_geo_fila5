---
created: 2026-12-16
updated: 2026-12-16
title: "La configurazione di Geo letta con il prefisso con cui e' registrata"
type: story
status: review
date: 2026-12-16
module: Geo
issues: [180]
related:
  - 0112-una-sola-dto-di-posizione.story.md
qmd: "Geo config geo.config prefisso registerConfig XotBaseServiceProvider null driver cache api_keys google_maps markers issue 180"
---

# La configurazione di Geo letta con il prefisso con cui e' registrata

Issue: [laraxot/module_quaeris_fila5#180](https://github.com/laraxot/module_quaeris_fila5/issues/180).
Fase BMAD: implementazione (Dev).

## Context and Problem Statement

`XotBaseServiceProvider::registerConfig()` registra `config/config.php` come `geo.config.*`.
Quattordici chiavi (47 letture) cercavano `geo.*` e tornavano sempre null. I test impostavano la
stessa chiave sbagliata con `config([...])`, quindi restavano verdi. Con quale convenzione si
legge la configurazione del modulo?

## Decision Drivers

- Un valore di configurazione deve potersi cambiare.
- Geo e' un modulo condiviso: la convenzione deve essere quella degli altri moduli.

## Considered Options

- Leggere tutto da `geo.config.*`, il prefisso che il meccanismo di registrazione produce.
- Pubblicare `config/geo.php` e tenere le letture `geo.*`: un file per ogni progetto e due posti
  dove cercare.

## Decision Outcome

Scelta: **`geo.config.*`**, come `quaeris.config.*`.

Chiavi lette ma assenti sotto ogni prefisso:

- `geo.google_maps.api_key` si legge da `geo.config.api_keys.google_maps`, per il controllo e per
  la richiesta di `GetGeocodingDataAction`.
- `geo.google_maps.language` e `.region`: aggiunte al file con i ripieghi di prima (`it`, `IT`).
- `geo.markers.types.default`: nessuna chiave aggiunta; `Place::getMapIcon()` restituisce null
  senza leggere una chiave assente (vedi `../chiavi-di-configurazione.md`).

### Consequences

- `GEO_DRIVER` ora sceglie davvero il provider preferito.
- La cache delle risposte si **accende** (24 ore). Google risponde HTTP 200 anche agli errori
  (`OVER_QUERY_LIMIT`, `REQUEST_DENIED`): si conservano solo le risposte con `status` `OK`, o
  senza `status`, nelle quattro classi che scrivono in cache.
- Un progetto che avesse un proprio `config/geo.php` smetterebbe di essere letto (nel monorepo
  non ce n'e').

Residui chiusi il 2026-12-16 (stessa issue, dopo la verifica sul codice gia' corretto):

- `http_client.retry.when` elenca ora i nomi completi
  `Illuminate\Http\Client\ConnectionException` e `...\RequestException`, le eccezioni che il
  client HTTP di Laravel lancia davvero; i quattro client HTTP non antepongono piu'
  `\GuzzleHttp\Exception\` (sotto quel prefisso `ConnectionException` non esiste e i retry,
  ora che la chiave si legge, restavano spenti).
- Nessuna Action di Geo legge piu' la chiave da `services.google.maps_api_key`,
  `services.google.maps.key`, `services.google.maps_key` (vista Blade) o
  `services.bing.maps_api_key`, che nessun file di configurazione base definisce: unica copia
  `geo.config.api_keys.google_maps` / `geo.config.api_keys.bing_maps`, anche nei test che
  impostavano la chiave vecchia.

### Confirmation

- `tests/Unit/GeoConfigKeyPrefixTest.php`: ogni `config('geo...')` sotto `app/` usa
  `geo.config.` ed esiste in `config/config.php`.
- `tests/Unit/Adapters/GoogleMapsClientTest.php`: una risposta di errore non resta in cache.
- Il controllo sulle chiavi e' stato eseguito fuori da Pest, con `test()`/`expect()` sostituiti:
  56 letture, verde; con la configurazione vuota diventa rosso. `php -l`, Pint e PHPStan sui
  file toccati.
- 2026-12-16, Pest mirato Geo eseguito nel worktree dedicato (vendor `cp -al`, `.env.testing`
  locale): guardia sulle chiavi 4/4, test delle Action con chiave Google/Bing e adapter
  63 passati, 2 risky preesistenti (catch vuoto senza assertion), 1 todo preesistente.
  `tests/Unit/Adapters/GeoHttpRetryTest.php` prova che dopo una `ConnectionException` la
  richiesta viene ritentata e che `geo.config.http_client.retry.when` risolve nell'app avviata.
  I due file con `TestCase` completo (transazioni su connessione `geo` MySQL) non sono stati
  eseguiti: nel worktree mancano le credenziali del DB di test.

- 2026-12-16, secondo giro: suite Geo completa con DB di test provisionato
  (connessione `geo` MySQL su replica `_test`, file SQLite condiviso creato
  nel worktree, invocazione `--test-directory=Modules/Geo/tests`):
  809 passati, 3 falliti fuori scope (asset widget non buildato, schema
  Sushi `Comune.sigla`, migration `territorial_levels` duplicate),
  4 risky, 9 todo, 9 skipped. Chiavi `maps_key` hardcoded nelle config
  tenant versionate dichiarate nella story root
  `docs/stories/issue-180-geo-config-suite-db.story.md` (39 occorrenze,
  26 file, 2 valori distinti, valori mai ripetuti): rotazione da fare nelle
  console provider, qui solo dichiarazione. Nuova guardia
  `GeoApiKeysEnvOnlyTest`: nel modulo le api_keys vengono solo da env.
