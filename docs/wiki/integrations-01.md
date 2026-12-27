# integrations-01

Pagina consolidata lossless (cap docs: max 100 .md e 10 sottocartelle ricorsive): ogni sezione riporta il percorso sorgente originale.


---

## Fonte: `docs/_integration/here.md`

---
title: "here"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "here"
issues: []
discussions: []
---

# here

<!-- Contenuto migrato da _docs/here.txt -->

aggiungere ad .env
HERE_API_KEY



https://route.ls.hereapi.com/routing/7.2/calculateroute.xml?waypoint0=geo!52.5,13.4&waypoint1=geo!52.5,13.45&mode=fastest;car;&apiKey=...


https://developer.here.com/documentation/routing-api/8.20.3/dev_guide/topics/use-cases/calculate-route.html

https://router.hereapi.com/v8/routes?transportMode=car&origin=52.5308,13.3847&destination=52.5323,13.3789&return=summary


---

## Fonte: `docs/_integration/here_com.md`

---
title: "here com"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "here com"
issues: []
discussions: []
---

# here_com

<!-- Contenuto migrato da _docs/here_com.txt -->

Depending on your authentication method you either need to add an Authorization header with a Bearer token or a query parameter 



---

## Fonte: `docs/filament-integration.md`

---
title: "filament integration"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "filament integration"
issues: []
discussions: []
---

# Integrazione con Filament

## Descrizione
Questo documento descrive come integrare i componenti geografici del modulo Geo con Filament, seguendo le best practices del progetto.

## Componenti

### 1. LocationForm
Form per la selezione della località che fornisce una selezione a cascata per:
- Regione
- Provincia
- Città
- CAP

#### Utilizzo
```php
use Modules\Geo\App\Filament\Forms\LocationForm;

class MyForm extends XotBaseForm
{
    public function getSchema(): array
    {
        return [
            ...LocationForm::getSchema(),
            // Altri campi del form
        ];
    }
}
```

#### Caratteristiche
- Selezione a cascata
- Ricerca nei campi
- Validazione automatica
- Cache gestita automaticamente
- Traduzioni integrate

### 2. LocationWidget
Widget Filament che fornisce un'interfaccia per la selezione della località.

#### Utilizzo
```php
use Modules\Geo\App\Filament\Widgets\LocationWidget;

class MyPage extends XotBasePage
{
    protected function getHeaderWidgets(): array
    {
        return [
            LocationWidget::class,
        ];
    }
}
```

#### Caratteristiche
- Form integrato
- Eventi Livewire
- Notifiche automatiche
- Traduzioni integrate

## Eventi

### 1. location-selected
Emitte quando viene selezionata una località:
```php
$this->dispatch('location-selected', [
    'region' => 'LO',
    'province' => 'MI',
    'city' => 'F205',
    'cap' => '20100'
]);
```

### 2. Gestione Eventi
```php
class MyComponent extends Component
{
    #[On('location-selected')]
    public function handleLocationSelected(array $data): void
    {
        // Gestione della selezione
    }
}
```

## Traduzioni

### 1. Campi
```php
// lang/it/fields.php
return [
    'region' => [
        'label' => 'Regione',
        'placeholder' => 'Seleziona una regione',
        'tooltip' => 'Seleziona la regione di appartenenza',
    ],
    // ...
];
```

### 2. Widget
```php
// lang/it/widgets.php
return [
    'location' => [
        'title' => 'Selezione Località',
        'submit' => 'Seleziona',
        'messages' => [
            'success' => 'Località selezionata con successo',
            'error' => 'Errore durante la selezione della località',
        ],
    ],
];
```

## Best Practices

### 1. Form
- Utilizzare sempre `LocationForm`
- Non creare form personalizzati
- Seguire le traduzioni fornite
- Gestire gli eventi correttamente

### 2. Widget
- Utilizzare sempre `LocationWidget`
- Non creare widget personalizzati
- Gestire gli eventi correttamente
- Seguire le traduzioni fornite

### 3. Cache
- Lasciare che il servizio gestisca la cache
- Non accedere direttamente al file JSON
- Pulire la cache quando necessario

## Esempi

