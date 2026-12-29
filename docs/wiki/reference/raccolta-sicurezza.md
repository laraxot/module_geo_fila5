---
title: "Geo · Sicurezza"
type: reference
qmd: "Geo Sicurezza indice delle fonti consolidate"
tags: [wiki, reference, laraxot]
created: 2026-12-23
updated: 2026-12-24
---

# Geo · Sicurezza

Le sezioni conservano i testi delle fonti elencate. Le indicazioni storiche vanno confrontate con le decisioni e i contratti correnti.

- [documentation policy](#documentation-policy-5401b3b060) · `claude/documentation-policy.md`
- [dependabot security policy](#dependabot-security-policy-d4201725d3) · `dependabot-security-policy.md`
- [auth](#auth-82d2527dd5) · `install/auth.md` · stato draft
- [permission](#permission-d475a5559b) · `install/permission.md`
- [auth](#auth-1e403d887e) · `it/config/auth.md` · stato draft
- [permission](#permission-e960849cb9) · `it/config/permission.md`
- [github](#github-d4f5d5b0f4) · `oauth/OAuth/github.md`
- [github](#github-5c77283058) · `oauth/github.md`
- [github](#github-05d3b722f8) · `oauth/oauth/github.md`
- [agents policy 1](#agents-policy-1-4ed00aaf63) · `raw/root-import/agents-policy-1.md`
- [agents policy](#agents-policy-937743ba2c) · `raw/root-import/agents-policy.md`
- [security 1](#security-1-854580ca3a) · `raw/root-import/security-1.md`
- [security](#security-73ac473bbe) · `raw/root-import/security.md`
- [Security Policy](#security-120955abed) · `root-md-files/security.md`
- [has authentication log](#has-authentication-log-fd7e72c94f) · `traits/has-authentication-log.md`
- [has authentication log](#has-authentication-log-03c1f2381c) · `traits/has_authentication_log.md`

<a id="documentation-policy-5401b3b060"></a>

## documentation policy

Fonte `claude/documentation-policy.md`

# Documentation Policy

## 📝 Documentation Rules

### Required per Module
- `docs/README.md` - Module overview
- Code-level PHPDoc for all public methods
- API documentation for endpoints
- Translation documentation for complex keys

### Style Guidelines
- **Clear, concise, examples-focused**: Use practical examples
- **Use emoji for visual hierarchy**: Enhance readability with appropriate emojis
- **Kebab-case**: Use lowercase with hyphens for file names
- **No dates in file names**: Use CHANGELOG.md for version history
- **Relative links**: Never use absolute paths

### File Naming Convention
- Use lowercase names with hyphens (kebab-case)
- Descriptive names that clearly indicate content
- No dates in file names
- Examples: `architecture-rules.md`, `development-tasks.md`, `common-pitfalls.md`

### Link Structure
All links should be relative to maintain portability:

```markdown
[Architecture Rules](../../claude/architecture-rules.md)
[Module Structure](raccolta-funzionalita.md#module-structure-a4929f00ef)
[Development Tasks](raccolta-funzionalita.md#development-tasks-0ec1ab1ed5)
```

## 📚 Centralized Documentation Structure

### Core Files
1. **[overview.md](raccolta-interfaccia.md#overview-51979c704f)** - Overview and quick start
2. **[architecture-rules.md](raccolta-architettura.md#architecture-rules-ac19b1d122)** - Critical architecture rules
3. **[module-structure.md](raccolta-funzionalita.md#module-structure-a4929f00ef)** - Module structure and conventions
4. **[development-tasks.md](raccolta-funzionalita.md#development-tasks-0ec1ab1ed5)** - Common development tasks
5. **[conventions.md](raccolta-funzionalita.md#conventions-1ebc7643b4)** - Code conventions and best practices
6. **[code-quality.md](raccolta-verifiche-parte-b.md#code-quality-bb2130d510)** - PHPStan, PHPMD, PHP Insights, Rector
7. **[common-pitfalls.md](raccolta-funzionalita.md#common-pitfalls-6375144603)** - Common mistakes to avoid
8. **[documentation-policy.md](raccolta-sicurezza.md#documentation-policy-5401b3b060)** - Documentation policies
9. **[framework-specifics.md](raccolta-funzionalita.md#framework-specifics-25f07c0768)** - Laravel Boost, Filament 4, etc.
10. **[laravel-boost.md](raccolta-funzionalita.md#laravel-boost-50fb2a4ac7)** - Laravel Boost specific guidelines
11. **[eloquent-properties.md](raccolta-funzionalita.md#eloquent-properties-a3a4796276)** - Critical information about property_exists() with Eloquent models

## 🧠 DRY and KISS Principles

### DRY (Don't Repeat Yourself)
- Zero duplication between files
- Centralized rules and guidelines
- Consistent examples and patterns

### KISS (Keep It Simple, Stupid)
- Linear and intuitive structure
- Dedicated files for each domain
- Quick navigation

### Maintainability
- Centralized updates
- Simplified versioning
- Guaranteed consistency

## 📖 Content Guidelines

### Business Logic First
Document the "WHY" not just the "WHAT" - focus on explaining the reasoning behind architectural decisions and implementation choices.

### Examples-Driven
Provide practical, real-world examples that developers can directly apply to their work.

### Progressive Disclosure
Start with fundamental concepts and progressively introduce more complex topics.

### Module-Specific Documentation
Each module should maintain its own detailed documentation in its `docs/` directory, following the same principles as the main documentation.

---

**Version**: 2.0 (Refactor DRY + KISS)
**File**: documentation-policy.md - Documentation standards and policies


<a id="dependabot-security-policy-d4201725d3"></a>

## dependabot security policy

Fonte `dependabot-security-policy.md`

# Dependabot & Security Policy

**Data:** 2026-05-26

## Overview

Ogni modulo e tema deve:
1. ✅ Monitorare security alerts via Dependabot
2. ✅ Mergiare patch/minor updates automaticamente
3. ✅ Revisionare major updates manualmente
4. ✅ Documentare vulnerabilità in SECURITY.md
5. ✅ Avere auto-merge configurato per patch (non-breaking)

---

## Configuration

### `.github/dependabot.yml` per root repo

```yaml
version: 2
updates:
  # Composer (PHP)
  - package-ecosystem: composer
    directory: "/laravel"
    schedule:
      interval: daily
      time: "04:00"
    open-pull-requests-limit: 10
    allow:
      - dependency-type: "direct"
      - dependency-type: "indirect"
    reviewers:
      - "marco76tv"
    auto-merge: true
    target-branch: "develop"

  # npm (Node.js)
  - package-ecosystem: npm
    directory: "/laravel/Modules/Xot"
    schedule:
      interval: daily
    open-pull-requests-limit: 10
    auto-merge: true
    target-branch: "develop"

  # GitHub Actions
  - package-ecosystem: "github-actions"
    directory: "/"
    schedule:
      interval: "weekly"
    open-pull-requests-limit: 5
```

---

## Processo

### 1. Controllare Alert Aperti

```bash
# Lista PR dependabot
gh pr list --app dependabot

# Dettagli di una PR
gh pr view <PR_NUMBER>

# Check security status
gh api repos/{owner}/{repo}/security/dependabot/alerts
```

### 2. Revisionare & Mergiare

- **Patch updates** (1.2.3 → 1.2.4): auto-merge ✅
- **Minor updates** (1.2.0 → 1.3.0): revisa, poi merge
- **Major updates** (1.0.0 → 2.0.0): revisa MOLTO bene, test completo

### 3. Documentare Vulnerabilità

Crea `SECURITY.md` in ogni modulo/tema:

```markdown
# Security Policy

## Vulnerabilità Risolte

### 2026-05 - CVSS 7.8 - Symfony XXE
- **Pacchetto:** symfony/http-foundation
- **Versione:** < 6.4.1
- **Fix:** Aggiornato a 6.4.2
- **Rimedio:** https://github.com/advisories/GHSA-xxxx-xxxx-xxxx

## Auto-Updates

Patche di sicurezza sono mergiate automaticamente.
Revisa le PR su GitHub se criticità detected.

## Report Security Issues

Email: security@provtv.it
```

---

## GitHub Actions Setup

Aggiungi a `.github/workflows/dependabot-auto-merge.yml`:

```yaml
name: Auto-merge Dependabot PR

on: pull_request

jobs:
  auto-merge:
    runs-on: ubuntu-latest
    if: dependabot.author && contains(github.event.pull_request.labels.*.name, 'dependencies')

    steps:
      - uses: fastify/github-action-merge-dependabot@v3.9.1
        with:
          github-token: ${{ secrets.GITHUB_TOKEN }}
          allow-major: false
```

---

## Systematics

**Weekly Check:**
1. `gh pr list --app dependabot` su ogni repo modulo/tema
2. Mergia patch (auto-merge farà il resto)
3. Revisa minor/major updates
4. Aggiorna SECURITY.md

**Mensile:**
- Audit delle vulnerabilità risolte
- Aggiorna documentazione
- Rivedi dipendenze outdated

---

## Link Importanti

- [Dependabot Docs](https://docs.github.com/en/code-security/dependabot)
- [Security Advisories](https://github.com/advisories)
- [Repository Security Tab](https://github.com/laraxot/module_dbforge_fila5/security)

---

**Next:** Applica in tutti i moduli e temi.


<a id="auth-82d2527dd5"></a>

## auth

Fonte `install/auth.md` · stato draft

~~~ php
<?php

declare(strict_types=1);

return [
    /*
    |--------------------------------------------------------------------------
    | Authentication Defaults
    |--------------------------------------------------------------------------
    |
    | This option controls the default authentication "guard" and password
    | reset options for your application. You may change these defaults
    | as required, but they're a perfect start for most applications.
    |
    */

    'defaults' => [
        'guard' => 'web',
        'passwords' => 'users',
    ],

    /*
    |--------------------------------------------------------------------------
    | Authentication Guards
    |--------------------------------------------------------------------------
    |
    | Next, you may define every authentication guard for your application.
    | Of course, a great default configuration has been defined for you
    | here which uses session storage and the Eloquent user provider.
    |
    | All authentication drivers have a user provider. This defines how the
    | users are actually retrieved out of your database or other storage
    | mechanisms used by this application to persist your user's data.
    |
    | Supported: "session", "token"
    |
    */

    'guards' => [
        'web' => [
            'driver' => 'session',
            'provider' => 'users',
        ],

        'api' => [
            // 'driver' => 'token',
            'driver' => 'passport',
            'provider' => 'users',
            'hash' => false,
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | User Providers
    |--------------------------------------------------------------------------
    |
    | All authentication drivers have a user provider. This defines how the
    | users are actually retrieved out of your database or other storage
    | mechanisms used by this application to persist your user's data.
    |
    | If you have multiple user tables or models you may configure multiple
    | sources which represent each model / table. These sources may then
    | be assigned to any extra authentication guards you have defined.
    |
    | Supported: "database", "eloquent"
    |
    */

    'providers' => [
        'users' => [
            'driver' => 'eloquent',
            // 'model' => App\\Modules\Xot\Datas\XotData::make()->getUserClass(),
            'model' => \Modules\Xot\Datas\XotData::make()->getUserClass(),
        ],

        // 'users' => [
        //     'driver' => 'database',
        //     'table' => 'users',
        // ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Resetting Passwords
    |--------------------------------------------------------------------------
    |
    | You may specify multiple password reset configurations if you have more
    | than one user table or model in the application and you want to have
    | separate password reset settings based on the specific user types.
    |
    | The expire time is the number of minutes that the reset token should be
    | considered valid. This security feature keeps tokens short-lived so
    | they have less time to be guessed. You may change this as needed.
    |
    */

    'passwords' => [
        'users' => [
            'provider' => 'users',
            'table' => 'password_resets',
            'expire' => 60,
            'email' => 'lu::auth.emails.password',
            'connection' => 'liveuser_general',
        ],
    ],
];

~~~


<a id="permission-d475a5559b"></a>

## permission

Fonte `install/permission.md`

~~~ php
<?php

declare(strict_types=1);

use Modules\User\Models\Permission;
use Modules\User\Models\Role;

return [
    'models' => [
        /*
         * When using the "HasPermissions" trait from this package, we need to know which
         * Eloquent model should be used to retrieve your permissions. Of course, it
         * is often just the "Permission" model but you may use whatever you like.
         *
         * The model you want to use as a Permission model needs to implement the
         * `Spatie\Permission\Contracts\Permission` contract.
         */

        // 'permission' => Spatie\Permission\Models\Permission::class,
        'permission' => Permission::class,

        /*
         * When using the "HasRoles" trait from this package, we need to know which
         * Eloquent model should be used to retrieve your roles. Of course, it
         * is often just the "Role" model but you may use whatever you like.
         *
         * The model you want to use as a Role model needs to implement the
         * `Spatie\Permission\Contracts\Role` contract.
         */

        // 'role' => Spatie\Permission\Models\Role::class,
        'role' => Role::class,
    ],

    'table_names' => [
        /*
         * When using the "HasRoles" trait from this package, we need to know which
         * table should be used to retrieve your roles. We have chosen a basic
         * default value but you may easily change it to any table you like.
         */

        'roles' => 'roles',

        /*
         * When using the "HasPermissions" trait from this package, we need to know which
         * table should be used to retrieve your permissions. We have chosen a basic
         * default value but you may easily change it to any table you like.
         */

        'permissions' => 'permissions',

        /*
         * When using the "HasPermissions" trait from this package, we need to know which
         * table should be used to retrieve your models permissions. We have chosen a
         * basic default value but you may easily change it to any table you like.
         */

        // 'model_has_permissions' => 'model_has_permissions',
        'model_has_permissions' => 'model_has_permission',

        /*
         * When using the "HasRoles" trait from this package, we need to know which
         * table should be used to retrieve your models roles. We have chosen a
         * basic default value but you may easily change it to any table you like.
         */

        'model_has_roles' => 'model_has_role',

        /*
         * When using the "HasRoles" trait from this package, we need to know which
         * table should be used to retrieve your roles permissions. We have chosen a
         * basic default value but you may easily change it to any table you like.
         */

        // 'role_has_permissions' => 'role_has_permissions',
        'role_has_permissions' => 'role_has_permission',
    ],

    'column_names' => [
        /*
         * Change this if you want to name the related pivots other than defaults
         */
        'role_pivot_key' => null, // default 'role_id',
        'permission_pivot_key' => null, // default 'permission_id',

        /*
         * Change this if you want to name the related model primary key other than
         * `model_id`.
         *
         * For example, this would be nice if your primary keys are all UUIDs. In
         * that case, name this `model_uuid`.
         */

        'model_morph_key' => 'model_id',

        /*
         * Change this if you want to use the teams feature and your related model's
         * foreign key is other than `team_id`.
         */

        'team_foreign_key' => 'team_id',
    ],

    /*
     * When set to true, the method for checking permissions will be registered on the gate.
     * Set this to false, if you want to implement custom logic for checking permissions.
     */

    'register_permission_check_method' => true,

    /*
     * When set to true the package implements teams using the 'team_foreign_key'. If you want
     * the migrations to register the 'team_foreign_key', you must set this to true
     * before doing the migration. If you already did the migration then you must make a new
     * migration to also add 'team_foreign_key' to 'roles', 'model_has_roles', and
     * 'model_has_permissions'(view the latest version of package's migration file)
     */

    'teams' => true,

    /*
     * When set to true, the required permission names are added to the exception
     * message. This could be considered an information leak in some contexts, so
     * the default setting is false here for optimum safety.
     */

    'display_permission_in_exception' => false,

    /*
     * When set to true, the required role names are added to the exception
     * message. This could be considered an information leak in some contexts, so
     * the default setting is false here for optimum safety.
     */

    'display_role_in_exception' => false,

    /*
     * By default wildcard permission lookups are disabled.
     */

    'enable_wildcard_permission' => false,

    'cache' => [
        /*
         * By default all permissions are cached for 24 hours to speed up performance.
         * When permissions or roles are updated the cache is flushed automatically.
         */

        'expiration_time' => DateInterval::createFromDateString('24 hours'),

        /*
         * The cache key used to store all permissions.
         */

        'key' => 'spatie.permission.cache',

        /*
         * You may optionally indicate a specific cache driver to use for permission and
         * role caching using any of the `store` drivers listed in the cache.php config
         * file. Using 'default' here means to use the `default` set in cache.php.
         */

        'store' => 'default',
    ],
];
~~~


<a id="auth-1e403d887e"></a>

## auth

Fonte `it/config/auth.md` · stato draft

Testo uguale o quasi a [auth](#auth-82d2527dd5). Originale: `git cat-file -p e7c081a76b8e061b4d98239713c7ad06312f0ac7`.


<a id="permission-e960849cb9"></a>

## permission

Fonte `it/config/permission.md`

Testo uguale o quasi a [permission](#permission-d475a5559b). Originale: `git cat-file -p 3db6372c01352dcddd135a9d03d08d8be0957b5e`.


<a id="github-d4f5d5b0f4"></a>

## github

Fonte `oauth/OAuth/github.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "github"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "github"
issues: []
discussions: []
status: superseded
superseded_by: ../github.md
~~~

</details>

Go to GitHub Developer Settings.(https://github.com/settings/developers)
Click on "New OAuth App".
Fill in the required details:
Application Name: Your app's name.
Homepage URL: Your app's URL.
Authorization callback URL: http://your-app-url.com/callback/github.


<a id="github-5c77283058"></a>

## github

Fonte `oauth/github.md`

Go to GitHub Developer Settings.(https://github.com/settings/developers)
Click on "New OAuth App".
Fill in the required details:
Application Name: Your app's name.
Homepage URL: Your app's URL.
Authorization callback URL: http://your-app-url.com/callback/github.


<a id="github-05d3b722f8"></a>

## github

Fonte `oauth/oauth/github.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "github"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "github"
issues: []
discussions: []
status: superseded
superseded_by: ../github.md
~~~

</details>

Go to GitHub Developer Settings.(https://github.com/settings/developers)
Click on "New OAuth App".
Fill in the required details:
Application Name: Your app's name.
Homepage URL: Your app's URL.
Authorization callback URL: http://your-app-url.com/callback/github.


<a id="agents-policy-1-4ed00aaf63"></a>

## agents policy 1

Fonte `raw/root-import/agents-policy-1.md`

Testo uguale o quasi a [agents-policy](../argomenti/sicurezza-e-privacy.md#agents-policy-5652d9e6f2). Originale: `git show f6c6bfbc93:laravel/Modules/Geo/docs/wiki/reference/raccolta-sicurezza.md`.


<a id="agents-policy-937743ba2c"></a>

## agents policy

Fonte `raw/root-import/agents-policy.md`

Testo uguale o quasi a [agents-policy](../argomenti/sicurezza-e-privacy.md#agents-policy-5652d9e6f2). Originale: `git show f6c6bfbc93:laravel/Modules/Geo/docs/wiki/reference/raccolta-sicurezza.md`.


<a id="security-1-854580ca3a"></a>

## security 1

Fonte `raw/root-import/security-1.md`

Testo uguale o quasi a [Security Policy](../argomenti/materiale-altri-progetti.md#security-4bc1309a2f), [Product Launch Plan Template](../argomenti/modelli-documento.md#product-launch-plan-template-f18a1dd8a0). Originale: `git show f6c6bfbc93:laravel/Modules/Geo/docs/wiki/reference/raccolta-sicurezza.md`.

Righe presenti solo qui:


**Reporting Security Vulnerabilities**

title: "security 1"
qmd: "security 1"


<a id="security-73ac473bbe"></a>

## security

Fonte `raw/root-import/security.md`

Testo uguale o quasi a [Security Policy](../argomenti/materiale-altri-progetti.md#security-4bc1309a2f), [Product Launch Plan Template](../argomenti/modelli-documento.md#product-launch-plan-template-f18a1dd8a0). Originale: `git show f6c6bfbc93:laravel/Modules/Geo/docs/wiki/reference/raccolta-sicurezza.md`.

Righe presenti solo qui:


**Reporting Security Vulnerabilities**

title: "security"
qmd: "security"


<a id="security-120955abed"></a>

## Security Policy

Fonte `root-md-files/security.md`

Testo uguale o quasi a [Security Policy](../argomenti/materiale-altri-progetti.md#security-4bc1309a2f). Originale: `git show f6c6bfbc93:laravel/Modules/Geo/docs/wiki/reference/raccolta-sicurezza.md`.

Righe presenti solo qui:


**Reporting Security Vulnerabilities**

📧 **Email:** marco.sottana@gmail.com


<a id="has-authentication-log-fd7e72c94f"></a>

## has authentication log

Fonte `traits/has-authentication-log.md`


<a id="has-authentication-log-03c1f2381c"></a>

## has authentication log

Fonte `traits/has_authentication_log.md`

# Trait HasAuthenticationLogTrait

## Descrizione
Il trait `HasAuthenticationLogTrait` fornisce funzionalità per il logging degli eventi di autenticazione. Permette di tracciare i tentativi di login, gli IP, i timestamp e altre informazioni relative all'autenticazione.

## Proprietà
- `$authentications`: Collection di log di autenticazione
- `$login_at`: Timestamp dell'ultimo login
- `$ip_address`: Indirizzo IP dell'ultimo login

## Metodi Principali

### Relazioni
- `authentications()`: Restituisce la relazione one-to-many con i log di autenticazione

### Log di Autenticazione
- `latestAuthentication()`: Restituisce l'ultimo tentativo di autenticazione
- `notifyAuthenticationLogVia()`: Specifica i canali di notifica per i log di autenticazione

### Informazioni di Login
- `lastLoginAt()`: Restituisce il timestamp dell'ultimo login
- `lastSuccessfulLoginAt()`: Restituisce il timestamp dell'ultimo login riuscito
- `lastLoginIp()`: Restituisce l'IP dell'ultimo login
- `lastSuccessfulLoginIp()`: Restituisce l'IP dell'ultimo login riuscito
- `previousLoginAt()`: Restituisce il timestamp del penultimo login
- `previousLoginIp()`: Restituisce l'IP del penultimo login

### Statistiche
- `consecutiveDaysLogin()`: Calcola il numero di giorni consecutivi di login
- `getAuthenticationLogsAttribute()`: Restituisce le statistiche dei log di autenticazione

## Utilizzo
```php
use Modules\User\Models\Traits\HasAuthenticationLogTrait;

class User extends Authenticatable
{
    use HasAuthenticationLogTrait;

    // ... resto del codice
}
```

## Note
- Il trait richiede una tabella `authentication_logs` con le colonne:
  - `id`
  - `authenticatable_type`
  - `authenticatable_id`
  - `ip_address`
  - `user_agent`
  - `login_at`
  - `login_successful`
  - `created_at`
  - `updated_at`
- I log vengono automaticamente creati quando un utente tenta di autenticarsi
- Le notifiche vengono inviate tramite email per default
- Il trait supporta il tracciamento di tentativi di login falliti e riusciti
