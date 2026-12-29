---
title: "Geo · Documentazione, wiki e strumenti per agenti"
type: reference
status: active
created: 2026-12-24
updated: 2026-12-24
tags: [wiki, geo, documentazione-e-agenti]
qmd: "Geo Documentazione, wiki e strumenti per agenti"
---

# Geo · Documentazione, wiki e strumenti per agenti

Note del modulo su questo argomento. Ogni sezione vale alla data scritta nei metadati della sua fonte: prima di applicarla va confrontata con il codice, le decisioni in `docs/adr/` e i contratti.

- [AGENTS.md — wiki Geo](#agents-0eea41365f) · `llm-wiki/AGENTS.md`
- [Html2Pdf - Panoramica e Installazione](#index-974903b146) · `presenze-assenze/docs/html2pdf/index.md`
- [Html2Pdf - Panoramica e Installazione](#index-9e251d4442) · `questionari/docs/html2pdf/index.md`
- [AGENTS.md — schema Geo](#agents-47fb70563b) · `schema/AGENTS.md`
- [Geo Wiki Archive](#readme-ea4157a11f) · `wiki/_archive/README.md` · archivio
- [ADR: Standardized Geo Architecture (2026.1)](#standardized-geo-architecture-40421f2697) · `wiki/decisions/standardized-geo-architecture.md`

<a id="agents-0eea41365f"></a>

## AGENTS.md — wiki Geo

Fonte `llm-wiki/AGENTS.md`

Fonte canonica: [istruzioni per le wiki di moduli e temi](../../../../Xot/docs/wiki/AGENTS.md).


<a id="index-974903b146"></a>

## Html2Pdf - Panoramica e Installazione

Fonte `presenze-assenze/docs/html2pdf/index.md`

Questa sezione fornisce una panoramica generale della libreria Html2Pdf, le novità dell'ultima versione, le istruzioni per l'installazione e l'architettura di integrazione nel progetto.

**Menu di Navigazione:**
*   [Utilizzo Base e Layout](integrazioni.md#usage-551edd806e)
*   [Guida agli Stili](integrazioni.md#styling-9d12df43de)
*   [Funzionalità Avanzate](integrazioni.md#advanced-80d8589d27)
*   [Integrazione con Laravel e Best Practices](integrazioni.md#laravel-aca1afaf68)
*   [Configurazione della Sicurezza](integrazioni.md#security-c13e293260)

---

#### 📋 Panoramica

**Html2Pdf** è una libreria PHP per convertire HTML in PDF, utilizzata in Laraxot/PTVX per generare documenti PDF da template Blade. Basata su TCPDF, supporta PHP 7.2-8.4.

**Repository:** https://github.com/spipu/html2pdf  
**Versione utilizzata:** ^5.2 → **Aggiornato a 5.3.3** (Giugno 2025)  
**Licenza:** OSL-3.0

---

#### 🆕 **Novità Versione 5.3.x (2025)**

##### 🔒 **Security Service Avanzato**
Html2Pdf 5.3+ include un [servizio di sicurezza](integrazioni.md#security-c13e293260) configurabile per proteggere da accessi non autorizzati.

##### 📝 **Supporto Readonly Attributes**
Nuovo supporto per attributi `readonly` negli elementi input e textarea.

##### 📄 **Classe html2pdf-same-page**
Previene la divisione di tabelle tra pagine multiple.

##### 🎨 **CSS con Variabili di Pagina**
Utilizzo di `[[page_cu]]` nei nomi delle classi CSS.

##### 🏷️ **Nuovi Tag HTML Supportati**
- `<strike>` - Testo barrato
- `<figure>` - Contenitori di figure

##### 🔧 **Miglioramenti Tecnici**
- **PHP 8.4 Full Support**
- **TCPDF Updated**
- **Performance e Memory Usage migliorati**

---

#### 🚀 Installazione e Configurazione

##### Composer Installation
```bash
composer require spipu/html2pdf
```

##### Dipendenze Richieste
```json
{
    "require": {
        "php": ">=7.2",
        "spipu/html2pdf": "^5.2",
        "tecnickcom/tcpdf": "^6.6"
    }
}
```

##### Estensioni PHP Necessarie
```ini
extension=gd
extension=mbstring
```

---

#### 🏗️ Architettura nel Progetto

##### Struttura di Integrazione
```
Modules/Xot/
├── app/
│   ├── Actions/
│   │   ├── Pdf/
│   │   │   ├── GetPdfContentByRecordAction.php    # PDF da record
│   │   │   ├── ContentPdfAction.php               # PDF da HTML/view
│   │   │   ├── StreamDownloadPdfAction.php        # Download diretto
│   │   │   └── Engine/
│   │   │       ├── SpipuPdfByHtmlAction.php       # Engine spipu
│   │   │       └── SpatiePdfByHtmlAction.php      # Engine spatie
│   └── Datas/
│       └── PdfData.php                            # DTO PDF
```

##### Engine Supportati
```php
enum PdfEngineEnum
{
    case SPIPU;    // spipu/html2pdf (default)
    case SPATIE;   // spatie/laravel-pdf (alternative)
}
```


<a id="index-9e251d4442"></a>

## Html2Pdf - Panoramica e Installazione

Fonte `questionari/docs/html2pdf/index.md`

Testo uguale o quasi a [Html2Pdf - Panoramica e Installazione](#index-974903b146). Originale: `git cat-file -p bc0881d199fa559ce7c7a54e342f1a3aa8d965ad`.


<a id="agents-47fb70563b"></a>

## AGENTS.md — schema Geo

Fonte `schema/AGENTS.md`

Fonte canonica: [istruzioni per le wiki di moduli e temi](../../../../Xot/docs/wiki/AGENTS.md).


<a id="readme-ea4157a11f"></a>

## Geo Wiki Archive

Fonte `wiki/_archive/README.md` · archivio

Testo uguale o quasi a [Topic readme](../reference/raccolta-conoscenza.md#readme-be343e66f1). Originale: `git cat-file -p 85c02afa7744aa9b313b812c5fafa244f4fe1ce2`.

Righe presenti solo qui:

Bucket canonico di archivio interno al wiki (`docs/wiki/_archive`).
Nota: diverso da `docs/archive` esterno.


<a id="standardized-geo-architecture-40421f2697"></a>

## ADR: Standardized Geo Architecture (2026.1)

Fonte `wiki/decisions/standardized-geo-architecture.md`

#### Status
**Proposed / Accepted** (2026-04-22)

#### Context
The project shifted towards complex, multi-step wizards for resource creation (e.g., Ticket Creation). Legacy geographic components using standard Shadow DOM and raw initialization suffered from:
1. "Blank map" syndrome when placed in hidden steps.
2. Disappearing map instances on Livewire state updates.
3. Inconsistent UI controls and missing icons due to escaping.

#### Decision
We standardize all geographic components on the **"Guarded Light DOM"** pattern.

##### Key Rules
1. **Light DOM**: Components must use `createRenderRoot() { return this; }`.
2. **Guarded Pane**: The Leaflet map container must be wrapped in Lit's `guard` directive with an empty dependency array `[]` to prevent re-renders of the map pane.
3. **Responsive Invalidation**: Implementation of `ResizeObserver` + `invalidateSize()` is mandatory for all map-based components.
4. **Template Icons**: Icons must be exported as `html` template results, not raw strings, to ensure proper SVG rendering.
5. **Agnostic Components**: Remove legacy Laravel controllers; rely on Actions and direct model-based interaction for data persistence.

#### Consequences
- **Positive**: 100% stability in Wizards and Tabs. Shared styles (Vanilla CSS) are easier to apply (no more `:host` and `::part` complexity for basic layout).
- **Negative**: Greater care needed with global CSS namespace (since components are in Light DOM), but minimized by using specific BEM classes like `.map-picker-leaflet-pane`.
- **Neutral**: Unified visual language across all pickers (Coordinate, Place, Geopoint, Map).

#### Participants
- Antigravity AI
- Project Lead (USER)