### 1. Form Completo
```php
use Modules\Geo\App\Filament\Forms\LocationForm;

class AddressForm extends XotBaseForm
{
    public function getSchema(): array
    {
        return [
            ...LocationForm::getSchema(),
            TextInput::make('street')
                ->label('Indirizzo')
                ->required(),
            TextInput::make('number')
                ->label('Numero')
                ->required(),
        ];
    }
}
```

### 2. Widget con Eventi
```php
use Modules\Geo\App\Filament\Widgets\LocationWidget;

class AddressPage extends XotBasePage
{
    protected function getHeaderWidgets(): array
    {
        return [
            LocationWidget::class,
        ];
    }

    #[On('location-selected')]
    public function handleLocationSelected(array $data): void
    {
        $this->form->fill([
            'region' => $data['region'],
            'province' => $data['province'],
            'city' => $data['city'],
            'cap' => $data['cap'],
        ]);
    }
}
```

## Collegamenti
- [README del Modulo](../README.md)
- [Documentazione JSON Database](domain-04.md)
- [Best Practices Filament](../../../../docs/project/filament-best-practices.md)
- [Clean Code](../../../../docs/project/clean-code.md) 


---

## Fonte: `docs/gsd/gsd_integration_summary.md`

---
title: "GSD Integration Summary"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-12-24
qmd: "GSD Integration Summary"
issues: []
discussions: []
---

# GSD (Get Shit Done) Integration Summary

**Date**: 2026-03-18  
**Status**: ✅ Completed  
**GSD Version**: v1.25.1  
**Integration**: GSD + BMAD-METHOD

## 🎯 What is GSD?

**GSD (Get Shit Done)** è un framework di **meta-prompting, context engineering, e spec-driven development** per AI coding assistants.

### Core Purpose

- **Risolve context rot** — il degrado della qualità quando gli AI riempiono la context window
- **Rende AI coding reliable** — transforma "vibecoding" in sviluppo sistematico e verificabile
- **No enterprise theater** — built for solo developers

### Filosofia

> "The complexity is in the system, not in your workflow."

---

## ✅ GSD Installation Status

GSD è installato e configurato per **TUTTI gli AI agents**:

### AI Agents Supportati

| AI Agent | Status | Location | Commands |
|----------|--------|----------|----------|
| **Claude Code** | ✅ Active | `~/.claude/commands/gsd/` | `/gsd:*` |
| **Gemini CLI** | ✅ Active | `~/.gemini/get-shit-done/` | `/gsd-*` |
| **GitHub Copilot** | ✅ Active | `~/.github/get-shit-done/` | `/gsd:*` |
| **OpenCode** | ✅ Active | `~/.config/opencode/` | `/gsd-*` |
| **Qwen** | ✅ Active | `.qwen/` + symlinks | `/gsd:*` |

### GSD Commands Available

```bash
# Project initialization
/gsd:new-project

# Phase workflow
/gsd:discuss-phase [N]
/gsd:plan-phase [N]
/gsd:execute-phase [N]
/gsd:verify-work [N]

# Milestone management
/gsd:complete-milestone
/gsd:new-milestone [name]

# Quick tasks
/gsd:quick

# Navigation
/gsd:progress
/gsd:help
/gsd:update
```

---

## 📦 What Was Installed

### 1. GSD Documentation

**Files Created**:
- `docs/gsd/README.md` — GSD integration guide
- `docs/gsd/commands.md` — Command reference
- `docs/gsd/gsd_integration_summary.md` — This file

**Contents**:
- Cos'è GSD e perché usarlo
- Workflow completo (6 steps)
- Comandi disponibili
- Integrazione con BMAD-METHOD
- Best practices
- Troubleshooting

### 2. GSD Configuration

**Directories Created**:
```
.claude/commands/gsd/       # Claude Code commands
.gemini/get-shit-done/      # Gemini CLI commands
.github/get-shit-done/      # GitHub Copilot commands
.qwen/gsd/                  # Qwen commands
```

**Configuration Files**:
- `.planning/config.json` — GSD settings
- `.planning/oc-config.json` — Model profiles
- `opencode.json` — Agent-to-model mappings

### 3. GSD + BMAD Integration

**Integration Pattern**:

