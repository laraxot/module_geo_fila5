---
title: "Geo Wiki Index"
type: index
module: Geo
tags: [geo, wiki, index, map-lit, leaflet]
created: 2026-04-15
updated: 2026-11-23
qmd: "geo module wiki index map-lit leaflet marker popup"
issues:
  - "https://github.com/laraxot/module_geo_fila5/issues/47"
discussions:
  - "https://github.com/laraxot/base_fixcity_fila5/discussions/273"
related:
  - ./concepts/ai-harness-geo-discipline.md
  - ../../../../../docs/wiki/concepts/hackernoon-ai-coding-tips-fixcity-map.md
---

# Geo Module Wiki

**Da leggere per prima: [Geo in breve](sintesi.md)**, con decisioni, regole e contratti in una pagina.

## Picker

- [picker-marker-and-controls-on-host-pages](./concepts/picker-marker-and-controls-on-host-pages.md) - marker con tipo/stato e pulsanti opachi nelle pagine ospiti (DCP-152)
- [coordinate-picker-field](./concepts/coordinate-picker-field.md) - il campo Filament del picker e il suo componente Lit
- [coordinate-picker-design-comuni-runtime-rule](./concepts/coordinate-picker-design-comuni-runtime-rule.md) - regola runtime del picker nelle pagine Design Comuni
- [geo-map-lit](reference/raccolta-conoscenza.md#geo-map-lit-cde24e6b71) - il componente mappa `geo-map-lit`
- [Elenco completo dei concept](./concepts/index.md) - tutti i 148 concept della cartella, uno per riga

## AI / second brain

- [ai-harness-geo-discipline](./concepts/ai-harness-geo-discipline.md)
- [hackernoon-ai-coding-tips-fixcity-map](../../../../../docs/wiki/concepts/hackernoon-ai-coding-tips-fixcity-map.md)
- [bmad/architecture](../../../../../docs/wiki/bmad/architecture.md)
- [ai-harness-module-discipline](../../docs/wiki/concepts/ai-harness-module-discipline.md)
- [second-brain-local-discipline](./concepts/second-brain-local-discipline.md) → canon Xot


## Indices
- [Rules](rules/index.md)
- [Skills](skills/index.md)
- [Commands](commands/index.md)
- [Memories](memories/index.md)
- [Concepts](concepts/index.md)
- [Rules](rules/index.md)
- [Skills](skills/index.md)
- [Commands](commands/index.md)
- [Memories](memories/index.md)
- [Concepts](concepts/index.md)
- [Rules](rules/index.md)
- [Skills](skills/index.md)
- [Commands](commands/index.md)
- [Memories](memories/index.md)
- [Concepts](concepts/index.md)

## Nota frontoffice (tema Sixteen)

## Map-lit /it (2026-06)

**Ricostruzione:** [geo-map-lit-reconstruction-guide.md](concepts/geo-map-lit-reconstruction-guide.md) · [geo-map-fixes-registry.md](concepts/geo-map-fixes-registry.md) · hub root [map-lit-reconstruction-hub.md](../../../../../docs/wiki/memories/map-lit-reconstruction-hub.md)

- [map-lit-it-incidents-2026.md](troubleshooting/map-lit-it-incidents-2026.md) — STORY-121…129 runbook
- [map-popup-header-whitespace-fix.md](troubleshooting/map-popup-header-whitespace-fix.md) — vuoto popup header→Tipologia
- [farmshops-eu-applicability-fixcity.md](concepts/farmshops-eu-applicability-fixcity.md) — pattern cluster
- [farmshops-cluster-type-icons-study.md](concepts/farmshops-cluster-type-icons-study.md) — STORY-284 gap stato→icone tipo
- [map-lit-legend-types.md](concepts/map-lit-legend-types.md) — STORY-094 legenda tipologie
- [map-lit-cluster-type-icons.md](concepts/map-lit-cluster-type-icons.md) — icone tipo cluster 14px (non stato)
- [map-legend-status-semantics.md](concepts/map-legend-status-semantics.md) — STORY-125 stato vs tipologia
- [geo-map-popup-bem.md](concepts/geo-map-popup-bem.md) — block `popup`, `<div class="popup__header">`
- [geo-map-marker-status-background.md](concepts/geo-map-marker-status-background.md) — marker stato + pad bianco + punta
- [bem-modifier-dom-contract.md](rules/bem-modifier-dom-contract.md) — vietato `.popup--loading .popup__footer`


Il **guscio** delle pagine pub (Tailwind + [DaisyUI docs](https://daisyui.com/docs/) + parity classi Design Comuni) è di competenza del tema; i componenti **Lit** mappa (`coordinate-picker-lit`, `map-lit`, …) non dipendono da DaisyUI ma convivono nello stesso bundle Vite del tema. Indice stack: [design-comuni-class-mapping](../../../../Themes/Sixteen/docs/wiki/entities/design-comuni-class-mapping.md). **Valutazione DaisyUI** (pro/contro, percentuali): [daisyui-pro-contro-metriche](../../../Cms/docs/wiki/reference/raccolta-funzionalita.md#daisyui-pro-contro-metriche-b13bc457f3).

## On-Demand Workflow

```bash
qmd search "Geo <topic>" --limit 5
```

---
*Updated: 2026-06-03 — ricostruzione map-lit, marker pin, popup header fix*

## Composer / nwidart

- [composer-root-minimal-nwidart](concepts/composer-root-minimal-nwidart.md) — root skeleton nwidart (modello fixcity)

<!-- pagine:inizio -->

## Pagine per argomento

- [Altri argomenti](argomenti/altri-argomenti.md): 4 documenti
- [Architettura e principi](argomenti/architettura.md): 1 documenti
- [Dati, modelli e migrazioni](argomenti/dati.md): 3 documenti
- [Documentazione, wiki e strumenti per agenti](argomenti/documentazione-e-agenti.md): 6 documenti
- [Filament](argomenti/filament.md): 1 documenti
- [Git, sincronizzazione e conflitti](argomenti/git-e-conflitti.md): 1 documenti
- [Integrazioni e API](argomenti/integrazioni.md): 11 documenti
- [Mappe, indirizzi e geocodifica](argomenti/mappe-e-geocodifica.md): 4 documenti
- [Materiale di altri progetti](argomenti/materiale-altri-progetti.md): 3 documenti
- [Modelli di documento](argomenti/modelli-documento.md): 13 documenti
- [Modelli per i conflitti Git](argomenti/modelli-git.md): 5 documenti
- [Prestazioni](argomenti/prestazioni.md): 1 documenti
- [Prodotto e roadmap](argomenti/prodotto-e-roadmap.md): 2 documenti
- [Qualità del codice](argomenti/qualita-del-codice.md): 2 documenti
- [Sicurezza e privacy](argomenti/sicurezza-e-privacy.md): 4 documenti
- [Story aperte](argomenti/storie-aperte.md): 25 documenti
- [Story concluse](argomenti/storie-concluse.md): 5 documenti
- [Test](argomenti/test.md): 1 documenti

## Raccolte dei documenti storici

- [Architettura parte a](reference/raccolta-architettura-parte-a.md): 93 documenti
- [Architettura](reference/raccolta-architettura.md): 71 documenti
- [Conoscenza](reference/raccolta-conoscenza.md): 74 documenti
- [Diagnostica](reference/raccolta-diagnostica.md): 39 documenti
- [Funzionalita parte a](reference/raccolta-funzionalita-parte-a.md): 258 documenti
- [Funzionalita parte b](reference/raccolta-funzionalita-parte-b.md): 9 documenti
- [Funzionalita](reference/raccolta-funzionalita.md): 261 documenti
- [Interfaccia](reference/raccolta-interfaccia.md): 110 documenti
- [Sicurezza](reference/raccolta-sicurezza.md): 16 documenti
- [Storie e requisiti parte a](reference/raccolta-storie-e-requisiti-parte-a.md): 69 documenti
- [Storie e requisiti parte b](reference/raccolta-storie-e-requisiti-parte-b.md): 1 documenti
- [Storie e requisiti parte c](reference/raccolta-storie-e-requisiti-parte-c.md): 1 documenti
- [Storie e requisiti parte d](reference/raccolta-storie-e-requisiti-parte-d.md): 1 documenti
- [Storie e requisiti parte e](reference/raccolta-storie-e-requisiti-parte-e.md): 128 documenti
- [Storie e requisiti parte f](reference/raccolta-storie-e-requisiti-parte-f.md): 100 documenti
- [Storie e requisiti](reference/raccolta-storie-e-requisiti.md): 241 documenti
- [Strumenti](reference/raccolta-strumenti.md): 150 documenti
- [Verifiche parte a](reference/raccolta-verifiche-parte-a.md): 120 documenti
- [Verifiche parte b](reference/raccolta-verifiche-parte-b.md): 157 documenti
- [Verifiche](reference/raccolta-verifiche.md): 1 documenti

<!-- pagine:fine -->
