---
created: 2026-12-24
title: "Geo in breve: decisioni, regole e contratti"
document_type: synthesis
module: Geo
status: active
updated: 2026-12-24
qmd: "geo sintesi decisioni regole contratti comuni istat ambiti territoriali geocodifica mappe osm"
issues:
  - "https://github.com/laraxot/module_geo_fila5/issues/47"
---

# Geo in breve

Da leggere per prima. Riassume ciò che vale oggi, controllato sul codice il 24 dicembre 2026.
I dettagli stanno nei contratti e negli ADR collegati. Se questa pagina e il codice divergono, vale il codice.

## Che cosa fa

Geo possiede il catalogo dei comuni italiani, gli ambiti territoriali (ATO, distretti, bacini) con le loro date, la
geocodifica degli indirizzi e i componenti di mappa. In questo repo lo usa soprattutto Quaeris, e quasi solo per comuni
e ambiti: le Action di geocodifica non hanno chiamanti fuori dal modulo.

| Serve | Punto di ingresso |
|---|---|
| Validare o normalizzare un codice ISTAT | `Rules\ComuneIstatCode`, anche `ComuneIstatCode::canonicalDigits()` |
| Trovare il comune da CAP, nome o indirizzo | `GetComuneByCapAction` |
| Elencare i comuni per regione e provincia | `Territory\ListComuniHierarchyAction` |
| Sapere quale versione del catalogo è in uso | `Territory\GetComuniCatalogVersionAction` |
| Sapere a quale ambito appartiene un comune a una data | `Territory\GetPerimeterAtDateAction` |
| Importare ambiti e appartenenze da CSV | `geo:territory:import`, `Territory\ImportTerritorialLevelsAction` |
| Geocodificare un indirizzo | `GetAddressDataFromFullAddressAction` |
| Distanza in linea d'aria | `Distance\CalculateGeoDistanceAction` |

`GetComuneByCapAction` non chiama servizi esterni. Il suo esito è `unique`, `ambiguous` o `not_found`: con un CAP
condiviso da più comuni non sceglie a caso. Gli altri moduli usano anche i modelli `Comune`, `TerritorialLevel` e
`TerritorialLevelMember` e le classi `Support\ValidityPeriod` e `Support\TerritorialRowsValidator`.

Il pannello Geo contiene la dashboard con la mappa, indirizzi, luoghi e impostazioni.

| Comando | Effetto |
|---|---|
| `geo:territory:import {levels o members} {file}` | prova l'import; scrive solo con `--apply` e `--source=` |
| `geo:territory:unassigned {tipo}` | elenca i comuni senza ambito alla data indicata |
| `geo:legacy-tables-census` | conta le righe delle tabelle vecchie, in sola lettura |

| Rotta | Limite al minuto | Risposte particolari |
|---|---|---|
| `GET /api/geo/tiles/osm/{z}/{x}/{y}.png` | 1200 | 404 fuori griglia, 502 senza tile |
| `GET /api/geo/nominatim/{search o reverse}` | 30 | 422 parametri, 429 occupato, 502 a monte, 503 spento |
| `POST /api/geo/location-reports` | 20 | 204; scrive un log senza coordinate né IP |

## Regole

1. I componenti di mappa sono elementi Lit in light DOM e proteggono il nodo della mappa con `guard`
   ([ADR 0001](../adr/0001-map-components-lit-light-dom.md)).
2. La geocodifica prova prima il fornitore scelto con `GEO_DRIVER`, poi gli altri in ordine fisso: Google, Photon,
   Nominatim, Bing, HERE, Mapbox, OpenCage ([ADR 0002](../adr/0002-geocoding-preferred-provider-with-fallback.md)).
3. Il browser chiede tile e ricerche OSM al proxy del modulo, che rispetta i limiti di OSMF
   ([ADR 0003](../adr/0003-osm-proxy-tile-nominatim.md), [contratto](../contracts/osm.md)).
   In Quaeris non accade: vedi le trappole.
4. Le integrazioni sono Action: `app/Services` non esiste ([ADR 0004](../adr/0004-no-service-geo-integrations.md)).
5. Dopo un rilascio la cache delle rotte va rigenerata, altrimenti il proxy può mancare
   ([ADR 0005](../adr/0005-route-cache-includes-proxy.md)).
6. La posizione dell'utente si chiede con la strategia comune in `geolocation-strategy.js`
   ([ADR 0006](../adr/0006-mobile-geolocation-strategy.md)).
7. Una ricerca per chiave si chiama `Get{Entità}By{Chiave}Action`, non `Resolve*`
   ([ADR 0008](../adr/0008-get-by-vs-resolve-naming.md), [ADR 0016 di Xot](../../../Xot/docs/adr/0016-action-names-get-not-resolve.md)).
8. Gli ambiti sono livelli piatti; ogni livello e ogni appartenenza ha le sue date di validità
   ([ADR 0009](../adr/0009-livelli-territoriali-piatti-con-appartenenza-e-validita.md)).
9. L'import scrive tutto o niente, non cancella righe e pretende una fonte con nome e anno. Prima i livelli, poi i membri.

La validità temporale del catalogo dei comuni ([ADR 0007](../adr/0007-validita-temporale-catalogo-geografico.md)) è solo
una proposta. Non va trattata come regola.

