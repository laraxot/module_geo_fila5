---
title: "Geo · Story aperte"
type: reference
status: active
created: 2026-12-24
updated: 2026-12-24
tags: [wiki, geo, storie-aperte]
qmd: "Geo Story aperte"
---

# Geo · Story aperte

Note del modulo su questo argomento. Ogni sezione vale alla data scritta nei metadati della sua fonte: prima di applicarla va confrontata con il codice, le decisioni in `docs/adr/` e i contratti.

- [Story: Quality-gate closure — Modules/Geo (2026-09-04)](#0018-quality-gate-closure-3697431afa) · `stories/0018-quality-gate-closure.story.md`
- [DEV PHPStan cleanup modulo Geo](#0025-phpstan-cleanup-geo.dev-7c419b4026) · `stories/0025-phpstan-cleanup-geo.dev.md` · stato done-with-open-decision
- [STORY PHPStan cleanup modulo Geo](#0025-phpstan-cleanup-geo-3816103802) · `stories/0025-phpstan-cleanup-geo.story.md` · stato in-progress
- [DCP-127: centratura della mappa senza HTTPS](#0029-dcp-127-mappa-centratura-senza-https-b0b3cc2512) · `stories/0029-dcp-127-mappa-centratura-senza-https.story.md` · stato done-with-open-points
- [Geo: suite Pest verde](#0033-geo-test-suite-green-c62ec4d0f5) · `stories/0033-geo-test-suite-green.story.md` · stato review
- [STORY Geo: rimozione delle annotazioni @phpstan-ignore](#0037-phpstan-ignore-removal-45e71ad798) · `stories/0037-phpstan-ignore-removal.story.md` · stato done-with-open-decision
- [#142 — ATO non esiste: nessuna tabella di livelli territoriali](#0040-issue-142-territorio-ato-3acd21e340) · `stories/0040-issue-142-territorio-ato.story.md` · stato decision-needed
- [Story — Validità temporale del catalogo geografico (tech-spec)](#0042-issue-145-validita-temporale-perimetri-c1dfc34c4f) · `stories/0042-issue-145-validita-temporale-perimetri.story.md` · stato decision-needed
- [Issue #146 — Consolidamento gerarchie Geo e LocationDTO unico](#0043-issue-146-geo-consolidation-dbf8c99ccc) · `stories/0043-issue-146-geo-consolidation.story.md` · stato in-progress (dto+resolver+guardia fatti, rimozione tabelle decision-needed #70)
- [Issue #81 — Territorio: Comune su rilevazioni, livelli territoriali e ATO](#0044-issue-81-territorio-comune-ato-122ba94ca1) · `stories/0044-issue-81-territorio-comune-ato.story.md` · stato decision-needed
- [Geo: perimetri validi a una data di riferimento, comuni non assegnati visibili, versione del catalogo dei comuni](#0053-perimetri-validi-alla-data-e-versione-del-catalogo-48b76b3303) · `stories/0053-perimetri-validi-alla-data-e-versione-del-catalogo.story.md` · stato decision-needed
- [Geo: un solo punto decide il catalogo dei comuni, una sola LocationDTO](#0061-geo-un-solo-punto-del-catalogo-e-guardia-locationdto-legacy-227a0c4bbf) · `stories/0061-geo-un-solo-punto-del-catalogo-e-guardia-locationdto-legacy.story.md` · stato review
- [Geo: i livelli territoriali esistono, con le tabelle vuote](#0062-livelli-territoriali-modelli-migrazioni-e-import-csv-4f557bf110) · `stories/0062-livelli-territoriali-modelli-migrazioni-e-import-csv.story.md` · stato review
- [Geo: il resolver dei perimetri alla data e' eseguibile](#0063-perimetri-alla-data-resolver-eseguibile-8c1b64393f) · `stories/0063-perimetri-alla-data-resolver-eseguibile.story.md` · stato review
- [Livelli territoriali: i due model che l'Action importava non esistevano](#0110-livelli-territoriali-i-model-che-mancavano-084ab882cd) · `stories/0110-livelli-territoriali-i-model-che-mancavano.story.md` · stato review
- [Una sola DTO di posizione: le due copie legacy di LocationDTO ritirate](#0112-una-sola-dto-di-posizione-963b70fbab) · `stories/0112-una-sola-dto-di-posizione.story.md` · stato review
- [La configurazione di Geo letta con il prefisso con cui e' registrata](#0400-config-letta-con-il-prefisso-giusto-65fcde49be) · `stories/0400-config-letta-con-il-prefisso-giusto.story.md` · stato review
- [Il test dei livelli territoriali usava una relazione che non c'e'](#0430-test-dei-livelli-territoriali-relazione-e-comando-e01fc8552b) · `stories/0430-test-dei-livelli-territoriali-relazione-e-comando.story.md` · stato review
- [Lo stesso file di perimetri passava o non passava a seconda dell'ordine delle righe](#0540-perimetri-accettati-o-rifiutati-secondo-l-ordine-delle-righe-649be68230) · `stories/0540-perimetri-accettati-o-rifiutati-secondo-l-ordine-delle-righe.story.md` · stato review
- [Due migrazioni creavano le stesse due tabelle territoriali](#0541-due-migrazioni-creavano-le-stesse-tabelle-territoriali-d71f60c219) · `stories/0541-due-migrazioni-creavano-le-stesse-tabelle-territoriali.story.md` · stato review
- [Un campo CAP che non conteneva un CAP assegnava comunque un comune](#0542-un-campo-cap-che-non-e-un-cap-assegnava-un-comune-56eb2fbc78) · `stories/0542-un-campo-cap-che-non-e-un-cap-assegnava-un-comune.story.md` · stato review
- [Territorio: ventidue caselle gia' vere, e tre dati esterni](#0762-territorio-ventidue-caselle-gia-vere-e-tre-dati-esterni-6ca582420f) · `stories/0762-territorio-ventidue-caselle-gia-vere-e-tre-dati-esterni.story.md` · stato review
- [3500 — Censimento delle tabelle territoriali legacy](#3500-censimento-tabelle-territoriali-legacy-83baa8ca2c) · `stories/3500-censimento-tabelle-territoriali-legacy.story.md` · stato review
- [#142 — Livelli ATO configurabili: fonte dichiarata su tutto il perimetro](#issue-142-fonte-perimetro-appartenenze-750c344902) · `stories/issue-142-fonte-perimetro-appartenenze.story.md` · stato review
- [Story — Sovrapposizioni territoriali: errore esplicito, mai scelta silenziosa](#issue-145-perimetri-sovrapposti-fail-closed-904b9fea4f) · `stories/issue-145-perimetri-sovrapposti-fail-closed.story.md` · stato implemented-local

<a id="0018-quality-gate-closure-3697431afa"></a>

## Story: Quality-gate closure — Modules/Geo (2026-09-04)

Fonte `stories/0018-quality-gate-closure.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "quality gate closure 2026 09 04.story"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-11-23
qmd: "quality gate closure 2026 09 04.story"
issues: []
discussions: []
date_originale_nome_file: 2026-09-04
~~~

</details>

#### BMAD phase
Build + Measure (standing order pillar 5 — chiusura gate qualità di modulo).

#### Contesto
PHPStan era già stato misurato a 0 errori su `Modules/Geo` in una sessione precedente della stessa
giornata (2026-09-04), con e senza path arg, dopo un refresh `ide-helper:generate/meta/models`. Questa
story copre il resto del gate: phpmd, phpinsights (verificato non disponibile), pest, coverage, git.

#### Coordinamento
- Letti `docs/dominio/chat/*.md` per note/collisioni su Geo prima di editare: nessun blocco attivo per oggi
  (le note esistenti — `geo-module-gitmodules-sync.md`, `module-ui-geo-dependency-removal.md`,
  `ui-geo-boundary-lock.md` — riguardano sync git pregressi e il confine architetturale Geo→UI, non
  in conflitto con questo task).
- Lock preso su `laravel/Modules/Geo` (`quality-gate-2026-09-04`, agente `agent-Geo`) prima di ogni
  edit, rilasciato a fine sessione.
- `Modules/Xot` risultava, durante questa sessione, con drift enorme non committato da una sessione
  concorrente (centinaia di file) — causa dei fallimenti pest documentati sotto. Non toccato.
- `Modules/Geo` stesso portava già drift di una sessione concorrente ("riduzione mixed", vedi
  `docs/coverage.md`) su 7 file mai toccati da questa sessione — non aggiunti a git, vedi sotto.

##### Follow-up docs markers 2026-11-23

- Sweep `Modules/Geo/docs/**/*.md`: **56** file con conflitti annidati ripuliti; grep `.md` → **0**.
- Dominio invariato: geocoding/mappe (AddressInput, Leaflet, driver `geo.driver`) — nessuna nuova architettura.
- Residuo atteso: script sotto `docs/integrazioni/git/**` e simili che *cercano* i marker (non conflitti commessi).

#### Cosa e' stato trovato
- `php -l` su 545 file `.php` del modulo: nessun errore di sintassi.
- PHPStan baseline (cache pulita, con path arg, memoria 4096M): **0 errori** confermato via
  `--error-format=json` (`totals.file_errors=0`), non solo l'exit code.
- PHPMD (`./tools/phpmd.sh Modules/Geo/app text ../docs/phpmd.ruleset.xml`): 303 righe di finding.
  Nessun crash, ruleset applicato correttamente con i 3 argomenti richiesti.
- PHPInsights: **non installato** in questo repo (`vendor/bin/phpinsights` assente, package Composer
  non trovato) — coerente con la memoria second-brain "Pest 5 e phpinsights non coesistono" (rimosso
  perché incompatibile con Pest 5 + plugin). Passo saltato, documentato, non simulato.
- Pest (`./vendor/bin/pest Modules/Geo/tests --no-coverage`): 476 failed / 3 risky / 40 passed su 519
  test. Isolando un singolo file di test in due run separati sono usciti **due errori diversi**
  entrambi originati in `Modules/Xot` (bootstrap del service provider condiviso, mai toccato da questa
  sessione) — prova che è un race di ambiente multi-agente concorrente, non un difetto deterministico
  del modulo Geo o di questa sessione.

#### Cosa e' stato fatto
Fix reali applicati (nessuna soppressione via `@phpstan-ignore` o annotazioni phpmd):

1. **Codice morto — 4 `UnusedLocalVariable` rimosse:**
   - `app/Actions/GoogleMaps/OptimizeRouteAction.php` — variabile tipata mai letta.
   - `app/Filament/Forms/Components/AddressesField.php` — variabile di loop mai usata,
     `foreach` riscritto su `array_keys()`.
   - `app/Models/Locality.php` — `$city` letta da `Get $get` e mai usata in `getOptions()`.
   - `app/Models/Policies/GeoBasePolicy.php` — `XotData::make()` mai usata in `before()`.

2. **Complessità — extract-method su `Models/Address.php`:**
   `getFormattedAddressAttribute()` (CC 21, NPath 2916, il metodo più complesso del modulo) diviso
   estraendo il blocco "località + provincia" in `getFormattedAddressLocalityParts()` privato.
   Nessun cambio di comportamento (stessa logica, stesso ordine di concatenazione). Risultato:
   CC 21→12, NPath 2916→240.

Lasciati e documentati in `docs/coverage.md` (motivazione per categoria, non per singolo finding):
`MissingImport` (80, FQCN sparsi), `CamelCase*` (66, nomi vincolati da payload JSON esterni
Google/Bing/Geocoding — rinominarli senza `#[MapInputName]` rischia di rompere il parsing),
`UnusedFormalParameter` (75, firme di contratto/interfaccia condivisa tra adapter provider geo),
`BooleanArgumentFlag` (20), restanti `CyclomaticComplexity`/`NPathComplexity` (18/11),
`ShortVariable`/`LongVariable` (21), `ExcessiveParameterList` (3), `ElseExpression` (2) — debito
pre-esistente non riconducibile a bug o codice morto, refactor più ampi richiederebbero test dedicati
oggi assenti.

#### Come e' stato verificato
- `php -l` su tutti i file toccati: nessun errore.
- `./vendor/bin/phpstan clear-result-cache` + `analyse Modules/Geo` dopo ogni edit (hook automatico) e
  di nuovo a fine sessione: **0 errori**, invariato rispetto alla baseline.
- `./tools/phpmd.sh Modules/Geo/app text ../docs/phpmd.ruleset.xml` ri-eseguito dopo i fix: 300 righe di
  finding (da 303); `UnusedLocalVariable` 4→0, `ElseExpression` invariato a 2 (non toccato, vedi sopra).
- Pest: risultati numerici reali riportati sopra e in `docs/coverage.md`, con causa isolata a
  `Modules/Xot` (non a questo diff) tramite confronto di due run indipendenti con errori diversi.

#### File toccati (committati da questa sessione)
- `app/Actions/GoogleMaps/OptimizeRouteAction.php`
- `app/Filament/Forms/Components/AddressesField.php`
- `app/Models/Address.php`
- `app/Models/Locality.php`
- `app/Models/Policies/GeoBasePolicy.php`
- `docs/coverage.md`
- `docs/stories/0018-quality-gate-closure.story.md` (questo file)

Non aggiunti (drift di sessioni concorrenti, non toccato da questa sessione): `app/Datas/RouteData.php`,
`app/Datas/Routing/RouteData.php`, `app/Filament/Forms/Components/AddressInput.php`,
`app/Filament/Forms/Components/Traits/HasCoordinatePicker.php`,
`app/Filament/Forms/Components/XotBaseCoordinateField.php`, `app/Models/Province.php`,
`app/Models/Region.php`.


<a id="0025-phpstan-cleanup-geo.dev-7c419b4026"></a>

## [DEV] PHPStan cleanup modulo Geo

Fonte `stories/0025-phpstan-cleanup-geo.dev.md` · stato done-with-open-decision

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "[DEV] PHPStan cleanup modulo Geo"
type: dev
module: Geo
status: done-with-open-decision
created: 2026-10-06
updated: 2026-10-06
tags: [phpstan, geo, constants, bmad]
related:
  - ./0025-phpstan-cleanup-geo.story.md
date_originale_nome_file: 2026-10-06
~~~

</details>

#### Technical Plan

1. Tipizzare tutte le costanti (`const string|int|array`), centralizzando i duplicati:
   - `Modules\Geo\Support\GeoApiEndpoints` (nuovo): `GOOGLE_{GEOCODING,DISTANCE_MATRIX,ELEVATION,DIRECTIONS,TIMEZONE}`,
     `NOMINATIM_{BASE,SEARCH,REVERSE,LOOKUP}`, `MAPBOX_PLACES`, `BING_LOCATIONS`.
   - `Modules\Geo\Support\GeoDataConfig` (nuovo): `JSON_PATH`, `CACHE_TTL`, `CACHE_KEY_{REGIONS,PROVINCES,CITIES,CAP}`.
   - Regole di validazione: `GeoDataValidationRules::RULES|MESSAGES` come unica fonte.
   - Le classi con costanti locali lette dai test via reflection (`GoogleMapsService`, `GoogleMapsAction`) le
     mantengono come alias tipizzato (`private const string GEOCODING_URL = GeoApiEndpoints::GOOGLE_GEOCODING;`).
2. `Cache::remember`: tipi corretti + metodi privati `loadProvinces()`/`loadCities()`, regioni via `mapWithKeys`.
3. Variabili/offset mai letti: verifica dell'intento (vedi Analysis della story).
4. Test: da stub a test con assert veri.

#### Files to Modify

App (49 file): `Actions/GoogleMapsAction`, `Actions/GoogleMaps/*` (10), `Actions/{Nominatim,Mapbox,Bing,BingMaps,
Here,LocationIQ,OpenCage,Photon,IPGeolocation,Elevation,TimeZone,Weather}/*` (16), `Actions/GeoData/*` (9),
`Actions/Math/IsPointInPolygonAction`, `Actions/GetCoordinatesAction`, `Actions/GetCoordinatesByAddressAction`,
`Adapters/GoogleMapsClient`, `Services/{GoogleMapsService,GeoDataService,GeoDataValidator,GeoService}`,
`Models/{Locality,ComuneJson,Policies/GeoBasePolicy}`, `Filament/Widgets/LocationMapWidget`,
`database/seeders/{GeoJsonDownloader,RegionSeeder}`.
Nuovi: `app/Support/GeoApiEndpoints.php`, `app/Support/GeoDataConfig.php`.
Test (10): `Unit/{GeocodingBusinessLogicTest,Models/AddressBusinessLogicTest,Actions/{GetCoordinatesActionTest,
GetBoundingBoxActionTest,GetAddressDataFromFullAddressActionTest,GoogleMapsActionTest,FormatCoordinatesActionTest,
Maps/BuildGeoMapWidgetPayloadActionTest},Filament/Forms/LatitudeLongitudeInputTest}`, `Feature/AddressIntegrationTest`.
Docs: `docs/services/geocoding.md`, `docs/json-database.md`, `docs/00-index.md`, `docs/stories/index.md` + questa coppia.

#### Implementation Steps

- [x] Letto contesto, chiamanti, doc (`json-database.md`, `services/geocoding.md`), storia git delle costanti
- [x] Creati `GeoApiEndpoints` e `GeoDataConfig`; alias tipizzati nelle classi che duplicavano gli URL
- [x] `GeoData/*`, `GeoDataService`, `GeoDataValidator`, `ValidateGeoDataIntegrityAction` sulle fonti uniche
- [x] Rimosse le `public const CACHE_KEY/CACHE_TTL` di `Get*Action` (nessun consumatore fuori da Geo; aggiornato
      `ClearGeoDataCacheAction`)
- [x] Corretti i tipi di ritorno regioni/citta' (mappa codice => nome) e le closure di `Cache::remember`
- [x] `OptimizeRouteAction`, `Locality`, `GeoBasePolicy`, `RegionSeeder`, `IsPointInPolygonAction`, `GeoService`
- [x] `GetCoordinatesAction`: JSON non valido -> `RuntimeException` (contratto del docblock)
- [x] Test: implementati assert mancanti, rimosse assegnazioni duplicate, `BuildGeoMapWidgetPayloadActionTest`
- [x] Doc aggiornati (owner esistenti) + indici

#### Testing

Pest NON eseguito: `phpunit.xml` forza sqlite `:memory:` ma `.env.testing` punta a MySQL (`techplanner_data_test`) con
`APP_ENV=local`; per la regola "dati DB sacri" nessun test e' stato avviato (i test Geo usano `DatabaseTransactions`).
Verifiche alternative: `php -l` su tutti i file toccati; smoke in PHP puro (`scratchpad/geo/smoke.php`): alias delle
costanti = valori attesi dai test di reflection, `RULES`/`MESSAGES` (10/23 voci), ray-casting punto dentro/fuori in
`Math\IsPointInPolygonAction` e `GeoService::is_in_polygon`, `Safe\json_decode` -> `JsonException` avvolta in
`RuntimeException`, valori numerici bounding box (equatore: ampiezza lat = lon; lat 89: ampiezza lon 1.03 > lat 0.018).

#### Verification

```bash
cd laravel
./vendor/bin/phpstan analyse Modules/Geo --memory-limit=-1 --no-progress
# 104 errori prima -> 0 errori di codice; restano 61 classConstant.nativeTypeNotSupported (php ^8.2, vedi sotto)
php -l <file>   # su tutti i file toccati
grep -rnE "GetCitiesAction::CACHE|GetRegionsAction::CACHE|GetProvincesAction::CACHE|GetCapAction::CACHE" Modules Themes   # nessun risultato
```

Decisione aperta: PHPStan deriva la versione minima da `laravel/composer.json` (`"php": "^8.2"`), quindi le costanti
tipizzate (8.3+) sono segnalate `classConstant.nativeTypeNotSupported` (61 in Geo), mentre quelle non tipizzate fanno
scendere `constantTypeCoverage` (rule attiva solo con analisi dei path completi `Modules/`, i `@var` non contano).
Le due regole sono inconciliabili con `^8.2`: serve `"php": "^8.3"` (o `config.platform.php`) nel `composer.json`
radice, fuori dallo scope Geo. Lo stesso problema e' stato rilevato dal gruppo Lang e in
`docs/bmad/incidenti/2026-10-06-const-to-enum-initiative.md`.

#### Suspicious / non toccato

- `Actions/Bing/GetAddressFromBingMapsAction` e `Actions/BingMaps/GetAddressFromBingMapsAction`: duplicati.
- `Actions/Math/IsPointInPolygonAction`, `Actions/Polygon/IsPointInPolygonAction` e `GeoService::is_in_polygon`:
  stesso algoritmo in 3 posti (Polygon\ dichiara di sostituire gli altri). Corretti sul posto, non unificati.
- `Actions/GeoData/*`, `GeoDataService`, `LoadGeoHierarchyAction`: nessun chiamante e il loro file sorgente
  (`comuni.json` = lista piatta, non `{regions: [...]}`) non e' compatibile: con i dati attuali lanciano
  "Il file JSON dei comuni non e' valido".
- Letterali Nominatim ancora inline in `Forms/Components/CoordinatePicker`, `Filament/Forms/Components/Support/
  CoordinatePickerHelpers`, `Traits/HasCoordinatePicker` (non segnalati; candidati a `GeoApiEndpoints`).
- Endpoint Bing in chiaro (`http://dev.virtualearth.net`).

#### Lessons Learned

- **`nativeTypeNotSupported` vs `constantTypeCoverage`**: con `require.php ^8.2` le due regole si escludono; una
  tipizzazione delle costanti e' completa solo se `composer.json` dichiara `^8.3`. Prima di tipizzare centinaia di
  costanti controllare la versione minima vista da PHPStan.
- **`constantTypeCoverage` non e' visibile su un path parziale** (`areFullPathsAnalysed`): `analyse Modules/Geo` non
  mostra mai quegli errori, vanno verificati con `analyse Modules`. I `@var string` sopra le costanti non contano.
- **Un `@return`/`@var` sbagliato e' la causa**, non il sintomo: l'errore su `Cache::remember` nasceva da
  `Collection<int, array{...}>` dichiarato su una mappa `codice => nome`. Correggere il tipo vero + estrarre la
  closure in un metodo con `@return` preciso, non aggiungere cast.
- **Errori di docblock su classi anonime possono essere cache stale** (`ftm-<file>`): lo stesso contenuto copiato in
  un file con altro nome ha 0 errori. Il test e' stato comunque riscritto con proprieta' esplicita (neutro).
- **Un test che istanzia e non asserta e' un test mancante**: la variabile "mai letta" indicava l'assert dimenticato
  (`$patient['type']` mai usato -> `model_type` hardcoded), non codice da cancellare.


<a id="0025-phpstan-cleanup-geo-3816103802"></a>

## [STORY] PHPStan cleanup modulo Geo

Fonte `stories/0025-phpstan-cleanup-geo.story.md` · stato in-progress

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "[STORY] PHPStan cleanup modulo Geo (costanti tipizzate e centralizzate, cache generics, test senza assert)"
type: story
module: Geo
status: in-progress
priority: medium
created: 2026-10-06
updated: 2026-12-23
tags: [phpstan, geo, constants, typeCoverage, cache, tests, bmad]
related:
  - ./0025-phpstan-cleanup-geo.dev.md
date_originale_nome_file: 2026-10-06
qmd: "Geo PHPStan contratti catalogo comuni marker esportazione e test"
issues:
  - "https://github.com/laraxot/base_predict_fila5/issues/255"
discussions:
  - "https://github.com/laraxot/base_predict_fila5/discussions/222"
~~~

</details>

#### Verifica in corso per la [story trasversale](../../../../Predict/docs/stories/phpstan-modules-remediation.story.md)

Il catalogo dei comuni legge `geo.config.comuni_json_path`. La cache distingue le sorgenti. I formati di esportazione sono un insieme chiuso in `MapExportFormatEnum`. Le statistiche derivano dai marker disponibili. La sorgente dei marker resta da completare e il test copre soltanto il caso vuoto.

29 test Pest superati su 29 selezionati, 65 asserzioni. Le suite sono `MapActionsTest`, `LocationDTOTest`, `TerritorialCsvTest` e `GetAddressFromBingMapsActionTest`.

Le prove sono state ripetute dopo la fusione di Xot in bwrap, con filesystem del progetto in sola lettura, rete isolata, SQLite temporaneo e connessioni Orbit in memoria. Ripetere PHPStan sul codice integrato prima della chiusura. La verifica browser e la revisione indipendente sono ancora aperte.

#### Analisi precedente

#### User Request

«sistema tutte le segnalazioni di phpstan [...] concentrati sullo scopo/funzionalita', non sull'errore; aumenta la qualita'
del codice; usa enum al posto delle costanti».

Gruppo Geo: 104 errori in 56 file (lista: `typeCoverage.constantTypeCoverage` x ~80, `argument.type`/`return.type` su
`Cache::remember`, variabili mai lette, offset/array mai letti nei test, 1 `missingType.generics` in un test).
Verifica: `./vendor/bin/phpstan analyse Modules/Geo --memory-limit=-1 --no-progress` (da `laravel/`).

#### Analysis

Scopo del codice toccato, non solo l'errore:

- **Costanti di configurazione (URL provider, TTL, chiavi cache, percorso JSON, regole di validazione).** Non sono
  insiemi di stati: restano costanti (non enum) ma tipizzate (`private const string ...`, PHP >= 8.3). Erano pero'
  duplicate: lo stesso URL Google/Nominatim/Mapbox/Bing in 2-10 classi, stesse chiavi cache/TTL/percorso JSON in 6-7
  classi, le stesse regole di validazione in 3 classi. Centralizzate in `Support/GeoApiEndpoints` e
  `Support/GeoDataConfig`; le regole nel gia' esistente `GeoDataValidationRules`.
  Nessun enum introdotto: nel modulo non ci sono costanti che rappresentino stati/tipi (verificato con grep; gli enum
  esistenti `AddressTypeEnum`/`AddressItemEnum` sono gia' in uso).
- **`Cache::remember` + `Collection` (argument.type/return.type).** Il problema non era il cache layer ma i tipi
  dichiarati: `pluck('name', 'code')` produce una mappa codice => nome (`Collection<string, string>`), mentre
  `@return` e `@var` dicevano `Collection<int, array{name, code}>`. Corretti i `@return` e spostata la logica delle
  closure in metodi privati con `@return` preciso (la closure con tipo nativo `Collection` e' letta come
  `Collection<int|string, mixed>` e, per l'invarianza della chiave, rifiuta ritorni piu' specifici).
- **Variabili mai lette.** Verificato l'intento caso per caso: `$typedWaypoints` (ri-annotazione inutile, `RouteData`
  riceve gia' `$waypoints`), `$city` in `Locality::getOptions` (la select localita' e' il campo che si sta
  popolando: filtrarla per se' stessa non ha senso; in `getPostalCodeOptions` `$city` e' invece usato), `$xotData` in
  `GeoBasePolicy` (le altre `*BasePolicy` non lo hanno), `$index` in `RegionSeeder`, `$i/$j` in
  `IsPointInPolygonAction`/`GeoService::is_in_polygon` (inizializzazione ridondante del ciclo `for`; `$c` ora `bool`).
- **Test senza assert.** Molti test erano stub vuoti con solo l'istanziazione: implementato cio' che il nome promette
  (bounding box a equatore/poli, formato non supportato, JSON non valido, relazioni polimorfiche, contratto dei
  getter Comune, centro/zoom del campo mappa, metodi pubblici di `GoogleMapsAction`, riuso di `address`/`result` nella
  cache entry, `model_type` derivato dal paziente).
- **Comportamento corretto, non solo tipi.** `GetCoordinatesAction` documentava `@throws \RuntimeException` anche
  per risposta non valida, ma un body non-JSON faceva uscire `Safe\Exceptions\JsonException`: ora e' avvolta in
  `RuntimeException` (i chiamanti `UpdateCoordinatesAction`/`TechPlanner` gestiscono `RuntimeException`).

#### Acceptance Criteria

- [x] Tutte le costanti di classe dei file segnalati hanno tipo nativo
- [x] URL/chiavi/TTL/percorso JSON/regole duplicati centralizzati (un solo letterale)
- [x] Nessun consumatore fuori da Geo delle costanti rimosse (`grep` su `Modules` e `Themes`)
- [x] `Cache::remember`: tipi dichiarati coerenti con i dati reali, nessun `@phpstan-ignore`/cast
- [x] Variabili/offset mai letti risolti verificando l'intento; test stub resi test veri
- [x] `php -l` su tutti i file toccati; `phpstan analyse Modules/Geo`: 0 errori di codice
- [ ] Decisione su `composer.json` `php: ^8.2` (61 `classConstant.nativeTypeNotSupported` residui, vedi dev)

#### GitHub (tracciamento)

- Issue: TODO (gh non installato su questa macchina)
- Discussion: TODO


<a id="0029-dcp-127-mappa-centratura-senza-https-b0b3cc2512"></a>

## DCP-127: centratura della mappa senza HTTPS

Fonte `stories/0029-dcp-127-mappa-centratura-senza-https.story.md` · stato done-with-open-points

<details><summary>Metadati della fonte</summary>

~~~yaml
id: dcp-127
title: "DCP-127: mappa del picker centrata sull'utente anche senza HTTPS (GPS, poi zona, mai coordinate fisse)"
type: story
epic: dc-parity-v2
status: done-with-open-points
priority: P0
owner: module:Geo
created: 2026-10-13
updated: 2026-10-13
tags: [geo, coordinate-picker, geolocalizzazione, http, gdpr, wizard, guardia-clic]
related:
  - Modules/Geo/docs/stories/0030-dcp-93-geo-namespace-blade-e-mappa-sola-lettura-follow-up.story.md
  - Modules/Fixcity/docs/stories/2026-10-13-dcp-146-wizard-passo-dati-mappa-sempre-funzionante.story.md
  - Themes/Sixteen/docs/bmad/geo-dynamic-user-location.md
  - Themes/Sixteen/docs/bmad/decisions/decision-user-location.md
qmd: "dcp-127 geo coordinate picker centratura posizione utente gps http https fuso orario default_view guardia clic zoom sonda playwright"
date_originale_nome_file: 2026-10-13
~~~

</details>

#### Richiesta (utente, 2026-10-13)
Nel wizard `/it/tickets/create?step=form.dati-di-segnalazione::data::wizard-step` le coordinate fisse (`CoordinatePicker::make('location')->center(43.7696, 11.2558)`) vanno contro lo scopo: se il record ha le coordinate si leggono, se sono null la mappa si centra sulla posizione dell'utente (browser). Chi segnala puo' essere ovunque nel mondo. Niente testo «Apri questa pagina in HTTPS per usare la posizione.»; «la mappa deve funzionare sempre», anche senza HTTPS.

#### Fase BMAD
Dev (implementazione) e Verify (Playwright reale). Analysis gia' fatta dal coordinatore. Chiusura: second brain.

#### Misura di partenza (coordinatore, `http://192.168.1.40:8000`, `isSecureContext=false`)
Mappa sul mondo (centro 19.97/0.00, zoom 3), `Latitudine: --`; un clic al centro piazzava il punto in Mali; testo HTTPS ancora in `dc-place-autocomplete.blade.php`.

#### Conflitto di assegnazione e come si e' risolto (21:20 - 21:35 UTC)
La stessa richiesta e' arrivata a due insiemi di agenti: DCP-146 (claim W2-GEO) e DCP-127/128 lanciati dal coordinatore DCP-129, sugli stessi file del Geo. W2-GEO aveva gia' scritto `map/approximate-location.js` e `map/timezone-centers.js` (fuso orario), poi `map/default-view.js` e `geo.config.map.default_view`. Ho scritto per tre quarti d'ora un livello IP (`map/ip-location.js`, endpoint configurabile, nota «posizione approssimativa»), provato con Playwright (c: centro Berlino da endpoint finto, zoom 12, nessun marker; 23/23 controlli). **Alle 21:35 il coordinatore ha deciso (log di DCP-146): IP tramite terzi ABBANDONATO** (GDPR art. 6 e 44, DCP-137); DCP-127 fa solo guardia clic, `dc-place-autocomplete`, pulizia `console.log`, test. Ho quindi RIMOSSO tutto il ramo IP (file, config `approximate_location`, attributo `approximate-location-url`, getter PHP, chiave lingua `approximate_note`, test node) e tolto anche il mio `geo.config.map.center`, ridondante con `default_view`. Una verifica `rg` sul Geo non trova piu' `ip-location|approximate_note|getApproximateLocationUrl|geojs`; il bundle del tema non contiene `geojs`. L'IP resta una possibile estensione futura solo con informativa (DCP-130) e spenta di default.

#### Catena finale (stesso componente: wizard, riepilogo read-only, back office)
1. Punto salvato nello stato/record: centro e marker li', zoom del campo.
2. `->center()` esplicito del campo (TicketForm non lo passa piu').
3. GPS se `geolocateWhenEmpty` e contesto sicuro: centro + marker + stato; permesso negato o errore: ricade sulla zona, nessun servizio esterno.
4. Fuso orario del browser (zoom 6, W2-GEO, tabella generata `timezone-centers.js`).
5. `geo.config.map.default_view` (W2-GEO; env `GEO_MAP_DEFAULT_*`), poi il mondo.
6. Guardia clic (mia): sotto zoom 10, senza punto scelto, un clic centra e avvicina di 4 livelli (tetto 10) e NON scrive lo stato; da zoom 10 il clic piazza il punto. Un punto scelto cancella l'invito/nota di posizione.
7. «Usa la tua posizione» (link di `dc-place-autocomplete` e pulsante mappa): stessa funzione `requestGeolocation()` del picker, ora una Promise: GPS se disponibile, altrimenti zona + invito neutro `location_unavailable` (W2-GEO) in `role=status`; negato = nessun messaggio di permesso. Il link non ha piu' codice proprio (prima duplicava la logica e nominava HTTPS).

#### Cosa ho cambiato (mio)
| File | Modifica |
|---|---|
| `Modules/Geo/resources/js/components/map/events.js` | `PICK_MIN_ZOOM=10`, guardia clic, `auto: true` all'avvio automatico, `_locationError` azzerato quando si sceglie un punto |
| `.../map/controls/geolocation.js` | `requestGeolocation()` restituisce una Promise; senza `isSecureContext` o API non chiama il GPS e ricade sulla zona; opzione `auto` |
| `.../coordinate-picker-lit.js` | `_requestGeolocation()` restituisce la Promise; tolto `console.log` di debug |
| `Modules/Geo/resources/views/filament/forms/components/{map,geopoint}-picker.blade.php` | `geolocate-when-empty="false"` (su un attributo booleano Lit vale TRUE) sostituito da presenza/assenza dell'attributo, come nel blade del CoordinatePicker. Effetto: i picker di back office che non chiamano `->geolocateWhenEmpty()` smettono di localizzare da soli |
| `Modules/Fixcity/resources/views/filament/forms/components/dc-place-autocomplete.blade.php` | `locate()` delega a `picker._requestGeolocation()`; rimossi `insecure`, `isSecureContext`, helper `$line`, messaggi denied/timeout/unsupported/unavailable; resta lo stato `locating` |
| `Modules/Fixcity/tests/Unit/DcFieldViewsTest.php` | il test sul link asserisce la delega, niente `isSecureContext`/`getCurrentPosition`/chiavi errore, niente «HTTPS» nel testo |
| `Modules/Geo/tests/Unit/Filament/Forms/Components/CoordinatePickerLocationChainTest.php` | 5 test di contratto (nessuna coordinata fissa, nessun servizio IP, nessun `console.log`, nessun testo HTTPS, boolean `geolocate-when-empty`, ordine contesto/GPS, guardia clic) |
| `bashscripts/tools/visual/geo-picker-centering-probe.mjs` | sonda Playwright riusabile, 7 scenari, 39 controlli |
La chiave `fixcity::ticket_form.fields.location.geolocation_insecure` NON esisteva nei file lingua (il blade leggeva con ripiego): nessun file lingua da correggere. `TicketForm.php` non toccato.

#### Prove (2026-10-13, tutte misurate)
Sonda: `node bashscripts/tools/visual/geo-picker-centering-probe.mjs --state <storageState.json>` (LAN `http://192.168.1.40:8000` non sicura; `http://127.0.0.1:8000` sicura; tile e Nominatim finti, nessun ticket creato nel DB). Output: **39/39 controlli ok, exit 0**.
| Scenario | Esito misurato |
|---|---|
| a) picker con punto nello stato (44.4949, 11.3426) | centro [44.4949, 11.3425], zoom 13, marker; 0 richieste a servizi IP; 0 chiamate GPS del picker |
| b) 127.0.0.1, GPS concesso (45.4642, 9.19) | centro [45.4642, 9.19], zoom 14, marker, stato lat 45.4642 / lng 9.19, 0 richieste IP |
| c) LAN, fuso Pacific/Auckland | zoom 6, centro [-36.862, 174.7705] (zona del fuso, non Roma), nessun marker, stato vuoto, 0 testi con HTTPS (`innerText` e nodi di testo, anche shadow DOM), 0 richieste IP |
| d) LAN, fuso UTC (sconosciuto) | vista `default-view` configurata [42.5, 12.5] zoom 6; clic: z6 > z10 (solo zoom, nessun punto) > z13 con marker e stato valorizzato |
| d2) LAN, fuso Europe/Rome | zoom 6 centro [41.9023, 12.4805]; clic: z10 senza punto, poi punto |
| e) 127.0.0.1, GPS negato | `getCurrentPosition` -> errore 1; 0 richieste IP; nessun punto; nessun messaggio di permesso/HTTPS |
| f) wizard fino al Riepilogo (LAN) | punto scelto con 3 clic; Riepilogo: mappa read-only sul punto (zoom 16, marker), un clic non scrive lo stato, marker non trascinabile; 0 errori in console |
| g) link «Usa la tua posizione» | LAN: torna alla zona dopo lo spostamento, invito `role=status`, 0 punti; sicura+GPS: marker e stato [41.3874, 2.1686], indirizzo nel campo; GPS negato: nessun messaggio |
Altre prove:
- Back office (`/fixcity/admin/tickets/create` e `/10/edit`, bundle Geo rifatto con `vite build` del modulo, output `public_html/assets/geo`; prima serviva un bundle vecchio: mondo zoom 3): create = vista `default`/`timezone` zoom 6, 0 errori, 0 richieste IP; edit del ticket 10 = centro sul record [-63.255, 150.286], zoom 13, marker, `lat -63.254845`.
- Pest: `CoordinatePickerLocationChainTest` 5/5; con i file PRE-modifica rimessi al loro posto 4/5 rossi (prova che fallisce senza la correzione); `DcFieldViewsTest` 49/49, e con il blade vecchio il test del link e' ROSSO. Insieme a `Modules/Geo/tests/Unit/Filament/Forms/Components`: 96 passati, 1 rosso preesistente (`CoordinatePicker is not dehydrated by default`, elencato in DCP-93).
- PHPStan (`./vendor/bin/phpstan analyse <file>`, config unica): 0 errori su `HasCoordinatePicker.php`, `config/config.php`, i due file di test.
- Sentinelle dopo `vite build` + `view:clear`: `/it` 200, `/it/tickets` 200, `/it/tests/homepage` 200, `/it/tickets/confirmation` 200, `/it/tests/permessi-area-personale` 200, `/it/tickets/create` 302.
- `node --test Modules/Geo/tests/js/` (di W2-GEO): 3/3.

#### Difetti e punti aperti (per il coordinatore)
1. **`default_view` ha un valore di default (Italia 42.5/12.5 zoom 6) in `config/config.php` e `FALLBACK_VIEW` in `default-view.js`**: la decisione delle 21:35 diceva «solo se impostata esplicitamente», altrimenti il mondo con la guardia clic. Oggi il mondo non compare piu' mai (misurato: UTC -> Italia). E' di W2-GEO, non l'ho toccato.
2. **`timezone-centers.js` contiene ~550 coordinate di riferimento, tra cui Roma** (chiave `Europe/Rome`): e' dato guidato dal fuso del browser, non un default, ma un `grep` letterale per Roma lo trova; i miei test controllano i file del picker, non quella tabella.
3. L'invito neutro «Clicca sulla mappa per indicare la posizione» compare anche a zoom 6, dove il primo clic avvicina soltanto: non e' un errore, ma il testo promette piu' di quello che fa. Non l'ho cambiato (testo di W2-GEO).
4. **Config cache**: `bootstrap/cache/config.php` (12:42) nascondeva le chiavi nuove; ho lanciato `php artisan config:cache`. Il file `config/config.php` di un modulo si carica come `geo.config.*`, NON `geo.*`: il codice esistente `config('geo.driver')`, `config('geo.cache.enabled')`, `config('geo.markers...')` legge chiavi che non esistono (non corretto qui).
5. Back office: il bundle Geo era di ore prima (20:00) e non rifletteva il codice; e' stato ricostruito con `../../node_modules/.bin/vite build` nel modulo (con il lock di build). Chi ricostruisce il Geo dopo di me ottiene lo stesso risultato; nessuna `npm run copy`.
6. Non ho verificato: GPS reale su dispositivo, HTTPS vero (127.0.0.1 e' sicuro per specifica; la posizione e' simulata da Playwright), tile e Nominatim reali (finti nella sonda), il comportamento su telefono (touch/pan), `de`/`es` della nota di posizione sul DOM (le chiavi `location_unavailable`/`no_position` sono di W2-GEO; ho misurato solo `it`).

#### Coordinamento
Claim e proposte nel log di DCP-146 (`Modules/Fixcity/docs/stories/2026-10-13-dcp-146-wizard-passo-dati-mappa-sempre-funzionante.story.md`); decisione di DCP-129 recepita. Documenti collegati: `Themes/Sixteen/docs/bmad/geo-dynamic-user-location.md` e `.../decisions/decision-user-location.md` (corretti dove la misura li smentiva), `Modules/Geo/docs/map-vista-di-default-e-posizione-non-disponibile.md` (W2-GEO).


<a id="0033-geo-test-suite-green-c62ec4d0f5"></a>

## Geo: suite Pest verde

Fonte `stories/0033-geo-test-suite-green.story.md` · stato review

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Geo: suite Pest verde (77 failure della CI del 2026-11-10)"
type: story
bmad: true
status: review
created: 2026-11-10
owner: module:Geo
scope: module:Geo
tags: [geo, pest, ci, test, google-maps, sushi, comune, address, filament]
related:
  - Modules/Geo/docs/stories/0006-retire-geo-test-livewire.story.md
qmd: "geo pest suite verde ci failure google maps travel time comune sushi addressable mapbox livewire test retired"
~~~

</details>

#### Contesto

L'ultima CI della suite Geo (MariaDB, PHP 8.4) chiudeva con
`Tests: 77 failed, 6 risky, 9 todos, 2 skipped, 594 passed`.
Ogni failure e' stato ricondotto a una causa; per ogni causa si e' deciso se sbagliava il codice
(fix in `app/`) o se il test era vecchio rispetto a un comportamento voluto (fix del test).
Locale: niente PHP 8.4 ne' `vendor/`, quindi i fix sono verificati con `php -l` e vanno confermati dalla CI.

#### Acceptance Criteria

1. [ ] La CI della suite Geo chiude senza failure (i 7 test di `GeoApiTest` risultano skipped).
2. [x] Nessun file di test cancellato; skip solo per una funzione mai esistita (API REST `/api/geo/*`).
3. [x] Bug reali corretti nel codice dell'app, non mascherati nei test.
4. [x] Nessuna modifica fuori da `laravel/Modules/Geo/`.

#### Cause, file, fix

| # | Causa | File | Fix | Test (n.) |
|---|-------|------|-----|-----------|
| 1 | Messaggi d'eccezione: i test confrontavano con `assertSame` un prefisso del messaggio (prima `toThrow()` faceva un controllo di sottostringa) | `tests/Unit/Actions/Bing/GetAddressFromBingMapsActionTest.php`, `GoogleMaps/CalculateDistanceMatrixActionTest.php`, `GetAddressByLatLngFromGoogleMapsActionTest.php`, `GetGeocodingDataActionTest.php`, `OptimizeRouteActionTest.php`, `Elevation/FetchOpenElevationActionTest.php` | Test: messaggio esatto attuale (o `assertStringStartsWith` dove contiene il testo dell'errore Guzzle) | 4 + 3 + 2 + 1 + 2 + 1 = 13 |
| 2 | Bug: `GoogleMapsApiException::requestFailed((string) $status)` dava come messaggio solo `"403"`/`"500"` | `app/Actions/GoogleMaps/CalculateDistanceMatrixAction.php`, `GetAddressFromGoogleMapsAction.php` | Codice: `Richiesta a Google Maps fallita: HTTP <status>`; test allineati | 2 |
| 3 | Bug: la API key mancante lanciava `InvalidArgumentException` (Webmozart) mentre docblock e test dichiarano `RuntimeException` | `app/Actions/GoogleMaps/CalculateTravelTimeAction.php`, `GetAddressByLatLngFromGoogleMapsAction.php`, `GetCoordinatesFromGoogleMapsAction.php` | Codice: `RuntimeException('Google Maps API key not configured')`; Assert resta per lat/lng/indirizzo | 3 |
| 4 | Travel time: i test si aspettavano stati normalizzati (`INVALID_RESPONSE`, `NO_ROUTE`) ma il codice (e `TravelTimeData::fromGoogleResponse`) propaga lo stato Google; i fixture "validi" non avevano `status` nell'elemento, e il codice andava in `Undefined array key` | `app/Actions/GoogleMaps/CalculateTravelTimeAction.php`, `tests/.../CalculateTravelTimeActionTest.php` | Codice: `parseResponse()` difensivo (payload malformato -> `INVALID_RESPONSE`, niente warning); test: stati Google (`INVALID_REQUEST`, `ZERO_RESULTS`) e fixture con `status: OK` come l'API reale | 4 |
| 5 | Fixture Google Geocoding irrealistici (senza `status`, `formatted_address`, `types`): `GoogleMapResponseData`/`GoogleMapResultData` li richiedono | `tests/.../GetAddressFromGoogleMapsActionTest.php` | Test: payload con la forma reale dell'API | 3 |
| 6 | Guzzle `ServerException` non avvolta: l'IP lookup non dava `Failed to get IP location` sugli errori HTTP | `app/Actions/IPGeolocation/FetchIPLocationAction.php` | Codice: `GuzzleException` -> `RuntimeException('Failed to get IP location: ...')` (stesso schema di `FetchOpenElevationAction`) | 1 |
| 7 | Bug: Mapbox passava `province` ad `AddressData`, che non ha quella proprieta': la sigla della regione andava persa | `app/Actions/Mapbox/GetAddressFromMapboxAction.php` | Codice: sigla in `state` | 1 |
| 8 | Elevation: `assertCount(1, $mockHandler)` dopo che la risposta era stata consumata (coda = 0) | `tests/Unit/Actions/Elevation/FetchOpenElevationActionTest.php` | Test: verifica metodo, URL e payload JSON di `getLastRequest()` | 1 |
| 9 | Test non ermetico: `GetAddressDataFromFullAddressAction` chiamava Photon reale (Guzzle) e otteneva un risultato | `tests/Unit/Actions/GetAddressDataFromFullAddressActionTest.php` | Test: `Http::fake` 503 + `preventStrayRequests`, `Client` Guzzle con handler 503 nel container | 1 |
| 10 | Fixture senza il `code` della citta', obbligatorio in `GeoDataValidationRules` | `tests/Unit/Actions/GeoData/CheckGeoDataIntegrityActionTest.php` | Test: fixture completo | 1 |
| 11 | Bug: `Address::addressable()` era `morphTo('model')`, quindi relazione chiamata `model` (eager loading di `addressable` registrato col nome sbagliato) | `app/Models/Address.php` | Codice: `morphTo('addressable', 'model_type', 'model_id')` | 2 |
| 12 | Bug: `Address::getRegione()/getProvincia()` usavano `json_extract` sui dati Sushi dei comuni, che contengono stringhe non JSON -> SQLite `malformed JSON` | `app/Models/Address.php` | Codice: filtro in PHP (`findComuneArea()`), ritorno `null` subito se il codice e' vuoto | 2 |
| 13 | `deleted_at` non e' fillable: `update(['deleted_at' => ...])` non faceva nulla | `tests/Unit/AddressModelTest.php` | Test: `delete()` + `trashed()` | 1 |
| 14 | `ComuneModelTest` scriveva in `database/content/comuni.json` (cartella assente in CI) ma il modello legge `resources/json/comuni.json`; i fixture usavano stringhe per `regione`/`provincia`/`cap`, che il modello casta ad `array` | `app/Models/Comune.php`, `config/config.php`, `tests/Unit/Models/ComuneModelTest.php` | Codice: `geo.comuni_json_path` (default null = file del modulo); test: fixture temporaneo in `storage/framework/testing`, `Model::clearBootedModels()` per ricaricare Sushi, dati nel formato `{codice, nome}` | 16 |
| 15 | Data magic factory di laravel-data: `from(array)` passa per `fromArray`/`fromGoogleResponse`/`fromGoogleMaps`/`fromPhotonFeature`; i test passavano array incompleti | `tests/Unit/Datas/DatasTest.php`, `MapDatasTest.php`, `PhotonDatasTest.php` | Test: payload richiesti (lat/lng, payload Google, `countryCode`, `scaledSize`, feature GeoJSON) | 4 + 2 + 1 = 7 |
| 16 | `CoordinatePicker` e' dehydrated di proposito (salva le coordinate, vedi nota in `HasCoordinatePicker`) | `tests/Unit/Filament/Forms/Components/CoordinatePickerTest.php` | Test: atteso `isDehydrated() === true` | 1 |
| 17 | `MapPickerTest` asseriva due valori diversi per lo stesso getter (`latitude` e `data.latitude`) | `tests/Unit/Filament/MapPickerTest.php` | Test: le colonne sono nomi di attributo, senza prefisso statePath | 1 |
| 18 | Bug: `GeoMapWidget` non dichiarava `$view`; la risoluzione per classe non trova la vista e ripiega su `xot::filament.widgets.base` (widget senza mappa) | `app/Filament/Widgets/GeoMapWidget.php` | Codice: `$view = 'geo::filament.widgets.geo-map-widget'` | 2 |
| 19 | Test widget senza applicazione (`XotBaseWidget::__construct` usa il container) e con dataset atteso vuoto | `tests/Unit/Filament/GeoMapWidgetTest.php` | Test: `uses(LightTestCase::class)`; dataset reale di 6 feature | 3 |
| 20 | Il titolo "farmshops.eu Replica" e' passato in `lang/*/geo_map_widget.php`; il JS e' nel bundle, non inline | `tests/Feature/Filament/GeoMapWidgetTest.php` | Test: chiave di traduzione, nessun `<script>`, titolo verificato nel file lang | 1 |
| 21 | Livewire `Test` ritirato dalla story 12.1 e riapparso col mirror (`14c648dc5d`) | `app/Http/Livewire/Test.php`, `Test.test`, `test.test`, `resources/views/livewire/test.blade.php` (rimossi), `app/Http/Livewire/_components.json` | Codice: ritiro riapplicato, cache componenti con la sola `form-search-address-categories` | 1 |
| 22 | Aritmetica dei test di dominio: precisione 7 decimali contro limite 6, punteggio pesato 140/100 | `tests/Unit/GeocodingBusinessLogicTest.php` | Test: arrotondamento alla precisione salvata; pesi 80 (obbligatori) + 20 (opzionali) | 2 |
| 23 | `GeoApiTest` descrive un'API REST `/api/geo/*` mai implementata (`routes/api.php` vuoto, nessun controller, `git log -S"geo/geocode"` vuoto) | `tests/Feature/GeoApiTest.php` | Test: skip motivato nel `beforeEach` | 7 (skipped) |

Totale: 70 test corretti + 7 skipped = 77.

#### Punti aperti

- I 6 test `risky` non sono stati toccati.
- `resources/json/comuni.json` (4 righe) salva `regione`/`provincia`/`cap` come stringhe, mentre `Comune` li casta ad `array` e `Address` si aspetta `{codice, nome}`: con quei dati `$comune->regione` vale `null`. Va deciso il formato canonico (story dedicata).
- Le factory di `Comune` (`createComune()` in `tests/Pest.php` e i test root che usano `Comune::factory()`) scrivono nel JSON versionato del modulo. Possono usare `geo.comuni_json_path` per isolarsi.
- Fuori Geo (non toccato): `tests/Unit/Modules/Geo/**` alla radice descrive API diverse da quelle reali (es. `CalculateTravelTimeAction::execute('Milano', 'Roma')` con `Http::fake`, `Comune::province_code`).

#### Dev Agent Record

- Verifica locale: `php -l` su ogni file PHP toccato (PHP 8.3, senza vendor). Da confermare con la CI.
- Nessun comando git che modifica lo stato.


<a id="0037-phpstan-ignore-removal-45e71ad798"></a>

## [STORY] Geo: rimozione delle annotazioni @phpstan-ignore

Fonte `stories/0037-phpstan-ignore-removal.story.md` · stato done-with-open-decision

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "[STORY] Geo: rimozione delle annotazioni @phpstan-ignore"
type: story
module: Geo
status: done-with-open-decision
priority: medium
created: 2026-11-17
updated: 2026-11-17
tags: [phpstan, geo, phpstan-ignore, traits, bmad]
related:
  - ./0025-phpstan-cleanup-geo.story.md
  - ./0002-geo-phpstan-fix.story.md
~~~

</details>

Fase BMAD: Dev (con analisi) + verifica. Regola dell'utente: mai `@phpstan-ignore`, mai baseline, `mixed` solo come ultima spiaggia.

#### Analisi (scopo, chi usa, causa)

Metodo: per ogni annotazione tolta, PHPStan su `Modules/Geo` con tutte le annotazioni rimosse e nessuna correzione ancora applicata, per
vedere cosa nascondevano davvero. Risultato: 11 segnalazioni, tutte in 2 file; le altre annotazioni non nascondevano nulla.

| File | Annotazioni | Cosa nascondevano | Esito |
|------|-------------|-------------------|-------|
| `app/Traits/HasAddresses.php` | 6 x `return.type` | Niente: nessuna segnalazione senza annotazione | Tolte |
| `app/Models/Traits/SushiToJsons.php` | `trait.unused` | Niente: il trait e' usato da una fixture di test | Tolta |
| `app/Models/Traits/GeographicalScopes.php` | `trait.unused` + 4 x `next-line` | `trait.unused`: niente. `missingType.generics` (x2 metodi, parametro e ritorno) e `argument.type` su `new Expression($sql)` (SQL non letterale: floats interpolati nel testo) | Causa corretta |
| `tests/Support/EnsuresGeoDatabaseSchema.php` e `tests/support/...` | `next-line` | `trait.unused` reale: il trait non e' usato da nessuno | **Lasciate** (decisione aperta) |

##### GeographicalScopes: cosa e' stato corretto

Scopo: `withDistance` aggiunge la colonna `distance` (Haversine, km), `orderByDistance` ordina per quella formula. Nessun chiamante in codice
(`grep` su `Modules` e `Themes`): `getDistanceExpression()` era usato solo dal trait stesso; le altre occorrenze sono documenti.

- `@param Builder<static>` / `@return Builder<static>` sui due scope (stessa forma di `GeoTrait`).
- SQL con segnaposto e binding (`selectRaw`/`orderByRaw`) invece di latitudine e longitudine interpolate nel testo SQL: l'SQL grezzo del progetto
  deve essere `literal-string`. Stessa regola di `GeoTrait::scopeWithDistance` e `Address::scopeNearby` (`*` solo se la query non ha gia' colonne,
  perche' `*, expr` dopo altre colonne e' un syntax error su MariaDB).
- Rimosso `getDistanceExpression()` (pubblico, zero chiamanti): restituiva un `Expression` costruito con interpolazione e non puo' essere
  `literal-string`. Sostituito dal metodo protetto `distanceSql()`.
- Differenza di comportamento: prima `select('*', expr)` sostituiva le colonne gia' scelte; ora `selectRaw` le mantiene e aggiunge `distance`
  (comportamento canonico di `GeoTrait`). Il trait non ha utilizzatori applicativi.
- Test: `tests/Unit/Traits/GeographicalScopesTest.php` con fixture `tests/Fixtures/Traits/GeographicalScopesTestModel.php` (SQL e binding).

#### Decisioni aperte per l'utente (nessun file cancellato o spostato)

1. **Doppioni gia' decisi come morti e tornati.** `HasAddresses` (plurale, `app/Traits`), `SushiToJsons` (Geo) e `GeographicalScopes` erano stati
   eliminati dal `decision-log.md` (2026-10-08: "doppione: Cms usa quello di Tenant", "non usato") e dal commento di `TraitsTest.php`
   ("HasAddresses ... duplicato dead di HasAddress"); sono ricomparsi con i merge da `laraxot/dev`. Evidenze:
   - `SushiToJsons` Geo: nessun utilizzatore in `app/`; solo fixture di test. Il trait di Tenant (`Modules\Tenant\Models\Traits\SushiToJsons`) e'
     quello usato da Cms (`Section`, `Menu`, `Page`, `PageContent`, `Attachment`); quello di Geo legge `base_path('database/content/comuni.json')`
     (non tenant-aware) e ridefinisce `create`/`update`/`delete` dell'Eloquent.
   - `HasAddresses`: usato solo da fixture di test; il trait canonico e' `HasAddress` (singolare, `Models/Traits`).
   - `GeographicalScopes`: duplica `GeoTrait::scopeWithDistance` (che contiene il fix MariaDB).
   Decisione che serve: cancellarli (come gia' deciso) o tenerli. Non cancellati qui (regola assoluta).
2. **Fixture `*PhpstanProbe*`** (`tests/Fixtures/Traits/*PhpstanProbe.php`, `GeoPhpstanTraitProbes.php`): sono le uniche a "usare" `HasAddresses` e
   `SushiToJsons`. Sono i probe vietati dalla regola `no-phpstan-probe-models` (e rimossi due volte dal decision-log). Se si cancellano, `HasAddresses` e
   `SushiToJsons` tornano a dare `trait.unused` (tolte le annotazioni, restano due errori in `Modules/Geo`): va deciso insieme al punto 1.
3. **`EnsuresGeoDatabaseSchema` esiste due volte** con lo stesso namespace `Modules\Geo\Tests\Support` in `tests/Support/` (maiuscola, quella caricata da
   PSR-4) e `tests/support/` (minuscola, mai caricata). Differenza: la copia minuscola ha 7 righe di commento ripetute
   ("claude-audit documentation ratio"). Nessuno usa il trait ne' chiama `ensureGeoSchema()`. L'annotazione resta su entrambe: la causa
   (trait mai usato) si risolve solo cancellando una o entrambe le copie, oppure usandolo da `tests/TestCase.php` (cambia il test setup). Decisione
   dell'utente.

#### Acceptance Criteria

- [x] Zero `@phpstan-ignore` su `HasAddresses`, `SushiToJsons`, `GeographicalScopes`
- [x] `phpstan analyse Modules/Geo`: 0 errori dopo (0 prima)
- [x] Test nuovo per la logica cambiata (3 test, Pest, nessun `RefreshDatabase`)
- [x] Nessun file cancellato o spostato, nessun `mixed`, nessuna baseline
- [ ] 2 `@phpstan-ignore` residui su `EnsuresGeoDatabaseSchema` (decisione 3)

#### Verifica

- PHPStan `Modules/Geo` (cartella): prima 0 errori / dopo 0 errori; con le annotazioni rimosse e prima delle correzioni 11 errori in 2 file.
- Pest `Modules/Geo/tests/Unit/Traits`: prima 9 passati (24 asserzioni) / dopo 12 passati (31 asserzioni), 0 falliti.
- Residuo: `grep -rIn --include='*.php' phpstan-ignore laravel/Modules/Geo` = 2 righe (le due copie di `EnsuresGeoDatabaseSchema`).
- Limite: la suite Geo intera (500 s di timeout) non e' completata ne' prima ne' dopo; la parte eseguita prima del timeout dava 429 passati, 0 falliti.
  I tre trait modificati non sono usati da nessun test ne' codice applicativo oltre a fixture.

#### GitHub (tracciamento)

- Issue: TODO (non aperta da questa corsia)
- Discussion: TODO


<a id="0040-issue-142-territorio-ato-3acd21e340"></a>

## #142 — ATO non esiste: nessuna tabella di livelli territoriali

Fonte `stories/0040-issue-142-territorio-ato.story.md` · stato decision-needed

<details><summary>Metadati della fonte</summary>

~~~yaml
document_type: story
updated: 2026-12-16
title: "ATO territoriale: schema proposto, fonte ufficiale da procurare (niente migrazione)"
issue: https://github.com/laraxot/module_quaeris_fila5/issues/142
status: decision-needed
date: 2026-12-11
module: Geo
~~~

</details>

#### Contesto

REQ-11: associare il Comune della fornitura ai livelli territoriali (ATO incluso),
con tipi configurabili e più livelli per comune. Verificato: i livelli Geo sono tre
modelli Sushi fissi (Region/Province/Locality su JSON); `Locality.id` è il campo
`codice` del JSON, cioè il codice ISTAT del comune — ma nessun file del modulo lo
dichiarava. Nessuna tabella livelli, nessuna fonte perimetri ATO. #145 chiede una
tech-spec *prima* delle migrazioni.

#### Decisione

Nessuna migrazione in questo batch: senza fonte ufficiale (perimetri ATO, mapping
ISTAT→ATO) le tabelle nascerebbero vuote e #145 aggiungerebbe subito la validità
temporale. Il deliverable è la tech-spec minima con schema proposto
(`territory_levels` con `type` come dato + `source`; pivot `locality_levels`
istat_code↔level_id molti-a-molti; comuni non assegnati come elenco visibile) e il
template di richiesta formale della fonte, in `docs/territorio-ato-decisione.md`.
Unico codice toccato: la dichiarazione che `Locality.id` è il codice ISTAT del comune,
nel docblock del modello.

#### Implementazione

- `laravel/Modules/Geo/docs/territorio-ato-decisione.md` (nuovo): stato, schema, template.
- `laravel/Modules/Geo/app/Models/Locality.php` (docblock, riga `@property int $id`):
  nota che l'id è il codice ISTAT del comune. Nessun comportamento cambiato.

#### Verifica

Integrazione centrale: approvare schema+fonte → migrazione e modelli in Geo, test di
associazione comune→livello e di elenco non assegnati (Pest, da eseguire solo con via
libera in CI monorepo). `php -l` sul modello eseguito in questo batch: OK.

#### Addendum 2026-12-15 — schema atterrato su dev

Lo schema è atterrato con il commit dei livelli territoriali (#81): tabelle
`territorial_levels` (`type` come dato, `code`, `name`, `valid_from`, `valid_to`) e
`territorial_level_members` (`territorial_level_id`, `comune_code` ISTAT, validità
propria; più livelli per comune ammessi), modelli e factory in Geo,
`ListUnassignedComuniAction` per i comuni senza livello del tipo richiesto, blocco
`territorio` in `Quaeris/config/config.php`. Migrazioni additive
`2026_12_15_000003`/`000004`: colonna `source` (fonte ufficiale dichiarata per riga) e
unique `(type, code, valid_from)` / `(territorial_level_id, comune_code, valid_from)`.
Resta aperto solo il quarto criterio: i perimetri ATO reali e la loro fonte
(discussione #70) — le tabelle nascono vuote, nessun dato inventato.

#### Addendum 2026-12-16 — fonte su tutto il perimetro, comando registrato

La fonte si dichiara anche sulle appartenenze (`territorial_level_members.source`, migrazione
additiva `2026_12_16_000001`), `--apply` la richiede per `levels` e `members`, e rilanciare un
file identico con una fonte nuova la scrive sulle righe esistenti (prima: `unchanged`, limite
noto). `GeoServiceProvider` dichiara `$module_dir`: senza, `geo:territory:import` non era
registrato e le migrazioni Geo non venivano caricate. Dettaglio e misure:
`issue-142-fonte-perimetro-appartenenze.story.md`. Resta il quarto criterio: perimetri reali e
atto (#70), tabelle vuote, nessun dato inventato.


<a id="0042-issue-145-validita-temporale-perimetri-c1dfc34c4f"></a>

## Story — Validità temporale del catalogo geografico (tech-spec)

Fonte `stories/0042-issue-145-validita-temporale-perimetri.story.md` · stato decision-needed

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Issue #145 — perimetri territoriali con validità temporale e versione del catalogo (REQ-12)"
issue: https://github.com/laraxot/module_quaeris_fila5/issues/145
status: decision-needed
date: 2026-12-11
owner: Geo
~~~

</details>

#### Contesto

REQ-12: le dimensioni territoriali e le regole di aggregazione devono essere adeguabili a
perimetri/livelli definiti da ARERA o altri enti. Stato verificato il 2026-12-11: nessuna
tabella di livelli ha `valid_from`/`valid_to`; `states` è un elenco piatto senza date; i
tre livelli effettivi (`Region`, `Province`, `Locality`) sono tabelle Sushi ricaricate dal
JSON di `GetItalianMunicipalitiesPathAction`, quindi un aggiornamento riscrive anche il
passato. Nessun export dichiara la versione del catalogo
(`AnswersAggregatedExport::headings()` = Domanda, Opzione, Conteggio, Percentuale).

#### Decisione

Tech-spec proposta:
[`../adr/0007-validita-temporale-catalogo-geografico.md`](../../adr/0007-validita-temporale-catalogo-geografico.md).
Punti da approvare prima di qualsiasi migrazione:

1. Registro versioni del catalogo (una riga per importazione ISTAT: versione, fonte,
   checksum, data import) + colonna `catalog_version` sui livelli e `valid_from`/`valid_to`
   su livelli e pivot comune→provincia/regione.
2. Le query di aggregazione prendono una **data di riferimento** obbligatoria e usano solo
   i perimetri validi a quella data.
3. Ogni export/report cita la versione del catalogo usata (colonna o riga di intestazione,
   coordinato con la spec metadati di #126).
4. Un aggiornamento del catalogo crea una nuova versione; le correzioni retroattive sono
   versioni nuove con validità retroattiva esplicita, mai riscritture silenziose.

#### Implementazione

Solo la tech-spec in questa ondata: **nessuna migrazione creata**, perché la
riconciliazione 2026-12-11 richiede la spec prima delle migrazioni e mancano le decisioni
su fonte ufficiale/cadenza di aggiornamento (blocco dati, non codice).

#### Verifica (integrazione centrale)

1. Approvare la tech-spec ADR 0007 (fonte ISTAT, cadenza aggiornamenti, policy correzioni
   retroattive).
2. Creare le migrazioni proposte (scheletro nell'ADR §Migrazioni proposte) e il parametro
   data-di-riferimento nelle query di aggregazione.
3. Test di non-regressione REQ-12: stesso report, stessa data di riferimento, prima e dopo
   un aggiornamento del catalogo → stesso risultato (test da scrivere in centrale con un
   secondo file JSON di fixture).
4. Verificare che gli export citino `catalog_version` (Quaeris, coordinato con #126).


<a id="0043-issue-146-geo-consolidation-dbf8c99ccc"></a>

## Issue #146 — Consolidamento gerarchie Geo e LocationDTO unico

Fonte `stories/0043-issue-146-geo-consolidation.story.md` · stato in-progress (dto+resolver+guardia fatti, rimozione tabelle decision-needed #70)

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Issue #146 — Consolidamento gerarchie Geo e LocationDTO unico"
issue: https://github.com/laraxot/module_quaeris_fila5/issues/146
status: in-progress (dto+resolver+guardia fatti, rimozione tabelle decision-needed #70)
date: 2026-12-11
owner: Geo
~~~

</details>

#### Contesto

REQ-12 chiede dimensioni territoriali configurabili sopra il modulo Geo, che oggi ha due
gerarchie (Sushi/JSON: `Comune`, `Region`, `Province`, `Locality`; tabelle:
`states/counties/places/...`) e tre classi per lo stesso valore di posizione. Verificato nel
codice: `Datas/LocationData` (Spatie `Data`, 66 righe) è importata da ~15 file di produzione
(Actions GoogleMaps/Nominatim/Elevation, contratti, routing); `DataTransferObjects/LocationDTO`
(48 righe) e `Datas/LocationDTO` (30 righe) sono referenziate solo dai rispettivi test unitari
e da un file docs/wip in `docs/raw/parcheggio/`. Nessun chiamante di produzione usa le due DTO
legacy: convergono già su `LocationData` (`fromLocationData()`/`toLocationData()`).

Restano due punti che decidono il catalogo comuni: `GetItalianMunicipalitiesPathAction`
(usato da Region/Province/Locality) e `Comune::getJsonFile()` (verificato:
`Modules/Geo/app/Models/Comune.php:105-112`, default `resources/json/comuni-istat.json`,
override `geo.comuni_json_path`). Il file da 4 righe `comuni.json` è ancora citato in
`GeoJsonModel`, `GeoDataService`, `GeoJsonExportSeeder`, `SushiToJsons`.

#### Decisione

Raccomandazione (dettaglio nel decision doc
`Modules/Geo/docs/issue-146-geo-consolidation-decision.md`): tenere `Datas/LocationData` come
unico DTO (è già quello di produzione; le due legacy sono morte fuori dai test) e la gerarchia
Sushi/JSON come catalogo territoriale canonico. La rimozione delle classi legacy e delle
tabelle non-Sushi richiede però conferma esplicita: altri path applicativi potrebbero
attraversare `GeoDataService`/`GeoJsonModel` (non verificato nel codice, citato come non
verificato anche nell'issue).

#### Implementazione

In questa wave:

- Test nuovo additivo `Modules/Geo/tests/Unit/Datas/Issue146LocationDataCanonicalTest.php`:
  contratto della classe canonica (costruzione, `toArray()`, `fromArray()`, proprietà
  readonly). Nessun codice di produzione toccato; le due DTO legacy NON sono cancellate in
  questa wave (decisione + rischio parallelismo con altri batch su Geo, es. #144/#81):
  la cancellazione con migrazione dei 3 chiamanti test è descritta nel decision doc come
  passo successivo centrale.
- `php -l` sul test (esito in report). Pest non eseguito (regola di batch).

#### Verifica

Passi per l'integrazione centrale:

1. Confermare la scelta canonica (DTO + gerarchia) e censire i chiamanti reali di
   `GeoDataService`, `GeoJsonModel`, `ComuneJson` prima di rimuovere le tabelle legacy.
2. Portare i test `Datas/LocationDTOTest`, `DataTransferObjects/LocationDTOTest`, `DatasTest`
   sulla sola `LocationData` (il test Issue146 anticipa il contratto atteso), poi rimuovere
   le due classi legacy e chiudere/dichiarare fixture i quattro riferimenti a `comuni.json`.
3. Unificare il punto catalogo: un solo resolver del path comuni usato da `Comune` e dalle
   altre tre classi Sushi.
4. Eseguire il test nuovo e la suite Geo con via libera; `php -l` e PHPStan sui file toccati.

#### Secondo giro 2026-12-16 (swarm-186b)

Contratto `LocationData` fail-closed (range/finitezza, `fromArray` senza
perdita silenziosa di campi legacy `city`/`country`) e orchestratori seeder
che non popolano piu' il ramo morto State/County. Dettaglio, verifiche e
residui nel decision doc `docs/issue-146-geo-consolidation-decision.md`.
Completamento onesto circa 85%; chiusura 100% solo dopo rimozione
modelli/tabelle legacy decisa con #70 e censimento fuori repo.


<a id="0044-issue-81-territorio-comune-ato-122ba94ca1"></a>

## Issue #81 — Territorio: Comune su rilevazioni, livelli territoriali e ATO

Fonte `stories/0044-issue-81-territorio-comune-ato.story.md` · stato decision-needed

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Territorio: Comune su rilevazioni, livelli territoriali e ATO"
github_issue: https://github.com/laraxont/module_quaeris_fila5/issues/81
status: decision-needed
date: 2026-12-11
owner_module: Geo
co_owner: Quaeris
requirements:
  - REQ-10
  - REQ-11
  - REQ-12
issues: [81, 70]
discussions: [70]
~~~

</details>

#### Contesto

REQ-10/11/12: associare rilevazione a informazioni territoriali (almeno Comune);
associare Comune a livelli di riferimento (incluso ATO ove applicabile); aggregare per
gestore, Comune, ATO; configurazione adeguabile a perimetri ARERA.

**Stato misurato (2026-12-11):**
- `Geo/Comune`: modello Sushi, 7904 comuni da `comuni-istat.json` (stringa 6 cifre con zero iniziale)
- `Quaeris/Contact.istat_code`: colonna `string(6)` nullable + index, validazione `ComuneIstatCode`
- `Quaeris` API accetta `contacts.*.istat_code` (CreateContactsRequest, ContactImporter)
- **Nessuna tabella livelli territoriali** (ATO, provincia, regione come unità configurabili)
- **Nessuna aggregazione** per Comune/ATO in dashboard/export
- Parola "ato" assente da codice/database moduli

#### Decisione

**decision-needed** — discussione #70 aperta. Non si creano tabelle con dati ATO inventati.

**Deliverable di questo batch:**
1. Decision doc: `Modules/Geo/docs/territorio-livelli-decisione.md` — modello proposto + richiesta decisione
2. Test Pest per `Comune::count()` = 7904 e validazione `istat_code` (non duplicato: test `ComuneIstatCodeTest.php` esiste)
3. Story per Geo + Quaeris

**Non creato (intenzionalmente, decision-needed):**
- Migrazione livelli territoriali (ATO) — dati da definire in #70
- Aggregazione per Comune/ATO — serve modello livelli confermato

#### Modello proposto (da validare in #70)

Tabella `territorial_levels` (albero con validità temporale):

| Colonna | Tipo | Note |
|---|---|---|
| `id` | bigint PK | |
| `parent_id` | bigint FK nullable | radice = null (Italia) |
| `code` | string(64) | codice ISTAT / catastale / altro |
| `label` | string | nome leggibile |
| `level_type` | string(64) | `nazione`, `regione`, `provincia`, `comune`, `ato`, `bacino` |
| `valid_from` | date | |
| `valid_to` | date nullable | |
| `metadata` | json nullable | perimetro ARERA, delibera, ecc. |

Associazione `Comune → territorial_levels` via `code` ISTAT (o via `extras` se code diverso).

#### Verifica

**Per integrazione centrale:**
```bash
# Decision doc
cat Modules/Geo/docs/territorio-livelli-decisione.md

# Test esistente Comune (non duplicato)
vendor/bin/pest Modules/Geo/tests/Unit/Rules/ComuneIstatCodeTest.php
```

#### Blocco residuo

**decision-needed (#70)** — serve:
1. Chiave primaria: ISTAT (string 6) vs catastale? (ISTAT confermato per `istat_code` contatti)
2. ATO: elenco ufficiale + validità temporale (da censimento ARERA #147)
3. Livelli ulteriori: bacini, ambiti ottimali, altri perimetri ARERA
4. Aggregazione: dove vive (Geo action? Quaeris action?)

#### Decisioni assunte

- `istat_code` su `contacts`: string(6), validato da `ComuneIstatCode` rule — **già fatto**
- 7904 comuni caricati da `comuni-istat.json` — **già fatto**
- NON creare tabella `territorial_levels` senza decisione #70 (onestà probatoria)


<a id="0053-perimetri-validi-alla-data-e-versione-del-catalogo-48b76b3303"></a>

## Geo: perimetri validi a una data di riferimento, comuni non assegnati visibili, versione del catalogo dei comuni

Fonte `stories/0053-perimetri-validi-alla-data-e-versione-del-catalogo.story.md` · stato decision-needed

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Geo: perimetri validi a una data di riferimento, comuni non assegnati visibili, versione del catalogo dei comuni"
status: decision-needed
date: 2026-12-11
module: Geo
epic: gara-viveracqua-territorio
issues: [145, 142]
related:
  - ../../../../../../docs/planning-artifacts/triage-issue-module-quaeris/verifica-territorio-arera.md
  - ./051-livelli-territoriali-generici-con-import-csv.story.md
  - ./052-comune-da-istat-cap-nome-senza-indovinare.story.md
qmd: "Geo perimetro alla data valid_from valid_to versione catalogo comuni sha256 comuni non assegnati REQ-12 issue 145"
~~~

</details>

Issue: [laraxot/module_quaeris_fila5#145](https://github.com/laraxot/module_quaeris_fila5/issues/145)
(«I perimetri territoriali non hanno validita' nel tempo», REQ-12). Consegna anche il terzo criterio di
[#142](https://github.com/laraxot/module_quaeris_fila5/issues/142) (comune non assegnato = dato visibile),
perche' «non assegnato» ha senso solo a una data.

#### Context and Problem Statement

L'ARERA puo' cambiare perimetri e livelli di rendicontazione durante il contratto, e i comuni cambiano da soli
(fusioni, passaggi di provincia). Un report rifatto a distanza di tempo deve dare lo stesso numero, oppure dire
perche' no. Oggi i tre livelli effettivi sono tabelle Sushi ricostruite dal JSON dei comuni: cambiando il file
cambia il passato insieme al presente, di quello precedente non resta traccia, e nessun export dichiara su
quale catalogo e' stato calcolato. Come si risponde «com'era il perimetro il giorno D» e «su quale catalogo
siamo»?

#### Decision Drivers

- stessa data di riferimento + stessi dati caricati = stesso risultato, anche dopo un aggiornamento successivo
- un perimetro che cambia si CHIUDE (`valid_to`) e se ne apre un altro: mai riscrivere una riga esistente
- il catalogo dei comuni non ha ne' fonte ne' data ne' storia: non se ne inventano
- nessun costo di lettura per il database: poche migliaia di righe

#### Considered Options

- `ResolvePerimeterAtDateAction` che filtra in PHP le righe di livelli e membri validi alla data
- uno scope SQL `validAt($date)` sui modelli
- una copia del catalogo per versione (snapshot dei comuni)

#### Decision Outcome

Chosen option: "filtro in PHP sulla coppia livello + appartenenza", because una sola definizione di «valido
alla data» (`ValidityPeriod`, estremi compresi, `valid_to` nullo = aperto) e' provabile senza database e non puo'
divergere da una seconda scritta in SQL.

- `ResolvePerimeterAtDateAction::execute($date, ?$type)`: le righe (livello, comune) in cui sia la versione del
  livello sia l'appartenenza valgono alla data; `comuniByLevel` e `levelsByComune` le raggruppano. Una data
  non valida e' un errore (`InvalidArgumentException`), non un perimetro vuoto; una data precedente a ogni
  versione da un perimetro vuoto.
- `ListUnassignedComuniAction` e comando `geo:territory:unassigned {type} {--date=} {--limit=50}`: i comuni del
  catalogo che alla data non stanno in nessun livello del tipo. Il conteggio e' sempre completo, l'elenco e'
  limitato da `--limit`. Sola lettura.
- `GetComuniCatalogVersionAction`: `version` = `sha256:` + 12 caratteri dell'impronta del file del catalogo,
  `comuni` = quante righe, `source` e `reference_date` letti dal file accanto `comuni-istat.meta.json` (oggi
  entrambi `null`: «fonte non dichiarata»). Memorizzata per percorso, data e dimensione del file.

##### Decisione provvisoria

- **Versione del catalogo = impronta del contenuto**, non una data o un numero scelti da me: identifica il file
  che ha prodotto un numero e cambia da sola se il file cambia. Chi puo' ribaltare: il proprietario del dato,
  dichiarando `source` e `reference_date` nel file `.meta.json` (nessun codice da cambiare).
- **Il catalogo resta senza storia.** Questa story rende riproducibili i perimetri caricati dalla tabella, non
  il catalogo dei comuni: se il JSON cambia, l'elenco dei comuni di ieri non si ricostruisce. Residuo
  dichiarato: serve o uno storico dei comuni (fusioni, cambi provincia, sigle) con fonte ISTAT, o la
  conservazione dell'impronta nei report cosi' che si veda almeno CHE il catalogo e' cambiato.
- **La data di riferimento e' un parametro esplicito**, senza valore predefinito nelle Action di aggregazione:
  «oggi» silenzioso renderebbe i report non ripetibili. Il comando `unassigned` usa oggi perche' e' un controllo
  operativo, non un report.

##### Consequences

- Good, because lo stesso perimetro alla stessa data da lo stesso risultato prima e dopo un aggiornamento
  (test di non regressione): l'aggiornamento chiude e aggiunge, non riscrive.
- Good, because un export puo' citare l'impronta del catalogo e dire con precisione quale file l'ha prodotto.
- Bad, because senza perimetri reali (#142) l'interrogazione restituisce sempre vuoto e tutti i comuni risultano
  non assegnati.
- Bad, because il catalogo dei comuni non e' ancora storico: la riproducibilita' del catalogo e' parziale.
- Neutral, because `AnswersAggregatedExport` e gli export esistenti non citano ancora la versione: lo fa il
  nuovo export territoriale (#141); modificare gli esistenti cambierebbe colonne gia' consegnate.

##### Confirmation

`Modules/Geo/tests/Unit/Actions/Territory/ResolvePerimeterAtDateActionTest.php` (perimetro alla data, giorno del
cambio, non regressione prima/dopo aggiornamento, data non valida, non assegnati) e
`GetComuniCatalogVersionActionTest.php` (impronta diversa per file diversi, meta dichiarato o assente) con righe
e cataloghi SINTETICI. Eseguiti il 2026-12-11 con un runner minimo locale (non Pest): tutti passati. PHPStan
livello 10 e Pint puliti. NON eseguito: Pest vero, `execute()` contro un database (la join tra le due tabelle
non ha un test con database).

#### Acceptance Criteria

- [ ] `valid_from` e `valid_to` sui livelli e sul pivot comune -> livello (schema da approvare in #70/#142)
- [ ] Una Action DB che restituisce il perimetro valido a una data di riferimento; l'aggregazione (#141) la usa ma i modelli richiesti non sono presenti
- [x] Versione del catalogo dichiarata nel file (`.meta.json`, impronta calcolata) e citata nell'export
      territoriale; NON citata negli export esistenti
- [x] Test di non regressione sul perimetro: stessa data, stesso risultato prima e dopo aver chiuso una riga e
      aggiunta un'altra
- [ ] Non regressione sul CATALOGO dei comuni: richiede uno storico che oggi non esiste

#### Esito

La regola pura di validita' e' definita; il resolver DB e il catalogo storico non sono completati. La story resta
in attesa dell'approvazione dello schema e della disponibilita' dei modelli territoriali.

#### Addendum verifica 2026-12-15

Sul branch `dev` (`635550b512`) la nuova Action e il comando sono presenti, ma `ResolvePerimeterAtDateAction`
usa `Modules\Geo\Models\TerritorialLevel` e `TerritorialLevelMember`, che non sono definiti nel tree.
Anche `ValidityPeriod` mancava; la classe di supporto e' stata aggiunta nel worktree con date `Y-m-d` valide,
intervalli inclusivi e `valid_to` nullo come estremo aperto.

PHPStan sui tre file (Action, comando, helper) non passa ancora: restano 24 errori nell'Action, tutti nella query
che dipende dai due modelli assenti e nei tipi a cascata. Il comando e l'helper non segnalano errori. Non e' stata
eseguita la query contro un database.

La ricerca nella storia Git ha trovato `963500444b` su `claude/quaeris-r2-on-dev`, con modelli
`TerritorialLevel`/`TerritorialLevelComune` e migrazioni proprie. Non e' una base direttamente riutilizzabile:
non definisce `TerritorialLevelMember`, i nomi/schema differiscono dalla Action in `dev` e lo schema non e'
approvato. Le decisioni locali in `territorio-ato-decisione.md` e ADR 0007 restano proposte; #81/#142 rinviano
la struttura relazionale alla decisione #70 e alla fonte ufficiale dei perimetri.

Di conseguenza, l'issue #145 e' stata riaperta con evidenza del finding residuo. Nessuna tabella o migration e'
stata aggiunta. Per completare l'Action servono prima schema e nomi canonici approvati; fino ad allora questa
story resta `decision-needed`.


<a id="0061-geo-un-solo-punto-del-catalogo-e-guardia-locationdto-legacy-227a0c4bbf"></a>

## Geo: un solo punto decide il catalogo dei comuni, una sola LocationDTO

Fonte `stories/0061-geo-un-solo-punto-del-catalogo-e-guardia-locationdto-legacy.story.md` · stato review

<details><summary>Metadati della fonte</summary>

~~~yaml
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
  - ../../../Xot/tests/Unit/Architecture/DatasFolderConventionTest.php
qmd: "Geo catalogo comuni un solo punto GetItalianMunicipalitiesPathAction LocationDTO legacy LocationData guardia issue 146 REQ-12"
~~~

</details>

Issue: [laraxot/module_quaeris_fila5#146](https://github.com/laraxot/module_quaeris_fila5/issues/146)
(«Il modulo Geo ha due gerarchie e tre copie di LocationDTO», REQ-12).

#### Context and Problem Statement

Due punti decidevano quale file fosse il catalogo dei comuni: `GetItalianMunicipalitiesPathAction` (Region,
Province, Locality, FormatAddressAction), che ignorava `geo.comuni_json_path` e ricadeva sul campione da 4 righe
`comuni.json` se mancava `comuni-istat.json`, e `Comune::getJsonFile()`, che leggeva l'override e non ricadeva.
Inoltre esistono tre `LocationDTO` e due gerarchie territoriali (Sushi/JSON e tabelle). Quale catalogo, quale DTO?

#### Decision Drivers

- ogni livello aggiunto sopra Geo non deve essere aggiunto due volte
- un catalogo mancante deve vedersi vuoto, non come un campione di quattro comuni
- Geo e' condiviso fra i progetti `base_*_fila5`: la rimozione si decide su chi importa davvero le classi
- le gerarchie a tabelle hanno dati e migrazioni: nessuna rimozione senza decisione (dati sacri)

#### Considered Options

- l'Action esistente diventa l'unico punto e `Comune` la usa; guardia sui sorgenti
- cancellare le due `LocationDTO` e i loro test, con una guardia che ne vieta il ritorno
- tenerle con una nota «legacy» e la guardia (scelta provvisoria del primo giro, superata)

#### Decision Outcome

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

##### Consequences

- Good, because la lettura del catalogo ha un solo punto e un test che ne vieta un secondo.
- Good, because `DatasFolderConventionTest` torna verde per il file `DataTransferObjects/LocationDTO.php`.
- Bad, because un consumatore del pacchetto Geo fuori dai progetti censiti, se esiste, perde le due classi: il revert
  del commit le riporta.
- Bad, because restano quattro riferimenti legacy a `comuni.json` e le due gerarchie territoriali (decisione RFC #70).
- Neutral, because Region, Province e Locality ora seguono anche l'override `geo.comuni_json_path` come `Comune`.

##### Confirmation

`php -l`, Pint e PHPStan sui file toccati. Test Pest scritti e NON eseguiti. Non provato a runtime: `Region`,
`Province` e `Locality` leggono ora il file dal punto unico.

#### Acceptance Criteria

- [x] Un solo punto che dice qual e' il catalogo dei comuni, con un test che ne vieta un secondo
- [x] Guardia contro nuovi import delle `LocationDTO` legacy
- [x] Un solo `LocationDTO` (`LocationData`) e un solo test
- [ ] I quattro riferimenti residui a `comuni.json` chiusi o dichiarati fixture: dichiarati legacy e guardati, non chiusi
- [ ] Una gerarchia territoriale sola e migrazioni dell'altra rimosse: RFC #70; le migrazioni non si rimuovono

#### Esito

PARZIALE. Punto unico del catalogo e DTO unico fatti; restano i quattro riferimenti legacy e le due gerarchie
territoriali. La gerarchia a tabelle (`states`, `counties`, `places`...) non si rimuove: ha migrazioni e dati, e la
gerarchia dei livelli configurabili e' in ADR 0009. Pest non eseguito.

#### Seguito 2026-12-15 sera: il test del catalogo non trovava `app/`

Alla prima esecuzione i due casi di `CatalogPathSingleDecisionTest` sono caduti con `UnexpectedValueException` prima
di controllare qualcosa. Cercavano i sorgenti in `dirname(__DIR__, 3).'/app'`, cioe' in `tests/app`, che non esiste.
Il file sta in `tests/Unit/Actions/GeoData/`, quindi per arrivare alla radice del modulo servono 4 livelli.
Correzione: `dirname(__DIR__, 4)`. Quello che il test controlla resta invariato.


<a id="0062-livelli-territoriali-modelli-migrazioni-e-import-csv-4f557bf110"></a>

## Geo: i livelli territoriali esistono, con le tabelle vuote

Fonte `stories/0062-livelli-territoriali-modelli-migrazioni-e-import-csv.story.md` · stato review

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Geo: i livelli territoriali esistono (modelli, migrazioni additive, import CSV), tabelle vuote"
status: review
date: 2026-12-15
module: Geo
epic: gara-viveracqua-territorio
issues: [142]
decision-makers:
  - owner (scelta dello schema: ADR 0009)
related:
  - ../adr/0009-livelli-territoriali-piatti-con-appartenenza-e-validita.md
  - ../wiki/reference/raccolta-conoscenza.md#territorio-ato-decisione-c06e530ce2
  - ../wiki/reference/raccolta-conoscenza.md#territorio-livelli-decisione-e576bbd306
  - ./0063-perimetri-alla-data-resolver-eseguibile.story.md
qmd: "Geo livelli territoriali TerritorialLevel TerritorialLevelMember ATO migrazioni import CSV non assegnati REQ-11 issue 142"
~~~

</details>

Issue: [laraxot/module_quaeris_fila5#142](https://github.com/laraxot/module_quaeris_fila5/issues/142)
(«ATO non esiste: nessuna tabella di livelli territoriali», REQ-11).

#### Context and Problem Statement

Il resolver dei perimetri e l'aggregazione per territorio su `dev` usavano `TerritorialLevel` e
`TerritorialLevelMember`, ma i due modelli, le tabelle e il comando di import non erano nel tree (il comando era
elencato in `Console/Commands/_components.json` senza la classe). PHPStan sul resolver dava 24 errori e il codice non
era eseguibile. I documenti di decisione proponevano tre schemi diversi. Come si chiude cio' che il repo puo' chiudere
senza inventare un solo perimetro?

#### Decision Drivers

- il tipo di livello e' un dato, non una classe; un comune sta in piu' livelli
- un comune non assegnato e' un dato visibile
- i perimetri ATO reali sono un dato esterno: tabelle vuote, nessun seeder
- migrazioni additive, idempotenti, mai `down()` distruttivo

#### Considered Options

- albero con `parent_id`
- livelli e pivot senza validita' sul pivot
- livelli versionati e appartenenze con validita' propria (scelta, ADR 0009)

#### Decision Outcome

Chosen option: "livelli versionati e appartenenze con validita' propria", because e' lo schema che il resolver su
`dev` gia' interroga (decisione e confronto in
[ADR 0009](../../adr/0009-livelli-territoriali-piatti-con-appartenenza-e-validita.md)).

- Modelli `TerritorialLevel` e `TerritorialLevelMember`; migrazioni
  `2026_12_11_000001_create_territorial_levels_table` e `2026_12_11_000002_create_territorial_level_members_table`
  (`XotBaseMigration`, `tableCreate` idempotente, timestamp senza soft delete: una riga si chiude con `valid_to`).
- `geo:territory:import` (`ImportTerritorialLevelsAction`, `TerritorialCsv`, `TerritorialRowsValidator`): CSV
  tutto-o-niente, controlla tipo, date, comune nel catalogo (4-5 cifre completate a 6), appartenenza dentro la
  validita' del livello, e nessuna sovrapposizione dello stesso comune dentro lo stesso tipo.
- `ValidityPeriod` guadagna `overlaps()` e `covers()` e le proprieta' pubbliche (stesso contratto di prima).
- Riapplica, adattandolo, il commit `bb8a03fc38` del ramo `claude/quaeris-issues-random`; il validatore non dipende
  piu' da `ResolveComuneAction` (mai arrivata su `dev`) e normalizza il codice ISTAT da se'.

##### Consequences

- Good, because il resolver, `geo:territory:unassigned` e l'aggregazione per territorio diventano eseguibili.
- Good, because ogni comune risulta «non assegnato» finche' non si carica un perimetro: il buco si vede.
- Bad, because senza i perimetri ufficiali non ci sono ATO: dato esterno mancante, vedi sotto.
- Neutral, because il comando era gia' registrato in `_components.json`: ora la classe esiste.

##### Confirmation

PHPStan sui file dei livelli, sul resolver, sull'aggregazione Quaeris e sui loro test: zero errori (24 prima). `php -l`
e Pint puliti. Test Pest scritti e NON eseguiti; migrazioni NON eseguite.

#### Acceptance Criteria

- [x] Tabella di livelli con tipo (dato), codice, nome e validita'
- [x] Pivot comune -> livello che ammette piu' livelli per comune
- [x] Un comune non assegnato e' un dato visibile (`geo:territory:unassigned`)
- [ ] Perimetri ATO reali con fonte dichiarata: dato esterno (elenco ATO e mappa comune -> ATO, dell'ente d'ambito o
      di Viveracqua). Si caricano con `geo:territory:import`; fino ad allora le tabelle restano vuote

#### Esito

Meccanismo completo; dato ufficiale mancante. Pest e migrazioni non eseguiti.


<a id="0063-perimetri-alla-data-resolver-eseguibile-8c1b64393f"></a>

## Geo: il resolver dei perimetri alla data e' eseguibile

Fonte `stories/0063-perimetri-alla-data-resolver-eseguibile.story.md` · stato review

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Geo: il resolver dei perimetri alla data e' eseguibile, PHPStan a zero"
status: review
date: 2026-12-15
module: Geo
epic: gara-viveracqua-territorio
issues: [145]
related:
  - ./0062-livelli-territoriali-modelli-migrazioni-e-import-csv.story.md
  - ./0053-perimetri-validi-alla-data-e-versione-del-catalogo.story.md
  - ../adr/0009-livelli-territoriali-piatti-con-appartenenza-e-validita.md
qmd: "Geo ResolvePerimeterAtDateAction validita temporale perimetri valid_from valid_to catalogo versione REQ-12 issue 145"
~~~

</details>

Issue: [laraxot/module_quaeris_fila5#145](https://github.com/laraxot/module_quaeris_fila5/issues/145)
(«I perimetri territoriali non hanno validita' nel tempo», REQ-12).

#### Context and Problem Statement

La story [053](../reference/raccolta-storie-e-requisiti-parte-f.md#0053-perimetri-validi-alla-data-e-versione-del-catalogo-stor-a9e62b568f) ha portato su `dev` il resolver
`ResolvePerimeterAtDateAction`, la versione del catalogo (`catalog_version`, `catalog_source` negli export) e i test su
due cataloghi sintetici. Il 15/12 la verifica ha riaperto la issue: il resolver interroga `TerritorialLevel` e
`TerritorialLevelMember`, che non erano nel tree, e PHPStan lasciava 24 errori. Che cosa manca per chiudere il criterio
«le aggregazioni usano i perimetri validi alla data»?

#### Decision Drivers

- una sola definizione di «valida alla data» (`ValidityPeriod`, in PHP)
- un report rifatto con la stessa data deve dare lo stesso perimetro anche dopo un nuovo caricamento

#### Considered Options

- scrivere i due modelli con i nomi e le colonne che il resolver gia' usa (scelta)
- cambiare il resolver per adattarlo a un altro schema trovato in un ramo (`TerritorialLevelComune`)

#### Decision Outcome

Chosen option: "scrivere i due modelli con i nomi e le colonne che il resolver gia' usa", because il resolver, il suo
test e l'aggregazione Quaeris sono gia' su `dev` e il nome dello schema alternativo non corrisponde a nessuno di essi.

La consegna e' nel commit della story [0062](#0062-livelli-territoriali-modelli-migrazioni-e-import-csv-4f557bf110)
(modelli, migrazioni, `ValidityPeriod::overlaps/covers`): questa story ne registra l'effetto sulla issue #145.

##### Consequences

- Good, because `allRows()` ha le tabelle che interroga e PHPStan sul resolver, sull'aggregazione e sui test torna a zero.
- Good, because le versioni nuove si aggiungono con `valid_from` successivo e chiudono le vecchie con `valid_to`: il
  passato non si sposta (ADR 0009).
- Bad, because la non regressione «stessa data, dopo un aggiornamento del catalogo» e' provata solo su cataloghi
  sintetici e non e' stata eseguita; il catalogo ISTAT dei comuni resta un file corrente senza storia.

##### Confirmation

PHPStan zero sui file elencati nella story 0062. Test Pest esistenti non eseguiti
(`ResolvePerimeterAtDateActionTest`, `GetComuniCatalogVersionActionTest`). Nessun comando eseguito sul database.

#### Acceptance Criteria

- [x] `valid_from` e `valid_to` sui livelli e sul pivot comune -> livello
- [x] Le aggregazioni prendono una data di riferimento e usano i perimetri validi a quella data
- [x] Versione del catalogo dichiarata e citata negli export (`catalog_version`)
- [ ] Test di non regressione eseguito: scritto, non eseguito (nessun Pest sul database di sviluppo)

#### Esito

Codice completo e analizzabile; esecuzione dei test da fare in un ambiente con via libera.


<a id="0110-livelli-territoriali-i-model-che-mancavano-084ab882cd"></a>

## Livelli territoriali: i due model che l'Action importava non esistevano

Fonte `stories/0110-livelli-territoriali-i-model-che-mancavano.story.md` · stato review

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Livelli territoriali: i due model che l'Action importava non esistevano"
status: review
date: 2026-12-15
module: Geo
epic: gara-viveracqua-territorio
issues: [142, 145]
related:
  - ./0053-perimetri-validi-alla-data-e-versione-del-catalogo.story.md
  - ../../../Quaeris/docs/stories/0111-territorio-la-configurazione-mai-scritta.story.md
qmd: "Geo territorial_levels territorial_level_members model migrazione mancante ResolvePerimeterAtDateAction classe inesistente ATO perimetro valid_from valid_to REQ-11 REQ-12 issue 142 145"
~~~

</details>

Issue: [laraxot/module_quaeris_fila5#142](https://github.com/laraxot/module_quaeris_fila5/issues/142)
(«ATO non esiste: nessuna tabella di livelli territoriali», REQ-11) e
[#145](https://github.com/laraxot/module_quaeris_fila5/issues/145)
(«I perimetri territoriali non hanno validita' nel tempo», REQ-12).
Fase BMAD: implementazione (Dev). Porta a termine la story
[053](../reference/raccolta-storie-e-requisiti-parte-f.md#0053-perimetri-validi-alla-data-e-versione-del-catalogo-stor-a9e62b568f), che decise la struttura
ma consegno' solo la meta' che non tocca il database.

#### Context and Problem Statement

La story 053 e il commit `8cc300610` hanno scritto `ResolvePerimeterAtDateAction`,
`ListUnassignedComuniAction` e `GetComuniCatalogVersionAction`, con i loro test. Sembrava fatto.
Non lo era: l'Action importa due classi che nel repository **non esistevano**, e nessuna migrazione
creava le tabelle che la sua query interroga. Il perimetro ATO alla data — cioe' REQ-11 e REQ-12
nella parte che non e' documentazione — non poteva funzionare in nessun caso: la prima chiamata a
`execute()` sarebbe morta con «Class "Modules\Geo\Models\TerritorialLevel" not found».

Non se n'era accorto nessuno perche' i test coprono solo i metodi statici puri
(`filterAtDate`, `comuniByLevel`, `levelsByComune`, `diff`), che ricevono le righe gia' pronte e non
toccano un model. Un test cosi' prova la regola «valido alla data», che e' giusta, e non prova che
esista qualcosa da cui leggerla.

#### Fatti verificati sul codice

Misurato il 2026-12-15 su `dev`, prima della correzione:

- `Modules/Geo/app/Actions/Territory/ResolvePerimeterAtDateAction.php:7-8` importa
  `Modules\Geo\Models\TerritorialLevel` e `Modules\Geo\Models\TerritorialLevelMember`, e le usa alle
  righe 108-109 (`(new TerritorialLevelMember)->getTable()`, `(new TerritorialLevel)->getTable()`).
- `find Modules -iname '*TerritorialLevel*'` non trovava **nessun file**. `grep -rn TerritorialLevel
  Modules --include=*.php -l` dava **un solo file**: l'Action che le importa.
- Nessuna migrazione: `Modules/Geo/database/migrations/` conteneva `place_types`, `places`,
  `locations`, `addresses`, `states`, `counties`, `geonames_cap`, e nient'altro.
- `git log --all -- '*TerritorialLevel*'` era vuoto: i model non sono stati cancellati, non sono mai
  stati scritti. Il commit `8cc300610` ha aggiunto l'Action e i test, non i model.
- La catena a valle era morta con loro: `Modules/Quaeris/app/Actions/Territory/ResolveTerritoryComuniAction.php:40`
  chiama `ResolvePerimeterAtDateAction` per ogni livello che non sia comune, provincia o regione — cioe'
  per l'ATO, cioe' per il motivo per cui la classe esiste.

#### Decision Drivers

- il tipo di livello e' un **dato**, non una sottoclasse: un perimetro nuovo definito da ARERA si
  carica, non si programma (REQ-12)
- un comune sta in piu' livelli insieme (un ATO *e* una provincia): serve un pivot, non una colonna
- la validita' sta su **tutte e due** le tabelle, perche' un comune puo' cambiare ATO senza che
  nessuno dei due perimetri cambi versione
- lo schema non si inventa: le colonne sono esattamente quelle che la `select()` dell'Action nomina
- comune, provincia e regione **non** entrano in tabella: vengono dal catalogo ISTAT, e duplicarli
  qui vorrebbe dire allinearli a mano

#### Considered Options

- due tabelle (`territorial_levels` + `territorial_level_members`) con validita' su entrambe
- una tabella sola con il comune come colonna del livello
- togliere l'import dall'Action e rimandare il perimetro ATO

#### Decision Outcome

Chosen option: **due tabelle con validita' su entrambe**, perche' e' l'unica forma che regge insieme
«un comune in piu' livelli» e «com'era il perimetro il giorno D», ed e' quella che l'Action gia'
scritta presuppone riga per riga.

Scartare l'import e rimandare era l'alternativa onesta se la struttura fosse stata in dubbio. Non lo
era: la story 053 l'aveva gia' decisa e il codice che la legge era gia' scritto e provato. Mancava
solo la parte che tocca il database.

##### Cosa e' stato scritto

- `Modules/Geo/app/Models/TerritorialLevel.php` — `territorial_levels`: `type`, `code`, `name`,
  `source` (la fonte dichiarata del perimetro: senza, in gara non e' difendibile), `valid_from`,
  `valid_to`. Unico su `(type, code, valid_from)`: due versioni dello stesso perimetro si
  distinguono per la data d'inizio.
- `Modules/Geo/app/Models/TerritorialLevelMember.php` — `territorial_level_members`:
  `territorial_level_id`, `comune_code`, `valid_from`, `valid_to`. Unico su
  `(territorial_level_id, comune_code, valid_from)`, indice su `comune_code` perche' si legge nei
  due versi.
- Le due migrazioni omonime del 2026-12-15, additive, su `XotBaseMigration`.
- `comune_code` e' il codice ISTAT a sei cifre, **non** una chiave esterna: il catalogo e' un file
  Sushi senza id stabili, e il codice e' l'unica cosa che resta uguale fra due versioni del file. I
  comuni che non stanno in nessun livello non spariscono: li mostra `ListUnassignedComuniAction`.
- Le date restano stringhe `Y-m-d` anche sui model (`casts()`), perche' l'Action le legge con una
  query grezza e le confronta come stringhe: due forme dello stesso valore sono due modi di
  sbagliare il confronto.

##### Consequences

- Good, because `ResolvePerimeterAtDateAction` ha finalmente qualcosa da leggere, e con essa il
  filtro e l'aggregazione per ATO del modulo Quaeris.
- Good, because il terzo criterio di #142 («un comune non assegnato e' un dato visibile») diventa
  eseguibile: `ListUnassignedComuniAction` con la tabella vuota restituisce tutti i comuni, ed e' la
  risposta giusta.
- Bad, because la scrittura su database non e' stata provata: in questo tenant la connessione `geo`
  non e' configurata (vedi sotto), quindi non c'e' modo di applicare la migrazione qui.
- Neutral, because la tabella nasce vuota. I perimetri ATO reali e la loro fonte restano da
  procurare (quarto criterio di #142, discussione #70): e' una decisione di prodotto, non di codice.

##### Quello che resta aperto, e non va nascosto

`Modules/Geo/app/Models/BaseModel.php:16` dichiara `$connection = 'geo'`. Quella connessione esiste
in `config/localhost/database.php:139` (con prefisso `liveuser_`, che spiega il nome
`liveuser_geonames_cap` visto nel fixture) e **non** esiste in `config/it/quaeris/database.php`, che
definisce `mysql`, `mariadb`, `user*`, `limesurvey`, `sqlite`. Finche' resta cosi', ogni model Geo su
tabella — non solo questi due: anche `addresses`, `states`, `counties` — non ha un database su questo
tenant. Non e' un difetto che nasce qui e non si ripara indovinando quale database sia: va deciso con
chi conosce il deployment.

##### Confirmation

- `php -l` su model e migrazioni: pulito.
- `Modules/Geo/tests/Unit/Models/TerritorialLevelSchemaTest.php`, nuovo: le classi esistono, i nomi
  di tabella sono quelli, ogni colonna della `select()` dell'Action compare nella migrazione, e le
  due validita' si leggono separatamente. **Perche' prova qualcosa:** senza la correzione il file
  non arriva nemmeno a eseguire, perche' importa due classi che non esistono — quindi il test non
  puo' restare verde togliendo la correzione. Questo e' il ragionamento; la corsa non l'ho fatta
  (vedi la riga sotto), quindi il test e' **scritto e non lanciato**.
- **Non eseguiti: PHPStan e Pest.** Quando ho lavorato, `laravel/vendor/` era vuoto e
  `composer install` non arrivava in fondo (il proxy rifiuta con 403 `codeload.github.com`, da cui
  composer scarica gli archivi dei pacchetti GitHub). Il test nuovo e' **scritto e non lanciato**:
  «non verificato», non «verde». I quality gate li lancia il coordinatore quando l'ambiente e'
  pronto.
- Non provato: la lettura reale dal database, per la connessione mancante detta sopra.

#### Blocker

I perimetri ATO reali e la fonte da dichiarare (discussione #70). Senza, la tabella resta vuota —
che e' uno stato legittimo e visibile, non un guasto.


<a id="0112-una-sola-dto-di-posizione-963b70fbab"></a>

## Una sola DTO di posizione: le due copie legacy di LocationDTO ritirate

Fonte `stories/0112-una-sola-dto-di-posizione.story.md` · stato review

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Una sola DTO di posizione: le due copie legacy di LocationDTO ritirate"
status: review
date: 2026-12-15
module: Geo
epic: gara-viveracqua-territorio
issues: [146]
related:
  - ./0110-livelli-territoriali-i-model-che-mancavano.story.md
qmd: "Geo LocationDTO LocationData duplicazione tre copie DataTransferObjects Datas rimozione DRY REQ-12 issue 146"
~~~

</details>

Issue: [laraxot/module_quaeris_fila5#146](https://github.com/laraxot/module_quaeris_fila5/issues/146)
(«Il modulo Geo ha due gerarchie e tre copie di LocationDTO», REQ-12), secondo e terzo criterio.
Fase BMAD: implementazione (Dev).

#### Context and Problem Statement

Il modulo aveva tre classi per lo stesso valore — una posizione — con campi diversi e due
convenzioni di cartella. Il danno non e' il disordine: e' che un valore che passa da un'Action
all'altra perde campi a seconda della copia che incontra, e nessuno se ne accorge finche' il campo
perduto non serve. La configurabilita' territoriale che REQ-12 chiede si costruisce sopra questo
modulo, e si costruisce peggio su tre tipi che dicono la stessa cosa in tre modi.

#### Fatti verificati sul codice

Misurato il 2026-12-15 su `dev`, prima della correzione:

- Le tre classi e i loro campi:
  - `Modules/Geo/app/Datas/LocationData.php` — estende `Spatie\LaravelData\Data`:
    `latitude`, `longitude`, `name`, `address`; ha `toArray()` e `fromArray()`.
  - `Modules/Geo/app/Datas/LocationDTO.php` — `readonly class`:
    `latitude`, `longitude`, `address`, `city`, `country`.
  - `Modules/Geo/app/DataTransferObjects/LocationDTO.php` — `readonly class`:
    `latitude`, `longitude`, `name`, piu' `fromLocationData()` e `toLocationData()`.
- **Chi le usava davvero.** Contati i riferimenti in tutto `Modules/`, fuori dalla definizione:
  - `Datas\LocationData`: **41**, in codice di produzione.
  - `Datas\LocationDTO`: **2**, ed entrambi sono test
    (`tests/Unit/Datas/LocationDTOTest.php`, `tests/Unit/Datas/DatasTest.php:17`).
  - `DataTransferObjects\LocationDTO`: **1**, ed e' un test
    (`tests/Unit/DataTransferObjects/LocationDTOTest.php`).

  Cioe': nessuna delle due copie era usata da una riga di codice di produzione. Erano tenute in vita
  dai propri test — il che e' peggio di non averle, perche' i test facevano credere che servissero.
- La perdita di campi era **scritta in un test e difesa come se fosse giusta**:
  `DataTransferObjects\LocationDTO::toLocationData()` non riporta `address`, e
  `tests/Unit/DataTransferObjects/LocationDTOTest.php:65` asseriva
  `Assert::assertNull($locationData->address)` dopo il giro di andata e ritorno. Un test che
  certifica la perdita del dato invece di segnalarla.
- Il lavoro era gia' stato preparato: `tests/Unit/Datas/Issue146LocationDataCanonicalTest.php`
  esiste, dichiara `LocationData` canonica e ne fissa il contratto. Mancava solo la rimozione.

#### Decision Drivers

- `LocationData` e' l'unica con utilizzatori reali: la scelta la fanno i 41 import, non il gusto
- non si aggiungono campi che nessuno legge, nemmeno per «non perdere niente»
- una classe rimossa porta via il suo test: un test per la classe che resta
- il contratto della classe che resta deve essere gia' coperto prima di togliere le altre

#### Considered Options

- rimuovere le due copie e portare i chiamanti su `LocationData`
- fonderle, aggiungendo `city` e `country` a `LocationData`
- lasciare tutto e documentare quale usare

#### Decision Outcome

Chosen option: **rimuovere le due copie**, senza aggiungere campi.

`city` e `country` esistevano solo su `Datas\LocationDTO`, che nessun codice di produzione
istanziava: nessun dato li attraversa oggi. Portarli su `LocationData` avrebbe significato
aggiungere due proprieta' a una classe con 41 utilizzatori per conservare un'astrazione che non e'
mai stata usata. Quando serviranno si aggiungeranno, con il chiamante che le chiede. La terza
opzione — documentare quale usare — e' la ragione per cui ce n'erano tre.

##### Cosa e' stato fatto

- Rimossi `Modules/Geo/app/Datas/LocationDTO.php` e
  `Modules/Geo/app/DataTransferObjects/LocationDTO.php` (con la cartella
  `app/DataTransferObjects/`, che conteneva solo quel file).
- Rimossi i loro due test dedicati, `tests/Unit/Datas/LocationDTOTest.php` e
  `tests/Unit/DataTransferObjects/LocationDTOTest.php`, e con essi l'asserzione che difendeva la
  perdita di `address`.
- `tests/Unit/Datas/DatasTest.php`: il caso `LocationDTO can be instantiated` e' ora
  `LocationData e l unica DTO di posizione`, e oltre a costruire la DTO verifica che le due copie
  **non** esistano piu'. E' la rete che impedisce che tornino: `class_exists()` su un nome ritirato
  e' la forma piu' semplice di «questa strada e' chiusa».
- `tests/Unit/Datas/Issue146LocationDataCanonicalTest.php` resta il contratto della classe che vive.

##### Consequences

- Good, because una posizione ha un tipo solo, e un valore che passa fra due Action non puo' piu'
  perdere campi per la strada.
- Good, because `app/DataTransferObjects/` sparisce: resta una convenzione di cartella sola,
  `app/Datas/`.
- Neutral, because `city` e `country` non esistono piu' come concetto nel modulo. Nessun chiamante
  li leggeva; se serviranno, si aggiungono a `LocationData`.
- Bad, because i test non sono stati eseguiti in questo ambiente (vedi sotto): la verifica e'
  statica e sui riferimenti, non una corsa verde.

##### Confirmation

- `grep -rn "LocationDTO" --include=*.php --include=*.blade.php --include=*.json Modules Themes app config`,
  escluse le due definizioni e la documentazione: solo i tre test detti sopra. Dopo la rimozione e
  la correzione di `DatasTest.php` non resta nessun riferimento a codice che non esiste.
- `php -l` su `DatasTest.php`: pulito.
- **Non eseguiti: PHPStan e Pest.** Quando ho lavorato, `laravel/vendor/` era vuoto e
  `composer install` non arrivava in fondo (il proxy di rete rifiuta con 403
  `codeload.github.com`, da cui composer scarica gli archivi dei pacchetti GitHub; l'installazione
  dai sorgenti e' lenta ed e' in corso al centro). «Non verificato» e non «verde»: i quality gate
  li lancia il coordinatore quando l'ambiente e' pronto.

#### Blocker

Il primo criterio di #146 — una sola gerarchia territoriale, l'altra dichiarata morta e rimossa con
le sue migrazioni — **non** e' stato toccato qui, ed e' il piu' pesante dei tre: `states`,
`counties`, `places`, `place_types`, `locations`, `addresses`, `geonames_cap` da una parte, i
modelli Sushi dall'altra. Va deciso insieme al destino di `geonames_cap` (#144) e non si fa con una
rimozione a vista.


<a id="0400-config-letta-con-il-prefisso-giusto-65fcde49be"></a>

## La configurazione di Geo letta con il prefisso con cui e' registrata

Fonte `stories/0400-config-letta-con-il-prefisso-giusto.story.md` · stato review

<details><summary>Metadati della fonte</summary>

~~~yaml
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
~~~

</details>

Issue: [laraxot/module_quaeris_fila5#180](https://github.com/laraxot/module_quaeris_fila5/issues/180).
Fase BMAD: implementazione (Dev).

#### Context and Problem Statement

`XotBaseServiceProvider::registerConfig()` registra `config/config.php` come `geo.config.*`.
Quattordici chiavi (47 letture) cercavano `geo.*` e tornavano sempre null. I test impostavano la
stessa chiave sbagliata con `config([...])`, quindi restavano verdi. Con quale convenzione si
legge la configurazione del modulo?

#### Decision Drivers

- Un valore di configurazione deve potersi cambiare.
- Geo e' un modulo condiviso: la convenzione deve essere quella degli altri moduli.

#### Considered Options

- Leggere tutto da `geo.config.*`, il prefisso che il meccanismo di registrazione produce.
- Pubblicare `config/geo.php` e tenere le letture `geo.*`: un file per ogni progetto e due posti
  dove cercare.

#### Decision Outcome

Scelta: **`geo.config.*`**, come `quaeris.config.*`.

Chiavi lette ma assenti sotto ogni prefisso:

- `geo.google_maps.api_key` si legge da `geo.config.api_keys.google_maps`, per il controllo e per
  la richiesta di `GetGeocodingDataAction`.
- `geo.google_maps.language` e `.region`: aggiunte al file con i ripieghi di prima (`it`, `IT`).
- `geo.markers.types.default`: nessuna chiave aggiunta; `Place::getMapIcon()` restituisce null
  senza leggere una chiave assente (vedi `../chiavi-di-configurazione.md`).

##### Consequences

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

##### Confirmation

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
  `docs/progetto/stories/issue-180-geo-config-suite-db.story.md` (39 occorrenze,
  26 file, 2 valori distinti, valori mai ripetuti): rotazione da fare nelle
  console provider, qui solo dichiarazione. Nuova guardia
  `GeoApiKeysEnvOnlyTest`: nel modulo le api_keys vengono solo da env.


<a id="0430-test-dei-livelli-territoriali-relazione-e-comando-e01fc8552b"></a>

## Il test dei livelli territoriali usava una relazione che non c'e'

Fonte `stories/0430-test-dei-livelli-territoriali-relazione-e-comando.story.md` · stato review

<details><summary>Metadati della fonte</summary>

~~~yaml
updated: 2026-12-16
title: "STORY — Il test dei livelli territoriali usava una relazione che non c'e': ora legge level() e prova il comando con Artisan::call"
type: story
status: review
date: 2026-12-16
module: Geo
decision-makers:
qmd: "Geo territorial_levels TerritorialLevelMember level relation test Artisan::call geo:territory:import PHPStan"
related: [0040-issue-142-territorio-ato.story.md]
~~~

</details>

#### Context and Problem Statement

`TerritorialLevelTest` leggeva `$member->territorialLevel`, ma `TerritorialLevelMember` espone la
relazione `level()`: la proprieta' vale `null` e il test non poteva passare. Le due asserzioni nuove
sul comando (`--source`, laraxot/module_quaeris_fila5#142) non passavano PHPStan. Come si scrivono
perche' siano vere e analizzabili?

#### Decision Drivers

- PHPStan livello 10 senza baseline ne' ignore.
- Il model e' quello usato dal codice: non si aggiunge un alias solo per il test.

#### Considered Options

- Aggiungere al model una relazione `territorialLevel()`.
- Correggere il test: `level` e `Artisan::call()`.

#### Decision Outcome

Scelta: **correggere il test**, perche' un secondo nome per la stessa relazione resterebbe senza
chiamanti.

##### Consequences

- Buono, perche' nessun codice di produzione cambia.
- Cattivo, perche' il test del comando non controlla il messaggio stampato, solo codice di uscita e
  righe scritte.

##### Confirmation

`php -l`, Pint e PHPStan livello 10 sul file. Pest: scritto, non eseguito.


<a id="0540-perimetri-accettati-o-rifiutati-secondo-l-ordine-delle-righe-649be68230"></a>

## Lo stesso file di perimetri passava o non passava a seconda dell'ordine delle righe

Fonte `stories/0540-perimetri-accettati-o-rifiutati-secondo-l-ordine-delle-righe.story.md` · stato review

<details><summary>Metadati della fonte</summary>

~~~yaml
document_type: story
title: "STORY — Lo stesso file di perimetri passava o non passava a seconda di come erano ordinate le righe"
status: review
updated: 2026-12-16
module: Geo
qmd: "Geo TerritorialRowsValidator overlapsOther comune_already_in_level_of_type overlaps_other_version import tutto-o-niente ordine righe CSV perimetri ATO"
related:
  - 0062-livelli-territoriali-modelli-migrazioni-e-import-csv.story.md
  - 0053-perimetri-validi-alla-data-e-versione-del-catalogo.story.md
issues:
  - laraxot/module_quaeris_fila5#142
  - laraxot/module_quaeris_fila5#145
~~~

</details>

#### Context and Problem Statement

Spostare un comune da un ATO a un altro e' l'operazione piu' normale che ci sia su un perimetro: si
chiude l'appartenenza vecchia con `valid_to` e se ne apre una nuova dal giorno dopo. Due righe nello
stesso file.

`TerritorialRowsValidator::members()` costruiva la mappa delle appartenenze gia' in tabella e poi
scorreva le righe del file una per una, controllando per ciascuna la sovrapposizione contro quella
mappa. Ma una riga che **riscrive** un'appartenenza gia' esistente aggiornava la mappa solo quando
veniva il suo turno. Quindi:

- chiusura scritta sopra, apertura sotto: quando si controlla l'apertura la mappa contiene gia' il
  periodo chiuso, nessuna sovrapposizione, **file accettato**;
- apertura sopra, chiusura sotto: quando si controlla l'apertura la mappa contiene ancora il periodo
  **vecchio**, aperto e senza fine, quindi sovrapposizione, riga scartata con
  `comune_already_in_level_of_type`.

Misurato il 2026-12-16 eseguendo il validatore in isolamento (classe pura, nessun database):

```
chiusura prima   accettate=2 scartate=[]
apertura prima   accettate=1 scartate=[{"line":3,"reason":"comune_already_in_level_of_type"}]
```

Il danno non e' una riga in meno. `ImportTerritorialLevelsAction::report()` scrive solo se
`$rejected === []`: **una riga scartata ferma tutto il file**. Un perimetro corretto, con la fonte
dichiarata, veniva rifiutato per intero, e il messaggio diceva che un comune era gia' in un livello
di quel tipo — cosa vera solo fino al giorno prima, e proprio per la riga che il file stava
chiudendo. L'unico modo di capirlo era riordinare il foglio e riprovare.

Lo stesso difetto stava su `levels()`, con `overlaps_other_version` al posto dell'altro codice:
chiudere una versione di livello e aprire la successiva funzionava solo in un ordine.

#### Decision Drivers

- Un perimetro e' un fatto, non una sequenza: lo stesso insieme di righe deve dare lo stesso esito.
- L'import e' tutto-o-niente per scelta (un perimetro caricato a meta' e' un perimetro sbagliato che
  nessuno vede): proprio per questo un falso scarto costa l'intero file.
- La guardia anti-sovrapposizione non va ammorbidita: e' lei che impedisce di contare due volte un
  comune nella somma dei livelli di un tipo.

#### Considered Options

1. **Pre-passata che sostituisce i periodi riscritti dal file** prima di controllare le
   sovrapposizioni.
2. Caricare nella mappa tutte le righe del file e poi controllare: renderebbe l'esito indipendente
   dall'ordine anche fra due righe nuove in conflitto, ma scarterebbe **entrambe** invece della
   seconda, e si perderebbe quale riga segnalare.
3. Ordinare le righe per data prima di validare: non risolve (il conflitto e' fra file e tabella, non
   fra date) e cambia la numerazione delle righe nei messaggi di scarto.

#### Decision Outcome

Scelta la 1. Prima del ciclo di validazione, ogni riga del file la cui chiave compare gia' fra le
righe in tabella sostituisce il periodo di quella riga nella mappa. Il controllo di sovrapposizione
lavora quindi sullo stato che la tabella avra' **dopo** l'import, non su quello che aveva prima.

Resta «vince la prima» fra due righe **nuove** dello stesso file che si sovrappongono: quelle non
riscrivono niente, sono il file che contraddice se' stesso, e la seconda va segnalata con il suo
numero di riga perche' chi ha preparato il foglio sappia dove guardare.

La regola e il perche' stanno scritti su `overlapsOther()`, dove vive il confronto.

##### Consequences

- Chiudere e riaprire un'appartenenza o una versione di livello passa in qualunque ordine.
- Nessuna sovrapposizione reale diventa accettabile: il periodo sostituito e' quello dichiarato dal
  file, non uno piu' permissivo.
- `memberRecord()` / `levelRecord()` vengono chiamate due volte per riga. Sono funzioni pure senza
  I/O e il file di un perimetro ha l'ordine di grandezza dei comuni di un ambito: il costo non si
  misura, e il prezzo e' una pre-passata leggibile invece di una macchina a due fasi con i rifiuti da
  riordinare per numero di riga.

#### Verifica

- `TerritorialRowsValidatorTest`: tre test nuovi — membri nei due ordini, livelli nei due ordini, e
  la guardia che due righe nuove in sovrapposizione restano un errore del file con la riga giusta.
- Scenari eseguiti anche fuori da Pest, istanziando il validatore sul solo autoloader, perche' in
  questo ambiente Pest esce 1 senza stampare niente (story 225): esiti sopra.
- PHPStan sui file toccati: `[OK] No errors`. Pint: `passed`.

#### Cosa resta

I perimetri ATO veri e l'atto che li fonda (decisione #70): le tabelle restano vuote. Questa story
riguarda solo il giorno in cui quei dati arriveranno in un CSV.


<a id="0541-due-migrazioni-creavano-le-stesse-tabelle-territoriali-d71f60c219"></a>

## Due migrazioni creavano le stesse due tabelle territoriali

Fonte `stories/0541-due-migrazioni-creavano-le-stesse-tabelle-territoriali.story.md` · stato review

<details><summary>Metadati della fonte</summary>

~~~yaml
document_type: story
title: "STORY — Due migrazioni creavano le stesse due tabelle territoriali, e la seconda aggiungeva deleted_at di nascosto"
status: review
updated: 2026-12-16
module: Geo
qmd: "Geo territorial_levels territorial_level_members migrazioni duplicate tableCreate tableUpdate updateTimestamps soft delete deleted_at TerritorialLevelSchemaTest"
related:
  - 0062-livelli-territoriali-modelli-migrazioni-e-import-csv.story.md
  - 0110-livelli-territoriali-i-model-che-mancavano.story.md
issues:
  - laraxot/module_quaeris_fila5#142
  - laraxot/module_quaeris_fila5#145
  - laraxot/module_quaeris_fila5#81
~~~

</details>

#### Context and Problem Statement

Misurato il 2026-12-16 su `origin/dev` (`git ls-tree origin/dev`, non solo sul working tree):
`Modules/Geo/database/migrations/` conteneva **quattro** migrazioni di creazione per **due** tabelle.

| File | Tabella |
|---|---|
| `2026_12_11_000001_create_territorial_levels_table.php` | `territorial_levels` |
| `2026_12_15_000001_create_territorial_levels_table.php` | `territorial_levels` |
| `2026_12_11_000002_create_territorial_level_members_table.php` | `territorial_level_members` |
| `2026_12_15_000002_create_territorial_level_members_table.php` | `territorial_level_members` |

`TerritorialLevelSchemaTest` pretende esattamente una migrazione per tabella, e cercava i file con
`glob()`: ne trovava due e falliva. La guardia c'era gia' ed era giusta; mancava la bonifica.

Il guasto vero non e' il doppione in se'. `XotBaseMigration::tableCreate()` esce se la tabella
esiste, quindi la seconda creazione non crea niente e la migrazione **sembra** innocua. Ma il suo
`tableUpdate()` viene eseguito lo stesso, e passava `updateTimestamps($table, true)`: aggiungeva
`deleted_at` a tutte e due le tabelle. Nessuno dei due model usa `SoftDeletes`, quindi una
cancellazione resta **definitiva** mentre lo schema promette il contrario: chi guarda la tabella
crede di avere la storia e non ce l'ha. Ed e' il contrario esatto di come questi dati sono stati
progettati — una riga e' una **versione**, non si cancella, si chiude con `valid_to` (#145).

Le due coppie divergevano anche su altro: la 12_11 dichiara inline gli unique
`(type, code, valid_from)` e `(territorial_level_id, comune_code, valid_from)`, la 12_15 no (gli
unique arrivano dalle additive `000003`/`000004`); la 12_15 dei membri dichiara una chiave esterna
verso `territorial_levels` che la 12_11 non ha.

#### Decision Drivers

- Una tabella, una migrazione che la crea: e' la regola che la guardia gia' scritta pretende.
- Si tiene quella che su un database vuoto viene applicata davvero, altrimenti si cambia lo schema
  reale invece di togliere un doppione.
- Niente migrazioni distruttive: `deleted_at` dove e' gia' stato creato non si butta giu' qui.

#### Considered Options

1. **Tenere la coppia `2026_12_11_*` e togliere la `2026_12_15_*`.**
2. Tenere la 12_15 e togliere la 12_11: su un database vuoto la 12_11 gira per prima, quindi e' la
   12_15 a non aver mai creato nulla. Tenerla significherebbe promuovere a schema un file mai
   applicato, soft delete compreso.
3. Lasciare le quattro e allentare la guardia: toglie l'allarme, non il doppio `tableUpdate`.

#### Decision Outcome

Scelta la 1: rimossi `2026_12_15_000001_create_territorial_levels_table.php` e
`2026_12_15_000002_create_territorial_level_members_table.php`. Restano la coppia `2026_12_11_*` che
crea, e le additive `2026_12_15_000003`, `2026_12_15_000004`, `2026_12_16_000001` che aggiungono
`source` e gli unique con le loro guardie `hasColumn` / `hasIndex` — idempotenti, quindi valide sia
su un database vuoto sia su uno dove la 12_11 ha gia' girato.

A `TerritorialLevelSchemaTest` e' stata aggiunta la guardia che mancava: nessuna migrazione di queste
due tabelle accende il soft delete. Contare le migrazioni non bastava — e' il `tableUpdate` di un
doppione a fare il danno, non la sua esistenza.

##### Consequences

- Su un database vuoto lo schema non cambia: la 12_15 non creava niente.
- Su un database dove ha gia' girato, `deleted_at` resta in tabella. Non fa danno (nessun
  `SoftDeletes` sui model, quindi nessuna riga viene nascosta) e toglierla e' una migrazione
  distruttiva su dati che non sono nostri: va decisa da chi opera quel database, non qui.
- La chiave esterna `territorial_level_members.territorial_level_id -> territorial_levels.id`
  **non esiste** e non e' una perdita di oggi: con la 12_11 applicata per prima non e' mai stata
  creata. Resta aperta, vedi sotto.

#### Verifica

- `ls Modules/Geo/database/migrations/ | grep -i territor`: una creazione per tabella piu' le tre
  additive.
- `TerritorialLevelSchemaTest`: la guardia sul conteggio ora puo' passare, piu' il test nuovo sul
  soft delete.
- PHPStan sui file toccati: `[OK] No errors`. Pint: `passed`. Pest in questo ambiente esce 1 senza
  stampare niente (story 225), quindi non e' stato eseguito.

#### Cosa resta

La chiave esterna sulle appartenenze. Aggiungerla con una migrazione additiva richiede una guardia
«questa FK esiste gia'?» che su SQLite non si scrive con `hasIndex()` (SQLite non crea un indice
nominato per una chiave esterna), e i test girano anche su SQLite: una guardia che risponde sempre
«no» proverebbe ad aggiungerla a ogni esecuzione. Da decidere insieme alla connessione `geo` del
tenant quaeris, che e' l'altro residuo di #142.


<a id="0542-un-campo-cap-che-non-e-un-cap-assegnava-un-comune-56eb2fbc78"></a>

## Un campo CAP che non conteneva un CAP assegnava comunque un comune

Fonte `stories/0542-un-campo-cap-che-non-e-un-cap-assegnava-un-comune.story.md` · stato review

<details><summary>Metadati della fonte</summary>

~~~yaml
document_type: story
title: "STORY — Un campo CAP che non conteneva un CAP assegnava comunque un comune, con la fonte dichiarata"
status: review
updated: 2026-12-16
module: Geo
qmd: "Geo GetComuneByCapAction normalizeCap capTokens CAP cinque cifre isolate istat_code_outcome not_found copertura ISTAT gara"
related:
  - 0041-issue-144-cap-comune-resolver.story.md
issues:
  - laraxot/module_quaeris_fila5#144
  - laraxot/module_quaeris_fila5#138
~~~

</details>

#### Context and Problem Statement

`GetComuneByCapAction::normalizeCap()` prendeva le **prime cinque cifre** di qualunque sequenza
numerica trovata nell'input: `preg_replace('/\D+/', '', $cap)` e poi `substr(..., 0, 5)`.

Misurato il 2026-12-16 riproducendo la funzione in isolamento:

| input | prime cinque cifre | gruppo isolato di cinque cifre |
|---|---|---|
| `20091` | `20091` | `20091` |
| ` IT-20091 ` | `20091` | `20091` |
| `200911` | `20091` | nessuno |
| `20091/20100` | `20091` | nessuno (due) |
| `Via Roma 12, 35031` | `12350` | `35031` |

Le ultime tre righe sono il guasto. `200911` — una cifra di troppo battuta a mano — diventava
`20091` in silenzio. `Via Roma 12, 35031` — un indirizzo finito nel campo CAP, cosa che succede in
un import da CRM — diventava `12350`, che e' un CAP vero di un altro comune a centinaia di
chilometri. In nessuno dei due casi l'esito era `not_found`: era `unique`, con
`istat_code_source` valorizzato, cioe' un comune assegnato **con la fonte dichiarata**.

Il percorso dell'indirizzo testuale era gia' severo: `classifyAddress()` cerca
`(?<!\d)(\d{5})(?!\d)`, cioe' un gruppo di cinque cifre non attaccato ad altre cifre, e con due CAP
distinti risponde `ambiguous`. Le due strade dicevano cose diverse sullo stesso dato.

Perche' importa oltre il singolo contatto: `GetContactIstatClassificationAction` chiama
`classify($cap, $comuneNome, $indirizzo)` ogni volta che il campo CAP non e' nullo, e da li' escono
`istat_code` e `istat_code_outcome`, che sono i numeri con cui si dichiara la copertura territoriale
in gara (#138). Una copertura dichiarata su codici sbagliati e' peggio di una copertura bassa:
quella si vede.

#### Decision Drivers

- «Un valore non riconosciuto resta visibile come non classificato, non silenziosamente nullo» —
  e tanto meno silenziosamente **sbagliato**.
- Un CAP e' un CAP: cinque cifre, non le prime cinque di qualcosa.
- Una sola definizione di «qui dentro c'e' un CAP», valida sia per il campo CAP sia per
  l'indirizzo.

#### Considered Options

1. **Una sola regola, quella gia' severa di `classifyAddress()`**: il CAP e' il gruppo isolato di
   cinque cifre, e se ce n'e' piu' d'uno o nessuno non si assegna niente.
2. Pretendere che il campo contenga **solo** cinque cifre: rifiuterebbe ` IT-20091 ` e
   `20091 Bresso`, che oggi si risolvono e sono scritture legittime, e romperebbe un test esistente
   sulla normalizzazione del rumore.
3. Lasciare il troncamento e segnalare a valle: il dato sbagliato sarebbe gia' stato scritto nel
   contatto con una fonte, e a valle non si distingue piu' da uno giusto.

#### Decision Outcome

Scelta la 1. `normalizeCap()` usa ora `capTokens()`, estratta da `classifyAddress()` e condivisa
dalle due strade: restituisce i gruppi distinti di cinque cifre isolate, e il campo CAP si risolve
se e solo se ce n'e' esattamente uno. `classifyAddress()` chiama la stessa funzione, quindi la
regola e' scritta una volta sola.

##### Consequences

- `20091 Bresso`, ` IT-20091 `, `CAP 20091 (MI)` e `Via Roma 12, 20091` si risolvono (il primo e il
  secondo gia' prima, il quarto **adesso**: prima dava `12200`).
- `200911`, `020091`, `1220091`, `20091/20100` diventano `not_found`: nessun codice, esito visibile,
  risoluzione manuale possibile con `AssignContactIstatCodeManuallyAction`.
- La copertura ISTAT dichiarata puo' **scendere** rispetto a prima su dati reali. E' il punto: i
  codici che spariscono sono quelli che non avrebbero dovuto esserci.

#### Verifica

- Due test nuovi in `GetComuneByCapActionTest`: il campo che non contiene un CAP resta non
  classificato; il CAP si legge come gruppo isolato anche dentro altro testo.
- Nessun test esistente cambia esito: gli input gia' coperti (`''`, `abc`, `201`, ` IT-20091 `,
  `20091`, `20100`, `99999`, `09120`, `26834`) danno lo stesso risultato di prima, verificato
  riproducendo le due normalizzazioni a confronto.
- PHPStan sui file toccati: `[OK] No errors`. Pint: `passed`. Pest in questo ambiente esce 1 senza
  stampare niente (story 225), quindi non e' stato eseguito.

#### Cosa resta

La ricognizione su quali `attribute_*` portino oggi un dato territoriale per ciascun gestore resta
un'operazione sui dati di produzione (#138, #143): qui si e' solo tolto un modo di sbagliarla.


<a id="0762-territorio-ventidue-caselle-gia-vere-e-tre-dati-esterni-6ca582420f"></a>

## Territorio: ventidue caselle gia' vere, e tre dati esterni

Fonte `stories/0762-territorio-ventidue-caselle-gia-vere-e-tre-dati-esterni.story.md` · stato review

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Territorio: ventidue caselle gia' vere nel codice, e i tre dati che restano fuori dal repository"
document_type: story
status: review
date: 2026-12-17
updated: 2026-12-17
module: Geo
issues:
  - laraxot/module_quaeris_fila5#138
  - laraxot/module_quaeris_fila5#142
  - laraxot/module_quaeris_fila5#143
  - laraxot/module_quaeris_fila5#144
  - laraxot/module_quaeris_fila5#145
  - laraxot/module_quaeris_fila5#146
  - laraxot/module_quaeris_fila5#81
related:
  - ../adr/0009-livelli-territoriali-piatti-con-appartenenza-e-validita.md
  - ../../../Quaeris/docs/adr/0251-chiave-territoriale-istat-e-inventario-attributi.md
qmd: "territorio 138 142 143 144 145 146 81 riconciliazione caselle istat_code provenienza esito cap comune geonames eliminata catalogo impronta sha256 perimetri alla data gerarchia unica soglia riservatezza 130 perimetri ato 70"
~~~

</details>

#### Context and Problem Statement

Le sette issue del territorio dichiaravano percentuali fra il 75% e il 97%, con 26 caselle
aperte fra «Cosa serve». Diverse note di correzione del 15 dicembre dicevano gia' che il corpo
era invecchiato, ma **le caselle erano rimaste vuote**: chi legge l'issue vede le caselle, non
le note. Serviva verificare ciascuna sul codice di oggi e spuntare quelle gia' vere, con
l'evidenza accanto, senza proporre nessuna chiusura.

#### Decision Drivers

* Una casella vuota su una cosa fatta fa sottostimare lo stato; una spuntata su una cosa non
  fatta e' una dichiarazione falsa in un documento di gara.
* I numeri di riga nei corpi delle issue sono invecchiati: vanno rimisurati, non ricopiati.
* Un grep negativo prova l'assenza della stringa, non della cosa.
* Perimetro: `Modules/Geo/**` e `Modules/Quaeris/app/Actions/Territory/**`.

#### Considered Options

* Fidarsi delle note di correzione del 2026-12-15 e spuntare di conseguenza.
* Rimisurare ogni casella sui file di oggi (migrazioni, model, Action, chiamanti, guardie) e
  spuntare solo con riferimento verificato.
* Riscrivere i corpi delle issue allineandoli al codice.

#### Decision Outcome

Chosen option: "rimisurare e spuntare con riferimento verificato", lasciando i corpi
intoccati tranne le caselle, because le note di correzione erano giuste ma non sempre
complete, e due riferimenti su tre erano da aggiornare.

**Spuntate 22 caselle su 26**, con l'evidenza nei commenti. Le piu' significative:

- **#138** (4 su 5): `contacts.istat_code` `string(6)` nullable **con indice**; chiave decisa e
  motivata nell'ADR `0251-chiave-territoriale-istat-e-inventario-attributi.md`; `Geo` dichiarato in
  `Quaeris/module.json` (e non in `composer.json`, con la ragione scritta); «non classificato»
  che resta visibile grazie a `istat_code_source`/`istat_code_outcome` e a
  `quaeris:istat-coverage`, che non conta mai come classificato un codice fuori catalogo.
- **#142** (3 su 4): le due tabelle con il tipo come **dato**; il pivot che ammette piu' livelli
  per lo stesso comune, con l'errore nominato quando due unita' dello stesso tipo valgono alla
  stessa data; il comune non assegnato visibile da tre strade, fra cui il comando
  `geo:territory:unassigned`.
- **#143** (3 su 4): il campo nel contratto OpenAPI con pattern **ed esempio** (`"028060"`);
  la validazione contro il catalogo ai tre ingressi; nessun campo chiesto al rispondente,
  perche' la classificazione e' server-side per costruzione.
- **#144** (4 su 4): la regola CAP → comune **ora ha chiamanti** (tre ingressi via
  `GetContactIstatClassificationAction`); `geonames_cap` eliminata, con una guardia che
  impedisce il ritorno; l'esito tracciato come coppia provenienza+esito invece che come
  punteggio; nessuna chiamata esterna, dichiarata in entrambe le Action.
- **#145** (4 su 4): validita' su entrambe le tabelle; data di riferimento nelle query;
  versione del catalogo come impronta SHA-256 citata nell'export e nell'aggregazione; e il
  test di non-regressione che chiedeva esattamente quello che chiedeva la casella.
- **#146** (3 su 4): una sola `LocationData`, un solo test, e **un solo punto che decide il
  catalogo** — `Comune::getJsonFile()` ora delega a `GetItalianMunicipalitiesPathAction`.
- **#81** (1 su 1): aggregazione per comune e per livello presente **sia** nella dashboard
  (widget registrato in `Dashboard.php:141-142`) **sia** nell'export (tipo
  `xls_answers_by_territory`).

**Le quattro caselle rimaste non sono implementabili da qui**, e sono tre dati esterni:

1. l'inventario `attribute_* -> comune` per gestore (#138, #143): esce da
   `quaeris:backfill-istat-code` lanciato sui dati veri; sul fixture `contacts` ha 0 righe;
2. i perimetri ATO reali con la fonte dichiarata e la data da cui valgono (#142, e la
   discussione #70): l'import c'e' (`geo:territory:import`, in prova e tutto-o-niente), la
   tabella nasce vuota **per correttezza**;
3. il censimento dei lettori legacy in produzione e negli altri progetti che montano Geo
   (#146): senza quello, cancellare le sei tabelle dell'altra gerarchia e' irreversibile a
   scatola chiusa. Il censimento di `app/` e' gia' fatto e congelato in una guardia.

Non e' stata proposta nessuna chiusura. #81, #144 e #145 hanno ora zero caselle vuote, e nei
commenti e' scritto a chiare lettere che non significa chiudibili: su #81 mancano la soglia di
riservatezza (#130, decisione con Viveracqua: con `null` l'aggregazione e' **spenta**) e i
perimetri (#70); su #144 mancano la migrazione applicata in produzione e il backfill dei dati
storici.

##### Consequences

* Good, because la lettura delle sette issue ora corrisponde al codice: chi apre #144 non legge
  piu' «zero chiamanti» con quattro caselle vuote sotto.
* Good, because tre riferimenti di riga sbagliati sono stati rimisurati e corretti nei commenti
  (`CreateContactsRequest.php:241` e non `:84`, `CreateContactFromArrayAction.php:177` e non
  `:78`, `ContactImporter.php:137` e non `:85`).
* Bad, because una spunta e' un giudizio dichiarato: quella sulla versione del catalogo (#145)
  vale per l'impronta citata negli export, mentre `source` e `reference_date` del
  `.meta.json` restano `null`. E' scritto nel commento, e togliere la `x` resta una scelta
  legittima.
* Neutral, because i corpi restano invecchiati nelle parti che non sono caselle: non sono state
  toccate per non sovrascrivere il lavoro delle altre corsie.

##### Confirmation

PHPStan sul perimetro: sette errori trovati in tre test di Geo e chiusi alla radice —
cinque `assertTrue(true)` dentro un `catch` (una riga vera comunque, che non provava il
rifiuto: ora l'eccezione catturata si asserisce con `assertInstanceOf`, mantenendo il
messaggio con l'esadecimale) e due cast da `mixed` nelle catture di
`preg_replace_callback` (ora lette con `is_string`, come il callback gemello dello stesso
file). Dopo le correzioni: `[OK] No errors`; Pint sui tre file: `passed`. Nessuna
soppressione. **Pest non e' eseguibile in questa corsia** (story 225): nessun esito di test
dichiarato.


<a id="3500-censimento-tabelle-territoriali-legacy-83baa8ca2c"></a>

## 3500 — Censimento delle tabelle territoriali legacy

Fonte `stories/3500-censimento-tabelle-territoriali-legacy.story.md` · stato review

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Censimento in sola lettura delle tabelle territoriali legacy prima di un drop"
document_type: story
status: review
date: 2026-12-17
module: Geo
issues: [146]
updated: 2026-12-17
~~~

</details>

Issue: laraxot/module_quaeris_fila5#146, voce «una gerarchia territoriale sola».

#### Contesto

La decisione D46 (opzione B, commit `490ae10f6c`) ha tolto il codice di `State` e `County`
(modelli, policy, factory, seeder) e ha lasciato le tabelle `states` e `counties` con le loro
migrazioni. Il residuo dichiarato: «eventuale drop delle tabelle dopo verifica dati in
produzione». La verifica non si fa da qui, ma lo strumento per farla si'.

Prova che nessun altro progetto legge `State`/`County` (ricerca di codice GitHub
nell'organizzazione `laraxot`, 2026-12-17): `"Modules\Geo\Models\State"`,
`"Modules\Geo\Models\County"`, `"Models\State;"`, `"Models\County;"` danno 25 risultati
ciascuna, **tutti dentro `laravel/Modules/Geo/`** delle copie del modulo (laravelpizza.com,
base_workorder_fila5, base_predict_fila5, base_fixcity_fila5, base_techplanner_fila5):
policy, factory, seeder, migrazioni e test del modulo stesso. `State::query` e
`County::query`: zero risultati. Limiti: solo repository indicizzati, branch di default,
niente database.

#### Cosa fa

- `Modules\Geo\Actions\Territory\CensusLegacyTerritorialTablesAction`: per `states` e
  `counties` (candidate) e per `places`, `place_types`, `locations`, `addresses` (contesto,
  dominio indirizzi per D46) dice se la tabella esiste, quante righe ha, quante cancellate
  logicamente e l'ultima modifica. Solo letture.
- Verdetto: `assente`, `vuota`, `contiene dati`, `non leggibile`, `in uso (dominio indirizzi)`.
  Un conteggio non letto non diventa mai `vuota`; una riga con `deleted_at` conta come dato.
- Comando `php artisan geo:legacy-tables-census [--connection=geo] [--json]`. Esce con 1 solo se
  una tabella candidata non si legge (censimento non fatto).

#### Cosa non fa

Non cancella niente e non propone il drop: lo decide il responsabile del modulo Geo, in ogni
installazione, dopo questo controllo. Le migrazioni restano additive.

#### Verifica

`tests/Unit/Territory/Issue146LegacyTablesCensusTest.php`: verdetti, nessuna scrittura nel
codice, registrazione in `_components.json`. **Scritti, non eseguiti** (PHP 8.3 in sessione,
PHPUnit vuole 8.4; CI ferma). `php -l` pulito.


<a id="issue-142-fonte-perimetro-appartenenze-750c344902"></a>

## #142 — Livelli ATO configurabili: fonte dichiarata su tutto il perimetro

Fonte `stories/issue-142-fonte-perimetro-appartenenze.story.md` · stato review

<details><summary>Metadati della fonte</summary>

~~~yaml
updated: 2026-12-16
title: "STORY — #142: la fonte del perimetro anche sulle appartenenze, e il comando che non esisteva"
type: story
status: review
date: 2026-12-16
module: Geo
issue: https://github.com/laraxot/module_quaeris_fila5/issues/142
related: [0040-issue-142-territorio-ato.story.md, 0044-issue-81-territorio-comune-ato.story.md, 0042-issue-145-validita-temporale-perimetri.story.md, 0043-issue-146-geo-consolidation.story.md]
qmd: "Geo ATO territorial_levels territorial_level_members source geo:territory:import module_dir GeoServiceProvider"
~~~

</details>

#### Contesto (BMAD, ripresa)

#142 era al 75% (3/4 criteri, commento 16/12): tabella livelli con tipo come dato, pivot
comune -> livello con piu' livelli per comune, comuni non assegnati visibili. Manca il quarto:
perimetri ATO reali e fonte (discussione #70, input Viveracqua/ente d'ambito). Nessun perimetro
inventato: le tabelle restano vuote. Limite noto dichiarato nel commento: «se il file risulta
`unchanged`, `--source` non viene scritta sulle righe gia' presenti».

Verificando quel limite sul codice sono emersi tre guasti che tenevano il caricamento non
eseguibile o non difendibile, tutti riprodotti con test prima della correzione:

1. **`geo:territory:import` non esisteva.** `GeoServiceProvider` non dichiara `$module_dir`
   (ogni altro modulo lo fa): la base `XotBaseServiceProvider` usa il suo `__DIR__` e registra
   comandi e migrazioni di **Xot** invece di Geo. `Artisan::call('geo:territory:import')` ->
   `CommandNotFoundException`.
2. **Le appartenenze non avevano fonte.** Il livello dichiarava `source`, ma il perimetro vero
   e' comune -> ATO: un file `members --apply` poteva spostare un comune senza `--source` e
   senza lasciare scritto in base a quale atto.
3. **Import `members` esplodeva su MySQL** appena esistevano appartenenze: `id` e
   `territorial_level_id` arrivano stringa da PDO e `TerritorialRowsValidator::memberKey(int)`
   riceveva stringa (`TypeError`). I test puri del validator usano int sintetici e non lo vedevano.

#### Decisione

- `GeoServiceProvider`: `protected string $module_dir = __DIR__;` (pattern di tutti i moduli).
  Registra comandi e migrazioni Geo; nessun altro comportamento cambia.
- Migrazione additiva `2026_12_16_000001_add_source_to_territorial_level_members_table`:
  `territorial_level_members.source` nullable, `fillable` e docblock sul model. Le righe
  esistenti restano senza fonte finche' chi le ha caricate non la dichiara.
- Comando fail-closed: `--apply` richiede `--source="ente, atto, data"` per **entrambi** i
  formati (`levels` e `members`), non solo per i livelli.
- Fonte nuova su riga identica = `update`, non `unchanged` (validator, livelli e membri):
  rilanciare lo stesso file con la fonte la scrive sulle righe gia' caricate; stessa fonte =
  davvero `unchanged`; senza fonte la correzione non cancella quella scritta. Chiude il limite
  noto del commento 16/12.
- Cast `(int)` su `id`/`territorial_level_id` in `ImportTerritorialLevelsAction` quando legge
  le righe esistenti per il validator.
- Isolamento test: lo schema di test si crea con DDL, su MySQL commit implicito che rompe il
  rollback di `DatabaseTransactions`; le fixture A1 restavano e il secondo giro della suite
  moriva sull'unique. `TerritorialLevelTest::beforeEach` svuota le due tabelle (solo fixture
  sintetiche) dopo aver assicurato lo schema.

#### Verifica (misurata, worktree swarm-142)

- Pest mirato territorio Geo: **46 passed (118 asserzioni)** —
  `TerritorialLevelTest` (7, inclusi fonte su righe esistenti, membri con fonte, comando senza
  `--source` rifiutato per entrambi i formati), `TerritorialRowsValidatorTest` (27, inclusi
  source-only update), `TerritorialCsvTest` (5), `ResolvePerimeterAtDateActionTest` (7).
  Rilanciato `TerritorialLevelTest` da solo: 7 passed (ripetibilita' dopo la pulizia fixture).
- `php -l` pulito sui 9 file PHP toccati; Pint `--test` PASS 9 file; PHPStan (config di
  progetto) `[OK] No errors` sui file toccati.
- Non toccato, gia' noto: `TerritorialLevelSchemaTest` segnala le due migrazioni di creazione
  doppie `2026_12_11`/`2026_12_15` (bonifica #181, migrazioni forse gia' eseguite).

#### Residuo (invariato, esterno)

Perimetri ATO reali (codice ISTAT -> ATO) e atto che li fonda: li procura chi tiene i rapporti
con Viveracqua (discussione #70). Si caricano con
`geo:territory:import levels|members <file> --apply --source="ente, atto, data"`, prima in
prova senza `--apply`. Completamento #142: **75% (3/4 criteri)** — il quarto non e' codice.

#### Secondo giro (2026-12-16): perimetri aggirabili chiusi in codice

QA avversaria sul caricamento, tre varchi riprodotti con test prima della correzione:

1. **La guardia sulla fonte stava solo nel comando.** `ImportTerritorialLevelsAction`
   e' pubblica e queueable: con `apply=true` e `source=null` scriveva livelli e
   appartenenze senza fonte, aggirando `--source` obbligatoria. Ora l'Action stessa
   rifiuta (`InvalidArgumentException`, fail-closed); la prova senza `--apply` resta
   libera senza fonte. Conseguenza dichiarata: anche una correzione ridichiara la
   fonte (prima una correzione senza fonte la conservava in silenzio); i due test che
   usavano quella strada sono stati aggiornati, la riga storica senza fonte si simula
   scrivendola diretta.
2. **File vuoto o solo intestazione = successo a vuoto.** `TerritorialCsv::parse`
   tornava `rows=[]`, `rejected=[]` e il comando rispondeva SUCCESS «0 da creare»:
   un perimetro troncato sembrava caricato. Ora scarto esplicito `empty_file`.
3. **Colonna duplicata in intestazione** sovrascriveva in silenzio il primo valore
   col secondo. Ora scarto `duplicate_column:<nome>`, tutto-o-niente come il resto.

Prove (worktree swarm-143b da `laraxot/dev` `1be202ae56`): rosso prima (3 failed),
poi territorio Geo (`TerritorialCsvTest`, `TerritorialLevelTest`,
`TerritorialRowsValidatorTest`, `ResolvePerimeterAtDateActionTest`):
**49 passed (134 assertions)**. Pint e PHPStan puliti sui file toccati.

Residuo invariato ed esterno: perimetri ATO reali e atto che li fonda (discussione
#70); tabelle vuote, nessun perimetro inventato. **Completamento #142: 75% (3/4
criteri)** — questi erano varchi sul quarto criterio, non il quarto criterio.

#### Terzo giro (2026-12-16): fonte travestita e identita' del livello senza maiuscole

QA avversaria su perimetri e fonte, varchi riprodotti con test rossi prima
(14 failed), poi chiusi:

1. **Fonte travestita.** La fonte era obbligatoria ma bastava un carattere:
   `--source="-"`, `n/a`, `...`, il solo anno o il solo ente scrivevano un
   perimetro con una dichiarazione vuota. La forma documentata e' (ente,
   atto, data): ora `ImportTerritorialLevelsAction::sourceIsDeclared()`
   esige almeno un nome e un anno, nell'Action (anche in prova se la fonte
   viene passata, cosi' si scopre prima di scrivere) e nel comando con
   errore leggibile. La verita' della dichiarazione resta di chi la firma.
2. **Livello gemello per maiuscole.** Il tipo si normalizzava minuscolo, il
   codice no: `ato;A1` e `ato;a1` creavano due livelli, le versioni
   sovrapposte in maiuscole diverse non si vedevano e i membri si
   agganciavano a seconda della maiuscola digitata. L'identita' (tipo,
   codice) si confronta ora senza maiuscole in validator e resolver
   (duplicato normalizzato respinto, riscrittura aggiorna la riga esistente
   conservandone la forma, membri agganciano lo stesso livello).
3. **Comune assegnato e non assegnato insieme.** Una appartenenza scritta a
   mano con comune `1001` usciva dal resolver con chiave `1001`, mentre
   catalogo, aggregazione e comuni non assegnati cercano `001001`: il comune
   risultava in un ATO e insieme fra i non assegnati. Chiavi e liste del
   resolver e `ListUnassignedComuniAction::diff()` ora sono canoniche a sei
   cifre; anche il tipo chiesto al resolver (`ATO`) trova `ato` su SQLite.

Prove (worktree swarm-143c da `laraxot/dev` `e702e581c2`): rosso prima
(14 failed, tutti nuovi), poi suite territorio Geo+Quaeris con gara
istat/allowlist/coverage: **231 passed (552 assertions)**; nessuna regressione
su ordine righe/versioni sovrapposte (#145) ne' CAP severo (#144). Pint e
PHPStan puliti sui file toccati, nessuna baseline alzata.

Residuo invariato ed esterno: perimetri ATO reali e atto che li fonda
(discussione #70); tabelle vuote, nessun perimetro inventato, caricamento
fail-closed pronto con fonte dichiarata per intero. **Completamento #142:
75% (3/4 criteri)** — varchi sul quarto criterio, non il quarto criterio.
Non chiudibile da codice.

#### Quarto giro (2026-12-17): fonte intera, CSV allowlist, membri non orfani

QA avversaria, varchi riprodotti con test rossi prima, poi chiusi:

1. **Segnaposto con anno appeso.** `n/a 2020`, `x 2020`, `TBD 2026`,
   `da definire 2026`, anno futuro e caratteri di controllo passavano il
   controllo nome+anno del terzo giro. `sourceIsDeclared()` ora esige un
   nome di almeno tre lettere, anno non futuro, niente
   parole-segnaposto ne' caratteri di controllo.
2. **Colonna ignota persa in silenzio.** Una colonna `fonte` per riga
   veniva ignorata. L'intestazione CSV e' un'allowlist: colonna ignota =
   scarto `unknown_column:<nome>` tutto-o-niente.
3. **Chiusura che orfana i membri.** Accorciare un livello sotto le
   appartenenze gia' caricate le escludeva dal resolver senza scarto.
   Ora e' `members_outside_level_validity`: prima si chiudono i membri,
   poi il livello. Un membro gia' fuori prima non blocca una riscrittura
   che non accorcia.

Story di giro (modulo Quaeris):
`0697-campo-territoriale-perimetri-qa-avversaria-quarto-giro-143-142`.

Residuo invariato ed esterno: perimetri ATO reali e atto (discussione
#70), tabelle vuote, nessun perimetro inventato. **Completamento #142:
75% (3/4 criteri)**. Non chiudibile da codice.


<a id="issue-145-perimetri-sovrapposti-fail-closed-904b9fea4f"></a>

## Story — Sovrapposizioni territoriali: errore esplicito, mai scelta silenziosa

Fonte `stories/issue-145-perimetri-sovrapposti-fail-closed.story.md` · stato implemented-local

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Issue #145 — perimetri sovrapposti alla data: il resolver fallisce chiuso (REQ-12)"
issue: https://github.com/laraxot/module_quaeris_fila5/issues/145
status: implemented-local
date: 2026-12-16
owner: Geo
~~~

</details>

#### BMAD

- **Analyst**: i criteri REQ-12 (valid_from/valid_to su livelli e pivot, data di riferimento
  nelle aggregazioni, catalog_version in export, non-regressione) sono gia' in codice su dev
  (#142/#143 integrati). Il buco residuo chiudibile da codice era avversario: righe gia' in
  tabella con un comune in due livelli dello stesso tipo alla stessa data (correzione
  retroattiva, scrittura manuale, import aggirato) venivano risolte in silenzio —
  `AggregateRespondentsByTerritoryAction::chains()` prende il primo livello, `comuniByLevel()`
  contava il comune in entrambi.
- **PM**: nessun dato esterno introdotto, nessun perimetro inventato, tabelle restano vuote
  finche' l'ente non fornisce elenco ATO e mappa comune->ATO. Comportamento spento di
  default nel senso che senza dati validi non si produce nessun numero.
- **Architect (fail-closed)**: l'invariante "dentro un tipo i livelli sono una partizione"
  valeva solo in import (`TerritorialRowsValidator`). Ora vale anche in lettura, in un solo
  punto (`ResolvePerimeterAtDateAction::assertUnambiguous`), chiamato da `filterAtDate()`,
  `comuniByLevel()` e `levelsByComune()`. Tipi diversi per lo stesso comune restano
  legittimi; sovrapposizioni fuori dalla data di riferimento non bloccano.
- **Dev**: `InvalidArgumentException` con comune, tipo e codici in conflitto (codici ISTAT
  pubblici, nessuna PII). Nessuna migrazione, nessuna modifica a import/export.
- **QA avversaria**: test rossi prima (comune in due ATO, due versioni sovrapposte dello
  stesso livello, appartenenza duplicata nelle viste aggregate) poi verdi; caso legittimo
  tipi diversi coperto. Validita' retroattiva: una riga chiusa/aperta correttamente non
  sposta le date passate (test di non-regressione esistente, ancora verde).

#### Residui non chiudibili da codice

Elenco ATO ufficiale e mappa comune->ATO (ente d'ambito/Viveracqua), migrazioni eseguite su
DB reale, connessione `geo` nel tenant quaeris, policy sulle correzioni retroattive
(chi approva una riscrittura di valid_to su una versione esistente). Issue non chiudibile
al 100% finche' mancano dati ufficiali caricati e provati su ambiente reale.
