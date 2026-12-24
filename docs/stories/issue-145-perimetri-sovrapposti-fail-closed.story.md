---
title: "Issue #145 — perimetri sovrapposti alla data: il resolver fallisce chiuso (REQ-12)"
issue: https://github.com/laraxot/module_quaeris_fila5/issues/145
status: implemented-local
date: 2026-12-16
owner: Geo
---

# Story — Sovrapposizioni territoriali: errore esplicito, mai scelta silenziosa

## BMAD

- **Analyst**: i criteri REQ-12 (valid_from/valid_to su livelli e pivot, data di riferimento
  nelle aggregazioni, catalog_version in export, non-regressione) sono gia' in codice su dev
  (#142/#143 integrati). Il buco residuo chiudibile da codice era avversario: righe gia' in
  tabella con un comune in due livelli dello stesso tipo alla stessa data (correzione
  retroattiva, scrittura manuale, import aggirato) venivano risolte in silenzio —
  `AggregateRespondentsByTerritoryAction::chains()` prende il primo livello, `comuniByLevel()`
  contava il comune in entrambi.
- **PM**: nessun dato esterno introdotto, nessun perimetro inventato, tabelle restano vuote
  finche' l'ente non fornisce elenco ATO e mappa comune->ATO. Comportamento spento di
  default nel senso che senza dati validi non si produce nessun numero.
- **Architect (fail-closed)**: l'invariante "dentro un tipo i livelli sono una partizione"
  valeva solo in import (`TerritorialRowsValidator`). Ora vale anche in lettura, in un solo
  punto (`ResolvePerimeterAtDateAction::assertUnambiguous`), chiamato da `filterAtDate()`,
  `comuniByLevel()` e `levelsByComune()`. Tipi diversi per lo stesso comune restano
  legittimi; sovrapposizioni fuori dalla data di riferimento non bloccano.
- **Dev**: `InvalidArgumentException` con comune, tipo e codici in conflitto (codici ISTAT
  pubblici, nessuna PII). Nessuna migrazione, nessuna modifica a import/export.
- **QA avversaria**: test rossi prima (comune in due ATO, due versioni sovrapposte dello
  stesso livello, appartenenza duplicata nelle viste aggregate) poi verdi; caso legittimo
  tipi diversi coperto. Validita' retroattiva: una riga chiusa/aperta correttamente non
  sposta le date passate (test di non-regressione esistente, ancora verde).

## Residui non chiudibili da codice

Elenco ATO ufficiale e mappa comune->ATO (ente d'ambito/Viveracqua), migrazioni eseguite su
DB reale, connessione `geo` nel tenant quaeris, policy sulle correzioni retroattive
(chi approva una riscrittura di valid_to su una versione esistente). Issue non chiudibile
al 100% finche' mancano dati ufficiali caricati e provati su ambiente reale.
