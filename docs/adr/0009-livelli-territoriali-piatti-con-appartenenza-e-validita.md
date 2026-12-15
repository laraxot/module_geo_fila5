---
title: "Livelli territoriali piatti con appartenenza dei comuni e validita' propria"
status: accepted
date: 2026-12-15
decision-makers: [owner]
consulted: [territorio-livelli-decisione.md, territorio-ato-decisione.md, 0007-validita-temporale-catalogo-geografico.md]
issues: [142, 145, 81, 70]
---

# ADR 0009 — Livelli territoriali piatti con appartenenza dei comuni e validita' propria

## Context and Problem Statement

REQ-11 e REQ-12 chiedono di associare il comune a livelli oltre al catalogo ISTAT (ATO, distretti, bacini, perimetri
di rendicontazione) e di rifare un report alla stessa data di riferimento con lo stesso risultato. Tre documenti di
Geo propongono tre schemi diversi e nessuno e' stato scelto: un albero con `parent_id` e `UNIQUE(code, level_type,
valid_from)` (`territorio-livelli-decisione.md`), `territory_levels` piu' pivot `locality_levels` senza validita' sul
pivot (`territorio-ato-decisione.md`), un registro `geo_catalog_versions` con validita' su regioni e province
([0007](0007-validita-temporale-catalogo-geografico.md), `proposed`). Intanto il resolver sul ramo `dev`
(`ResolvePerimeterAtDateAction`, `AggregateRespondentsByTerritoryAction`) usa `TerritorialLevel` e
`TerritorialLevelMember`, che non esistevano: 24 errori PHPStan e codice non eseguibile. Quale schema?

## Decision Drivers

- il resolver e l'aggregazione sono gia' scritti e usano due tabelle con validita' su entrambe
- un comune sta in piu' livelli di tipo diverso, e in un ATO che puo' attraversare piu' province
- «un report rifatto con la stessa data da' lo stesso numero» vale per il perimetro, non solo per il livello
- i perimetri ufficiali non si inventano: le tabelle nascono vuote e si caricano da un file della fonte
- reversibile e additivo: nessuna riscrittura dei modelli Sushi di regione, provincia e comune

## Considered Options

- albero `territorial_levels` con `parent_id`
- `territory_levels` piu' pivot senza validita' sul pivot
- registro `geo_catalog_versions` e validita' sui livelli del catalogo
- due tabelle piatte: livelli versionati e appartenenze con validita' propria

## Decision Outcome

Chosen option: "due tabelle piatte: livelli versionati e appartenenze con validita' propria", because e' lo schema
che il codice di `dev` gia' usa e l'unico che regge un ATO a cavallo di province e un comune che cambia ambito a
meta' anno senza cambiare il passato.

- `territorial_levels`: `type` (dato, non classe), `code`, `name`, `valid_from`, `valid_to` nullable; unico su
  `(type, code, valid_from)`. Una riga e' una versione del livello: se il perimetro cambia si chiude con `valid_to` e se
  ne apre un'altra, mai si riscrive.
- `territorial_level_members`: `territorial_level_id`, `comune_code` (`Comune.codice`, sei cifre, stringa), `valid_from`,
  `valid_to`; unico su `(territorial_level_id, comune_code, valid_from)`. Nessuna chiave esterna verso il catalogo: i
  comuni stanno in un file JSON.
- Comune, provincia e regione restano nel catalogo (JSON/Sushi): la gerarchia amministrativa non si duplica in tabella.
  Un ATO e' un livello di `type` `ato`; il suo livello superiore non e' una relazione ma un'aggregazione scelta.
- Dentro lo stesso `type` i livelli sono una partizione: due appartenenze dello stesso comune non si sovrappongono
  (`TerritorialRowsValidator`, prima di scrivere).
- La versione del catalogo ISTAT non ha una tabella: e' l'impronta SHA-256 del file letto
  (`GetComuniCatalogVersionAction`), citata negli export (`catalog_version`). Un registro di versioni si aggiungera'
  solo se arriva uno storico di cataloghi, che oggi non esiste.
- Caricamento: `geo:territory:import` da CSV, tutto-o-niente. Non c'e' nessun seeder: nessun perimetro e' inventato.
  `geo:territory:unassigned` elenca i comuni senza livello di un tipo a una data.

### Consequences

- Good, because il resolver, l'aggregazione per territorio e il comando dei non assegnati diventano eseguibili e
  PHPStan torna a zero; lo schema e' additivo e non tocca il catalogo.
- Good, because la validita' sul pivot permette a un comune di cambiare ATO senza riscrivere il passato.
- Bad, because la gerarchia dei livelli non e' interrogabile con una sola query ad albero; si risale dal catalogo.
- Bad, because senza i perimetri ufficiali le tabelle sono vuote e ogni comune e' «non assegnato»: e' la risposta
  corretta, non un guasto. Il dato esterno che manca e' l'elenco ATO e la mappa comune -> ATO, posseduti
  dall'ente d'ambito o da Viveracqua.
- Neutral, because ADR 0007 resta valida per validita' e versione del catalogo, ma il punto 1 (registro) e il punto 2
  (validita' su regione, provincia, comune) non sono implementati e non servono finche' il catalogo non ha storia.

### Confirmation

PHPStan sui file dei livelli, sul resolver, sull'aggregazione Quaeris e sui loro test: zero errori (erano 24).
`php -l` e Pint puliti. Test Pest NON eseguiti (girano sul database di sviluppo): `ValidityPeriodTest`,
`TerritorialCsvTest`, `TerritorialRowsValidatorTest` sono sul passo puro; `ResolvePerimeterAtDateActionTest` usa
cataloghi sintetici. Le migrazioni sono idempotenti (`tableCreate` con `hasTable`) e non sono state eseguite.
