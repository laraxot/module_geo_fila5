---
title: "00 index"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "00 index"
issues: []
discussions: []
---

# 📚 Project Rules Index

> **Indice centrale per tutte le regole del progetto**
> **Aggiornato**: 2026-04-01
> **Versione**: 1.0

---

title: "00 index"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "00 index"
issues: []
discussions: []
## 🎯 Panoramica

Questo documento fornisce un **indice centrale** per tutte le regole del progetto, organizzato per categoria.

**Convenzione**: Usare sempre questo indice per trovare documentazione esistente prima di creare nuovi file.

---

## 📋 Categorie

### 1. **Laravel & PHP** 🐘

| Regola | Path | Scopo |
|--------|------|-------|
| **Accessor Delegation Pattern** | [`accessor-delegation-pattern.md`](../wiki/reference/raccolta-architettura-parte-a.md#accessor-delegation-pattern-1177044b8e) | **Metodo puro VICINO all'accessor** |
| PHPStan Code Quality | [`phpstan-code-quality.md`](../wiki/reference/raccolta-verifiche-parte-b.md#phpstan-code-quality-a7807fae05) | PHPStan Level 10 approach |
| PHPMD PHAR Policy | [`phpmd-phar-policy.md`](../wiki/reference/raccolta-verifiche-parte-b.md#phpmd-phar-policy-d71c690007) | Usare PHPMD come .phar, non Composer |
| Laraxot Rules | [`laraxot-rules.md`](../wiki/reference/raccolta-funzionalita-parte-c.md#laraxot-rules-6737f4afd2) | Regole specifiche Laraxot |

### 2. **GitHub Actions** ⚙️

| Regola | Path | Scopo |
|--------|------|-------|
| GitHub Actions Node.js | [`github-actions-nodejs.md`](../wiki/reference/raccolta-architettura-parte-a.md#github-actions-nodejs-a6a4e348e5) | Usare Node.js 24 per GitHub Actions |
| GitHub Actions Debugging | [`github-actions-debugging.md`](../wiki/reference/raccolta-architettura-parte-a.md#github-actions-debugging-9465d9cb66) | Debug workflow GitHub Actions |

### 3. **Testing** 🧪

| Regola | Path | Scopo |
|--------|------|-------|
| Testing DB Safety | [`testing-db-safety-rule.md`](../wiki/reference/raccolta-verifiche-parte-b.md#testing-db-safety-rule-03240ec23e) | Mai usare `migrate:refresh`, `db:wipe` |

### 4. **Documentation** 📖

| Regola | Path | Scopo |
|--------|------|-------|
| Documentation Philosophy | [`documentation-philosophy.md`](../wiki/reference/raccolta-conoscenza.md#documentation-philosophy-aae666d4e9) | Filosofia documentazione |

### 5. **Filament** 🎨

| Regola | Path | Scopo |
|--------|------|-------|
| Filament Class Extension | [`filament-class-extension-rules.md`](../wiki/reference/raccolta-interfaccia.md#filament-class-extension-rules-4fdcc20fcf) | Estendere classi Filament |

### 6. **Architecture** 🏗️

| Regola | Path | Scopo |
|--------|------|-------|
| Parental STI Pattern | [`parental-sti-pattern-rules.md`](../wiki/reference/raccolta-architettura-parte-a.md#parental-sti-pattern-rules-ae4fd71f01) | Pattern STI con parental filtering |

### 7. **MCP** 🔌

| Regola | Path | Scopo |
|--------|------|-------|
| MCP Validation | [`mcp-validation.md`](../wiki/reference/raccolta-strumenti.md#mcp-validation-d4a036c82d) | Validazione MCP servers |

### 8. **Scripts** 🛠️

| Regola | Path | Scopo |
|--------|------|-------|
| Scripts Location | [`scripts-location.md`](../wiki/reference/raccolta-strumenti.md#scripts-location-ebaeab420f) | Script .sh in `bashscripts/` |

---

## 🔗 Indici Correlati

- **Module Docs Index**: `laravel/Modules/Sigma/docs/README.md`
- **Theme Docs Index**: `laravel/Themes/Zero/docs/00-index.md`
- **Project Docs**: `docs/project/README.md`

---

## 📿 Il Mantra

```
Prima di creare regole, ripeti:

"Controllo l'indice, non duplico"
"Uso kebab-case, non CamelCase"
"Aggiorno esistente, creo solo se necessario"

Respira. Documenta. Trova sempre.
```

---

*Documento creato: 2026-04-01*
*Ultimo aggiornamento: 2026-04-01*
*Usa SEMPRE questo indice prima di creare nuovi file .md*