```
┌─────────────────────────────────────────────────────────┐
│  GSD (High-level project management)                    │
│  - Context engineering                                   │
│  - Atomic commits                                        │
│  - Wave execution                                        │
│  - User acceptance testing                               │
└─────────────────────────────────────────────────────────┘
                          ↓
┌─────────────────────────────────────────────────────────┐
│  BMAD-METHOD (Domain-specific workflows)                │
│  - Laravel module development                            │
│  - Filament page creation                                │
│  - PHPStan Level 10 compliance                           │
│  - Pest testing                                          │
└─────────────────────────────────────────────────────────┘
```

**Combined Workflow**:

```bash
# 1. GSD: Initialize project
/gsd:new-project

# 2. GSD: Plan phase
/gsd:plan-phase 1

# 3. BMAD: Execute with Laravel skills
bmad-laravel-module-dev --module=Scheda

# 4. GSD: Verify work
/gsd:verify-work 1

# 5. GSD: Complete milestone
/gsd:complete-milestone
```

---

## 🔄 GSD Workflow

### Complete Cycle

```
┌─────────────────────────────────────────────────────────────┐
│                    GSD WORKFLOW                              │
├─────────────────────────────────────────────────────────────┤
│                                                              │
│  /gsd:new-project                                            │
│    ↓ Domande → Research → Requirements → Roadmap             │
│                                                              │
│  ┌────────────────────────────────────────────────────────┐ │
│  │  PHASE LOOP (per ogni fase)                           │ │
│  │                                                         │ │
│  │  /gsd:discuss-phase [N]                                 │ │
│  │    → Cattura decisioni → CONTEXT.md                     │ │
│  │                                                         │ │
│  │  /gsd:plan-phase [N]                                    │ │
│  │    → Research + Plan + Verify → plan.md                 │ │
│  │                                                         │ │
│  │  /gsd:execute-phase [N]                                 │ │
│  │    → Wave execution → Commit atomici → summary.md       │ │
│  │                                                         │ │
│  │  /gsd:verify-work [N]                                   │ │
│  │    → UAT → UAT.md                                       │ │
│  └────────────────────────────────────────────────────────┘ │
│                                                              │
│  /gsd:complete-milestone                                     │
│    → Archivia milestone, tag release                         │
│                                                              │
│  /gsd:new-milestone [nome]                                   │
│    → Inizia nuova versione                                   │
│                                                              │
└─────────────────────────────────────────────────────────────┘
```

### Step Details

#### 1. Initialize Project (`/gsd:new-project`)

**Cosa fa**:
1. **Ti intervista** — Fa domande finché non capisce il progetto
2. **Research** — 4 agent paralleli investigano il dominio
3. **Estrae requirements** — Separa v1, v2, out of scope
4. **Crea roadmap** — Mappa requirements a fasi eseguibili

**File creati**:
- `PROJECT.md` — Vision del progetto
- `REQUIREMENTS.md` — Requirements scoped
- `roadmap.md` — Fasi mappate
- `STATE.md` — Decisioni e blockers
- `.planning/research/` — Research findings

#### 2. Discuss Phase (`/gsd:discuss-phase [N]`)

**Perché**: La roadmap ha 1-2 frasi per fase — non abbastanza contesto

**Cosa fa**:
- Identifica aree grigie
- Fa domande mirate
- Cattura decisioni implementative

**Output**: `CONTEXT.md`

> "Plan twice. Prompt once." — Mauvis Ledford

#### 3. Plan Phase (`/gsd:plan-phase [N]`)

**Cosa fa**:
1. **Research** — Come implementare
2. **Plan** — Crea 2-3 atomic task plans (XML)
3. **Verify** — Check against requirements, loops until pass

**Esempio plan.md**:

```xml
<task type="auto">
  <name>Crea endpoint login</name>
  <files>src/app/api/auth/login/route.ts</files>
  <action>
    Usa jose per JWT (non jsonwebtoken).
    Valida credentials contro users table.
    Ritorna httpOnly cookie on success.
  </action>
  <verify>curl -X POST localhost:3000/api/auth/login returns 200</verify>
  <done>Valid credentials return cookie, invalid return 401</done>
</task>
```

