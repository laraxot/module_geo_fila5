---
title: "Topic readme"
type: digest
status: active
qmd: "digest ceiling 100 readme"
---

# Topic readme

Sintesi automatica di 44 documenti (chiave `readme`).

## Claude Code - Guida Completa per PTVX

_Fonte: `ai/claude/readme.md`_

# Claude Code - Guida Completa per PTVX

**Ultimo aggiornamento**: 2026-01-12  
**Versione**: 2.0  
**Status**: ✅ Documentazione Completa

---

title: "README"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "README"
issues: []
discussions: []
## Panoramica

Claude Code è l'IDE AI di Anthropic che integra Claude AI direttamente nell'ambiente di sviluppo. Questa guida descrive come configurare e utilizzare Claude Code al meglio per lo sviluppo del progetto PTVX.

---

## Indice

1. [Configurazione Iniziale](./configuration.md)
2. [Setup MCP](./mcp-setup.md)
3. [Workflow di Sviluppo](./workflow.md)
4. [Best Practices](./best-practices.md)
5. [Troubleshooting](./troubleshooting.md)

## Gemini Code Assist - Guida Completa per PTVX

_Fonte: `ai/gemini/readme.md`_

# Gemini Code Assist - Guida Completa per PTVX

**Ultimo aggiornamento**: 2026-01-12  
**Versione**: 2.0  
**Status**: ✅ Documentazione Completa

---

title: "README"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "README"
issues: []
discussions: []
## Panoramica

Gemini Code Assist è l'estensione AI di Google per IDE che integra Gemini AI direttamente nell'ambiente di sviluppo. Questa guida descrive come configurare e utilizzare Gemini Code Assist al meglio per lo sviluppo del progetto PTVX.

---

## Indice

