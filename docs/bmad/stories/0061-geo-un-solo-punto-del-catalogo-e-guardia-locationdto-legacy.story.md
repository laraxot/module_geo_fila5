---
title: "Geo: un solo punto decide il catalogo dei comuni, una sola LocationDTO (LocationData)"
status: review
date: 2026-12-15
module: Geo
epic: gara-viveracqua-territorio
issues: [146]
decision-makers:
  - owner (LocationData come unico DTO: `issue-146-geo-consolidation-decision.md`, riga «Raccomandazione»)
related:
  - ./0060-comune-da-cap-esito-tracciato-senza-tie-break.story.md
  - ../../../../Xot/tests/Unit/Architecture/DatasFolderConventionTest.php
qmd: "Geo catalogo comuni un solo punto GetItalianMunicipalitiesPathAction LocationDTO legacy LocationData guardia issue 146 REQ-12"
---

# Geo: un solo punto decide il catalogo dei comuni, una sola LocationDTO

Issue: [laraxot/module_quaeris_fila5#146](https://github.com/laraxot/module_quaeris_fila5/issues/146)
(«Il modulo Geo ha due gerarchie e tre copie di LocationDTO», REQ-12).

## Context and Problem Statement

Due punti decidevano quale file fosse il catalogo dei comuni: `GetItalianMunicipalitiesPathAction` (Region,
Province, Locality, FormatAddressAction), che ignorava `geo.comuni_json_path` e ricadeva sul campione da 4 righe
`comuni.json` se mancava `comuni-istat.json`, e `Comune::getJsonFile()`, che leggeva l'override e non ricadeva.
Inoltre esistono tre `LocationDTO` e due gerarchie territoriali (Sushi/JSON e tabelle). Quale catalogo, quale DTO?

## Decision Drivers

- ogni livello aggiunto sopra Geo non deve essere aggiunto due volte
- un catalogo mancante deve vedersi vuoto, non come un campione di quattro comuni
- Geo e' condiviso fra i progetti `base_*_fila5`: la rimozione si decide su chi importa davvero le classi
- le gerarchie a tabelle hanno dati e migrazioni: nessuna rimozione senza decisione (dati sacri)

## Considered Options

- l'Action esistente diventa l'unico punto e `Comune` la usa; guardia sui sorgenti
- cancellare le due `LocationDTO` e i loro test, con una guardia che ne vieta il ritorno
- tenerle con una nota «legacy» e la guardia (scelta provvisoria del primo giro, superata)

## Decision Outcome

Chosen option: "l'Action diventa l'unico punto; le due `LocationDTO` si cancellano con una guardia", because la
decisione gia' scritta in `issue-146-geo-consolidation-decision.md` dice `Datas/LocationData` unico DTO, e la
condizione che quel documento poneva (censire i chiamanti reali) e' soddisfatta qui sotto.

- `GetItalianMunicipalitiesPathAction::execute()`: `geo.comuni_json_path` se valorizzato, altrimenti
  `resources/json/comuni-istat.json`, nessuna ricaduta sul campione. `Comune::getJsonFile()` la chiama.
  `GeoDataConfig::JSON_PATH` dichiarato legacy. (Riapplica il commit `16cb0b5569` del ramo `claude/quaeris-r2-on-dev`,
  patch pulita su `dev`.)
- `CatalogPathSingleDecisionTest` (tokenizer sui sorgenti): solo l'Action cita `comuni-istat.json`; i quattro file
  legacy che citano `comuni.json` (`SushiCommand`, `GeoDataConfig`, `GeoJsonModel`, `SushiToJsons`) sono elencati e
  l'elenco puo' solo scendere. Logica replicata con uno script: coincide con l'elenco.
- Cancellate `Datas/LocationDTO.php`, `DataTransferObjects/LocationDTO.php`, i loro due test e il blocco in
  `DatasTest`. Restano `Datas/LocationData` (15 file di produzione la importano) e il suo test canonico.
  `LegacyLocationDtoNotImportedTest` fa fallire chi reintroduce un import delle due copie o i due file.
- Censimento dei chiamanti, 15/12, sul disco: in 10 progetti `base_*_fila5` gli unici file che citano le due copie
  sono i tre test di Geo di ciascuno; in questo repo nessun file di produzione le importa. Il gate
  `DatasFolderConventionTest` (Xot) vietava la cartella `DataTransferObjects` e restava rosso per quel file.
- La cancellazione e' in un commit a parte: si annulla con un solo revert.

### Consequences

- Good, because la lettura del catalogo ha un solo punto e un test che ne vieta un secondo.
- Good, because `DatasFolderConventionTest` torna verde per il file `DataTransferObjects/LocationDTO.php`.
- Bad, because un consumatore del pacchetto Geo fuori dai progetti censiti, se esiste, perde le due classi: il revert
  del commit le riporta.
- Bad, because restano quattro riferimenti legacy a `comuni.json` e le due gerarchie territoriali (decisione RFC #70).
- Neutral, because Region, Province e Locality ora seguono anche l'override `geo.comuni_json_path` come `Comune`.

### Confirmation

`php -l`, Pint e PHPStan sui file toccati. Test Pest scritti e NON eseguiti. Non provato a runtime: `Region`,
`Province` e `Locality` leggono ora il file dal punto unico.

## Acceptance Criteria

- [x] Un solo punto che dice qual e' il catalogo dei comuni, con un test che ne vieta un secondo
- [x] Guardia contro nuovi import delle `LocationDTO` legacy
- [x] Un solo `LocationDTO` (`LocationData`) e un solo test
- [ ] I quattro riferimenti residui a `comuni.json` chiusi o dichiarati fixture: dichiarati legacy e guardati, non chiusi
- [ ] Una gerarchia territoriale sola e migrazioni dell'altra rimosse: RFC #70; le migrazioni non si rimuovono

## Esito

PARZIALE. Punto unico del catalogo e DTO unico fatti; restano i quattro riferimenti legacy e le due gerarchie
territoriali. La gerarchia a tabelle (`states`, `counties`, `places`...) non si rimuove: ha migrazioni e dati, e la
gerarchia dei livelli configurabili e' in ADR 0009. Pest non eseguito.

## Seguito 2026-12-15 sera: il test del catalogo non trovava `app/`

Alla prima esecuzione i due casi di `CatalogPathSingleDecisionTest` sono caduti con `UnexpectedValueException` prima
di controllare qualcosa. Cercavano i sorgenti in `dirname(__DIR__, 3).'/app'`, cioe' in `tests/app`, che non esiste.
Il file sta in `tests/Unit/Actions/GeoData/`, quindi per arrivare alla radice del modulo servono 4 livelli.
Correzione: `dirname(__DIR__, 4)`. Quello che il test controlla resta invariato.
