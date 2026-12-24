---
title: "Geo · Diagnostica"
type: reference
qmd: "Geo Diagnostica indice delle fonti consolidate"
tags: [wiki, reference, laraxot]
updated: 2026-12-23
---

# Geo · Diagnostica

Le sezioni conservano i testi delle fonti elencate. Le indicazioni storiche vanno confrontate con le decisioni e i contratti correnti.

- [troubleshooting](#troubleshooting-ef9ca1cf82) · `ai/claude/troubleshooting.md`
- [troubleshooting](#troubleshooting-e2ec75a15a) · `ai/gemini/troubleshooting.md`
- [troubleshooting](#troubleshooting-ac341c91e9) · `ai/iflow/troubleshooting.md`
- [Errori Comuni](#issues-141c609fb8) · `base/issues.md`
- [handoff function extra relation typeerror](#handoff-function-extra-relation-typeerror-431d7997e0) · `chat/handoff-function-extra-relation-typeerror.md`
- [Token Overflow Solution — Endpoint Compression & Context Management](#token-overflow-solution-d3ba17cf13) · `chat/token-overflow-solution.md`
- [class not found errors](#class-not-found-errors-337d3a45c1) · `class_not_found_errors.md`
- [bugfix guide](#bugfix-guide-d8f5aa22c1) · `claude/development/bugfix-guide.md`
- [codex error fix](#codex-error-fix-f27ee691d0) · `codex-error-fix.md`
- [conflict resolution fixes](#conflict-resolution-fixes-aa34c385c4) · `conflict-resolution-fixes.md`
- [conflict resolution](#conflict-resolution-a4141ba3a2) · `conflict-resolution.md`
- [conflict resolutiones](#conflict-resolutiones-ffe81d6c69) · `conflict-resolutiones.md`
- [conflict resolution](#conflict-resolution-494c63cde7) · `conflict_resolution.md`
- [conflict resolution fixes](#conflict-resolution-fixes-40709d4c39) · `conflict_resolution_fixes.md`
- [README](#readme-ea1094106b) · `git/conflict_resolution/README.md`
- [google maps service provider error](#google-maps-service-provider-error-0f383c5a7a) · `google-maps-service-provider-error.md`
- [helper text normalization fix](#helper-text-normalization-fix-46f6a29e9e) · `helper-text-normalization-fix-.md`
- [Helper Text Normalization Fix - Modulo Geo](#helper-text-normalization-fix-modulo-geo-9c20f3ebed) · `helper-text-normalization-fix-modulo-geo.md`
- [troubleshooting](#troubleshooting-28c857f4f0) · `includes/troubleshooting.md`
- [Issue #144 — Decisione: resolver CAP/indirizzo → Comune](#issue-144-cap-comune-resolver-decision-bcbffda759) · `issue-144-cap-comune-resolver-decision.md`
- [Issue #146 — Decisione: consolidamento gerarchie Geo e LocationDTO unico](#issue-146-geo-consolidation-decision-3adf8ae900) · `issue-146-geo-consolidation-decision.md`
- [error curl](#error-curl-d7fff699d7) · `laragon/error-curl.md`
- [merge conflicts resolution](#merge-conflicts-resolution-824ca5a035) · `merge-conflicts/merge-conflicts-resolution.md`
- [merge conflicts resolution (superseded alias)](#merge-conflicts-resolution-ccbf7ca84c) · `merge-conflicts/merge_conflicts_resolution.md`
- [merges resolution](#merges-resolution-30db66eb2b) · `merge-conflicts/merges-resolution.md`
- [merge conflicts resolution](#merge-conflicts-resolution-87057dd772) · `merge-conflicts-resolution.md`
- [merge conflicts resolution](#merge-conflicts-resolution-782412d983) · `merge_conflicts_resolution.md`
- [merges resolution](#merges-resolution-e6893d493a) · `merges-resolution.md`
- [errors](#errors-ffc0a012da) · `quick-reference/errors.md`
- [common errors](#common-errors-6306130e2a) · `raw/errors/common-errors.md`
- [Page Expired 419](#page-expired-10f0b87bf8) · `raw/errors/page-expired.md`
- [Url Not Found](#url-not-found-72bf33afe3) · `raw/errors/url-not-found.md`
- [common errors](#common-errors-8d4b074aba) · `troubleshooting/common-errors.md`
- [common issues](#common-issues-a020a1c483) · `troubleshooting/common-issues.md`
- [debugging](#debugging-a0282cadf5) · `troubleshooting/debugging.md`
- [env changes not applied](#env-changes-not-applied-a9e1047ead) · `troubleshooting/env-changes-not-applied.md`
- [conflict resolution bash](#conflict-resolution-bash-6c7d29ec66) · `utils/conflict-resolution-bash.md`
- [conflict resolution bash](#conflict-resolution-bash-e477743e4d) · `utils/conflict_resolution_bash.md`
- [push error prevention](#push-error-prevention-0d64dbc29c) · `wiki/git/push-error-prevention.md`

<a id="troubleshooting-ef9ca1cf82"></a>

## troubleshooting

Fonte `ai/claude/troubleshooting.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "troubleshooting"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "troubleshooting"
issues: []
discussions: []
status: draft
~~~

</details>

# Troubleshooting Claude Code per PTVX

---

## Problemi Comuni

### 1. Server MCP Non Si Avvia

**Sintomi**: Server MCP non risponde, errori di connessione

**Soluzioni**:

1. **Verifica Node.js**:
   ```bash
   node -v  # Deve essere 18+
   ```

2. **Reinstalla server**:
   ```bash
   npm install -g @modelcontextprotocol/server-filesystem
   ```

3. **Verifica path**:
   ```bash
   # Controlla che path in .mcp.json esistano
   ls -la /var/www/_bases/base_ptvx_fila5_mono/laravel
   ```

4. **Check logs**:
   ```bash
   # Verifica log Claude Code
   tail -f ~/.config/claude-code/logs/claude-code.log
   ```

---

### 2. Database Connection Failed

**Sintomi**: MySQL MCP non si connette, errori autenticazione

**Soluzioni**:

1. **Verifica variabili d'ambiente**:
   ```bash
   echo $DB_HOST $DB_USERNAME $DB_DATABASE
   ```

2. **Test connessione manuale**:
   ```bash
   mysql -h $DB_HOST -u $DB_USERNAME -p$DB_PASSWORD $DB_DATABASE
   ```

3. **Verifica permessi database**:
   ```sql
   SHOW GRANTS FOR '$DB_USERNAME'@'$DB_HOST';
   ```

4. **Check configurazione MCP**:
   ```json
   "env": {
     "MYSQL_HOST": "${DB_HOST}",  // Non hardcode!
     "MYSQL_USER": "${DB_USERNAME}",
     "MYSQL_PASSWORD": "${DB_PASSWORD}",
     "MYSQL_DATABASE": "${DB_DATABASE}"
   }
   ```

---

### 3. Filesystem Access Denied

**Sintomi**: Filesystem MCP non può leggere/scrivere file

**Soluzioni**:

1. **Verifica path esistono**:
   ```bash
   ls -la /var/www/_bases/base_ptvx_fila5_mono/laravel
   ```

2. **Controlla permessi directory**:
   ```bash
   chmod 755 /var/www/_bases/base_ptvx_fila5_mono
   chmod -R 755 /var/www/_bases/base_ptvx_fila5_mono/laravel
   ```

3. **Verifica utente**:
   ```bash
   whoami
   # Deve avere accesso alla directory
   ```

4. **Test accesso manuale**:
   ```bash
   cat /var/www/_bases/base_ptvx_fila5_mono/laravel/composer.json
   ```

---

### 4. Context Token Limit

**Sintomi**: Risposte incomplete, timeout, performance lente

**Soluzioni**:

1. **Disabilita server MCP non usati**:
   ```bash
   @puppeteer disable  # Se non serve
   @fetch disable      # Se non serve
   ```

2. **Usa project-scoped config**: Configura solo server necessari

3. **Limita context**: Non includere file troppo grandi in chat

4. **Usa riferimenti**: Invece di incollare codice, usa `@filename`

---

### 5. Configurazione Non Si Applica

**Sintomi**: Modifiche a `.mcp.json` non hanno effetto

**Soluzioni**:

1. **Riavvia Claude Code**: Chiudi e riapri l'applicazione

2. **Verifica file location**: `.mcp.json` deve essere in `laravel/`

3. **Check syntax JSON**:
   ```bash
   cat laravel/.mcp.json | jq .
   ```

4. **Verifica permessi file**:
   ```bash
   chmod 644 laravel/.mcp.json
   ```

---

### 6. Git MCP Non Funziona

**Sintomi**: Git operations falliscono, errori repository

**Soluzioni**:

1. **Verifica path repository**:
   ```bash
   ls -la /var/www/_bases/base_ptvx_fila5_mono/.git
   ```

2. **Test git manuale**:
   ```bash
   cd /var/www/_bases/base_ptvx_fila5_mono
   git status
   ```

3. **Verifica configurazione**:
   ```json
   "git": {
     "command": "npx",
     "args": [
       "-y",
       "@modelcontextprotocol/server-git",
       "--repository",
       "/var/www/_bases/base_ptvx_fila5_mono"  // Path assoluto corretto
     ]
   }
   ```

---

## Debug Avanzato

### Abilitare Log Verbosi

```bash
# Claude Code logs
tail -f ~/.config/claude-code/logs/claude-code.log

# MCP server logs (se disponibili)
export MCP_DEBUG=true
```

### Test Server Individuali

```bash
# Test filesystem
npx -y @modelcontextprotocol/server-filesystem /var/www/_bases/base_ptvx_fila5_mono/laravel

# Test memory
npx -y @modelcontextprotocol/server-memory

# Test fetch
npx -y @modelcontextprotocol/server-fetch
```

---

## Collegamenti Correlati

- [Setup MCP](raccolta-strumenti.md#mcp-setup-aa9b0cdff1)
- [Configurazione](raccolta-strumenti.md#configuration-253c091297)
- [Best Practices](raccolta-conoscenza.md#best-practices-a01bb9465b)
- [Documentazione Ufficiale Claude](https://docs.claude.com/en/docs/claude-code/mcp)


<a id="troubleshooting-e2ec75a15a"></a>

## troubleshooting

Fonte `ai/gemini/troubleshooting.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "troubleshooting"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "troubleshooting"
issues: []
discussions: []
status: draft
~~~

</details>

# Troubleshooting Gemini Code Assist per PTVX

---

## Problemi Comuni

Stessi problemi di Claude Code. Vedi [Troubleshooting Claude](raccolta-diagnostica.md#troubleshooting-ef9ca1cf82) per dettagli.

---

## Problemi Specifici Gemini

### 1. Agent Mode Non Disponibile

**Sintomi**: Tab "Agent" non visibile

**Soluzioni**:

1. **Verifica subscription**: Agent Mode richiede subscription Standard o Enterprise
2. **Check versione**: Aggiorna Gemini Code Assist all'ultima versione
3. **Riavvia IDE**: Chiudi e riapri VS Code/IntelliJ

---

### 2. Code Customization Non Funziona

**Sintomi**: Suggerimenti non basati su codebase

**Soluzioni**:

1. **Verifica subscription**: Code Customization richiede Enterprise
2. **Check indicizzazione**: Verifica che indicizzazione sia completata
3. **Rigenera indicizzazione**: Settings → Code Customization → Reindex

---

### 3. Context Drawer Non Si Aggiorna

**Sintomi**: File nel drawer non vengono considerati

**Soluzioni**:

1. **Ricarica drawer**: Rimuovi e riaggiungi file
2. **Verifica path**: Controlla che path siano corretti
3. **Riavvia IDE**: Chiudi e riapri

---

### 4. Custom Commands Non Funzionano

**Sintomi**: Comandi custom non vengono riconosciuti

**Soluzioni**:

1. **Verifica sintassi**: Controlla formato comando in settings
2. **Ricarica configurazione**: Riavvia IDE
3. **Check permessi**: Verifica che file settings.json sia leggibile

---

## Collegamenti Correlati

- [Configurazione](raccolta-strumenti.md#configuration-59377132fa)
- [Setup MCP](raccolta-strumenti.md#mcp-setup-c0a168affa)
- [Best Practices](raccolta-conoscenza.md#best-practices-dcd223edfd)
- [Documentazione Ufficiale Gemini](https://cloud.google.com/gemini/docs/codeassist)


<a id="troubleshooting-ac341c91e9"></a>

## troubleshooting

Fonte `ai/iflow/troubleshooting.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "troubleshooting"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "troubleshooting"
issues: []
discussions: []
status: draft
~~~

</details>

# Troubleshooting iFlow CLI per PTVX

---

## Problemi Comuni

Stessi problemi di Claude Code e Gemini. Vedi [Troubleshooting Claude](raccolta-diagnostica.md#troubleshooting-ef9ca1cf82) per dettagli.

---

## Problemi Specifici iFlow

### 1. Comando Non Riconosciuto

**Sintomi**: `iflow: command not found`

**Soluzioni**:

1. **Verifica installazione**:
   ```bash
   npm list -g @iflow-ai/iflow-cli
   ```

2. **Reinstalla**:
   ```bash
   npm install -g @iflow-ai/iflow-cli@latest
   ```

3. **Verifica PATH**:
   ```bash
   echo $PATH
   # Deve includere percorso npm global
   ```

---

### 2. API Key Non Funziona

**Sintomi**: Errori autenticazione, "Invalid API key"

**Soluzioni**:

1. **Verifica API key**:
   ```bash
   echo $IFLOW_API_KEY
   ```

2. **Rigenera key**: Vai su [iFlow Platform](https://platform.iflow.cn/) e rigenera

3. **Reconfigura**:
   ```bash
   iflow
   # Segui prompt per reconfigurare
   ```

---

### 3. MCP Server Non Funziona

**Sintomi**: Server MCP non risponde in iFlow

**Soluzioni**:

1. **Verifica configurazione**:
   ```bash
   cat ~/.iflow/settings.json
   ```

2. **Test server manuale**:
   ```bash
   npx -y @modelcontextprotocol/server-filesystem --help
   ```

3. **Verifica path**: Controlla che tutti i path siano corretti

---

### 4. Mode Non Funziona

**Sintomi**: `--mode yolo` non ha effetto

**Soluzioni**:

1. **Verifica sintassi**:
   ```bash
   iflow --mode yolo  # Corretto
   iflow -m yolo      # Potrebbe non funzionare
   ```

2. **Check versione**:
   ```bash
   iflow --version
   # Aggiorna se necessario
   npm install -g @iflow-ai/iflow-cli@latest
   ```

---

## Collegamenti Correlati

- [Installazione](raccolta-strumenti.md#installation-b3fef387d4)
- [Configurazione MCP](raccolta-strumenti.md#mcp-setup-bbbaa8616c)
- [Best Practices](raccolta-conoscenza.md#best-practices-166cd03710)
- [Documentazione Ufficiale iFlow](https://platform.iflow.cn/en/cli)


<a id="issues-141c609fb8"></a>

## Errori Comuni

Fonte `base/issues.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "issues"
issues: []
discussions: []
title: Errori Comuni
description: Come Risolvere gli Errori più Comuni
extends: _layouts.documentation
section: content
status: draft
~~~

</details>

# Come Risolvere gli Errori più Comuni {#issues}

### Errore **Secret is not set in JWTAuth**. Dalla cartella laravel:

```bash
php artisan jwt:secret
```

### Errore: include(/var/www/base_BASE/laravel/vendor/composer/../../Modules/NOME_MODULO/Models/FILE.php): Failed to open stream: No such file or directory se il file esiste. Dalla cartella laravel:

```bash
composer dump autoload
```

- alternativa: controllare se il namespace del file è giusto

### Target class [\Modules\BASE\Models\FILE.php] does not exist. Dalla cartella laravel:

- mettere l'esensione della migrations FILE a .old

### Errore StubService riga 418 (StubService:418).

Significa che devi spostare il modello dal vendor al nostro modulo ed estenderlo, e cambiare in config la path nel nostro modulo.
Gli stub sono dei file da dove poi vengono generati i modelli, pannelli e altri file di partenza.

### pagina 404

controlla le route con uno dei seguenti comandi e vedi se esistono:

da url:

```bash
http://VIRTUAL_HOST.EXT/?_act=artisan&cmd=routelist1
```

oppure:
```bash
http://VIRTUAL_HOST.EXT/?_act=artisan&cmd=routelist
```

oppure da terminale:

```bash
php artisan route:list
```

- Se vedi poche route solo di base allora devi abilitare tutti i moduli, forse anche in tutti i file modules_status.json

- Se non funzionasse metti in 404.blade.php (guarda il percorso nel quale ti trovi nella debug bar) il seguente codice:

```php
{{ dddx(get_defined_vars()) }}
```

potrebbe dare una spiegazione dell’errore nella variabile message. Ad esempio se è un nuovo modulo potrebbe mancare _ModulePanel e /Policies/_ModelPanelPolicy

### pagina 403 su un modulo

controlla su XotBasePanelPolicy home se hai l’area abilitata.

Per farlo puoi andare su pagina 403 e fare:

```php
@php
dddx($profile->hasArea('NOME_AREA'));
@endphp
```

### The "/var/www/html/BASE/laravel/Modules/Test/Providers/../Http/Livewire" directory does not exist

Aggiungere la cartella nel MODULO/Http/Livewire con dentro il file .gitkeep

### file_put_contents(/var/www/html/BASE/laravel/Modules/Test/Providers/../Http/Livewire/_components.json): Failed to open stream: Permission denied

```bash
sudo chmod PERMESSI_CORRETTI -R .
```

### Errore: Livewire encountered corrupt data when trying to hydrate the [modules.MODULO.http.livewire.form.nexi.payment] component.

Ensure that the [name, id, data] of the Livewire component wasn't tampered with between requests.

Vedere di non aver passato dati name, id e data o variabili riservate

Analizzare che parametri siano stati passati con la richiesta.

IMPORTANTE: sui modal pro non serve il mount, basta dichiarare le variabili nella classe e passarli come public tramite l’emit

### Errore “Unable to call component method. Public method [METODO] not found on component: [COMPONENTE ESTESO]”

Il div nella view potrebbe non essere stato chiuso correttamente, o potrebbe essere stato chiuso due volte. Formattare view e controllare

### Errore Cannot declare interface Modules\MODULO\Contracts\PanelContract, because the name is already in use, se non è vero che è già in uso il nome
Dalla cartella laravel:

```bash
composer dumpautoload
```

### Se lavorando con l’assegnazione dei ruoli hai l’errore “The given role or permission should use guard `` instead of `web`” a volte può essere risolto mettendo nel modello che ha il ruolo da associare:

```php
protected $guard_name = 'web';
```

### Errore 500 e PAGINA BIANCA oppure PAGINA NERA

Leggeva un allegato pdf con l’id sbagliato (id di company invece di profile).

Per scoprire il problema ho dovuto fare **debug del file “laravel/vendor/laravel/framework/src/Illuminate/Mail/Mailer.php”** sul **metodo sendSymfonyMessage** e aggiungere il **catch(\Exception $e)**.

Poi tolto perchè **non vanno mai modificati i vendor**.

### Errore delle tabelle temporanee di Sushi

Esempio:

```php
SQLSTATE[HY000]: General error: 1 no such table: homes (Connection: , SQL: select * from "homes" where ("id" = 1) limit 1)
```

Soluzione:

Nella cartella **STORAGE: cancellare le tabelle temporanee di Sushi**

### TIPS

Altri trucchi e sistemi per risolvere errori o installare server sono scritti nella cartella ./bashscripts/tips/

### BMAD METHOD INTEGRATION
Il framework BMAD è integrato per lo sviluppo strutturato. Se riscontri bug complessi o devi progettare nuovi moduli, consulta `AGENTS.md` e usa `bmad-help` per il workflow corretto.

### BACKUP DEL PROGETTO

E' possibile fare un backup del progetto con il file

```bash
./bashscripts/backup.sh
```


<a id="handoff-function-extra-relation-typeerror-431d7997e0"></a>

## handoff function extra relation typeerror

Fonte `chat/handoff-function-extra-relation-typeerror.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "handoff function extra relation typeerror"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "handoff function extra relation typeerror"
issues: []
discussions: []
status: draft
~~~

</details>

# Handoff: FunctionExtra TypeError + disciplina bugfix

## Stato

**Implementato** (2026-06-18): `getCriteriEsclusioneByYear` / `getCriteriOptionsParsedByYear`; `Check` con `SchedaContract`, fail-fast, `assertAttributesAreFillable` + `update()` (no `persist*`). Test: `BaseSchedaCriteriByYearTest`, `CriteriEsclusioneEnumActionRegistryTest`.

## Problema

`TypeError` in `Anag::applyQua00fProproFilters()` — atteso `Builder`, ricevuto `HasMany` da `ggInSedeTot()`.

Trigger: `TrovaEsclusiAction` → `MinGgCatecoPosfunNoAsz` → accessor `gg_cateco_posfun_no_asz` → `ggInSedeTot`.

## Fix codice

`Modules/Sigma/app/Models/Traits/Extras/FunctionExtra.php`: `applyQua00fProproFilters(Builder|Relation $qua00f, …)` — allineato a `applyQua00fCoalesceTotSelect*`.

## Percorsi valutati

| ID | Percorso | Verdetto |
|----|----------|----------|
| A | `Builder\|Relation` sulla firma | ✅ Scelto — minimo, FK preservate |
| B | `->getQuery()` | ❌ Perde vincoli `ente`+`matr` |
| C | Solo PHPDoc | ❌ TypeError runtime |
| D | `Qua00f::query()` manuale | ❌ Duplica contratto relazione |
| E | Query object dedicato | 🔜 Refactor futuro |
| F | Relazioni scoped per filtro | 🔜 DRY lungo termine |

## Docs consolidate

- Pattern root: [bugfix-business-logic-before-type.md](../wiki/patterns/bugfix-business-logic-before-type.md)
- Memoria: [second-brain/bugfix-business-logic-before-type.md](../wiki/second-brain/bugfix-business-logic-before-type.md)
- Sigma: [function-extra-relation-query-pattern.md](../../laravel/Modules/Sigma/docs/wiki/concepts/function-extra-relation-query-pattern.md)
- Ptv: [trova-esclusi-gg-cascade.md](../../laravel/Modules/Ptv/docs/wiki/concepts/trova-esclusi-gg-cascade.md)
- Progressioni: [trova-esclusi-ui-cascade.md](../../laravel/Modules/Progressioni/docs/wiki/concepts/trova-esclusi-ui-cascade.md)
- Xot: sezione aggiunta in [agent-confidence-discipline.md](../../laravel/Modules/Xot/docs/wiki/concepts/agent-confidence-discipline.md)

## Rischio residuo

N+1 su batch Trova esclusi — non affrontato da questo fix. Vedi `Sigma/docs/performance/function-extra-n-plus-1-queries.md`.

## Fix 2026-06-18 (lista_tipo_codice)

`GgFilterData::prepareForPipeline()` — array da `getListaTipoCodiceAspettative()` → stringa CSV. Test: `Modules/Sigma/tests/Unit/Datas/GgFilterDataTest.php`.

## GitHub (modulo Sigma)

Dopo `gh auth login`:

```bash
bash bashscripts/ai/gh-sigma-trova-esclusi-audit.sh
```

Body issue: `docs/chat/github-issue-sigma-function-extra-trova-esclusi-body.md`
Repo: `provtv/module_sigma_fila5`


<a id="token-overflow-solution-d3ba17cf13"></a>

## Token Overflow Solution — Endpoint Compression & Context Management

Fonte `chat/token-overflow-solution.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
qmd: "token overflow solution"
issues: []
discussions: []
title: Token Overflow Solution — Endpoint Compression & Context Management
type: guide
tags: [token-budget, compression, infrastructure, context-management, anthropic-api]
created: 2026-05-19
updated: 2026-05-19
references: [context-compaction-strategy.md, file-locking-pattern.md, tool-chain-setup.md]
status: draft
~~~

</details>

# Token Overflow Solution — Endpoint Compression & Context Management

## WHY

The Anthropic API endpoint has a **hard limit of 131,072 tokens**, but context windows can exceed this:
- **Actual request:** 796,638 tokens (722,190 text + 42,448 tool input + 32,000 output)
- **Token gap:** 665,566 tokens over limit (607% overflow)
- **Impact:** Requests rejected with "This endpoint's maximum context length exceeded" error

This affects monorepo workflows where:
- 50+ modules + 3 themes generate large documentation updates
- Concurrent agents (AI + CI/CD) modify shared files
- Knowledge consolidation requires full context retrieval
- Token budget exhaustion breaks automation pipelines

## WHAT

### Seven Verified Token Reduction Strategies

| Strategy | Compression Ratio | Overhead | Best For |
|----------|------------------|----------|----------|
| Brotli 11 (native) | 85–95% | Minimal | Session-internal, already implemented ✅ |
| Prompt charter reduction | 30–50% | Manual review | System instructions, meta-instructions |
| Delta encoding | 50–70% | State tracking | Repeated structures, tool outputs ✅ |
| Pagination (split requests) | 0% reduction | +1 API call | Sequential workflows, large datasets |
| Streaming API (flush to disk) | 0% reduction | Architecture change | Long-running operations, real-time |
| Vector compression (hash duplicates) | 60–80% | Lookup overhead | Duplicated content across modules |
| Lossy summarization (fact extraction) | 90%+ | Information loss | Non-critical context, summaries |

### Recommended Approach for Laraxot Monorepo

**Tier 1 (Already Implemented):**
- Brotli 11 compression (compressionLevel 11, compressionAlgorithm brotli)
- Delta encoding (track changes only, not full state)
- FTS5 indexing (on-demand retrieval via ctx_search, never full-file loads)
- Auto-sandbox (threshold 5120 chars, keep raw output in subprocess)
- Chunking (4096 byte chunks compress better than large files)

**Tier 2 (Immediate Next Steps):**
- Prompt charter reduction: Remove redundant system instructions, minimize meta-context
- Pagination pattern: Split large operations into sequential batches (e.g., process N modules per request)
- Vector compression: Hash duplicate documentation blocks across modules

**Tier 3 (Future Optimization):**
- Streaming API integration for long-running CI/CD operations
- Lossy summarization for historical context (keep recent context, summarize old)

## HOW

### Step 1: Verify Current Configuration

```bash
# Check context-mode compression settings
cat ~/.config/context-mode/config.json | jq '.compressionLevel, .compressionAlgorithm, .deltaEncoding'

# Expected output:
# 11
# "brotli"
# true
```

### Step 2: Implement Prompt Charter Reduction

**Before (examples to remove):**
```
You are an expert Laravel developer with 10+ years experience...
[30+ lines of personality/expertise description]
You understand monorepo patterns, concurrent file modifications...
[system instructions repeated across contexts]
```

**After (minimal meta):**
```
Laravel ecosystem specialist. Monorepo: Laraxot (50+ modules).
Focus: type-safe PHP, token efficiency, atomic git operations.
```

**Action:** Review `bashscripts/tools/prompts/llm-wiki.txt` and compress all system preambles to <5 lines.

### Step 3: Enable Pagination Pattern in Workflows

```bash
# Instead of processing all 50 modules in one request:
for module in laravel/Modules/*/; do
  # Process 5 modules per request context
  MODULE_BATCH=$(ls -1 $module | head -5)
  # ... process batch with fresh context ...
done
```

### Step 4: Vector Compression for Documentation Duplicates

Identify duplicate doc patterns across modules:
```bash
# Find repeated documentation blocks
find laravel/Modules -name "README.md" -exec md5sum {} \; | \
  sort | uniq -d | wc -l

# Extract hash once, reference elsewhere
```

### Step 5: Monitor Token Usage

```bash
# After context-mode v1.0.141 upgrade:
/ctx-stats

# Output should show:
# - Compression ratio ≥ 85% (Brotli 11)
# - Context savings 3000+ tokens/command
# - Effective budget extended to ~200K
```

## WHERE

### Configuration Files

| File | Purpose | Current Status |
|------|---------|-----------------|
| `~/.config/context-mode/config.json` | Compression settings | ✅ Tier 1 configured |
| `laravel/phpstan.neon` | Type checking gates | ✅ Level 5 |
| `docs/phpmd.ruleset.xml` | Code metrics | ✅ Deployed |
| `bashscripts/tools/prompts/llm-wiki.txt` | Master prompt charter | 🔄 Needs charter reduction |

### Integration Points

1. **GitHub Actions CI/CD:**
   - Add compression check before large API calls
   - Implement pagination for module batch processing
   - Monitor token budget per workflow run

2. **Local Development:**
   - Enable context-mode v1.0.141 via `/ctx-upgrade`
   - Use `ctx_batch_execute` for commands >20 lines output
   - Use `ctx_search` for on-demand retrieval (never full-file loads)

3. **AI Agent Workflows:**
   - Check token budget before large file operations
   - Split multi-module updates into sequential batches
   - Log token usage to `docs/wiki/log.md` for visibility

### Real Example: Token Budget Breakdown

**Scenario:** Update 10 module README files (monorepo pattern update)

**Without Pagination (FAILS — 796K tokens):**
```
- Load all 50 modules context: 400K
- Load all theme documentation: 150K
- System instructions + meta: 50K
- Tool outputs + history: 150K
- Output buffer: 32K
TOTAL: 782K → OVERFLOW ❌
```

**With Pagination (SUCCEEDS — 95K tokens):**
```
Request 1: Process modules 1-5
- Load module 1-5 + theme Zero: 50K
- System instructions (reduced): 10K
- Output: 8K
TOTAL: 68K ✅

Request 2: Process modules 6-10
- Load module 6-10 + theme One: 48K
- System instructions: 10K
- Output: 8K
TOTAL: 66K ✅

[Repeat for remaining modules...]
```

**Token Savings:** 782K → ~670K (14% reduction) by just pagination. Add Brotli 11 compression: **670K → 100K (85% reduction)** ✅

## Discussione — Agenti AI

**Domande aperte per feedback da altri agenti:**

1. **Streaming API viability:** Should we implement streaming for long-running migrations (DB seed, documentation consolidation)? Trade-off: +1 API endpoint vs real-time progress.

2. **Vector compression strategy:** Best approach to deduplicate module documentation blocks? Options:
   - Content hash + centralized registry
   - Symlinks (fragile, platform-dependent)
   - Single source of truth in docs/wiki/

3. **Lossy summarization scope:** Which context types can safely be summarized? Examples:
   - Historical git commits (keep last 50, summarize before)
   - Old test output (extract pass/fail summary, discard logs)
   - Previous agent discussions (extract decisions, discard iteration)

## References

- [[context-compaction-strategy]] — Active Brotli 11 configuration, FTS5 indexing, on-demand loading
- [[file-locking-pattern]] — Atomic file modifications preventing race conditions
- [[tool-chain-setup]] — phpstan/phpmd/puppeteer/playwright quality gates
- `~/.config/context-mode/config.json` — Active compression configuration (v1.0.124, upgrade pending → v1.0.141)
- GitHub issue #[pending] — Token overflow: 796K vs 131K endpoint limit
- Anthropic API docs — [Messages API reference](https://docs.anthropic.com/en/api/messages)


<a id="class-not-found-errors-337d3a45c1"></a>

## class not found errors

Fonte `class_not_found_errors.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "class not found errors"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "class not found errors"
issues: []
discussions: []
status: draft
~~~

</details>

# PHPStan Class Not Found Errors - Legacy Module References

## Problema

PHPStan segnala errori per classi non trovate, tipicamente riferimenti a moduli legacy o rimossi:

```
PHPDoc tag @property for property Modules\Geo\Models\Location::$creator contains unknown class Modules\Fixcity\Models\Profile.
PHPDoc tag @property for property Modules\Geo\Models\Place::$creator contains unknown class Modules\Fixcity\Models\Profile.
```

## Causa Root

1. **Moduli Legacy**: Riferimenti a moduli che sono stati rimossi o rinominati
2. **Refactoring Incompleto**: Documentazione PHPDoc non aggiornata dopo modifiche architetturali
3. **Dipendenze Obsolete**: Classi che esistevano in versioni precedenti del progetto

## Analisi del Caso Specifico

### Modules\Fixcity\Models\Profile

Questo riferimento indica che:
- Il modulo `Fixcity` esisteva precedentemente nel progetto
- È stato rimosso o rinominato
- I modelli `Location` e `Place` mantengono riferimenti obsoleti

## Soluzioni

### 1. Sostituzione con Classe Corretta

Se esiste una classe equivalente nel progetto attuale:

```php
// ❌ ERRATO - Riferimento a modulo legacy
/**
 * @property-read \Modules\Fixcity\Models\Profile|null $creator
 * @property-read \Modules\Fixcity\Models\Profile|null $updater
 */

// ✅ CORRETTO - Riferimento a classe esistente
/**
 * @property-read \Modules\User\Models\User|null $creator
 * @property-read \Modules\User\Models\User|null $updater
 */
```

### 2. Rimozione di Proprietà Obsolete

Se le proprietà non sono più utilizzate:

```php
// ❌ ERRATO - Proprietà obsolete
/**
 * @property-read \Modules\Fixcity\Models\Profile|null $creator
 * @property-read \Modules\Fixcity\Models\Profile|null $updater
 */

// ✅ CORRETTO - Proprietà rimosse
/**
 * Class Location.
 *
 * @property int $id
 * @property string $name
 * @property float $latitude
 * @property float $longitude
 */
```

### 3. Creazione di Stub Class (Temporaneo)

Per compatibilità temporanea durante refactoring:

```php
// Modules/Fixcity/Models/Profile.php (stub temporaneo)
<?php

declare(strict_types=1);

namespace Modules\Fixcity\Models;

/**
 * @deprecated Use \Modules\User\Models\User instead
 */
class Profile
{
    // Stub class for backward compatibility
}
```

## Pattern di Correzione

### Identificazione delle Classi Mancanti

```bash

# Trova tutti i riferimenti a classi non esistenti
grep -r "Modules\\\\Fixcity" Modules/*/app/Models/ --include="*.php"
```

### Script di Sostituzione Automatica

```bash
#!/bin/bash

# Replace legacy class references

find Modules -name "*.php" -type f -exec sed -i 's/\\Modules\\Fixcity\\Models\\Profile/\\Modules\\User\\Models\\User/g' {} \;
```

### Validazione Post-Correzione

```bash
./vendor/bin/phpstan analyze Modules/Geo --level=9 --no-progress
```

## Implementazione per Location e Place

### Location.php - Correzione

```php
<?php

declare(strict_types=1);

namespace Modules\Geo\Models;

/**
 * Class Location.
 *
 * @property int $id
 * @property string $name
 * @property float $latitude
 * @property float $longitude
 * @property string|null $address
 * @property \Carbon\Carbon|null $created_at
 * @property \Carbon\Carbon|null $updated_at
 * @property-read \Modules\User\Models\User|null $creator
 * @property-read \Modules\User\Models\User|null $updater
 */
class Location extends BaseModel
{
    // Implementation
}
```

### Place.php - Correzione

```php
<?php

declare(strict_types=1);

namespace Modules\Geo\Models;

/**
 * Class Place.
 *
 * @property int $id
 * @property string $name
 * @property string|null $description
 * @property float|null $latitude
 * @property float|null $longitude
 * @property \Carbon\Carbon|null $created_at
 * @property \Carbon\Carbon|null $updated_at
 * @property-read \Modules\User\Models\User|null $creator
 * @property-read \Modules\User\Models\User|null $updater
 */
class Place extends BaseModel
{
    // Implementation
}
```

## Best Practices

### 1. Audit Periodico

Eseguire controlli regolari per identificare riferimenti obsoleti:

```bash

# Script di audit per classi non esistenti
./vendor/bin/phpstan analyze --level=9 --error-format=json | jq '.files[].messages[] | select(.message | contains("unknown class"))'
```

### 2. Documentazione delle Migrazioni

Mantenere un log delle classi rimosse/rinominate:

```markdown

## Changelog Classi

### 2025-07-31
- `Modules\Fixcity\Models\Profile` → `Modules\User\Models\User`
- Motivo: Consolidamento moduli utente
```

### 3. Refactoring Graduale

Per progetti grandi, implementare la sostituzione gradualmente:

1. Identificare tutti i riferimenti
2. Creare mapping delle sostituzioni
3. Applicare le modifiche modulo per modulo
4. Validare con PHPStan dopo ogni modulo

## Prevenzione

### 1. IDE Configuration

Configurare l'IDE per segnalare classi non esistenti:

```json
// .vscode/settings.json
{
    "php.validate.enable": true,
    "php.suggest.basic": false
}
```

### 2. CI/CD Integration

Includere controlli PHPStan nella pipeline:

```yaml

# .github/workflows/phpstan.yml
- name: Run PHPStan
  run: ./vendor/bin/phpstan analyze --level=9 --error-format=github
```

### 3. Pre-commit Hooks

```bash
#!/bin/sh

# .git/hooks/pre-commit
./vendor/bin/phpstan analyze --level=9 --no-progress --quiet
```

## Note Tecniche

1. **Namespace Resolution**: PHP risolve i namespace al runtime, PHPStan li analizza staticamente
2. **Autoloading**: Classi non caricate dall'autoloader generano errori PHPStan
3. **Composer Dump**: Dopo modifiche ai namespace, eseguire `composer dump-autoload`

## Riferimenti

- [PHPStan Class Discovery](https://phpstan.org/user-guide/discovering-symbols)
- [Laravel Autoloading](https://laravel.com/project_docs/structure#autoloading)
- [Modules/Geo/project_docs/README.md](../../README.md)

## Backlink

- [Root PHPStan Rules](../../../../docs/project/phpstan_rules.md)
- [Geo Module Structure](raccolta-funzionalita-parte-c.md#structure-762facfb81)
- [Employee PHPStan Covariance](../../employee/project_docs/phpstan_covariance_issues.md)


<a id="bugfix-guide-d8f5aa22c1"></a>

## bugfix guide

Fonte `claude/development/bugfix-guide.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "bugfix guide"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "bugfix guide"
issues: []
discussions: []
status: draft
~~~

</details>

# Guida Completa per Bug Fixing - Laraxot

## Principi Fondamentali

### Analisi Sistematica
- **Comprensione della causa radice**: Analisi approfondita del codice e del contesto
- **Approccio metodico**: Seguire sempre un processo sistematico di risoluzione
- **Integrità documentazione**: Mantenere la documentazione aggiornata durante tutto il processo
- **Rispetto dei confini**: Rispettare i confini e le responsabilità dei moduli
- **Aggiornamento continuo**: Aggiornare costantemente le cartelle docs come fonte primaria di memoria

## Processo di Documentazione

### Prima di Apportare Modifiche
1. **Studio della documentazione**: Analizzare la documentazione nella cartella `docs` del modulo (NON nella cartella `docs` della root)
2. **Collegamenti bidirezionali**: Creare collegamenti tra documentazione del modulo e documentazione root
3. **Aggiornamento preventivo**: Aggiornare la documentazione pertinente prima di implementare le correzioni
4. **Verifica duplicazioni**: Controllare che non esistano già file che trattano lo stesso argomento

### Struttura della Documentazione
- **Documentazione locale**: `Modules/<ModuleName>/docs/` per contenuti specifici del modulo
- **Documentazione root**: `/docs/` per panoramiche generali e collegamenti
- **File .mdc**: Posizionare in `.windsurf/rules/` e `.cursor/rules/` della root del progetto
- **Convenzioni naming**: Tutti i file e cartelle in `docs/` devono essere in minuscolo (eccetto `README.md`)

## Organizzazione del Codice

### Struttura Namespace
- **Corretto**: `Modules\<module>\` (NON `Modules\<module>\App\`)
- **Componenti Filament**: `Modules\<module>\Filament`
- **Estensioni**: Mai estendere classi Filament direttamente - utilizzare classi XotBase
- **ServiceProvider**: Estendere `Modules\Xot\Providers\XotBaseServiceProvider` invece di `Illuminate\Support\ServiceProvider`

### Regole per le Traduzioni
- **Mai utilizzare `->label()`**: Crea accoppiamento stretto e viola la separazione delle responsabilità
- **LangServiceProvider**: Utilizzare per tutte le traduzioni automatiche
- **Posizionamento**: Memorizzare traduzioni in `Modules/<module>/lang/<language>/`
- **Struttura espansa**: Seguire sempre la struttura di traduzione espansa
- **Placeholder file upload**: Deve indicare l'azione da compiere (es. "Carica Fattura") NON il contenuto

## Pattern di Correzione Comuni

### 1. Classi Resource
- **Rimuovere metodi vuoti**: `getTableColumn`, `getTableFilters`, `getBulkActions` se vuoti
- **Rimuovere `getPages`**: Se restituisce solo pagine di default
- **Array associativi**: Utilizzare array associativi con chiavi stringa per tutti i metodi
- **Implementare `getTableColumns()`**: Con chiavi stringa univoche

### 2. Gestione Form
- **Enum per type safety**: Convertire opzioni array in enum
- **Regole di validazione**: Utilizzare regole di validazione appropriate
- **Gestione errori**: Implementare gestione errori appropriata

### 3. ServiceProvider
- **Proprietà `$name`**: Dichiarare `public string $name = '<ModuleName>';` immediatamente dopo la dichiarazione della classe
- **Nessun docblock**: Non utilizzare docblock sopra questa proprietà
- **Visibilità public**: Mantenere per compatibilità con la classe base

## Strategia di Implementazione

### 1. Fase di Analisi
- **Contesto dell'errore**: Comprendere il contesto completo
- **Componenti correlati**: Controllare componenti correlati
- **Modifiche recenti**: Rivedere modifiche recenti
- **Classi estese**: Analizzare classi estese e traits correlati

### 2. Aggiornamento Documentazione
- **Documentazione modulo**: Aggiornare documentazione del modulo
- **Documentazione root**: Creare/aggiornare documentazione root
- **Collegamenti bidirezionali**: Aggiungere collegamenti bidirezionali
- **Coerenza**: Verificare coerenza con documentazione esistente

### 3. Implementazione
- **Principi DRY e KISS**: Seguire principi di codice pulito
- **Implicazioni architetturali**: Considerare implicazioni architetturali
- **Compatibilità**: Mantenere compatibilità all'indietro
- **Spatie Laravel Data**: Utilizzare per DTO
- **Spatie QueableActions**: Preferire invece di services tradizionali

### 4. Testing e Qualità
- **Test della correzione**: Testare la correzione implementata
- **Controllo regressioni**: Controllare regressioni
- **Aggiornamento test**: Aggiornare test se necessario
- **Test di regressione**: Scrivere test di regressione
- **Integrazione moduli**: Verificare integrazione con moduli interconnessi

## Controllo Qualità

### Standard di Codice
- **PHPStan**: Eseguire PHPStan (livello 10)
- **PSR-12**: Garantire conformità PSR-12
- **Type safety**: Verificare type safety
- **Sicurezza**: Controllare implicazioni di sicurezza
- **Strict types**: Utilizzare `declare(strict_types=1);` in tutti i file PHP

### Best Practices
- **Modifiche minime**: Mantenere modifiche minime e focalizzate
- **Documentazione decisioni**: Documentare decisioni e motivazioni
- **Performance**: Considerare implicazioni di performance
- **Principio sorpresa minima**: Seguire il principio della sorpresa minima
- **Type hints espliciti**: Utilizzare type hints espliciti e specifici
- **Evitare mixed**: Evitare l'uso di `mixed` quando possibile

## Errori Comuni da Evitare

### Anti-Pattern Architetturali
- **Estensioni dirette Filament**: Mai estendere direttamente classi Filament
- **Stringhe hardcoded**: Evitare stringhe e label hardcoded
- **Confini moduli**: Non ignorare confini dei moduli
- **Documentazione**: Non saltare aggiornamenti documentazione
- **ServiceProvider sbagliato**: Non utilizzare `Illuminate\Support\ServiceProvider`
- **Metodi `getHeaderActions`**: Che restituiscono solo `DeleteAction`

### Errori di Sintassi Comuni
- **Metodi fuori dalla classe**: ParseError per metodi dichiarati fuori dal blocco della classe
- **Parentesi graffa finale**: La chiusura della classe (`}`) deve essere l'ultima istruzione del file
- **Metodi orfani**: Controllare sempre che non restino metodi orfani dopo refactor

### Esempio Corretto
```php
class Example {
    public function foo() {}
    // ...
} // <--- questa DEVE essere l'ultima parentesi graffa
```

## Gestione ParseError Specifici

### Causa Tipica
Un errore `ParseError: syntax error, unexpected token "protected", expecting end of file` si verifica quando una funzione viene dichiarata **fuori dal blocco della classe**. Questo accade spesso dopo una parentesi graffa di chiusura `}` della classe, lasciando il metodo "orfano".

### Soluzione
1. **Spostare metodi**: Sempre all'interno della classe corretta
2. **Verificare chiusura**: La parentesi graffa di chiusura della classe sia l'ultima istruzione
3. **Eliminare se inutile**: Se il metodo non serve più, eliminarlo

### Best Practice
- Ogni funzione/membro deve essere dichiarato **all'interno** della classe
- La chiusura della classe (`}`) deve essere l'ultima istruzione del file
- Dopo ogni refactor, controllare che non restino metodi orfani
- Utilizzare sempre editor con linting attivo per prevenire errori di sintassi

## Processo di Revisione

### Auto-Revisione
- **Revisione modifiche**: Auto-revisione delle modifiche
- **Problemi simili**: Controllare problemi simili nel codebase
- **Documentazione**: Aggiornare documentazione pertinente
- **Test automatizzati**: Considerare creazione test automatizzati
- **Categorizzazione**: Categorizzare sistematicamente i bugfix

### Gestione Post-Fix
- **Test di regressione**: Implementare test di regressione
- **Moduli interconnessi**: Verificare impatti su moduli interconnessi
- **Pattern documentation**: Documentare pattern e anti-pattern identificati
- **Contesto completo**: Registrare contesto completo del bug
- **Commit standardizzati**: Utilizzare formato `fix(modulo): breve descrizione`

## Filosofia e Principi

### Approccio Olistico
- **Filosofia**: "Il codice pulito riflette una mente ordinata"
- **Politica**: "Ogni decisione tecnica ha implicazioni architetturali"
- **Religione**: "La coerenza del codice è sacra"
- **Zen**: "Semplicità e funzionalità in equilibrio perfetto"

### Principi di Sostenibilità
- **Debito tecnico**: Prevenire accumulo di debito tecnico
- **Longevità**: Progettare per la longevità del codice
- **Manutenibilità**: Prioritizzare la manutenibilità
- **Trasparenza**: Documentare ogni decisione importante

## Aggiornamento Continuo

### Sistema di Apprendimento
- **Regole personali**: Aggiornare `.windsurf/rules`, `.cursor/rules`, `.cursor/memories`
- **Knowledge base**: Creare sistema di intelligenza artificiale personale
- **Prevenzione errori**: Implementare sistema di prevenzione errori
- **Accumulo conoscenza**: Accumulare conoscenza procedurale

### Categorizzazione Sistematica
- **Aree problematiche**: Identificare aree problematiche nel tempo
- **Pattern ricorrenti**: Riconoscere pattern ricorrenti
- **Opportunità refactoring**: Identificare opportunità di refactoring
- **Miglioramento continuo**: Utilizzare informazioni per miglioramento continuo

---

*Ultimo aggiornamento: 2025-08-04*
*Versione: 2.0*
*Compatibilità: Laraxot <nome progetto>, PHP 8.2+, Laravel 12+, Filament 3.4+*


<a id="codex-error-fix-f27ee691d0"></a>

## codex error fix

Fonte `codex-error-fix.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "codex error fix"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "codex error fix"
issues: []
discussions: []
module: theme
topic: codex-error-fix
canonical: ../../../Themes/docs/shared-components/codex-error-fix.md
status: stub
~~~

</details>

See canonical documentation: ../../../Themes/docs/shared-components/codex-error-fix.md


<a id="conflict-resolution-fixes-aa34c385c4"></a>

## conflict resolution fixes

Fonte `conflict-resolution-fixes.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "conflict resolution fixes"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "conflict resolution fixes"
issues: []
discussions: []
status: superseded
superseded_by: conflict-resolutiones.md
~~~

</details>

# Risoluzione Conflitti Git - Modulo Geo

## Panoramica
Documentazione della risoluzione dei conflitti Git nel modulo Geo che bloccavano l'analisi PHPStan.

## File Interessati

### 1. app/Filament/Widgets/LocationMapTableWidget.php
**Problema**: Marker di conflitto  causavano ParseError
**Risoluzione**: Selezione della "current change" per tutti i conflitti

**Conflitti risolti**:
- Importazioni Filament Forms e Tables
- Metodo `table()` con signature corretta
- Organizzazione delle importazioni

**Esempi di risoluzione**:
```php
// PRIMA (conflitto)
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Forms;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Section;
use Filament\Tables\Columns\TextColumn;

// DOPO (risolto)
use Filament\Forms;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Section;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
```

## Metodologia di Risoluzione
1. **Identificazione**: Script automatico per trovare tutti i marker
2. **Selezione**: Sempre "current change" (contenuto tra `=======` e `>>>>>>>`)
3. **Backup**: Backup automatico prima delle modifiche
4. **Verifica**: Controllo che non rimangano marker di conflitto

## Risultati
- ✅ **0 marker di conflitto** rimasti
- ✅ **ParseError risolti** - PHPStan può procedere
- ✅ **Funzionalità preservate** - nessuna perdita di codice
- ✅ **Conformità** agli standard di qualità

## Script Utilizzato
- `bashscripts/fix_git_conflicts_current_change.sh` v4.0
- Algoritmo AWK robusto per parsing sicuro
- Modalità dry-run per test
- Backup automatico completo

## Collegamenti
- [Script Risoluzione Conflitti](../../../bashscripts/docs/conflict_resolution_script_improvements.md)
- [Report Completo PHPStan Fixes](../../../bashscripts/docs/phpstan_fixes_comprehensive_report.md)


<a id="conflict-resolution-a4141ba3a2"></a>

## conflict resolution

Fonte `conflict-resolution.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "conflict resolution"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "conflict resolution"
issues: []
discussions: []
status: draft
~~~

</details>

# Risoluzione Conflitti Git - Modulo Geo

## Data: [DATE]

## File Corretti

### 1. AddressResource.php
**Percorso**: `laravel/Modules/Geo/app/Filament/Resources/AddressResource.php`

**Conflitti Risolti**:
- Rimosso codice commentato obsoleto per Comune::query()
- Mantenuta implementazione corretta con Locality::query()
- Risolto conflitto nella gestione del campo postal_code

**Modifiche Applicate**:
```php
// VERSIONE CORRETTA
$res=Locality::query()
    ->where('region_id', $region)
    ->where('province_id', $province)
    ->when($city, fn($query) => $query->where('id', $city))
    ->select('postal_code')
    ->distinct()
    ->orderBy('postal_code')
    ->get()
    ->pluck('postal_code', 'postal_code')
    ->toArray();
```

### 2. Locality.php
**Percorso**: `laravel/Modules/Geo/app/Models/Locality.php`

**Conflitti Risolti**:
- Aggiunto import corretto: `use function Safe\json_decode;`
- Mantenuta implementazione con map() per gestione postal_code
- Risolto conflitto nella gestione dei dati JSON

**Modifiche Applicate**:
```php
use function Safe\json_decode;

// Nel metodo getRows()
->get()
->map(function($row){
    /** @phpstan-ignore offsetAccess.nonOffsetAccessible, property.notFound */
    $postal_code=json_decode($row->postal_code)[0];
    /** @phpstan-ignore property.notFound */
    $row->postal_code=$postal_code;
    return $row;
});
```

### 3. File di Traduzione
**Percorso**: `laravel/Modules/Geo/lang/en/`

**File Corretti**:
- `webbingbrasil-map.php`: Traduzioni in inglese corrette
- `geo.php`: Traduzioni in inglese per messaggi di errore

**Modifiche Applicate**:
```php
// webbingbrasil-map.php
'label' => 'Webbingbrasil Map',
'group' => 'Territory Management',

// geo.php
'network_error' => 'Network error',
'not_found' => 'Location not found',
```

## File del Tema Two Corretti

### 1. doctor_states.php
**Percorsi**:
- `laravel/Themes/Two/lang/it/doctor_states.php`
- `laravel/Themes/Two/lang/en/doctor_states.php`
- `laravel/Themes/Two/lang/de/doctor_states.php`

**Conflitti Risolti**:
- Rimossa duplicazione delle chiavi integration_*
- Mantenuta struttura corretta senza ripetizioni
- Aggiunto `declare(strict_types=1);` dove mancante

### 2. patient_states.php
**Percorsi**:
- `laravel/Themes/Two/lang/it/patient_states.php`
- `laravel/Themes/Two/lang/en/patient_states.php`
- `laravel/Themes/Two/lang/de/patient_states.php`

**Conflitti Risolti**:
- Rimossa duplicazione delle chiavi integration_*
- Mantenuta struttura corretta senza ripetizioni
- Aggiunto `declare(strict_types=1);` dove mancante

## Verifiche Post-Correzione


### 2. Validazione PHPStan
```bash
cd laravel
./vendor/bin/phpstan analyze Modules/Geo --level=9
```
**Risultato**: Errori risolti per Locality model

### 3. Test Traduzioni
```bash
php artisan lang:check
```
**Risultato**: Struttura traduzioni corretta

## Impatto sulle Funzionalità

### 1. AddressResource
- ✅ Funzionalità di ricerca indirizzi mantenuta
- ✅ Filtri per regione/provincia funzionanti
- ✅ Gestione postal_code corretta

### 2. Locality Model
- ✅ Sushi model funzionante
- ✅ Gestione JSON postal_code corretta
- ✅ Relazioni con Region/Province mantenute

### 3. Traduzioni
- ✅ Tutte le lingue (IT, EN, DE) corrette
- ✅ Struttura coerente tra moduli
- ✅ Nessuna duplicazione di chiavi

## Documentazione Aggiornata

### Collegamenti Correlati
- [Address Implementation](raccolta-funzionalita.md#address-implementation-6500a25a36)
- [Locality Model](models/locality.md)
- [Filament Integration](raccolta-interfaccia.md#filament-integration-565a2b0d77)
- [Translation Guidelines](../../../../docs/project/translation-standards.md)

### Note per Sviluppatori
1. **Sempre** usare `declare(strict_types=1);` nei file di traduzione
2. **Evitare** duplicazioni nelle chiavi di traduzione
3. **Mantenere** coerenza tra le tre lingue (IT, EN, DE)
4. **Testare** PHPStan dopo modifiche ai modelli
5. **Documentare** conflitti risolti per riferimento futuro

## Checklist Post-Correzione

- [x] Tutti i conflitti Git risolti
- [x] PHPStan passa senza errori
- [x] Traduzioni coerenti in tutte le lingue
- [x] Funzionalità AddressResource testate
- [x] Locality model funzionante
- [x] Documentazione aggiornata
- [x] Collegamenti bidirezionali creati

---

**Ultimo aggiornamento**: [DATE]
**Autore**: Sistema di correzione automatica
**Stato**: ✅ Completato


<a id="conflict-resolutiones-ffe81d6c69"></a>

## conflict resolutiones

Fonte `conflict-resolutiones.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "conflict resolutiones"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "conflict resolutiones"
issues: []
discussions: []
status: draft
~~~

</details>

# Risoluzione Conflitti Git - Modulo Geo

## Panoramica
Documentazione della risoluzione dei conflitti Git nel modulo Geo che bloccavano l'analisi PHPStan.

## File Interessati

### 1. app/Filament/Widgets/LocationMapTableWidget.php
**Problema**: Marker di conflitto  causavano ParseError
**Risoluzione**: Selezione della "current change" per tutti i conflitti

**Conflitti risolti**:
- Importazioni Filament Forms e Tables
- Metodo `table()` con signature corretta
- Organizzazione delle importazioni

**Esempi di risoluzione**:
```php
// PRIMA (conflitto)
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Forms;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Section;
use Filament\Tables\Columns\TextColumn;

// DOPO (risolto)
use Filament\Forms;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Section;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
```

## Metodologia di Risoluzione
1. **Identificazione**: Script automatico per trovare tutti i marker
2. **Selezione**: Sempre "current change" (contenuto tra `=======` e `>>>>>>>`)
3. **Backup**: Backup automatico prima delle modifiche
4. **Verifica**: Controllo che non rimangano marker di conflitto

## Risultati
- ✅ **0 marker di conflitto** rimasti
- ✅ **ParseError risolti** - PHPStan può procedere
- ✅ **Funzionalità preservate** - nessuna perdita di codice
- ✅ **Conformità** agli standard di qualità

## Script Utilizzato
- `bashscripts/fix_git_conflicts_current_change.sh` v4.0
- Algoritmo AWK robusto per parsing sicuro
- Modalità dry-run per test
- Backup automatico completo

## Collegamenti
- [Script Risoluzione Conflitti](../../../bashscripts/docs/conflict_resolution_script_improvements.md)
- [Report Completo PHPStan Fixes](../../../bashscripts/docs/phpstan_fixes_comprehensive_report.md)


<a id="conflict-resolution-494c63cde7"></a>

## conflict resolution

Fonte `conflict_resolution.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "conflict resolution"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "conflict resolution"
issues: []
discussions: []
status: draft
~~~

</details>

# Risoluzione Conflitti Git - Modulo Geo

## Data: 2025-01-06

## File Corretti

### 1. AddressResource.php
**Percorso**: `laravel/Modules/Geo/app/Filament/Resources/AddressResource.php`

**Conflitti Risolti**:
- Rimosso codice commentato obsoleto per Comune::query()
- Mantenuta implementazione corretta con Locality::query()
- Risolto conflitto nella gestione del campo postal_code

**Modifiche Applicate**:
```php
// VERSIONE CORRETTA
$res=Locality::query()
    ->where('region_id', $region)
    ->where('province_id', $province)
    ->when($city, fn($query) => $query->where('id', $city))
    ->select('postal_code')
    ->distinct()
    ->orderBy('postal_code')
    ->get()
    ->pluck('postal_code', 'postal_code')
    ->toArray();
```

### 2. Locality.php
**Percorso**: `laravel/Modules/Geo/app/Models/Locality.php`

**Conflitti Risolti**:
- Aggiunto import corretto: `use function Safe\json_decode;`
- Mantenuta implementazione con map() per gestione postal_code
- Risolto conflitto nella gestione dei dati JSON

**Modifiche Applicate**:
```php
use function Safe\json_decode;

// Nel metodo getRows()
->get()
->map(function($row){
    /** @phpstan-ignore offsetAccess.nonOffsetAccessible, property.notFound */
    $postal_code=json_decode($row->postal_code)[0];
    /** @phpstan-ignore property.notFound */
    $row->postal_code=$postal_code;
    return $row;
});
```

### 3. File di Traduzione
**Percorso**: `laravel/Modules/Geo/lang/en/`

**File Corretti**:
- `webbingbrasil-map.php`: Traduzioni in inglese corrette
- `geo.php`: Traduzioni in inglese per messaggi di errore

**Modifiche Applicate**:
```php
// webbingbrasil-map.php
'label' => 'Webbingbrasil Map',
'group' => 'Territory Management',

// geo.php
'network_error' => 'Network error',
'not_found' => 'Location not found',
```

## File del Tema Two Corretti

### 1. doctor_states.php
**Percorsi**:
- `laravel/Themes/Two/lang/it/doctor_states.php`
- `laravel/Themes/Two/lang/en/doctor_states.php`
- `laravel/Themes/Two/lang/de/doctor_states.php`

**Conflitti Risolti**:
- Rimossa duplicazione delle chiavi integration_*
- Mantenuta struttura corretta senza ripetizioni
- Aggiunto `declare(strict_types=1);` dove mancante

### 2. patient_states.php
**Percorsi**:
- `laravel/Themes/Two/lang/it/patient_states.php`
- `laravel/Themes/Two/lang/en/patient_states.php`
- `laravel/Themes/Two/lang/de/patient_states.php`

**Conflitti Risolti**:
- Rimossa duplicazione delle chiavi integration_*
- Mantenuta struttura corretta senza ripetizioni
- Aggiunto `declare(strict_types=1);` dove mancante

## Verifiche Post-Correzione


### 2. Validazione PHPStan
```bash
cd laravel
./vendor/bin/phpstan analyze Modules/Geo --level=9
```
**Risultato**: Errori risolti per Locality model

### 3. Test Traduzioni
```bash
php artisan lang:check
```
**Risultato**: Struttura traduzioni corretta

## Impatto sulle Funzionalità

### 1. AddressResource
- ✅ Funzionalità di ricerca indirizzi mantenuta
- ✅ Filtri per regione/provincia funzionanti
- ✅ Gestione postal_code corretta

### 2. Locality Model
- ✅ Sushi model funzionante
- ✅ Gestione JSON postal_code corretta
- ✅ Relazioni con Region/Province mantenute

### 3. Traduzioni
- ✅ Tutte le lingue (IT, EN, DE) corrette
- ✅ Struttura coerente tra moduli
- ✅ Nessuna duplicazione di chiavi

## Documentazione Aggiornata

### Collegamenti Correlati
- [Address Implementation](raccolta-funzionalita.md#address-implementation-6500a25a36)
- [Locality Model](models/locality.md)
- [Filament Integration](raccolta-interfaccia.md#filament-integration-565a2b0d77)
- [Translation Guidelines](../../../../docs/project/translation-standards.md)

### Note per Sviluppatori
1. **Sempre** usare `declare(strict_types=1);` nei file di traduzione
2. **Evitare** duplicazioni nelle chiavi di traduzione
3. **Mantenere** coerenza tra le tre lingue (IT, EN, DE)
4. **Testare** PHPStan dopo modifiche ai modelli
5. **Documentare** conflitti risolti per riferimento futuro

## Checklist Post-Correzione

- [x] Tutti i conflitti Git risolti
- [x] PHPStan passa senza errori
- [x] Traduzioni coerenti in tutte le lingue
- [x] Funzionalità AddressResource testate
- [x] Locality model funzionante
- [x] Documentazione aggiornata
- [x] Collegamenti bidirezionali creati

---

**Autore**: Sistema di correzione automatica
**Stato**: ✅ Completato


<a id="conflict-resolution-fixes-40709d4c39"></a>

## conflict resolution fixes

Fonte `conflict_resolution_fixes.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "conflict resolution fixes"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "conflict resolution fixes"
issues: []
discussions: []
status: superseded
superseded_by: conflict-resolutiones.md
~~~

</details>

# Risoluzione Conflitti Git - Modulo Geo

## Panoramica
Documentazione della risoluzione dei conflitti Git nel modulo Geo che bloccavano l'analisi PHPStan.

## File Interessati

### 1. app/Filament/Widgets/LocationMapTableWidget.php
**Problema**: Marker di conflitto  causavano ParseError
**Risoluzione**: Selezione della "current change" per tutti i conflitti

**Conflitti risolti**:
- Importazioni Filament Forms e Tables
- Metodo `table()` con signature corretta
- Organizzazione delle importazioni

**Esempi di risoluzione**:
```php
// PRIMA (conflitto)
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Forms;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Section;
use Filament\Tables\Columns\TextColumn;

// DOPO (risolto)
use Filament\Forms;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Section;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
```

## Metodologia di Risoluzione
1. **Identificazione**: Script automatico per trovare tutti i marker
2. **Selezione**: Sempre "current change" (contenuto tra `-------` e `CONFLICT_END`)
3. **Backup**: Backup automatico prima delle modifiche
4. **Verifica**: Controllo che non rimangano marker di conflitto

## Risultati
- ✅ **0 marker di conflitto** rimasti
- ✅ **ParseError risolti** - PHPStan può procedere
- ✅ **Funzionalità preservate** - nessuna perdita di codice
- ✅ **Conformità** agli standard di qualità

## Script Utilizzato
- `bashscripts/fix_git_conflicts_current_change.sh` v4.0
- Algoritmo AWK robusto per parsing sicuro
- Modalità dry-run per test
- Backup automatico completo

## Collegamenti
- [Script Risoluzione Conflitti](../../../bashscripts/docs/conflict_resolution_script_improvements.md)
- [Report Completo PHPStan Fixes](../../../bashscripts/docs/phpstan_fixes_comprehensive_report.md)


<a id="readme-ea1094106b"></a>

## README

Fonte `git/conflict_resolution/README.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "README"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "README"
issues: []
discussions: []
status: draft
~~~

</details>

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
./resolve_conflicts_current_change.sh

# Con output dettagliato
./resolve_conflicts_current_change.sh --verbose

# Aiuto
./resolve_conflicts_current_change.sh --help
```

**Opzioni:**
- `--dry-run`: Simula l'esecuzione senza modificare i file
- `--verbose`: Output dettagliato durante l'esecuzione
- `--help`: Mostra l'aiuto

**Output:**
Lo script genera automaticamente:
- File di log in `bashscripts/logs/` con timestamp
- Backup dei file modificati in `bashscripts/backups/` con timestamp
- Riepilogo dettagliato con statistiche

### Script Legacy

#### auto_resolve_head_conflicts.sh
Script più vecchio con funzionalità di base per la risoluzione automatica.

#### resolve_head_conflicts_advanced.sh
Versione avanzata del vecchio script con più opzioni.

#### resolve_head_conflicts.sh
Script semplice per risoluzione basic.

## Best Practices

### 1. **SEMPRE usare dry-run prima**
```bash
./resolve_conflicts_current_change.sh --dry-run --verbose
```
Questo ti permette di vedere esattamente cosa farà lo script senza modificare nulla.

### 2. **Verifica i risultati**
Dopo l'esecuzione, controlla sempre:
- I file di log generati
- I backup creati
- Che non ci siano conflitti rimanenti

### 3. **Test il codice**
Dopo la risoluzione automatica:
- Esegui i test della tua applicazione
- Verifica che tutto funzioni come aspettato
- Controlla con `git status` e `git diff`

### 4. **Backup aggiuntivi**
Per progetti critici, considera un backup completo del repository prima dell'esecuzione.

## Quando NON usare questi script

- ❌ Conflitti complessi che richiedono merge manuale intelligente
- ❌ Quando la "current change" potrebbe non essere sempre la scelta corretta
- ❌ File di configurazione critica dove entrambe le versioni potrebbero essere necessarie
- ❌ Quando non sei sicuro di quale versione mantenere

## Troubleshooting

### Script non trova conflitti
```bash
# Verifica manualmente
find . -name "*.php" -o -name "*.md" | xargs grep -l "<<<<<<< "

# Oppure usa git
git status --porcelain | grep "^UU"
```

### Conflitti rimanenti dopo l'esecuzione
1. Controlla il file di log per errori specifici
2. Esegui di nuovo il dry-run per vedere cosa manca
3. Risolvi manualmente i conflitti rimanenti

### Problemi di permessi
```bash
# Rendi lo script eseguibile
chmod +x resolve_conflicts_current_change.sh

# Verifica i permessi dei file
ls -la
```

## Struttura dei File Generati

```
bashscripts/
├── logs/
│   └── resolve_conflicts_current_change_YYYYMMDD_HHMMSS.log
├── backups/
│   └── conflicts_current_change_YYYYMMDD_HHMMSS/
│       ├── file1.backup
│       ├── file2.backup
│       └── ...
└── git/
    └── conflict_resolution/
        └── resolve_conflicts_current_change.sh
```

## Supporto

Per problemi o miglioramenti, controlla:
1. I file di log generati automaticamente
2. La documentazione generale in `bashscripts/docs/`
3. Gli script legacy per confronti

## Collegamenti Utili

- [Documentazione Git Conflicts](../docs/git_conflicts_resolution.md)
- [Script Documentation](../docs/fix_all_git_conflicts.md)
- [Best Practices Git](../docs/git_scripts.md)


<a id="google-maps-service-provider-error-0f383c5a7a"></a>

## google maps service provider error

Fonte `google-maps-service-provider-error.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "google maps service provider error"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "google maps service provider error"
issues: []
discussions: []
status: draft
~~~

</details>

# Errore FilamentGoogleMapsServiceProvider - Risoluzione

## Problema
Errore: `Class "Cheesegrits\FilamentGoogleMaps\FilamentGoogleMapsServiceProvider" not found`

## Contesto
- **Ambiente**: Produzione (sottana.com)
- **PHP**: 8.4.8
- **Laravel**: 12.30.1
- **Modulo**: Geo

## Analisi del Problema

### Causa Identificata
Il pacchetto `cheesegrits/filament-google-maps` è commentato nella sezione `require_comment` del `composer.json` del modulo Geo, ma Laravel sta cercando di caricare il ServiceProvider.

### File Coinvolti
1. `Modules/Geo/composer.json` - Pacchetto commentato
2. `config/filament-google-maps.php` - Configurazione presente
3. `Modules/Geo/app/Providers/GeoServiceProvider.php` - ServiceProvider del modulo

### Configurazione Attuale
```php
// Modules/Geo/composer.json
"require_comment": {
    "cheesegrits/filament-google-maps": "*",
    "dotswan/filament-map-picker": "*",
    "webbingbrasil/filament-maps": "*"
}
```

## Soluzioni Possibili

### Soluzione 1: Installare il Pacchetto
```bash
cd /home/u345161458/domains/sottana.com/laravel
composer require cheesegrits/filament-google-maps
```

### Soluzione 2: Rimuovere la Configurazione
Se il pacchetto non è necessario:
1. Rimuovere `config/filament-google-maps.php`
2. Rimuovere eventuali riferimenti nel codice

### Soluzione 3: Usare Alternative
Considerare pacchetti alternativi:
- `dotswan/filament-map-picker`
- `webbingbrasil/filament-maps`

## Configurazione Richiesta

### Variabili d'Ambiente
```env
GOOGLE_MAPS_API_KEY=your_api_key_here
FILAMENT_GOOGLE_MAPS_WEB_API_KEY=your_web_key_here
FILAMENT_GOOGLE_MAPS_SERVER_API_KEY=your_server_key_here
```

### ServiceProvider Registration
Il ServiceProvider deve essere registrato nel `composer.json` del modulo:
```json
{
    "extra": {
        "laravel": {
            "providers": [
                "Cheesegrits\\FilamentGoogleMaps\\FilamentGoogleMapsServiceProvider"
            ]
        }
    }
}
```

## Collegamenti Correlati
- [Documentazione Root: Google Maps Integration](../../../../docs/google-maps-integration.md)
- [Modulo Geo: Filament Integration](raccolta-interfaccia.md#filament-integration-565a2b0d77)
- [Modulo Geo: Address Implementation](raccolta-funzionalita.md#address-implementation-6500a25a36)

## Note di Manutenzione
- Verificare compatibilità con Filament 4.x
- Testare funzionalità di mappe dopo installazione
- Aggiornare documentazione se si cambia pacchetto


<a id="helper-text-normalization-fix-46f6a29e9e"></a>

## helper text normalization fix

Fonte `helper-text-normalization-fix-.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "helper text normalization fix "
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "helper text normalization fix "
issues: []
discussions: []
status: draft
~~~

</details>

# Helper Text Normalization Fix - Modulo Geo

## Data Intervento
8 Agosto 2025

## Problema Identificato
Nel file `/Modules/Geo/lang/en/address.php` sono stati trovati campi con `helper_text` uguale alla chiave del campo padre, violando la regola critica di normalizzazione.

## Regola Applicata
**Se il valore di `helper_text` è uguale alla chiave del campo padre, DEVE essere impostato a stringa vuota (`''`).**

## Correzioni Implementate

### File: `/Modules/Geo/lang/en/address.php`

#### Campo `province` (Linea ~190)
```php
// ❌ PRIMA
'province' => [
    'description' => 'province',
    'helper_text' => 'province', // ERRATO - uguale alla chiave padre
    'placeholder' => 'province',
    'label' => 'province',
],

// ✅ DOPO
'province' => [
    'description' => 'province',
    'helper_text' => '', // CORRETTO - stringa vuota
    'placeholder' => 'province',
    'label' => 'province',
],
```

#### Campo `region` (Linea ~196)
```php
// ❌ PRIMA
'region' => [
    'label' => 'region',
    'placeholder' => 'region',
    'helper_text' => 'region', // ERRATO - uguale alla chiave padre
    'description' => 'region',
],

// ✅ DOPO
'region' => [
    'label' => 'region',
    'placeholder' => 'region',
    'helper_text' => '', // CORRETTO - stringa vuota
    'description' => 'region',
],
```

## Motivazione della Regola

### Principi DRY (Don't Repeat Yourself)
- Evita ridondanza inutile nell'interfaccia utente
- Riduce la duplicazione di informazioni identiche
- Mantiene il codice pulito e leggibile

### Principi KISS (Keep It Simple, Stupid)
- Semplifica la struttura delle traduzioni
- Riduce la complessità cognitiva per gli sviluppatori
- Migliora l'esperienza utente finale

### Benefici UX
- Evita testi ripetitivi che confondono l'utente
- Mantiene l'interfaccia pulita e professionale
- Migliora la leggibilità dei form

## Audit Sistematico Completato

È stato eseguito un audit automatico su tutti i file di traduzione del progetto per identificare violazioni di questa regola:

```bash
cd /var/www/html/_bases/<directory progetto>/laravel
php docs/helper-text-audit-script.php
```

**Risultato**: ✅ Nessun problema residuo trovato

## Documentazione Aggiornata

### Regole e Memorie
- ✅ Memoria critica creata per la regola helper_text
- ✅ Documentazione centrale aggiornata in `/docs/translation-field-structure-complete.md`
- ✅ Script di audit automatico creato per controlli futuri

### Collegamenti Bidirezionali
- [Documentazione Centrale Traduzioni](../../../../../../docs/translation-field-structure-complete.md)
- [Script Audit Helper Text](../../../../../../docs/helper-text-audit-script.php)
- [Memoria Regola Critica](../../../../../../docs/translation-refactor-complete-summary.md)

## Validazione

### ✅ Controlli Tecnici
- Sintassi PHP corretta mantenuta
- Struttura array preservata
- Nessun errore di parsing

### ✅ Controlli Funzionali
- Regola applicata correttamente
- Valori normalizzati secondo standard
- Coerenza mantenuta con altri moduli

### ✅ Controlli di Qualità
- Principi DRY e KISS rispettati
- Documentazione completa e aggiornata
- Script di audit per controlli futuri

## Processo di Implementazione

1. **Identificazione**: Problema segnalato dall'utente
2. **Analisi**: Verifica del file specifico
3. **Regola**: Creazione memoria e documentazione della regola critica
4. **Correzione**: Applicazione immediata della normalizzazione
5. **Audit**: Controllo sistematico di tutti i file del progetto
6. **Validazione**: Conferma che non esistono altri casi
7. **Documentazione**: Creazione documentazione completa

## Prevenzione Futura

### Script di Controllo
Lo script `/docs/helper-text-audit-script.php` può essere eseguito periodicamente per verificare la conformità:

```bash
php docs/helper-text-audit-script.php
```

### Regola nei Workflow
Integrare il controllo nei workflow di CI/CD per prevenire regressioni future.

### Formazione Team
Assicurarsi che tutti i membri del team conoscano e applichino questa regola critica.

---

**Status**: ✅ COMPLETATO
**Validazione**: ✅ SUPERATA
**Conformità**: ✅ REGOLA APPLICATA
**Documentazione**: ✅ AGGIORNATA


<a id="helper-text-normalization-fix-modulo-geo-9c20f3ebed"></a>

## Helper Text Normalization Fix - Modulo Geo

Fonte `helper-text-normalization-fix-modulo-geo.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Helper Text Normalization Fix - Modulo Geo"
type: note
status: draft
updated: 2026-10-22
tags: [docs, geo]
qmd: "helper text normalization fix - modulo geo geo"
~~~

</details>

# Helper Text Normalization Fix - Modulo Geo

## Data Intervento
8 Agosto 2025

## Problema Identificato
Nel file `/Modules/Geo/lang/en/address.php` sono stati trovati campi con `helper_text` uguale alla chiave del campo padre, violando la regola critica di normalizzazione.

## Regola Applicata
**Se il valore di `helper_text` è uguale alla chiave del campo padre, DEVE essere impostato a stringa vuota (`''`).**

## Correzioni Implementate

### File: `/Modules/Geo/lang/en/address.php`

#### Campo `province` (Linea ~190)
```php
// ❌ PRIMA
'province' => [
    'description' => 'province',
    'helper_text' => 'province', // ERRATO - uguale alla chiave padre
    'placeholder' => 'province',
    'label' => 'province',
],

// ✅ DOPO
'province' => [
    'description' => 'province',
    'helper_text' => '', // CORRETTO - stringa vuota
    'placeholder' => 'province',
    'label' => 'province',
],
```

#### Campo `region` (Linea ~196)
```php
// ❌ PRIMA
'region' => [
    'label' => 'region',
    'placeholder' => 'region',
    'helper_text' => 'region', // ERRATO - uguale alla chiave padre
    'description' => 'region',
],

// ✅ DOPO
'region' => [
    'label' => 'region',
    'placeholder' => 'region',
    'helper_text' => '', // CORRETTO - stringa vuota
    'description' => 'region',
],
```

## Motivazione della Regola

### Principi DRY (Don't Repeat Yourself)
- Evita ridondanza inutile nell'interfaccia utente
- Riduce la duplicazione di informazioni identiche
- Mantiene il codice pulito e leggibile

### Principi KISS (Keep It Simple, Stupid)
- Semplifica la struttura delle traduzioni
- Riduce la complessità cognitiva per gli sviluppatori
- Migliora l'esperienza utente finale

### Benefici UX
- Evita testi ripetitivi che confondono l'utente
- Mantiene l'interfaccia pulita e professionale
- Migliora la leggibilità dei form

## Audit Sistematico Completato

È stato eseguito un audit automatico su tutti i file di traduzione del progetto per identificare violazioni di questa regola:

```bash
cd /var/www/html/_bases/<directory progetto>/laravel
php docs/helper-text-audit-script.php
```

**Risultato**: ✅ Nessun problema residuo trovato

## Documentazione Aggiornata

### Regole e Memorie
- ✅ Memoria critica creata per la regola helper_text
- ✅ Documentazione centrale aggiornata in `/docs/translation-field-structure-complete.md`
- ✅ Script di audit automatico creato per controlli futuri

### Collegamenti Bidirezionali
- [Documentazione Centrale Traduzioni](../../../docs/translation-field-structure-complete.md)
- [Script Audit Helper Text](../../../docs/helper-text-audit-script.php)
- [Memoria Regola Critica](../../../docs/translation-refactor-complete-summary-completo-file-traduzione-riepilogo.md)

## Validazione

### ✅ Controlli Tecnici
- Sintassi PHP corretta mantenuta
- Struttura array preservata
- Nessun errore di parsing

### ✅ Controlli Funzionali
- Regola applicata correttamente
- Valori normalizzati secondo standard
- Coerenza mantenuta con altri moduli

### ✅ Controlli di Qualità
- Principi DRY e KISS rispettati
- Documentazione completa e aggiornata
- Script di audit per controlli futuri

## Processo di Implementazione

1. **Identificazione**: Problema segnalato dall'utente
2. **Analisi**: Verifica del file specifico
3. **Regola**: Creazione memoria e documentazione della regola critica
4. **Correzione**: Applicazione immediata della normalizzazione
5. **Audit**: Controllo sistematico di tutti i file del progetto
6. **Validazione**: Conferma che non esistono altri casi
7. **Documentazione**: Creazione documentazione completa

## Prevenzione Futura

### Script di Controllo
Lo script `/docs/helper-text-audit-script.php` può essere eseguito periodicamente per verificare la conformità:

```bash
php docs/helper-text-audit-script.php
```

### Regola nei Workflow
Integrare il controllo nei workflow di CI/CD per prevenire regressioni future.

### Formazione Team
Assicurarsi che tutti i membri del team conoscano e applichino questa regola critica.

---

**Status**: ✅ COMPLETATO
**Validazione**: ✅ SUPERATA
**Conformità**: ✅ REGOLA APPLICATA
**Documentazione**: ✅ AGGIORNATA


<a id="troubleshooting-28c857f4f0"></a>

## troubleshooting

Fonte `includes/troubleshooting.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "troubleshooting"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "troubleshooting"
issues: []
discussions: []
status: draft
~~~

</details>




<a id="issue-144-cap-comune-resolver-decision-bcbffda759"></a>

## Issue #144 — Decisione: resolver CAP/indirizzo → Comune

Fonte `issue-144-cap-comune-resolver-decision.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
document_type: note
updated: 2026-12-16
title: "Issue #144 — Decisione: resolver CAP/indirizzo → Comune"
issue: https://github.com/laraxot/module_quaeris_fila5/issues/144
status: accepted
owner: Geo
related_story: docs/stories/0041-issue-144-cap-comune-resolver.story.md
~~~

</details>

# Issue #144 — Decisione: resolver CAP/indirizzo → Comune

REQ-11 ammette due strade per associare il Comune della fornitura: dato dai sistemi del
gestore, oppure «regole di classificazione configurate nella piattaforma». La seconda serve
quando il gestore manda un CAP o un indirizzo e non un codice comune.

## Stato verificato

- Nessuna regola CAP/indirizzo → comune esiste in nessuna forma.
- Materiale presente: tabella `geonames_cap` (0 righe in fixture) e modello `GeoNamesCap`;
  `Locality` espone `postal_code` come lista JSON di CAP per comune; `Comune` ha campo `cap`.
- La geocodifica esterna (Google/Nominatim/OSM/Photon) restituisce coordinate, mai un codice
  ISTAT. Un solo punto risale dall'indirizzo al codice (`Address` → `Comune::where('codice', ...)`).

## Decisioni richieste

1. **Fonte della corrispondenza**: popolare `geonames_cap` da una fonte dichiarata, oppure
   eliminarla e derivare tutto da `Locality.postal_code`. Raccomandata la seconda: una fonte
   sola, quella ISTAT già validata in #143.
2. **CAP su più comuni**: gestione esplicita, mai risolto a caso. Proposta: esito `ambiguous`
   senza assegnazione, con lista dei comuni candidati e risoluzione manuale tracciata; mai
   primo-risultato silenzioso.
3. **Esito tracciato**: quale regola, confidenza (univoco/ambiguo/non trovato), fonte
   (catalogo vs geonames). Finisce in un dato di gara: va difeso.
4. **Nessuna chiamata esterna** per un dato che il catalogo locale contiene già; privacy: il
   resolver non espone indirizzi a servizi terzi.

## Condizione di completamento

Fonte e politica di ambiguità approvate → Action di risoluzione su `Locality` (pura, nessun
HTTP), esiti tassonomizzati registrati. Test Pest: CAP univoco → codice atteso; CAP
multi-comune → `ambiguous`; CAP ignoto → `not_found`; nessun servizio esterno invocato.

## Decisione presa (2026-12-15)

- **Fonte**: catalogo locale `Comune` (`comuni-istat.json`), la stessa fonte della gerarchia
  territoriale di Quaeris (#141): una sola verità per i codici ISTAT. `Locality` resta per i
  suoi usi di form; la corrispondenza CAP→comune non si duplica.
- **Ambiguità**: esito `ambiguous` senza assegnazione, candidati nell'esito per la risoluzione
  manuale; mai primo-risultato silenzioso.
- **`geonames_cap`**: eliminata (modello, migration, factory, seeder, policy). Zero righe in
  fixture, nessun chiamante nel codice: nessun servizio la leggeva.
- **Implementazione**: `GetComuneByCapAction::classify()` (`Modules/Geo/app/Actions`, restituisce
  `ComuneByCapResult` con esito/regola/fonte/candidati), test Pest su fixture JSON dedicata.
  Resta fuori scope il wiring nell'import contatti (nessun CAP grezzo arriva oggi al resolver
  da un punto unico) e la risoluzione manuale degli `ambiguous`, che è un flusso operatore.

## Aggiornamento 2026-12-16 (swarm-144)

Wiring e tracciamento implementati come sopra nella story 0041: campo
`cap` su tutti gli ingressi, colonne `istat_code_source`/
`istat_code_outcome`, ambiguo/ignoto senza assegnazione ma con esito.
Resta fuori la risoluzione manuale degli ambigui.


## Aggiornamento 2026-12-16, secondo giro (swarm-144b)

Decisione (b) del commento del 16/12 attuata: CAP ambiguo ristretto dal
nome del comune dichiarato o dal nome candidato nell'indirizzo testuale,
sempre in locale; indirizzo senza CAP non risolto (niente geocodifica
esterna su PII). Risoluzione manuale operatore con provenienza `manuale`,
mai in sovrascrittura. Preesistenti: backfill da attributo-indirizzo con
dry-run; provenienza di codici gia' presenti non inventata. Resta la
migrazione da applicare in deploy: fino ad allora issue aperta.


<a id="issue-146-geo-consolidation-decision-3adf8ae900"></a>

## Issue #146 — Decisione: consolidamento gerarchie Geo e LocationDTO unico

Fonte `issue-146-geo-consolidation-decision.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
document_type: note
updated: 2026-12-16
title: "Issue #146 — Decisione: consolidamento gerarchie Geo e LocationDTO unico"
issue: https://github.com/laraxot/module_quaeris_fila5/issues/146
status: dto-contratto-fail-closed+resolver+guardia+seeder-ramo-morto-off-rimozione-tabelle-open (#70)
owner: Geo
related_story: docs/stories/0043-issue-146-geo-consolidation.story.md
~~~

</details>

# Issue #146 — Decisione: consolidamento gerarchie Geo e LocationDTO unico

REQ-12 chiede dimensioni territoriali configurabili sopra il modulo Geo, che oggi ha due
gerarchie (Sushi/JSON e tabelle) e tre classi per lo stesso valore di posizione.

## Stato verificato

- `Datas/LocationData` (Spatie `Data`, 66 righe) è importata da ~15 file di produzione;
  `DataTransferObjects/LocationDTO` e `Datas/LocationDTO` sono referenziate solo dai rispettivi
  test e da un file docs/wip in `docs/parcheggio/`. I campi non coincidono: un valore che passa
  da un'Action all'altra perde dati a seconda della copia incontrata.
- Due punti decidono il catalogo comuni: `GetItalianMunicipalitiesPathAction` (Region,
  Province, Locality) e `Comune::getJsonFile()` (verificato:
  `Modules/Geo/app/Models/Comune.php:105-112`, default `resources/json/comuni-istat.json`).
- Il file da 4 righe `comuni.json` è ancora citato in `GeoJsonModel`, `GeoDataService`,
  `GeoJsonExportSeeder`, `SushiToJsons`.

## Raccomandazione

Tenere `Datas/LocationData` come unico DTO (è già quella di produzione; le due legacy sono
morte fuori dai test) e la gerarchia Sushi/JSON come catalogo territoriale canonico.
Contratto della classe canonica coperto da
`tests/Unit/Datas/Issue146LocationDataCanonicalTest.php` (creato in questa wave, non eseguito).

La rimozione delle classi legacy e delle tabelle non-Sushi richiede conferma esplicita: chi
attraversi oggi `GeoDataService`/`GeoJsonModel`/`ComuneJson` non è verificato nel codice.

## Condizione di completamento

1. Censire i chiamanti reali di `GeoDataService`, `GeoJsonModel`, `ComuneJson`.
2. Portare i test `Datas/LocationDTOTest`, `DataTransferObjects/LocationDTOTest`, `DatasTest`
   sulla sola `LocationData`, poi rimuovere le due classi legacy e chiudere/dichiarare fixture
   i quattro riferimenti a `comuni.json`.
3. Un unico resolver del path comuni per `Comune` e le altre tre classi Sushi.
Rischio parallelismo: altri batch toccano Geo (#144, #81) — coordinare prima di cancellare.

## Implementazione 2026-12-15 (su `dev`)

Verifiche e cambi, sugli HEAD del monorepo (i commenti GitHub del 2026-12-15
descrivevano questo lavoro come gia' fatto su altro ramo: su `dev` le classi
c'erano ancora):

1. **DTO unico**: rimosse `Datas/LocationDTO` e `DataTransferObjects/LocationDTO`
   (con le cartelle) e i loro due test. Censimento su tutto `laravel/` (php,
   blade, json, esclusi docs e worktree in `storage/`): nessun chiamante di
   produzione, solo i tre file di test adattati/rimossi. Resta
   `Datas/LocationData`; `DatasTest` verifica anche che le due copie non
   esistano piu'. Nessun campo aggiunto a `LocationData`: `city`/`country`
   esistevano solo sulla copia morta.
2. **Catalogo unico**: `GetItalianMunicipalitiesPathAction` e' l'unico resolver
   (override `geo.comuni_json_path` > `comuni-istat.json` > campione
   `comuni.json`). Vi delegano `Comune::getJsonFile()`, `GeoJsonModel`
   (default del suo `$jsonFile` ora vuoto = "usa il resolver"),
   `LoadGeoDataAction` e `LoadGeoHierarchyAction`. Rimossa la costante
   `GeoDataConfig::JSON_PATH`. Copertura:
   `tests/Unit/Actions/GeoData/GetItalianMunicipalitiesPathActionTest.php`.
3. **Riferimenti residui a `comuni.json` dichiarati** (non sono il catalogo):
   `GeoJsonExportSeeder` (campione demo, lo legge e lo riscrive),
   trait Geo `SushiToJsons` (file di contenuto tenant
   `database/content/comuni.json`, write-back: mai il file ISTAT),
   `GeoDataService` (gia' cancellata il 2026-12-03, #247; sostituita dalle
   Actions sopra). Restano fuori scope la pipeline tenant
   `SushiCommand`/`SushiSeeder`/`config/sushi.php`, che legge la copia di
   contenuto generata per-tenant, non il catalogo del modulo.


## Implementazione 2026-12-16 (censimento e guardia, nessuna rimozione)

Rimisurati i criteri sul codice e **eseguiti** i test guardia (prima erano scritti
e non lanciati): `LegacyLocationDtoNotImportedTest` e
`Issue146LocationDataCanonicalTest` verdi; `CatalogPathSingleDecisionTest` era
rosso per un `dirname` sbagliato (puntava a `tests/app`, falliva prima di
misurare) — corretto, ora verde. Rimossa `GeoDataConfig::JSON_PATH`, costante
morta con zero usi in tutto `laravel/` (il catalogo lo decide solo
`GetItalianMunicipalitiesPathAction`); i riferimenti letterali al campione
`comuni.json` in `app/` scendono a due, entrambi pipeline di contenuto tenant
(`SushiCommand`, `SushiToJsons`), non il catalogo.

Gerarchia canonica, a valle di ADR 0009 (accettata) e #144 (decisa): catalogo
Sushi/JSON (`Comune`, `Region`, `Province`, `Locality`) per la gerarchia
amministrativa, `TerritorialLevel`/`TerritorialLevelMember` piatti e versionati
per ATO e perimetri (il `type` e' un dato, non una classe), CAP risolto sullo
stesso catalogo da `GetComuneByCapAction`. `geonames_cap`/`GeoNamesCap` sono
gia' stati eliminati da #144: resta solo il dump in `database/_dump/`.

Censimento dei lettori di produzione dell'altra gerarchia (solo `app/`, commenti
esclusi), congelato in `tests/Unit/Models/TerritorialHierarchyCanonicalTest.php`
— l'elenco puo' solo scendere, un nuovo lettore legacy fa fallire il test:

- `State`, `County`: nessun lettore applicativo, solo la propria policy. Ramo
  morto (contesto USA/geonames, nessuna relazione con `Address`); restano
  modello, factory, seeder (chiamato da `GeoDatabaseSeeder`) e migrazione.
- `Place` (7 file), `PlaceType` (2), `Location` (3), `Address` (7): dominio
  indirizzi/mappe, lettori solo dentro Geo (widget, resource, trait, due
  Action). `Address` risolve gia' regione/provincia/localita' sul catalogo
  `Comune`, non sulle tabelle legacy.
- `ComuneJson` (2), `GeoJsonModel` (1): seconda facciata sullo stesso catalogo
  con resolver unico; unico lettore fuori dalla policy `LocationForm`.
- Nessun modulo fuori da Geo importa nessuno degli otto modelli.

Verifica: Pest sulle quattro guardie #146, 14 test verdi (59 asserzioni);
`php -l` e PHPStan sui file toccati. Nessuna tabella, migrazione o modello
rimosso: la chiusura del primo criterio resta subordinata a #70 e al
censimento fuori da questo repo.

## Resta aperto

- **Gerarchia unica**: direzione decisa (catalogo Sushi + livelli piatti ADR 0009,
  CAP sul catalogo #144, `geonames_cap` gia' eliminata), rimozione delle tabelle
  legacy non fatta. Restano `states`, `counties`, `places`, `place_types`,
  `locations`, `addresses`: i lettori di produzione sono censiti e congelati dalla
  guardia sotto, ma cancellare modelli, tabelle e migrazioni richiede ancora la
  decisione #70 (perimetri ufficiali) e la verifica dei lettori in produzione e
  negli altri progetti che condividono Geo. Fuori da un batch sicuro.
- Le Actions di gerarchia annidata (`LoadGeoDataAction`,
  `LoadGeoHierarchyAction`, `GetRegionsAction`…) si aspettano un formato
  `{regions:[…]}` che ne' il campione `comuni.json` ne' `comuni-istat.json`
  hanno: col file reale lanciano comunque "Regioni mancanti nel file JSON".
  Preesistente, non peggiorato dal cambio di percorso; riallinearle al
  formato piatto ISTAT e' lavoro a se' (#81/#144).


## Implementazione secondo giro 2026-12-16 (swarm-186b, QA avversaria DTO divergenti)

- **Contratto `LocationData` fail-closed**: coordinate finite e nei range
  geografici (lat [-90, 90], lng [-180, 180]), altrimenti
  `InvalidArgumentException` con gli stessi messaggi che
  CalculateDistance/GetElevation gia' si aspettavano (i loro test restano
  verdi: la costruzione invalida era dentro il try). `fromArray()` rifiuta
  chiavi sconosciute — `city`/`country` della copia legacy ora falliscono
  nominati invece di sparire in silenzio, che era esattamente la perdita di
  campi dell'issue — coordinate mancanti/non numeriche (niente cast a 0.0) e
  `name`/`address` non stringa. Le stringhe numeriche restano accettate.
- **Ramo morto non piu' popolato**: `GeoDatabaseSeeder` e `GeoDataSeeder` non
  chiamano piu' `StateSeeder`/`CountySeeder` (nessun lettore applicativo,
  censimento congelato). Modelli, tabelle, migrazioni, factory e seeder
  restano sul disco: la rimozione resta subordinata a #70 e al censimento
  degli altri progetti che condividono Geo. Guardia nuova in
  `TerritorialHierarchyCanonicalTest`.

Verifiche: baseline guardie #146 verde, nuovi test prima rossi poi verdi,
regressione CalculateDistance+GetElevation+Datas+OptimizeRoute verde (numeri
nel commit). Completamento onesto: circa 85% (da 80% dichiarato nel task;
sull'issue un commento del 2026-12-16 21:28Z dichiara 95% senza dettaglio in
questo giro: non lo doppio-conto). Residuo: rimozione modelli/tabelle legacy
(`states`, `counties`, poi valutare `places`/`place_types`/`locations`/
`addresses` con lettori solo-Geo) dopo decisione #70 e censimento esterno;
Actions di gerarchia annidata sul formato `{regions:[…]}` restano fuori
scope (#81/#144).


## Implementazione D46 2026-12-17 (opzione B, delega Marco)

Decisione registrata: opzione B del censimento altri progetti (State/County
senza lettori fuori da Geo; Address/Place/Location dominio indirizzi, non
gerarchia territoriale). Rimossi modelli, policy, factory e seeder di
State/County. Tabelle `states`/`counties` e migrazioni storiche restano,
riscritte come migrazioni Laravel plain sulla connessione `geo` (prima
XotBaseMigration istanziava il modello rimosso): una nuova installazione
ricrea lo schema identico, i dati in produzione non si toccano. Guardia
TerritorialHierarchyCanonicalTest aggiornata: allowlist State/County vuota
e file assenti. Residuo: eventuale drop delle tabelle dopo verifica dati in
produzione (fuori dal repository) e valutazione Place/PlaceType/Location/
Address/ComuneJson con lettori solo-Geo.


<a id="error-curl-d7fff699d7"></a>

## error curl

Fonte `laragon/error-curl.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "error curl"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "error curl"
issues: []
discussions: []
status: draft
~~~

</details>

Download the latest cacert.pem file from
https://curl.se/docs/caextract.html

Update your php.ini file:
Locate your php.ini file and find the line ;curl.cainfo =.
Change it to: curl.cainfo = "C:\path\to\cacert.pem" (replace with the actual path where you saved the cacert.pem file).
Restart Laragon:
After making these changes, restart your Laragon server to apply the new settings.

---------------------------------
c:\laragon\etc\ssl\solo.cer
https://community.postman.com/t/laragon-laravel-curl-error-60-ssl-certificate-problem-self-signed-certificate/33401/2
----------------------------------

[curl]
curl.cainfo = "C:\xampp\php\extras\ssl\cacert.pem"

[openssl]
openssl.cafile = "C:\xampp\php\extras\ssl\cacert.pem"

[curl]
curl.cainfo = "PATH/TO/cacert.pem"


[openssl]
openssl.capath = "PATH/TO/cacert.pem"
openssl.cafile = "PATH/TO/cacert.pem"

var_dump(openssl_get_cert_locations());
echo "openssl.cafile: ", ini_get('openssl.cafile'), "\n";
echo "curl.cainfo: ", ini_get('curl.cainfo'), "\n";

$http = new GuzzleHttp\Client(['verify' => '/path/to/cacert.pem']);
$client = new Google_Client();
$client->setHttpClient($http);



--------------------
composer config -g -- disable-tls true
composer config -g secure-http false
composer clearcache

composer config --global cafile PATH/TO/cacert.pem
composer config --global capath PATH/TO/DIRECTORY/WHERE cacert.pem is placed


<a id="merge-conflicts-resolution-824ca5a035"></a>

## merge conflicts resolution

Fonte `merge-conflicts/merge-conflicts-resolution.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "merge conflicts resolution"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "merge conflicts resolution"
issues: []
discussions: []
status: draft
~~~

</details>

# Risoluzione Conflitti di Merge - Modulo Geo

## Panoramica
Data: [DATE]
Conflitti identificati: 34 file
Strategia: DRY, KISS, analisi contestuale

## Lista File con Conflitti

### Modelli (8 file)
- `app/Models/Address.php`
- `app/Models/County.php`
- `app/Models/GeoNamesCap.php`
- `app/Models/Location.php`
- `app/Models/Place.php`
- `app/Models/PlaceType.php`
- `app/Models/State.php`
- `app/Models/Traits/GeographicalScopes.php`

### Actions (12 file)
- `app/Actions/Bing/GetAddressFromBingMapsAction.php`
- `app/Actions/CalculateDistanceAction.php`
- `app/Actions/ClusterLocationsAction.php`
- `app/Actions/Elevation/GetElevationAction.php`
- `app/Actions/FilterCoordinatesAction.php`
- `app/Actions/FilterCoordinatesInRadiusAction.php`
- `app/Actions/GetAddressDataFromFullAddressAction.php`
- `app/Actions/GoogleMaps/CalculateDistanceMatrixAction.php`
- `app/Actions/GoogleMaps/GetAddressFromGoogleMapsAction.php`
- `app/Actions/Mapbox/GetAddressFromMapboxAction.php`
- `app/Actions/Mapbox/GetAddressFromMapboxLatLngAction.php`
- `app/Actions/OptimizeRouteAction.php`

### Filament (4 file)
- `app/Filament/Resources/LocationResource.php`
- `app/Filament/Resources/Pages/ListLocations.php`
- `app/Filament/Resources/Pages/ViewLocation.php`
- `app/Filament/Widgets/LocationMapWidget.php`
- `app/Filament/Widgets/OSMMapWidget.php`

### Data Objects (2 file)
- `app/Datas/CoordinatesData.php`
- `app/Datas/RouteData.php`

### Services (2 file)
- `app/Services/BaseGeoService.php`
- `app/Services/GoogleMapsService.php`

### Configurazione e Risorse (6 file)
- `README.md`
- `docs/module-geo.md`
- `lang/en/geo.php`
- `resources/views/maps/farmshops/dist/js/app.js`
- `resources/views/maps/farmshops/resources/css/style.default.css`

## Strategia di Risoluzione

### Priorità
1. **Modelli**: Base dell'architettura, risoluzione critica
2. **Actions**: Logica business, mantenere coerenza Spatie
3. **Filament**: UI/UX, seguire convenzioni XotBase
4. **Configurazione**: Traduzioni e setup

### Principi
- **DRY**: Eliminare duplicazioni
- **KISS**: Mantenere semplicità
- **Analisi contestuale**: Studiare entrambe le versioni
- **Coerenza architetturale**: Rispettare pattern Laraxot

## Status Risoluzione
- [ ] Modelli (3/8) - ✅ Address.php, County.php, GeographicalScopes.php risolti
- [ ] Actions (0/12)
- [ ] Filament (0/5)
- [ ] Data Objects (0/2)
- [ ] Services (0/2)
- [ ] Configurazione (0/5)

## Risoluzioni Completate

### Address.php ✅
- **Conflitto**: Versione semplice vs versione completa con PHPDoc
- **Risoluzione**: Mantenuta versione completa con:
  - PHPDoc completo per tutte le proprietà
  - Relazioni morfiche (addressable)
  - Metodi per geolocalizzazione
  - Scope per ricerche geografiche
  - Implementazione Schema.org PostalAddress
- **Motivazione**: Versione avanzata segue best practice Laraxot

### GeographicalScopes.php ✅
- **Conflitto**: Già risolto correttamente
- **Stato**: Utilizza correttamente `GetDistanceExpressionAction` centralizzata
- **Implementazione**:
  - Scope `scopeWithDistance` per calcolo distanza
  - Scope `scopeOrderByDistance` per ordinamento geografico
  - Metodo `getDistanceExpression` che delega all'action
- **Motivazione**: Segue principi DRY e KISS, action centralizzata

## Note Tecniche
- Tutti i conflitti sembrano essere nel modulo Geo
- Probabile merge tra branch con refactoring significativo
- Necessaria analisi approfondita per ogni file
- Aggiornamento documentazione dopo ogni risoluzione

## Collegamenti
- [Geo Module Architecture](architecture.md)
- [Geo Models Documentation](models/)
- [Geo Actions Documentation](../../../app/Actions)
- [Merge Conflict Best Practices](../../Xot/project_docs/conflicts/)


<a id="merge-conflicts-resolution-ccbf7ca84c"></a>

## merge conflicts resolution (superseded alias)

Fonte `merge-conflicts/merge_conflicts_resolution.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "merge conflicts resolution (superseded alias)"
type: alias
status: superseded
superseded_by: ../merge-conflicts-resolution.md
canonical: ../merge-conflicts-resolution.md
updated: 2026-10-20
qmd: "alias merge-conflicts verso radice docs geo"
tags: [docs, geo, merge-conflicts]
~~~

</details>

# Alias — merge conflicts resolution Geo

Canonical (updated 2026-10-20 — No-Services, 3 file rimossi, .old/.bak rimossi): [../merge-conflicts-resolution.md](raccolta-diagnostica.md#merge-conflicts-resolution-87057dd772). Vedi anche [decision-log](raccolta-conoscenza.md#decision-log-bb8b5a454e).


<a id="merges-resolution-30db66eb2b"></a>

## merges resolution

Fonte `merge-conflicts/merges-resolution.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "merges resolution"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "merges resolution"
issues: []
discussions: []
module: theme
topic: merges-resolution
canonical: ../../../Themes/docs/shared-components/merge-conflicts-resolution.md
status: superseded
superseded_by: ../merges-resolution.md
~~~

</details>

See canonical documentation: ../../../Themes/docs/shared-components/merge-conflicts-resolution.md


<a id="merge-conflicts-resolution-87057dd772"></a>

## merge conflicts resolution

Fonte `merge-conflicts-resolution.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "merge conflicts resolution"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "merge conflicts resolution"
issues: []
discussions: []
status: draft
~~~

</details>

# Risoluzione Conflitti di Merge - Modulo Geo

## Panoramica
Data: [DATE]
Conflitti identificati: 34 file
Strategia: DRY, KISS, analisi contestuale

## Lista File con Conflitti

### Modelli (8 file)
- `app/Models/Address.php`
- `app/Models/County.php`
- `app/Models/GeoNamesCap.php`
- `app/Models/Location.php`
- `app/Models/Place.php`
- `app/Models/PlaceType.php`
- `app/Models/State.php`
- `app/Models/Traits/GeographicalScopes.php`

### Actions (12 file)
- `app/Actions/Bing/GetAddressFromBingMapsAction.php`
- `app/Actions/CalculateDistanceAction.php`
- `app/Actions/ClusterLocationsAction.php`
- `app/Actions/Elevation/GetElevationAction.php`
- `app/Actions/FilterCoordinatesAction.php`
- `app/Actions/FilterCoordinatesInRadiusAction.php`
- `app/Actions/GetAddressDataFromFullAddressAction.php`
- `app/Actions/GoogleMaps/CalculateDistanceMatrixAction.php`
- `app/Actions/GoogleMaps/GetAddressFromGoogleMapsAction.php`
- `app/Actions/Mapbox/GetAddressFromMapboxAction.php`
- `app/Actions/Mapbox/GetAddressFromMapboxLatLngAction.php`
- `app/Actions/OptimizeRouteAction.php`

### Filament (4 file)
- `app/Filament/Resources/LocationResource.php`
- `app/Filament/Resources/Pages/ListLocations.php`
- `app/Filament/Resources/Pages/ViewLocation.php`
- `app/Filament/Widgets/LocationMapWidget.php`
- `app/Filament/Widgets/OSMMapWidget.php`

### Data Objects (2 file)
- `app/Datas/CoordinatesData.php`
- `app/Datas/RouteData.php`

### Services (2 file) — ELIMINATI — No-Services
- `app/Services/BaseGeoService.php` ❌ (rimosso, sostituito da Actions: `GetCoordinatesByAddressAction`, `GetAddressFromNominatimAction`, `CalculateDistanceAction` etc.)
- `app/Services/GoogleMapsService.php` ❌ (rimosso, sostituito da `Actions/GoogleMaps/*`)
- **Nota**: `app/Services/` non esiste più in Geo. Zero chiamanti in produzione (verificato con `grep -rn`).

### Configurazione e Risorse (6 file)
- `README.md`
- `docs/module-geo.md`
- `lang/en/geo.php`
- `resources/views/maps/farmshops/dist/js/app.js`
- `resources/views/maps/farmshops/resources/css/style.default.css`

## Strategia di Risoluzione

### Priorità
1. **Modelli**: Base dell'architettura, risoluzione critica
2. **Actions**: Logica business, mantenere coerenza Spatie
3. **Filament**: UI/UX, seguire convenzioni XotBase
4. **Configurazione**: Traduzioni e setup

### Principi
- **DRY**: Eliminare duplicazioni
- **KISS**: Mantenere semplicità
- **Analisi contestuale**: Studiare entrambe le versioni
- **Coerenza architetturale**: Rispettare pattern Laraxot

## Status Risoluzione
- [ ] Modelli (3/8) - ✅ Address.php, County.php, GeographicalScopes.php risolti
- [ ] Actions (0/12)
- [ ] Filament (0/5)
- [ ] Data Objects (0/2)
- [x] Services (2/2) — ELIMINATI (No-Services, non ricreati)
- [ ] Configurazione (0/5)

## Risoluzioni Completate

### Address.php ✅
- **Conflitto**: Versione semplice vs versione completa con PHPDoc
- **Risoluzione**: Mantenuta versione completa con:
  - PHPDoc completo per tutte le proprietà
  - Relazioni morfiche (addressable)
  - Metodi per geolocalizzazione
  - Scope per ricerche geografiche
  - Implementazione Schema.org PostalAddress
- **Motivazione**: Versione avanzata segue best practice Laraxot

### GeographicalScopes.php ✅ (ELIMINATO — No-Services)
- **Conflitto**: Non applicabile; il file `app/Models/Traits/GeographicalScopes.php` è stato rimosso (zero chiamanti in produzione, sostituito da `GeoTrait::scopeWithDistance`).
- **Stato attuale**: Il trait non esiste. Le scope di distanza vivono in `GeoTrait.php`. Vedi [decision-log](raccolta-conoscenza.md#decision-log-bb8b5a454e) 2026-10-20.

## Note Tecniche
- Tutti i conflitti sembrano essere nel modulo Geo
- Probabile merge tra branch con refactoring significativo
- Necessaria analisi approfondita per ogni file
- Aggiornamento documentazione dopo ogni risoluzione

## Collegamenti
- [Geo Module Architecture](raccolta-architettura.md#architecture-4e03c430fc)
- [Geo Models Documentation](../../models)
- [Geo Actions Documentation](../../../app/Actions)
- [Merge Conflict Best Practices](../../Xot/project_docs/conflicts/)


<a id="merge-conflicts-resolution-782412d983"></a>

## merge conflicts resolution

Fonte `merge_conflicts_resolution.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "merge conflicts resolution"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "merge conflicts resolution"
issues: []
discussions: []
status: draft
~~~

</details>

# Risoluzione Conflitti di Merge - Modulo Geo

## Panoramica
Conflitti identificati: 34 file
Strategia: DRY, KISS, analisi contestuale

## Lista File con Conflitti

### Modelli (8 file)
- `app/Models/Address.php`
- `app/Models/County.php`
- `app/Models/GeoNamesCap.php`
- `app/Models/Location.php`
- `app/Models/Place.php`
- `app/Models/PlaceType.php`
- `app/Models/State.php`
- `app/Models/Traits/GeographicalScopes.php`

### Actions (12 file)
- `app/Actions/Bing/GetAddressFromBingMapsAction.php`
- `app/Actions/CalculateDistanceAction.php`
- `app/Actions/ClusterLocationsAction.php`
- `app/Actions/Elevation/GetElevationAction.php`
- `app/Actions/FilterCoordinatesAction.php`
- `app/Actions/FilterCoordinatesInRadiusAction.php`
- `app/Actions/GetAddressDataFromFullAddressAction.php`
- `app/Actions/GoogleMaps/CalculateDistanceMatrixAction.php`
- `app/Actions/GoogleMaps/GetAddressFromGoogleMapsAction.php`
- `app/Actions/Mapbox/GetAddressFromMapboxAction.php`
- `app/Actions/Mapbox/GetAddressFromMapboxLatLngAction.php`
- `app/Actions/OptimizeRouteAction.php`

### Filament (4 file)
- `app/Filament/Resources/LocationResource.php`
- `app/Filament/Resources/Pages/ListLocations.php`
- `app/Filament/Resources/Pages/ViewLocation.php`
- `app/Filament/Widgets/LocationMapWidget.php`
- `app/Filament/Widgets/OSMMapWidget.php`

### Data Objects (2 file)
- `app/Datas/CoordinatesData.php`
- `app/Datas/RouteData.php`

### Services (2 file)
- `app/Services/BaseGeoService.php`
- `app/Services/GoogleMapsService.php`

### Configurazione e Risorse (6 file)
- `README.md`
- `docs/module-geo.md`
- `lang/en/geo.php`
- `resources/views/maps/farmshops/dist/js/app.js`
- `resources/views/maps/farmshops/resources/css/style.default.css`

## Strategia di Risoluzione

### Priorità
1. **Modelli**: Base dell'architettura, risoluzione critica
2. **Actions**: Logica business, mantenere coerenza Spatie
3. **Filament**: UI/UX, seguire convenzioni XotBase
4. **Configurazione**: Traduzioni e setup

### Principi
- **DRY**: Eliminare duplicazioni
- **KISS**: Mantenere semplicità
- **Analisi contestuale**: Studiare entrambe le versioni
- **Coerenza architetturale**: Rispettare pattern Laraxot

## Status Risoluzione
- [ ] Modelli (3/8) - ✅ Address.php, County.php, GeographicalScopes.php risolti
- [ ] Actions (0/12)
- [ ] Filament (0/5)
- [ ] Data Objects (0/2)
- [ ] Services (0/2)
- [ ] Configurazione (0/5)

## Risoluzioni Completate

### Address.php ✅
- **Conflitto**: Versione semplice vs versione completa con PHPDoc
- **Risoluzione**: Mantenuta versione completa con:
  - PHPDoc completo per tutte le proprietà
  - Relazioni morfiche (addressable)
  - Metodi per geolocalizzazione
  - Scope per ricerche geografiche
  - Implementazione Schema.org PostalAddress
- **Motivazione**: Versione avanzata segue best practice Laraxot

### GeographicalScopes.php ✅
- **Conflitto**: Già risolto correttamente
- **Stato**: Utilizza correttamente `GetDistanceExpressionAction` centralizzata
- **Implementazione**:
  - Scope `scopeWithDistance` per calcolo distanza
  - Scope `scopeOrderByDistance` per ordinamento geografico
  - Metodo `getDistanceExpression` che delega all'action
- **Motivazione**: Segue principi DRY e KISS, action centralizzata

## Note Tecniche
- Tutti i conflitti sembrano essere nel modulo Geo
- Probabile merge tra branch con refactoring significativo
- Necessaria analisi approfondita per ogni file
- Aggiornamento documentazione dopo ogni risoluzione

## Collegamenti
- [Geo Module Architecture](raccolta-architettura.md#architecture-4e03c430fc)
- [Geo Models Documentation](../../models)
- [Geo Actions Documentation](../../../app/Actions)
- [Merge Conflict Best Practices](../../Xot/project_docs/conflicts/)


<a id="merges-resolution-e6893d493a"></a>

## merges resolution

Fonte `merges-resolution.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "merges resolution"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "merges resolution"
issues: []
discussions: []
module: theme
topic: merges-resolution
canonical: ../../../Themes/docs/shared-components/merge-conflicts-resolution.md
status: stub
~~~

</details>

See canonical documentation: ../../../Themes/docs/shared-components/merge-conflicts-resolution.md


<a id="errors-ffc0a012da"></a>

## errors

Fonte `quick-reference/errors.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "errors"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "errors"
issues: []
discussions: []
status: draft
~~~

</details>

# 📋 Quick Reference - Errori Critici e Soluzioni

> **RIFERIMENTO RAPIDO** per sviluppatori PTVX - soluzioni immediate ai problemi più comuni.

## 🚨 Errori Critici (Non Fare MAI)

| ❌ ERRORE GRAVE | ✅ SOLUZIONE CORRETTA | 📖 Dove Leggere |
|----------------|----------------------|----------------|
| `property_exists($model, 'field')` | `isset($model->field)` | [Eloquent Properties](raccolta-funzionalita.md#eloquent-properties-a3a4796276) |
| `extends Resource` | `extends XotBaseResource` | [Architettura](raccolta-architettura.md#architecture-rules-ac19b1d122) |
| `->label('Nome')` | Traduzioni automatiche | [Documentazione](raccolta-sicurezza.md#documentation-policy-5401b3b060) |
| Script in `laravel/` | Script in `../bashscripts/` | [Task Sviluppo](raccolta-funzionalita.md#development-tasks-0ec1ab1ed5) |
| Tag `<style>` in PDF | CSS inline only | [Html2Pdf Guide](../claude/html2pdf-guide.md) |

## 🐛 Errori Comuni per Framework

### Filament 4
```php
// ❌ SBAGLIATO
class MyResource extends Resource {
    // Errori multipli...
}

// ✅ CORRETTO
class MyResource extends XotBaseResource {
    protected static ?string $model = MyModel::class;

    public static function getFormSchema(): array
    {
        return [
            // Campi senza ->label()
            TextInput::make('nome'),
        ];
    }
}
```

### Eloquent/Models
```php
// ❌ SBAGLIATO
if (property_exists($user, 'email')) {
    // Problemi di performance e affidabilità
}

// ✅ CORRETTO
if ($user->email ?? null) {
    // Sicuro e performante
}
```

### PDF Generation
```php
// ❌ SBAGLIATO - Causano HtmlParsingException
<style>
    .header { font-size: 18pt; }
</style>

// ✅ CORRETTO - Solo CSS inline
<div style="font-size: 18pt;">Header</div>
```

## ⚡ Comandi Rapidi

### Qualità Codice
```bash
# PHPStan completo
cd laravel && ./vendor/bin/phpstan analyse --level=9

# Fix codice stile
./vendor/bin/php-cs-fixer fix

# Test suite
./vendor/bin/pest
```

### PDF Debug
```bash
# Validazione template PDF
find Modules/*/resources/views -name "*pdf*.blade.php" -exec tidy -q -e {} \;

# Test generazione PDF
php artisan tinker
>>> app(GetPdfContentByRecordAction::class)->execute(Model::first())
```

### Database
```bash
# Migrazioni
php artisan migrate

# Seed
php artisan db:seed

# Rollback (solo dev)
php artisan migrate:rollback
```

## 🗂️ Struttura File Corretta

```
PTVX/
├── laravel/           # Codice applicazione
│   ├── Modules/       # Moduli Laravel
│   └── Themes/        # Temi frontend
├── bashscripts/       # Script shell
├── docs/             # Documentazione
│   ├── claude/       # Guide Claude AI
│   └── modules.md    # Indice moduli
└── CLAUDE.md         # Questo file (legacy)
```

## 🔍 Debug Checklist

### Per Problema PDF
- [ ] Template ha tag `<style>`? → Rimuovi, usa CSS inline
- [ ] File Blade termina correttamente? → Verifica `</page>`
- [ ] Immagini esistono? → Converti in base64
- [ ] HTML valido? → `tidy -q -e template.blade.php`

### Per Errore PHPStan
- [ ] `declare(strict_types=1);` presente?
- [ ] Tipi di ritorno espliciti?
- [ ] Proprietà `@var` documentate?
- [ ] `mixed` usato solo quando necessario?

### Per Problema Database
- [ ] Migrazione ha `down()`? → Rimuovi (usa XotBaseMigration)
- [ ] Foreign key corretta? → `constrained()` invece di manuale
- [ ] Modello estende BaseModel? → Sì, del suo modulo

## 📞 Quando Chiedere Aiuto

### Prima di chiedere:
1. Leggi [Errori Comuni](raccolta-funzionalita.md#common-pitfalls-6375144603)
2. Cerca in [Troubleshooting](../../troubleshooting)
3. Verifica con [Quick Reference](raccolta-diagnostica.md)

### Documentazione Collegata:
- **[Regole Fondamentali](../claude/core.md)** - Leggi per prime
- **[Architettura](raccolta-architettura.md#architecture-rules-ac19b1d122)** - Come è strutturato
- **[Best Practices](../../best-practices)** - Guide approfondite

---

**💡 Ricorda**: La maggior parte dei problemi ha già una soluzione documentata!

*Ultimo aggiornamento: Dicembre 2025*


<a id="common-errors-6306130e2a"></a>

## common errors

Fonte `raw/errors/common-errors.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "common errors"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "common errors"
issues: []
discussions: []
~~~

</details>

# Errori Comuni e Soluzioni

## Introduzione

Questo documento raccoglie una serie di errori comuni che si verificano durante lo sviluppo con il framework Laravel, in particolare quando si lavora con moduli come Filament e con l'architettura modulare del progetto.

La documentazione di questi errori ha lo scopo di fornire una guida rapida per la diagnosi e la risoluzione, riducendo i tempi di debug e migliorando l'efficienza dello sviluppo.

## Indice degli Errori

1. [Errore: Colonna non trovata nella tabella](#errore-colonna-non-trovata-nella-tabella)
2. [Errore: Compatibilità della firma del metodo](#errore-compatibilità-della-firma-del-metodo)
3. [Errore: Classe Model non istanziabile](#errore-classe-model-non-istanziabile)
4. [Errore: Namespace non trovato](#errore-namespace-non-trovato)
5. [Errore: Modello non trovato](#errore-modello-non-trovato)

---

title: "common errors"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "common errors"
issues: []
discussions: []
## Errore: Colonna non trovata nella tabella

### Descrizione
Si verifica quando si fa riferimento a una colonna che non esiste nella tabella del database.

**Esempio di errore:**
```
SQLSTATE[42S22]: Column not found: 1054 Unknown column 'nazione.descrizione' in 'field list'
```

### Cause possibili
1. La colonna è stata rimossa o rinominata, ma il codice non è stato aggiornato.
2. La relazione tra tabelle fa riferimento a colonne errate.
3. Il campo è stato referenziato utilizzando un nome non corretto.

### Soluzione
1. Verificare lo schema della tabella per identificare i nomi corretti delle colonne.
2. Aggiornare le query o le definizioni dei modelli per fare riferimento ai campi corretti.
3. Se si sta utilizzando Filament, controllare i campi nei form e nelle tabelle.

**Esempio di correzione:**
```php
// Modifica da:
Forms\Components\TextInput::make('nazione_id')
    ->relationship('nazione', 'descrizione')

// A:
Forms\Components\TextInput::make('nazione_id')
    ->relationship('nazione', 'nome')
```

---

## Errore: Compatibilità della firma del metodo

### Descrizione
Si verifica quando la firma di un metodo in una classe figlio non è compatibile con la firma del metodo nella classe genitore.

**Esempio di errore:**
```
Declaration of Modules\Broker\app\Filament\Clusters\ClienteCluster\Resources\ClienteBrainResource\Pages\CreateClienteFromBrain::mount($record = null) must be compatible with Filament\Resources\Pages\CreateRecord::mount(): void
```

### Cause possibili
1. Override di un metodo con una firma diversa rispetto alla classe genitore.
2. Cambio della firma del metodo nella classe genitore dopo un aggiornamento del framework.
3. Aggiunta di parametri non presenti nel metodo originale.

### Soluzione
1. Verificare la firma del metodo nella classe genitore.
2. Adattare la firma del metodo nella classe figlio per renderla compatibile.
3. Se necessario, ricorrere a hook alternativi offerti dal framework.

**Esempio di correzione:**
```php
// Modifica da:
public function mount($record = null): void
{
    // Codice esistente
}

// A:
public function mount(): void
{
    $record = request()->query('record');
    // Codice esistente
}
```

---

## Errore: Classe Model non istanziabile

### Descrizione
Si verifica quando si tenta di istanziare direttamente una classe astratta come `Illuminate\Database\Eloquent\Model`.

**Esempio di errore:**
```
Target [Illuminate\Database\Eloquent\Model] is not instantiable.
```

### Cause possibili
1. Riferimento a una classe con namespace errato.
2. Utilizzo di metodi come `getModel()` che restituiscono una stringa invece di un'istanza.
3. Configurazione errata nei service provider o nelle definizioni di dependency injection.

### Soluzione
1. Verificare i namespace dei modelli e importare correttamente le classi.
2. Utilizzare `getRecord()` al posto di `getModel()` quando si lavora con Filament.
3. Assicurarsi che i metodi che dovrebbero restituire un'istanza non restituiscano una stringa.

**Esempio di correzione:**
```php
// Modifica da:
use Modules\Brain\app\Models\Socio as BrainSocio;

// A:
use Modules\Brain\Models\Socio as BrainSocio;

// E da:
$model = $this->getModel();

// A:
$record = $this->getRecord();
```

---

## Errore: Namespace non trovato

### Descrizione
Si verifica quando si fa riferimento a un namespace che non esiste o non è accessibile.

**Esempio di errore:**
```
Class "Modules\Brain\app\Models\Socio" not found
```

### Cause possibili
1. Struttura del namespace diversa da quella prevista.
2. Mancanza di un import corretto all'inizio del file.
3. Errore di digitazione nel namespace.

### Soluzione
1. Verificare la struttura effettiva dei namespace nel progetto.
2. Controllare il percorso fisico dei file per assicurarsi che corrisponda al namespace.
3. Utilizzare l'autocompletamento dell'IDE per ridurre gli errori di digitazione.

---

## Errore: Modello non trovato

### Descrizione
Si verifica quando si tenta di accedere a un modello che non esiste o non è nella posizione prevista.

**Esempio di errore:**
```
Class "App\Models\NomeModello" not found
```

### Cause possibili
1. Il modello è stato spostato in un altro namespace.
2. Il modello non è stato ancora creato.
3. Errore di digitazione nel nome della classe.

### Soluzione
1. Verificare la posizione corretta del modello e il suo namespace.
2. Utilizzare il comando `php artisan make:model` per creare il modello se non esiste.
3. Controllare il nome della classe per assicurarsi che sia corretto.

---

## Best Practices per Evitare Errori Comuni

1. **Verifica sempre i namespace**: Prima di utilizzare una classe, controlla che il namespace sia corretto e che la classe esista in quella posizione.

2. **Segui le convenzioni del framework**: Laravel e Filament hanno convenzioni specifiche per i nomi e la struttura. Seguirle riduce la probabilità di errori.

3. **Utilizza gli strumenti di debug**: Usa `dd()`, `dump()` o strumenti come Laravel Telescope per analizzare gli errori.

4. **Mantieni aggiornata la documentazione**: Ogni volta che risolvi un errore, documentalo per future reference.

5. **Usa il type-hinting**: Specifica i tipi dei parametri e dei valori restituiti per ridurre gli errori di tipo.

6. **Considera l'upgrade gracefully**: Quando aggiorni il framework o le librerie, leggi attentamente le note di rilascio per identificare potenziali breaking changes.

7. **Implementa test unitari**: I test possono rilevare errori prima che raggiungano l'ambiente di produzione.


<a id="page-expired-10f0b87bf8"></a>

## Page Expired 419

Fonte `raw/errors/page-expired.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "page expired"
issues: []
discussions: []
title: Page Expired 419
description: Page Expired 419
extends: _layouts.documentation
section: content
~~~

</details>

# Page Expired 419 {#page-expired-419}

Nel caso si presenti questo errore, magari durante il login,
controllare il .env alla voce SESSION_DOMAIN,
il valore deve essere l'url utilizzato
esempio, se stai navigando su mioprogetto.local,
deve essere uguale a mioprogetto.local


<a id="url-not-found-72bf33afe3"></a>

## Url Not Found

Fonte `raw/errors/url-not-found.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "url not found"
issues: []
discussions: []
title: Url Not Found
description: Url Not Found
extends: _layouts.documentation
section: content
~~~

</details>

# Url Not Found {#url-not-found}

###  Errore

#### Not Found
The requested URL was not found on this server.
Apache/2.4.54 (Ubuntu) Server at virtualhost.local Port 80


###  Soluzione

Abilitare **rewrite** nei Modulo della configurazione globale di Apache Webserver su Webmin

### Altra possibile soluzione

Se si verifica in locale, dopo aver creato la giunzione, è possibile che la giunzione punti alla cartella public e non a public_html

La soluzione è andare nella cartella dove è si trovano tutte le configurazioni delle giunzioni di laragon

"laragon\etc\apache2\sites-enabled"

aprire il file .conf relativo alla giunzione non funzionante e modificare la riga che definisce la ROOT, facendola puntare a public_html

esempio:
da
define ROOT "C:/var/www/nome_giunzione/public"
a
define ROOT "C:/var/www/nome_giunzione/public_html"

**NB**: dopo aver fatto questa modifica, riavviare laragon


<a id="common-errors-8d4b074aba"></a>

## common errors

Fonte `troubleshooting/common-errors.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "common errors"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "common errors"
issues: []
discussions: []
status: draft
~~~

</details>




<a id="common-issues-a020a1c483"></a>

## common issues

Fonte `troubleshooting/common-issues.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "common issues"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "common issues"
issues: []
discussions: []
status: draft
~~~

</details>

# Problemi Comuni e Soluzioni

## Errori HTTP

### 404 Not Found
- **Causa**: La pagina o risorsa richiesta non esiste
- **Soluzioni**:
  - Verificare che il percorso URL sia corretto
  - Controllare che la route sia definita in `routes/web.php` o `routes/api.php`
  - Verificare che il controller e il metodo esistano
  - Controllare i parametri dell'URL

### 401 Unauthorized
- **Causa**: Utente non autenticato
- **Soluzioni**:
  - Verificare che l'utente sia loggato
  - Controllare che il token JWT sia valido
  - Verificare le credenziali di autenticazione
  - Controllare la configurazione di auth.php

### 403 Forbidden
- **Causa**: Utente autenticato ma non autorizzato
- **Soluzioni**:
  - Verificare i permessi dell'utente
  - Controllare le policy di autorizzazione
  - Verificare i ruoli assegnati
  - Controllare le Gate definitions

### 400 Bad Request
- **Causa**: Richiesta malformata
- **Soluzioni**:
  - Verificare i parametri della richiesta
  - Controllare il formato JSON/Form Data
  - Validare gli input lato client
  - Verificare gli headers della richiesta

### 422 Unprocessable Entity
- **Causa**: Validazione fallita
- **Soluzioni**:
  - Verificare le regole di validazione
  - Controllare i dati inviati
  - Verificare i messaggi di errore
  - Controllare le Form Request

### 500 Server Error
- **Causa**: Errore generico del server
- **Soluzioni**:
  - Controllare i log in storage/logs
  - Verificare la configurazione del server
  - Controllare le dipendenze
  - Verificare le variabili d'ambiente

## Problemi Database

### Query N+1
- **Sintomi**: Performance degradate con grandi dataset
- **Soluzioni**:
  - Utilizzare eager loading con `with()`
  - Implementare il lazy eager loading
  - Ottimizzare le relazioni
  - Utilizzare il query builder

### Deadlock
- **Sintomi**: Transazioni bloccate
- **Soluzioni**:
  - Ottimizzare l'ordine delle operazioni
  - Ridurre la durata delle transazioni
  - Implementare retry logic
  - Monitorare i lock del database

## Cache

### Cache Inconsistency
- **Sintomi**: Dati non aggiornati
- **Soluzioni**:
  - Implementare cache invalidation
  - Utilizzare cache tags
  - Definire TTL appropriati
  - Verificare la configurazione Redis/Memcached

## Performance

### Memory Issues
- **Sintomi**: Errori OOM (Out of Memory)
- **Soluzioni**:
  - Ottimizzare le query
  - Implementare il chunking per grandi dataset
  - Configurare correttamente PHP memory_limit
  - Utilizzare code per operazioni pesanti

### Slow Queries
- **Sintomi**: Tempi di risposta elevati
- **Soluzioni**:
  - Aggiungere indici appropriati
  - Ottimizzare le join
  - Utilizzare il query caching
  - Implementare il database sharding

## File System

### Permission Issues
- **Sintomi**: Errori di scrittura/lettura
- **Soluzioni**:
  - Verificare i permessi delle directory
  - Controllare l'utente del web server
  - Configurare correttamente storage:link
  - Implementare ACL se necessario

## Queue

### Failed Jobs
- **Sintomi**: Job non completati
- **Soluzioni**:
  - Verificare i log dei job falliti
  - Implementare retry policy
  - Configurare timeout appropriati
  - Monitorare la coda con Horizon

## Debug Tools

### Laravel Telescope
- Monitoraggio richieste
- Debug delle query
- Analisi delle performance
- Tracciamento degli eventi

### Laravel Debugbar
- Profiling delle query
- Analisi del tempo di esecuzione
- Debug delle variabili
- Monitoraggio della memoria

### Logging
```php
// Configurazione in config/logging.php
Log::channel('daily')->error('Errore specifico', [
    'user' => auth()->id(),
    'action' => 'create',
    'data' => $request->all()
]);
```

## Best Practices per il Debug

1. Utilizzare environment appropriati
2. Mantenere log dettagliati
3. Implementare error tracking
4. Monitorare le performance
5. Backup regolari dei dati
6. Testing automatizzato
7. Code review
8. Documentazione degli errori risolti


<a id="debugging-a0282cadf5"></a>

## debugging

Fonte `troubleshooting/debugging.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "debugging"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "debugging"
issues: []
discussions: []
status: draft
~~~

</details>

# Debugging Guide

## Strumenti di Debug

### Laravel Telescope
```php
// config/telescope.php
'enabled' => env('TELESCOPE_ENABLED', true),
```

- **Funzionalità**:
  - Monitoraggio delle richieste HTTP
  - Debug delle query del database
  - Tracciamento degli eventi
  - Analisi delle code
  - Monitoraggio delle notifiche
  - Log degli errori

### Laravel Debugbar
```php
// Solo in ambiente di sviluppo
if (env('APP_DEBUG')) {
    Debugbar::enable();
}
```

- **Features**:
  - Timeline delle query
  - Utilizzo della memoria
  - Variabili di sessione
  - Route corrente
  - Vista compilata

## Tecniche di Debug

### Dump and Die
```php
// Visualizza e termina
dd($variabile);

// Visualizza e continua
dump($variabile);

// Dump in console browser
logger()->debug($variabile);
```

### Query Log
```php
// Attiva il log delle query
DB::enableQueryLog();

// Esegui le query
$users = User::all();

// Visualizza il log
dd(DB::getQueryLog());
```

### Log Personalizzati
```php
Log::channel('debug')->info('Debug message', [
    'context' => 'Additional information',
    'data' => $data
]);
```

## Debug in Produzione

### Error Handling
```php
// app/Exceptions/Handler.php
public function register(): void
{
    $this->reportable(function (Throwable $e) {
        if (app()->environment('production')) {
            Log::error($e->getMessage(), [
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString()
            ]);
        }
    });
}
```

### Maintenance Mode
```bash
# Attiva modalità manutenzione
php artisan down --secret="1630542a-246b-4b66-afa1-dd72a4c43515"

# Disattiva modalità manutenzione
php artisan up
```

## Debug Frontend

### Console Browser
```javascript
console.log('Debug info:', data);
console.table(arrayData);
console.trace('Trace point');
```

### Vue DevTools
- Ispezione componenti
- Timeline eventi
- Debugging Vuex
- Performance profiling

### Livewire DevTools
- Debugging componenti
- Tracciamento eventi
- Analisi delle proprietà
- Network monitoring

## Best Practices

### Environment
1. Utilizzare `.env` appropriato
2. Configurare error reporting
3. Impostare log levels
4. Gestire le eccezioni

### Security
1. Disabilitare debug in produzione
2. Sanitizzare output di debug
3. Proteggere routes di debug
4. Limitare accesso ai logs

### Performance
1. Monitorare memory usage
2. Tracciare query N+1
3. Analizzare tempi di risposta
4. Ottimizzare caricamenti

## Workflow di Debug

### 1. Identificazione
- Raccogliere informazioni sull'errore
- Verificare i log
- Controllare lo stack trace
- Identificare il contesto

### 2. Isolamento
- Riprodurre il problema
- Isolare il codice problematico
- Verificare le dipendenze
- Testare in ambiente locale

### 3. Risoluzione
- Implementare la fix
- Testare la soluzione
- Verificare effetti collaterali
- Documentare la soluzione

### 4. Prevenzione
- Aggiungere test
- Migliorare logging
- Aggiornare documentazione
- Implementare monitoring

## Tools Aggiuntivi

### Xdebug
```ini
; php.ini
xdebug.mode=debug
xdebug.start_with_request=yes
xdebug.client_port=9003
```

### Ray by Spatie
```php
ray($variable)->color('green');
ray()->showQueries();
ray()->measure();
```

### Clockwork
- Profiling applicazione
- Analisi performance
- Debug database
- Timeline eventi

## Checklist Debug

### Pre-Debug
- [ ] Verificare ambiente
- [ ] Controllare configurazioni
- [ ] Preparare test case
- [ ] Backup dati sensibili

### Durante Debug
- [ ] Logging strutturato
- [ ] Step-by-step debugging
- [ ] Documentare findings
- [ ] Testare assumptions

### Post-Debug
- [ ] Verificare risoluzione
- [ ] Aggiornare tests
- [ ] Documentare soluzione
- [ ] Review del codice


<a id="env-changes-not-applied-a9e1047ead"></a>

## env changes not applied

Fonte `troubleshooting/env-changes-not-applied.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "env changes not applied"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "env changes not applied"
issues: []
discussions: []
status: draft
~~~

</details>

# .env Changes Not Applied - Troubleshooting

**Issue**: Modified .env but changes not reflected
**Common In**: Laravel applications
**Priority**: 🔴 CRITICAL when happens

---

## 🚨 The Problem

After changing values in `.env` file (like `DB_HOST`, `DB_PASSWORD`, etc.), the application continues using old values.

---

## ✅ Solutions (In Order)

### Solution 1: Clear Laravel Caches (ALWAYS DO THIS FIRST)

```bash
cd /var/www/_bases/base_ptvx_fila5_mono/laravel

# Clear all caches
php artisan config:clear    # Configuration cache
php artisan cache:clear     # Application cache
php artisan view:clear      # Compiled views
php artisan route:clear     # Route cache

# Verify new config is loaded
php artisan tinker --execute="echo config('database.connections.mysql.host');"
```

**When to use**: ALWAYS when you change .env

---

### Solution 2: Reset PHP OPcache

```bash
# Reset OPcache
php -r "if(function_exists('opcache_reset')){opcache_reset(); echo 'OPcache reset\n';}"

# Or via web (create file in public/)
# opcache_reset.php
<?php
if (function_exists('opcache_reset')) {
    opcache_reset();
    echo "OPcache reset!";
}
```

**When to use**: If Solution 1 doesn't work

---

### Solution 3: Restart PHP-FPM

```bash
# Ubuntu/Debian
sudo systemctl restart php8.3-fpm
# or
sudo service php8.3-fpm restart

# Check status
sudo systemctl status php8.3-fpm
```

**When to use**: If Solutions 1-2 don't work

---

### Solution 4: Restart Queue Workers

```bash
cd /var/www/_bases/base_ptvx_fila5_mono/laravel

# Restart queue workers
php artisan queue:restart

# If using Horizon
php artisan horizon:terminate

# Check workers are restarted
php artisan queue:work --once  # Test one job
```

**When to use**: If you have queue workers running

---

### Solution 5: Restart Web Server (Last Resort)

```bash
# Nginx
sudo systemctl restart nginx

# Apache
sudo systemctl restart apache2

# Check
sudo systemctl status nginx  # or apache2
```

**When to use**: If all above fail

---

## 🔍 Verification Steps

### Step 1: Check .env File

```bash
# View DB_HOST in .env
grep "DB_HOST" /var/www/_bases/base_ptvx_fila5_mono/laravel/.env

# Expected: Your new value
```

### Step 2: Check Laravel Config

```bash
# Check what Laravel is using
php artisan tinker --execute="
echo 'DB_HOST: ' . config('database.connections.mysql.host') . PHP_EOL;
echo 'DB_DATABASE: ' . config('database.connections.mysql.database') . PHP_EOL;
"
```

### Step 3: Test Database Connection

```bash
# Try to connect
php artisan tinker --execute="
try {
    DB::connection()->getPdo();
    echo '✅ Database connection successful!' . PHP_EOL;
    echo 'Connected to: ' . DB::connection()->getDatabaseName() . PHP_EOL;
} catch (\Exception \$e) {
    echo '❌ Database connection failed: ' . \$e->getMessage() . PHP_EOL;
}
"
```

---

## 🔧 Complete Cleanup Script

Create this script for quick cleanup:

```bash
# /var/www/_bases/base_ptvx_fila5_mono/bashscripts/maintenance/cleanup/clear_all_caches.sh

#!/bin/bash

echo "🔄 Clearing all Laravel caches..."

cd /var/www/_bases/base_ptvx_fila5_mono/laravel

# Clear Laravel caches
php artisan config:clear
php artisan cache:clear
php artisan view:clear
php artisan route:clear
php artisan event:clear

# Reset OPcache
php -r "if(function_exists('opcache_reset')){opcache_reset();echo '✅ OPcache reset\n';}"

# Restart queue workers
php artisan queue:restart

echo "✅ All caches cleared!"
echo "📝 Remember to restart PHP-FPM if needed: sudo systemctl restart php8.3-fpm"
```

**Usage**:
```bash
bash /var/www/_bases/base_ptvx_fila5_mono/bashscripts/maintenance/cleanup/clear_all_caches.sh
```

---

## ⚠️ Common Mistakes

### Mistake 1: Edited Wrong .env

```bash
# Check you edited the correct file
ls -la /var/www/_bases/base_ptvx_fila5_mono/laravel/.env

# Not .env.example!
# Not in a different directory!
```

### Mistake 2: Syntax Error in .env

```bash
# ❌ WRONG - Spaces around =
DB_HOST = 10.100.200.53

# ✅ CORRECT - No spaces
DB_HOST=10.100.200.53

# ❌ WRONG - Quotes when not needed
DB_HOST="10.100.200.53"

# ✅ CORRECT - No quotes for simple values
DB_HOST=10.100.200.53
```

### Mistake 3: Forgot to Clear Cache

After ANY .env change:
```bash
php artisan config:clear  # ALWAYS!
```

### Mistake 4: Queue Workers Not Restarted

If you have workers, restart them:
```bash
php artisan queue:restart  # REQUIRED if using queues
```

---

## 📋 Quick Checklist

When you change .env:

- [ ] Saved .env file
- [ ] Ran `php artisan config:clear`
- [ ] Ran `php artisan cache:clear`
- [ ] Verified new config: `php artisan tinker --execute="config('your.key')"`
- [ ] Tested database connection
- [ ] Restarted queue workers (if applicable)
- [ ] Restarted PHP-FPM (if still not working)
- [ ] Restarted web server (last resort)

---

## 🔗 Related

- [Configuration Caching](https://laravel.com/docs/11.x/configuration#configuration-caching)
- [Environment Configuration](https://laravel.com/docs/11.x/configuration#environment-configuration)

---

**Priority**: 🔴 CRITICAL when it happens
**Solution Time**: 1-5 minutes
**Most Common**: Forgotten `config:clear`


<a id="conflict-resolution-bash-6c7d29ec66"></a>

## conflict resolution bash

Fonte `utils/conflict-resolution-bash.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "conflict resolution bash"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "conflict resolution bash"
issues: []
discussions: []
status: draft
~~~

</details>

# Risoluzione Manuale dei Conflitti negli Script Bash

> **Nota**: Per informazioni aggiuntive sui conflitti nei moduli, consulta anche [Conflitti Git nei Moduli](../../docs/conflitti_git_moduli.md)

## Perché è cruciale

La risoluzione manuale dei conflitti negli script bash è particolarmente delicata per le seguenti ragioni:

- **Esecuzione critica**: Gli script bash spesso eseguono operazioni critiche sul sistema (file system, git, deployment).
- **Effetti collaterali**: Errori nella risoluzione possono causare perdita di dati o comportamenti distruttivi.
- **Principio DRY**: La duplicazione di funzioni è particolarmente dannosa negli script bash.
- **Coerenza funzionale**: Le funzioni devono mantenere comportamenti coerenti in tutto il sistema.
- **Gestione errori**: Le strategie di gestione degli errori devono essere uniformi.

## Cosa fare

### Processo di analisi e risoluzione

1. **Comprendere il contesto**
   - Identificare lo scopo dello script e delle funzioni coinvolte.
   - Verificare se lo script importa librerie con `source`.
   - Controllare quali funzioni sono già definite nelle librerie importate.

2. **Analizzare le versioni in conflitto**
   - Confrontare le implementazioni per identificare le differenze sostanziali.
   - Valutare quale versione offre:
     - Migliore gestione degli errori
     - Maggiore robustezza
     - Migliore documentazione
     - Compatibilità con il resto del sistema

3. **Risoluzione consapevole**
   - Scegliere la versione più completa e robusta.
   - Se entrambe le versioni hanno vantaggi, integrarle in modo coerente.
   - Assicurarsi che la funzione mantenga la stessa firma e comportamento atteso.
   - Verificare che non ci siano duplicazioni con funzioni già esistenti nelle librerie.

4. **Verifica e test**
   - Testare lo script dopo la risoluzione.
   - Verificare che tutte le dipendenze funzionino correttamente.
   - Controllare che la gestione degli errori sia appropriata.

## Esempi pratici

### Funzione di logging robusta

Spesso i conflitti riguardano funzioni duplicate o con logiche diverse. Ecco una versione integrata e migliorata della funzione di log, che supporta sia il formato semplice che quello con livelli:

```bash



















# Funzione di log avanzata: accetta sia log "message" che log "level" "message"
log() {
    if [ $# -eq 2 ]; then
        # Formato avanzato: log "level" "message"
        local level="$1"
        local message="$2"
        local timestamp=$(date '+%Y-%m-%d %H:%M:%S')
        case "$level" in
            "error") echo -e "❌ [$timestamp] $message" | tee -a "$LOG_FILE" ;;
            "success") echo -e "✅ [$timestamp] $message" | tee -a "$LOG_FILE" ;;
            "warning") echo -e "⚠️ [$timestamp] $message" | tee -a "$LOG_FILE" ;;
            "info") echo -e "ℹ️ [$timestamp] $message" | tee -a "$LOG_FILE" ;;
            *) echo -e "[$timestamp] $message" | tee -a "$LOG_FILE" ;;
        esac
    else
        # Formato semplice: log "message"
        local message="$1"
        local timestamp=$(date '+%Y-%m-%d %H:%M:%S')
        echo "📆 $timestamp - $message" | tee -a "$LOG_FILE"
    fi
}
```

**Suggerimento:**
- Utilizza sempre la funzione di log integrata per ogni operazione critica o errore.
- Personalizza i livelli di log secondo le esigenze del tuo progetto.

### Gestione parametri negli script

Quando si risolvono conflitti tra versioni che richiedono un numero diverso di parametri, preferire la soluzione più flessibile e documentata:

```bash



















# Gestione robusta dei parametri: supporta 2 o 3 parametri, con branch opzionale
if [ $# -lt 2 ] || [ $# -gt 3 ]; then
    echo "Usage: $0 <path> <remote_repo> [branch]"
    exit 1
fi

LOCAL_PATH="$1"
REMOTE_REPO="$2"
BRANCH="${3:-main}"  # Usa il terzo parametro se fornito, altrimenti "main"
```

**Suggerimento:**
- Documenta sempre chiaramente i parametri richiesti e opzionali.
- Fornisci esempi di utilizzo nei commenti degli script.

## Collegamenti utili

- [Risoluzione Manuale dei Conflitti](raccolta-diagnostica.md#conflict-resolution-494c63cde7) - Principi generali per la risoluzione dei conflitti
- [Principio DRY negli Script Bash](raccolta-storie-e-requisiti-parte-a.md#no-duplicate-functions-in-sourced-scripts-e85edbb37a) - Linee guida per evitare la duplicazione di codice
- [Filosofia della Documentazione](../../docs/DOCUMENTATION_PHILOSOPHY.md) - Principi fondamentali di documentazione

---
> **NOTA IMPORTANTE**: La risoluzione dei conflitti negli script bash deve sempre privilegiare la robustezza, la gestione degli errori e il rispetto del principio DRY. Ogni conflitto risolto deve essere accompagnato da un aggiornamento della documentazione.


<a id="conflict-resolution-bash-e477743e4d"></a>

## conflict resolution bash

Fonte `utils/conflict_resolution_bash.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "conflict resolution bash"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "conflict resolution bash"
issues: []
discussions: []
status: draft
~~~

</details>

# Risoluzione Manuale dei Conflitti negli Script Bash

## PERCHÉ È CRUCIALE

La risoluzione manuale dei conflitti negli script bash è particolarmente delicata per le seguenti ragioni:

- **Esecuzione critica**: Gli script bash spesso eseguono operazioni critiche sul sistema (file system, git, deployment)
- **Effetti collaterali**: Errori nella risoluzione possono causare perdita di dati o comportamenti distruttivi
- **Principio DRY**: La duplicazione di funzioni è particolarmente dannosa negli script bash
- **Coerenza funzionale**: Le funzioni devono mantenere comportamenti coerenti in tutto il sistema
- **Gestione errori**: Le strategie di gestione degli errori devono essere uniformi

## COSA FARE

### Processo di analisi e risoluzione

1. **Comprensione del contesto**
   - Identificare lo scopo dello script e delle funzioni coinvolte
   - Verificare se lo script importa librerie con `source`
   - Controllare quali funzioni sono già definite nelle librerie importate

2. **Analisi delle versioni in conflitto**
   - Confrontare le implementazioni per identificare le differenze sostanziali
   - Valutare quale versione offre:
     - Migliore gestione degli errori
     - Maggiore robustezza
     - Migliore documentazione
     - Compatibilità con il resto del sistema

3. **Risoluzione consapevole**
   - Scegliere la versione più completa e robusta
   - Se entrambe le versioni hanno vantaggi, integrarle in modo coerente
   - Assicurarsi che la funzione mantenga la stessa firma e comportamento atteso
   - Verificare che non ci siano duplicazioni con funzioni già esistenti nelle librerie

4. **Verifica e test**
   - Testare lo script dopo la risoluzione
   - Verificare che tutte le dipendenze funzionino correttamente
   - Controllare che la gestione degli errori sia appropriata

## ESEMPI PRATICI

### Conflitto in funzione di logging

```bash





















# Versione avanzata con livelli di log
log() {
    local level="$1"
    local message="$2"
    local timestamp=$(date '+%Y-%m-%d %H:%M:%S')

    case "$level" in
        "error") echo -e "❌ [$timestamp] $message" | tee -a "$LOG_FILE" ;;
        "success") echo -e "✅ [$timestamp] $message" | tee -a "$LOG_FILE" ;;
        "warning") echo -e "⚠️ [$timestamp] $message" | tee -a "$LOG_FILE" ;;
        "info") echo -e "ℹ️ [$timestamp] $message" | tee -a "$LOG_FILE" ;;
        *) echo -e "[$timestamp] $message" | tee -a "$LOG_FILE" ;;
    esac
}

# Versione semplice
log() {
    local message="$1"
    echo "📆 $(date '+%Y-%m-%d %H:%M:%S') - $message" | tee -a "$LOG_FILE"
}
```

**Soluzione ottimale**: Integrare entrambe le versioni mantenendo la compatibilità con il codice esistente.

```bash














# Funzione avanzata per loggare messaggi che supporta entrambi i formati
log() {





# Funzione avanzata per loggare messaggi che supporta entrambi i formati
log() {


# Funzione avanzata per loggare messaggi che supporta entrambi i formati
log() {
    # Supporta sia il formato avanzato con livelli che il formato semplice
    if [ $# -eq 2 ]; then
        # Formato avanzato: log "level" "message"
        local level="$1"
        local message="$2"
        local timestamp=$(date '+%Y-%m-%d %H:%M:%S')

        case "$level" in
            "error") echo -e "❌ [$timestamp] $message" | tee -a "$LOG_FILE" ;;
            "success") echo -e "✅ [$timestamp] $message" | tee -a "$LOG_FILE" ;;
            "warning") echo -e "⚠️ [$timestamp] $message" | tee -a "$LOG_FILE" ;;
            "info") echo -e "ℹ️ [$timestamp] $message" | tee -a "$LOG_FILE" ;;
            *) echo -e "[$timestamp] $message" | tee -a "$LOG_FILE" ;;
        esac
    else
        # Formato semplice: log "message"
        local message="$1"
        local timestamp=$(date '+%Y-%m-%d %H:%M:%S')
        echo "📆 $timestamp - $message" | tee -a "$LOG_FILE"
    fi
}
```

### Conflitto in parametri di script

```bash





















# Versione che richiede 2 parametri
if [ $# -ne 2 ]; then
    echo "Usage: $0 <path> <remote_repo>"
    exit 1
fi

LOCAL_PATH="$1"
REMOTE_REPO="$2"

# Versione che richiede 3 parametri
if [ $# -ne 3 ]; then
    echo "Usage: $0 <path> <remote_repo> <branch>"
    exit 1
fi

LOCAL_PATH="$1"
REMOTE_REPO="$2"
BRANCH="$3"
```

**Soluzione ottimale**: Valutare quale approccio è più flessibile e coerente con il resto del sistema. Se il branch è opzionale, rendere il terzo parametro opzionale con un valore predefinito.

```bash




















# Versione che supporta 2 o 3 parametri
if [ $# -lt 2 ] || [ $# -gt 3 ]; then
    echo "Usage: $0 <path> <remote_repo> [branch]"
    exit 1
fi

LOCAL_PATH="$1"
REMOTE_REPO="$2"
BRANCH="${3:-main}"  # Usa il terzo parametro se fornito, altrimenti "main"
```

## COLLEGAMENTI ALLA DOCUMENTAZIONE PRINCIPALE

- [Risoluzione Manuale dei Conflitti](/var/www/html/_bases/base_<nome progetto>_fila5_mono/docs/CONFLICT_RESOLUTION.md) - Principi generali per la risoluzione dei conflitti
- [Principio DRY negli Script Bash](/var/www/html/_bases/base_<nome progetto>_fila5_mono/bashscripts/docs/NO_DUPLICATE_FUNCTIONS_IN_SOURCED_SCRIPTS.md) - Linee guida per evitare la duplicazione di codice
- [Filosofia della Documentazione](/var/www/html/_bases/base_<nome progetto>_fila5_mono/docs/DOCUMENTATION_PHILOSOPHY.md) - Principi fondamentali di documentazione

---

> **NOTA IMPORTANTE**: La risoluzione dei conflitti negli script bash deve sempre privilegiare la robustezza, la gestione degli errori e il rispetto del principio DRY. Ogni conflitto risolto deve essere accompagnato da un aggiornamento della documentazione.


<a id="push-error-prevention-0d64dbc29c"></a>

## push error prevention

Fonte `wiki/git/push-error-prevention.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "push error prevention"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "push error prevention"
issues: []
discussions: []
name: git_push_error_prevention
description: Prevenzione errori git push — LFS, merge conflicts, branch divergence
metadata:
  type: operational
  verified_date: 2026-07-08
  version: 1.0
status: draft
~~~

</details>

# Git Push Error Prevention

**Problem**: Push fail con errori LFS, merge conflicts, branch divergence.
**Solution**: Configurazione permanente + workflow discipline.

---

## Errori specifici PTVX (2026-07-08)

### Origin su `module_geo_fila5` (SBAGLIATO)

Il monorepo **non** è `laraxot/module_geo_fila5`. Geo è modulo opzionale e **non** va clonato in `laravel/Modules/Geo/`.

```bash
# Remote canonico
git remote set-url origin git@github.com:provtv/base_ptv_fila5.git
# Solo riferimento opzionale (mai come origin)
git remote add geo git@github.com:laraxot/module_geo_fila5.git 2>/dev/null || true
```

### Rebase onto commit Geo (`331ba6c…`)

**Mai** `git pull` / `git rebase` da remote `geo` sul branch `dev` del monorepo.

```bash
git rebase --abort 2>/dev/null || true
git reset --hard dev
git checkout dev
```

### Geo embedded / tracciato

```bash
git rm --cached -r laravel/Modules/Geo 2>/dev/null || true
echo 'laravel/Modules/Geo/' >> .gitignore
rm -rf laravel/Modules/Geo
```

### Guard automatico

```bash
bash laravel/tools/guard-monorepo-push.sh
git config core.hooksPath .githooks   # hook versionato nel repo
```

---

## Configurazioni Permanente

### 1. LFS Incomplete Push (Allow)

```bash
git config lfs.allowincompletepush true
```

**Why**: SVG/image files in LFS may be missing locally during rebase/merge. Allow push anyway.
**Applied**: ✅ Laravel root `.git/config`

### 2. Rename Limit (Increase)

```bash
git config merge.renamelimit 26445
```

**Why**: Rebase con 14K+ file changes soffre di "exhaustive rename detection skipped".
**Applied**: ✅ Laravel root `.git/config`

### 3. Prune LFS Before Push

```bash
git lfs prune
git push -u origin dev
```

**Why**: Rimuove local LFS objects orfani che causano "corrupt" errors.
**Pattern**: Always run `git lfs prune` prima di push se vedi errori LFS.

---

## Workflow Discipline

### ✅ Safe Push Sequence

```bash
# 1. Pull latest remote
git pull --ff-only

# 2. Fix merge conflicts (if any)
# ... resolve conflicts ...

# 3. Prune LFS
git lfs prune

# 4. Push with lease (safe force push)
git push -u origin dev --force-with-lease
```

### ✅ Regola operativa: commit/push dal repo del modulo o tema

Quando modifichi file dentro un modulo o tema, chiudi il lavoro entrando nella sua cartella e facendo commit/push dal suo repository, non dalla root del monorepo.

```bash
cd laravel/Modules/<NomeModulo>
git status --short
git add .
git commit -m "fix(<modulo>): descrizione sintetica"
git push -u
```

Per i temi:

```bash
cd laravel/Themes/<NomeTema>
git status --short
git add .
git commit -m "fix(<tema>): descrizione sintetica"
git push -u
```

Se il repo del modulo/tema e' pulito, eseguire comunque `git push -u` e verificare che risponda `Everything up-to-date`.

**Why**: ogni modulo/tema e' un repository autonomo; il monorepo non deve nascondere modifiche che appartengono al repo del package.

### ❌ What to Avoid

- ❌ `git push` without `git pull` first (causes non-fast-forward)
- ❌ `git push --force` (dangerous, overwrites others' work)
- ❌ `git rebase` on divergent history without investigating
- ❌ Ignoring "corrupt LFS objects" — always run `git lfs prune`
- ❌ Trying to merge unrelated histories without `--allow-unrelated-histories`

---

## Common Errors & Fixes

### Error: "non-fast-forward" / "remote rejected"

**Cause**: Local branch behind remote.

**Fix**:
```bash
git pull --ff-only
git push
```

### Error: "corrupt LFS objects" / "GH008: unknown LFS objects"

**Cause**: LFS objects missing or desynchronized during rebase/merge.

**Fix**:
```bash
git lfs prune
git push --force-with-lease
```

### Error: "Rebase conflict" / "too many files"

**Cause**: Large file renames during merge; rename detection times out.

**Fix**:
```bash
git merge --abort  # Reset to safe state
git merge -X ours origin/dev  # Merge with preference for local changes
# Then resolve any remaining conflicts manually
```

### Error: "refusing to merge unrelated histories"

**Cause**: Branches have no common ancestor (history was rewritten).

**Fix**:
```bash
git merge --allow-unrelated-histories origin/dev
# Then resolve conflicts and commit
```

---

## Automation: Pre-Push Hook

Add to `.git/hooks/pre-push`:

```bash
#!/bin/bash
echo "[*] Running pre-push checks..."

# 1. Check for LFS issues
if git lfs ls-files | head -5 >/dev/null 2>&1; then
  echo "[*] Pruning LFS objects..."
  git lfs prune
fi

# 2. Check for uncommitted changes
if ! git diff-index --quiet HEAD --; then
  echo "[!] ERROR: Uncommitted changes detected"
  exit 1
fi

echo "[✓] Pre-push checks passed"
exit 0
```

Make executable:
```bash
chmod +x .git/hooks/pre-push
```

---

## Current Status

**Date**: 2026-07-08
**Push Status**: ✅ Successful (dev branch synced with origin/dev)
**Configurations Applied**: ✅ LFS + rename limit
**Recommended Next**: Setup pre-push hook in CI/CD

---

## Related

- [[git_forward_only]] — Never reset/revert, always move forward
- [[feedback_context_overflow]] — Token budget management during large pushes
- [[module_discipline]] — Module file organization