#### 4. Execute Phase (`/gsd:execute-phase [N]`)

**Cosa fa**:
1. **Groups plans into waves** — Indipendenti in parallelo, dipendenti aspettano
2. **Spawns fresh sub-agents** — Ognuno ha 200K tokens puri
3. **Commits per task** — Ogni task ha atomic commit
4. **Verifies against goals** — Check deliverables

**Visual**:

```
WAVE 1 (parallel)          WAVE 2 (parallel)          WAVE 3
+-----------+ +-----------+  +-----------+ +-----------+  +-----------+
| Plan 01   | | Plan 02   |→ | Plan 03   | | Plan 04   |→ | Plan 05   |
| User Model| | Product   |  | Orders API| | Cart API  |  | Checkout  |
|           | | Model     |  |           | |           |  | UI        |
+-----------+ +-----------+  +-----------+ +-----------+  +-----------+
```

#### 5. Verify Work (`/gsd:verify-work [N]`)

**Cosa fa**:
1. **Estrae deliverables testabili** — Cosa dovresti poter fare ora
2. **Ti guida attraverso ognuno** — "Puoi fare login?" Yes/no
3. **Diagnostica failures** — Debug agents per root causes
4. **Crea fix plans** — Ready for re-execution

**Output**: `UAT.md`

#### 6. Complete Milestone (`/gsd:complete-milestone`)

**Cosa fa**:
- Archivia milestone
- Tagga release
- Aggiorna STATE.md

**Next**: `/gsd:new-milestone "v2.0"`

---

## 📊 Statistics

### Files Created

```
docs/gsd/
├── README.md                      (Integration guide)
├── commands.md                    (Command reference)
└── gsd_integration_summary.md    (This file)

.planning/
├── config.json                    (GSD settings)
└── oc-config.json                 (Model profiles)
```

### Commands Available

**34+ GSD commands** per AI agent:
- Project initialization
- Phase workflow
- Milestone management
- Quick tasks
- Navigation
- Session management
- Utilities
- Settings

### AI Agents Configured

**5 AI agents** con GSD:
- Claude Code
- Gemini CLI
- GitHub Copilot
- OpenCode
- Qwen

---

## 🎯 Integration with BMAD-METHOD

### Framework Comparison

| Aspect | GSD | BMAD-METHOD |
|--------|-----|-------------|
| **Purpose** | Context engineering, meta-prompting | AI agent orchestration, agile workflows |
| **Strengths** | Atomic commits, wave execution, UAT | Laravel patterns, Filament, PHPStan L10 |
| **Workflows** | 34+ commands | 34+ workflows |
| **Agents** | Multi-agent orchestration | 12+ specialist agents |
| **Best For** | Multi-phase projects, spec-driven dev | Module dev, Filament pages, Laravel patterns |

### Combined Workflow

```bash
# High-level planning (GSD)
/gsd:new-project
/gsd:plan-phase 1

# Domain-specific execution (BMAD)
bmad-laravel-module-dev --module=Scheda
bmad-filament-page-dev --page=DashboardPage
bmad-code-review --pr=123
bmad-qa-generate-e2e-tests

# Verification (GSD)
/gsd:verify-work 1
/gsd:complete-milestone
```

### When to Use What

| Scenario | Framework | Commands |
|----------|-----------|----------|
| **New project** | GSD | `/gsd:new-project` |
| **Multi-phase dev** | GSD | `/gsd:plan-phase`, `/gsd:execute-phase` |
| **Laravel module** | BMAD | `bmad-laravel-module-dev` |
| **Filament page** | BMAD | `bmad-filament-page-dev` |
| **Quick task** | GSD | `/gsd:quick` |
| **Bug fix** | GSD | `/gsd:debug` |
| **Code review** | BMAD | `bmad-code-review` |
| **Testing** | BMAD | `bmad-qa-generate-e2e-tests` |

---

## 🔧 Configuration

### Model Profiles

```bash
# Quality profile (critical work)
/gsd:set-profile quality
# Planning: Opus, Execution: Opus, Verification: Sonnet

# Balanced profile (default)
/gsd:set-profile balanced
# Planning: Opus, Execution: Sonnet, Verification: Sonnet

# Budget profile (high-volume)
/gsd:set-profile budget
# Planning: Sonnet, Execution: Sonnet, Verification: Haiku
```

