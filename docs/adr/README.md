---
title: "ADR del modulo Geo"
type: index
tags: [adr, decisioni, geo]
created: 2026-11-18
updated: 2026-12-08
---

# ADR del modulo Geo

Il **perche'** delle forme di codice di Geo che sembrano strane e che un agente rischia di "semplificare": il proxy
OpenStreetMap lato server (privacy e policy di OSMF) e la sua cache delle rotte, la mappa dei provider di geocodifica scritta
dentro l'Action (vincolo di PHPStan), i componenti mappa Lit in Light DOM (stabilita' nei wizard Livewire), le integrazioni
HTTP come Actions invece che Services. Una decisione per file, con le alternative scartate; il nome del file e' `NNNN-argomento.md`,
senza date (la data sta nella frontmatter).

Leggili prima di: far chiamare al browser un servizio di mappe esterno, spostare la scelta dei provider in config o
aggiungerne uno, scrivere o copiare un componente mappa JS, aggiungere una classe in `app/Services`.

## Metodo

Scrivere un ADR solo per una scelta difficile da invertire, sorprendente o fondata su un trade-off reale; non e' un diario ne'
una spiegazione retroattiva inventata. Le decisioni si verificano contro codice e test correnti. Una modifica sostanziale crea
un nuovo ADR e segna il precedente `superseded` o `deprecated`. Se il codice di oggi contraddice la decisione, l'ADR non si
riscrive: si aggiunge `## Stato attuale` con la prova (file e riga). Regole: [action-behavioral-contract](../../../Xot/docs/rules/action-behavioral-contract.md)
e [ADR di Xot](../../../Xot/docs/adr/README.md).

## Formato

Frontmatter: `title`, `type: decision`, `status`, `module`, `decision-makers`, `created`, `updated`. Sezioni in quest'ordine
([modello](0000-template.md)):

1. `## Contesto` - fatti e vincoli, chiusi dalla domanda a cui l'ADR risponde.
2. `## Driver della decisione`
3. `## Alternative scartate` - ogni alternativa seria con il motivo.
4. `## Decisione` - cosa si fa, in concreto, e dove sta nel codice.
5. `## Conseguenze` - buone e cattive, debito che resta.
6. `## Conferma` - un test esistente, un comando eseguibile da `laravel/`, o «Nessuna conferma automatica oggi; proposta: ...».
7. `## Stato attuale` - solo se il codice contraddice la decisione.

## Indice

| File | Stato | Decisione | Conferma |
|---|---|---|---|
| [0001-map-components-lit-light-dom](0001-map-components-lit-light-dom.md) | accepted | Componenti mappa Lit in Light DOM; il pane Leaflet e' protetto da `guard`, `ResizeObserver` richiama `invalidateSize`. | solo revisione, con proposta di spec Playwright |
| [0002-geocoding-preferred-provider-with-fallback](0002-geocoding-preferred-provider-with-fallback.md) | accepted | `geo.driver` sceglie il primo provider, poi fallback letterale; la mappa resta nel metodo per restare tipizzata. | Pest `--group=GEO-GEOCODE-INV-1`, `-2`, `-3`; PHPStan |
| [0003-osm-proxy-tile-nominatim](0003-osm-proxy-tile-nominatim.md) | accepted | Tile e geocoding OpenStreetMap passano dal nostro server: il browser parla solo con il nostro dominio. | Pest `OsmProxyTest` e `NoThirdPartyBeforeConsentTest` dei temi |
| [0004-no-service-geo-integrations](0004-no-service-geo-integrations.md) | accepted | Le integrazioni geografiche sono Queueable Actions, non Services; `BaseGeoService` va rimosso. | Pest `NoServicesTest` e Arch (oggi violata, vedi sotto) |
| [0005-route-cache-includes-proxy](0005-route-cache-includes-proxy.md) | accepted | Il deploy rigenera la cache delle rotte con `route:trans:cache`; un 404 HTML su una tile segnala una cache obsoleta. | controllo di deploy (`route:list`) e `OsmProxyTest` |
| [0006-mobile-geolocation-strategy](0006-mobile-geolocation-strategy.md) | accepted | Una sola strategia per la posizione: prima quella di rete, poi il GPS per 15 s; prompt automatico solo se il permesso non e' negato; avviso sopra 500 m. | `node --test Modules/Geo/tests/js/geolocation-strategy.test.mjs` |
| [geo-uses-proxy-for-osm](geo-uses-proxy-for-osm.md) | superseded | Stub: la versione breve di 0003, tenuta solo per i link storici. | - |
| [map-components-lit-light-dom](map-components-lit-light-dom.md) | accepted | Variante senza numero di 0001. | - |
| [geocoding-preferred-provider-with-fallback](geocoding-preferred-provider-with-fallback.md) | accepted | Variante senza numero di 0002. | - |
| [osm-proxy-tile-nominatim](osm-proxy-tile-nominatim.md) | accepted | Variante senza numero di 0003. | - |
| [no-service-geo-integrations](no-service-geo-integrations.md) | accepted | Variante senza numero di 0004. | - |
| [route-cache-includes-proxy](route-cache-includes-proxy.md) | accepted | Variante senza numero di 0005. | - |
| [0000-template](0000-template.md) | - | Modello per i nuovi ADR. | - |
| [INDEX](index.md), [index](index.md) | - | Inventari machine-readable della cartella. | - |

