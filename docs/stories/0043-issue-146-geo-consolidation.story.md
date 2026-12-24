---
title: "Issue #146 — Consolidamento gerarchie Geo e LocationDTO unico"
issue: https://github.com/laraxot/module_quaeris_fila5/issues/146
status: in-progress (dto+resolver+guardia fatti, rimozione tabelle decision-needed #70)
date: 2026-12-11
owner: Geo
---

# Issue #146 — Consolidamento gerarchie Geo e LocationDTO unico

## Contesto

REQ-12 chiede dimensioni territoriali configurabili sopra il modulo Geo, che oggi ha due
gerarchie (Sushi/JSON: `Comune`, `Region`, `Province`, `Locality`; tabelle:
`states/counties/places/...`) e tre classi per lo stesso valore di posizione. Verificato nel
codice: `Datas/LocationData` (Spatie `Data`, 66 righe) è importata da ~15 file di produzione
(Actions GoogleMaps/Nominatim/Elevation, contratti, routing); `DataTransferObjects/LocationDTO`
(48 righe) e `Datas/LocationDTO` (30 righe) sono referenziate solo dai rispettivi test unitari
e da un file docs/wip in `docs/parcheggio/`. Nessun chiamante di produzione usa le due DTO
legacy: convergono già su `LocationData` (`fromLocationData()`/`toLocationData()`).

Restano due punti che decidono il catalogo comuni: `GetItalianMunicipalitiesPathAction`
(usato da Region/Province/Locality) e `Comune::getJsonFile()` (verificato:
`Modules/Geo/app/Models/Comune.php:105-112`, default `resources/json/comuni-istat.json`,
override `geo.comuni_json_path`). Il file da 4 righe `comuni.json` è ancora citato in
`GeoJsonModel`, `GeoDataService`, `GeoJsonExportSeeder`, `SushiToJsons`.

## Decisione

Raccomandazione (dettaglio nel decision doc
`Modules/Geo/docs/issue-146-geo-consolidation-decision.md`): tenere `Datas/LocationData` come
unico DTO (è già quello di produzione; le due legacy sono morte fuori dai test) e la gerarchia
Sushi/JSON come catalogo territoriale canonico. La rimozione delle classi legacy e delle
tabelle non-Sushi richiede però conferma esplicita: altri path applicativi potrebbero
attraversare `GeoDataService`/`GeoJsonModel` (non verificato nel codice, citato come non
verificato anche nell'issue).

## Implementazione

In questa wave:

- Test nuovo additivo `Modules/Geo/tests/Unit/Datas/Issue146LocationDataCanonicalTest.php`:
  contratto della classe canonica (costruzione, `toArray()`, `fromArray()`, proprietà
  readonly). Nessun codice di produzione toccato; le due DTO legacy NON sono cancellate in
  questa wave (decisione + rischio parallelismo con altri batch su Geo, es. #144/#81):
  la cancellazione con migrazione dei 3 chiamanti test è descritta nel decision doc come
  passo successivo centrale.
- `php -l` sul test (esito in report). Pest non eseguito (regola di batch).

## Verifica

Passi per l'integrazione centrale:

1. Confermare la scelta canonica (DTO + gerarchia) e censire i chiamanti reali di
   `GeoDataService`, `GeoJsonModel`, `ComuneJson` prima di rimuovere le tabelle legacy.
2. Portare i test `Datas/LocationDTOTest`, `DataTransferObjects/LocationDTOTest`, `DatasTest`
   sulla sola `LocationData` (il test Issue146 anticipa il contratto atteso), poi rimuovere
   le due classi legacy e chiudere/dichiarare fixture i quattro riferimenti a `comuni.json`.
3. Unificare il punto catalogo: un solo resolver del path comuni usato da `Comune` e dalle
   altre tre classi Sushi.
4. Eseguire il test nuovo e la suite Geo con via libera; `php -l` e PHPStan sui file toccati.


## Secondo giro 2026-12-16 (swarm-186b)

Contratto `LocationData` fail-closed (range/finitezza, `fromArray` senza
perdita silenziosa di campi legacy `city`/`country`) e orchestratori seeder
che non popolano piu' il ramo morto State/County. Dettaglio, verifiche e
residui nel decision doc `docs/issue-146-geo-consolidation-decision.md`.
Completamento onesto circa 85%; chiusura 100% solo dopo rimozione
modelli/tabelle legacy decisa con #70 e censimento fuori repo.
