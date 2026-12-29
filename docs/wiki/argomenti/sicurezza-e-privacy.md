---
title: "Geo · Sicurezza e privacy"
type: reference
status: active
created: 2026-12-24
updated: 2026-12-24
tags: [wiki, geo, sicurezza-e-privacy]
qmd: "Geo Sicurezza e privacy"
---

# Geo · Sicurezza e privacy

Note del modulo su questo argomento. Ogni sezione vale alla data scritta nei metadati della sua fonte: prima di applicarla va confrontata con il codice, le decisioni in `docs/adr/` e i contratti.

- [Architectural Rules & Guidelines](#architecture-rules-e70c08395c) · `gdpr/docs/architecture-rules.md`
- [Root file policy](#root-file-policy-0a4f068f7b) · `root-file-policy.md`
- [agents-policy](#agents-policy-5652d9e6f2) · `root-md-files/agents-policy.md`
- [Architettura Web Root: public_html vs laravel/public](#document-root-security-2cebf78bc4) · `wiki/architecture/document-root-security.md`

<a id="architecture-rules-e70c08395c"></a>

## Architectural Rules & Guidelines

Fonte `gdpr/docs/architecture-rules.md`

This module adheres to the **Laraxot Architecture** and **Super Cow Methodology**.

For strict coding standards, Filament extension rules, and PHPStan guidelines, please refer to the central documentation in the **Xot Module**:

-   [Super Cow Methodology](../../Xot/docs/super_cow_methodology.md)
-   [PHP Quality Guide](../../Xot/docs/php_quality_guide.md)
-   [Filament Extension Rules](../reference/raccolta-interfaccia.md#filament-extension-rules-7839f03c51)

**Key Principles:**
1.  **DRY & KISS**: Don't repeat yourself, keep it simple.
2.  **Zero Errors**: PHPStan Level 10 compliance is mandatory.
3.  **XotBase**: Always extend `XotBase` classes, never Filament classes directly.
4.  **Translations**: Use `LangServiceProvider` for automatic label resolution.


<a id="root-file-policy-0a4f068f7b"></a>

## Root file policy

Fonte `root-file-policy.md`

Updated: 2026-07-08

Root hygiene for this owner follows the project rule: no root .txt files, at most four root .md files, and at most one root .code-workspace named after the module or theme.

Archived root files live in:

- docs/root-txt-files/ (3 files)
- docs/root-md-files/ (25 files)
- docs/root-code-workspace-files/ (4 files)

Current root counts after normalization: 4 markdown files, 0 workspace files.


<a id="agents-policy-5652d9e6f2"></a>

## agents-policy

Fonte `root-md-files/agents-policy.md`

AGENTS POLICY: gestione issue per agenti AI

Scopo: prevenire omissioni nel tracciamento del lavoro — ogni modifica significativa deve essere collegata a una issue GitHub.

Regole obbligatorie per tutti gli agenti AI e automazioni:
- Prima di aprire una PR, creare o collegare una issue che descriva lo scopo del lavoro.
- Includere nella descrizione della PR `Closes #<numero>` o `Refs #<numero>`.
- Se l'agente modifica file .md (documentazione, ADR, STANDARD), deve aggiornare la issue con lo stato e i riferimenti.
- Le actions CI (.github/workflows) verificheranno che PR e commit referenzino issue; altrimenti la CI creerà automaticamente una issue e segnalerà la PR.

Esempio flusso agente:
1. Agente identifica lavoro -> crea issue con template `linked_issue`.
2. Agente committa cambiamenti locali e apre PR includendo `Closes #<n>`.
3. CI verifica e approva; merge chiude la issue automaticamente.

Responsabilità umana: i maintainer devono rivedere le issue create automaticamente e assegnare le label appropriate.


<a id="document-root-security-2cebf78bc4"></a>

## Architettura Web Root: public_html vs laravel/public

Fonte `wiki/architecture/document-root-security.md`

#### Panoramica

In questo progetto, la directory radice del server web (Document Root) è configurata su `/var/www/_bases/base_fixcity_fila5/public_html`, invece della predefinita di Laravel `laravel/public`. 

Questa scelta non è estetica, ma risponde a precise direttive di **sicurezza**, **conformità** e **manutenibilità**.

---

title: "document root security"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "document root security"
issues: []
discussions: []
#### Razionale Tecnico

##### 1. Isolamento del Codice Sorgente (Security Isolation)
Il cuore dell'applicazione, il framework Laravel, i file di configurazione (`.env`), i log e il codice sorgente risiedono in una directory (`laravel/`) che è **fisicamente al di fuori** della portata del server web. 
- **Vantaggio**: Impedisce l'esposizione accidentale di segreti (chiavi API, password DB) in caso di errori di configurazione del server (es. file `.php` serviti come testo piano).

##### 2. Riduzione della Superficie di Attacco (Attack Surface Reduction)
Poiché solo gli asset compilati e l'entry point (`index.php`) sono esposti, un attaccante non può tentare di accedere direttamente a file sensibili come `composer.json`, `package.json` o file di configurazione dei moduli.
- **Vantaggio**: Protezione contro attacchi di tipo *Direct File Inclusion* (DFI) o *Path Traversal* puntati ai file di sistema del framework.

##### 3. Allineamento con gli Standard di Produzione (Production Parity)
Molti ambienti di hosting professionale, server Linux gestiti tramite cPanel/Plesk e architetture enterprise utilizzano directory come `public_html`, `www` o `web` come root. 
- **Vantaggio**: Il passaggio dall'ambiente di sviluppo alla produzione è trasparente e non richiede modifiche strutturali ai percorsi degli asset o alla configurazione del server.

##### 4. Gestione Centralizzata degli Asset
Gli asset di vari moduli e temi vengono copiati atomicamente in `public_html/assets/`. Questo permette di gestire le versioni e il caching in modo indipendente dal codice PHP, facilitando l'uso di CDN o proxy per le performance.

---

#### Regole per gli Agenti AI

1. **Mai** puntare a `laravel/public` per il caricamento di immagini, JS o CSS.
2. **Sempre** utilizzare percorsi relativi o assoluti che puntino a `public_html`.
3. In caso di build Vite/Mix, assicurarsi che l'output (`outDir`) sia configurato correttamente per popolare le sottodirectory di `public_html`.
4. La costante `LARAVEL_DIR` definita in `public_html/index.php` deve essere l'unico punto di contatto tra il mondo pubblico e il cuore dell'app.

---

*Ultimo aggiornamento: Aprile 2026*
