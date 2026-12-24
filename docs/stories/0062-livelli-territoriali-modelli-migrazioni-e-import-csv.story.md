---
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
---

# Geo: i livelli territoriali esistono, con le tabelle vuote

Issue: [laraxot/module_quaeris_fila5#142](https://github.com/laraxot/module_quaeris_fila5/issues/142)
(«ATO non esiste: nessuna tabella di livelli territoriali», REQ-11).

## Context and Problem Statement

Il resolver dei perimetri e l'aggregazione per territorio su `dev` usavano `TerritorialLevel` e
`TerritorialLevelMember`, ma i due modelli, le tabelle e il comando di import non erano nel tree (il comando era
elencato in `Console/Commands/_components.json` senza la classe). PHPStan sul resolver dava 24 errori e il codice non
era eseguibile. I documenti di decisione proponevano tre schemi diversi. Come si chiude cio' che il repo puo' chiudere
senza inventare un solo perimetro?

## Decision Drivers

- il tipo di livello e' un dato, non una classe; un comune sta in piu' livelli
- un comune non assegnato e' un dato visibile
- i perimetri ATO reali sono un dato esterno: tabelle vuote, nessun seeder
- migrazioni additive, idempotenti, mai `down()` distruttivo

## Considered Options

- albero con `parent_id`
- livelli e pivot senza validita' sul pivot
- livelli versionati e appartenenze con validita' propria (scelta, ADR 0009)

## Decision Outcome

Chosen option: "livelli versionati e appartenenze con validita' propria", because e' lo schema che il resolver su
`dev` gia' interroga (decisione e confronto in
[ADR 0009](../adr/0009-livelli-territoriali-piatti-con-appartenenza-e-validita.md)).

- Modelli `TerritorialLevel` e `TerritorialLevelMember`; migrazioni
  `2026_12_11_000001_create_territorial_levels_table` e `2026_12_11_000002_create_territorial_level_members_table`
  (`XotBaseMigration`, `tableCreate` idempotente, timestamp senza soft delete: una riga si chiude con `valid_to`).
- `geo:territory:import` (`ImportTerritorialLevelsAction`, `TerritorialCsv`, `TerritorialRowsValidator`): CSV
  tutto-o-niente, controlla tipo, date, comune nel catalogo (4-5 cifre completate a 6), appartenenza dentro la
  validita' del livello, e nessuna sovrapposizione dello stesso comune dentro lo stesso tipo.
- `ValidityPeriod` guadagna `overlaps()` e `covers()` e le proprieta' pubbliche (stesso contratto di prima).
- Riapplica, adattandolo, il commit `bb8a03fc38` del ramo `claude/quaeris-issues-random`; il validatore non dipende
  piu' da `ResolveComuneAction` (mai arrivata su `dev`) e normalizza il codice ISTAT da se'.

### Consequences

- Good, because il resolver, `geo:territory:unassigned` e l'aggregazione per territorio diventano eseguibili.
- Good, because ogni comune risulta «non assegnato» finche' non si carica un perimetro: il buco si vede.
- Bad, because senza i perimetri ufficiali non ci sono ATO: dato esterno mancante, vedi sotto.
- Neutral, because il comando era gia' registrato in `_components.json`: ora la classe esiste.

### Confirmation

PHPStan sui file dei livelli, sul resolver, sull'aggregazione Quaeris e sui loro test: zero errori (24 prima). `php -l`
e Pint puliti. Test Pest scritti e NON eseguiti; migrazioni NON eseguite.

## Acceptance Criteria

- [x] Tabella di livelli con tipo (dato), codice, nome e validita'
- [x] Pivot comune -> livello che ammette piu' livelli per comune
- [x] Un comune non assegnato e' un dato visibile (`geo:territory:unassigned`)
- [ ] Perimetri ATO reali con fonte dichiarata: dato esterno (elenco ATO e mappa comune -> ATO, dell'ente d'ambito o
      di Viveracqua). Si caricano con `geo:territory:import`; fino ad allora le tabelle restano vuote

## Esito

Meccanismo completo; dato ufficiale mancante. Pest e migrazioni non eseguiti.