## Stato di copertura

- Al 2026-11-26: 5 ADR vivi e 1 stub superseded (le varianti senza numero della tabella, presenti il 2026-12-08, non sono nel conteggio); tutti hanno le sei sezioni in italiano e la `Conferma` (verificato con
  `python3 -I <scratchpad>/audit_docs.py Modules/Geo`: nessun ADR con sezioni mancanti, salvo la frontmatter dello stub, ora completa).
- Conferma automatica che esiste: 0002 (3 invarianti con group Pest), 0003 (`OsmProxyTest` e i test dei temi), 0004 (Pest e Arch,
  ma la decisione e' violata). 0005 ha solo un controllo di deploy; 0001 nessuna conferma automatica.

## Dove il codice contraddice la decisione

- **0003**: 44 file sotto `resources/` (21 `.js`, 16 `.vue`, 7 `.blade.php`) scrivono a mano un URL di OSMF, e le Action
  `GetAddressFromNominatimAction` e `GetCoordinatesByAddressAction` chiamano Nominatim senza il limitatore del proxy
  (prove e comando in «Stato attuale»).
- **0004**: `app/Services` contiene ancora 8 file e `tests/Arch/debt.php` li tiene in debito (prove in «Stato attuale»).
  Serve una decisione del lead: cancellarli oppure segnare l'ADR superseded.
- **0002**: esiste un secondo dispatcher, `GetCoordinatesByAddressAction`, che ignora `geo.driver` (senza chiamanti di produzione).

## Decisioni precedenti (formato libero, non ancora ADR)

- [geo-geocoding-driver-consolidation](../wiki/reference/raccolta-conoscenza.md#geo-geocoding-driver-consolidation-8ec9bdc022)
- [standardized-geo-architecture](../wiki/reference/raccolta-architettura-parte-a.md#standardized-geo-architecture-24ce81b854)

<!-- harness:owner-map:v1 -->

## Harness: ownership, evidenza e recupero (2026-11-27)

Owner: **Modules/Geo** (repository Git `module_geo_fila5`, potenzialmente indipendente). Ogni decisione su codice, dominio o tema di questo package sta in questa cartella; il root registra soltanto i vincoli di composizione. Un ADR richiede una scelta reale, difficile da invertire, con alternative e conseguenze, più una **Conferma** ripetibile (oppure la dichiarazione esplicita che manca). Non creare ADR fittizi per riempire un indice e non sostituire quelli esistenti. Ogni promessa nuova richiede riscontro nel codice owner e prova Pest o browser.

Riferimenti: [decisione harness del progetto](https://github.com/festionali/base_restaurant_fila5/blob/dev/docs/adr/harness-adoption.md) · [esecuzione dell'harness](https://github.com/festionali/base_restaurant_fila5/blob/dev/.harness/README.md) · [Xot ADR 0018, harness](https://github.com/festionali/base_restaurant_fila5/blob/dev/laravel/Modules/Xot/docs/adr/0018-agent-harness.md) · [Xot ADR 0012, governance dei contratti](https://github.com/festionali/base_restaurant_fila5/blob/dev/laravel/Modules/Xot/docs/adr/0012-behavioral-contract-governance.md) · [confine LaravelDay/harness Xot](https://github.com/laraxot/module_xot_fila5/blob/dev/docs/adr/0042-laravel-day-harness-adoption-boundary.md) · [issue #95](https://github.com/festionali/base_restaurant_fila5/issues/95) · [contratti del package](../contracts/README.md).

- **BMAD**: la Story dell'owner è il Task Contract; prima di cambiare una decisione o una promessa fissa `scope`, `must_not_change`, `evidence`, `approval_required` nei task rischiosi.
- **Verifica**: `php .harness/bin/verify` dalla root controlla solo la struttura; la prova funzionale (Pest dell'owner, browser E2E) è separata. Senza group Pest o con suite non eseguita lo stato è **NON DIMOSTRATO**, mai PASS presunto.
- **ECC**: un indice con marker di merge è invalido; citare una suite non significa averla eseguita (`pass`, `fail`, `non eseguito`).
- **Second Brain**: QMD/Graphify e `.harness/memory/{facts,lessons}.md` sono puntatori a evidenza datata, non copie degli ADR.

## Altri ADR della cartella

Voci aggiunte il 2026-12-18 perché l'indice non le citava (gate `PackagesHaveContractsAndAdrTest`). Le copie `superseded` rimandano al file numerato.

- [Validità temporale e versionamento del catalogo geografico](0007-validita-temporale-catalogo-geografico.md) — proposed
- [0008-get-by-vs-resolve-naming.md](0008-get-by-vs-resolve-naming.md) — accepted
- [Livelli territoriali piatti con appartenenza dei comuni e validita' propria](0009-livelli-territoriali-piatti-con-appartenenza-e-validita.md) — accepted
