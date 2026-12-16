---
title: "Issue #146 — Decisione: consolidamento gerarchie Geo e LocationDTO unico"
issue: https://github.com/laraxot/module_quaeris_fila5/issues/146
status: dto+resolver-done-hierarchy-open (#70/#144)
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

## Implementazione 2026-12-15 (su `dev`)

Verifiche e cambi, sugli HEAD del monorepo (i commenti GitHub del 2026-12-15
descrivevano questo lavoro come gia' fatto su altro ramo: su `dev` le classi
c'erano ancora):

1. **DTO unico**: rimosse `Datas/LocationDTO` e `DataTransferObjects/LocationDTO`
   (con le cartelle) e i loro due test. Censimento su tutto `laravel/` (php,
   blade, json, esclusi docs e worktree in `storage/`): nessun chiamante di
   produzione, solo i tre file di test adattati/rimossi. Resta
   `Datas/LocationData`; `DatasTest` verifica anche che le due copie non
   esistano piu'. Nessun campo aggiunto a `LocationData`: `city`/`country`
   esistevano solo sulla copia morta.
2. **Catalogo unico**: `GetItalianMunicipalitiesPathAction` e' l'unico resolver
   (override `geo.comuni_json_path` > `comuni-istat.json` > campione
   `comuni.json`). Vi delegano `Comune::getJsonFile()`, `GeoJsonModel`
   (default del suo `$jsonFile` ora vuoto = "usa il resolver"),
   `LoadGeoDataAction` e `LoadGeoHierarchyAction`. Rimossa la costante
   `GeoDataConfig::JSON_PATH`. Copertura:
   `tests/Unit/Actions/GeoData/GetItalianMunicipalitiesPathActionTest.php`.
3. **Riferimenti residui a `comuni.json` dichiarati** (non sono il catalogo):
   `GeoJsonExportSeeder` (campione demo, lo legge e lo riscrive),
   trait Geo `SushiToJsons` (file di contenuto tenant
   `database/content/comuni.json`, write-back: mai il file ISTAT),
   `GeoDataService` (gia' cancellata il 2026-12-03, #247; sostituita dalle
   Actions sopra). Restano fuori scope la pipeline tenant
   `SushiCommand`/`SushiSeeder`/`config/sushi.php`, che legge la copia di
   contenuto generata per-tenant, non il catalogo del modulo.

## Resta aperto

- **Gerarchia unica**: non fatta. Le tabelle non-Sushi (`states`, `counties`,
  `places`, `place_types`, `locations`, `addresses`, `geonames_cap`) hanno
  modelli ancora istanziati nei test di Geo e `Place`/`Location`/`Address`
  sono agganciati a relazioni e widget; il destino di `geonames_cap` dipende
  da #144 e il modello territoriale da #70. Cancellare tabelle e migrazioni
  senza quella decisione e senza censimento dei lettori in produzione e'
  fuori da un batch sicuro.
- Le Actions di gerarchia annidata (`LoadGeoDataAction`,
  `LoadGeoHierarchyAction`, `GetRegionsAction`…) si aspettano un formato
  `{regions:[…]}` che ne' il campione `comuni.json` ne' `comuni-istat.json`
  hanno: col file reale lanciano comunque "Regioni mancanti nel file JSON".
  Preesistente, non peggiorato dal cambio di percorso; riallinearle al
  formato piatto ISTAT e' lavoro a se' (#81/#144).