### Core Settings

```json
{
  "mode": "interactive",
  "granularity": "standard",
  "workflow": {
    "research": true,
    "plan_check": true,
    "verifier": true
  }
}
```

**Location**: `.planning/config.json`

---

## 📋 Best Practices

### 1. Usa Discussion Phase

Non saltare `/gsd:discuss-phase`. Più vai deep, più il sistema build ciò che vuoi.

### 2. Batch Questions

```bash
/gsd:discuss-phase 2 --batch
```

### 3. Fresh Context Per Task

Ogni plan esegue in fresh 200k token context — no degradation.

### 4. Verify Before Moving On

Always run `/gsd:verify-work` prima di iniziare la next phase.

### 5. Small, Atomic Commits

Ogni task ha il suo commit — enables `git bisect`, easy reverts.

### 6. Usa Wave Execution

Plans indipendenti run in parallelo, piani dipendenti aspettano.

### 7. Update Regularly

```bash
npx get-shit-done-cc@latest
```

---

## 🚀 Quick Start

### First Time

```bash
# 1. Verify installation
/gsd:help

# 2. Start new project
/gsd:new-project

# 3. Follow the workflow
/gsd:discuss-phase 1
/gsd:plan-phase 1
/gsd:execute-phase 1
/gsd:verify-work 1
```

### Quick Task

```bash
# Ad-hoc task
/gsd:quick
> "Add dark mode toggle to settings"

# With discussion
/gsd:quick --discuss

# With research
/gsd:quick --research

# Full experience
/gsd:quick --discuss --research --full
```

---

## 🔗 References

### Internal Documentation

- **GSD Guide**: `docs/gsd/README.md`
- **Command Reference**: `docs/gsd/commands.md`
- **BMAD Guide**: `docs/bmad/README.md`
- **AI Coordination**: `docs/ai-agent-coordination.md`
- **Project Context**: `_bmad/bmm/workflows/bmad-generate-project-context/project-context-ptvx.md`

### External Resources

- **GSD GitHub**: https://github.com/gsd-build/get-shit-done
- **GSD Docs**: https://gsd-build-get-shit-done.mintlify.app/
- **GSD Discord**: Run `/gsd:join-discord`
- **BMAD-METHOD**: https://docs.bmad-method.org

---

## 📝 Commit Details

**Commit**: Pending  
**Message**: 
```
gsd: Install GSD (Get Shit Done) v1.25.1 for all AI agents

- Install GSD for Claude Code, Gemini, Copilot, OpenCode, Qwen
- Create GSD documentation (README, COMMANDS, integration summary)
- Configure GSD + BMAD-METHOD integration
- Add 34+ GSD commands for all AI agents
- Update AI agent coordination with GSD workflows
- Create model profiles and configuration

Documentation:
- GSD Guide: docs/gsd/README.md
- Command Reference: docs/gsd/commands.md
- Integration Summary: docs/gsd/gsd_integration_summary.md

Related: #125, #126
```

---

## ✅ Verification Checklist

- [x] GSD installed for all AI agents
- [x] GSD documentation created
- [x] GSD + BMAD integration configured
- [x] AI agent coordination updated
- [x] Model profiles configured
- [ ] GSD workflows tested (next step)
- [ ] Quality gates run (next step)
- [ ] Git commit created (pending)
- [ ] Git push completed (pending)

---

*GSD Integration Summary v1.0.0*  
*Created: 2026-03-18*  
*Status: ✅ Completed*


---

## Fonte: `docs/laraxot/filament-integration.md`

---
title: "filament integration"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "filament integration"
issues: []
discussions: []
---

# Filament Integration in Laraxot

## Resource Implementation

### Base Structure
- Estendere `XotBaseResource` per tutte le risorse Filament
- Implementare solo i metodi necessari, lasciando il resto alla classe base
- Utilizzare il sistema di traduzione automatico

