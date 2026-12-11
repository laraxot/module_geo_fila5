---
title: "Modello livelli territoriali — decisione richiesta"
github_issue: https://github.com/laraxot/module_quaeris_fila5/issues/81
status: decision-needed
date: 2026-12-11
requirements:
  - REQ-10
  - REQ-11
  - REQ-12
issues: [81, 70]
discussions: [70]
---

# Modello Livelli Territoriali — Decisione Richiesta

Issue: module_quaeris_fila5#81. Contratto: `docs/contracts/001-requisiti-gara.md`, REQ-10,11,12.
Stato: **decision-needed** — discussione #70 aperta.

## Contesto

REQ-10: associare rilevazione a informazioni territoriali, **almeno a livello comunale**.
REQ-11: associare Comune a livelli di riferimento, **incluso ATO "ove applicabile"**.
REQ-12: aggregare/disaggregare per gestore, Comune, ATO e altri livelli; configurazione
adeguabile a perimetri ARERA.

**Già fatto (non decision-needed):**
- `Geo/Comune`: 7904 comuni da `comuni-istat.json` (codice ISTAT stringa 6 cifre)
- `Quaeris/Contact.istat_code`: colonna, validazione `ComuneIstatCode`, API accetta

**Da decidere (#70):**
1. ATO: elenco ufficiale + validità temporale (da censimento ARERA #147)
2. Livelli ulteriori: bacini, ambiti ottimali, altri perimetri ARERA
3. Chiave primaria per Comune: ISTAT (string 6) confermato per `contacts.istat_code`
4. Dove vive l'aggregazione: Geo action? Quaeris action?

## Modello proposto

Tabella `territorial_levels` (albero con validità temporale, non flat):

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

**Vincolo:** `UNIQUE(code, level_type, valid_from)` — due versioni coesistono.

Associazione `Comune → territorial_levels`: il modello `Comune` ha `istat_code` (string 6).
`territorial_levels` con `level_type='comune'` e `code` = ISTAT. Poi `parent_id` sale
all'ATO (`level_type='ato'`), alla provincia, alla regione, alla nazione.

## Perché non creare ora

- ATO: elenco ufficiale da confermare in #70 (non inventare)
- Validità temporale: perimetri ARERA cambiano (delibere); senza census #147 non si sa
- Livelli ulteriori: da definire con ARERA/gestore
- Creare tabella vuota con `level_type` indovinato = rifacimento quando arrivano i dati

## Richiesta decisione (da inviare a chi ha accesso portale ARERA / Viveracqua)

> Oggetto: definizione livelli territoriali e ATO per adeguamento REQ-10/11/12
>
> Si richiede:
> 1. Elenco ATO ufficiali con codice, nome e delimitazione comunale (perimetro)
> 2. Validità temporale: se i perimetri ATO cambiano (delibere), fornire storico con date
> 3. Livelli ulteriori: bacini, ambiti ottimali, altri perimetri ARERA applicabili
> 4. Conferma chiave primaria Comune: codice ISTAT 6 cifre (già usato su `contacts.istat_code`)
>
> Il materiale ricevuto verrà caricato in `territorial_levels` (nuova tabella) e usato
> per aggregazione dashboard/export per Comune/ATO/gestore.

## Condizione di sblocco

Decisione #70 con: elenco ATO ufficiale, validità temporale, livelli ulteriori confermati.
