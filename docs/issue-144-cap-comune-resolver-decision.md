---
title: "Issue #144 — Decisione: resolver CAP/indirizzo → Comune"
issue: https://github.com/laraxot/module_quaeris_fila5/issues/144
status: decision-needed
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
