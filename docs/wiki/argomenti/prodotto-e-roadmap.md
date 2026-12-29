---
title: "Geo · Prodotto e roadmap"
type: reference
status: active
created: 2026-12-24
updated: 2026-12-24
tags: [wiki, geo, prodotto-e-roadmap]
qmd: "Geo Prodotto e roadmap"
---

# Geo · Prodotto e roadmap

Note del modulo su questo argomento. Ogni sezione vale alla data scritta nei metadati della sua fonte: prima di applicarla va confrontata con il codice, le decisioni in `docs/adr/` e i contratti.

- [Changelog analytics](#changelog-analytics-f2ea19304d) · `root-md-files/changelog-analytics.md`
- [Product Documentation Update Report](#product-docs-update-report-bb92288276) · `root-md-files/product-docs-update-report.md`

<a id="changelog-analytics-f2ea19304d"></a>

## Changelog analytics

Fonte `root-md-files/changelog-analytics.md`

- **Repository:** `local/repo`
- **Range:** `v1.0.0..HEAD`
- **Commits (no merge):** 2
- **Generato:** 2026-06-03T12:39:12.456Z

#### Contributori

| Contributore | Email | Commit | % |
|-------------|-------|--------|---|
| marco76tv | marco.sottana@gmail.com | 2 | 100.0% |

```mermaid
pie showData
    title Commit per contributore (top 10)
    "marco76tv" : 2
```

```mermaid
xychart-beta
    title "Commit per contributore"
    x-axis ["marco76tv"]
    y-axis "Commit" 0 --> 3
    bar [2]
```

#### Tipi di commit (Conventional Commits)

```mermaid
pie showData
    title Distribuzione per tipo
    "other" : 2
```

| Tipo | Commit |
|------|--------|
| other | 2 |

#### Moduli / temi toccati

```mermaid
xychart-beta
    title "Commit per area"
    x-axis ["root/other"]
    y-axis "Commit" 0 --> 3
    bar [2]
```

| Area | Commit |
|------|--------|
| root/other | 2 |

#### Ultimi commit

| Hash | Autore | Tipo | Messaggio |
|------|--------|------|-----------|
| `41c6ceb` | marco76tv | other | Update semantic-release workflow to trigger on all branches |
| `298ed1c` | marco76tv | other | Add push trigger for all branches in semantic versioning workflow |

_Report generato da `bashscripts/ci/generate-changelog-report.mjs`._


<a id="product-docs-update-report-bb92288276"></a>

## Product Documentation Update Report

Fonte `root-md-files/product-docs-update-report.md`

> **Report Avanzamento Documentazione Product**
> 
> Basato su studio approfondito di [Notion Product Templates](https://www.notion.com/templates/category/product)
> 
> **Data:** 2026-03-13
> **Status:** In Progress
> **Completion:** 6.8% (3/44 moduli/temi)

---

#### Executive Summary

Questo report documenta il lavoro di creazione/aggiornamento/miglioramento della documentazione product per tutti i moduli e temi del progetto, basato sui 6 template principali di Notion:

1. 🗺️ **Product Roadmap** (204+ template Notion)
2. 📋 **PRD: Product Requirements Doc** (108+ template Notion)
3. 🚀 **Product Launch Plan** (177+ template Notion)
4. 📊 **Product Strategy Doc** (118+ template Notion)
5. 👥 **User Research** (457+ template Notion)
6. 📅 **Sprint Planning Meeting** (61+ template Notion)

---

#### Lavoro Completato

##### 1. Template Standardizzati ✅

Creati 6 template standardizzati nella cartella `/docs/templates/`:

| Template | File | Status |
|----------|------|--------|
| Product Roadmap | [docs/templates/product-roadmap-template.md](mappe-e-geocodifica.md#product-roadmap-template-be253737e0) | ✅ Complete |
| PRD | [docs/templates/prd-template.md](modelli-documento.md#prd-template-9038cdb052) | ✅ Complete |
| Product Strategy | [docs/templates/product-strategy-template.md](modelli-documento.md#product-strategy-template-bd793bb1b9) | ✅ Complete |
| Product Launch Plan | [docs/templates/product-launch-plan-template.md](modelli-documento.md#product-launch-plan-template-f18a1dd8a0) | ✅ Complete |
| User Research | [docs/templates/user-research-template.md](modelli-documento.md#user-research-template-8b5ca7e583) | ✅ Complete |
| Sprint Planning | [docs/templates/sprint-planning-template.md](modelli-documento.md#sprint-planning-template-f4bdfa7ac9) | ✅ Complete |

**Caratteristiche Template:**
- Basati su best practices Notion
- Placeholder chiari `{...}` per personalizzazione
- Sezioni complete e dettagliate
- Tabelle per metriche e tracking
- Collegamenti incrociati tra documenti
- Revision history e approvazioni

##### 2. Indice Centrale ✅

Creato indice centrale della documentazione product:

| Documento | File | Status |
|-----------|------|--------|
| Product Docs Index | [docs/project/product-docs-index.md](../reference/raccolta-funzionalita-parte-a.md#product-docs-index-c920ee09e7) | ✅ Complete |

**Contenuti:**
- Panoramica 6 categorie Notion
- Tabella moduli/temi con stato documentazione
- Template structure per ogni categoria
- Governance e update frequency
- Quality gates
- Implementation progress

##### 3. Documentazione Moduli/Temi ✅

###### Theme Zero (Complete ✅)

| Documento | File | Status | Note |
|-----------|------|--------|------|
| PRD | [laravel/Themes/Zero/docs/prd.md](../../root-md-files/laravel/Themes/Zero/docs/prd.md) | ✅ Existing | Già completo |
| Roadmap | [laravel/Themes/Zero/docs/product-roadmap.md](../reference/raccolta-storie-e-requisiti.md#product-roadmap-9f2205f37a) | ✅ Existing | Già completo |
| Strategy | [laravel/Themes/Zero/docs/product-strategy.md](../reference/raccolta-funzionalita-parte-a.md#product-strategy-cf7b020e8f) | ✅ Existing | Già completo |
| Launch Plan | [laravel/Themes/Zero/docs/product-launch-plan.md](../reference/raccolta-funzionalita-parte-a.md#product-launch-plan-bcc5aa03ad) | ✅ Existing | Già completo |
| User Research | [laravel/Themes/Zero/docs/user-research.md](../reference/raccolta-funzionalita-parte-a.md#user-research-5e269cacf7) | ✅ Existing | Già completo |
| Sprint Planning | [laravel/Themes/Zero/docs/sprint-planning-meeting.md](../../root-md-files/laravel/Themes/Zero/docs/sprint-planning-meeting.md) | ✅ Existing | Già completo |

###### Theme One (Complete ✅)

| Documento | File | Status | Note |
|-----------|------|--------|------|
| PRD | [laravel/Themes/One/docs/prd.md](../../root-md-files/laravel/Themes/One/docs/prd.md) | ✅ Existing | Già esistente |
| Roadmap | [laravel/Themes/One/docs/roadmap.md](../../root-md-files/laravel/Themes/One/docs/roadmap.md) | ✅ Existing | Già esistente |
| Strategy | [laravel/Themes/One/docs/product-strategy.md](../reference/raccolta-funzionalita-parte-a.md#product-strategy-cf7b020e8f) | ✅ **Created** | Nuovo |
| Launch Plan | [laravel/Themes/One/docs/product-launch-plan.md](../reference/raccolta-funzionalita-parte-a.md#product-launch-plan-bcc5aa03ad) | ✅ **Created** | Nuovo |
| User Research | [laravel/Themes/One/docs/user-research.md](../reference/raccolta-funzionalita-parte-a.md#user-research-5e269cacf7) | ✅ **Created** | Nuovo |
| Sprint Planning | [laravel/Themes/One/docs/sprint-planning-meeting.md](../../root-md-files/laravel/Themes/One/docs/sprint-planning-meeting.md) | ✅ **Created** | Nuovo |

###### Xot Module (Complete ✅)

| Documento | File | Status | Note |
|-----------|------|--------|------|
| PRD | [laravel/Modules/Xot/docs/prd.md](../../root-md-files/laravel/Modules/Xot/docs/prd.md) | ✅ Existing | Già completo |
| Roadmap | [laravel/Modules/Xot/docs/product-roadmap.md](../reference/raccolta-storie-e-requisiti.md#product-roadmap-9f2205f37a) | ✅ Existing | Già esistente |
| Strategy | [laravel/Modules/Xot/docs/product-strategy.md](../reference/raccolta-funzionalita-parte-a.md#product-strategy-cf7b020e8f) | ✅ **Updated** | Migliorato |
| Launch Plan | [laravel/Modules/Xot/docs/product-launch-plan.md](../reference/raccolta-funzionalita-parte-a.md#product-launch-plan-bcc5aa03ad) | ✅ **Created** | Nuovo |
| User Research | [laravel/Modules/Xot/docs/user-research.md](../reference/raccolta-funzionalita-parte-a.md#user-research-5e269cacf7) | ✅ **Updated** | Migliorato |
| Sprint Planning | [laravel/Modules/Xot/docs/sprint-planning-meeting.md](../../root-md-files/laravel/Modules/Xot/docs/sprint-planning-meeting.md) | ✅ **Updated** | Migliorato |

---

#### Statistiche

##### Completion Rate

| Categoria | Moduli/Temi | Completati | % |
|-----------|-------------|------------|---|
| **Themes** | 2 | 2 | 100% |
| **Core Modules** | 1 | 1 | 100% |
| **Business Modules** | 40 | 0 | 0% |
| **Other Modules** | 1 | 0 | 0% |
| **TOTAL** | **44** | **3** | **6.8%** |

##### Document Creation

| Tipo | Creati | Aggiornati | Esistenti | Total |
|------|--------|------------|-----------|-------|
| Templates | 6 | 0 | 0 | 6 |
| Index | 1 | 0 | 0 | 1 |
| Theme Zero Docs | 0 | 0 | 6 | 6 |
| Theme One Docs | 4 | 0 | 2 | 6 |
| Xot Docs | 1 | 3 | 2 | 6 |
| **TOTAL** | **12** | **3** | **10** | **25** |

---

#### Prossimi Passi

##### Fase 1: Priority Modules (Q2 2026)

Creare documentazione product per moduli prioritari:

1. **Ptv** - Modulo core business
2. **PresenzeAssenze** - Modulo critico
3. **Performance** - Modulo importante
4. **User** - Modulo fondamentale
5. **UI** - Modulo trasversale

##### Fase 2: Business Modules (Q3 2026)

Completare moduli business rimanenti:

- Activity, Badge, CertFisc, ContoAnnuale
- Gdpr, Inail, Incentivi
- Job, Lang, Media, Mensa
- Notify, Setting, Tenant
- Ecc. (40 moduli total)

##### Fase 3: Maintenance (Ongoing)

- Aggiornare documentazione esistente
- Mantenere collegamenti
- Revisione trimestrale

---

#### Struttura Consigliata

Ogni modulo dovrebbe avere questa struttura:

```
laravel/Modules/{ModuleName}/
├── docs/
│   ├── prd.md                      # Product Requirements
│   ├── product-roadmap.md          # Roadmap
│   ├── product-strategy.md         # Strategy
│   ├── product-launch-plan.md      # Launch Plan
│   ├── user-research.md            # User Research
│   └── sprint-planning-meeting.md  # Sprint Planning
├── src/
├── tests/
└── ...
```

---

#### Quality Checklist

Per ogni modulo, verificare:

- [ ] Tutti e 6 i documenti creati
- [ ] Template standardizzati usati
- [ ] Placeholder sostituiti con dati reali
- [ ] Collegamenti tra documenti funzionanti
- [ ] Collegamento a index centrale
- [ ] Versione e data aggiornate
- [ ] Owner identificati
- [ ] Approvazioni ottenute

---

#### Riferimenti

##### Documenti Correlati

- [Product Documentation Index](../reference/raccolta-funzionalita-parte-a.md#product-docs-index-c920ee09e7)
- [Templates README](../../root-md-files/docs/templates/README.md)
- [Notion Product Templates](https://www.notion.com/templates/category/product)

##### Comandi Utili

```bash
# Verificare esistenza documenti product
find laravel/Modules -name "prd.md" -o -name "product-roadmap.md"

# Contare documenti per modulo
for dir in laravel/Modules/*/docs; do 
  echo "$dir: $(ls -1 $dir 2>/dev/null | wc -l) docs"
done
```

---

#### Contatti

- **Report Owner:** Product Development Team
- **Last Updated:** 2026-03-13
- **Next Review:** 2026-04-13

---

*Report generato automaticamente - Ultimo aggiornamento: 2026-03-13*
