---
title: "Geo · Modelli di documento"
type: reference
status: active
created: 2026-12-24
updated: 2026-12-24
tags: [wiki, geo, modelli-documento]
qmd: "Geo Modelli di documento"
---

# Geo · Modelli di documento

Note del modulo su questo argomento. Ogni sezione vale alla data scritta nei metadati della sua fonte: prima di applicarla va confrontata con il codice, le decisioni in `docs/adr/` e i contratti.

- [{{module_name}} Module](#base-readme-template-b07367f7b6) · `documentation/templates/base-readme-template.md`
  - variante [`documentation/templates/base_readme_template.md`](#base-readme-template-06449fa744)
- [Filament Version Declaration — {ModuleOrThemeName}](#filament-version-6262eb5268) · `templates/filament-version.md`
- [{ModuleName} Module](#module-docs-template-4c565aafc0) · `templates/module-docs-template.md`
- [module template](#module-template-023ab74406) · `templates/module-template.md`
- [Module/Theme Name - Product Requirements Document (PRD)](#prd-59e7c051e6) · `templates/prd.md`
- [PRD Template (Product Requirements Document)](#prd-template-9038cdb052) · `templates/prd-template.md`
- [Product Launch Plan Template](#product-launch-plan-template-f18a1dd8a0) · `templates/product-launch-plan-template.md`
- [Product Strategy Document Template](#product-strategy-template-bd793bb1b9) · `templates/product-strategy-template.md`
- [Product Documentation Templates](#readme-48d043ba78) · `templates/README.md`
- [Sprint Planning Meeting Template](#sprint-planning-template-f4bdfa7ac9) · `templates/sprint-planning-template.md`
- [{ThemeName} Theme](#theme-docs-template-87708f8e86) · `templates/theme-docs-template.md`
- [User Research Template](#user-research-template-8b5ca7e583) · `templates/user-research-template.md`

<a id="base-readme-template-b07367f7b6"></a>

## {{module_name}} Module

Fonte `documentation/templates/base-readme-template.md`

[![Laravel 11.x](https://img.shields.io/badge/Laravel-11.x-red.svg)](https://laravel.com/)
[![Filament 3.x](https://img.shields.io/badge/Filament-3.x-blue.svg)](https://filamentphp.com/)
[![PHPStan Level 9](https://img.shields.io/badge/PHPStan-Level%209-brightgreen.svg)](https://phpstan.org/)
[![Translation Ready](https://img.shields.io/badge/Translation-Ready-green.svg)](https://laravel.com/docs/localization)
[![Laraxot Framework](https://img.shields.io/badge/Laraxot-Framework-orange.svg)](https://laraxot.com/)

> **{{module_tagline}}**: {{module_description}}

#### 🎯 Principi Architetturali

##### DRY (Don't Repeat Yourself)
- **Centralizzazione**: Logica condivisa e riutilizzabile
- **Template**: Componenti e pattern standardizzati  
- **Configurazione**: Single source of truth per settings
- **Utilities**: Helper e servizi comuni

##### KISS (Keep It Simple, Stupid)
- **Interfacce semplici**: API intuitive e dirette
- **Naming coerente**: Convenzioni uniformi e comprensibili
- **Struttura lineare**: Navigazione massimo 3 livelli
- **Zero config**: Funziona out-of-the-box

##### ROBUST
- **Error handling**: Gestione graceful degli errori
- **Validation**: Controlli automatici e manuali
- **Fallback**: Sistemi di backup e recovery
- **Performance**: Ottimizzazioni e caching intelligente

##### SOLID
- **Single Responsibility**: Ogni classe ha uno scopo specifico
- **Open/Closed**: Estendibile senza modifiche al core
- **Liskov Substitution**: Sottoclassi completamente sostituibili
- **Interface Segregation**: Interfacce specifiche per ogni use case
- **Dependency Inversion**: Dipendenze da astrazioni, non concrete

##### LARAXOT
- **Convention over Configuration**: Standard predefiniti del framework
- **Module-first**: Architettura modulare nativa
- **Integration-ready**: Compatibilità con ecosistema Laraxot
- **Enterprise-grade**: Qualità enterprise per progetti professionali

---

title: "base readme template"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "base readme template"
issues: []
discussions: []
#### 🏗️ Panoramica

Il modulo **{{module_name}}** implementa {{business_domain}} seguendo i principi architetturali Laraxot per garantire:

- **Scalabilità**: Architettura modulare e performante
- **Manutenibilità**: Codice pulito e ben documentato  
- **Testabilità**: Coverage completo e testing automatizzato
- **Sicurezza**: Best practices e audit periodici
- **Interoperabilità**: Integrazione nativa con ecosistema Laraxot

##### Caratteristiche Principali

{{#each features}}
- 🎯 **{{title}}** - {{description}}
{{/each}}

---

#### 🚀 Quick Start

##### 1. Installazione

```bash
# Abilitazione modulo
php artisan module:enable {{module_name}}

# Esecuzione migrazioni
php artisan migrate

# Seeding dati (opzionale)
php artisan module:seed {{module_name}}

# Pubblicazione asset (se necessario)
php artisan vendor:publish --tag={{module_slug}}-config
```

##### 2. Configurazione Base

```php
// config/{{module_slug}}.php
return [
    'enabled' => env('{{module_upper}}_ENABLED', true),
    
    'defaults' => [
        // Configurazioni di default
    ],
    
    'validation' => [
        'strict_mode' => env('{{module_upper}}_STRICT', true),
    ],
];
```

##### 3. Utilizzo Base

```php
{{usage_example}}
```

---

#### 📚 Architettura & Componenti

##### Struttura Modulo

```
Modules/{{module_name}}/
├── app/
│   ├── Models/              # Domain entities
│   ├── Services/            # Business logic layer
│   ├── Actions/             # Single-purpose actions
│   ├── Data/               # Data transfer objects
│   ├── Enums/              # Type-safe enumerations
│   ├── Providers/          # Service providers
│   └── Http/               # Controllers & middleware
├── config/                 # Configuration files
├── database/              # Migrations & seeders
├── docs/                  # Documentazione
├── lang/                  # Traduzioni i18n
├── resources/            # Views & assets
├── routes/               # Route definitions
└── tests/                # Test suite
```

##### Componenti Core

{{#each components}}
###### {{name}}
{{description}}

**Responsabilità:**
{{#each responsibilities}}
- {{.}}
{{/each}}

**Interfacce:**
```php
{{interface_example}}
```

{{/each}}

---

#### 🔧 Configurazione Avanzata

##### Variabili Ambiente

```env
# .env
{{env_variables}}
```

##### File Configurazione

```php
<?php
// config/{{module_slug}}.php

declare(strict_types=1);

return [
    // Configurazione core
    'core' => [
        'enabled' => env('{{module_upper}}_ENABLED', true),
        'debug' => env('{{module_upper}}_DEBUG', false),
    ],
    
    // Configurazione business logic
    'business' => [
        // Logiche specifiche del dominio
    ],
    
    // Configurazione integrazione
    'integrations' => [
        'filament' => [
            'enabled' => true,
            'resources' => true,
            'widgets' => true,
        ],
        'api' => [
            'enabled' => env('{{module_upper}}_API', false),
            'versioning' => 'v1',
        ],
    ],
];
```

---

#### 🧪 Testing & Quality Assurance

##### Strategia Testing

```bash
# Test completo modulo
php artisan test --testsuite={{module_name}}

# Test con coverage
php artisan test --testsuite={{module_name}} --coverage --min=90

# Test specifici
php artisan test --filter {{module_name}}

# Performance testing
php artisan test --testsuite={{module_name}} --profile
```

##### Quality Metrics

```bash
# Analisi statica PHPStan Level 9+
./vendor/bin/phpstan analyze Modules/{{module_name}} --level=9

# Code style PSR-12
./vendor/bin/pint Modules/{{module_name}}

# Complexity analysis
./vendor/bin/phpmd Modules/{{module_name}} text cleancode,codesize,design

# Security audit
php artisan security:check {{module_name}}
```

##### Metriche Target

- ✅ **Test Coverage**: ≥ 90%
- ✅ **PHPStan Level**: 9+ (massimo)
- ✅ **Cyclomatic Complexity**: ≤ 10 per metodo
- ✅ **Code Duplication**: ≤ 5%
- ✅ **Performance**: Response time < 200ms
- ✅ **Security**: Zero vulnerabilità critiche

---

#### 🛡️ Sicurezza & Best Practices

##### Checklist Sicurezza

- ✅ **Input Validation**: Validazione rigorosa tutti gli input
- ✅ **Authorization**: Controllo accessi granulare
- ✅ **Data Sanitization**: Pulizia dati prima del processing
- ✅ **SQL Injection**: Uso esclusivo di parametrized queries
- ✅ **XSS Protection**: Escaping automatico output HTML
- ✅ **CSRF Protection**: Token CSRF su tutti i form
- ✅ **Rate Limiting**: Throttling API e form submissions
- ✅ **Audit Logging**: Log completo delle attività sensibili

##### Compliance

- 🛡️ **GDPR**: Conformità completa per dati personali
- 🔒 **OWASP Top 10**: Mitigazione tutte le vulnerabilità
- 📋 **SOC 2**: Controlli di sicurezza organizzativi
- 🏢 **Enterprise Security**: Standard enterprise per uso aziendale

---

#### 🔗 Integrazioni & API

##### Filament Integration

```php
// Risorsa Filament automatica
class {{module_name}}Resource extends XotBaseResource
{
    protected static ?string $model = {{module_name}}::class;
    
    public static function getFormSchema(): array
    {
        return [
            // Form automaticamente tradotto
            TextInput::make('name')
                ->required(),
                
            Select::make('status')
                ->options({{module_name}}Status::class)
                ->required(),
        ];
    }
}
```

##### API Endpoints

```bash
# API RESTful automatiche
GET    /api/{{module_plural}}          # Index
POST   /api/{{module_plural}}          # Store  
GET    /api/{{module_plural}}/{id}     # Show
PUT    /api/{{module_plural}}/{id}     # Update
DELETE /api/{{module_plural}}/{id}     # Delete

# Endpoints specifici
GET    /api/{{module_plural}}/stats    # Statistiche
POST   /api/{{module_plural}}/bulk     # Operazioni batch
```

---

#### 📊 Performance & Monitoring

##### Ottimizzazioni Implementate

- 🚄 **Query Optimization**: Eager loading e N+1 prevention
- 💾 **Caching Strategy**: Multi-layer caching intelligente  
- 🔄 **Queue Processing**: Background jobs per operazioni pesanti
- 📈 **Database Indexing**: Indici ottimizzati per query frequenti
- ⚡ **Memory Management**: Gestione efficiente memoria per dataset grandi

##### Monitoring & Metrics

```php
// Metrics automatiche
{{module_name}}::whereDate('created_at', today())->count();  // Daily creates
{{module_name}}::avg('processing_time');                     // Avg processing
Cache::get('{{module_slug}}_performance_metrics');           // Performance data
```

---

#### 🌍 Internazionalizzazione

##### Lingue Supportate

- 🇮🇹 **Italiano** (predefinito)
- 🇬🇧 **English** (fallback)
- 🇩🇪 **Deutsch** (opzionale)

##### Struttura Traduzioni

```php
// lang/it/{{module_slug}}.php
return [
    'fields' => [
        'name' => [
            'label' => 'Nome',
            'placeholder' => 'Inserisci nome',
            'help' => 'Nome descrittivo dell\'elemento',
        ],
    ],
    
    'actions' => [
        'create' => [
            'label' => 'Crea nuovo',
            'success' => 'Creato con successo',
            'error' => 'Errore durante la creazione',
        ],
    ],
];
```

---

#### 📖 Documentazione Completa

##### Guide Utente
- [**Getting Started**](../documentation/templates/getting-started.md) - Guida installazione e primi passi
- [**Configuration**](../documentation/templates/configuration.md) - Configurazione avanzata e personalizzazione
- [**User Guide**](../documentation/templates/user-guide.md) - Manuale utente completo

##### Guide Sviluppatore  
- [**API Reference**](../documentation/templates/api-reference.md) - Documentazione API completa
- [**Architecture**](../documentation/templates/architecture.md) - Approfondimento architetturale
- [**Extension Guide**](../documentation/templates/extension-guide.md) - Guida per estensioni custom

##### Guide Amministratore
- [**Deployment**](../documentation/templates/deployment.md) - Guida deployment produzione
- [**Maintenance**](../documentation/templates/maintenance.md) - Operazioni di manutenzione
- [**Troubleshooting**](../documentation/templates/troubleshooting.md) - Risoluzione problemi comuni

---

#### 🤝 Contributi & Community

##### Come Contribuire

1. **Fork** del repository
2. **Branch** per la nuova feature: `git checkout -b feature/amazing-feature`
3. **Commit** delle modifiche: `git commit -m 'Add amazing feature'`
4. **Push** al branch: `git push origin feature/amazing-feature`
5. **Pull Request** con descrizione dettagliata

##### Guidelines Contributi

- ✅ **Code Quality**: PHPStan Level 9+ obbligatorio
- ✅ **Testing**: Coverage ≥ 90% per nuove feature
- ✅ **Documentation**: Aggiorna documentazione per ogni cambio
- ✅ **PSR Standards**: Conformità PSR-12 per code style
- ✅ **Security**: Security review per modifiche sensibili

##### Community & Support

- 💬 **Discord**: [Laraxot Community](https://discord.gg/laraxot)
- 📧 **Email**: support@laraxot.com
- 🐛 **Bug Reports**: [GitHub Issues](../documentation/templates/%7B%7Bgithub_issues%7D%7D)
- 📚 **Documentation**: [docs.laraxot.com](https://docs.laraxot.com)

---

#### 🔗 Collegamenti & Risorse

##### Documentazione Framework
- [**Laraxot Framework**](../../) - Documentazione principale
- [**Module Standards**](../../module-standards.md) - Standard moduli
- [**Best Practices**](../reference/raccolta-conoscenza.md#best-practices-85c42c903f) - Best practices sviluppo

##### Risorse Esterne
- [**Laravel Documentation**](https://laravel.com/docs) - Framework Laravel
- [**Filament Documentation**](https://filamentphp.com/docs) - Admin panel
- [**PHPStan Documentation**](https://phpstan.org/) - Static analysis
- [**Pest Documentation**](https://pestphp.com/) - Testing framework

##### Moduli Correlati
{{#each related_modules}}
- [**{{name}}**](../documentation/%7B%7Bslug%7D%7D/docs/README.md) - {{description}}
{{/each}}

---

#### 📋 Changelog & Roadmap

##### Recent Changes
- **v{{version}}** - {{release_date}}
  {{#each recent_changes}}
  - {{type}}: {{description}}
  {{/each}}

##### Prossime Feature
{{#each roadmap_items}}
- **{{version}}** ({{timeline}}) - {{description}}
{{/each}}

Vedi [CHANGELOG.md](../documentation/templates/CHANGELOG.md) per storico completo.

---

#### 📄 Licenza

Questo modulo fa parte del framework **Laraxot** ed è rilasciato sotto licenza **MIT**.

```
MIT License

Copyright (c) 2025 Laraxot Team

Permission is hereby granted, free of charge, to any person obtaining a copy
of this software and associated documentation files (the "Software"), to deal
in the Software without restriction, including without limitation the rights
to use, copy, modify, merge, publish, distribute, sublicense, and/or sell
copies of the Software, and to permit persons to whom the Software is
furnished to do so, subject to the following conditions:

The above copyright notice and this permission notice shall be included in all
copies or substantial portions of the Software.
```

---

#### 📊 Statistiche Progetto

| Metrica | Valore | Target | Status |
|---------|--------|--------|--------|
| **Code Coverage** | {{coverage}}% | ≥90% | {{coverage_status}} |
| **PHPStan Level** | {{phpstan_level}} | 9+ | {{phpstan_status}} |
| **Performance Score** | {{performance_score}} | A+ | {{performance_status}} |
| **Security Score** | {{security_score}} | A+ | {{security_status}} |
| **Maintainability** | {{maintainability}} | A | {{maintainability_status}} |

---

**Version**: {{version}}  
**Last Updated**: {{last_updated}}  
**Maintainer**: {{maintainer}}  
**Quality Score**: {{quality_score}}/100  
**Framework**: Laraxot PTVX  
**License**: MIT  

*Built with ❤️ following **DRY + KISS + ROBUST + SOLID + LARAXOT** principles*

<a id="base-readme-template-06449fa744"></a>

Variante `documentation/templates/base_readme_template.md` di `documentation/templates/base-readme-template.md`: nessuna riga in più.

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "base README template"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-12-24
qmd: "base README template"
issues: []
discussions: []
~~~

</details>


<a id="filament-version-6262eb5268"></a>

## Filament Version Declaration — {ModuleOrThemeName}

Fonte `templates/filament-version.md`

**Current Version**: Filament v5 (Livewire v4 + Schemas)

This module/theme is developed against **Filament v5**.

All resources, forms, tables, infolists, widgets and actions must follow the v5 + XotBase patterns documented in:

- `docs/wiki/rules/filament-rules-summary.md`
- `docs/wiki/memories/filament-version-policy.md`
- `laravel/Modules/Xot/docs/filament-5-laraxot-rules.md`

**Legacy v4 documents** in this folder (if any) are historical only and must not be used as current reference.

**Last verified**: 2026-05-21

**Firmato:** Cursor Agent (Composer) — template propagato ai package `docs/`


<a id="module-docs-template-4c565aafc0"></a>

## {ModuleName} Module

Fonte `templates/module-docs-template.md`

> **Filament Version**: This module targets **Filament v5** (see `docs/filament-version.md` and the Second Brain memory `docs/wiki/memories/filament-version-policy.md`).

#### Overview

{Brief description of the module's purpose and responsibilities}

#### Architecture

- **Models**: `Modules/{ModuleName}/app/Models/`
- **Filament Resources**: `Modules/{ModuleName}/app/Filament/Resources/`
- **Actions**: `Modules/{ModuleName}/app/Actions/`
- **Translations**: `Modules/{ModuleName}/lang/{locale}/`

#### Key Models

| Model | Table | Purpose |
|-------|-------|---------|
| {ModelName} | {table_name} | {purpose} |

#### Filament Resources

| Resource | Model | Pages |
|----------|-------|-------|
| {ResourceName} | {Model} | List, Create, Edit, View |

#### Dependencies

- **Core**: Xot, User, Tenant
- **Specific**: {list other module dependencies}

#### Development Workflow

##### GSD (Get Shit Done)

For feature development in this module, use the GSD workflow:

1. **Discuss**: `GSD discuss phase N` — Clarify requirements specific to this module
2. **Plan**: `GSD plan phase N` — Create atomic XML task plans
3. **Execute**: `GSD execute phase N` — Wave execution with atomic commits
4. **Verify**: `GSD verify N` — Test deliverables against requirements

For quick fixes: `GSD quick "{ModuleName}: description"`

##### Quality Gates

After every change:
- [ ] `./vendor/bin/phpstan analyse Modules/{ModuleName} --level=10`
- [ ] `./vendor/bin/pint Modules/{ModuleName}`
- [ ] No `->label()` in Filament components
- [ ] `declare(strict_types=1)` in all PHP files
- [ ] Translations updated (it/en/de)

##### Conventions

- Models extend `Modules\{ModuleName}\Models\BaseModel`
- Filament classes extend `XotBase*` wrappers
- Actions use `app(ActionClass::class)->execute()` pattern
- No `property_exists()` — use `??` operator
- Migrations: anonymous classes extending `XotBaseMigration`, no `down()` method

#### Documentation

- [GSD Methodology](../reference/raccolta-funzionalita-parte-a.md#gsd-methodology-bfd1aed362)
- [Laraxot Conventions](../../laraxot-conventions.md)
- [AGENTS.md](../../../AGENTS.md)

#### Roadmap

See `.planning/roadmap.md` for phases that affect this module.

#### Changelog

See git history: `git log --oneline laravel/Modules/{ModuleName}/`


<a id="module-template-023ab74406"></a>

## module template

Fonte `templates/module-template.md`


<a id="prd-59e7c051e6"></a>

## [Module/Theme Name] - Product Requirements Document (PRD)

Fonte `templates/prd.md`

> **Version**: 1.0.0
> **Status**: Draft
> **Owner**: [Owner Name]

#### 1. Executive Summary
Brief description of the problem, background context, and what the change accomplishes.

#### 2. Target Personas
- **End User**: [Who uses it?]
- **Developer**: [How do developers interact with it?]

#### 3. Functional Requirements
- **P0: Critical**: [Must-have features]
- **P1: Important**: [Should-have features]
- **P2: Nice-to-have**: [Future considerations]

#### 4. Technical Architecture
- **Agnostic Design**: How it remains project-independent.
- **Dependencies**: [Required modules/packages]
- **Data Schema**: [Database tables/columns]

#### 5. Non-Functional Requirements
- **SLA**: Performance expectations.
- **Observability**: Logging and metrics.
- **Security**: Authentication and authorization rules.

#### 6. Release Criteria
- [ ] PHPStan Level 10 Compliance (0 errors)
- [ ] 100% Translation coverage
- [ ] Documentation complete


<a id="prd-template-9038cdb052"></a>

## PRD Template (Product Requirements Document)

Fonte `templates/prd-template.md`

> **Template Standardizzato** - Basato su [Notion PRD Templates](https://www.notion.com/templates/category/prd)
> 
> **Prodotto:** {Module/Theme Name}
> **Versione:** {X.X}
> **Stato:** {Concept|In Development|In Review|Approved|Released}
> **Data Creazione:** {YYYY-MM-DD}
> **Ultimo Aggiornamento:** {YYYY-MM-DD}
> **Owner:** {Product Manager/Team}

---

title: "prd template"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "prd template"
issues: []
discussions: []
#### Executive Summary

##### Panoramica Prodotto

{Product Name} è {brief description} progettato per {target audience} per risolvere {core problem}.

**Attualmente in {development stage}, {Product Name} mira a {primary value proposition}.**

##### Current State Assessment

**Completato:**
- ✅ {Completed feature 1}
- ✅ {Completed feature 2}
- ✅ {Completed feature 3}

**In Corso:**
- 🔄 {In-progress item 1} - {XX}% complete
- 🔄 {In-progress item 2} - {XX}% complete
- 🔄 {In-progress item 3} - {XX}% complete

**Mancante:**
- ⏳ {Missing feature 1}
- ⏳ {Missing feature 2}
- ⏳ {Missing feature 3}

##### Key Value Propositions

1. **{Value Prop 1}** - {Description}
2. **{Value Prop 2}** - {Description}
3. **{Value Prop 3}** - {Description}
4. **{Value Prop 4}** - {Description}
5. **{Value Prop 5}** - {Description}

---

#### Goals & Objectives (SMART)

##### Primary Goals ({Year})

| ID | Goal | Success Metric | Target Date | Status |
|----|------|----------------|-------------|--------|
| G1 | {Specific Goal 1} | {Measurable Metric} | {QX YYYY} | {Not Started\|In Progress\|Completed} |
| G2 | {Specific Goal 2} | {Measurable Metric} | {QX YYYY} | {Status} |
| G3 | {Specific Goal 3} | {Measurable Metric} | {QX YYYY} | {Status} |
| G4 | {Specific Goal 4} | {Measurable Metric} | {QX YYYY} | {Status} |
| G5 | {Specific Goal 5} | {Measurable Metric} | {QX YYYY} | {Status} |

##### Completion Objectives

| Objective | Current | Target | Gap | Priority |
|-----------|---------|--------|-----|----------|
| {Objective 1} | {XX}% | 100% | {YY}% | P{0\|1\|2} |
| {Objective 2} | {XX}% | 100% | {YY}% | P{0\|1\|2} |
| {Objective 3} | {XX}% | 100% | {YY}% | P{0\|1\|2} |
| {Objective 4} | {XX}% | 100% | {YY}% | P{0\|1\|2} |
| {Objective 5} | {XX}% | 100% | {YY}% | P{0\|1\|2} |

##### Secondary Objectives

- **O1:** {Objective} ({Target Date})
- **O2:** {Objective} ({Target Date})
- **O3:** {Objective} ({Target Date})
- **O4:** {Objective} ({Target Date})
- **O5:** {Objective} ({Target Date})

---

#### Target Users (Personas)

##### Primary Personas

###### Persona 1: {Name} - {Role/Title}

- **Role:** {Description of role}
- **Age:** {Age range}
- **Technical Level:** {Beginner\|Intermediate\|Advanced\|Expert}
- **Goals:**
  - {Goal 1}
  - {Goal 2}
  - {Goal 3}
- **Pain Points:**
  - {Pain point 1}
  - {Pain point 2}
  - {Pain point 3}
- **Product Usage:** {How they use the product}
- **Success Scenario:** {What success looks like for this persona}

###### Persona 2: {Name} - {Role/Title}

- **Role:** {Description of role}
- **Age:** {Age range}
- **Technical Level:** {Level}
- **Goals:**
  - {Goal 1}
  - {Goal 2}
  - {Goal 3}
- **Pain Points:**
  - {Pain point 1}
  - {Pain point 2}
  - {Pain point 3}
- **Product Usage:** {Usage description}
- **Success Scenario:** {Success description}

###### Persona 3: {Name} - {Role/Title}

- **Role:** {Description of role}
- **Age:** {Age range}
- **Technical Level:** {Level}
- **Goals:**
  - {Goal 1}
  - {Goal 2}
  - {Goal 3}
- **Pain Points:**
  - {Pain point 1}
  - {Pain point 2}
  - {Pain point 3}
- **Product Usage:** {Usage description}
- **Success Scenario:** {Success description}

##### Secondary Personas

###### Persona 4: {Name} - {Role/Title}

- **Role:** {Description}
- **Goals:** {Primary goals}
- **Usage:** {Usage pattern}

###### Persona 5: {Name} - {Role/Title}

- **Role:** {Description}
- **Goals:** {Primary goals}
- **Usage:** {Usage pattern}

---

#### Functional Requirements

##### P0 - Critical (Must Have for v1.0)

| ID | Requirement | Description | Priority | Current Status | Target Date |
|----|-------------|-------------|----------|----------------|-------------|
| F0.1 | {Requirement Name} | {Detailed description} | P0 | {XX}% complete | {QX YYYY} |
| F0.2 | {Requirement Name} | {Detailed description} | P0 | {XX}% complete | {QX YYYY} |
| F0.3 | {Requirement Name} | {Detailed description} | P0 | {XX}% complete | {QX YYYY} |
| F0.4 | {Requirement Name} | {Detailed description} | P0 | {XX}% complete | {QX YYYY} |
| F0.5 | {Requirement Name} | {Detailed description} | P0 | {XX}% complete | {QX YYYY} |
| F0.6 | {Requirement Name} | {Detailed description} | P0 | {XX}% complete | {QX YYYY} |

##### P1 - High Priority (Should Have for v1.0)

| ID | Requirement | Description | Priority | Current Status | Target Date |
|----|-------------|-------------|----------|----------------|-------------|
| F1.1 | {Requirement Name} | {Detailed description} | P1 | {XX}% complete | {QX YYYY} |
| F1.2 | {Requirement Name} | {Detailed description} | P1 | {XX}% complete | {QX YYYY} |
| F1.3 | {Requirement Name} | {Detailed description} | P1 | {XX}% complete | {QX YYYY} |
| F1.4 | {Requirement Name} | {Detailed description} | P1 | {XX}% complete | {QX YYYY} |
| F1.5 | {Requirement Name} | {Detailed description} | P1 | {XX}% complete | {QX YYYY} |

##### P2 - Medium Priority (Post v1.0)

| ID | Requirement | Description | Priority | Target Date |
|----|-------------|-------------|----------|-------------|
| F2.1 | {Requirement Name} | {Detailed description} | P2 | {QX YYYY} |
| F2.2 | {Requirement Name} | {Detailed description} | P2 | {QX YYYY} |
| F2.3 | {Requirement Name} | {Detailed description} | P2 | {QX YYYY} |
| F2.4 | {Requirement Name} | {Detailed description} | P2 | {QX YYYY} |
| F2.5 | {Requirement Name} | {Detailed description} | P2 | {QX YYYY} |

##### P3 - Low Priority (Future Consideration)

| ID | Requirement | Description | Priority | Target Date |
|----|-------------|-------------|----------|-------------|
| F3.1 | {Requirement Name} | {Detailed description} | P3 | {QX YYYY} |
| F3.2 | {Requirement Name} | {Detailed description} | P3 | {QX YYYY} |
| F3.3 | {Requirement Name} | {Detailed description} | P3 | {QX YYYY} |

---

#### Non-Functional Requirements

##### Performance

| Metric | Target | Current | Gap | Priority |
|--------|--------|---------|-----|----------|
| {Performance Metric 1} | {Target Value} | {Current Value} | {Gap %} | {P0\|P1\|P2} |
| {Performance Metric 2} | {Target Value} | {Current Value} | {Gap %} | {P0\|P1\|P2} |
| {Performance Metric 3} | {Target Value} | {Current Value} | {Gap %} | {P0\|P1\|P2} |
| {Performance Metric 4} | {Target Value} | {Current Value} | {Gap %} | {P0\|P1\|P2} |
| {Performance Metric 5} | {Target Value} | {Current Value} | {Gap %} | {P0\|P1\|P2} |

##### Quality

| Metric | Target | Current | Gap | Priority |
|--------|--------|---------|-----|----------|
| Test Coverage | {XX}% | {YY}% | {ZZ}% | P0 |
| Documentation % | {XX}% | {YY}% | {ZZ}% | P0 |
| Accessibility Score | {XX}+ | {YY} | {ZZ} | P1 |
| Performance Score | {XX}+ | {YY} | {ZZ} | P1 |
| Security Rating | {Rating} | {Rating} | {Gap} | P0 |

##### {Product Philosophy/Principles}

| Principle | Implementation | Status |
|-----------|----------------|--------|
| {Principle 1} | {How it's implemented} | {Status} |
| {Principle 2} | {How it's implemented} | {Status} |
| {Principle 3} | {How it's implemented} | {Status} |
| {Principle 4} | {How it's implemented} | {Status} |
| {Principle 5} | {How it's implemented} | {Status} |

---

#### Technical Architecture

##### Current Stack

```
┌─────────────────────────────────────────────────────────┐
│                    {Layer Name}                          │
├─────────────────────────────────────────────────────────┤
│  {Component 1}                                          │
│  {Component 2}                                          │
│  {Component 3}                                          │
├─────────────────────────────────────────────────────────┤
│                    {Layer Name}                          │
├─────────────────────────────────────────────────────────┤
│  {Component 4}                                          │
│  {Component 5}                                          │
├─────────────────────────────────────────────────────────┤
│                    {Layer Name}                          │
├─────────────────────────────────────────────────────────┤
│  {Component 6}                                          │
└─────────────────────────────────────────────────────────┘
```

##### Component Structure

```
{Product Name}/
├── {directory1}/      # {Description}
│   └── {subdirectory}/
├── {directory2}/      # {Description}
│   └── {files}/
├── {directory3}/      # {Description}
│   └── {configs}/
└── {directory4}/      # {Description}
    └── {extensions}/
```

##### {Specific Architecture Pattern}

{Detailed description of architecture pattern, configuration, or technical approach}

```{language}
// Example configuration or code pattern
{code_example}
```

##### Gap Analysis vs. {Competitors/Benchmarks}

| Feature | {Competitor 1} | {Competitor 2} | {Competitor 3} | {Our Product} | Priority |
|---------|----------------|----------------|----------------|---------------|----------|
| {Feature 1} | {Value} | {Value} | {Value} | {Value} | {P0\|P1\|P2} |
| {Feature 2} | {Value} | {Value} | {Value} | {Value} | {P0\|P1\|P2} |
| {Feature 3} | {Value} | {Value} | {Value} | {Value} | {P0\|P1\|P2} |
| {Feature 4} | {Value} | {Value} | {Value} | {Value} | {P0\|P1\|P2} |
| {Feature 5} | {Value} | {Value} | {Value} | {Value} | {P0\|P1\|P2} |

---

#### Success Metrics

##### Development Metrics

| Metric | Baseline | Q{X} Target | Q{Y} Target | Current | Trend |
|--------|----------|-------------|-------------|---------|-------|
| {Metric 1} | {Value} | {Target} | {Target} | {Current} | {📈/📉/➡️} |
| {Metric 2} | {Value} | {Target} | {Target} | {Current} | {📈/📉/➡️} |
| {Metric 3} | {Value} | {Target} | {Target} | {Current} | {📈/📉/➡️} |
| {Metric 4} | {Value} | {Target} | {Target} | {Current} | {📈/📉/➡️} |
| {Metric 5} | {Value} | {Target} | {Target} | {Current} | {📈/📉/➡️} |

##### Adoption Metrics

| Metric | Baseline | Q{X} Target | Q{Y} Target | Current | Trend |
|--------|----------|-------------|-------------|---------|-------|
| {Metric 1} | {Value} | {Target} | {Target} | {Current} | {📈/📉/➡️} |
| {Metric 2} | {Value} | {Target} | {Target} | {Current} | {📈/📉/➡️} |
| {Metric 3} | {Value} | {Target} | {Target} | {Current} | {📈/📉/➡️} |
| {Metric 4} | {Value} | {Target} | {Target} | {Current} | {📈/📉/➡️} |
| {Metric 5} | {Value} | {Target} | {Target} | {Current} | {📈/📉/➡️} |

##### Quality Metrics

| Metric | Baseline | Q{X} Target | Q{Y} Target | Current | Trend |
|--------|----------|-------------|-------------|---------|-------|
| {Metric 1} | {Value} | {Target} | {Target} | {Current} | {📈/📉/➡️} |
| {Metric 2} | {Value} | {Target} | {Target} | {Current} | {📈/📉/➡️} |
| {Metric 3} | {Value} | {Target} | {Target} | {Current} | {📈/📉/➡️} |
| {Metric 4} | {Value} | {Target} | {Target} | {Current} | {📈/📉/➡️} |
| {Metric 5} | {Value} | {Target} | {Target} | {Current} | {📈/📉/➡️} |

##### Business Metrics

| Metric | Baseline | Q{X} Target | Q{Y} Target | Current | Trend |
|--------|----------|-------------|-------------|---------|-------|
| {Metric 1} | {Value} | {Target} | {Target} | {Current} | {📈/📉/➡️} |
| {Metric 2} | {Value} | {Target} | {Target} | {Current} | {📈/📉/➡️} |
| {Metric 3} | {Value} | {Target} | {Target} | {Current} | {📈/📉/➡️} |
| {Metric 4} | {Value} | {Target} | {Target} | {Current} | {📈/📉/➡️} |
| {Metric 5} | {Value} | {Target} | {Target} | {Current} | {📈/📉/➡️} |

---

#### Timeline

##### Phase 1: {Phase Name} ({Timeframe})

**{Month 1} {Year}**
- [ ] {Task 1}
- [ ] {Task 2}
- [ ] {Task 3}
- [ ] {Task 4}
- [ ] {Task 5}

**{Month 2} {Year}**
- [ ] {Task 1}
- [ ] {Task 2}
- [ ] {Task 3}
- [ ] {Task 4}
- [ ] {Task 5}

**{Month 3} {Year}**
- [ ] {Task 1}
- [ ] {Task 2}
- [ ] {Task 3}
- [ ] {Task 4}
- [ ] {Task 5}

##### Phase 2: {Phase Name} ({Timeframe})

**{Month 4-6} {Year}**
- [ ] {Major milestone 1}
- [ ] {Major milestone 2}
- [ ] {Major milestone 3}
- [ ] {Major milestone 4}
- [ ] {Major milestone 5}

##### Phase 3: {Phase Name} ({Timeframe})

**{Month 7-12} {Year}**
- [ ] {Major milestone 1}
- [ ] {Major milestone 2}
- [ ] {Major milestone 3}
- [ ] {Major milestone 4}
- [ ] {Major milestone 5}

---

#### Appendix

##### Related Documents

- [Product Roadmap](../reference/raccolta-storie-e-requisiti.md#product-roadmap-9f2205f37a)
- [Product Strategy](../reference/raccolta-funzionalita-parte-a.md#product-strategy-cf7b020e8f)
- [User Research](../reference/raccolta-funzionalita-parte-a.md#user-research-5e269cacf7)
- [Sprint Planning](../../templates/sprint-planning-meeting.md)
- [Product Launch Plan](../reference/raccolta-funzionalita-parte-a.md#product-launch-plan-bcc5aa03ad)
- {Additional relevant documents}

##### Glossary

| Term | Definition |
|------|------------|
| {Term 1} | {Definition} |
| {Term 2} | {Definition} |
| {Term 3} | {Definition} |
| {Term 4} | {Definition} |
| {Term 5} | {Definition} |

##### References

- {Reference 1} - {Link}
- {Reference 2} - {Link}
- {Reference 3} - {Link}
- {Reference 4} - {Link}
- {Reference 5} - {Link}

##### Open Questions

| Question | Context | Owner | Due Date | Status |
|----------|---------|-------|----------|--------|
| {Question 1} | {Context} | {Owner} | {Date} | {Open\|Answered\|Deferred} |
| {Question 2} | {Context} | {Owner} | {Date} | {Status} |
| {Question 3} | {Context} | {Owner} | {Date} | {Status} |

---

#### Revision History

| Version | Date | Author | Changes | Review Status |
|---------|------|--------|---------|---------------|
| 1.0 | {YYYY-MM-DD} | {Name} | Initial PRD | {Draft\|Reviewed\|Approved} |
| {1.1} | {YYYY-MM-DD} | {Name} | {Changes} | {Status} |
| {1.2} | {YYYY-MM-DD} | {Name} | {Changes} | {Status} |

---

#### Approvazioni

| Ruolo | Nome | Data | Firma |
|-------|------|------|-------|
| Product Owner | {Name} | {Date} | |
| Tech Lead | {Name} | {Date} | |
| Engineering Lead | {Name} | {Date} | |
| Stakeholder | {Name} | {Date} | |

---

*Template basato su Notion PRD Templates - 108+ templates available*
*Ultimo aggiornamento: {YYYY-MM-DD}*


<a id="product-launch-plan-template-f18a1dd8a0"></a>

## Product Launch Plan Template

Fonte `templates/product-launch-plan-template.md`

> **Template Standardizzato** - Basato su [Notion Product Launch Plan Templates](https://www.notion.com/templates/category/product-launch-plan)
> 
> **Prodotto:** {Module/Theme Name}
> **Versione:** {X.X}
> **Tipo di Lancio:** {Internal\|Beta\|GA\|Major Release\|Minor Release}
> **Data Lancio Target:** {YYYY-MM-DD}
> **Data Creazione:** {YYYY-MM-DD}
> **Ultimo Aggiornamento:** {YYYY-MM-DD}
> **Launch Manager:** {Name}

---

title: "product launch plan template"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "product launch plan template"
issues: []
discussions: []
#### Obiettivo del Lancio

##### Panoramica

Rilasciare **{Module/Theme Name}** in modo controllato, misurabile e coerente con il suo ruolo: {clear statement of product purpose and launch intent}.

##### Launch Goals

| Goal | Success Metric | Target | Priority |
|------|----------------|--------|----------|
| {Goal 1} | {Metric} | {Target value} | P0 |
| {Goal 2} | {Metric} | {Target value} | P0 |
| {Goal 3} | {Metric} | {Target value} | P1 |
| {Goal 4} | {Metric} | {Target value} | P1 |
| {Goal 5} | {Metric} | {Target value} | P2 |

##### Success Criteria

- ✅ {Success criterion 1}
- ✅ {Success criterion 2}
- ✅ {Success criterion 3}
- ✅ {Success criterion 4}
- ✅ {Success criterion 5}

---

#### Audience

##### Audience Interna

| Stakeholder | Role | Responsibilities | Communication Channel |
|-------------|------|------------------|----------------------|
| {Role 1} | {Description} | {Responsibilities} | {Channel} |
| {Role 2} | {Description} | {Responsibilities} | {Channel} |
| {Role 3} | {Description} | {Responsibilities} | {Channel} |
| {Role 4} | {Description} | {Responsibilities} | {Channel} |

##### Audience Esterna

| Segment | Size | Characteristics | Engagement Strategy |
|---------|------|-----------------|---------------------|
| {Segment 1} | {Size} | {Characteristics} | {Strategy} |
| {Segment 2} | {Size} | {Characteristics} | {Strategy} |
| {Segment 3} | {Size} | {Characteristics} | {Strategy} |

##### User Personas

###### Primary Persona

**{Persona Name}** - {Role/Title}

- **Goals:** {What they want to achieve}
- **Needs:** {What they need from this launch}
- **Expectations:** {What they expect}
- **Communication Preference:** {Preferred channel/format}

###### Secondary Persona

**{Persona Name}** - {Role/Title}

- **Goals:** {What they want to achieve}
- **Needs:** {What they need from this launch}
- **Expectations:** {What they expect}
- **Communication Preference:** {Preferred channel/format}

---

#### Criteri di Readiness

##### Technical Readiness

| Criterion | Status | Owner | Due Date |
|-----------|--------|-------|----------|
| All P0 bugs resolved | {✅/❌/🟡} | {Owner} | {Date} |
| Test coverage > {XX}% | {Status} | {Owner} | {Date} |
| Performance benchmarks met | {Status} | {Owner} | {Date} |
| Security review completed | {Status} | {Owner} | {Date} |
| Documentation complete | {Status} | {Owner} | {Date} |

##### Product Readiness

| Criterion | Status | Owner | Due Date |
|-----------|--------|-------|----------|
| PRD approved | {✅/❌/🟡} | {Owner} | {Date} |
| Roadmap updated | {Status} | {Owner} | {Date} |
| User research validated | {Status} | {Owner} | {Date} |
| Go/No-go decision made | {Status} | {Owner} | {Date} |

##### Business Readiness

| Criterion | Status | Owner | Due Date |
|-----------|--------|-------|----------|
| Marketing materials ready | {✅/❌/🟡} | {Owner} | {Date} |
| Support team trained | {Status} | {Owner} | {Date} |
| Sales team enabled | {Status} | {Owner} | {Date} |
| Customer communication prepared | {Status} | {Owner} | {Date} |

##### Go/No-Go Checklist

**Decision Date:** {YYYY-MM-DD}

**Voting Members:**
- {Name} - {Role}
- {Name} - {Role}
- {Name} - {Role}

**Decision Criteria:**
- {Criterion 1} - {Pass/Fail}
- {Criterion 2} - {Pass/Fail}
- {Criterion 3} - {Pass/Fail}

---

#### Piano di Rilascio

##### Fase 1 - Pre-Launch ({Timeframe})

**Obiettivo:** {Phase objective}

###### Settimana {X}: {Date Range}

| Task | Owner | Status | Due Date |
|------|-------|--------|----------|
| {Task 1} | {Owner} | {Not Started\|In Progress\|Complete} | {Date} |
| {Task 2} | {Owner} | {Status} | {Date} |
| {Task 3} | {Owner} | {Status} | {Date} |
| {Task 4} | {Owner} | {Status} | {Date} |
| {Task 5} | {Owner} | {Status} | {Date} |

###### Settimana {X}: {Date Range}

| Task | Owner | Status | Due Date |
|------|-------|--------|----------|
| {Task 1} | {Owner} | {Status} | {Date} |
| {Task 2} | {Owner} | {Status} | {Date} |
| {Task 3} | {Owner} | {Status} | {Date} |
| {Task 4} | {Owner} | {Status} | {Date} |
| {Task 5} | {Owner} | {Status} | {Date} |

##### Fase 2 - Launch ({Timeframe})

**Obiettivo:** {Phase objective}

###### Launch Day - {Date}

| Time | Activity | Owner | Status |
|------|----------|-------|--------|
| {HH:MM} | {Activity 1} | {Owner} | {Status} |
| {HH:MM} | {Activity 2} | {Owner} | {Status} |
| {HH:MM} | {Activity 3} | {Owner} | {Status} |
| {HH:MM} | {Activity 4} | {Owner} | {Status} |
| {HH:MM} | {Activity 5} | {Owner} | {Status} |

###### Launch Week

| Day | Focus | Key Activities | Success Metric |
|-----|-------|----------------|----------------|
| Day 1 | {Theme} | {Activities} | {Metric} |
| Day 2 | {Theme} | {Activities} | {Metric} |
| Day 3 | {Theme} | {Activities} | {Metric} |
| Day 4 | {Theme} | {Activities} | {Metric} |
| Day 5 | {Theme} | {Activities} | {Metric} |

##### Fase 3 - Post-Launch ({Timeframe})

**Obiettivo:** {Phase objective}

###### Week 1 Post-Launch

| Activity | Owner | Status | Due Date |
|----------|-------|--------|----------|
| Monitor metrics | {Owner} | {Status} | {Date} |
| Collect feedback | {Owner} | {Status} | {Date} |
| Address critical issues | {Owner} | {Status} | {Date} |
| Send status update | {Owner} | {Status} | {Date} |

###### Week 2-4 Post-Launch

| Activity | Owner | Status | Due Date |
|----------|-------|--------|----------|
| Analyze adoption metrics | {Owner} | {Status} | {Date} |
| Conduct user interviews | {Owner} | {Status} | {Date} |
| Prepare post-launch report | {Owner} | {Status} | {Date} |
| Plan follow-up releases | {Owner} | {Status} | {Date} |

---

#### Comunicazione

##### Internal Communication

| Audience | Channel | Frequency | Owner |
|----------|---------|-----------|-------|
| {Audience 1} | {Channel} | {Frequency} | {Owner} |
| {Audience 2} | {Channel} | {Frequency} | {Owner} |
| {Audience 3} | {Channel} | {Frequency} | {Owner} |

##### External Communication

| Audience | Channel | Message | Timing | Owner |
|----------|---------|---------|--------|-------|
| {Audience 1} | {Channel} | {Key message} | {Timing} | {Owner} |
| {Audience 2} | {Channel} | {Key message} | {Timing} | {Owner} |
| {Audience 3} | {Channel} | {Key message} | {Timing} | {Owner} |

##### Communication Timeline

| Date | Milestone | Communication | Channel | Audience |
|------|-----------|---------------|---------|----------|
| {Date} | {Milestone} | {Message} | {Channel} | {Audience} |
| {Date} | {Milestone} | {Message} | {Channel} | {Audience} |
| {Date} | {Milestone} | {Message} | {Channel} | {Audience} |

---

#### Metriche di Lancio

##### Launch Day Metrics

| Metric | Target | Actual | Status |
|--------|--------|--------|--------|
| {Metric 1} | {Target} | {Actual} | {✅/❌} |
| {Metric 2} | {Target} | {Actual} | {Status} |
| {Metric 3} | {Target} | {Actual} | {Status} |
| {Metric 4} | {Target} | {Actual} | {Status} |

##### Week 1 Metrics

| Metric | Target | Actual | Variance | Trend |
|--------|--------|--------|----------|-------|
| {Metric 1} | {Target} | {Actual} | {Variance} | {📈/📉/➡️} |
| {Metric 2} | {Target} | {Actual} | {Variance} | {Trend} |
| {Metric 3} | {Target} | {Actual} | {Variance} | {Trend} |
| {Metric 4} | {Target} | {Actual} | {Variance} | {Trend} |

##### Month 1 Metrics

| Metric | Target | Actual | Variance | Status |
|--------|--------|--------|----------|--------|
| {Metric 1} | {Target} | {Actual} | {Variance} | {On Track\|At Risk\|Off Track} |
| {Metric 2} | {Target} | {Actual} | {Variance} | {Status} |
| {Metric 3} | {Target} | {Actual} | {Variance} | {Status} |
| {Metric 4} | {Target} | {Actual} | {Variance} | {Status} |

---

#### Rischi

##### Technical Risks

| Risk | Probability | Impact | Mitigation | Owner |
|------|-------------|--------|------------|-------|
| {Risk 1} | {High/Medium/Low} | {High/Medium/Low} | {Mitigation} | {Owner} |
| {Risk 2} | {Probability} | {Impact} | {Mitigation} | {Owner} |
| {Risk 3} | {Probability} | {Impact} | {Mitigation} | {Owner} |

##### Business Risks

| Risk | Probability | Impact | Mitigation | Owner |
|------|-------------|--------|------------|-------|
| {Risk 1} | {Probability} | {Impact} | {Mitigation} | {Owner} |
| {Risk 2} | {Probability} | {Impact} | {Mitigation} | {Owner} |
| {Risk 3} | {Probability} | {Impact} | {Mitigation} | {Owner} |

##### Rollback Plan

**Trigger Conditions:**
- {Condition 1}
- {Condition 2}
- {Condition 3}

**Rollback Steps:**
1. {Step 1}
2. {Step 2}
3. {Step 3}
4. {Step 4}
5. {Step 5}

**Rollback Owner:** {Name}
**Communication Plan:** {How to communicate rollback}

---

#### Risorse

##### Team

| Role | Name | Responsibilities | Availability |
|------|------|------------------|--------------|
| {Role 1} | {Name} | {Responsibilities} | {Availability} |
| {Role 2} | {Name} | {Responsibilities} | {Availability} |
| {Role 3} | {Name} | {Responsibilities} | {Availability} |
| {Role 4} | {Name} | {Responsibilities} | {Availability} |

##### Budget

| Category | Allocated | Spent | Remaining |
|----------|-----------|-------|-----------|
| {Category 1} | {Amount} | {Amount} | {Amount} |
| {Category 2} | {Amount} | {Amount} | {Amount} |
| {Category 3} | {Amount} | {Amount} | {Amount} |

##### Tools & Systems

| Tool | Purpose | Owner | Status |
|------|---------|-------|--------|
| {Tool 1} | {Purpose} | {Owner} | {Ready\|In Progress\|Not Started} |
| {Tool 2} | {Purpose} | {Owner} | {Status} |
| {Tool 3} | {Purpose} | {Owner} | {Status} |

---

#### Collegamenti

##### Documenti Correlati

| Documento | Link | Stato |
|-----------|------|-------|
| PRD | {Link} | {Status} |
| Product Roadmap | {Link} | {Status} |
| Product Strategy | {Link} | {Status} |
| User Research | {Link} | {Status} |
| Sprint Planning | {Link} | {Status} |

##### Support Materials

- {Material 1} - {Link}
- {Material 2} - {Link}
- {Material 3} - {Link}

---

#### Post-Launch Review

##### Review Meeting

**Date:** {YYYY-MM-DD}
**Attendees:** {List of attendees}

##### Agenda

1. Launch goals vs. actuals
2. What went well
3. What didn't go well
4. Lessons learned
5. Action items for next launch

##### Lessons Learned

| Category | What Went Well | What to Improve | Action Item |
|----------|----------------|-----------------|-------------|
| {Category 1} | {Positive} | {Improvement} | {Action} |
| {Category 2} | {Positive} | {Improvement} | {Action} |
| {Category 3} | {Positive} | {Improvement} | {Action} |

---

#### Revision History

| Version | Date | Author | Changes | Review Status |
|---------|------|--------|---------|---------------|
| 1.0 | {YYYY-MM-DD} | {Name} | Initial launch plan | {Draft\|Reviewed\|Approved} |
| {1.1} | {YYYY-MM-DD} | {Name} | {Changes} | {Status} |

---

#### Approvazioni

| Ruolo | Nome | Data | Firma |
|-------|------|------|-------|
| Launch Manager | {Name} | {Date} | |
| Product Owner | {Name} | {Date} | |
| Engineering Lead | {Name} | {Date} | |
| Marketing Lead | {Name} | {Date} | |

---

*Template basato su Notion Product Launch Plan Templates - 177+ templates available*
*Ultimo aggiornamento: {YYYY-MM-DD}*


<a id="product-strategy-template-bd793bb1b9"></a>

## Product Strategy Document Template

Fonte `templates/product-strategy-template.md`

> **Template Standardizzato** - Basato su [Notion Product Strategy Templates](https://www.notion.com/templates/category/product-strategy)
> 
> **Prodotto:** {Module/Theme Name}
> **Tipo:** {Module|Theme}
> **Data Creazione:** {YYYY-MM-DD}
> **Ultimo Aggiornamento:** {YYYY-MM-DD}
> **Stato:** {Draft|In Review|Active|Archived}
> **Owner:** {Product Strategy Team}

---

title: "product strategy template"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "product strategy template"
issues: []
discussions: []
#### Missione

Portare **{Module/Theme Name}** a uno stato in cui il progetto ottiene un vantaggio netto e misurabile su questa area: {clear statement of product domain and purpose}.

##### Vision Statement

{Compelling vision statement that describes the future state the product aims to create}

##### Mission Statement

{Clear mission statement that defines what the product will do to achieve the vision}

---

#### Problema da Risolvere

##### Core Problem

{Clear articulation of the primary problem the product solves}

##### Problem Context

- {Problem aspect 1} - {Description and impact}
- {Problem aspect 2} - {Description and impact}
- {Problem aspect 3} - {Description and impact}
- {Problem aspect 4} - {Description and impact}
- {Problem aspect 5} - {Description and impact}

##### Current State Challenges

- {Challenge 1}: {Description of current limitation or pain point}
- {Challenge 2}: {Description of current limitation or pain point}
- {Challenge 3}: {Description of current limitation or pain point}

##### Impact of Not Solving

| Stakeholder | Impact | Severity |
|-------------|--------|----------|
| {Stakeholder 1} | {Impact description} | {High/Medium/Low} |
| {Stakeholder 2} | {Impact description} | {High/Medium/Low} |
| {Stakeholder 3} | {Impact description} | {High/Medium/Low} |

---

#### Analisi di Mercato

##### Market Landscape

{Description of the market landscape and competitive environment}

##### Target Market Size

| Segment | Size | Growth Rate | Our Target |
|---------|------|-------------|------------|
| {Segment 1} | {Size} | {Growth %} | {Target %} |
| {Segment 2} | {Size} | {Growth %} | {Target %} |
| {Segment 3} | {Size} | {Growth %} | {Target %} |

##### Competitive Analysis

| Competitor | Strength | Weakness | Our Differentiator |
|------------|----------|----------|-------------------|
| {Competitor 1} | {Strength} | {Weakness} | {Our advantage} |
| {Competitor 2} | {Strength} | {Weakness} | {Our advantage} |
| {Competitor 3} | {Strength} | {Weakness} | {Our advantage} |
| {Competitor 4} | {Strength} | {Weakness} | {Our advantage} |

##### Market Trends

| Trend | Impact | Timeline | Our Response |
|-------|--------|----------|--------------|
| {Trend 1} | {High/Medium/Low} | {Timeframe} | {Strategy} |
| {Trend 2} | {High/Medium/Low} | {Timeframe} | {Strategy} |
| {Trend 3} | {High/Medium/Low} | {Timeframe} | {Strategy} |

---

#### Principi Strategici

##### Core Principles

- **{Principle 1}:** {Description and rationale}
- **{Principle 2}:** {Description and rationale}
- **{Principle 3}:** {Description and rationale}
- **{Principle 4}:** {Description and rationale}
- **{Principle 5}:** {Description and rationale}

##### Decision-Making Framework

When making product decisions, prioritize based on:

1. **{Criterion 1}** - {Description}
2. **{Criterion 2}** - {Description}
3. **{Criterion 3}** - {Description}
4. **{Criterion 4}** - {Description}
5. **{Criterion 5}** - {Description}

##### Guiding Policies

| Policy | Description | Application |
|--------|-------------|-------------|
| {Policy 1} | {Description} | {When to apply} |
| {Policy 2} | {Description} | {When to apply} |
| {Policy 3} | {Description} | {When to apply} |

---

#### Scelte Strategiche

##### Strategic Bets

| Bet | Investment | Expected Return | Risk | Timeline |
|-----|------------|-----------------|------|----------|
| {Strategic Bet 1} | {Investment level} | {Expected outcome} | {Risk level} | {Timeframe} |
| {Strategic Bet 2} | {Investment level} | {Expected outcome} | {Risk level} | {Timeframe} |
| {Strategic Bet 3} | {Investment level} | {Expected outcome} | {Risk level} | {Timeframe} |

##### Priority Focus Areas

1. **{Focus Area 1}**
   - Why: {Rationale}
   - What: {Specific focus}
   - How: {Approach}

2. **{Focus Area 2}**
   - Why: {Rationale}
   - What: {Specific focus}
   - How: {Approach}

3. **{Focus Area 3}**
   - Why: {Rationale}
   - What: {Specific focus}
   - How: {Approach}

##### Resource Allocation

| Area | Allocation | Rationale |
|------|------------|-----------|
| {Area 1} | {XX}% | {Reason} |
| {Area 2} | {XX}% | {Reason} |
| {Area 3} | {XX}% | {Reason} |
| {Area 4} | {XX}% | {Reason} |

---

#### Cosa Non Fare

##### Strategic Boundaries

- ❌ **{Boundary 1}** - {Rationale for exclusion}
- ❌ **{Boundary 2}** - {Rationale for exclusion}
- ❌ **{Boundary 3}** - {Rationale for exclusion}
- ❌ **{Boundary 4}** - {Rationale for exclusion}
- ❌ **{Boundary 5}** - {Rationale for exclusion}

##### Out of Scope

| Item | Reason for Exclusion | Review Date |
|------|---------------------|-------------|
| {Item 1} | {Reason} | {Date} |
| {Item 2} | {Reason} | {Date} |
| {Item 3} | {Reason} | {Date} |

##### Anti-Patterns

- {Anti-pattern 1}: {Description and why to avoid}
- {Anti-pattern 2}: {Description and why to avoid}
- {Anti-pattern 3}: {Description and why to avoid}

---

#### Obiettivi Strategici

##### Long-term Goals (3-5 years)

| ID | Goal | Success Metric | Target |
|----|------|----------------|--------|
| LG1 | {Long-term goal 1} | {Metric} | {Target value} |
| LG2 | {Long-term goal 2} | {Metric} | {Target value} |
| LG3 | {Long-term goal 3} | {Metric} | {Target value} |

##### Medium-term Goals (1-2 years)

| ID | Goal | Success Metric | Target Date |
|----|------|----------------|-------------|
| MG1 | {Medium-term goal 1} | {Metric} | {QX YYYY} |
| MG2 | {Medium-term goal 2} | {Metric} | {QX YYYY} |
| MG3 | {Medium-term goal 3} | {Metric} | {QX YYYY} |

##### Short-term Goals (0-12 months)

| ID | Goal | Success Metric | Target Date | Status |
|----|------|----------------|-------------|--------|
| SG1 | {Short-term goal 1} | {Metric} | {QX YYYY} | {Status} |
| SG2 | {Short-term goal 2} | {Metric} | {QX YYYY} | {Status} |
| SG3 | {Short-term goal 3} | {Metric} | {QX YYYY} | {Status} |
| SG4 | {Short-term goal 4} | {Metric} | {QX YYYY} | {Status} |
| SG5 | {Short-term goal 5} | {Metric} | {QX YYYY} | {Status} |

---

#### Metriche Strategiche

##### North Star Metric

**{North Star Metric Name}:** {Definition and why it matters}

| Current | Q{X} Target | Q{Y} Target | Long-term Target |
|---------|-------------|-------------|------------------|
| {Value} | {Target} | {Target} | {Target} |

##### Key Performance Indicators (KPIs)

| Category | Metric | Current | Target | Trend |
|----------|--------|---------|--------|-------|
| {Category 1} | {Metric 1} | {Value} | {Target} | {📈/📉/➡️} |
| {Category 1} | {Metric 2} | {Value} | {Target} | {📈/📉/➡️} |
| {Category 2} | {Metric 3} | {Value} | {Target} | {📈/📉/➡️} |
| {Category 2} | {Metric 4} | {Value} | {Target} | {📈/📉/➡️} |
| {Category 3} | {Metric 5} | {Value} | {Target} | {📈/📉/➡️} |

##### Success Criteria

| Area | Target | Measurement Method |
|------|--------|-------------------|
| {Area 1} | {Target value} | {How to measure} |
| {Area 2} | {Target value} | {How to measure} |
| {Area 3} | {Target value} | {How to measure} |
| {Area 4} | {Target value} | {How to measure} |

---

#### Roadmap Strategico

##### Phase 1: {Phase Name} ({Timeframe})

**Theme:** {Phase theme}

**Key Initiatives:**
- {Initiative 1} - {Expected outcome}
- {Initiative 2} - {Expected outcome}
- {Initiative 3} - {Expected outcome}

**Milestones:**
- {Milestone 1} - {Date}
- {Milestone 2} - {Date}
- {Milestone 3} - {Date}

##### Phase 2: {Phase Name} ({Timeframe})

**Theme:** {Phase theme}

**Key Initiatives:**
- {Initiative 1} - {Expected outcome}
- {Initiative 2} - {Expected outcome}
- {Initiative 3} - {Expected outcome}

**Milestones:**
- {Milestone 1} - {Date}
- {Milestone 2} - {Date}
- {Milestone 3} - {Date}

##### Phase 3: {Phase Name} ({Timeframe})

**Theme:** {Phase theme}

**Key Initiatives:**
- {Initiative 1} - {Expected outcome}
- {Initiative 2} - {Expected outcome}
- {Initiative 3} - {Expected outcome}

**Milestones:**
- {Milestone 1} - {Date}
- {Milestone 2} - {Date}
- {Milestone 3} - {Date} |

---

#### Rischi e Mitigazione

##### Strategic Risks

| Risk | Probability | Impact | Mitigation Strategy | Owner |
|------|-------------|--------|---------------------|-------|
| {Risk 1} | {High/Medium/Low} | {High/Medium/Low} | {Mitigation approach} | {Owner} |
| {Risk 2} | {High/Medium/Low} | {High/Medium/Low} | {Mitigation approach} | {Owner} |
| {Risk 3} | {High/Medium/Low} | {High/Medium/Low} | {Mitigation approach} | {Owner} |
| {Risk 4} | {High/Medium/Low} | {High/Medium/Low} | {Mitigation approach} | {Owner} |

##### Assumptions

| Assumption | Validation Method | Status |
|------------|-------------------|--------|
| {Assumption 1} | {How to validate} | {Validated/Unvalidated} |
| {Assumption 2} | {How to validate} | {Status} |
| {Assumption 3} | {How to validate} | {Status} |

---

#### Collegamenti

##### Documenti Correlati

| Documento | Link | Stato |
|-----------|------|-------|
| PRD | {Link} | {Status} |
| Product Roadmap | {Link} | {Status} |
| User Research | {Link} | {Status} |
| Sprint Planning | {Link} | {Status} |
| Product Launch Plan | {Link} | {Status} |

##### Documenti Interni

- [Product Documentation Index](../reference/raccolta-funzionalita-parte-a.md#product-docs-index-c920ee09e7)
- [Project Structure](../reference/raccolta-funzionalita-parte-a.md#structure-e6e4263f7f)
- [Coding Standards](../reference/raccolta-funzionalita-parte-a.md#coding-standards-51c5b5dd91)

---

#### Revision History

| Version | Date | Author | Changes | Review Status |
|---------|------|--------|---------|---------------|
| 1.0 | {YYYY-MM-DD} | {Name} | Initial strategy | {Draft\|Reviewed\|Approved} |
| {1.1} | {YYYY-MM-DD} | {Name} | {Changes} | {Status} |

---

#### Approvazioni

| Ruolo | Nome | Data | Firma |
|-------|------|------|-------|
| Product Owner | {Name} | {Date} | |
| Strategy Lead | {Name} | {Date} | |
| Executive Sponsor | {Name} | {Date} | |

---

*Template basato su Notion Product Strategy Templates - 118+ templates available*
*Ultimo aggiornamento: {YYYY-MM-DD}*


<a id="readme-48d043ba78"></a>

## Product Documentation Templates

Fonte `templates/README.md`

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
#### Template Disponibili

| Template | File | Categoria Notion | Templates Available |
|----------|------|------------------|---------------------|
| 🗺️ Product Roadmap | [product-roadmap-template.md](mappe-e-geocodifica.md#product-roadmap-template-be253737e0) | Roadmap Planning | 204+ |
| 📋 PRD | [prd-template.md](#prd-template-9038cdb052) | Requirements | 108+ |
| 📊 Product Strategy | [product-strategy-template.md](#product-strategy-template-bd793bb1b9) | Strategy | 118+ |
| 🚀 Product Launch Plan | [product-launch-plan-template.md](#product-launch-plan-template-f18a1dd8a0) | Launch | 177+ |
| 👥 User Research | [user-research-template.md](#user-research-template-8b5ca7e583) | Research | 457+ |
| 📅 Sprint Planning | [sprint-planning-template.md](#sprint-planning-template-f4bdfa7ac9) | Agile | 61+ |

---

#### Come Usare i Template

##### 1. Scegliere il Template Appropriato

Seleziona il template in base al tipo di documento che devi creare:

- **Roadmap:** Per pianificazione temporale e milestone
- **PRD:** Per requisiti dettagliati di prodotto
- **Strategy:** Per visione strategica e obiettivi
- **Launch Plan:** Per coordinamento rilasci
- **User Research:** Per ricerca utente e validazione
- **Sprint Planning:** Per pianificazione sprint agile

##### 2. Copiare il Template

```bash
# Esempio: creare PRD per nuovo modulo
cp docs/templates/prd-template.md laravel/Modules/NuovoModulo/docs/prd.md
```

##### 3. Personalizzare

Sostituisci tutti i placeholder `{...}` con informazioni specifiche:

- `{Module/Theme Name}` → Nome del modulo/tema
- `{YYYY-MM-DD}` → Date effettive
- `{Name}` → Nomi reali
- `{XX}%` → Percentuali reali
- ecc.

##### 4. Collegare i Documenti

Assicurati che tutti i documenti product siano collegati tra loro:

```markdown
## Collegamenti

- [PRD](prd.md)
- [Product Roadmap](../product-roadmap.md)
- [Product Strategy](../product-strategy.md)
- [User Research](../user-research.md)
- [Sprint Planning](sprint-planning-meeting.md)
- [Product Launch Plan](../product-launch-plan.md)
```

---

#### Struttura Documenti Product

Ogni modulo/tema dovrebbe avere 6 documenti product:

```
laravel/Modules/{ModuleName}/docs/
├── prd.md                      # Product Requirements Document
├── product-roadmap.md          # Roadmap di sviluppo
├── product-strategy.md         # Strategia di prodotto
├── product-launch-plan.md      # Piano di lancio
├── user-research.md            # Ricerca utente
└── sprint-planning-meeting.md  # Pianificazione sprint
```

---

#### Best Practices

##### Principi Generali

- **Living Documents:** I documenti product sono viventi, aggiornali regolarmente
- **Linked:** Tutti i documenti devono essere collegati tra loro
- **Versioned:** Usa versioning chiaro (v1.0, v1.1, ecc.)
- **Reviewed:** Ogni documento deve avere approvazioni
- **Accessible:** Documenti in inglese o italiano coerente

##### Aggiornamenti

| Documento | Frequenza | Owner |
|-----------|-----------|-------|
| Roadmap | Mensile | Product Owner |
| PRD | Per Release | Product Manager |
| Strategy | Trimestrale | Strategy Team |
| Launch Plan | Per Lancio | Launch Manager |
| User Research | Continuo | UX Research |
| Sprint Planning | Per Sprint | Scrum Master |

##### Quality Gates

Prima di pubblicare/aggiornare:

1. ✅ Accuracy Check - Verifica allineamento con codice
2. ✅ Completeness Review - Tutte le sezioni compilate
3. ✅ Link Validation - Tutti i collegamenti funzionano
4. ✅ Version Control - Versione e data aggiornate
5. ✅ Stakeholder Review - Approvazione owner

---

#### Esempi Reali

##### Template → Esempio Reale

| Template | Esempio Reale |
|----------|---------------|
| [prd-template.md](#prd-template-9038cdb052) | [Xot PRD](../../Modules/Xot/docs/prd.md) |
| [product-roadmap-template.md](mappe-e-geocodifica.md#product-roadmap-template-be253737e0) | [Zero Roadmap](../reference/raccolta-storie-e-requisiti.md#product-roadmap-9f2205f37a) |
| [product-strategy-template.md](#product-strategy-template-bd793bb1b9) | [Xot Strategy](../reference/raccolta-funzionalita-parte-a.md#product-strategy-cf7b020e8f) |
| [product-launch-plan-template.md](#product-launch-plan-template-f18a1dd8a0) | [One Launch](../reference/raccolta-funzionalita-parte-a.md#product-launch-plan-bcc5aa03ad) |
| [user-research-template.md](#user-research-template-8b5ca7e583) | [Xot Research](../reference/raccolta-funzionalita-parte-a.md#user-research-5e269cacf7) |
| [sprint-planning-template.md](#sprint-planning-template-f4bdfa7ac9) | [Xot Sprint](../../Modules/Xot/docs/sprint-planning-meeting.md) |

---

#### Riferimenti

##### Interni

- [Product Documentation Index](../reference/raccolta-funzionalita-parte-a.md#product-docs-index-c920ee09e7)
- [Project Structure](../reference/raccolta-funzionalita-parte-a.md#structure-e6e4263f7f)
- [Coding Standards](../reference/raccolta-funzionalita-parte-a.md#coding-standards-51c5b5dd91)

##### Esterni

- [Notion Product Templates](https://www.notion.com/templates/category/product)
- [Notion PRD Templates](https://www.notion.com/templates/category/prd)
- [Notion Roadmap Templates](https://www.notion.com/templates/category/product-roadmap)
- [Notion Strategy Templates](https://www.notion.com/templates/category/product-strategy)
- [Notion Launch Templates](https://www.notion.com/templates/category/product-launch-plan)
- [Notion Research Templates](https://www.notion.com/templates/category/user-research)
- [Notion Sprint Templates](https://www.notion.com/templates/category/sprint-planning)

---

#### Stato Implementazione

##### Completati (3/44)

| Modulo/Tema | PRD | Roadmap | Strategy | Launch | Research | Sprint | Status |
|-------------|-----|---------|----------|--------|----------|--------|--------|
| **Xot** | ✅ | ✅ | ✅ | ✅ | ✅ | ✅ | Complete |
| **Theme Zero** | ✅ | ✅ | ✅ | ✅ | ✅ | ✅ | Complete |
| **Theme One** | ✅ | ✅ | ✅ | ✅ | ✅ | ✅ | Complete |

##### Da Fare (41/44)

Tutti gli altri moduli devono ancora essere documentati. Vedi [Product Documentation Index](../reference/raccolta-funzionalita-parte-a.md#product-docs-index-c920ee09e7) per la lista completa.

---

#### Contatti

Per domande su questi template:

- **Template Owner:** Product Development Team
- **Update Process:** Submit PR con modifiche
- **Review Cycle:** Mensile

---

*Ultimo aggiornamento: 2026-03-13*


<a id="sprint-planning-template-f4bdfa7ac9"></a>

## Sprint Planning Meeting Template

Fonte `templates/sprint-planning-template.md`

> **Template Standardizzato** - Basato su [Notion Sprint Planning Templates](https://www.notion.com/templates/category/sprint-planning)
> 
> **Sprint:** {Sprint Number}
> **Prodotto:** {Module/Theme Name}
> **Sprint Duration:** {X} weeks
> **Start Date:** {YYYY-MM-DD}
> **End Date:** {YYYY-MM-DD}
> **Scrum Master:** {Name}
> **Product Owner:** {Name}

---

title: "sprint planning template"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "sprint planning template"
issues: []
discussions: []
#### Obiettivo Sprint

##### Sprint Goal

{Clear, concise statement of what the team aims to achieve in this sprint}

##### Sprint Theme

{Optional: Theme or focus area for this sprint}

##### Success Criteria

- ✅ {Success criterion 1}
- ✅ {Success criterion 2}
- ✅ {Success criterion 3}
- ✅ {Success criterion 4}
- ✅ {Success criterion 5}

##### Confidence Level

| Team Member | Confidence (1-5) | Notes |
|-------------|------------------|-------|
| {Name 1} | {1-5} | {Notes} |
| {Name 2} | {Rating} | {Notes} |
| {Name 3} | {Rating} | {Notes} |
| {Name 4} | {Rating} | {Notes} |
| {Name 5} | {Rating} | {Notes} |

---

#### Input Richiesti

##### Documenti di Riferimento

| Documento | Link | Stato | Last Updated |
|-----------|------|-------|--------------|
| PRD | {Link} | {Status} | {Date} |
| Product Roadmap | {Link} | {Status} | {Date} |
| Product Strategy | {Link} | {Status} | {Date} |
| User Research | {Link} | {Status} | {Date} |
| Previous Sprint Review | {Link} | {Status} | {Date} |

##### Backlog Items

| Priority | Item | Story Points | Status |
|----------|------|--------------|--------|
| P0 | {Item 1} | {Points} | {Ready\|Needs Refinement} |
| P0 | {Item 2} | {Points} | {Status} |
| P1 | {Item 3} | {Points} | {Status} |
| P1 | {Item 4} | {Points} | {Status} |
| P2 | {Item 5} | {Points} | {Status} |

##### Capacity Planning

| Team Member | Availability (%) | Days Available | Notes |
|-------------|------------------|----------------|-------|
| {Name 1} | {XX}% | {Days} | {PTO, holidays, etc.} |
| {Name 2} | {XX}% | {Days} | {Notes} |
| {Name 3} | {XX}% | {Days} | {Notes} |
| {Name 4} | {XX}% | {Days} | {Notes} |
| {Name 5} | {XX}% | {Days} | {Notes} |

**Total Team Capacity:** {XX} story points

---

#### Proposta Agenda

##### Sprint Planning Meeting

**Date:** {YYYY-MM-DD}
**Time:** {HH:MM - HH:MM}
**Location:** {Meeting Room/Video Link}
**Facilitator:** {Name}
**Note Taker:** {Name}

##### Agenda Items

| Time | Activity | Owner | Output |
|------|----------|-------|--------|
| {HH:MM} | Sprint Goal Review | Product Owner | Agreed sprint goal |
| {HH:MM} | Backlog Walkthrough | Product Owner | Prioritized backlog |
| {HH:MM} | Capacity Review | Scrum Master | Team capacity |
| {HH:MM} | Story Estimation | Team | Estimated stories |
| {HH:MM} | Task Breakdown | Team | Task assignments |
| {HH:MM} | Commitment | Team | Sprint backlog |
| {HH:MM} | Q&A | All | Clarifications |

##### Pre-Meeting Preparation

- [ ] Product Owner: Prioritize backlog
- [ ] Team: Review backlog items
- [ ] Scrum Master: Prepare capacity planning
- [ ] All: Review previous sprint retrospective actions

---

#### Candidate Stories

##### Sprint Backlog

| Story ID | Story | Story Points | Priority | Assignee | Status |
|----------|-------|--------------|----------|----------|--------|
| {ID 1} | {User story} | {Points} | P0 | {Name} | {To Do} |
| {ID 2} | {User story} | {Points} | P0 | {Name} | {To Do} |
| {ID 3} | {User story} | {Points} | P1 | {Name} | {To Do} |
| {ID 4} | {User story} | {Points} | P1 | {Name} | {To Do} |
| {ID 5} | {User story} | {Points} | P2 | {Name} | {To Do} |

##### Story Details

###### Story {ID 1}: {Title}

**User Story:**
> As a {user type}, I want to {action}, so that {benefit}

**Acceptance Criteria:**
- [ ] {Criterion 1}
- [ ] {Criterion 2}
- [ ] {Criterion 3}
- [ ] {Criterion 4}
- [ ] {Criterion 5}

**Tasks:**
- [ ] {Task 1} - {Estimate}h - {Assignee}
- [ ] {Task 2} - {Estimate}h - {Assignee}
- [ ] {Task 3} - {Estimate}h - {Assignee}
- [ ] {Task 4} - {Estimate}h - {Assignee}

**Definition of Done:**
- {DoD criterion 1}
- {DoD criterion 2}
- {DoD criterion 3}

###### Story {ID 2}: {Title}

**User Story:**
> As a {user type}, I want to {action}, so that {benefit}

**Acceptance Criteria:**
- [ ] {Criterion 1}
- [ ] {Criterion 2}
- [ ] {Criterion 3}

**Tasks:**
- [ ] {Task 1} - {Estimate}h - {Assignee}
- [ ] {Task 2} - {Estimate}h - {Assignee}
- [ ] {Task 3} - {Estimate}h - {Assignee}

**Definition of Done:**
- {DoD criterion 1}
- {DoD criterion 2}
- {DoD criterion 3}

##### Technical Debt Items

| Item | Description | Priority | Effort | Sprint |
|------|-------------|----------|--------|--------|
| {Debt 1} | {Description} | P1 | {Hours} | {Sprint #} |
| {Debt 2} | {Description} | P2 | {Hours} | {Sprint #} |
| {Debt 3} | {Description} | P2 | {Hours} | {Sprint #} |

##### Bug Fixes

| Bug ID | Description | Severity | Effort | Assignee |
|--------|-------------|----------|--------|----------|
| {Bug 1} | {Description} | {Critical/High/Medium/Low} | {Hours} | {Name} |
| {Bug 2} | {Description} | {Severity} | {Effort} | {Assignee} |
| {Bug 3} | {Description} | {Severity} | {Effort} | {Assignee} |

---

#### Definizione di Done

##### Team DoD

- [ ] Code reviewed and approved
- [ ] All tests passing (unit, integration, e2e)
- [ ] Test coverage meets threshold ({XX}%)
- [ ] Documentation updated
- [ ] Code merged to main branch
- [ ] Deployed to staging environment
- [ ] Product Owner acceptance

##### Quality Gates

| Gate | Criteria | Tool | Threshold |
|------|----------|------|-----------|
| Code Quality | PHPStan Level | PHPStan | Level {X} |
| Code Style | PSR-12 | PHP CS Fixer | 100% |
| Test Coverage | Coverage % | PHPUnit/Pest | > {XX}% |
| Security | Security issues | {Tool} | 0 critical |
| Performance | Performance score | {Tool} | > {XX} |

##### Documentation Requirements

- [ ] Code comments for complex logic
- [ ] API documentation updated
- [ ] User documentation updated (if applicable)
- [ ] Changelog updated
- [ ] README updated (if applicable)

---

#### Retro da Pianificare

##### Previous Sprint Retrospective

**Sprint:** {Sprint Number}
**Date:** {YYYY-MM-DD}

##### What Went Well

| Item | Category | Action | Owner | Status |
|------|----------|--------|-------|--------|
| {Positive 1} | {Category} | {Continue doing} | {Owner} | {Done} |
| {Positive 2} | {Category} | {Continue} | {Owner} | {Status} |
| {Positive 3} | {Category} | {Continue} | {Owner} | {Status} |

##### What Didn't Go Well

| Item | Category | Action | Owner | Status |
|------|----------|--------|-------|--------|
| {Issue 1} | {Category} | {Improvement} | {Owner} | {In Progress} |
| {Issue 2} | {Category} | {Improvement} | {Owner} | {Status} |
| {Issue 3} | {Category} | {Improvement} | {Owner} | {Status} |

##### Action Items from Previous Sprint

| Action | Owner | Due Date | Status | Notes |
|--------|-------|----------|--------|-------|
| {Action 1} | {Owner} | {Date} | {Done\|In Progress\|Blocked} | {Notes} |
| {Action 2} | {Owner} | {Date} | {Status} | {Notes} |
| {Action 3} | {Owner} | {Date} | {Status} | {Notes} |

##### Improvements for This Sprint

| Improvement | Description | Owner | Success Metric |
|-------------|-------------|-------|----------------|
| {Improvement 1} | {Description} | {Owner} | {Metric} |
| {Improvement 2} | {Description} | {Owner} | {Metric} |
| {Improvement 3} | {Description} | {Owner} | {Metric} |

---

#### Rischi e Dipendenze

##### Risks

| Risk | Probability | Impact | Mitigation | Owner |
|------|-------------|--------|------------|-------|
| {Risk 1} | {High/Medium/Low} | {High/Medium/Low} | {Mitigation} | {Owner} |
| {Risk 2} | {Probability} | {Impact} | {Mitigation} | {Owner} |
| {Risk 3} | {Probability} | {Impact} | {Mitigation} | {Owner} |

##### Dependencies

| Dependency | Type | Owner | Due Date | Status |
|------------|------|-------|----------|--------|
| {Dependency 1} | {Internal/External} | {Owner} | {Date} | {On Track\|At Risk\|Blocked} |
| {Dependency 2} | {Type} | {Owner} | {Date} | {Status} |
| {Dependency 3} | {Type} | {Owner} | {Date} | {Status} |

##### Blockers

| Blocker | Impact | Resolution Plan | Owner | ETA |
|---------|--------|-----------------|-------|-----|
| {Blocker 1} | {Impact} | {Plan} | {Owner} | {Date} |
| {Blocker 2} | {Impact} | {Plan} | {Owner} | {ETA} |

---

#### Sprint Metrics

##### Velocity Tracking

| Sprint | Committed Points | Completed Points | Velocity |
|--------|------------------|------------------|----------|
| Sprint {N-3} | {Points} | {Points} | {Velocity} |
| Sprint {N-2} | {Points} | {Points} | {Velocity} |
| Sprint {N-1} | {Points} | {Points} | {Velocity} |
| **Sprint {N}** | **{Points}** | **{TBD}** | **{TBD}** |

##### Burndown Chart

| Day | Planned | Actual | Ideal |
|-----|---------|--------|-------|
| Day 1 | {Points} | {Points} | {Points} |
| Day 2 | {Points} | {Points} | {Points} |
| Day 3 | {Points} | {Points} | {Points} |
| Day 4 | {Points} | {Points} | {Points} |
| Day 5 | {Points} | {Points} | {Points} |

##### Sprint Health

| Metric | Target | Current | Status |
|--------|--------|---------|--------|
| Scope Change | < 10% | {XX}% | {✅/❌} |
| Blocker Resolution | < 2 days | {X} days | {Status} |
| Team Morale | > 4/5 | {Rating} | {Status} |
| Quality Gate Pass | 100% | {XX}% | {Status} |

---

#### Daily Standup Schedule

##### Standup Times

| Day | Time | Location | Facilitator |
|-----|------|----------|-------------|
| Day 1 | {HH:MM} | {Location} | {Name} |
| Day 2 | {HH:MM} | {Location} | {Name} |
| Day 3 | {HH:MM} | {Location} | {Name} |
| Day 4 | {HH:MM} | {Location} | {Name} |
| Day 5 | {HH:MM} | {Location} | {Name} |

##### Standup Format

Each team member answers:
1. What did I do yesterday?
2. What will I do today?
3. Any blockers?

---

#### Collegamenti

##### Documenti Correlati

| Documento | Link | Stato |
|-----------|------|-------|
| PRD | {Link} | {Status} |
| Product Roadmap | {Link} | {Status} |
| Product Strategy | {Link} | {Status} |
| User Research | {Link} | {Status} |
| Product Launch Plan | {Link} | {Status} |

##### Sprint Artifacts

- [Sprint Board](../../templates/%7BLink%7D)
- [Burndown Chart](../../templates/%7BLink%7D)
- [Sprint Review Notes](../../templates/%7BLink%7D)

---

#### Sprint Review

**Date:** {YYYY-MM-DD}
**Time:** {HH:MM}
**Location:** {Location}

##### Demo Agenda

| Story | Demo Owner | Duration |
|-------|------------|----------|
| {Story 1} | {Name} | {X} min |
| {Story 2} | {Name} | {X} min |
| {Story 3} | {Name} | {X} min |

##### Stakeholders to Invite

- {Stakeholder 1} - {Role}
- {Stakeholder 2} - {Role}
- {Stakeholder 3} - {Role}

---

#### Revision History

| Version | Date | Author | Changes | Review Status |
|---------|------|--------|---------|---------------|
| 1.0 | {YYYY-MM-DD} | {Name} | Initial sprint plan | {Draft\|Reviewed\|Approved} |
| {1.1} | {YYYY-MM-DD} | {Name} | {Changes} | {Status} |

---

#### Approvazioni

| Ruolo | Nome | Data | Firma |
|-------|------|------|-------|
| Product Owner | {Name} | {Date} | |
| Scrum Master | {Name} | {Date} | |
| Tech Lead | {Name} | {Date} | |

---

*Template basato su Notion Sprint Planning Templates - 61+ templates available*
*Ultimo aggiornamento: {YYYY-MM-DD}*


<a id="theme-docs-template-87708f8e86"></a>

## {ThemeName} Theme

Fonte `templates/theme-docs-template.md`

> **Obsoleto: `npm run copy` non esiste piu' (2026-11-11).** Gli asset dei temi
> arrivano nella document root con un symlink, non con una copia. Per il
> procedimento valido vedi
> [Xot/docs/theme-assets-workflow.md](/laravel/Modules/Xot/docs/theme-assets-workflow.md).
> Le istruzioni di copia qui sotto sono lasciate come documentazione storica.

> **Filament Version**: Admin panels and Filament resources in this theme target **Filament v5** (see Second Brain `docs/wiki/memories/filament-version-policy.md` and `docs/filament-version.md`).

#### Overview

{Brief description of the theme's purpose and visual identity}

#### Architecture

- **Views**: `Themes/{ThemeName}/resources/views/`
- **Assets**: `Themes/{ThemeName}/resources/`
- **Config**: `Themes/{ThemeName}/config/`

#### Components

| Component | Path | Purpose |
|-----------|------|---------|
| {ComponentName} | `views/components/{name}.blade.php` | {purpose} |

#### Build Pipeline

```bash
cd laravel/Themes/{ThemeName}
npm install
npm run build
# niente npm run copy: public_html/themes/<Tema> è un symlink a ../../laravel/Themes/<Tema>/public
```

#### Dependencies

- **CSS**: Tailwind CSS v4
- **JS**: Alpine.js, Livewire
- **PHP**: Filament v5, Laraxot UI module

#### Development Workflow

##### GSD (Get Shit Done)

For theme development, use the GSD workflow:

1. **Discuss**: `GSD discuss phase N` — Clarify UI/UX decisions
2. **Plan**: `GSD plan phase N` — Create atomic task plans
3. **Execute**: `GSD execute phase N` — Implement with atomic commits
4. **Verify**: `GSD verify N` — Visual inspection + automated checks

For quick fixes: `GSD quick "{ThemeName}: description"`

##### Quality Gates

After every change:
- [ ] `npm run build` succeeds
- niente `npm run copy`: `public_html/themes/<Tema>` è un symlink a `../../laravel/Themes/<Tema>/public`
- [ ] Vite pipeline completes without errors
- [ ] Visual regression check (if applicable)
- [ ] Responsive design verified
- [ ] Accessibility standards met

#### Documentation

- [GSD Methodology](../reference/raccolta-funzionalita-parte-a.md#gsd-methodology-bfd1aed362)
- [UI Components](../../../laravel/Modules/UI/docs/components.md)
- [AGENTS.md](../../../AGENTS.md)

#### Roadmap

See `.planning/roadmap.md` for phases that affect this theme.

#### Changelog

See git history: `git log --oneline laravel/Themes/{ThemeName}/`


<a id="user-research-template-8b5ca7e583"></a>

## User Research Template

Fonte `templates/user-research-template.md`

> **Template Standardizzato** - Basato su [Notion User Research Templates](https://www.notion.com/templates/category/user-research)
> 
> **Prodotto:** {Module/Theme Name}
> **Tipo:** {Module|Theme}
> **Research Lead:** {Name}
> **Data Creazione:** {YYYY-MM-DD}
> **Ultimo Aggiornamento:** {YYYY-MM-DD}
> **Stato:** {Planning\|In Progress\|Analysis\|Complete}

---

title: "user research template"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "user research template"
issues: []
discussions: []
#### Panoramica Research

##### Obiettivo della Ricerca

{Clear statement of what this research aims to discover or validate}

##### Research Questions

1. {Primary research question 1}
2. {Primary research question 2}
3. {Primary research question 3}
4. {Secondary research question 1}
5. {Secondary research question 2}

##### Hypotheses

| ID | Hypothesis | Validation Method | Status |
|----|------------|-------------------|--------|
| H1 | {Hypothesis statement} | {Method} | {Unvalidated\|Validated\|Rejected} |
| H2 | {Hypothesis statement} | {Method} | {Status} |
| H3 | {Hypothesis statement} | {Method} | {Status} |
| H4 | {Hypothesis statement} | {Method} | {Status} |

##### Success Criteria

- ✅ {Success criterion 1}
- ✅ {Success criterion 2}
- ✅ {Success criterion 3}
- ✅ {Success criterion 4}
- ✅ {Success criterion 5}

---

#### Utenti Principali

##### User Segments

| Segment | Size | Characteristics | Needs | Pain Points |
|---------|------|-----------------|-------|-------------|
| {Segment 1} | {Size} | {Characteristics} | {Needs} | {Pain points} |
| {Segment 2} | {Size} | {Characteristics} | {Needs} | {Pain points} |
| {Segment 3} | {Size} | {Characteristics} | {Needs} | {Pain points} |

##### Recruitment Criteria

| Criterion | Requirement | Priority |
|-----------|-------------|----------|
| {Criterion 1} | {Requirement} | P0 |
| {Criterion 2} | {Requirement} | P0 |
| {Criterion 3} | {Requirement} | P1 |
| {Criterion 4} | {Requirement} | P1 |
| {Criterion 5} | {Requirement} | P2 |

##### Participant Profiles

###### Profile 1: {Name/Type}

- **Demographics:** {Age, location, role, etc.}
- **Experience Level:** {Beginner/Intermediate/Advanced/Expert}
- **Usage Context:** {How they use the product}
- **Goals:** {What they want to achieve}
- **Frustrations:** {Current pain points}
- **Motivation to Participate:** {Why they joined}

###### Profile 2: {Name/Type}

- **Demographics:** {Description}
- **Experience Level:** {Level}
- **Usage Context:** {Context}
- **Goals:** {Goals}
- **Frustrations:** {Frustrations}
- **Motivation to Participate:** {Motivation}

---

#### Job To Be Done

##### Core JTBD

> "When {situation}, I want to {motivation}, so I can {expected outcome}."

##### JTBD Framework

| Component | Description |
|-----------|-------------|
| **Situation** | {Context or trigger} |
| **Motivation** | {What they want to do} |
| **Expected Outcome** | {Desired result} |

##### Related JTBD

| JTBD | Priority | Frequency | Importance |
|------|----------|-----------|------------|
| {JTBD 1} | P0 | {Daily/Weekly/Monthly} | {High/Medium/Low} |
| {JTBD 2} | P1 | {Frequency} | {Importance} |
| {JTBD 3} | P2 | {Frequency} | {Importance} |

##### JTBD Validation

| Method | Participants | Findings | Status |
|--------|--------------|----------|--------|
| {Method 1} | {Count} | {Key finding} | {Validated\|Rejected\|Inconclusive} |
| {Method 2} | {Count} | {Finding} | {Status} |
| {Method 3} | {Count} | {Finding} | {Status} |

---

#### Pain Points Ipotizzati

##### Known Pain Points

| ID | Pain Point | Severity | Frequency | Affected Users |
|----|------------|----------|-----------|----------------|
| PP1 | {Pain point description} | {High/Medium/Low} | {Often/Sometimes/Rare} | {User segment} |
| PP2 | {Pain point description} | {Severity} | {Frequency} | {Segment} |
| PP3 | {Pain point description} | {Severity} | {Frequency} | {Segment} |
| PP4 | {Pain point description} | {Severity} | {Frequency} | {Segment} |
| PP5 | {Pain point description} | {Severity} | {Frequency} | {Segment} |

##### Pain Point Analysis

###### Pain Point 1: {Name}

- **Description:** {Detailed description}
- **Root Cause:** {Underlying cause}
- **Impact:** {How it affects users}
- **Current Workarounds:** {What users do now}
- **Priority:** {P0/P1/P2}
- **Related Features:** {Features that could solve this}

###### Pain Point 2: {Name}

- **Description:** {Description}
- **Root Cause:** {Cause}
- **Impact:** {Impact}
- **Current Workarounds:** {Workarounds}
- **Priority:** {Priority}
- **Related Features:** {Features}

##### Opportunity Areas

| Pain Point | Opportunity | Potential Solution | Impact | Effort |
|------------|-------------|-------------------|--------|--------|
| {PP1} | {Opportunity} | {Solution} | {High/Medium/Low} | {High/Medium/Low} |
| {PP2} | {Opportunity} | {Solution} | {Impact} | {Effort} |
| {PP3} | {Opportunity} | {Solution} | {Impact} | {Effort} |

---

#### Domande di Ricerca

##### Primary Questions

1. **{Question 1}**
   - **Why:** {Rationale for asking}
   - **Method:** {How we'll ask}
   - **Expected Insight:** {What we hope to learn}

2. **{Question 2}**
   - **Why:** {Rationale}
   - **Method:** {Method}
   - **Expected Insight:** {Insight}

3. **{Question 3}**
   - **Why:** {Rationale}
   - **Method:** {Method}
   - **Expected Insight:** {Insight}

##### Secondary Questions

| Question | Category | Priority | Method |
|----------|----------|----------|--------|
| {Question 1} | {Category} | P1 | {Method} |
| {Question 2} | {Category} | P2 | {Method} |
| {Question 3} | {Category} | P2 | {Method} |

##### Question Framework

| Question Type | Purpose | Examples |
|---------------|---------|----------|
| **Behavioral** | Understand actions | "Tell me about the last time..." |
| **Attitudinal** | Understand beliefs | "How do you feel about..." |
| **Demographic** | Understand context | "What is your role..." |
| **Task-based** | Understand workflows | "Show me how you..." |

---

#### Evidenze da Raccogliere

##### Data Types

| Type | Description | Collection Method | Priority |
|------|-------------|-------------------|----------|
| {Data Type 1} | {Description} | {Method} | P0 |
| {Data Type 2} | {Description} | {Method} | P0 |
| {Data Type 3} | {Description} | {Method} | P1 |
| {Data Type 4} | {Description} | {Method} | P1 |

##### Evidence Collection Plan

| Evidence | Source | Method | Timeline | Owner |
|----------|--------|--------|----------|-------|
| {Evidence 1} | {Source} | {Method} | {Timeline} | {Owner} |
| {Evidence 2} | {Source} | {Method} | {Timeline} | {Owner} |
| {Evidence 3} | {Source} | {Method} | {Timeline} | {Owner} |

##### Metrics to Track

| Metric | Definition | Baseline | Target | Current |
|--------|------------|----------|--------|---------|
| {Metric 1} | {Definition} | {Value} | {Target} | {Current} |
| {Metric 2} | {Definition} | {Value} | {Target} | {Current} |
| {Metric 3} | {Definition} | {Value} | {Target} | {Current} |

---

#### Research Methods

##### Methods Overview

| Method | Purpose | Participants | Duration | Status |
|--------|---------|--------------|----------|--------|
| {Method 1} | {Purpose} | {Count} | {Duration} | {Planned\|In Progress\|Complete} |
| {Method 2} | {Purpose} | {Count} | {Duration} | {Status} |
| {Method 3} | {Purpose} | {Count} | {Duration} | {Status} |
| {Method 4} | {Purpose} | {Count} | {Duration} | {Status} |

##### Method Details

###### Method 1: {Name}

**Description:** {What this method involves}

**Protocol:**
1. {Step 1}
2. {Step 2}
3. {Step 3}
4. {Step 4}
5. {Step 5}

**Materials Needed:**
- {Material 1}
- {Material 2}
- {Material 3}

**Success Criteria:**
- {Criterion 1}
- {Criterion 2}
- {Criterion 3}

###### Method 2: {Name}

**Description:** {Description}

**Protocol:**
1. {Step 1}
2. {Step 2}
3. {Step 3}

**Materials Needed:**
- {Material 1}
- {Material 2}

**Success Criteria:**
- {Criterion 1}
- {Criterion 2}

##### Research Timeline

| Phase | Activities | Duration | Owner |
|-------|------------|----------|-------|
| Planning | {Activities} | {Duration} | {Owner} |
| Recruitment | {Activities} | {Duration} | {Owner} |
| Data Collection | {Activities} | {Duration} | {Owner} |
| Analysis | {Activities} | {Duration} | {Owner} |
| Reporting | {Activities} | {Duration} | {Owner} |

---

#### Decisioni Attese

##### Expected Decisions

| Decision | Context | Stakeholders | Timeline |
|----------|---------|--------------|----------|
| {Decision 1} | {Context} | {Stakeholders} | {Timeline} |
| {Decision 2} | {Context} | {Stakeholders} | {Timeline} |
| {Decision 3} | {Context} | {Stakeholders} | {Timeline} |

##### Decision Framework

| Criteria | Weight | Description |
|----------|--------|-------------|
| {Criterion 1} | {XX}% | {Description} |
| {Criterion 2} | {XX}% | {Description} |
| {Criterion 3} | {XX}% | {Description} |

##### Potential Outcomes

| Outcome | Probability | Impact | Next Steps |
|---------|-------------|--------|------------|
| {Outcome 1} | {High/Medium/Low} | {High/Medium/Low} | {Next steps} |
| {Outcome 2} | {Probability} | {Impact} | {Steps} |
| {Outcome 3} | {Probability} | {Impact} | {Steps} |

---

#### Findings

##### Key Insights

| ID | Insight | Evidence | Confidence | Implication |
|----|---------|----------|------------|-------------|
| I1 | {Insight} | {Evidence} | {High/Medium/Low} | {Implication} |
| I2 | {Insight} | {Evidence} | {Confidence} | {Implication} |
| I3 | {Insight} | {Evidence} | {Confidence} | {Implication} |

##### User Quotes

| Quote | Context | User Type | Insight |
|-------|---------|-----------|---------|
| "{Quote 1}" | {Context} | {User type} | {Insight} |
| "{Quote 2}" | {Context} | {User type} | {Insight} |
| "{Quote 3}" | {Context} | {User type} | {Insight} |

##### Behavioral Patterns

| Pattern | Description | Frequency | Impact |
|---------|-------------|-----------|--------|
| {Pattern 1} | {Description} | {Frequency} | {Impact} |
| {Pattern 2} | {Description} | {Frequency} | {Impact} |
| {Pattern 3} | {Description} | {Frequency} | {Impact} |

##### Recommendations

| ID | Recommendation | Priority | Effort | Impact |
|----|----------------|----------|--------|--------|
| R1 | {Recommendation} | P0 | {High/Medium/Low} | {High/Medium/Low} |
| R2 | {Recommendation} | P1 | {Effort} | {Impact} |
| R3 | {Recommendation} | P2 | {Effort} | {Impact} |
| R4 | {Recommendation} | P2 | {Effort} | {Impact} |

---

#### Artifacts

##### Research Artifacts

| Artifact | Type | Link | Status |
|----------|------|------|--------|
| {Artifact 1} | {Type} | {Link} | {Status} |
| {Artifact 2} | {Type} | {Link} | {Status} |
| {Artifact 3} | {Type} | {Link} | {Status} |

##### Personas

- [Persona 1](../../templates/%7BLink%7D) - {Brief description}
- [Persona 2](../../templates/%7BLink%7D) - {Brief description}
- [Persona 3](../../templates/%7BLink%7D) - {Brief description}

##### Journey Maps

- [Journey Map 1](../../templates/%7BLink%7D) - {Brief description}
- [Journey Map 2](../../templates/%7BLink%7D) - {Brief description}

---

#### Collegamenti

##### Documenti Correlati

| Documento | Link | Stato |
|-----------|------|-------|
| PRD | {Link} | {Status} |
| Product Roadmap | {Link} | {Status} |
| Product Strategy | {Link} | {Status} |
| Sprint Planning | {Link} | {Status} |
| Product Launch Plan | {Link} | {Status} |

##### External Resources

- {Resource 1} - {Link}
- {Resource 2} - {Link}
- {Resource 3} - {Link}

---

#### Revision History

| Version | Date | Author | Changes | Review Status |
|---------|------|--------|---------|---------------|
| 1.0 | {YYYY-MM-DD} | {Name} | Initial research plan | {Draft\|Reviewed\|Approved} |
| {1.1} | {YYYY-MM-DD} | {Name} | {Changes} | {Status} |

---

#### Approvazioni

| Ruolo | Nome | Data | Firma |
|-------|------|------|-------|
| Research Lead | {Name} | {Date} | |
| Product Owner | {Name} | {Date} | |
| UX Lead | {Name} | {Date} | |

---

*Template basato su Notion User Research Templates - 457+ templates available*
*Ultimo aggiornamento: {YYYY-MM-DD}*