### Form Schema
```php
public static function getFormSchema(): array
{
    return [
        // Campi base
        TextInput::make('name')
            ->required()
            ->maxLength(255),
            
        // Relazioni
        Select::make('type')
            ->relationship('type', 'name'),
            
        // File e Media
        FileUpload::make('avatar')
            ->image()
            ->directory('avatars'),
    ];
}
```

### Navigation
- La navigazione è gestita automaticamente da XotBaseResource
- Non sovrascrivere le proprietà di navigazione a meno che non sia strettamente necessario
- Utilizzare il sistema di traduzione per le etichette di navigazione

## Componenti Personalizzati

### Forms
- Utilizzare i componenti Filament standard quando possibile
- Creare componenti personalizzati solo quando necessario
- Mantenere la coerenza con lo stile Filament

### Tables
- Implementare colonne personalizzate quando necessario
- Utilizzare le funzionalità di ordinamento e filtro integrate
- Mantenere le prestazioni con la lazy loading

## Best Practices

### Validazione
- Utilizzare Form Request per la validazione complessa
- Implementare regole di validazione nei modelli quando appropriato
- Utilizzare le funzionalità di validazione di Filament per casi semplici

### Autorizzazioni
- Implementare le policies per ogni modello
- Utilizzare il sistema di autorizzazione di Filament
- Definire chiaramente i ruoli e le permissioni

### Performance
- Utilizzare il lazy loading per le relazioni
- Implementare il caching dove appropriato
- Ottimizzare le query del database


---

## Fonte: `docs/mcp_tools_integration.md`

---
title: "MCP Tools Integration"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-11-23
qmd: "MCP Tools Integration"
issues: []
discussions: []
---

# MCP Tools Integration — Geo Module

**Data:** 2026-06-03  
**Scope:** AI-powered UI/UX tools for map and geolocation features  
**Related:** `docs/mcp-tools-master-guide.md`

---

title: "MCP TOOLS INTEGRATION"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "MCP TOOLS INTEGRATION"
issues: []
discussions: []
## Overview

This document describes how MCP (Model Context Protocol) tools integrate with the Geo module for enhanced UI/UX development.

---

## Recommended Tools for Geo Module

### 1. Playwright MCP

**Purpose:** Automated testing of map-lit component

**Usage:**
```bash
# Test map rendering
npx @playwright/mcp@latest
```

**Prompts:**
```
Navigate to http://127.0.0.1:8000/it/# and verify map-lit is visible
Check that markers load from /data/tickets.json
Verify cluster behavior on zoom
```

**Configuration:** See `docs/playwright-mcp-config.json`

---

### 2. Impeccable

**Purpose:** Design refinement for map components

**Commands:**
```
/impeccable polish the map legend
/impeccable critique the cluster hover interactions
/impeccable layout fix the map container spacing
/impeccable colorize add strategic colors to marker pins
```

**Anti-Patterns to Avoid:**
- No gray text on colored map markers
- Verify contrast on popup content
- Smooth transitions for cluster animations (150-300ms)
- prefers-reduced-motion support

---

### 3. UI UX Pro Max

**Purpose:** Design system generation for map components

**Prompts:**
```
Generate a design system for the Geo module map component
Focus on: interactive markers, cluster visualization, filter integration
Style: Clean, accessible, mobile-responsive
```

**Expected Output:**
- Color palette for marker states (pending/in-progress/completed)
- Typography for map popups
- Spacing for legend and controls
- Responsive breakpoints

---

### 4. Flowbite MCP

**Purpose:** UI components for map controls and sidebar

**Components Useful for Geo:**
- Dropdowns for filter menus
- Modals for marker details
- Buttons for map controls
- Cards for location info
- Tooltips for marker hover

**Prompts:**
```
Create a Flowbite dropdown for map filter types
Generate a responsive sidebar for map legend using Flowbite
Build a modal component for ticket details popup
```

---

## Integration Examples

### Map Legend with Impeccable

```
/impeccable polish the map legend component
Requirements:
- Collapsible design
- Shows status colors (not types)
- Matches Sixteen theme
- Mobile-responsive
```

### Marker Clusters with UI UX Pro Max

```
/ui-ux-pro-max Design marker cluster visualization
Context:
- Using Leaflet.markercluster
- Status colors: pending (orange), in-progress (blue), completed (green)
- Need hover states
- Accessibility: WCAG AA
```

