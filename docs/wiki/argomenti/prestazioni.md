---
title: "Geo · Prestazioni"
type: reference
status: active
created: 2026-12-24
updated: 2026-12-24
tags: [wiki, geo, prestazioni]
qmd: "Geo Prestazioni"
---

# Geo · Prestazioni

Note del modulo su questo argomento. Ogni sezione vale alla data scritta nei metadati della sua fonte: prima di applicarla va confrontata con il codice, le decisioni in `docs/adr/` e i contratti.

- [AGENT_MEMORY.md](#agent-memory-99698191ae) · `root-md-files/agent-memory.md`

<a id="agent-memory-99698191ae"></a>

## AGENT_MEMORY.md

Fonte `root-md-files/agent-memory.md`

> Index: [.agents/docs/agents-guide/00-index.md](../../root-md-files/.agents/docs/agents-guide/00-index.md)

**Project**: PTVX Fila5 Mono  
**AI Framework**: BMAD-METHOD v6.2.0

#### Quick Reference

| Topic | Documentation |
|-------|------|
| Critical Rules | [.agents/docs/agents-guide/04-architecture/critical-rules-summary.md](../../root-md-files/.agents/docs/agents-guide/04-architecture/critical-rules-summary.md) |
| Action Pattern | `app(ActionClass::class)->execute($data)` |
| Short array | `[]` - MAI `array()` |
| BMAD Workflows | [docs/progetto/bmad/README.md](../../root-md-files/docs/bmad/README.md) |
| AI Coordination | [docs/ai-agent-coordination.md](../../root-md-files/docs/ai-agent-coordination.md) |

#### Key Rules

- **PHPStan Level 10** - no ignores
- **Actions** - Use `app(ActionClass::class)->execute()`
- **Workspace** - `_<module>.code-workspace` per module
- **Source code** - sempre in `app/`
- **Scripts** - in `bashscripts/`
- **Commit** - After every task
- **BMAD** - Use workflows for specialized tasks

#### BMAD-METHOD v6.2.0

##### AI Agents

| Agent | Role | Expertise |
|-------|------|-----------|
| **Mary** 📊 | Analyst | Requirements, research |
| **Winston** 🏗️ | Architect | System design, Laravel |
| **Amelia** 💻 | Developer | TDD, clean code |
| **John** 📋 | PM | PRDs, user stories |
| **Quinn** 🧪 | QA | Test automation |
| **Sally** 🎨 | UX | User research, UI |
| **Bob** 🏃 | SM | Sprint planning |
| **Paige** 📚 | Tech Writer | Documentation |

##### Custom Skills

- **bmad-laravel-module-dev**: Create Laravel modules
- **bmad-filament-page-dev**: Create Filament pages

##### Workflows

```bash
# Module development
bmad-laravel-module-dev --module=MyModule

# Architecture
bmad-create-architecture

# Implementation
bmad-dev

# Testing
bmad-qa-generate-e2e-tests

# Documentation
bmad-document-project
```

#### PHPStan Status

| Module | Status |
|--------|--------|
| User | ✅ Complete |
| Xot | 🔄 In progress |
| Others | See GitHub issues |

#### MCP

| Server | Purpose |
|--------|---------|
| filesystem | File ops |
| mysql | Database |
| playwright | Browser |
| git | Git ops |
| laravel-boost | Laravel Boost |
| redis | Redis |
| github | GitHub API |
| ollama | Ollama AI |

→ [docs/mcp/mcp-overview.md](../reference/raccolta-interfaccia.md#mcp-overview-42cf2edec7)

---

*Full documentation: [.agents/docs/agents-guide/00-index.md](../../root-md-files/.agents/docs/agents-guide/00-index.md)*  
*BMAD Documentation: [docs/progetto/bmad/README.md](../../root-md-files/docs/bmad/README.md)*
