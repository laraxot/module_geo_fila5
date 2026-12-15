---
title: "Issue #146 — Decisione: consolidamento gerarchie Geo e LocationDTO unico"
issue: https://github.com/laraxot/module_quaeris_fila5/issues/146
status: decision-needed
owner: Geo
related_story: docs/stories/0043-issue-146-geo-consolidation.story.md
---

# Issue #146 — Decisione: consolidamento gerarchie Geo e LocationDTO unico

REQ-12 chiede dimensioni territoriali configurabili sopra il modulo Geo, che oggi ha due
gerarchie (Sushi/JSON e tabelle) e tre classi per lo stesso valore di posizione.

## Stato verificato

- `Datas/LocationData` (Spatie `Data`, 66 righe) è importata da ~15 file di produzione;
  `DataTransferObjects/LocationDTO` e `Datas/LocationDTO` sono referenziate solo dai rispettivi
  test e da un file docs/wip in `docs/parcheggio/`. I campi non coincidono: un valore che passa
  da un'Action all'altra perde dati a seconda della copia incontrata.
- Due punti decidono il catalogo comuni: `GetItalianMunicipalitiesPathAction` (Region,
  Province, Locality) e `Comune::getJsonFile()` (verificato:
  `Modules/Geo/app/Models/Comune.php:105-112`, default `resources/json/comuni-istat.json`).
- Il file da 4 righe `comuni.json` è ancora citato in `GeoJsonModel`, `GeoDataService`,
  `GeoJsonExportSeeder`, `SushiToJsons`.

## Raccomandazione

Tenere `Datas/LocationData` come unico DTO (è già quella di produzione; le due legacy sono
morte fuori dai test) e la gerarchia Sushi/JSON come catalogo territoriale canonico.
Contratto della classe canonica coperto da
`tests/Unit/Datas/Issue146LocationDataCanonicalTest.php` (creato in questa wave, non eseguito).

La rimozione delle classi legacy e delle tabelle non-Sushi richiede conferma esplicita: chi
attraversi oggi `GeoDataService`/`GeoJsonModel`/`ComuneJson` non è verificato nel codice.

## Condizione di completamento

1. Censire i chiamanti reali di `GeoDataService`, `GeoJsonModel`, `ComuneJson`.
2. Portare i test `Datas/LocationDTOTest`, `DataTransferObjects/LocationDTOTest`, `DatasTest`
   sulla sola `LocationData`, poi rimuovere le due classi legacy e chiudere/dichiarare fixture
   i quattro riferimenti a `comuni.json`.
3. Un unico resolver del path comuni per `Comune` e le altre tre classi Sushi.
Rischio parallelismo: altri batch toccano Geo (#144, #81) — coordinare prima di cancellare.
