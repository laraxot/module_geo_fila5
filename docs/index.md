---
title: "Index"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-12-24
qmd: "INDEX"
issues: []
discussions: []
---

# Geo Module Documentation Index

<!-- p4-docs-geo: ingresso unico -->
**Punto d'ingresso unico della documentazione del modulo Geo.** `00-index.md` è superseded da questo file (resta per cronologia, non viene aggiornato).

## Navigazione rapida

- [Mappa di migrazione della radice](wiki/reference/raccolta-architettura.md#docs-migration-map-4825e5b72d) - dove andrebbe ognuno dei 622 file della radice di `docs/` (proposta, nessuno spostamento eseguito)
- [Story BMAD](stories/index.md) - cronologia e backlog delle story del modulo
- [Wiki del modulo](./wiki/index.md) - concept, regole e troubleshooting; indice dei concept in [wiki/concepts/index.md](./wiki/concepts/index.md)
- [Log del wiki](./wiki/log.md) - cronologia dei cambiamenti alla conoscenza del modulo
- [Registro decisioni](wiki/reference/raccolta-conoscenza.md#decision-log-bb8b5a454e) - decisioni di struttura e di allineamento
- [Panoramica del modulo](./README.md)

## Documentation Structure

### 📚 Core Documentation

- [**Architecture Overview**](wiki/reference/raccolta-architettura.md#architecture-4e03c430fc) - Technical architecture and system design
- [**Component Analysis**](wiki/reference/raccolta-storie-e-requisiti-parte-f.md#story-map-component-analysis-62ab585b76) - Deep dive on map component philosophy and best practices
- [**Project Strategy**](wiki/reference/raccolta-funzionalita-parte-a.md#product-strategy-dbd180c124) - Strategic vision and roadmap
- [**Technical Implementation**](wiki/reference/raccolta-funzionalita-parte-a.md#technical-59a29b69ea) - Technical guidelines and patterns

### 🚀 Features & Capabilities

- [**Address Implementation**](wiki/reference/raccolta-funzionalita.md#address-implementation-6500a25a36) - Address handling and validation
- [**Address Autocomplete**](wiki/reference/raccolta-funzionalita.md#address-autocomplete-dd70f0d409) - Smart address suggestions
- [**Map Components**](wiki/reference/raccolta-funzionalita-parte-a.md#leaflet-marker-map-input-1f7678dadb) - Interactive map components
- [**Advanced Features**](wiki/reference/raccolta-funzionalita.md#advanced-features-14f53a11a4) - Power user features
- [**Product Roadmap**](wiki/reference/raccolta-storie-e-requisiti.md#product-roadmap-87926597fc) - Future development plans

### 🔧 Integration & Usage

- [**Coordinate Picker Purpose & Architecture**](./coordinate-picker-purpose.md) - Scopo, utilità e implementazione del componente mappa per wizard ticket
- [**Mappa di sola lettura (`<x-geo::point-map>`, `CoordinatePicker::readOnly()`)**](./wiki/concepts/point-map-readonly.md) - Mostrare un punto senza poterlo modificare (riepilogo wizard, DCP-33)
- [**SVG Icon Architecture**](./coordinate-picker-purpose.md#-svg-icon-architecture-no-hardcoded-svg) - Regola DRY: SVG separati in `resources/svg/`, no inline hardcoded
- [**Filament Components**](wiki/reference/raccolta-interfaccia.md#filament-forms-components-421e593ffe) - Filament forms components, web components (Lit.dev), and integration patterns
- [**Filament Integration**](wiki/reference/raccolta-interfaccia.md#filament-extension-rules-7839f03c51) - Filament PHP integration patterns

### 🎨 Assets & Icons

**SVG Icons (resources/svg/)**:
- `magnifying-glass.svg` - Search icon for address input
- `location.svg` - Geolocation button
- `layer.svg` - Layer switcher (street/satellite/topo)
- `crosshair.svg` - Center map crosshair
- `arrows-pointing-out.svg` / `arrows-pointing-in.svg` - Fullscreen toggle
- `map-icon-plus.svg` / `map-icon-minus.svg` - Zoom controls
- [**Web Components & Build Architecture**](wiki/reference/raccolta-interfaccia.md#filament-forms-components-421e593ffe) - Lit.dev web component pattern, module vs theme asset separation
- [**MCP Servers**](wiki/reference/raccolta-strumenti.md#mcp-server-recommended-1a40b1adf4) - Recommended Model Context Protocol servers
- [**App Integration**](wiki/reference/raccolta-funzionalita.md#app-integration-6ca8d19f6a) - Integration with main application
- [**Address Migration**](wiki/reference/raccolta-architettura.md#address-migration-guide-e9b7799616) - Migration guides and patterns

### 📊 Analysis & Research

- [**Model Analysis**](wiki/reference/raccolta-architettura.md#analisi-modelli-doppi-8e1dd0f0c3) - Duplicate models analysis and recommendations
- [**Code Quality Analysis**](wiki/reference/raccolta-verifiche-parte-b.md#code-quality-analysis-0e66c7d3e4) - Code quality metrics and improvements
- [**User Research**](wiki/reference/raccolta-funzionalita-parte-a.md#user-research-48c8d57f4a) - User experience research findings
- [**Domain Research**](./_integration/archive/here-com.md) - Geographic domain research

### 🛠️ Development & Tools

- [**Sprint Planning**](wiki/reference/raccolta-storie-e-requisiti-parte-f.md#sprint-planning-785295358b) - Sprint planning and tracking
- [**Project Management**](wiki/reference/raccolta-funzionalita-parte-a.md#project-af6e2053e8) - Project management documentation
- [**PHPStan Fixes**](wiki/reference/raccolta-verifiche-parte-b.md#phpstanes-ee172355ed) - Code quality fixes and improvements
- [**Vite Build Configuration**](wiki/reference/raccolta-interfaccia.md#vite-build-configuration-81243c5640) - Vite 7.x + Tailwind 4.x setup per moduli
- [**Configuration**](../config/config.php) - Module configuration

### 📁 Stories & Tasks

- [**Map Component Enhancement Story**](../../_bmad/bmm/4-implementation/bmad-create-story/story-map-ticket-wizard.md) - Enhanced map component for ticket wizard
- [**Address Input Story**](../../_bmad/bmm/4-implementation/bmad-create-story/discover-inputs.md) - Address input implementation

### 📋 Guidelines & Best Practices

- [**Design Rules**](wiki/reference/raccolta-interfaccia.md#filament-extension-rules-7839f03c51) - Filament component design rules
- [**Consolidation Analysis**](wiki/reference/raccolta-funzionalita.md#analisi-moduli-ottimizzazioni-5b8c64b2ce) - Module consolidation guidelines
- [**Performance Guidelines**](wiki/reference/raccolta-funzionalita-parte-a.md#technical-59a29b69ea) - Performance optimization patterns

### 🔗 Related Modules

- **Fixcity Module** - Main application module using Geo components
  - [Ticket Wizard Implementation](../../Fixcity/docs/ticket-wizard-frontoffice.md)
  - [Address Integration](../../Fixcity/docs/address-implementation.md)

## Quick Reference

| Topic | File | Status |
|-------|------|--------|
| **AddressInput Component** | [address-input-component.md](wiki/reference/raccolta-interfaccia.md#address-input-component-37e71a1d93) | ✅ Active |
| **Location Spinner UX** | [location-spinner-ux.md](wiki/reference/raccolta-funzionalita-parte-a.md#location-spinner-ux-ed05e1672b) | ✅ Active |
| AddressField Component (legacy) | [address-field-component.md](wiki/reference/raccolta-interfaccia.md#address-field-component-d7bfa1a37e) | ⚠️ Legacy |
| AddressResource | [address-resource.md](wiki/reference/raccolta-interfaccia.md#address-resource-a220b4c29b) | ✅ Active |
| Module Boundary Philosophy | [../Fixcity/docs/MODULE-BOUNDARY-PHILOSOPHY.md](../../Fixcity/docs/MODULE-BOUNDARY-PHILOSOPHY.md) | ✅ Active |
| README / Overview | [README.md](./README.md) | ✅ Active |

## Filament Components

### Forms
- **AddressInput** — Single address input with geolocation → [address-input-component.md](wiki/reference/raccolta-interfaccia.md#address-input-component-37e71a1d93)
- **AddressField** (Forms/Components) — Full address section with cascading selects
- **AddressesField** — Repeater for multiple addresses
- **LeafletMarkerMapInput** — Interactive map with draggable marker → [story-map-component-analysis.md](wiki/reference/raccolta-storie-e-requisiti-parte-f.md#story-map-component-analysis-62ab585b76)

### Resources
- **AddressResource** — CRUD for addresses → `./filament/address-resource.md`
- **LocationResource** — CRUD for locations

### Widgets
- **LocationWidget** — Map display widget
- **LocationMapTableWidget** — Table with map integration

## Architecture

- [README.md](./README.md) — Module overview
- [architectural-philosophy.md](wiki/reference/raccolta-architettura.md#architectural-philosophy-6e4aae0370) — Architecture patterns
- [00-index.md](./00-index.md) — Legacy index

## Actions (Geocoding)

| Action | File |
|--------|------|
| GetCoordinatesFromAddressAction | `app/Actions/GetCoordinatesByAddressAction.php` |
| GetAddressFromNominatimAction | `app/Actions/Nominatim/GetAddressFromNominatimAction.php` |
| GetAddressFromGoogleMapsAction | `app/Actions/GoogleMaps/GetAddressFromGoogleMapsAction.php` |
| GetAddressFromMapboxAction | `app/Actions/Mapbox/GetAddressFromMapboxAction.php` |
| CalculateDistanceAction | `app/Actions/CalculateDistanceAction.php` |

## Models

- **Address** — `app/Models/Address.php`
- **Location** — `app/Models/Location.php`
- **Locality** — `app/Models/Locality.php`
- **Province** — `app/Models/Province.php`
- **Region** — `app/Models/Region.php`
- **ComuneJson** — `app/Models/ComuneJson.php` (preferred over Comune)
- **Place** — `app/Models/Place.php` (enhanced with geolocation)

## Translations

- Italian: `lang/it/address.php`
- English: `lang/en/address.php`

---

## 📋 DEDUPLICATION NOTICE

This module has many duplicate files in docs/. Key actions taken:

### Consolidated Documents
- ✅ **Model Analysis** - [analisi-modelli-doppi.md](wiki/reference/raccolta-architettura.md#analisi-modelli-doppi-8e1dd0f0c3) - Single source of truth
- ✅ **Map Component Analysis** - [story-map-component-analysis.md](wiki/reference/raccolta-storie-e-requisiti-parte-f.md#story-map-component-analysis-62ab585b76) - Comprehensive guide
- ✅ **Technical Guidelines** - [technical.md](wiki/reference/raccolta-funzionalita-parte-a.md#technical-59a29b69ea) - Single reference

### Categories to Clean Up
| Pattern | Count | Action |
|---------|-------|--------|
| `*sumy.md`, `*-summary.md`, `*summary.md` | ~20 | Consolidated into main docs |
| `*backup.md`, `*-backup.md`, `*_BACKUP.md` | ~15 | Delete (git preserves) |
| `*--*.md`, `*.md` (empty name) | ~5 | Delete |
| Multiple address-resource-*.md | ~30 | Consolidated into one |
| Multiple address-implementation*.md | ~15 | Consolidated into one |

### 📖 Quick Start

1. **Architecture**: Start with [architecture overview](wiki/reference/raccolta-architettura.md#architecture-4e03c430fc)
2. **Components**: Learn about [address components](wiki/reference/raccolta-funzionalita.md#address-implementation-6500a25a36) and [map components](wiki/reference/raccolta-storie-e-requisiti-parte-f.md#story-map-component-analysis-62ab585b76)
3. **Integration**: Follow [Filament integration guide](wiki/reference/raccolta-interfaccia.md#filament-extension-rules-7839f03c51)
4. **Examples**: Check [app integration](wiki/reference/raccolta-funzionalita.md#app-integration-6ca8d19f6a)

### 🤝 Contributing

- Follow the [BMad methodology](../../../_bmad/README.md) for development
- Maintain [design system compliance](../../DesignComuni/README.md)
- Ensure [accessibility standards](wiki/reference/raccolta-funzionalita-parte-a.md#user-research-48c8d57f4a) are met
- Run quality checks with [PHPStan](wiki/reference/raccolta-verifiche-parte-b.md#phpstanes-ee172355ed)

### 📞 Support

- For technical questions: Check [architecture](wiki/reference/raccolta-architettura.md#architecture-4e03c430fc) and [technical docs](wiki/reference/raccolta-funzionalita-parte-a.md#technical-59a29b69ea)
- For implementation issues: Review [code quality analysis](wiki/reference/raccolta-verifiche-parte-b.md#code-quality-analysis-0e66c7d3e4)
- For integration help: See [app integration](wiki/reference/raccolta-funzionalita.md#app-integration-6ca8d19f6a) and [Filament rules](wiki/reference/raccolta-interfaccia.md#filament-extension-rules-7839f03c51)
---

## ⚠️ Architectural Rules

- **[No Http Controllers — Folio + Actions + Filament](../../../../docs/wiki/rules/no-controllers-rule.md)** — Absolute rule: no `Http/Controllers/` in app/ or modules. Geo uses Folio for API endpoints and Actions for business logic.

## Altre voci

- **[Getting Started](wiki/reference/raccolta-strumenti.md)** - Setup e primi passi
- **[Architecture Overview](wiki/reference/raccolta-architettura.md)** - Architettura generale del sistema
- **[Dependency Management](wiki/reference/raccolta-funzionalita.md#dependencies-1bdc56ae5b)** - Gestione dipendenze
- **[Xot Module](../../Xot/docs/README.md)** - Framework base
- **[User Module](../../User/docs/README.md)** - Autenticazione e autorizzazione
- **[UI Module](../../UI/docs/README.md)** - Componenti interfaccia
- **[Tenant Module](../../Tenant/docs/README.md)** - Multi-tenancy
- **[Lang Module](../../Lang/docs/README.md)** - Gestione traduzioni
- **[Event Sourcing](../../Activity/docs/wiki/reference/raccolta-funzionalita.md#event-sourcing-af5d5c03b3)** - Event sourcing pattern
- **[Development Guide](qualita/development/)** - Guida completa sviluppo
- **[Coding Conventions](wiki/reference/raccolta-funzionalita.md)** - Convenzioni di codice
- **[Best Practices](wiki/reference/raccolta-conoscenza.md)** - Best practices raccomandate
- **[Filament](wiki/reference/raccolta-interfaccia.md)** - Admin panel Filament
- **[Relation Managers](wiki/reference/raccolta-interfaccia.md#relation-managers-edbdd95e45)** - Gestione relazioni
- **[Audit Log](../../Activity/docs/README.md)** - Logging attività
- **[Testing Strategy](qualita/testing/)** - Strategia generale
- [**Filament Geo Pickers Philosophy**](wiki/reference/raccolta-interfaccia.md#filament-geo-pickers-philosophy-f916c382fd) - Filosofia, visione e regole per i componenti Geo picker
- **[Performance Optimization](wiki/reference/raccolta-interfaccia.md#performance-optimization-8c37e64ed5)** - Ottimizzazione generale
- **[Translation Guidelines](wiki/reference/raccolta-funzionalita.md#translations-7f9f26778e)** - Linee guida traduzioni
- **[Common Errors](wiki/reference/raccolta-diagnostica.md#common-errors-8d4b074aba)** - Errori comuni
- **[Debugging Guide](wiki/reference/raccolta-diagnostica.md#debugging-a0282cadf5)** - Guida al debugging
- **[Git Conflicts](wiki/reference/raccolta-strumenti.md#git-conflict-resolution-c07f1dea9b)** - Conflitti Git
