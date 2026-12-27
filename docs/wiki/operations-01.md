# operations-01

Pagina consolidata lossless (cap docs: max 100 .md e 10 sottocartelle ricorsive): ogni sezione riporta il percorso sorgente originale.


---

## Fonte: `docs/ai/iflow/installation.md`

---
title: "installation"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "installation"
issues: []
discussions: []
---

# Installazione iFlow CLI per PTVX

---

title: "installation"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "installation"
issues: []
discussions: []
## Prerequisiti

- **Node.js**: 22+ (richiesto)
- **npm**: Installato con Node.js
- **Accesso terminale**: Shell access

---

## Installazione

### macOS/Linux

```bash
# Installazione automatica
bash -c "$(curl -fsSL https://gitee.com/iflow-ai/iflow-cli/raw/main/install.sh)"

# Oppure via npm
npm install -g @iflow-ai/iflow-cli@latest
```

### Windows

1. Scarica Node.js installer da [nodejs.org](https://nodejs.org/en/download)
2. Esegui installer
3. Apri terminale e esegui:
   ```bash
   npm install -g @iflow-ai/iflow-cli@latest
   ```

---

## Verifica Installazione

```bash
# Verifica versione
iflow --version

# Dovrebbe mostrare versione installata
```

---

## Autenticazione

### 1. Genera API Key

1. Vai su [iFlow Platform](https://platform.iflow.cn/)
2. **Account Settings → API Keys**
3. Genera nuova API key
4. Copia la key

### 2. Configura API Key

```bash
# Configurazione interattiva
iflow

# Segui prompt per inserire API key
# Oppure usa variabile d'ambiente
export IFLOW_API_KEY="your_api_key_here"
```

---

## Configurazione Iniziale

### File: `~/.iflow/settings.json`

```json
{
  "baseUrl": "https://api.openai.com/v1",
  "modelName": "gpt-4",
  "mcpServers": {
    "filesystem": {
      "command": "npx",
      "args": ["-y", "@modelcontextprotocol/server-filesystem", "."]
    }
  }
}
```

---

## Test Installazione

```bash
# Test connessione
iflow

# Dovrebbe aprire prompt interattivo
# Prova comando semplice:
> /help
```

---

## Collegamenti Correlati

- [Configurazione MCP](domain-27.md#mcp-setup-bbbaa8616c)
- [Workflow](domain-14.md#workflow-c35f438475)
- [Best Practices](domain-02.md)


---

## Fonte: `docs/base/installation.md`

---
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "installation"
issues: []
discussions: []
title: Installazione
description: Come Installare la Base
extends: _layouts.documentation
section: content
---

# Installazione {#installation}

### virtual host & Laragon

Il progetto può utilizzare varie configurazioni, situati dentro la cartella laravel/config.  

Crearsi il virtual host con il nome del dominio uguale a quello del file di configurazione. Esempio:

- copio la cartella laravel/config/localhost in laravel/config/local/dominio/* e imposto i parametri nei file

- questo significa che il virtual host deve chiamarsi dominio.local

Noi suggeriamo l'utilizzo di Laragon perchè crea automaticamente i virtual host.
Dopo aver installato laragon, Assicurarsi di abilitate tutte le estensioni php indicate nella foto

<img class="block m-auto" src="https://laraxot.github.io/module_xot_fila5/assets/img/php-extentions.png" alt="php extentions" />  

Configurare le preferenze di laragon come in foto

<img class="block m-auto" src="https://laraxot.github.io/module_xot_fila5/assets/img/laragon-config.png" alt="laragon config" />  


Creare una cartella _bases dentro la cartella www, in questa cartella si andrà a clonare il progetto.

### Clonare la base in locale nella cartella del server, scaricando i submodules, e senza la storia delle modifiche

```bash
git clone https://NOME_BASE.git --recurse-submodules --depth=1
git submodule foreach git pull
```

Verificare che tutti i moduli siano a master

### dalla cartella "laravel" creare il file delle variabili d'ambiente .env 
    
```bash
cp .env.latest .env
```

- modificare parametri a seconda delle necessità
- dopo aver messo i nomi dei database, in phpmyadmin creare i database vuoti

### dalla cartella laravel, lanciare in bash il comando

```bash
../bashscripts/composer_init.sh
```

alternativa: 

```bash
composer update
cd Modules/Xot/Services
composer install
php artisan key:generate
```

### vedere la lista dei moduli con il comando

alternativa da terminale:

```bash
php artisan module:list 
```

### abilitare tutti i moduli con il comando

Assicurarsi che tutti i moduli siano abilitati  
in caso eseguire:

```bash
php artisan module:enable NomeModulo
```

### fare la migration

Eseguire il comando delle migrazioni per ogni modulo:

```bash
php artisan module:migrate NomeModulo
```

### per compilare il tema (da dentro la cartella laravel/Themes/NOME_TEMA)

```bash
npm install
npm run dev
```  

### creare la Giunzione

in locale, se utilizzate Laragon, dopo aver clonato il progetto bisogna creare la giunzione nella cartella www.  
Per creare la giunzione, andare nella cartella www ed eseguire tramite il prompt dei comandi 

```bash
mklink /j nome_cartella_giuzione path_della_cartella_progetto
```  

dopo riavviare il server di laragon.

Fatto ciò, andare nel browser e inserire nell'url http://nome_cartella_giuzione.local/

### lavorare nel branch dev

Sia il progetto che ogni singolo modulo hanno un branch dev, generalmente utilizzato per lo sviluppo del progetto.  

nel singolo modulo  

```bash
git branch dev
git checkout dev
git_init.sh dev
git pull origin dev
git push origin dev -u
git merge origin master
```  

dopo aver eseguito  
git branch nome_branch  
git checkout nome_branch  

se il branch di un modulo vuole essere pubblicato, eseguire nel modulo 
```bash
../../../bascripts/git_init.sh nome_branch
```  


---

## Fonte: `docs/docker/README.md`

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
- Pulizia risorse
- Aggiornamento immagini
- Backup container
- Rotazione log

### Sicurezza
- Scan vulnerabilità
- Hardening container
- Gestione segreti
- Audit log

## 🚀 Utilizzo

### Prerequisiti
- Docker 24.0+
- Docker Compose 2.0+
- Bash 4.0+
- Permessi sudo

### Comandi Comuni
```bash

# Deploy stack
./deployment/deploy_stack.sh

# Monitoraggio container
./monitoring/check_containers.sh

# Manutenzione sistema
./maintenance/cleanup.sh
```

## ⚠️ Note Importanti

1. **Sicurezza**
   - Utilizzare immagini ufficiali
   - Implementare least privilege
   - Gestire segreti in modo sicuro
   - Monitorare vulnerabilità

2. **Performance**
   - Ottimizzare risorse
   - Gestire reti
   - Monitorare utilizzo
   - Implementare caching

3. **Backup**
   - Backup regolari
   - Test restore
   - Gestione volumi
   - Disaster recovery

## 📊 Monitoraggio

### Metriche Chiave
- Utilizzo risorse
- Stato container
- Performance rete
- Log applicativi
- Errori runtime

### Alerting
- Container down
- Utilizzo risorse
- Errori applicativi
- Vulnerabilità

## 🔒 Sicurezza

### Best Practices
- Immagini minimali
- Multi-stage build
- Non-root user
- Read-only filesystem

### Controlli
- Scan immagini
- Network security
- Resource limits
- Access control

## 📚 Documentazione Correlata

- [Guida Deployment](deployment/README.md)
- [Guida Monitoraggio](monitoring/README.md)
- [Guida Sicurezza](security/README.md)

## 🤝 Contribuire

1. Fork del repository
2. Creazione branch feature
3. Commit modifiche
4. Push al branch
5. Creazione Pull Request 


---

## Fonte: `docs/filament/installation.md`

---
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "installation"
issues: []
discussions: []
title: Installazione Filament
description: Installazione Filament
extends: _layouts.documentation
section: content
---

# Installazione Filament {#installazione-filament}

- composer require filament/filament

- php artisan vendor:publish --tag=filament-config

- php artisan migrate

- composer require artmin96/filament-jet:*

- php artisan filament-jet:install --teams

- npm run dev

- npm run build

- php artisan migrate

- php artisan vendor:publish --tag="filament-jet-views"

- mettere in composer 

```bash
"repositories": [
    {
        "type": "path",
        "url": "./packages/ArtMin96/FilamentJet"
    }
],
```

- nella cartella /packages/ArtMin96/FilamentJet git submodule add https://github.com/laraxot/filament-jet.git FilamentJet

- nella cartella /laravel/Modules/ git submodule add https://github.com/laraxot/module-user.git User

- disabilitare tutti i moduli (soprattutto Cms)

- su xra disabilitare routes frontend e backend

```bash
'disable_admin_dynamic_route' => true,
'disable_frontend_dynamic_route' => true,
```

- composer require savannabits/filament-modules versione 1.1

- php artisan module:use Modulo
- 
- php artisan module:make-filament-context Filament

- php artisan make:filament-user per creare utente

---

## Fonte: `docs/getting-started/installation.md`

---
title: "installation"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "installation"
issues: []
discussions: []
---

# Guida all'Installazione Base PTVX

## Prerequisiti

### Software Richiesto
- PHP >= 8.1
- Composer 2.x
- MySQL/MariaDB >= 8.0
- Node.js >= 16.x
- Git

### Estensioni PHP Richieste
- BCMath PHP Extension
- Ctype PHP Extension
- JSON PHP Extension
- Mbstring PHP Extension
- OpenSSL PHP Extension
- PDO PHP Extension
- Tokenizer PHP Extension
- XML PHP Extension
- Fileinfo PHP Extension
- GD PHP Extension

## Processo di Installazione

### 1. Preparazione dell'Ambiente
```bash
# Verifica versione PHP
php -v

# Verifica versione Composer
composer -V

# Verifica versione Node
node -v
```

### 2. Clonazione del Repository
```bash
# Clona il repository principale
git clone https://github.com/laraxot/base_ptvx.git

# Entra nella directory del progetto
cd base_ptvx
```

### 3. Configurazione dell'Ambiente
```bash
# Copia il file di ambiente
cp .env.example .env

# Genera la chiave dell'applicazione
php artisan key:generate
```

### 4. Configurazione del Database
Modifica il file `.env` con i parametri del tuo database:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=base_ptvx
DB_USERNAME=your_username
DB_PASSWORD=your_password
```

### 5. Installazione Dipendenze
```bash
# Installa dipendenze PHP
composer install

# Installa dipendenze Node.js
npm install

# Compila assets
npm run dev
```

### 6. Configurazione del Progetto
```bash
# Esegui le migrazioni del database
php artisan migrate

# Pulisci la cache
php artisan optimize:clear

# Genera i link simbolici per lo storage
php artisan storage:link
```

### 7. Configurazione dei Moduli
```bash
# Pubblica i file di configurazione dei moduli
php artisan module:publish-config

# Esegui le migrazioni dei moduli
php artisan module:migrate
```

## Configurazione Server di Sviluppo

### Utilizzo del Server Integrato di Laravel
```bash
php artisan serve
```
Il sito sarà accessibile all'indirizzo: `http://localhost:8000`

### Configurazione Apache (Alternativa)
Aggiungi al tuo virtual host:
```apache
<VirtualHost *:80>
    ServerName base_ptvx.local
    DocumentRoot "/path/to/base_ptvx/public"
    
    <Directory "/path/to/base_ptvx/public">
        AllowOverride All
        Require all granted
    </Directory>
</VirtualHost>
```

### Configurazione Nginx (Alternativa)
```nginx
server {
    listen 80;
    server_name base_ptvx.local;
    root /path/to/base_ptvx/public;

    add_header X-Frame-Options "SAMEORIGIN";
    add_header X-Content-Type-Options "nosniff";

    index index.php;

    charset utf-8;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location = /favicon.ico { access_log off; log_not_found off; }
    location = /robots.txt  { access_log off; log_not_found off; }

    error_page 404 /index.php;

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.1-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }
}
```

## Verifica dell'Installazione

### Test del Sistema
```bash
# Verifica lo stato del sistema
php artisan about

# Esegui i test
php artisan test
```

### Controlli Post-Installazione
1. Verifica che il sito sia accessibile
2. Controlla il funzionamento del login
3. Verifica l'accesso al pannello admin
4. Controlla i log in `storage/logs` per eventuali errori

## Troubleshooting

### Problemi Comuni

#### Permessi dei File
```bash
# Imposta i permessi corretti
chmod -R 775 storage bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache
```

#### Errori di Composer
```bash
# Pulisci la cache di Composer
composer clear-cache

# Aggiorna le dipendenze
composer update
```

#### Errori di Cache
```bash
# Pulisci tutte le cache
php artisan optimize:clear
php artisan config:clear
php artisan cache:clear
```

## Aggiornamenti

### Aggiornamento del Sistema
```bash
# Aggiorna il codice
git pull origin main

# Aggiorna le dipendenze
composer update
npm update

# Aggiorna il database
php artisan migrate

# Ricompila gli assets
npm run build
```

## Supporto

Per problemi o domande:
1. Consulta la documentazione in `/docs`
2. Verifica i file di log in `storage/logs`
3. Apri una issue su GitHub


---

## Fonte: `docs/install/auth.md`

---
title: "auth"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "auth"
issues: []
discussions: []
---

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


---

## Fonte: `docs/maintenance/README.md`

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

### 4. Git Maintenance
Vedi [Git Scripts](domain-27.md#git-scripts-fa73c7fa7f) per:
- Sincronizzazione Subtrees (`sync_remote_repo.sh`)
- Backup e Restore
- Automazione CI/GitHub Actions

## Utilizzo

```bash

# Manutenzione completa
./clear_cache.sh
./optimize_database.sh
./update_dependencies.sh

# Manutenzione specifica
./clear_cache.sh --laravel-only
./optimize_database.sh --analyze-only
```

## Best Practices
- Eseguire backup prima della manutenzione
- Verificare l'impatto delle ottimizzazioni
- Monitorare le performance dopo gli aggiornamenti 


---

## Fonte: `docs/qmd-setup.md`

---
title: "Qmd Setup"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-12-24
qmd: "Qmd Setup"
issues: []
discussions: []
module: theme
topic: QMD-SETUP
canonical: ../../../Themes/docs/shared-components/.gitkeep-Modules
---

See canonical documentation: ../../../Themes/docs/shared-components/.gitkeep-Modules


---

## Fonte: `docs/setup/README.md`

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

## Utilizzo

```bash

# Setup completo
./setup_environment.sh
./setup_database.sh
./setup_modules.sh

# Setup specifico
./setup_environment.sh --php-only
./setup_database.sh --migrate-only
```

## Best Practices
- Eseguire gli script in ordine corretto
- Verificare i requisiti di sistema
- Mantenere backup della configurazione 


---

## Fonte: `docs/troubleshooting/phpstan.md`

---
title: "phpstan"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "phpstan"
issues: []
discussions: []
---

# Risoluzione Problemi PHPStan

Questo documento fornisce soluzioni per i problemi comuni che si possono incontrare durante l'esecuzione di PHPStan nel progetto Laraxot.

## Errori Comuni e Soluzioni

### 1. Costanti PDO non definite

**Problema:**

```
Error thrown in /path/to/config/database.php on line XX while loading bootstrap file: Undefined constant PDO::MYSQL_ATTR_LOCAL_INFILE
```

**Soluzione:**

Modifica i file di configurazione del database per verificare se le costanti sono definite:

```php
'options' => extension_loaded('pdo_mysql') ? array_filter([
    PDO::ATTR_EMULATE_PREPARES => true,
    defined('PDO::MYSQL_ATTR_LOCAL_INFILE') ? PDO::MYSQL_ATTR_LOCAL_INFILE : null => true,
    defined('PDO::MYSQL_ATTR_USE_BUFFERED_QUERY') ? PDO::MYSQL_ATTR_USE_BUFFERED_QUERY : null => true,
]) : [],
```

In alternativa, crea un file di bootstrap per PHPStan che definisca queste costanti:

```php
// phpstan-bootstrap.php
<?php
if (!defined('PDO::MYSQL_ATTR_LOCAL_INFILE')) {
    define('PDO::MYSQL_ATTR_LOCAL_INFILE', 1);
}
if (!defined('PDO::MYSQL_ATTR_USE_BUFFERED_QUERY')) {
    define('PDO::MYSQL_ATTR_USE_BUFFERED_QUERY', 2);
}
```

E configura PHPStan per utilizzarlo:

```yaml
# phpstan.neon
parameters:
    bootstrapFiles:
        - phpstan-bootstrap.php
```

### 2. Problemi con i tipi misti (mixed)

**Problema:**

```
Cannot cast mixed to string/int
Parameter expects type X, mixed given
Cannot access property on mixed
```

**Soluzione:**

Utilizza controlli di tipo espliciti:

```php
// Invece di
$result = $value . "suffix";

// Usa
if (is_string($value) || is_numeric($value)) {
    $result = $value . "suffix";
} else {
    $result = "suffix";
}
```

### 3. Problemi con le relazioni Eloquent

**Problema:**

```
Method returns BelongsTo<Model, Profile> but returns BelongsTo<Model, $this(Profile)>
```

**Soluzione:**

Utilizza PHPDoc senza type-hint nel return:

```php
/**
 * @return \Illuminate\Database\Eloquent\Relations\BelongsTo<\App\Models\User>
 */
public function user()
{
    return $this->belongsTo(User::class);
}
```

### 4. Problemi con i percorsi dei file

**Problema:**

```
File not found in any extension: template.blade.php
```

**Soluzione:**

Configura i percorsi delle view in phpstan.neon:

```yaml
parameters:
    scanDirectories:
        - resources/views
        - Modules/*/resources/views
```

### 5. Problemi con le funzioni unsafe

**Problema:**

```
Function file_get_contents is unsafe to use
```

**Soluzione:**

Utilizza il pacchetto Safe:

```php
use function Safe\file_get_contents;

$content = file_get_contents($path);
```

## Configurazione Ottimale di PHPStan

Per una configurazione ottimale di PHPStan nel progetto Laraxot, utilizza il seguente file phpstan.neon:

```yaml
includes:
    - ./vendor/nunomaduro/larastan/extension.neon

parameters:
    level: 7
    paths:
        - Modules
    excludePaths:
        - */Tests/*
        - */tests/*
        - */vendor/*
        - */node_modules/*
    bootstrapFiles:
        - phpstan-bootstrap.php
    checkMissingIterableValueType: false
    checkGenericClassInNonGenericObjectType: false
    ignoreErrors:
        - '#PHPDoc tag @var#'
        - '#Call to an undefined method [a-zA-Z0-9\\_]+::newQuery\(\)#'
```

## Incrementare Gradualmente il Livello di PHPStan

Si consiglia di incrementare gradualmente il livello di PHPStan:

1. Inizia con il livello 0 e risolvi tutti gli errori
2. Passa al livello 1 e risolvi tutti gli errori
3. Continua fino al livello desiderato (7 o 8 raccomandati)

## Risorse Aggiuntive

Per ulteriori dettagli sulle soluzioni ai problemi di PHPStan, consulta:

- [Documentazione PHPStan](https://phpstan.org/user-guide/getting-started)
- [Modulo Xot - Documentazione PHPStan](../laravel/Modules/Xot/docs/PHPStan/PHPSTAN-SOLUTIONS.md)
- [Modulo Xot - Correzioni PDO](../laravel/Modules/Xot/docs/PHPStan/PDO_CONSTANTS_FIXES.md) 