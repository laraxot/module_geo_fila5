---
document_type: story
updated: 2026-12-16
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

## Addendum 2026-12-15 — schema atterrato su dev

Lo schema è atterrato con il commit dei livelli territoriali (#81): tabelle
`territorial_levels` (`type` come dato, `code`, `name`, `valid_from`, `valid_to`) e
`territorial_level_members` (`territorial_level_id`, `comune_code` ISTAT, validità
propria; più livelli per comune ammessi), modelli e factory in Geo,
`ListUnassignedComuniAction` per i comuni senza livello del tipo richiesto, blocco
`territorio` in `Quaeris/config/config.php`. Migrazioni additive
`2026_12_15_000003`/`000004`: colonna `source` (fonte ufficiale dichiarata per riga) e
unique `(type, code, valid_from)` / `(territorial_level_id, comune_code, valid_from)`.
Resta aperto solo il quarto criterio: i perimetri ATO reali e la loro fonte
(discussione #70) — le tabelle nascono vuote, nessun dato inventato.

## Addendum 2026-12-16 — fonte su tutto il perimetro, comando registrato

La fonte si dichiara anche sulle appartenenze (`territorial_level_members.source`, migrazione
additiva `2026_12_16_000001`), `--apply` la richiede per `levels` e `members`, e rilanciare un
file identico con una fonte nuova la scrive sulle righe esistenti (prima: `unchanged`, limite
noto). `GeoServiceProvider` dichiara `$module_dir`: senza, `geo:territory:import` non era
registrato e le migrazioni Geo non venivano caricate. Dettaglio e misure:
`issue-142-fonte-perimetro-appartenenze.story.md`. Resta il quarto criterio: perimetri reali e
atto (#70), tabelle vuote, nessun dato inventato.
