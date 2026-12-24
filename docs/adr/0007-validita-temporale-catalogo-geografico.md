---
title: "Validità temporale e versionamento del catalogo geografico"
type: decision
status: "proposed"
date: 2026-12-11
decision-makers:
module: Geo
issue: https://github.com/laraxot/module_quaeris_fila5/issues/145
qmd: "ADR 0007 validita temporale catalogo geografico quaeris issue 145"
---

# Validità temporale del catalogo geografico (REQ-12, issue #145)

## Context and Problem Statement

Decisioni tecniche registrate il 2026-12-11 per le issue #145: il testo originale e' conservato sotto Decision Outcome.

Quali scelte si fissano per le issue #145?

## Decision Drivers

Non dichiarati in forma separata nel testo originale (ADR portato al template MADR il 2026-12-18 senza riscriverne il contenuto).

## Considered Options

Non dichiarate in forma separata nel testo originale: il testo sotto Decision Outcome riporta la decisione adottata.

## Decision Outcome

Chosen option: "le decisioni elencate di seguito", because ogni voce dichiara la scelta adottata e il testo originale e' conservato senza modifiche.



### Contesto

ARERA può cambiare perimetri e livelli di rendicontazione durante il contratto; i comuni
cambiano da soli (fusioni, passaggi di provincia). Oggi `Region`/`Province`/`Locality`
sono tabelle Sushi ricostruite dal JSON di `GetItalianMunicipalitiesPathAction`: cambiare
il file riscrive anche il passato, e nessuna riga dichiara la versione del catalogo usata.
Nessun export cita la versione (`AnswersAggregatedExport::headings()` ha 4 colonne).
Un report rifatto a distanza di tempo deve dare lo stesso numero, oppure dire perché no.

### Decisione proposta

1. **Registro delle versioni**: nuova tabella `geo_catalog_versions`
   (`id`, `version` stringa es. `ISTAT-2026-01`, `source_url`, `checksum`,
   `imported_at`, `notes`). Ogni importazione del catalogo crea una riga; gli aggiornamenti
   non sovrascrivono mai la versione precedente.
2. **Validità sui livelli**: `valid_from`/`valid_to` (`date`, `valid_to` nullable = ancora
   valido) su `Region`, `Province`, `Locality`/`Comune` e sul pivot comune→provincia e
   provincia→regione. Le tabelle Sushi/JSON ricevono gli stessi campi nel payload e la
   versione nel metadato del file.
3. **Data di riferimento nelle query**: le aggregazioni territoriali prendono una data di
   riferimento obbligatoria (default: oggi) e filtrano
   `valid_from <= :date AND (valid_to IS NULL OR valid_to >= :date)`.
   Rieseguire un report con la stessa data deve dare lo stesso risultato anche dopo un
   aggiornamento del catalogo.
4. **Versione citata**: ogni export/report territoriale riporta `catalog_version`
   (coordinato con l'intestazione metadati di #126 in Quaeris).
5. **Correzioni retroattive**: una correzione storica è una **nuova versione** con validità
   retroattiva esplicita e nota in `notes`; mai un update silenzioso della versione
   già citata in un report emesso.

### Migrazioni proposte (NON create in questa ondata)

Da scrivere in centrale dopo l'approvazione, con la convenzione `XotBaseMigration` del
modulo:

- `create_geo_catalog_versions_table`
- `add_validity_to_geo_levels` — `valid_from`, `valid_to`, `catalog_version` (stringa,
  indicizzata) su regioni/province/località e pivot.
- Backfill: la versione corrente importata riceve `valid_from = <data di prima vigenza
  nota>` e `valid_to = NULL`, marcata come versione iniziale.

### Decisioni aperte (blocco dati, non codice)

- Fonte ufficiale e cadenza di aggiornamento del catalogo ISTAT (chi fornisce il file,
  con che frequenza, chi approva le correzioni retroattive).
- Forma del JSON Sushi rispetto alle tabelle: versione e validità vivono nel payload o
  in tabelle relazionali? (Conseguenza diretta di #146: consolidamento dei cataloghi.)

### Verifica

1. Approvare i punti 1–5 e chiudere le decisioni aperte.
2. Test di non-regressione REQ-12 (da scrivere in centrale con un secondo fixture JSON):
   stesso report, stessa data di riferimento, prima/dopo aggiornamento catalogo → stesso
   risultato; report a data diversa → perimetri della nuova versione.
3. Verificare che gli export citino `catalog_version` (Quaeris, #126).

### Consequences

Non dichiarate in forma separata nel testo originale.

### Confirmation

1. Approvare i punti 1–5 e chiudere le decisioni aperte.
2. Test di non-regressione REQ-12 (da scrivere in centrale con un secondo fixture JSON):
   stesso report, stessa data di riferimento, prima/dopo aggiornamento catalogo → stesso
   risultato; report a data diversa → perimetri della nuova versione.
3. Verificare che gli export citino `catalog_version` (Quaeris, #126).
