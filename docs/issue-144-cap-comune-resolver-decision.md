---
document_type: note
updated: 2026-12-16
title: "Issue #144 — Decisione: resolver CAP/indirizzo → Comune"
issue: https://github.com/laraxot/module_quaeris_fila5/issues/144
status: accepted
owner: Geo
related_story: docs/stories/0041-issue-144-cap-comune-resolver.story.md
---

# Issue #144 — Decisione: resolver CAP/indirizzo → Comune

REQ-11 ammette due strade per associare il Comune della fornitura: dato dai sistemi del
gestore, oppure «regole di classificazione configurate nella piattaforma». La seconda serve
quando il gestore manda un CAP o un indirizzo e non un codice comune.

## Stato verificato

- Nessuna regola CAP/indirizzo → comune esiste in nessuna forma.
- Materiale presente: tabella `geonames_cap` (0 righe in fixture) e modello `GeoNamesCap`;
  `Locality` espone `postal_code` come lista JSON di CAP per comune; `Comune` ha campo `cap`.
- La geocodifica esterna (Google/Nominatim/OSM/Photon) restituisce coordinate, mai un codice
  ISTAT. Un solo punto risale dall'indirizzo al codice (`Address` → `Comune::where('codice', ...)`).

## Decisioni richieste

1. **Fonte della corrispondenza**: popolare `geonames_cap` da una fonte dichiarata, oppure
   eliminarla e derivare tutto da `Locality.postal_code`. Raccomandata la seconda: una fonte
   sola, quella ISTAT già validata in #143.
2. **CAP su più comuni**: gestione esplicita, mai risolto a caso. Proposta: esito `ambiguous`
   senza assegnazione, con lista dei comuni candidati e risoluzione manuale tracciata; mai
   primo-risultato silenzioso.
3. **Esito tracciato**: quale regola, confidenza (univoco/ambiguo/non trovato), fonte
   (catalogo vs geonames). Finisce in un dato di gara: va difeso.
4. **Nessuna chiamata esterna** per un dato che il catalogo locale contiene già; privacy: il
   resolver non espone indirizzi a servizi terzi.

## Condizione di completamento

Fonte e politica di ambiguità approvate → Action di risoluzione su `Locality` (pura, nessun
HTTP), esiti tassonomizzati registrati. Test Pest: CAP univoco → codice atteso; CAP
multi-comune → `ambiguous`; CAP ignoto → `not_found`; nessun servizio esterno invocato.

## Decisione presa (2026-12-15)

- **Fonte**: catalogo locale `Comune` (`comuni-istat.json`), la stessa fonte della gerarchia
  territoriale di Quaeris (#141): una sola verità per i codici ISTAT. `Locality` resta per i
  suoi usi di form; la corrispondenza CAP→comune non si duplica.
- **Ambiguità**: esito `ambiguous` senza assegnazione, candidati nell'esito per la risoluzione
  manuale; mai primo-risultato silenzioso.
- **`geonames_cap`**: eliminata (modello, migration, factory, seeder, policy). Zero righe in
  fixture, nessun chiamante nel codice: nessun servizio la leggeva.
- **Implementazione**: `GetComuneByCapAction::classify()` (`Modules/Geo/app/Actions`, restituisce
  `ComuneByCapResult` con esito/regola/fonte/candidati), test Pest su fixture JSON dedicata.
  Resta fuori scope il wiring nell'import contatti (nessun CAP grezzo arriva oggi al resolver
  da un punto unico) e la risoluzione manuale degli `ambiguous`, che è un flusso operatore.

## Aggiornamento 2026-12-16 (swarm-144)

Wiring e tracciamento implementati come sopra nella story 0041: campo
`cap` su tutti gli ingressi, colonne `istat_code_source`/
`istat_code_outcome`, ambiguo/ignoto senza assegnazione ma con esito.
Resta fuori la risoluzione manuale degli ambigui.


## Aggiornamento 2026-12-16, secondo giro (swarm-144b)

Decisione (b) del commento del 16/12 attuata: CAP ambiguo ristretto dal
nome del comune dichiarato o dal nome candidato nell'indirizzo testuale,
sempre in locale; indirizzo senza CAP non risolto (niente geocodifica
esterna su PII). Risoluzione manuale operatore con provenienza `manuale`,
mai in sovrascrittura. Preesistenti: backfill da attributo-indirizzo con
dry-run; provenienza di codici gia' presenti non inventata. Resta la
migrazione da applicare in deploy: fino ad allora issue aperta.
