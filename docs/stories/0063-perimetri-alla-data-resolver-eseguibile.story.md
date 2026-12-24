---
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
---

# Geo: il resolver dei perimetri alla data e' eseguibile

Issue: [laraxot/module_quaeris_fila5#145](https://github.com/laraxot/module_quaeris_fila5/issues/145)
(«I perimetri territoriali non hanno validita' nel tempo», REQ-12).

## Context and Problem Statement

La story [053](../wiki/reference/raccolta-storie-e-requisiti-parte-i.md#0053-perimetri-validi-alla-data-e-versione-del-catalogo-stor-a9e62b568f) ha portato su `dev` il resolver
`ResolvePerimeterAtDateAction`, la versione del catalogo (`catalog_version`, `catalog_source` negli export) e i test su
due cataloghi sintetici. Il 15/12 la verifica ha riaperto la issue: il resolver interroga `TerritorialLevel` e
`TerritorialLevelMember`, che non erano nel tree, e PHPStan lasciava 24 errori. Che cosa manca per chiudere il criterio
«le aggregazioni usano i perimetri validi alla data»?

## Decision Drivers

- una sola definizione di «valida alla data» (`ValidityPeriod`, in PHP)
- un report rifatto con la stessa data deve dare lo stesso perimetro anche dopo un nuovo caricamento

## Considered Options

- scrivere i due modelli con i nomi e le colonne che il resolver gia' usa (scelta)
- cambiare il resolver per adattarlo a un altro schema trovato in un ramo (`TerritorialLevelComune`)

## Decision Outcome

Chosen option: "scrivere i due modelli con i nomi e le colonne che il resolver gia' usa", because il resolver, il suo
test e l'aggregazione Quaeris sono gia' su `dev` e il nome dello schema alternativo non corrisponde a nessuno di essi.

La consegna e' nel commit della story [0062](./0062-livelli-territoriali-modelli-migrazioni-e-import-csv.story.md)
(modelli, migrazioni, `ValidityPeriod::overlaps/covers`): questa story ne registra l'effetto sulla issue #145.

### Consequences

- Good, because `allRows()` ha le tabelle che interroga e PHPStan sul resolver, sull'aggregazione e sui test torna a zero.
- Good, because le versioni nuove si aggiungono con `valid_from` successivo e chiudono le vecchie con `valid_to`: il
  passato non si sposta (ADR 0009).
- Bad, because la non regressione «stessa data, dopo un aggiornamento del catalogo» e' provata solo su cataloghi
  sintetici e non e' stata eseguita; il catalogo ISTAT dei comuni resta un file corrente senza storia.

### Confirmation

PHPStan zero sui file elencati nella story 0062. Test Pest esistenti non eseguiti
(`ResolvePerimeterAtDateActionTest`, `GetComuniCatalogVersionActionTest`). Nessun comando eseguito sul database.

## Acceptance Criteria

- [x] `valid_from` e `valid_to` sui livelli e sul pivot comune -> livello
- [x] Le aggregazioni prendono una data di riferimento e usano i perimetri validi a quella data
- [x] Versione del catalogo dichiarata e citata negli export (`catalog_version`)
- [ ] Test di non regressione eseguito: scritto, non eseguito (nessun Pest sul database di sviluppo)

## Esito

Codice completo e analizzabile; esecuzione dei test da fare in un ambiente con via libera.
