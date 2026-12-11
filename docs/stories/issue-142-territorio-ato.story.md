---
title: "ATO territoriale: schema proposto, fonte ufficiale da procurare (niente migrazione)"
issue: https://github.com/laraxot/module_quaeris_fila5/issues/142
status: decision-needed
date: 2026-12-11
module: Geo
---

# #142 — ATO non esiste: nessuna tabella di livelli territoriali

## Contesto

REQ-11: associare il Comune della fornitura ai livelli territoriali (ATO incluso),
con tipi configurabili e più livelli per comune. Verificato: i livelli Geo sono tre
modelli Sushi fissi (Region/Province/Locality su JSON); `Locality.id` è il campo
`codice` del JSON, cioè il codice ISTAT del comune — ma nessun file del modulo lo
dichiarava. Nessuna tabella livelli, nessuna fonte perimetri ATO. #145 chiede una
tech-spec *prima* delle migrazioni.

## Decisione

Nessuna migrazione in questo batch: senza fonte ufficiale (perimetri ATO, mapping
ISTAT→ATO) le tabelle nascerebbero vuote e #145 aggiungerebbe subito la validità
temporale. Il deliverable è la tech-spec minima con schema proposto
(`territory_levels` con `type` come dato + `source`; pivot `locality_levels`
istat_code↔level_id molti-a-molti; comuni non assegnati come elenco visibile) e il
template di richiesta formale della fonte, in `docs/territorio-ato-decisione.md`.
Unico codice toccato: la dichiarazione che `Locality.id` è il codice ISTAT del comune,
nel docblock del modello.

## Implementazione

- `laravel/Modules/Geo/docs/territorio-ato-decisione.md` (nuovo): stato, schema, template.
- `laravel/Modules/Geo/app/Models/Locality.php` (docblock, riga `@property int $id`):
  nota che l'id è il codice ISTAT del comune. Nessun comportamento cambiato.

## Verifica

Integrazione centrale: approvare schema+fonte → migrazione e modelli in Geo, test di
associazione comune→livello e di elenco non assegnati (Pest, da eseguire solo con via
libera in CI monorepo). `php -l` sul modello eseguito in questo batch: OK.
