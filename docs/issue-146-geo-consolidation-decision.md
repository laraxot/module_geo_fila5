---
document_type: note
updated: 2026-12-16
title: "Issue #146 — Decisione: consolidamento gerarchie Geo e LocationDTO unico"
issue: https://github.com/laraxot/module_quaeris_fila5/issues/146
status: dto-contratto-fail-closed+resolver+guardia+seeder-ramo-morto-off-rimozione-tabelle-open (#70)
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


## Implementazione 2026-12-16 (censimento e guardia, nessuna rimozione)

Rimisurati i criteri sul codice e **eseguiti** i test guardia (prima erano scritti
e non lanciati): `LegacyLocationDtoNotImportedTest` e
`Issue146LocationDataCanonicalTest` verdi; `CatalogPathSingleDecisionTest` era
rosso per un `dirname` sbagliato (puntava a `tests/app`, falliva prima di
misurare) — corretto, ora verde. Rimossa `GeoDataConfig::JSON_PATH`, costante
morta con zero usi in tutto `laravel/` (il catalogo lo decide solo
`GetItalianMunicipalitiesPathAction`); i riferimenti letterali al campione
`comuni.json` in `app/` scendono a due, entrambi pipeline di contenuto tenant
(`SushiCommand`, `SushiToJsons`), non il catalogo.

Gerarchia canonica, a valle di ADR 0009 (accettata) e #144 (decisa): catalogo
Sushi/JSON (`Comune`, `Region`, `Province`, `Locality`) per la gerarchia
amministrativa, `TerritorialLevel`/`TerritorialLevelMember` piatti e versionati
per ATO e perimetri (il `type` e' un dato, non una classe), CAP risolto sullo
stesso catalogo da `GetComuneByCapAction`. `geonames_cap`/`GeoNamesCap` sono
gia' stati eliminati da #144: resta solo il dump in `database/_dump/`.

Censimento dei lettori di produzione dell'altra gerarchia (solo `app/`, commenti
esclusi), congelato in `tests/Unit/Models/TerritorialHierarchyCanonicalTest.php`
— l'elenco puo' solo scendere, un nuovo lettore legacy fa fallire il test:

- `State`, `County`: nessun lettore applicativo, solo la propria policy. Ramo
  morto (contesto USA/geonames, nessuna relazione con `Address`); restano
  modello, factory, seeder (chiamato da `GeoDatabaseSeeder`) e migrazione.
- `Place` (7 file), `PlaceType` (2), `Location` (3), `Address` (7): dominio
  indirizzi/mappe, lettori solo dentro Geo (widget, resource, trait, due
  Action). `Address` risolve gia' regione/provincia/localita' sul catalogo
  `Comune`, non sulle tabelle legacy.
- `ComuneJson` (2), `GeoJsonModel` (1): seconda facciata sullo stesso catalogo
  con resolver unico; unico lettore fuori dalla policy `LocationForm`.
- Nessun modulo fuori da Geo importa nessuno degli otto modelli.

Verifica: Pest sulle quattro guardie #146, 14 test verdi (59 asserzioni);
`php -l` e PHPStan sui file toccati. Nessuna tabella, migrazione o modello
rimosso: la chiusura del primo criterio resta subordinata a #70 e al
censimento fuori da questo repo.

## Resta aperto

- **Gerarchia unica**: direzione decisa (catalogo Sushi + livelli piatti ADR 0009,
  CAP sul catalogo #144, `geonames_cap` gia' eliminata), rimozione delle tabelle
  legacy non fatta. Restano `states`, `counties`, `places`, `place_types`,
  `locations`, `addresses`: i lettori di produzione sono censiti e congelati dalla
  guardia sotto, ma cancellare modelli, tabelle e migrazioni richiede ancora la
  decisione #70 (perimetri ufficiali) e la verifica dei lettori in produzione e
  negli altri progetti che condividono Geo. Fuori da un batch sicuro.
- Le Actions di gerarchia annidata (`LoadGeoDataAction`,
  `LoadGeoHierarchyAction`, `GetRegionsAction`…) si aspettano un formato
  `{regions:[…]}` che ne' il campione `comuni.json` ne' `comuni-istat.json`
  hanno: col file reale lanciano comunque "Regioni mancanti nel file JSON".
  Preesistente, non peggiorato dal cambio di percorso; riallinearle al
  formato piatto ISTAT e' lavoro a se' (#81/#144).


## Implementazione secondo giro 2026-12-16 (swarm-186b, QA avversaria DTO divergenti)

- **Contratto `LocationData` fail-closed**: coordinate finite e nei range
  geografici (lat [-90, 90], lng [-180, 180]), altrimenti
  `InvalidArgumentException` con gli stessi messaggi che
  CalculateDistance/GetElevation gia' si aspettavano (i loro test restano
  verdi: la costruzione invalida era dentro il try). `fromArray()` rifiuta
  chiavi sconosciute — `city`/`country` della copia legacy ora falliscono
  nominati invece di sparire in silenzio, che era esattamente la perdita di
  campi dell'issue — coordinate mancanti/non numeriche (niente cast a 0.0) e
  `name`/`address` non stringa. Le stringhe numeriche restano accettate.
- **Ramo morto non piu' popolato**: `GeoDatabaseSeeder` e `GeoDataSeeder` non
  chiamano piu' `StateSeeder`/`CountySeeder` (nessun lettore applicativo,
  censimento congelato). Modelli, tabelle, migrazioni, factory e seeder
  restano sul disco: la rimozione resta subordinata a #70 e al censimento
  degli altri progetti che condividono Geo. Guardia nuova in
  `TerritorialHierarchyCanonicalTest`.

Verifiche: baseline guardie #146 verde, nuovi test prima rossi poi verdi,
regressione CalculateDistance+GetElevation+Datas+OptimizeRoute verde (numeri
nel commit). Completamento onesto: circa 85% (da 80% dichiarato nel task;
sull'issue un commento del 2026-12-16 21:28Z dichiara 95% senza dettaglio in
questo giro: non lo doppio-conto). Residuo: rimozione modelli/tabelle legacy
(`states`, `counties`, poi valutare `places`/`place_types`/`locations`/
`addresses` con lettori solo-Geo) dopo decisione #70 e censimento esterno;
Actions di gerarchia annidata sul formato `{regions:[…]}` restano fuori
scope (#81/#144).


## Implementazione D46 2026-12-17 (opzione B, delega Marco)

Decisione registrata: opzione B del censimento altri progetti (State/County
senza lettori fuori da Geo; Address/Place/Location dominio indirizzi, non
gerarchia territoriale). Rimossi modelli, policy, factory e seeder di
State/County. Tabelle `states`/`counties` e migrazioni storiche restano,
riscritte come migrazioni Laravel plain sulla connessione `geo` (prima
XotBaseMigration istanziava il modello rimosso): una nuova installazione
ricrea lo schema identico, i dati in produzione non si toccano. Guardia
TerritorialHierarchyCanonicalTest aggiornata: allowlist State/County vuota
e file assenti. Residuo: eventuale drop delle tabelle dopo verifica dati in
produzione (fuori dal repository) e valutazione Place/PlaceType/Location/
Address/ComuneJson con lettori solo-Geo.
