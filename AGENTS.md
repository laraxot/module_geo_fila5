---
title: "Agenti: modulo Geo"
type: reference
created: 2026-09-26
updated: 2026-12-16
---

# AGENTS.md — modulo Geo

Fonte canonica: [guida per gli agenti del monorepo](../../../AGENTS.md). Documentazione del modulo: [docs/index.md](docs/index.md).

## Read First
- Risposte: italiano, sintetico, conciso.
- **Post-edit (OBBLIGATORIO per ogni file modificato):** PHPStan lvl10, PHPMD (`tools/phpmd.sh`), PHP Insights (`tools/phpinsights.sh`), Pest (crea test se manca — **MAI** `migrate --force`/`migrate:fresh|refresh`/`RefreshDatabase`, i dati sono sacri), Puppeteer + Playwright-MCP se impatto UI → [post-edit-quality-verification](laravel/Modules/Xot/docs/post-edit-quality-verification.md)
- [GitHub issue ↔ wiki (audit — obbligatorio)](docs/wiki/how-to/github-issue-agent-discipline.md)
- [Trigger Map](docs/wiki/rules/00-TRIGGER_MAP.md) — **prima** la riga **BOOTSTRAP SESSIONE AGENTE**, poi il trigger specifico del task
- [Standard Markdown (obbligatorio per `.md`)](docs/wiki/rules/markdown-documentation-standard.md)
- [Skills Index](docs/wiki/skills/INDEX.md)
- **Coordinamento operativo:** aggiornare la BMAD story canonica dell’owner in
  `docs/stories/`; registrare lì scope, handoff, decisioni, lock e verifiche.
  `docs/dominio/chat/` è solo archivio storico e non riceve nuove note operative.
- **Naming dominio:** vietato `persist*` su model/contratti — [domain-method-naming-no-persist](docs/wiki/patterns/domain-method-naming-no-persist.md)

*Updated: 2026*