### Filter Sidebar with Flowbite

```
use flowbite mcp to create a collapsible filter sidebar
Requirements:
- Checkbox filters for ticket types
- Mobile drawer on small screens
- Smooth transitions
- Accessible focus states
```

---

## Testing with Playwright MCP

### Map Component Tests

```
Navigate to http://127.0.0.1:8000/it/#
Verify map-lit element is visible
Check that at least 10 markers are loaded
Verify cluster groups are visible at default zoom
Click on a cluster and verify zoom-in
Click on a marker and verify popup opens
```

### Legend Tests

```
Navigate to http://127.0.0.1:8000/it/#
Verify map legend is visible
Check that legend shows status colors
Verify legend is collapsible on mobile
```

---

## Configuration Files

Copy relevant configs from project root `docs/`:

| File | Purpose |
|------|---------|
| `playwright-mcp-config.json` | Browser automation |
| `flowbite-mcp-config.json` | Flowbite components |

---

## Best Practices

### For Map Components

1. **Accessibility First**
   - Use Impeccable's contrast rules (≥4.5:1)
   - Ensure keyboard navigation for controls
   - Provide prefers-reduced-motion alternatives

2. **Mobile-Responsive**
   - Test with Playwright MCP at 375px width
   - Use UI UX Pro Max for mobile-first design
   - Legend collapsible on small screens

3. **Performance**
   - Use Impeccable's optimize command
   - Lazy load map markers
   - Debounce cluster refreshes

4. **Consistent Design**
   - Match Sixteen theme colors
   - Use Flowbite components for controls
   - Follow Impeccable anti-pattern rules

---

## References

- Master Guide: `docs/mcp-tools-master-guide.md`
- Playwright MCP: `docs/playwright-mcp-setup.md`
- Impeccable: `docs/impeccable-complete-guide.md`
- UI UX Pro Max: `docs/ui-ux-pro-max-guide.md`
- Flowbite MCP: `docs/flowbite-mcp-guide.md`

---

**Status:** Documented and ready for integration

**Last Updated:** 2026-06-03


---

## Fonte: `docs/squire-integration-1.md`

---
title: "squire integration 1"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "squire integration 1"
issues: []
discussions: []
---

# Integrazione con Squire per dati geografici

## Contesto
Squire è una libreria PHP che fornisce dati geografici per vari paesi. Per l'Italia, fornisce:
- Regioni
- Province
- Comuni
- CAP

## Installazione
```bash
composer require squirephp/squire
```

## Configurazione
1. Pubblicare la configurazione:
```bash
php artisan vendor:publish --provider="Squire\SquireServiceProvider"
```

2. Configurare il file `config/squire.php`:
```php
return [
    'models' => [
        'region' => \Modules\Geo\Models\Region::class,
        'province' => \Modules\Geo\Models\Province::class,
        'city' => \Modules\Geo\Models\City::class,
        'cap' => \Modules\Geo\Models\Cap::class,
    ],
    'seeds' => [
        'region' => true,
        'province' => true,
        'city' => true,
        'cap' => true,
    ],
];
```

## Utilizzo in Filament

### 1. Select per Regioni
```php
use Modules\Geo\Models\Region;

Select::make('region')
    ->options(fn () => Region::all()->pluck('name', 'id'))
    ->searchable()
    ->required()
    ->live()
    ->afterStateUpdated(fn (Set $set) => $set('province', null))
    ->selectablePlaceholder(false)
```

### 2. Select per Province
```php
use Modules\Geo\Models\Province;

Select::make('province')
    ->options(fn (Get $get) =>
        Province::where('region_id', $get('region'))
            ->orderBy('name')
            ->pluck('name', 'id')
    )
    ->searchable()
    ->required()
    ->live()
    ->afterStateUpdated(fn (Set $set) => $set('city', null))
    ->visible(fn (Get $get) => filled($get('region')))
    ->selectablePlaceholder(false)
```

