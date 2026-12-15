---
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
---

# Issue #81 — Territorio: Comune su rilevazioni, livelli territoriali e ATO

## Contesto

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

## Decisione

**decision-needed** — discussione #70 aperta. Non si creano tabelle con dati ATO inventati.

**Deliverable di questo batch:**
1. Decision doc: `Modules/Geo/docs/territorio-livelli-decisione.md` — modello proposto + richiesta decisione
2. Test Pest per `Comune::count()` = 7904 e validazione `istat_code` (non duplicato: test `ComuneIstatCodeTest.php` esiste)
3. Story per Geo + Quaeris

**Non creato (intenzionalmente, decision-needed):**
- Migrazione livelli territoriali (ATO) — dati da definire in #70
- Aggregazione per Comune/ATO — serve modello livelli confermato

## Modello proposto (da validare in #70)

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

## Verifica

**Per integrazione centrale:**
```bash
# Decision doc
cat Modules/Geo/docs/territorio-livelli-decisione.md

# Test esistente Comune (non duplicato)
vendor/bin/pest Modules/Geo/tests/Unit/Rules/ComuneIstatCodeTest.php
```

## Blocco residuo

**decision-needed (#70)** — serve:
1. Chiave primaria: ISTAT (string 6) vs catastale? (ISTAT confermato per `istat_code` contatti)
2. ATO: elenco ufficiale + validità temporale (da censimento ARERA #147)
3. Livelli ulteriori: bacini, ambiti ottimali, altri perimetri ARERA
4. Aggregazione: dove vive (Geo action? Quaeris action?)

## Decisioni assunte

- `istat_code` su `contacts`: string(6), validato da `ComuneIstatCode` rule — **già fatto**
- 7904 comuni caricati da `comuni-istat.json` — **già fatto**
- NON creare tabella `territorial_levels` senza decisione #70 (onestà probatoria)
