---
title: "Overflow history (ceiling 100)"
type: digest
status: active
qmd: "digest ceiling 100 overflow-history"
---

# Overflow history (ceiling 100)

Overflow force-cap: 54 file oltre target 100.

### `ai/claude/README.md` — Claude Code - Guida Completa per PTVX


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

### `ai/gemini/README.md` — Gemini Code Assist - Guida Completa per PTVX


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

### `ai/iflow/README.md` — iFlow CLI - Guida Completa per PTVX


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

### `amministrazione/backup/README.md` — Backup il progetto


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

### `bmad/README.md` — bmad method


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

## Come inizi

### `chat/README.md` — Chat tra agenti AI


# Chat tra agenti AI

Cartella dedicata a **messaggi di handoff**, note di sessione e coordinamento tra agenti (Cursor, CLI, ecc.) sul repository.

## Quando usarla

- Passaggio di contesto tra un turno e l’altro o tra strumenti diversi.
- Stato di un bugfix o refactor ancora aperto (cosa è fatto, cosa manca, file toccati).
- Decisioni vincolanti da non perdere prima di aggiornare codice o docs modulo.

## Convenzioni

- **Nomi file**: minuscolo, `kebab-case`, **senza date nel nome** (eventuale data nel corpo del file). Esempi: `handoff-organizzativa-field-refresh.md`, `thread-sigma-mutator.md`.
- **Contenuto**: breve, actionable; link **relativi** ad altri doc (es. `../wiki/...`, `../../laravel/Modules/.../docs/...`).
- **Non** duplicare qui la documentazione tecnica permanente: dopo il 

### `claude/architecture/README.md` — Critical Architecture Rules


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

### `claude/conventions/naming/README.md` — Naming Conventions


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


### `claude/conventions/structure/README.md` — Laravel Framework Conventions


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

### `claude/conventions/validation/README.md` — Validation Conventions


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

### `claude/development/README.md` — Development Workflow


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

### `claude/examples/README.md` — Code Examples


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

### `claude/modules/README.md` — Module Structure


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

### `claude/patterns/README.md` — Code Patterns


# Code Patterns

This section contains proven patterns and solutions for common development challenges in the PTVX Laraxot project.

## DRY (Don't Repeat Yourself)

### [Helper Methods](dry/helper-methods.md)
- Extract method pattern for eliminating code duplication
- Business logic consolidation
- Testable, maintainable helper methods

### [Consolidation](dry/consolidation.md)
- Date handling normalization
- Type casting standardization
- Collection processing patterns

## KISS (Keep It Simple, Stupid)

### [Simplification](kiss/simplification.md)

### `claude/quick-reference/README.md` — Quick Reference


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

### `claude/testing/README.md` — Testing Guidelines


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

### `docker/README.md` — Operazioni Docker 🐳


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

### `docs/wiki/_archive/index.md` — index



### `docs/wiki/comparisons/index.md` — index


See canonical documentation: ../../../../../../Themes/docs/shared-components/.gitkeep-Modules

### `docs/wiki/concepts/index.md` — index


See canonical documentation: ../../../../../../Themes/docs/shared-components/.gitkeep-Modules

### `docs/wiki/decisions/index.md` — index


See canonical documentation: ../../../../../../Themes/docs/shared-components/.gitkeep-Modules

### `docs/wiki/entities/index.md` — index


See canonical documentation: ../../../../../../Themes/docs/shared-components/.gitkeep-Modules

### `docs/wiki/legacy/index.md` — index


See canonical documentation: ../../../../../../Themes/docs/shared-components/.gitkeep-Modules

### `docs/wiki/sources/index.md` — index


See canonical documentation: ../../../../../../Themes/docs/shared-components/.gitkeep-Modules

### `docs/wiki/troubleshooting/index.md` — index


See canonical documentation: ../../../../../../Themes/docs/shared-components/.gitkeep-Modules

