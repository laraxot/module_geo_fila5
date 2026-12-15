---
title: "Geo: un solo punto decide il catalogo dei comuni, le due LocationDTO legacy restano con una guardia"
status: decision-needed
date: 2026-12-15
module: Geo
epic: gara-viveracqua-territorio
issues: [146]
decision-makers:
  - committente (RFC #70: gerarchia unica; conferma sui consumatori esterni del pacchetto Geo)
related:
  - ./0060-comune-da-cap-esito-tracciato-senza-tie-break.story.md
  - ../../../../Xot/tests/Unit/Architecture/DatasFolderConventionTest.php
qmd: "Geo catalogo comuni un solo punto GetItalianMunicipalitiesPathAction LocationDTO legacy LocationData guardia issue 146 REQ-12"
---

# Geo: un solo punto decide il catalogo dei comuni, le due LocationDTO legacy restano con una guardia

Issue: [laraxot/module_quaeris_fila5#146](https://github.com/laraxot/module_quaeris_fila5/issues/146)
(«Il modulo Geo ha due gerarchie e tre copie di LocationDTO», REQ-12).

## Context and Problem Statement

Due punti decidevano quale file fosse il catalogo dei comuni: `GetItalianMunicipalitiesPathAction` (Region,
Province, Locality, FormatAddressAction), che ignorava `geo.comuni_json_path` e ricadeva sul campione da 4 righe
`comuni.json` se mancava `comuni-istat.json`, e `Comune::getJsonFile()`, che leggeva l'override e non ricadeva.
Inoltre esistono tre `LocationDTO` e due gerarchie territoriali (Sushi/JSON e tabelle). Che cosa si puo' chiudere
senza una cancellazione che non si puo' provare da qui?

## Decision Drivers

- ogni livello aggiunto sopra Geo non deve essere aggiunto due volte
- un catalogo mancante deve vedersi vuoto, non come un campione di quattro comuni
- Geo e' un pacchetto condiviso: una classe che qui non ha chiamanti puo' averne fuori dal monorepo
- le gerarchie a tabelle hanno dati e migrazioni: nessuna rimozione senza decisione (dati sacri)

## Considered Options

- l'Action esistente diventa l'unico punto e `Comune` la usa; guardia sui sorgenti
- cancellare ora le due `LocationDTO` e i loro test
- tenere le `LocationDTO` con una nota «legacy» e una guardia che ne vieta l'import

## Decision Outcome

Chosen option: "l'Action diventa l'unico punto; le `LocationDTO` restano con nota e guardia", because chiude cio' che
si prova dal codice e rimanda a una conferma la cancellazione che non si prova.

- `GetItalianMunicipalitiesPathAction::execute()`: `geo.comuni_json_path` se valorizzato, altrimenti
  `resources/json/comuni-istat.json`, nessuna ricaduta sul campione. `Comune::getJsonFile()` la chiama.
  `GeoDataConfig::JSON_PATH` dichiarato legacy. (Riapplica il commit `16cb0b5569` del ramo `claude/quaeris-r2-on-dev`,
  patch pulita su `dev`.)
- `CatalogPathSingleDecisionTest` (tokenizer sui sorgenti): solo l'Action cita `comuni-istat.json`; i quattro file
  legacy che citano `comuni.json` (`SushiCommand`, `GeoDataConfig`, `GeoJsonModel`, `SushiToJsons`) sono elencati e
  l'elenco puo' solo scendere. Logica replicata con uno script: coincide con l'elenco.
- Le due `LocationDTO` portano una nota «legacy, usa `LocationData`» e NON `@deprecated`: i loro test le istanziano e
  `phpstan-deprecation-rules` li segnalerebbe. `LegacyLocationDtoNotImportedTest` fa fallire chi le importa da
  `Modules/*/app`, `Themes/*/app|src`, `app/` (provato con un import finto: lo trova).
- Verifica fatta il 15/12 sul disco: in 10 progetti `base_*_fila5` gli unici file che citano le due copie sono i tre
  test di Geo di ciascuno; in questo repo nessun file di produzione le importa.

### Consequences

- Good, because la lettura del catalogo ha un solo punto e un test che ne vieta un secondo.
- Good, because chi aggiungesse un chiamante delle `LocationDTO` legacy fa fallire la guardia.
- Bad, because `app/DataTransferObjects/LocationDTO.php` viola `DatasFolderConventionTest` (Xot), che vieta quella
  cartella: il gate resta rosso finche' non si rimuove. Rimozione pronta (commit `05b6b96112`, due classi e tre test)
  e raccomandata: manca la conferma che nessun consumatore esterno del pacchetto Geo importi le classi.
- Bad, because restano quattro riferimenti legacy a `comuni.json` e le due gerarchie territoriali (decisione RFC #70).
- Neutral, because Region, Province e Locality ora seguono anche l'override `geo.comuni_json_path` come `Comune`.

### Confirmation

`php -l`, Pint e PHPStan sui file toccati. Test Pest scritti e NON eseguiti. Non provato a runtime: `Region`,
`Province` e `Locality` leggono ora il file dal punto unico.

## Acceptance Criteria

- [x] Un solo punto che dice qual e' il catalogo dei comuni, con un test che ne vieta un secondo
- [x] Guardia contro nuovi import delle `LocationDTO` legacy
- [ ] Un solo `LocationDTO` e un solo test: serve la conferma sui consumatori esterni (e rende verde `DatasFolderConventionTest`)
- [ ] I quattro riferimenti residui a `comuni.json` chiusi o dichiarati fixture: dichiarati legacy e guardati, non chiusi
- [ ] Una gerarchia territoriale sola e migrazioni dell'altra rimosse: RFC #70; le migrazioni non si rimuovono

## Esito

PARZIALE. Punto unico del catalogo fatto; `LocationDTO` e gerarchie aspettano una conferma e la RFC #70. Pest non eseguito.
