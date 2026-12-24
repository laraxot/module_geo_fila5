---
title: "README"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "README"
issues: []
discussions: []
---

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

- [prompt-start-refactor.md](../wiki/reference/raccolta-strumenti.md#prompt-start-refactor-96ac970fd3) — refactor `bashscripts/tools/prompts/start.txt`: deduplica, bootstrap, lock e gate qualita'
- [prompt-start-aggiunte.md](../wiki/reference/raccolta-strumenti.md#prompt-start-aggiunte-0b22389028) — aggiunte a `start.txt`: prompt modulari, ponytail, context-mode, BMAD agents
- [handoff-scheda-peso-homonym.md](../wiki/reference/raccolta-funzionalita.md#handoff-scheda-peso-homonym-c0ada5a1fe) — fix `Scheda::peso()` su CompilaScheda (ArgumentCountError)
- [handoff-asz-relationship-revert.md](../wiki/reference/raccolta-architettura.md#handoff-asz-relationship-revert-d30898b49c) — revert bypass `Asz00k1::query()` → `$scheda->asz()`
- [handoff-phpstan-modules-zero.md](handoff-phpstan-modules-zero.md) — bootstrap 2026-06-15: PHPStan 0 su tutti i moduli
- [handoff-phpstan-random-scan-2026-06-15.md](../wiki/reference/raccolta-verifiche.md#handoff-phpstan-random-scan-ddbbd953d8) — scan random + swarm, moduli esclusi Pdnd/Incentivi
- [handoff-job-lang-merge-phpstan-confidence.md](../wiki/reference/raccolta-verifiche.md#handoff-job-lang-merge-phpstan-confidence-71b8786f5e) — ripartenza agente: Job PHPStan OK, Lang 8 errori, merge sweep
- [handoff-table-layout-toggle-not-working.md](../wiki/reference/raccolta-interfaccia.md#handoff-table-layout-toggle-not-working-08d4c92eb7) — toggle lista/griglia: sync layoutView + issue GitHub
- [handoff-trova-esclusi-check-sessione.md](../wiki/reference/raccolta-funzionalita.md#handoff-trova-esclusi-check-sessione-e59063bc24) — Check, fillable, no persist*, script GH sessione
- [handoff-xot-git-conflicts-phpstan.md](../wiki/reference/raccolta-verifiche.md#handoff-xot-git-conflicts-phpstan-e69f90494e) — sweep marker git modulo Xot + PHPStan 0 (2026-07-01)
- [analisi-trova-esclusi-criteri-refactor.md](../wiki/reference/raccolta-funzionalita.md#analisi-trova-esclusi-criteri-refactor-718f683f74) — refactor load criteri su BaseScheda vs CriteriOption (analisi + contesto)
- [github-issue-ptv-criteri-year-load-refactor-body.md](../wiki/reference/raccolta-strumenti.md#github-issue-ptv-criteri-year-load-refactor-body-7648054f61) — body issue `module_ptv_fila5`
- [module-theme-github-issues-manifest.md](../wiki/reference/raccolta-interfaccia.md#module-theme-github-issues-manifest-ff6536a703) — elenco issue meta/ridondanza su repo modulo/tema (batch 2026-05-26)
- [dependabot-pr-merge-log.md](../wiki/reference/raccolta-funzionalita.md#dependabot-pr-merge-log-f545c440b3) — sweep merge PR Dependabot su remote `laraxot` (aggiornare con `bashscripts/ci/dependabot-merge-module-prs.sh`)
- [phpstan-modules-current.md](../wiki/reference/raccolta-verifiche.md#phpstan-modules-current-741b817bae) — sessione corrente: PHPStan zero su `Modules`, gate residui non PHPStan

## Collegamenti

- [Trigger Map](../wiki/rules/00-TRIGGER_MAP.md)
- [Indice wiki](../wiki/index.md)

*Ultimo aggiornamento: 2026-06-15*