## Dati e configurazione

- I modelli su database usano la connessione `geo`. Se il tenant non la dichiara, coincide con quella predefinita.
- `territorial_levels` è unica per tipo, codice e `valid_from`; `territorial_level_members` per livello, `comune_code` e
  `valid_from`. `valid_to` è compreso nel periodo; vuoto significa ancora valido. `arera_class` la scrive Quaeris, non il CSV.
- `addresses` si lega al possessore con `model_type` e `model_id`. `administrative_area_level_3` è il comune, `_2` la
  provincia, `_1` la regione. Le altre tabelle sono `locations`, `places`, `place_types`, `states` e `counties`.
- `Comune`, `Region`, `Province` e `Locality` non hanno una tabella: leggono `resources/json/comuni-istat.json`,
  7.904 comuni al 1° gennaio 2020. Fusioni e codici successivi mancano.
- Il codice ISTAT è una stringa di sei cifre. In 7.534 comuni comincia per zero: convertirlo in intero lo rompe.
- La configurazione si legge da `geo.config.*`. Variabili: `GEO_DRIVER`, `GOOGLE_MAPS_API_KEY`, `BING_MAPS_API_KEY`,
  `MAPBOX_API_KEY`, `HERE_API_KEY`, `OPENCAGE_API_KEY`, `LOCATIONIQ_API_KEY`, `OPENWEATHER_API_KEY`,
  `GEO_MAP_DEFAULT_LAT`, `_LNG` e `_ZOOM`, `GEO_OSM_CONTACT`, `GEO_NOMINATIM_ENABLED`.
- I tipi di ambito ammessi stanno in `geo.config.territory_perimeters`; quelli del progetto in `custom_types`.
- Le tile restano sul disco `local` almeno 7 giorni. Le risposte Nominatim del proxy restano in cache 30 giorni, con una
  richiesta al secondo per tutta l'applicazione.

## Trappole

- Nessun layout di questo repo dichiara `data-geo-tile-url` e `data-geo-nominatim-url`: il browser ripiega sui server
  pubblici di OSM, contro l'ADR 0003. `geo-map-widget.js` e altri file JavaScript hanno quell'indirizzo scritto nel codice.
- Le chiamate a Nominatim fatte dal server non passano dal proxy: ne ignorano limite, cache e spegnimento.
- `GetAddressDataFromFullAddressAction` non avvisa l'utente: chi chiama riceve `null` e legge i motivi da `getErrors()`
  sulla stessa istanza.
- Le tre colonne di area contengono il codice ISTAT se l'indirizzo viene dal form, il nome se viene da una mappa. Per
  mostrarle usare `Address::areaName()` o `GetAreaNameAction`, mai il valore grezzo.
- `GetCoordinatesByAddressAction` ignora `GEO_DRIVER` e ha un suo ordine di fornitori.
- `UpdateCoordinatesFromAddressAction` scrive `latitude` e `longitude`, ma `Location` ha `lat` e `lng`.
- `GetRegionsAction`, `GetProvincesAction`, `GetCitiesAction`, `GetCapAction` e `LoadGeoHierarchyAction` si aspettano una
  radice `regions` che il catalogo non ha, e falliscono con un'eccezione. Usare `ListComuniHierarchyAction`.
- `GeocodeAddressAction` lancia sempre un'eccezione. `GetGeocodingSuggestionsAction` e `GetMapMarkersAction` restituiscono
  liste vuote, quindi statistiche ed esportazioni della mappa sono vuote.
- Nelle colonne di `addresses` il livello 1 è la regione, il 2 la provincia, il 3 il comune. Fino al 24/12/2026
  `HasAddress` e `Address::toSchemaOrg()` leggevano un livello di troppo (#1314).
- `FilterCoordinatesInRadiusAction` misura metri su strada, non chilometri in linea d'aria, e chiama Google Distance
  Matrix, a pagamento. Un punto senza percorso resta fuori dal raggio.
- `Comune` non è in sola lettura: creare un record dal modello riscrive il file del catalogo.
- `GetPerimeterAtDateAction` lancia un'eccezione se due ambiti si sovrappongono. Con le tabelle vuote ogni comune
  risulta senza ambito. Il suo nome contraddice l'ADR 0008.
- L'ADR 0005 dice che `deploy.sh` esegue `route:trans:cache`: lo script lancia solo `optimize`, e solo con `--optimize`.
- Diversi file chiamano ancora `navigator.geolocation` direttamente, contro l'ADR 0006.
- Se il manifest di Vite non elenca gli script attesi, il selettore di coordinate non compare: resta solo un avviso nel log.

I contratti coprono geocodifica, OSM e coordinate. Mancano per `GetComuneByCapAction` e per le Action `Territory`, cioè
per ciò che Quaeris usa davvero.

## Dove cercare il resto

- [Contratti delle operazioni](../contracts/index.md) e [decisioni](../adr/index.md).
- [Mappe e geocodifica](argomenti/mappe-e-geocodifica.md), [dati](argomenti/dati.md),
  [story aperte](argomenti/storie-aperte.md) e [indice per argomento](index.md).
- Le pagine `reference/raccolta-*.md` sono in gran parte materiale storico, a volte nato in altri progetti.
  Servono a ricostruire un perché, non come regola.