### 3. Select per Città
```php
use Modules\Geo\Models\City;

Select::make('city')
    ->options(fn (Get $get) =>
        City::where('province_id', $get('province'))
            ->orderBy('name')
            ->pluck('name', 'id')
    )
    ->searchable()
    ->required()
    ->live()
    ->afterStateUpdated(fn (Set $set) => $set('cap', null))
    ->visible(fn (Get $get) => filled($get('province')))
    ->selectablePlaceholder(false)
```

### 4. Select per CAP
```php
use Modules\Geo\Models\Cap;

Select::make('cap')
    ->options(fn (Get $get) =>
        Cap::where('city_id', $get('city'))
            ->orderBy('code')
            ->pluck('code', 'id')
    )
    ->searchable()
    ->required()
    ->visible(fn (Get $get) => filled($get('city')))
    ->selectablePlaceholder(false)
```

## Best Practices

1. **Performance**
   - Utilizzare indici sui campi di ricerca
   - Implementare caching per le query frequenti
   - Limitare il numero di risultati per select

2. **UX**
   - Aggiungere placeholder informativi
   - Implementare validazione in tempo reale
   - Fornire feedback visivo durante il caricamento

3. **Validazione**
   - Verificare la coerenza tra regioni e province
   - Validare i CAP in base alla città
   - Gestire i casi di errore

4. **Caching**
```php
use Illuminate\Support\Facades\Cache;

// Cache per 24 ore
$regions = Cache::remember('regions', 86400, function () {
    return Region::all()->pluck('name', 'id');
});
```

## Esempio Completo

```php
use Filament\Forms\Components\Select;
use Filament\Forms\Get;
use Filament\Forms\Set;
use Modules\Geo\Models\{Region, Province, City, Cap};

public function getFormSchema(): array
{
    return [
        'location' => Fieldset::make('location')
            ->schema([
                'region' => Select::make('region')
                    ->options(fn () => Region::all()->pluck('name', 'id'))
                    ->searchable()
                    ->required()
                    ->live()
                    ->afterStateUpdated(fn (Set $set) => $set('province', null))
                    ->selectablePlaceholder(false),

                'province' => Select::make('province')
                    ->options(fn (Get $get) =>
                        Province::where('region_id', $get('region'))
                            ->orderBy('name')
                            ->pluck('name', 'id')
                    )
                    ->searchable()
                    ->required()
                    ->live()
                    ->afterStateUpdated(fn (Set $set) => $set('city', null))
                    ->visible(fn (Get $get) => filled($get('region')))
                    ->selectablePlaceholder(false),

                'city' => Select::make('city')
                    ->options(fn (Get $get) =>
                        City::where('province_id', $get('province'))
                            ->orderBy('name')
                            ->pluck('name', 'id')
                    )
                    ->searchable()
                    ->required()
                    ->live()
                    ->afterStateUpdated(fn (Set $set) => $set('cap', null))
                    ->visible(fn (Get $get) => filled($get('province')))
                    ->selectablePlaceholder(false),

                'cap' => Select::make('cap')
                    ->options(fn (Get $get) =>
                        Cap::where('city_id', $get('city'))
                            ->orderBy('code')
                            ->pluck('code', 'id')
                    )
                    ->searchable()
                    ->required()
                    ->visible(fn (Get $get) => filled($get('city')))
                    ->selectablePlaceholder(false),
            ]),
    ];
}
```

## Note Aggiuntive

1. **Gestione dei dati**
   - I dati vengono caricati automaticamente da Squire
   - È possibile personalizzare i dati tramite seeders
   - Mantenere i dati aggiornati è importante

2. **Personalizzazione**
   - È possibile estendere i modelli per aggiungere funzionalità
   - Implementare scopes per query comuni
   - Aggiungere metodi di utilità

3. **Manutenzione**
   - Monitorare le performance
   - Aggiornare i dati periodicamente
   - Mantenere la documentazione aggiornata

## Collegamenti
- [Documentazione Squire](https://github.com/squirephp/squire)
- [Best Practices Filament](../../../../docs/project/filament-best-practices.md)
- [Clean Code](../../../../docs/project/clean-code.md)

**Nota:** Il namespace corretto per LocationForm è `Modules\Geo\Filament\Forms\LocationForm`. Non usare mai `Modules\Geo\App\Filament\Forms\LocationForm`.