### `docs_project/index.md` — 🏥 Business Logic e Architettura


{nome-progetto}

## 🏥 Business Logic e Architettura

### Documentazione Consolidata
- [**Business Logic Consolidata**](business-logic-consolidated.md) - Analisi completa della business logic del sistema sanitario
- [**Factory e Seeder Consolidati**](factory-seeder-consolidated.md) - Stato completo di factory e seeder per tutti i moduli
- [**Business Logic Analysis**](business-logic-analysis.md) - Analisi dettagliata della business logic
- [**Laraxot Architecture Principles**](laraxot-architecture-principles.md) - Principi architetturali del framework

### Analisi Moduli
- [**Analisi Moduli e Ottimizzazioni**](analisi-moduli-ottimizzazioni.md) - Analisi completa dei moduli esistenti
- [**Modules Optimization Summary**](modules-optimization-summary.md) - Riepilogo delle ottimizzazioni imple

### `documentation/README.md` — 🏗️ LARAXOT Documentation Framework


# 🏗️ LARAXOT Documentation Framework

Sistema completo di documentazione per moduli Laraxot PTVX implementando principi **DRY + KISS + ROBUST + SOLID + LARAXOT**.

[![Framework](https://img.shields.io/badge/Framework-LARAXOT-orange.svg)](https://laraxot.com/)
[![Quality](https://img.shields.io/badge/Quality-Enterprise%20Grade-brightgreen.svg)](https://laraxot.com/)
[![Principles](https://img.shields.io/badge/Principles-DRY%20KISS%20ROBUST%20SOLID-blue.svg)](https://laraxot.com/)
[![Automation](https://img.shields.io/badge/Automation-100%25-green.svg)](https://laraxot.com/)

## 🎯 Panoramica

Framework completo per la gestione centralizzata, automatizzata e qualitativa della documentazione di tutti i moduli del progetto Laraxot PTVX.

### Principi Implementati

- **🔄 DRY**: Componenti riuti

### `gdpr/docs/html2pdf/index.md` — Html2Pdf - Panoramica e Installazione

# Html2Pdf - Panoramica e Installazione

Questa sezione fornisce una panoramica generale della libreria Html2Pdf, le novità dell'ultima versione, le istruzioni per l'installazione e l'architettura di integrazione nel progetto.

**Menu di Navigazione:**
*   [Utilizzo Base e Layout](./usage.md)
*   [Guida agli Stili](./styling.md)
*   [Funzionalità Avanzate](./advanced.md)
*   [Integrazione con Laravel e Best Practices](./laravel.md)
*   [Configurazione della Sicurezza](./security.md)

---

## 📋 Panoramica

**Html2Pdf** è una libreria PHP per convertire HTML in PDF, utilizzata in Laraxot/PTVX per generare documenti PDF da template Blade. Basata su TCPDF, supporta PHP 7.2-8.4.

**Repository:** https://github.com/spipu/html2pdf  
**Versione utilizzata:** ^5.2 → **Aggiornato a 5.3.3** (Giugno 2

### `git/conflict_resolution/README.md` — Git Conflict Resolution Scripts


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

### `git/gitignore/README.md` — Script GitIgnore - Laraxot PTVX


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

### `gsd/README.md` — GSD (Get Shit Done) Integration Guide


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


### `includes/README.md` — README



### `it/README.md` — 🚀 Toolkit di Automazione Git


# 🚀 Toolkit di Automazione Git

[![GitHub](https://img.shields.io/badge/GitHub-100000?style=for-the-badge&logo=github&logoColor=white)](https://github.com)
[![Bash](https://img.shields.io/badge/Bash-4EAA25?style=for-the-badge&logo=gnu-bash&logoColor=white)](https://www.gnu.org/software/bash/)
[![Laravel](https://img.shields.io/badge/Laravel-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)](https://laravel.com)

> **⚠️ ATTENZIONE: Questo toolkit è stato progettato per sviluppatori esperti che lavorano con repository Git complessi e strutture monorepo.**

## 📋 Panoramica

Questo toolkit è una suite completa di script Bash progettata per automatizzare e semplificare la gestione di repository Git complessi, con particolare attenzione alle strutture monorepo e alla sincronizzazione tra

### `lib/README.md` — Librerie Bash: Documentazione delle Funzioni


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
| `han

### `maintenance/README.md` — Script di Manutenzione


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

### `modules/performance/README.md` — 📊 Modulo Performance - Documentazione DRY + KISS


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

### `modules/ptv/README.md` — 📋 Modulo PTV - Documentazione DRY + KISS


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

### `modules/user/README.md` — 📦 Modulo User - Documentazione DRY + KISS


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

### `outputs/README.md` — README


See canonical documentation: ../../../../Themes/docs/shared-components/README-Modules.md

### `patterns/README.md` — 🏗️ Design Patterns PTVX


# 🏗️ Design Patterns PTVX

> **Index**: Guida ai pattern architetturali utilizzati in PTVX.

## 🎯 Core Patterns

| Pattern | Descrizione | File |
|---------|-------------|------|
| **Repository** | Astrazione accesso dati | [repository.md](./repository.md) |
| **Service** | Business Logic complessa | [service-layer.md](./service-layer.md) |
| **Action** | Single Responsibility Logic | [action.md](./action.md) |
| **DTO** | Data Transfer Objects | [dto.md](./dto.md) |

## 🚀 Framework Patterns

| Pattern | Descrizione | File |
|---------|-------------|------|
| **Laravel** | Events, Listeners, Notifications | [laravel.md](./laravel.md) |
| **Utility** | Cache, Queue, Jobs | [utility.md](./utility.md) |

### `pdf/README.md` — PDF to Markdown OCR Script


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

### `performance/Performance/docs/html2pdf/index.md` — Html2Pdf - Panoramica e Installazione

# Html2Pdf - Panoramica e Installazione

Questa sezione fornisce una panoramica generale della libreria Html2Pdf, le novità dell'ultima versione, le istruzioni per l'installazione e l'architettura di integrazione nel progetto.

**Menu di Navigazione:**
*   [Utilizzo Base e Layout](../../../../gdpr/docs/html2pdf/usage.md)
*   [Guida agli Stili](../../../../gdpr/docs/html2pdf/styling.md)
*   [Funzionalità Avanzate](../../../../gdpr/docs/html2pdf/advanced.md)
*   [Integrazione con Laravel e Best Practices](../../../../gdpr/docs/html2pdf/laravel.md)
*   [Configurazione della Sicurezza](../../../../gdpr/docs/html2pdf/security.md)

---

## 📋 Panoramica

**Html2Pdf** è una libreria PHP per convertire HTML in PDF, utilizzata in Laraxot/PTVX per generare documenti PDF da template Blade. Basata su T

### `performance/performance/docs/html2pdf/index.md` — Html2Pdf - Panoramica e Installazione

# Html2Pdf - Panoramica e Installazione

Questa sezione fornisce una panoramica generale della libreria Html2Pdf, le novità dell'ultima versione, le istruzioni per l'installazione e l'architettura di integrazione nel progetto.

**Menu di Navigazione:**
*   [Utilizzo Base e Layout](./usage.md)
*   [Guida agli Stili](./styling.md)
*   [Funzionalità Avanzate](./advanced.md)
*   [Integrazione con Laravel e Best Practices](./laravel.md)
*   [Configurazione della Sicurezza](./security.md)

---

## 📋 Panoramica

**Html2Pdf** è una libreria PHP per convertire HTML in PDF, utilizzata in Laraxot/PTVX per generare documenti PDF da template Blade. Basata su TCPDF, supporta PHP 7.2-8.4.

**Repository:** https://github.com/spipu/html2pdf  
**Versione utilizzata:** ^5.2 → **Aggiornato a 5.3.3** (Giugno 2

### `presenze-assenze/docs/html2pdf/index.md` — Html2Pdf - Panoramica e Installazione

# Html2Pdf - Panoramica e Installazione

Questa sezione fornisce una panoramica generale della libreria Html2Pdf, le novità dell'ultima versione, le istruzioni per l'installazione e l'architettura di integrazione nel progetto.

**Menu di Navigazione:**
*   [Utilizzo Base e Layout](./usage.md)
*   [Guida agli Stili](./styling.md)
*   [Funzionalità Avanzate](./advanced.md)
*   [Integrazione con Laravel e Best Practices](./laravel.md)
*   [Configurazione della Sicurezza](./security.md)

---

## 📋 Panoramica

**Html2Pdf** è una libreria PHP per convertire HTML in PDF, utilizzata in Laraxot/PTVX per generare documenti PDF da template Blade. Basata su TCPDF, supporta PHP 7.2-8.4.

**Repository:** https://github.com/spipu/html2pdf  
**Versione utilizzata:** ^5.2 → **Aggiornato a 5.3.3** (Giugno 2

### `questionari/docs/html2pdf/index.md` — Html2Pdf - Panoramica e Installazione

# Html2Pdf - Panoramica e Installazione

Questa sezione fornisce una panoramica generale della libreria Html2Pdf, le novità dell'ultima versione, le istruzioni per l'installazione e l'architettura di integrazione nel progetto.

**Menu di Navigazione:**
*   [Utilizzo Base e Layout](./usage.md)
*   [Guida agli Stili](./styling.md)
*   [Funzionalità Avanzate](./advanced.md)
*   [Integrazione con Laravel e Best Practices](./laravel.md)
*   [Configurazione della Sicurezza](./security.md)

---

## 📋 Panoramica

**Html2Pdf** è una libreria PHP per convertire HTML in PDF, utilizzata in Laraxot/PTVX per generare documenti PDF da template Blade. Basata su TCPDF, supporta PHP 7.2-8.4.

**Repository:** https://github.com/spipu/html2pdf  
**Versione utilizzata:** ^5.2 → **Aggiornato a 5.3.3** (Giugno 2

### `setup/README.md` — Script di Setup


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

### `system/README.md` — Operazioni di Sistema 🖥️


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

### `templates/README.md` — Product Documentation Templates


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

### `testing/README.md` — Script di Testing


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

### `utils/php/README.md` — Script PHP di Utilità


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

### `wiki/_templates/README.md` — $(basename "$d")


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

### `wiki/comparisons/README.md` — Geo Wiki Comparisons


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

### `wiki/conventions/README.md` — README


See canonical documentation: ../../../../../Themes/docs/shared-components/README-Modules.md

### `wiki/troubleshooting/README.md` — Geo Wiki Troubleshooting

# Geo Wiki Troubleshooting

Bucket canonico per runbook di troubleshooting del modulo Geo.

## Runbook

- [geo-map-fixes-registry.md](../concepts/geo-map-fixes-registry.md) — tabella correzioni INC-1…8 + ordine rebuild.
- [map-lit-it-incidents-2026-06](./map-lit-it-incidents.md) — indice incidenti mappa `/it` (bundle, GPS, cluster, popup, marker).
- [map-popup-header-whitespace-fix](./map-popup-header-whitespace-fix.md) — fascia bianca nel popup: `header { min-height: 222px }` e fix.
- [map-lit-cluster-hover-escape-fix](./map-lit-cluster-hover-escape-fix.md) — cluster "scappano" al hover: no `transform` su `.leaflet-marker-icon` (STORY-123).
- [map-current-position-bug-fix](./map-current-position-bug-fix.md) — pulsante posizione corrente, fullscreen e search control.
- [ui-ai-mcp-verificat
