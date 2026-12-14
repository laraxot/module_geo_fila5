---
title: "Issue #145 — perimetri territoriali con validità temporale e versione del catalogo (REQ-12)"
issue: https://github.com/laraxot/module_quaeris_fila5/issues/145
status: decision-needed
date: 2026-12-11
owner: Geo
---

# Story — Validità temporale del catalogo geografico (tech-spec)

## Contesto

REQ-12: le dimensioni territoriali e le regole di aggregazione devono essere adeguabili a
perimetri/livelli definiti da ARERA o altri enti. Stato verificato il 2026-12-11: nessuna
tabella di livelli ha `valid_from`/`valid_to`; `states` è un elenco piatto senza date; i
tre livelli effettivi (`Region`, `Province`, `Locality`) sono tabelle Sushi ricaricate dal
JSON di `GetItalianMunicipalitiesPathAction`, quindi un aggiornamento riscrive anche il
passato. Nessun export dichiara la versione del catalogo
(`AnswersAggregatedExport::headings()` = Domanda, Opzione, Conteggio, Percentuale).

## Decisione

Tech-spec proposta:
[`../adr/0007-validita-temporale-catalogo-geografico.md`](../adr/0007-validita-temporale-catalogo-geografico.md).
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

## Implementazione

Solo la tech-spec in questa ondata: **nessuna migrazione creata**, perché la
riconciliazione 2026-12-11 richiede la spec prima delle migrazioni e mancano le decisioni
su fonte ufficiale/cadenza di aggiornamento (blocco dati, non codice).

## Verifica (integrazione centrale)

1. Approvare la tech-spec ADR 0007 (fonte ISTAT, cadenza aggiornamenti, policy correzioni
   retroattive).
2. Creare le migrazioni proposte (scheletro nell'ADR §Migrazioni proposte) e il parametro
   data-di-riferimento nelle query di aggregazione.
3. Test di non-regressione REQ-12: stesso report, stessa data di riferimento, prima e dopo
   un aggiornamento del catalogo → stesso risultato (test da scrivere in centrale con un
   secondo file JSON di fixture).
4. Verificare che gli export citino `catalog_version` (Quaeris, coordinato con #126).
