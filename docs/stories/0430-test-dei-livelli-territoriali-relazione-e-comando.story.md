---
updated: 2026-12-16
title: "STORY — Il test dei livelli territoriali usava una relazione che non c'e': ora legge level() e prova il comando con Artisan::call"
type: story
status: review
date: 2026-12-16
module: Geo
decision-makers:
qmd: "Geo territorial_levels TerritorialLevelMember level relation test Artisan::call geo:territory:import PHPStan"
related: [0040-issue-142-territorio-ato.story.md]
---

# Il test dei livelli territoriali usava una relazione che non c'e'

## Context and Problem Statement

`TerritorialLevelTest` leggeva `$member->territorialLevel`, ma `TerritorialLevelMember` espone la
relazione `level()`: la proprieta' vale `null` e il test non poteva passare. Le due asserzioni nuove
sul comando (`--source`, laraxot/module_quaeris_fila5#142) non passavano PHPStan. Come si scrivono
perche' siano vere e analizzabili?

## Decision Drivers

- PHPStan livello 10 senza baseline ne' ignore.
- Il model e' quello usato dal codice: non si aggiunge un alias solo per il test.

## Considered Options

- Aggiungere al model una relazione `territorialLevel()`.
- Correggere il test: `level` e `Artisan::call()`.

## Decision Outcome

Scelta: **correggere il test**, perche' un secondo nome per la stessa relazione resterebbe senza
chiamanti.

### Consequences

- Buono, perche' nessun codice di produzione cambia.
- Cattivo, perche' il test del comando non controlla il messaggio stampato, solo codice di uscita e
  righe scritte.

### Confirmation

`php -l`, Pint e PHPStan livello 10 sul file. Pest: scritto, non eseguito.