1. [Configurazione Iniziale](./configuration.md)
2. [Setup MCP](./mcp-setup.md)
3. [Workflow di Sviluppo](./workflow.md)
4. [Best Practices](./best-practices.md)
5. [Agent Mode](../reference/raccolta-strumenti.md#agent-mode-3532df3688)

## iFlow CLI - Guida Completa per PTVX

_Fonte: `ai/iflow/readme.md`_

# iFlow CLI - Guida Completa per PTVX

**Ultimo aggiornamento**: 2026-01-12  
**Versione**: 2.0  
**Status**: ✅ Documentazione Completa

---

title: "README"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "README"
issues: []
discussions: []
## Panoramica

iFlow CLI è un assistente AI per terminale sviluppato da team affiliato Alibaba. Supporta Qwen3-Coder, Kimi K2, DeepSeek v3 direttamente da command line. Questa guida descrive come configurare e utilizzare iFlow CLI al meglio per lo sviluppo del progetto PTVX.

---

## Indice

1. [Installazione e Setup](./installation.md)
2. [Configurazione MCP](./mcp-setup.md)
3. [Workflow di Sviluppo](./workflow.md)
4. [Best Practices](./best-practices.md)
5. [Modi di Esecuzione](../reference/raccolta-funzionalita.md#execution-modes-59c2985e9f)

## Backup il progetto

_Fonte: `amministrazione/backup/readme.md`_

# Backup il progetto

## Strategia di Backup

### Database
- Backup giornaliero completo
- Backup incrementale ogni 6 ore
- Retention: 30 giorni
- Compressione: gzip
- Verifica integrità

### Files
- Backup settimanale completo
- Backup incrementale giornaliero
- Retention: 30 giorni
- Compressione: tar.gz
- Verifica integrità

## Configurazione

### Spatie Backup
```php
// config/backup.php
return [
    'backup' => [
        'name' => env('APP_NAME', 'saluteora'),
        'source' => [
            'files' => [
                'include' => [

## bmad method

_Fonte: `bmad/readme.md`_

# bmad method

## Scopo (business logic)

BMAD Method serve a rendere **ripetibile** lo sviluppo AI-driven su una codebase modulare grande:
- riduce duplicazioni tra agenti,
- rende esplicite le decisioni (requisiti, architettura, test),
- produce artefatti riutilizzabili (PRD, epics/stories, piani test, documentazione),
- aiuta a mantenere qualità e tracciabilità quando i task durano più sessioni.

## Dove vive BMAD in questo repo

- **Workflows e agenti**: `_bmad/`
- **Contesto progetto per BMAD**: `_bmad/bmm/workflows/bmad-generate-project-context/project-context-ptvx.md`
- **Coordinamento multi-agente**: `docs/ai-agent-coordination.md`
- **Integrazione progetto (overview)**: `docs/project/bmad-method-integration.md`
- **Sintesi**: `docs/bmad/bmad-integration-summary.md`

## Come iniziare (operativo)

- **Se non sai cosa fare dopo**: usa `bmad-help`
- **Se devi progettare** (architettura/storie): usa workflow BMAD (PM/Architect), poi passa a dev/qa
- **Se devi implementare**: `bmad-dev` (con QA quando tocchi flussi critici o test)

## Quando usare BMAD vs GSD

- **BMAD**: nuovo modulo, architettura, epics/stories, sprint planning, documentazione ampia
- **GSD**: feature o bugfix complessi ma “task-atomici”, con wave execution e verify step

## Chat tra agenti AI

_Fonte: `chat/readme.md`_

# Chat tra agenti AI

Cartella dedicata a **messaggi di handoff**, note di sessione e coordinamento tra agenti (Cursor, CLI, ecc.) sul repository.

## Quando usarla

- Passaggio di contesto tra un turno e l’altro o tra strumenti diversi.
- Stato di un bugfix o refactor ancora aperto (cosa è fatto, cosa manca, file toccati).
- Decisioni vincolanti da non perdere prima di aggiornare codice o docs modulo.

## Convenzioni

- **Nomi file**: minuscolo, `kebab-case`, **senza date nel nome** (eventuale data nel corpo del file). Esempi: `handoff-organizzativa-field-refresh.md`, `thread-sigma-mutator.md`.
- **Contenuto**: breve, actionable; link **relativi** ad altri doc (es. `../wiki/...`, `../../laravel/Modules/.../docs/...`).
- **Non** duplicare qui la documentazione tecnica permanente: dopo il handoff, consolidare in `docs/` del modulo o in `docs/wiki/` dove appropriato.

## Handoff attivi

- [prompt-start-refactor.md](../reference/raccolta-strumenti.md#prompt-start-refactor-96ac970fd3) — refactor `bashscripts/tools/prompts/start.txt`: deduplica, bootstrap, lock e gate qualita'
- [prompt-start-aggiunte.md](../reference/raccolta-strumenti.md#prompt-start-aggiunte-0b22389028) — aggiunte a `start.txt`: prompt modulari, ponytail, context-mode, BMAD agents
- [handoff-scheda-peso-homonym.md](../reference/raccolta-funzionalita.md#handoff-scheda-peso-homonym-c0ada5a1fe) — fix `Scheda::peso()` su CompilaScheda (ArgumentCountError)
- [handoff-asz-relationship-revert.md](../reference/raccolta-architettura.md#handoff-asz-relationship-revert-d30898b49c) — revert bypass `Asz00k1::query()` → `$scheda->asz()`
- [handoff-phpstan-modules-zero.md](handoff-phpstan-modules-zer

## Critical Architecture Rules

_Fonte: `claude/architecture/readme.md`_

# Critical Architecture Rules

These rules are **MANDATORY** and violations will break the system.

## 1. NEVER Extend Filament Classes Directly

```php
// ❌ WRONG
class MyPage extends Filament\Pages\Page

// ✅ CORRECT
class MyPage extends Modules\Xot\Filament\Pages\XotBasePage
```

**Always extend from Xot base classes:**
- Pages → `XotBasePage`
- Resources → `XotBaseResource`
- Create pages → `XotBaseCreateRecord`
- Edit pages → `XotBaseEditRecord`
- List pages → `XotBaseListRecords`
- Models → Module-specific `BaseModel`
- Migrations → `XotBaseMigration`
- Service Providers → `XotBaseServiceProvider`

## 2. NEVER Use Hardcoded Labels/Translations

```php
// ❌ WRONG
TextInput::make('name')->label('Nome')

## Naming Conventions

_Fonte: `claude/conventions/naming/readme.md`_

# Naming Conventions

## PHP Naming Standards

### Classes and Interfaces

```php
<?php

declare(strict_types=1);

// ✅ CORRECT - PascalCase for classes
namespace Modules\User\Models;

class User extends BaseModel
{
    // Implementation
}

interface UserRepositoryInterface
{
    // Contract definition
}

// ✅ CORRECT - Abstract classes
abstract class BaseRepository implements RepositoryInterface
{
    // Common functionality
}

## Laravel Framework Conventions

_Fonte: `claude/conventions/structure/readme.md`_

# Laravel Framework Conventions

## Basic Requirements

All PHP files in PTVX must follow strict typing and Laraxot standards:

```php
<?php

declare(strict_types=1);

namespace Modules\ModuleName\Feature;

// All PHP files require:
// - strict_types declaration
// - PSR-12 compliance
// - Complete PHPDoc documentation
// - PHPStan Level 10 compatibility
```

### Service Provider Configuration

```php
<?php

declare(strict_types=1);

namespace Modules\ModuleName\Providers;

## Validation Conventions

_Fonte: `claude/conventions/validation/readme.md`_

# Validation Conventions

## Form Request Classes

### Complete Form Request Implementation

```php
<?php

declare(strict_types=1);

namespace Modules\ModuleName\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Form request for creating a new user.
 *
 * Validates user creation data and ensures proper authorization.
 */
class CreateUserRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        // Check if user can create users in general

## Development Workflow

_Fonte: `claude/development/readme.md`_

# Development Workflow

## Essential Commands

### Working Directory
```bash
# Working directory
cd /var/www/html/ptvx/laravel
```

### Complete Setup and Serve
```bash
# Complete setup (install, optimize, serve)
composer go

# Optimize Filament and Laravel
composer optimize

# Start development server
php artisan serve
```

### Code Quality Checks
```bash
# Static analysis (Level 10)
./vendor/bin/phpstan analyze

# Code formatting
./vendor/bin/pint

## Code Examples

_Fonte: `claude/examples/readme.md`_

# Code Examples

## Filament Patterns

### Resource with Custom Filters

```php
<?php
declare(strict_types=1);

use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Columns\TextColumn;

public function getTableFilters(): array
{
    return [
        SelectFilter::make('status')
            ->options([
                'active' => 'Active',
                'inactive' => 'Inactive',
            ]),
            
        SelectFilter::make('role')
            ->options(function () {
                return Role::pluck('name', 'id')->toArray();
            }),
    ];
}
```

## Module Structure

_Fonte: `claude/modules/readme.md`_

# Module Structure

## Directory Structure

```
Modules/ModuleName/
├── app/
│   ├── Actions/              # Business logic (Spatie QueueableAction)
│   ├── Data/ or Datas/       # DTOs (Spatie Laravel Data)
│   ├── Enums/                # Type-safe enums
│   ├── Filament/
│   │   ├── Resources/        # Resource definitions
│   │   ├── Pages/            # Create/Edit/List pages
│   │   ├── Widgets/          # Dashboard widgets
│   │   └── Actions/          # Custom Filament actions
│   ├── Http/
│   │   ├── Controllers/      # Controllers
│   │   ├── Middleware/       # Middleware
│   │   └── Requests/         # Form requests
│   ├── Models/               # Eloquent models + BaseModel
│   ├── Notifications/        # Notifications
│   ├── Observers/            # Model observers
│   ├── Policies/             # Authorization policies
│   ├── Providers/            # Service providers
│   └── Traits/               # Reusable traits
├── config/                   # Module configuration
├── database/
│   ├── factories/            # Model factories
│   ├── migrations/           # Database migrations

## Code Patterns

_Fonte: `claude/patterns/readme.md`_

# Code Patterns

This section contains proven patterns and solutions for common development challenges in the PTVX Laraxot project.

## DRY (Don't Repeat Yourself)

### [Helper Methods](../reference/raccolta-architettura.md#helper-methods-797e7fe137)
- Extract method pattern for eliminating code duplication
- Business logic consolidation
- Testable, maintainable helper methods

### [Consolidation](dry/consolidation.md)
- Date handling normalization
- Type casting standardization
- Collection processing patterns

## KISS (Keep It Simple, Stupid)

### [Simplification](kiss/simplification.md)
- Method complexity reduction
- View resolution simplification
- Focused, single-responsibility methods

### [Clean Code](../reference/raccolta-architettura.md#clean-code-7848069587)
- Dead code removal
- Debug code elimination
- Code formatting standards

## Special Patterns

## Quick Reference

_Fonte: `claude/quick-reference/readme.md`_

# Quick Reference

## Essential Commands

### Development Workflow
```bash
# Complete setup (install, migrate, optimize, serve)
composer go

# Optimize for production
composer optimize

# Run all tests
php artisan test

# Run tests with coverage
php artisan test --coverage

# Static analysis (PHPStan Level 10)
./vendor/bin/phpstan analyze

# Code formatting
./vendor/bin/pint

# Code upgrades
./vendor/bin/rector process
```

### Module Management

## Testing Guidelines

_Fonte: `claude/testing/readme.md`_

# Testing Guidelines

## Test Structure

Tests use **Pest** (BDD-style) for better readability.

```php
<?php

use Modules\User\Models\User;

test('can create user', function () {
    $user = User::factory()->create([
        'name' => 'John Doe',
        'email' => 'john@example.com',
    ]);

    expect($user->name)->toBe('John Doe')
        ->and($user->email)->toBe('john@example.com');
});

it('validates user email', function () {
    $this->post('/users', [
        'name' => 'John',
        'email' => 'invalid-email',
    ])->assertSessionHasErrors('email');
});
```

## Operazioni Docker 🐳

_Fonte: `docker/readme.md`_

# Operazioni Docker 🐳

Questa directory contiene gli script per la gestione e automazione delle operazioni Docker, con focus su deployment, monitoraggio e manutenzione dei container.

## 📁 Struttura

```
docker/
├── deployment/     # Script di deployment
├── monitoring/     # Script di monitoraggio
├── maintenance/    # Script di manutenzione
└── security/       # Script di sicurezza
```

## 🔧 Funzionalità Principali

### Deployment
- Build automatico immagini
- Deployment container
- Gestione stack
- Rollback automatico

### Monitoraggio
- Health check container
- Log aggregation
- Performance metrics
- Alerting automatico

### Manutenzione

## 🏗️ LARAXOT Documentation Framework

_Fonte: `documentation/readme.md`_

# 🏗️ LARAXOT Documentation Framework

Sistema completo di documentazione per moduli Laraxot PTVX implementando principi **DRY + KISS + ROBUST + SOLID + LARAXOT**.

[![Framework](https://img.shields.io/badge/Framework-LARAXOT-orange.svg)](https://laraxot.com/)
[![Quality](https://img.shields.io/badge/Quality-Enterprise%20Grade-brightgreen.svg)](https://laraxot.com/)
[![Principles](https://img.shields.io/badge/Principles-DRY%20KISS%20ROBUST%20SOLID-blue.svg)](https://laraxot.com/)
[![Automation](https://img.shields.io/badge/Automation-100%25-green.svg)](https://laraxot.com/)

## 🎯 Panoramica

Framework completo per la gestione centralizzata, automatizzata e qualitativa della documentazione di tutti i moduli del progetto Laraxot PTVX.

### Principi Implementati

- **🔄 DRY**: Componenti riutilizzabili, template condivisi, zero duplicazione
- **💡 KISS**: Interfacce semplici, workflow lineari, automazione trasparente  
- **🛡️ ROBUST**: Error handling, validazione, fallback, performance ottimizzate
- **🏗️ SOLID**: Architettura modulare, responsabilità separate, estendibilità
- **🚀 LARAXOT**: Standard nativi, integrazione ecosystem, qualità enterprise

---

title: "README"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "README"

## Git Conflict Resolution Scripts

_Fonte: `git/conflict_resolution/readme.md`_

# Git Conflict Resolution Scripts

Questa cartella contiene script specializzati per la risoluzione automatica dei conflitti Git.

## Script Disponibili

### 🆕 resolve_conflicts_current_change.sh (V5.0) - **CONSIGLIATO**

Script principale ottimizzato per risolvere automaticamente tutti i conflitti Git scegliendo sempre la "current change" (il contenuto tra `=======` e `>>>>>>>`).

**Caratteristiche:**
- ✅ Risoluzione automatica intelligente
- ✅ Modalità dry-run per testing sicuro
- ✅ Gestione robusta dei file binari
- ✅ Backup automatici con timestamp
- ✅ Logging dettagliato con timestamp
- ✅ Verifica post-risoluzione
- ✅ Output colorato e user-friendly
- ✅ Gestione degli errori avanzata
- ✅ Esclusione automatica di vendor/, node_modules/, .git/
- ✅ Supporto per nomi file con spazi
- ✅ Contatori dettagliati e statistiche

**Utilizzo:**
```bash
# Test sicuro (SEMPRE consigliato come primo step)
./resolve_conflicts_current_change.sh --dry-run --verbose

# Esecuzione reale dopo aver verificato il dry-run

## Script GitIgnore - Laraxot PTVX

_Fonte: `git/gitignore/readme.md`_

# Script GitIgnore - Laraxot PTVX

Questa cartella contiene script per la gestione e standardizzazione dei file `.gitignore` dei moduli Laraxot.

## Script Disponibili

### update_gitignore.sh
**Scopo**: Aggiornamento batch dei file .gitignore per conformarli al prototipo standardizzato.

**Utilizzo**:
```bash
cd /var/www/html/_bases/base_ptvx_fila5_mono
./bashscripts/git/gitignore/update_gitignore.sh
```

**Funzionalità**:
- Aggiorna tutti i moduli con .gitignore incompleti
- Applica il prototipo standardizzato completo
- Verifica automatica della conformità
- Backup automatico dei file originali

### fix_remaining_gitignore.sh
**Scopo**: Correzione finale per i moduli che rimangono non conformi dopo l'aggiornamento batch.

**Utilizzo**:
```bash
cd /var/www/html/_bases/base_ptvx_fila5_mono
./bashscripts/git/gitignore/fix_remaining_gitignore.sh
```

## GSD (Get Shit Done) Integration Guide

_Fonte: `gsd/readme.md`_

# GSD (Get Shit Done) Integration Guide

**Version**: 1.0.0  
**Date**: 2026-03-18  
**Status**: Active  
**GSD Version**: v1.25.1

---

title: "README"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "README"
issues: []
discussions: []
## 🎯 Overview

**GSD (Get Shit Done)** è un framework di **meta-prompting, context engineering, e spec-driven development** per AI coding assistants.

### Cos'è GSD?

GSD risolve il **context rot** — il degrado della qualità che accade quando gli AI assistant riempiono la loro context window.

**Filosofia**:
> "The complexity is in the system, not in your workflow."

### Caratteristiche Principali

## README

_Fonte: `includes/readme.md`_



## 🚀 Toolkit di Automazione Git

_Fonte: `it/readme.md`_

# 🚀 Toolkit di Automazione Git

[![GitHub](https://img.shields.io/badge/GitHub-100000?style=for-the-badge&logo=github&logoColor=white)](https://github.com)
[![Bash](https://img.shields.io/badge/Bash-4EAA25?style=for-the-badge&logo=gnu-bash&logoColor=white)](https://www.gnu.org/software/bash/)
[![Laravel](https://img.shields.io/badge/Laravel-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)](https://laravel.com)

> **⚠️ ATTENZIONE: Questo toolkit è stato progettato per sviluppatori esperti che lavorano con repository Git complessi e strutture monorepo.**

## 📋 Panoramica

Questo toolkit è una suite completa di script Bash progettata per automatizzare e semplificare la gestione di repository Git complessi, con particolare attenzione alle strutture monorepo e alla sincronizzazione tra organizzazioni. È stato sviluppato per ottimizzare il flusso di lavoro degli sviluppatori e ridurre gli errori umani nelle operazioni Git complesse.

## 📚 Documentazione Correlata

> **Nota:** I seguenti link puntano esclusivamente a moduli e documenti tecnici realmente necessari come dipendenza per l'utilizzo e la manutenzione degli script Bash di questo toolkit.

### Moduli Core e Dipendenze Tecniche
- [Xot Module](../../../Xot/docs/readme.md)
  > Framework core e utilities condivise: fornisce convenzioni di struttura e helpers usati dagli script Bash.
- [Lang Module](../../../Lang/docs/readme.md)
  > Gestione multilingua e sincronizzazione file di traduzione, utile per script di validazio

## Librerie Bash: Documentazione delle Funzioni

_Fonte: `lib/readme.md`_

# Librerie Bash: Documentazione delle Funzioni

## Perché questa documentazione è importante

- **Singola fonte di verità**: Ogni funzione deve essere definita una sola volta
- **Prevenzione duplicazioni**: Evitare di riscrivere funzioni già esistenti
- **Manutenibilità**: Facilitare gli aggiornamenti e le correzioni
- **Onboarding**: Aiutare i nuovi sviluppatori a comprendere le funzionalità disponibili

## Funzioni disponibili in `custom.sh`

### Logging e Gestione Errori

| Funzione | Descrizione | Parametri |
|----------|-------------|-----------|
| `log()` | Registra messaggi nel log con timestamp e colori | `level` (error/success/warning/info), `message` |
| `handle_git_error()` | Gestisce errori nelle operazioni git | `operation`, `error_message`, `retry_count` (opzionale) |
| `handle_error()` | Gestisce errori generici e termina l'esecuzione | `error_message` |
| `die()` | Termina l'esecuzione con messaggio di errore | `message` |

### Manutenzione Git

| Funzione | Descrizione | Parametri |
|----------|-------------|-----------|
| `check_repository_integrity()` | Verifica l'integrità del repository git | - |
| `git_maintenance()` | Esegue operazioni di manutenzione sul repository | - |
| `git_config_setup()` | Configura le impostazioni git ottimali | - |
| `git_delete_history()` | Elimina la storia di un branch | `branch` |

## Script di Manutenzione

_Fonte: `maintenance/readme.md`_

# Script di Manutenzione

## Descrizione
Questa cartella contiene gli script per la manutenzione del sistema, inclusi:
- Pulizia della cache
- Ottimizzazione del database
- Aggiornamento delle dipendenze
- Manutenzione dei file

## Script Disponibili

### 1. clear_cache.sh
Gestisce la pulizia della cache con:
- Pulizia cache Laravel
- Pulizia cache view
- Pulizia cache route

### 2. optimize_database.sh
Ottimizza il database con:
- Analisi tabelle
- Ottimizzazione indici
- Pulizia dati non utilizzati

### 3. update_dependencies.sh
Gestisce gli aggiornamenti con:
- Aggiornamento Composer
- Aggiornamento npm
- Verifica compatibilità

## 📊 Modulo Performance - Documentazione DRY + KISS

_Fonte: `modules/performance/readme.md`_

# 📊 Modulo Performance - Documentazione DRY + KISS

> **MODULO PERFORMANCE**: Sistema di valutazione prestazioni per PTVX con architettura scalabile e manutenibile.

---

title: "README"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "README"
issues: []
discussions: []
## 🎯 **Scopo e Business Logic**

### Sistema di Valutazione
- ✅ **Valutazioni individuali** dipendenti pubblici
- ✅ **Valutazioni organizzative** strutture/unità
- ✅ **Report prestazioni** con metriche quantitative
- ✅ **Audit trail completo** modifiche valutazioni
- ✅ **Workflow approvazione** multi-livello

### Integrazione PTVX
- ✅ **Repository Pattern** per accesso dati
- ✅ **Service Layer** per logica business complessa
- ✅ **Event-driven** per notifiche e audit
- ✅ **Multi-tenant ready** per diversi enti

## 📋 Modulo PTV - Documentazione DRY + KISS

_Fonte: `modules/ptv/readme.md`_

# 📋 Modulo PTV - Documentazione DRY + KISS

> **MODULO PTV**: Sistema di valutazione tecnica professionale con generazione PDF integrata e workflow complessi.

---

title: "README"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "README"
issues: []
discussions: []
## 🎯 **Scopo e Business Logic**

### Sistema di Valutazione PTV
- ✅ **Schede valutazione** dipendenti pubblici
- ✅ **Workflow multi-step** approvazione gerarchica
- ✅ **Generazione PDF automatica** per archiviazione
- ✅ **Invio email** con allegati PDF
- ✅ **Audit trail completo** tutte le operazioni

### Integrazione PTVX
- ✅ **Repository Pattern** per accesso dati
- ✅ **Service Layer** per orchestrazione complessa
- ✅ **Event-driven** per notifiche e audit
- ✅ **PDF generation** integrata con Html2Pdf
- ✅ **Multi-tenant aware** per diversi enti

## 📦 Modulo User - Documentazione DRY + KISS

_Fonte: `modules/user/readme.md`_

# 📦 Modulo User - Documentazione DRY + KISS

> **MODULO USER**: Sistema completo di autenticazione, autorizzazione e gestione utenti per PTVX.

---

title: "README"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "README"
issues: []
discussions: []
## 🎯 **Scopo e Responsabilità**

### Business Logic
- ✅ **Autenticazione multi-tipo** (Doctor, Patient, Admin)
- ✅ **Autorizzazione basata su ruoli** (Spatie Laravel Permission)
- ✅ **Gestione team e collaborazioni**
- ✅ **Supporto multi-tenant** per isolamento dati
- ✅ **Audit trail completo** (integrazione Activity)

### Pattern Architetturali
- ✅ **Single Table Inheritance** per tipi utente
- ✅ **Repository Pattern** per accesso dati
- ✅ **Service Layer** per logica business
- ✅ **Event-Driven Architecture** per notifiche

## README

_Fonte: `outputs/readme.md`_

See canonical documentation: ../../../../Themes/docs/shared-components/README-Modules.md

## 🏗️ Design Patterns PTVX

_Fonte: `patterns/readme.md`_

# 🏗️ Design Patterns PTVX

> **Index**: Guida ai pattern architetturali utilizzati in PTVX.

## 🎯 Core Patterns

| Pattern | Descrizione | File |
|---------|-------------|------|
| **Repository** | Astrazione accesso dati | [repository.md](./repository.md) |
| **Service** | Business Logic complessa | [service-layer.md](../reference/raccolta-architettura-parte-a.md#service-layer-4884c21124) |
| **Action** | Single Responsibility Logic | [action.md](./action.md) |
| **DTO** | Data Transfer Objects | [dto.md](./dto.md) |

## 🚀 Framework Patterns

| Pattern | Descrizione | File |
|---------|-------------|------|
| **Laravel** | Events, Listeners, Notifications | [laravel.md](./laravel.md) |
| **Utility** | Cache, Queue, Jobs | [utility.md](./utility.md) |
| **Checklist** | Standard di qualità | [checklist.md](./checklist.md) |

---
title: "README"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "README"
issues: []

## PDF to Markdown OCR Script

_Fonte: `pdf/readme.md`_

# PDF to Markdown OCR Script

Questo script converte un file PDF in un file Markdown (.md) utilizzando OCR.

## Requisiti
- Python 3.8+
- [PyMuPDF (fitz)](https://pymupdf.readthedocs.io/)
- [pytesseract](https://pypi.org/project/pytesseract/)
- [Pillow](https://pillow.readthedocs.io/)
- [Tesseract OCR](https://github.com/tesseract-ocr/tesseract) installato sul sistema
- Ambiente virtuale Python (consigliato)

### Installazione dipendenze Python
```bash
pip install pymupdf pytesseract pillow
```

### Installazione Tesseract (Linux Ubuntu)
```bash
sudo apt update && sudo apt install tesseract-ocr tesseract-ocr-ita tesseract-ocr-eng
```

### Installazione Ambiente Virtuale (Linux Ubuntu)
```bash
sudo apt update
sudo apt install -y python3-full python3-venv tesseract-ocr poppler-utils
```

Crea e attiva un ambiente virtuale, poi installa i pacchetti richiesti:

## Script di Setup

_Fonte: `setup/readme.md`_

# Script di Setup

## Descrizione
Questa cartella contiene gli script per la configurazione iniziale del progetto, inclusi:
- Installazione delle dipendenze
- Configurazione dell'ambiente
- Setup del database
- Configurazione dei moduli

## Script Disponibili

### 1. setup_environment.sh
Configura l'ambiente di sviluppo con:
- Installazione dipendenze PHP
- Installazione dipendenze Node.js
- Configurazione variabili d'ambiente

### 2. setup_database.sh
Configura il database con:
- Creazione database
- Esecuzione migrazioni
- Popolamento dati iniziali

### 3. setup_modules.sh
Configura i moduli con:
- Installazione moduli base
- Configurazione dipendenze
- Setup permessi

## Operazioni di Sistema 🖥️

_Fonte: `system/readme.md`_

# Operazioni di Sistema 🖥️

Questa directory contiene gli script per la gestione e manutenzione del sistema operativo, con focus su automazione, monitoraggio e ottimizzazione.

## 📁 Struttura

```
system/
├── monitoring/     # Script di monitoraggio
├── automation/     # Script di automazione
├── backup/         # Script di backup
└── security/       # Script di sicurezza
```

## 🔧 Funzionalità Principali

### Monitoraggio Sistema
- Monitoraggio risorse (CPU, RAM, Disco)
- Log di sistema
- Performance metrics
- Alerting automatico

### Automazione
- Deployment automatico
- Gestione servizi
- Aggiornamenti sistema
- Manutenzione programmata

### Backup

## Product Documentation Templates

_Fonte: `templates/readme.md`_

# Product Documentation Templates

> **Standardizzati basati su Notion Product Templates**
> 
> Questa cartella contiene i template standardizzati per la documentazione product, basati sulle best practices di Notion.

---

title: "README"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "README"
issues: []
discussions: []
## Template Disponibili

| Template | File | Categoria Notion | Templates Available |
|----------|------|------------------|---------------------|
| 🗺️ Product Roadmap | [product-roadmap-template.md](../../templates/product-roadmap-template.md) | Roadmap Planning | 204+ |
| 📋 PRD | [prd-template.md](../../templates/prd-template.md) | Requirements | 108+ |
| 📊 Product Strategy | [product-strategy-template.md](../../templates/product-strategy-template.md) | Strategy | 118+ |
| 🚀 Product Launch Plan | [product-launch-plan-template.md](../../templates/product-launch-plan-template.md) | Launch | 177+ |
| 👥 User Research | [user-research-template.md](../../templates/user-research-template.md) | Research | 457+ |
| 📅 Sprint Planning | [sprint-planning-template.md](../../templates/sprint-planning-template.md) | Agile | 61+ |

---

## Script di Testing

_Fonte: `testing/readme.md`_

# Script di Testing

## Descrizione
Questa cartella contiene gli script per i test del sistema, inclusi:
- Esecuzione dei test
- Analisi del codice
- Verifica della qualità

## Script Disponibili

### 1. run_tests.sh
Esegue i test con:
- Test unitari
- Test di integrazione
- Test di funzionalità

### 2. analyze_code.sh
Analizza il codice con:
- PHPStan
- PHPCS
- PHPMD

### 3. check_quality.sh
Verifica la qualità con:
- Controllo coverage
- Analisi complessità
- Verifica standard

## Utilizzo

## Script PHP di Utilità

_Fonte: `utils/php/readme.md`_

# Script PHP di Utilità

Questa directory contiene script PHP di utilità per il progetto.

## Script Disponibili

### add_strict_types.php

Questo script aggiunge automaticamente la dichiarazione `declare(strict_types=1);` a tutti i file PHP del progetto che non la contengono già.

#### Utilizzo
```bash
php add_strict_types.php
```

#### Funzionalità
- Cerca ricorsivamente tutti i file PHP nel progetto
- Aggiunge `declare(strict_types=1);` dopo il tag `<?php` se non è già presente
- Esclude automaticamente le directory:
  - vendor
  - node_modules
  - storage
  - bootstrap/cache

#### Best Practices
- Eseguire questo script dopo aver aggiunto nuovi file PHP
- Mantenere `declare(strict_types=1);` in tutti i file PHP del progetto
- Non modificare manualmente i file nella directory vendor

## $(basename "$d")

_Fonte: `wiki/_templates/readme.md`_

# $(basename "$d")

This directory is part of the Geo module LLM wiki.

- concepts: distilled conceptual pages and patterns.
- entities: reference pages for models, components, classes.
- sources: raw sources and original documents (mirrors of docs/raw when needed).
- comparisons: side-by-side comparisons, decisions, diffs.
- decisions: ADRs and architecture choices.
- troubleshooting: operational runbooks and troubleshooting guides.
- _archive: historical content (not used for ingestion).
- _templates: templates & skeletons for wiki pages.

## Geo Wiki Comparisons

_Fonte: `wiki/comparisons/readme.md`_

# Geo Wiki Comparisons

Bucket canonico per confronti architetturali/tecnici nel modulo Geo.
# $(basename "$d")

This directory is part of the Geo module LLM wiki.

- concepts: distilled conceptual pages and patterns.
- entities: reference pages for models, components, classes.
- sources: raw sources and original documents (mirrors of docs/raw when needed).
- comparisons: side-by-side comparisons, decisions, diffs.
- decisions: ADRs and architecture choices.
- troubleshooting: operational runbooks and troubleshooting guides.
- _archive: historical content (not used for ingestion).
- _templates: templates & skeletons for wiki pages.

## README

_Fonte: `wiki/conventions/readme.md`_

See canonical documentation: ../../../../../Themes/docs/shared-components/README-Modules.md

## Geo Wiki Decisions

_Fonte: `wiki/decisions/readme.md`_

# Geo Wiki Decisions

Bucket canonico per decisioni tecniche persistenti del modulo Geo.
# $(basename "$d")

This directory is part of the Geo module LLM wiki.

- concepts: distilled conceptual pages and patterns.
- entities: reference pages for models, components, classes.
- sources: raw sources and original documents (mirrors of docs/raw when needed).
- comparisons: side-by-side comparisons, decisions, diffs.
- decisions: ADRs and architecture choices.
- troubleshooting: operational runbooks and troubleshooting guides.
- _archive: historical content (not used for ingestion).
- _templates: templates & skeletons for wiki pages.
