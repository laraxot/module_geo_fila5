---
title: "La configurazione di Geo letta con il prefisso con cui e' registrata"
type: story
status: review
date: 2026-12-16
module: Geo
issues: [180]
related:
  - ../bmad/stories/112-una-sola-dto-di-posizione.story.md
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
- `geo.markers.types.default`: aggiunta con valore null, stesso comportamento di prima.

### Consequences

- `GEO_DRIVER` ora sceglie davvero il provider preferito.
- La cache delle risposte si **accende** (24 ore). Google risponde HTTP 200 anche agli errori
  (`OVER_QUERY_LIMIT`, `REQUEST_DENIED`): si conservano solo le risposte con `status` `OK`, o
  senza `status`, nelle quattro classi che scrivono in cache.
- Un progetto che avesse un proprio `config/geo.php` smetterebbe di essere letto (nel monorepo
  non ce n'e').

Non fatto, da decidere a parte:

- `http_client.retry.when` elenca `ConnectionException` e `RequestException` e il codice li cerca
  sotto `\GuzzleHttp\Exception\`; il client di Laravel lancia `Illuminate\Http\Client\*`. I retry
  su quelle eccezioni restano spenti, come prima.
- Altre Action di Geo leggono la chiave da `services.google.maps_api_key`, che nessun file di
  configurazione del repository definisce.

### Confirmation

- `tests/Unit/GeoConfigKeyPrefixTest.php`: ogni `config('geo...')` sotto `app/` usa
  `geo.config.` ed esiste in `config/config.php`.
- `tests/Unit/Adapters/GoogleMapsClientTest.php`: una risposta di errore non resta in cache.
- Il controllo sulle chiavi e' stato eseguito fuori da Pest, con `test()`/`expect()` sostituiti:
  56 letture, verde; con la configurazione vuota diventa rosso. Gli altri test sono **scritti, non
  eseguiti**. `php -l`, Pint e PHPStan sui file toccati.
