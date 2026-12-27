# architecture-01

Pagina consolidata lossless (cap docs: max 100 .md e 10 sottocartelle ricorsive): ogni sezione riporta il percorso sorgente originale.


---

## Fonte: `docs/architecture/actions-over-services.md`

---
title: "actions over services"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "actions over services"
issues: []
discussions: []
---

# Migrazione da Services ad Actions

## Architettura Precedente: Services

In precedenza, il sistema utilizzava un'architettura basata su Services per incapsulare la logica applicativa. Mentre questo approccio è comune in molti framework PHP, presenta alcune limitazioni:

1. **Accoppiamento elevato**: I Services tendono a crescere in dimensione e ad accumulare logica correlata ma distinta
2. **Difficoltà di test**: Services complessi sono difficili da testare in isolamento
3. **Nessun supporto integrato per code**: Eseguire operazioni in background richiedeva codice aggiuntivo
4. **Responsabilità meno definite**: I Services spesso finiscono per gestire troppe responsabilità

## Nuova Architettura: Spatie Laravel Queueable Action

Abbiamo deciso di migrare verso [spatie/laravel-queueable-action](https://github.com/spatie/laravel-queueable-action) per i seguenti vantaggi:

1. **Principio di Responsabilità Singola**: Ogni Action si concentra su un'unica operazione
2. **Facilità di Testing**: Le Actions sono facili da testare in isolamento
3. **Supporto per Code**: Le Actions possono essere eseguite in modo sincrono o in background senza modificare il codice chiamante
4. **Dipendency Injection**: Supporto completo per il container di Laravel
5. **Standardizzazione**: Approccio coerente in tutto il codebase

## Pattern di Migrazione

Quando si migra da un Service a una o più Actions:

1. Identificare le operazioni distinte all'interno del Service
2. Creare una Action separata per ciascuna operazione
3. Utilizzare Data Objects (Spatie Laravel Data) per il passaggio dei parametri
4. Aggiornare i chiamanti per utilizzare le nuove Actions
5. Rimuovere il Service obsoleto solo dopo aver migrato tutte le funzionalità

## Struttura delle Directories

```
Modules/
└── ModuleName/
    ├── app/
    │   ├── Actions/             # Queueable Actions
    │   │   ├── Domain1/         # Organizzazione opzionale per dominio
    │   │   │   └── ...
    │   │   └── Domain2/
    │   │       └── ...
    │   ├── Datas/               # Data Objects
    │   └── Services/            # Contiene solo Services legacy non ancora migrati
    └── ...
```

## Convenzioni di Naming

- **Action**: Nome del verbo + "Action" (es. `CreateUserAction`)
- **Data Object**: Nome dell'entità + "Data" (es. `UserData`)

## Esempio di Migrazione

### Service originale (da rimuovere)

```php
<?php

namespace Modules\User\Services;

class UserService
{
    public function createUser(array $data)
    {
        // Logica di creazione utente
    }
    
    public function updateUser($id, array $data)
    {
        // Logica di aggiornamento utente
    }
}
```

### Migrato a Actions

```php
<?php

namespace Modules\User\Actions;

use Modules\User\Datas\UserData;
use Modules\User\Models\User;
use Spatie\QueueableAction\QueueableAction;

class CreateUserAction
{
    use QueueableAction;
    
    public function execute(UserData $data): User
    {
        // Logica di creazione utente
    }
}

class UpdateUserAction
{
    use QueueableAction;
    
    public function execute(User $user, UserData $data): User
    {
        // Logica di aggiornamento utente
    }
}
```

## Uso delle Actions

```php
// In un controller o altrove
public function store(Request $request, CreateUserAction $action)
{
    $userData = UserData::from($request->validated());
    
    // Esecuzione sincrona
    $user = $action->execute($userData);
    
    // O in background
    $action->onQueue('users')->execute($userData);
}
```


---

## Fonte: `docs/architecture/models.md`

---
title: "models"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "models"
issues: []
discussions: []
---

# Model Architecture

## Base Models
```txt
${cat /mnt/f/var/www/healthcare_app/laravel/Modules/Xot/_docs/_models.txt}
```

## Relationships
```txt
${cat /mnt/f/var/www/healthcare_app/laravel/Modules/Xot/_docs/relationship.txt}
```

## Pivot Tables
```txt
${cat /mnt/f/var/www/healthcare_app/laravel/Modules/Xot/_docs/_pivot.txt}
${cat /mnt/f/var/www/healthcare_app/laravel/Modules/Xot/_docs/pivot.txt}
```

## Custom Casts
```txt
${cat /mnt/f/var/www/healthcare_app/laravel/Modules/Xot/_docs/custom_casts.txt}
```

## View Models
```txt
${cat /mnt/f/var/www/healthcare_app/laravel/Modules/Xot/_docs/view_models.txt}
```

## Type Hinting
```txt
${cat /mnt/f/var/www/healthcare_app/laravel/Modules/Xot/_docs/type_hinting.txt}
```

## Scopes
```txt
${cat /mnt/f/var/www/healthcare_app/laravel/Modules/Xot/_docs/scope.txt}
```


---

## Fonte: `docs/architecture/structure.md`

---
title: "structure"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "structure"
issues: []
discussions: []
---

# Modulo Geo


## Informazioni generali

- **Namespace principale**: Modules\\Geo
Modules\\Geo\\Database\\Factories
Modules\\Geo\\Database\\Seeders
- **Pacchetto Composer**: laraxot/module_geo_fila5
Marco Sottana
- **Dipendenze**: cheesegrits/filament-google-maps ^3.0 dotswan/filament-map-picker ^1.2 webbingbrasil/filament-maps ^3.0@beta repositories type path url ../Xot type path url ../Tenant type path url ../UI scripts post-autoload-dump_comment
- **Totale file PHP**: 197
- **Totale classi/interfacce**: 129

## Struttura delle directory

```

.git
.git/branches
.git/hooks
.git/info
.git/logs
.git/logs/refs
.git/logs/refs/heads
.git/logs/refs/remotes
.git/logs/refs/remotes/aurmich
.git/objects
.git/objects/00
.git/objects/01
.git/objects/02
.git/objects/03
.git/objects/04
.git/objects/05
.git/objects/06
.git/objects/07
.git/objects/08
.git/objects/09
.git/objects/0a
.git/objects/0b
.git/objects/0c
.git/objects/0d
.git/objects/0e
.git/objects/0f
.git/objects/10
.git/objects/11
.git/objects/12
.git/objects/13
.git/objects/14
.git/objects/15
.git/objects/16
.git/objects/17
.git/objects/18
.git/objects/19
.git/objects/1a
.git/objects/1b
.git/objects/1d
.git/objects/1e
.git/objects/1f
.git/objects/20
.git/objects/21
.git/objects/22
.git/objects/23
.git/objects/24
.git/objects/25
.git/objects/26
.git/objects/27
.git/objects/28
.git/objects/29
.git/objects/2a
.git/objects/2b
.git/objects/2c
.git/objects/2d
.git/objects/2e
.git/objects/2f
.git/objects/30
.git/objects/31
.git/objects/32
.git/objects/33
.git/objects/34
.git/objects/35
.git/objects/36
.git/objects/37
.git/objects/38
.git/objects/39
.git/objects/3a
.git/objects/3b
.git/objects/3c
.git/objects/3d
.git/objects/3f
.git/objects/40
.git/objects/41
.git/objects/42
.git/objects/43
.git/objects/44
.git/objects/45
.git/objects/46
.git/objects/47
.git/objects/48
.git/objects/49
.git/objects/4a
.git/objects/4b
.git/objects/4c
.git/objects/4e
.git/objects/4f
.git/objects/50
.git/objects/51
.git/objects/52
.git/objects/53
.git/objects/54
.git/objects/55
.git/objects/56
.git/objects/57
.git/objects/58
.git/objects/59
.git/objects/5a
.git/objects/5b
.git/objects/5c
.git/objects/5d
.git/objects/5e
.git/objects/5f
.git/objects/60
.git/objects/61
.git/objects/62
.git/objects/63
.git/objects/64
.git/objects/65
.git/objects/66
.git/objects/67
.git/objects/69
.git/objects/6a
.git/objects/6b
.git/objects/6d
.git/objects/6e
.git/objects/6f
.git/objects/70
.git/objects/71
.git/objects/72
.git/objects/74
.git/objects/75
.git/objects/76
.git/objects/77
.git/objects/78
.git/objects/79
.git/objects/7a
.git/objects/7b
.git/objects/7c
.git/objects/7d
.git/objects/7f
.git/objects/80
.git/objects/81
.git/objects/82
.git/objects/83
.git/objects/84
.git/objects/85
.git/objects/86
.git/objects/87
.git/objects/88
.git/objects/89
.git/objects/8a
.git/objects/8b
.git/objects/8c
.git/objects/8d
.git/objects/8e
.git/objects/8f
.git/objects/90
.git/objects/91
.git/objects/92
.git/objects/93
.git/objects/94
.git/objects/95
.git/objects/96
.git/objects/97
.git/objects/98
.git/objects/99
.git/objects/9a
.git/objects/9b
.git/objects/9c
.git/objects/9d
.git/objects/9e
.git/objects/9f
.git/objects/a0
.git/objects/a1
.git/objects/a2
.git/objects/a3
.git/objects/a4
.git/objects/a5
.git/objects/a6
.git/objects/a7
.git/objects/a8
.git/objects/a9
.git/objects/aa
.git/objects/ab
.git/objects/ac
.git/objects/ad
.git/objects/af
.git/objects/b0
.git/objects/b1
.git/objects/b2
.git/objects/b3
.git/objects/b4
.git/objects/b5
.git/objects/b6
.git/objects/b7
.git/objects/b8
.git/objects/b9
.git/objects/ba
.git/objects/bb
.git/objects/bc
.git/objects/bd
.git/objects/be
.git/objects/bf
.git/objects/c0
.git/objects/c1
.git/objects/c2
.git/objects/c3
.git/objects/c4
.git/objects/c5
.git/objects/c6
.git/objects/c7
.git/objects/c8
.git/objects/c9
.git/objects/ca
.git/objects/cb
.git/objects/cc
.git/objects/cd
.git/objects/ce
.git/objects/d0
.git/objects/d1
.git/objects/d2
.git/objects/d3
.git/objects/d4
.git/objects/d5
.git/objects/d6
.git/objects/d7
.git/objects/d8
.git/objects/d9
.git/objects/da
.git/objects/db
.git/objects/dc
.git/objects/dd
.git/objects/de
.git/objects/df
.git/objects/e0
.git/objects/e1
.git/objects/e2
.git/objects/e3
.git/objects/e4
.git/objects/e5
.git/objects/e6
.git/objects/e7
.git/objects/e8
.git/objects/e9
.git/objects/ea
.git/objects/eb
.git/objects/ec
.git/objects/ed
.git/objects/ee
.git/objects/ef
.git/objects/f0
.git/objects/f1
.git/objects/f2
.git/objects/f3
.git/objects/f4
.git/objects/f5
.git/objects/f6
.git/objects/f7
.git/objects/f8
.git/objects/f9
.git/objects/fa
.git/objects/fb
.git/objects/fc
.git/objects/fd
.git/objects/fe
.git/objects/ff
.git/objects/info
.git/objects/pack
.git/refs
.git/refs/heads
.git/refs/remotes
.git/refs/remotes/aurmich
.git/refs/tags
.github
.github/ISSUE_TEMPLATE
.github/workflows
.vscode
_docs
_dump
_menuxml
_menuxml/Admin
app
app/Actions
app/Actions/Bing
app/Actions/BingMaps
app/Actions/Elevation
app/Actions/GoogleMaps
app/Actions/Here
app/Actions/IPGeolocation
app/Actions/LocationIQ
app/Actions/Mapbox
app/Actions/Nominatim
app/Actions/OpenCage
app/Actions/OpenStreetMap
app/Actions/Photon
app/Actions/TimeZone
app/Actions/Weather
app/Bus
app/Console
app/Console/Commands
app/Contracts
app/DataTransferObjects
app/Datas
app/Datas/GoogleMaps
app/Datas/HereMap
app/Datas/Map
app/Datas/Photon
app/Exceptions
app/Exceptions/GoogleMaps
app/Filament
app/Filament/Blocks
app/Filament/Columns
app/Filament/Fields
app/Filament/Pages
app/Filament/Resources
app/Filament/Resources/LocationResource
app/Filament/Resources/LocationResource/Pages
app/Filament/Resources/Pages
app/Filament/Widgets
app/Http
app/Http/Controllers
app/Http/Livewire
app/Http/Middleware
app/Http/Requests
app/Models
app/Models/Policies
app/Models/Traits
app/Providers
app/Providers/Filament
app/Repositories
app/Rules
app/Services
app/Traits
app/Transformers
app/View
app/View/Components
app/View/Components/Card
app/View/Components/Dashboard
bashscripts
config
database
database/factories
database/migrations
database/seeders
docs
docs/phpstan
lang
lang/en
lang/it
resources
resources/assets
resources/assets/js
resources/assets/sass
resources/css
resources/css/images
resources/icons
resources/img
resources/js
resources/js/components
resources/js/components/map
resources/markdown
resources/sass
resources/svg
resources/svg/navigation
resources/views
resources/views/admin
resources/views/admin/dashboard
resources/views/admin/home
resources/views/admin/home/acts
resources/views/components
resources/views/components/blocks
resources/views/components/blocks/article_list
resources/views/components/blocks/map
resources/views/components/card
resources/views/contribute
resources/views/contribute/css
resources/views/contribute/img
resources/views/contribute/js
resources/views/contribute/locales
resources/views/contribute/locales/de
resources/views/data
resources/views/data/undefined
resources/views/filament
resources/views/filament/pages
resources/views/filament/widgets
resources/views/fonts
resources/views/home
resources/views/layouts
resources/views/layouts/partials
resources/views/livewire
resources/views/maps
resources/views/maps/farmshops
resources/views/maps/farmshops/contribute
resources/views/maps/farmshops/contribute/css
resources/views/maps/farmshops/contribute/img
resources/views/maps/farmshops/contribute/js
resources/views/maps/farmshops/contribute/locales
resources/views/maps/farmshops/contribute/locales/de
resources/views/maps/farmshops/css
resources/views/maps/farmshops/css/images
resources/views/maps/farmshops/dist
resources/views/maps/farmshops/dist/css
resources/views/maps/farmshops/dist/js
resources/views/maps/farmshops/icons
resources/views/maps/farmshops/img
resources/views/maps/farmshops/js
resources/views/maps/farmshops/resources
resources/views/maps/farmshops/resources/css
resources/views/maps/farmshops/resources/js
resources/views/maps/farmshops/resources/sass
resources/views/maps/farmshops/webfonts
resources/views/webfonts
routes
tests
tests/Feature
tests/Unit
```

## Namespace e autoload

```json
    "autoload": {
        "psr-4": {
            "Modules\\Geo\\": "app/",
            "Modules\\Geo\\Database\\Factories\\": "database/factories/",
            "Modules\\Geo\\Database\\Seeders\\": "database/seeders/"
        }
    },
    "require": {
        "cheesegrits/filament-google-maps": "^3.0",
        "dotswan/filament-map-picker": "^1.2",
        "webbingbrasil/filament-maps": "^3.0@beta"
    },
    "repositories": [
        {
            "type": "path",
            "url": "../Xot"
--
        "post-autoload-dump_comment": [
            "@php vendor/bin/testbench package:discover --ansi"
        ],
        "post-update-cmd_comment": [
            "Illuminate\\Foundation\\ComposerScripts::postUpdate"
        ],
        "analyse": "vendor/bin/phpstan analyse",
        "test": "./vendor/bin/pest --no-coverage",
        "test-coverage": "vendor/bin/pest --coverage-html coverage",
        "format": "vendor/bin/php-cs-fixer fix --allow-risky=yes"
    },
    "config": {
        "sort-packages": true,
        "allow-plugins": {
            "phpstan/extension-installer": true,
            "pestphp/pest-plugin": true,
```

## Dipendenze da altri moduli

-       8 Modules\Xot\Filament\Pages\XotBasePage;
-       4 Modules\Xot\Traits\Updater;
-       2 Modules\Xot\Database\Migrations\XotBaseMigration;
-       2 Modules\Xot\Actions\GetViewAction;
-       1 Modules\Xot\View\Components\XotBaseComponent;
-       1 Modules\Xot\Providers\XotBaseServiceProvider;
-       1 Modules\Xot\Providers\XotBaseRouteServiceProvider;
-       1 Modules\Xot\Providers\XotBaseEventServiceProvider;
-       1 Modules\Xot\Providers\Filament\XotBasePanelProvider;
-       1 Modules\Xot\Filament\Widgets\EnvWidget;

## Collegamenti alla documentazione generale

- [Analisi strutturale complessiva](/docs/phpstan/modules_structure_analysis.md)
- [Report PHPStan](/docs/phpstan/)


---

## Fonte: `docs/architecture.md`

---
title: "architecture"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "architecture"
issues: []
discussions: []
---

# Geo Module Architecture

## Overview
The Geo module is responsible for managing all geographical data and functionality across the application. It provides a centralized way to handle locations, addresses, and geographical hierarchies.

## Key Components

### Models
- `Region`: Represents a geographical region (e.g., Lombardy, Lazio)
- `Province`: Represents a province within a region
- `City`: Represents a city within a province
- `Cap`: Represents a postal code (CAP) for a city
- `Address`: Handles complete address information (con **campi separati per regione e provincia**, vedi sezione dedicata)
- `Location`: Manages geographical coordinates and locations
- `Place`: Represents points of interest with geographical data

### Relationships
- Region has many Provinces
- Province belongs to a Region and has many Cities
- City belongs to a Province and has many CAPs
- CAP belongs to a City

## Usage in Other Modules

Other modules should import and use the Geo module's models instead of maintaining their own geographical data. For example:

```php
use Modules\Geo\Models\City;
use Modules\Geo\Models\Province;
use Modules\Geo\Models\Region;
```

## Data Management

### Migrations
All geographical data migrations are stored in the Geo module's `database/migrations` directory. These include:
- Region, Province, City, and CAP tables
- Location and Place related tables
- Any geographical indexes and relationships

### Seeders
Seeders for geographical data are provided to populate the database with initial data.

## Best Practices
1. Always use the Geo module's models for geographical data
2. Don't create duplicate geographical models in other modules
3. Use the provided relationships to navigate geographical hierarchies
4. Keep all geographical business logic within this module

## Related Documentation
- [Geo Module API Reference](./api.md)
- [Data Models](./models.md)
- [Migrations](./migrations.md)

## Separazione regione e provincia negli indirizzi italiani

Per tutti gli indirizzi italiani è obbligatorio:
- Salvare **regione** e **provincia** come campi separati (mai concatenati)
- La provincia va sempre salvata come sigla (es. MI), la regione come nome completo (es. Lombardia)
- Seguire la struttura e i mapping descritti in [place-address-schemaorg.md](domain-12.md#place-address-schemaorg-66a624cca9)

## Perché tutti i modelli Geo DEVONO estendere BaseModel (e NON Model)?

### Filosofia
- **Centralizzazione**: BaseModel incapsula tutte le policy, i trait, le convenzioni e le regole comuni a TUTTI i modelli geografici. Questo garantisce coerenza, DRY, e facilita la manutenzione.
- **Connessione dedicata**: BaseModel imposta la connessione `geo` per tutti i modelli, separando i dati geografici dal resto dell'applicazione (multi-db ready, multi-tenant ready).
- **Trait Updater**: Tutti i modelli ereditano la gestione automatica di updated_by, created_by, ecc. (audit trail, accountability, trasparenza).
- **Override centralizzato**: Qualsiasi logica trasversale (snakeAttributes, perPage, timestamps, fillable, casts, ecc.) viene gestita in un solo punto.

### Religione
- **Non avrai altro Model all'infuori di BaseModel**: la purezza architetturale si ottiene solo eliminando le eccezioni e le derive. Ogni deviazione è fonte di caos e bug futuri.

### Politica
- **Governance del dato**: separare i modelli geografici dal resto del dominio permette policy di backup, restore, replica, caching e performance dedicate.
- **Facilità di refactoring**: se domani cambi DB, caching, policy, basta toccare BaseModel.

### Zen
- **Un solo punto di verità**: meno codice, meno errori, più serenità.
- **La via del modulo**: ogni modulo ha la sua BaseModel, ogni BaseModel è figlia della sua filosofia.

### Best practice
- **Mai** estendere direttamente Model nei modelli del modulo Geo.
- **Sempre** estendere BaseModel.
- **Aggiornare la documentazione e Xot/docs in caso di modifica della policy.

> Vedi anche: Xot/docs/standards/coding-standards.md, Xot/docs/filosofia.md, Xot/docs/zen.md

## Perché usare nullableUuidMorphs('model') invece di nullableMorphs('addressable')?

### Logica e motivazione
- In un sistema multi-tenant e multi-modello, alcuni modelli (es. User) usano UUID come chiave primaria, altri usano integer.
- `nullableUuidMorphs('model')` crea due colonne: `model_type` (string) e `model_id` (uuid, nullable), permettendo di collegare sia modelli con chiave integer che uuid.
- `nullableMorphs('addressable')` crea sempre `addressable_id` come integer, causando errori o incoerenze con modelli a chiave uuid.
- Non esiste (ad oggi) un metodo Laravel `nullableStringMorphs`, quindi la scelta più compatibile e forward-proof è `nullableUuidMorphs`.
- Il nome 'model' è semantico, neutro, e coerente con la filosofia del modulo Geo (vedi anche Place, Location, ecc.).

### Filosofia
- **Universalità**: la relazione polimorfica deve poter collegare qualsiasi modello, senza vincoli di tipo chiave.
- **Neutralità semantica**: 'model' è più generico e riusabile di 'addressable', 'placeable', ecc.
- **Futuro-proof**: se domani tutti i modelli passano a uuid, la struttura è già pronta.

### Religione
- **Non avrai altro morph all'infuori di model**: la purezza architetturale si ottiene solo eliminando le derive e le eccezioni.

### Politica
- **Inclusività**: ogni modello, uuid o integer, è benvenuto nella relazione.
- **Governance**: la struttura è pronta per ogni evoluzione futura del dominio.

### Zen
- **Un solo morph per domarli tutti**: meno codice, meno errori, più serenità.

### Best practice
- Usare sempre `$table->nullableUuidMorphs('model')` per le relazioni polimorfiche in Geo.
- Non usare mai `$table->nullableMorphs('addressable')` o simili.
- Documentare sempre la scelta e aggiornarla in caso di evoluzione di Laravel.

---

title: "architecture"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "architecture"
issues: []
discussions: []
## Perché non usare $table->timestamps() ma updateTimestamps($table, true)?

- La funzione custom `updateTimestamps($table, true)` aggiunge sia i timestamps standard (`created_at`, `updated_at`) sia (se configurato) i soft deletes (`deleted_at`), e può gestire anche colonne custom come `created_by`, `updated_by`.
- Usare solo `$table->timestamps()` sarebbe limitante e non garantirebbe la coerenza con la policy di audit trail e accountability del progetto.
- La centralizzazione della logica dei timestamps in una funzione custom permette di cambiare policy in un solo punto.

---

> Vedi anche: Xot/docs/standards/coding-standards.md, Xot/docs/filosofia.md, Xot/docs/zen.md


---

## Fonte: `docs/base/structure.md`

---
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "structure"
issues: []
discussions: []
title: Struttura
description: Struttura della base e dei moduli
extends: _layouts.documentation
section: content
---

# Struttura {#structure}

###  I nostri progetti hanno una struttura modulare.

Questo significa che essendo progetti grossi, per tenere in ordine le basi suddividiamo i domini di funzionalità in moduli separati.

Ogni base ha solamente i moduli necessari per il suo funzionamento (esempio: modulo Core, modulo UI, modulo Seo e modulo Dropshipping).

###  I moduli sono gestiti dal pacchetto laravel-nwidart, quindi vi invitiamo a riferirvi alla loro documentazione.

Ogni modulo è una repository a se stante.

Quindi la base è la repository principale, e ogni modulo è un git submodule.

###  I moduli sono dei git submodules e dei moduli nwidart, e sono nella cartella laravel/Modules

Il modulo che fa da core a tutto il progetto è Xot.

Il modulo che gestisce routes e pannelli è Cms.

Il modulo che gestisce i temi è UI.

Il modulo che gestisce l'autenticazione è LU.

###  I temi sono sempre dei git submodules e dei moduli nwidart, e sono nella cartella laravel/Themes.

Utilizziamo per ogni dominio un tema di backend e uno di frontend.

###  Nella cartella laravel/config ci sono le confgurazioni di tutti i virtual hosts

I file di configurazione del virtual host principali sono in laravel/config/

Le altre configurazioni, che sovrascrivono quelle in laravel/config/, si trovano in laravel/config/EXT/DOMINIO/

- xra.php dove vengono indicati i temi di front-end e back-end di quel dominio, la lingua pricipale, il modulo principale e altri dati specifici per il vhost

- morph_map.php che associa i percorsi dei modelli ai nomi corti. Esempio:

```php
    'article' => 'Modules\Blog\Models\Article',
```

quindi le relazioni verranno create utilizzando il MorphMap, ovvero la stringa 'article' anzichè 'Modules\Blog\Models\Article'

- modules_statuses.json che è la lista dei moduli abilitati all'interno del vhost

- metatag.php dove sono indicati i metatag principali del progetto, ad esempio il titolo del progetto

- menu_VARI.php dove vengono costruiti i menu di quel vhost

- filesystems.php dove si possono inserire nuovi nomi per accedere alle cartelle o a servizi di CDN esterni

- database.php dove si possono inserire nuove connessioni ai database

- app.php dove c'è scritta la lingua utilizzata. Esempio:

```php
'locale' => 'it',
```

- altri files

---

## Fonte: `docs/best-practices/naming-conventions.md`

---
title: "naming conventions"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "naming conventions"
issues: []
discussions: []
---

# Convenzioni di Naming nel Modulo Geo

## Principi Guida

Questo documento descrive le convenzioni di naming adottate nel modulo Geo, con particolare attenzione alla rimozione dei prefissi ridondanti e all'allineamento con gli standard internazionali.

## Evitare Prefissi Ridondanti

### Il Problema

In molti database è comune vedere prefissi ridondanti nei nomi dei campi, ad esempio:
- Tabella `addresses` con campi come `address_locality`, `address_region`, ecc.
- Tabella `users` con campi come `user_name`, `user_email`, ecc.

Questo approccio viola il principio DRY (Don't Repeat Yourself) e crea diverse problematiche:

1. **Ridondanza semantica**: Il prefisso non aggiunge informazioni significative
2. **Verbosità**: Nomi più lunghi senza valore aggiunto
3. **Inconsistenza**: Spesso alcuni campi hanno il prefisso e altri no
4. **Difficoltà di refactoring**: Cambiare il nome della tabella richiede cambiare tutti i nomi dei campi

### La Soluzione

Nel modulo Geo, seguiamo la best practice di **omettere il prefisso del nome della tabella nei nomi dei campi**:

```php
// ❌ Con prefissi ridondanti (da evitare)
$table->string('address_locality', 100);
$table->string('address_region', 100);
$table->string('address_country', 2);

// ✅ Senza prefissi ridondanti (corretto)
$table->string('locality', 100);
$table->string('administrative_area_level_2', 100); // Regione
$table->string('country', 2);
```

## Allineamento con API Esterne

### Google Maps API

Per massimizzare la compatibilità con Google Maps Geocoding API, utilizziamo la stessa nomenclatura per i componenti dell'indirizzo:

```php
// Campi allineati con Google Maps API address_components
'street_number'               // Numero civico
'route'                       // Via/Piazza
'locality'                    // Comune/Città
'administrative_area_level_3' // Provincia
'administrative_area_level_2' // Regione
'administrative_area_level_1' // Stato/Paese
'country'                     // Codice paese
'postal_code'                 // CAP
```

Questo permette:
1. Mappatura diretta dei dati dall'API ai nostri modelli
2. Interoperabilità con altre librerie geocoding
3. Chiarezza semantica universale

### Schema.org

Per supportare lo standard Schema.org PostalAddress, forniamo una mappatura diretta tramite il metodo `toSchemaOrg()`:

```php
// Mappatura da campi del database a Schema.org
'route' + 'street_number'      → 'streetAddress'
'locality'                     → 'addressLocality'
'administrative_area_level_3'  → 'addressSubregion' (estensione per province italiane)
'administrative_area_level_2'  → 'addressRegion'
'country'                      → 'addressCountry'
'postal_code'                  → 'postalCode'
```

## Convenzioni per Relazioni Polimorfiche

Per le relazioni polimorfiche, utilizziamo `model_type` e `model_id` invece dei tradizionali `{nome}_type` e `{nome}_id`:

```php
$table->nullableMorphs('model');
// Crea:
// - model_type (string)
// - model_id (bigint)
```

Vantaggi:
1. Standardizzazione delle relazioni polimorfiche in tutto il progetto
2. Chiarezza sul ruolo della relazione (è sempre un "modello" collegato)
3. Convenzione riconosciuta nell'ecosistema Laravel

## Gerarchia Geografica Italiana

Per gli indirizzi italiani, seguiamo questa mappatura specifica:

```
Comune/Città              → locality
Provincia                 → administrative_area_level_3
Regione                   → administrative_area_level_2
Italia (nome esteso)      → administrative_area_level_1
IT (codice ISO del paese) → country
```

## Esempi Pratici

### Esempio 1: Indirizzo italiano completo

```php
$address = new Address();
$address->route = 'Via Roma';
$address->street_number = '123';
$address->locality = 'Milano';
$address->administrative_area_level_3 = 'Milano'; // Provincia
$address->administrative_area_level_2 = 'Lombardia'; // Regione
$address->administrative_area_level_1 = 'Italia'; // Paese (nome esteso)
$address->country = 'IT'; // Codice ISO
$address->postal_code = '20100';
```

### Esempio 2: Indirizzo estero

```php
$address = new Address();
$address->route = 'Broadway';
$address->street_number = '123';
$address->locality = 'New York';
$address->administrative_area_level_2 = 'New York'; // Stato USA
$address->administrative_area_level_1 = 'United States'; // Paese (nome esteso)
$address->country = 'US'; // Codice ISO
$address->postal_code = '10001';
```

## Considerazioni di Migrazione

Quando si migra da vecchi schemi che utilizzano prefissi ridondanti, è importante:

1. Aggiornare tutte le query esistenti
2. Verificare la compatibilità con i form esistenti
3. Aggiornare eventuali validazioni
4. Creare una migrazione che rinomini i campi in modo appropriato


---

## Fonte: `docs/claude/architecture/README.md`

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
- List pages → `XotBaseListRecords`
- Models → Module-specific `BaseModel`
- Migrations → `XotBaseMigration`
- Service Providers → `XotBaseServiceProvider`

## 2. NEVER Use Hardcoded Labels/Translations

```php
// ❌ WRONG
TextInput::make('name')->label('Nome')
TextInput::make('name')->placeholder('Inserisci nome')
Action::make('edit')->label('Modifica')

// ✅ CORRECT - Auto-translated by LangServiceProvider
TextInput::make('name')
Action::make('edit')
```

**Why:** The `LangServiceProvider` automatically translates all Filament components using translation files. Hardcoded labels break this system.

## 3. NEVER Use property_exists() with Eloquent Models

```php
// ❌ WRONG
if (property_exists($model, 'email')) { ... }

// ✅ CORRECT
if (isset($model->email)) { ... }

// ✅ BETTER - Use null coalescing
$value = $model->email ?? 'default@example.com';
```

**Why:** Eloquent uses magic methods (`__get`/`__set`) and `property_exists()` doesn't detect dynamic properties, causing un<nome progetto>able bugs.

## 4. NEVER Use Services - Always Use Actions

```php
// ❌ WRONG
class UserService
{
    public function createUser($data) { ... }
}

// ✅ CORRECT - Use Spatie QueueableAction
use Spatie\QueueableAction\QueueableAction;

class CreateUserAction
{
    use QueueableAction;

    public function execute(UserData $data): User
    {
        // Implementation
    }
}
```

**Why:** Actions provide single responsibility, easy testing, and queueable execution.

## 5. Models Must Extend Module BaseModel

```php
// ❌ WRONG
namespace Modules\User\Models;
use Illuminate\Database\Eloquent\Model;

class User extends Model { ... }

// ✅ CORRECT
namespace Modules\User\Models;

class User extends BaseModel { ... }
```

**Structure:**
```
Model (Eloquent)
  ↓
XotBaseModel (Modules\Xot\Models\XotBaseModel)
  ↓
Module BaseModel (Modules\User\Models\BaseModel)
  ↓
Domain Models (User, Post, etc.)
```

## 6. Migration Rules

```php
// ✅ CORRECT Migration Structure
<?php

declare(strict_types=1);

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Modules\Xot\Database\Migrations\XotBaseMigration;

return new class extends XotBaseMigration
{
    public function up(): void
    {
        // Always check if table exists
        if ($this->hasTable('table_name')) {
            return;
        }

        Schema::create('table_name', function (Blueprint $table) {
            $table->id();
            $table->string('name')->nullable();
            $table->timestamps();
        });

        $this->tableComment('table_name', 'Table description');
    }

    // ❌ NEVER implement down() method
};
```

**Rules:**
- Use anonymous classes extending `XotBaseMigration`
- NEVER implement `down()` method
- NEVER create separate migrations to add columns (update the original instead)
- Always use `hasTable()` and `hasColumn()` checks
- Migrations must be idempotent

## 7. Namespace Structure

```php
// ✅ CORRECT - No 'app' segment in namespace
namespace Modules\User\Models;
namespace Modules\Ptv\Filament\Resources;
namespace Modules\User\Datas;

// ❌ WRONG - Never include 'app' in namespace
namespace Modules\User\App\Models;
namespace Modules\User\App\Datas;
```

## 8. Strict Typing Required

```php
// ✅ CORRECT - Every PHP file must start with
<?php

declare(strict_types=1);

namespace Modules\ModuleName\...;

class ExampleClass
{
    // Always specify return types
    public function getName(): string
    {
        return $this->name;
    }

    // Always type hint parameters
    public function setName(string $name): void
    {
        $this->name = $name;
    }
}
```

## 9. PTVX Architecture Pattern - Module Extension

I moduli specifici (es. IndennitaResponsabilita) devono estendere le classi corrispondenti del modulo PTV quando esistono:

```php
// ✅ CORRECT - IndennitaResponsabilita extends PTV
class ListMyLogs extends PtvListMyLogs
{
    protected static string $resource = MyLogResource::class;
    // Eredita tutta la logica comune da PTV
}

// ❌ WRONG - Non duplicare la logica
class ListMyLogs extends XotBaseListRecords
{
    // Codice duplicato che esiste già in PTV
}
```

Questo pattern si applica a:
1. Le classi Pages dei Resources
2. Le classi Resources con logica comune
3. Le classi di business logic riutilizzabile

Il modulo PTV funziona come base/core da cui altri moduli specifici ereditano funzionalità comuni.

---

title: "README"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "README"
issues: []
discussions: []
## 📚 Documentation Structure

### 🛡️ Critical Rules
- **[Filament Extension Rules](domain-15.md#critical-filament-rules-8f4d2ab042)** - ABSOLUTELY FORBIDDEN direct Filament extensions
- Module inheritance and extension patterns
- Override attribute usage rules

### 🏗️ Patterns
- Resource vs Page class separation
- Base class extension patterns
- Dependency injection guidelines

### 🎯 Principles
- SOLID principles application
- DRY/KISS practical implementation
- Architectural boundaries and isolation

---

## Fonte: `docs/claude/architecture-rules.md`

---
title: "architecture rules"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "architecture rules"
issues: []
discussions: []
---

# Architecture Rules

> **⚠️ CRITICAL**: These are the most important rules that must always be followed.

## 🚨 Critical Architecture Rules

### 1. NEVER Extend Filament Classes Directly

```php
// ❌ WRONG
class MyPage extends Filament\Pages\Page

// ✅ CORRECT
class MyPage extends Modules\Xot\Filament\Pages\XotBasePage
```

### 2. NEVER Use Hardcoded Labels

```php
// ❌ WRONG
TextInput::make('name')->label('Nome')

// ✅ CORRECT
TextInput::make('name') // Translation handled automatically
```

### 3. NEVER Use Services Directly - Always Use Actions

```php
// ❌ WRONG
class UserService { ... }

// ✅ CORRECT
class CreateUserAction { use QueueableAction; ... }
```

### 4. NEVER Use property_exists() with Eloquent Models

```php
// ❌ WRONG
if (property_exists($model, 'email')) { ... }

// ✅ CORRECT
if (isset($model->email)) { ... }
```

## 🔧 Module Architecture

### Namespace Structure

```php
// ✅ CORRECT - Module namespaces
namespace Modules\User\Models;
namespace Modules\Ptv\Filament\Resources;

// ❌ WRONG - Namespace with 'app' segment
namespace Modules\User\App\Models;
```

### Required Extensions

```php
// ✅ CORRECT - Service Provider
class UserServiceProvider extends XotBaseServiceProvider

// ✅ CORRECT - Migrations
return new class extends XotBaseMigration

// ✅ CORRECT - Models
class User extends BaseModel  // BaseModel from the specific module

// ✅ CORRECT - Filament Resources
class UserResource extends XotBaseResource
```

## 📋 Critical Checklist

Before every commit, verify:
- [ ] Code extends XotBase classes appropriately
- [ ] No hardcoded labels, placeholders, or helper text
- [ ] Strict typing with `declare(strict_types=1);`
- [ ] Explicit return types for all methods
- [ ] No usage of `property_exists()` with Eloquent models
- [ ] Translation files properly structured

---

title: "architecture rules"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "architecture rules"
issues: []
discussions: []
**Version**: 2.0 (Refactor DRY + KISS)  
**File**: architecture-rules.md - Critical architecture rules

---

## Fonte: `docs/claude/conventions/README.md`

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

# Code Conventions

This section contains all coding conventions and standards used in the PTVX Laraxot project.

## 📁 Structure

### [Structure](structure/) - Laravel Framework Conventions
- Service Provider configuration
- Routing and middleware patterns
- Controller authorization
- Form Request validation
- Inline validation patterns

### [Naming](naming/) - Naming Standards
- PHP classes, methods, properties
- Database tables and columns
- File and directory naming
- URL and route naming
- Translation keys structure

### [Validation](validation/) - Validation Patterns
- Complete Form Request implementation
- Model validation rules
- API validation patterns
- Custom validation rules
- Livewire component validation

## 🎯 Key Principles

### DRY (Don't Repeat Yourself)
- Extract common validation logic
- Create reusable form request classes
- Use custom validation rules for complex logic

### KISS (Keep It Simple, Stupid)
- Simple, readable validation rules
- Clear error messages
- Consistent validation patterns

### SOLID Principles
- Single Responsibility: Each request class handles one concern
- Open/Closed: Extend validation without modifying existing code
- Liskov Substitution: Request classes are interchangeable
- Interface Segregation: Specific validation interfaces
- Dependency Inversion: Validation depends on abstractions

## 📋 Quick Reference

### Basic Form Request Structure
```php
class StoreUserRequest extends FormRequest
{
    public function authorize(): bool { /* ... */ }
    public function rules(): array { /* ... */ }
    public function messages(): array { /* ... */ }
    public function attributes(): array { /* ... */ }
}
```

### Common Validation Rules
```php
'email' => ['required', 'email:rfc,dns', 'unique:users,email'],
'password' => ['required', 'min:8', 'regex:/complex-pattern/'],
'file' => ['image', 'mimes:jpeg,png', 'max:2048'],
```

### Translation Integration
```php
'messages' => [
    'name.required' => __('validation.name.required'),
    'email.unique' => __('validation.email.unique'),
]
```

## 🔗 Related Documentation

- [Laravel Validation Documentation](https://laravel.com/docs/validation)
- [Spatie Laravel Data](https://spatie.be/docs/laravel-data)
- [Filament Forms](https://filamentphp.com/docs/forms)

---

title: "README"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "README"
issues: []
discussions: []
**Version**: 4.0
**Last Updated**: December 2025
**Applies to**: All PTVX modules


---

## Fonte: `docs/claude/conventions/naming/README.md`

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

interface UserRepositoryInterface
{
    // Contract definition
}

// ✅ CORRECT - Abstract classes
abstract class BaseRepository implements RepositoryInterface
{
    // Common functionality
}

// ✅ CORRECT - Traits
trait HasTimestamps
{
    // Reusable functionality
}
```

### Methods and Functions

```php
<?php

declare(strict_types=1);

class UserService
{
    // ✅ CORRECT - camelCase for methods
    public function createUser(array $data): User
    {
        // Implementation
    }

    public function updateUser(User $user, array $data): User
    {
        // Implementation
    }

    public function deleteUser(User $user): bool
    {
        // Implementation
    }

    // ✅ CORRECT - Private methods with underscore prefix if needed
    private function validateUserData(array $data): array
    {
        // Implementation
    }
}
```

### Properties and Variables

```php
<?php

declare(strict_types=1);

class User extends BaseModel
{
    // ✅ CORRECT - camelCase for properties
    public string $firstName;
    protected string $lastName;
    private array $preferences;

    // ✅ CORRECT - Constants in UPPER_SNAKE_CASE
    public const STATUS_ACTIVE = 'active';
    public const STATUS_INACTIVE = 'inactive';
    private const CACHE_TTL = 3600;

    public function __construct()
    {
        // ✅ CORRECT - camelCase for variables
        $defaultPreferences = [
            'theme' => 'light',
            'language' => 'it',
        ];

        $this->preferences = $defaultPreferences;
    }
}
```

## Database Naming

### Tables

```sql
-- ✅ CORRECT - snake_case, plural
CREATE TABLE users (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    first_name VARCHAR(255) NOT NULL,
    last_name VARCHAR(255) NOT NULL,
    email VARCHAR(255) UNIQUE NOT NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL
);

-- ✅ CORRECT - Pivot tables
CREATE TABLE user_roles (
    user_id BIGINT UNSIGNED NOT NULL,
    role_id BIGINT UNSIGNED NOT NULL,
    PRIMARY KEY (user_id, role_id)
);
```

### Columns

```sql
-- ✅ CORRECT - snake_case
ALTER TABLE users ADD COLUMN email_verified_at TIMESTAMP NULL;
ALTER TABLE users ADD COLUMN remember_token VARCHAR(100) NULL;

-- ✅ CORRECT - Foreign keys
ALTER TABLE posts ADD COLUMN user_id BIGINT UNSIGNED NOT NULL;
ALTER TABLE posts ADD CONSTRAINT fk_posts_user_id
    FOREIGN KEY (user_id) REFERENCES users(id);
```

## File and Directory Naming

### Module Structure

```
Modules/
└── User/                          # PascalCase module name
    ├── app/
    │   ├── Actions/              # PascalCase directories
    │   ├── Data/
    │   ├── Exceptions/
    │   ├── Filament/
    │   │   ├── Resources/        # PascalCase
    │   │   └── Pages/
    │   ├── Http/
    │   │   ├── Controllers/      # PascalCase
    │   │   ├── Middleware/
    │   │   ├── Requests/
    │   │   └── Resources/
    │   ├── Models/               # PascalCase
    │   └── Providers/
    ├── config/
    ├── database/
    │   ├── factories/           # Plural, lowercase
    │   ├── migrations/
    │   └── seeders/
    ├── docs/                     # Lowercase
    ├── lang/                     # Lowercase
    ├── resources/
    │   ├── js/                  # Lowercase
    │   ├── sass/                # Lowercase
    │   ├── views/               # Lowercase
    │   └── assets/
    ├── routes/                   # Lowercase
    └── tests/                    # Lowercase
```

### File Naming

```php
// ✅ CORRECT - File names match class names
// File: app/Models/User.php
class User extends Model { }

// File: app/Http/Controllers/UserController.php
class UserController extends Controller { }

// File: app/Actions/CreateUserAction.php
class CreateUserAction implements ShouldQueue { }

// File: database/factories/UserFactory.php
class UserFactory extends Factory { }
```

## URL and Route Naming

### Route Names

```php
<?php

declare(strict_types=1);

// ✅ CORRECT - Consistent naming
Route::get('/users', [UserController::class, 'index'])
    ->name('users.index');

Route::get('/users/create', [UserController::class, 'create'])
    ->name('users.create');

Route::post('/users', [UserController::class, 'store'])
    ->name('users.store');

Route::get('/users/{user}', [UserController::class, 'show'])
    ->name('users.show');

Route::get('/users/{user}/edit', [UserController::class, 'edit'])
    ->name('users.edit');

Route::put('/users/{user}', [UserController::class, 'update'])
    ->name('users.update');

Route::delete('/users/{user}', [UserController::class, 'destroy'])
    ->name('users.destroy');
```

### API Routes

```php
<?php

declare(strict_types=1);

// ✅ CORRECT - API versioning
Route::prefix('api/v1')
    ->middleware(['auth:sanctum'])
    ->name('api.v1.')
    ->group(function (): void {
        Route::apiResource('users', UserController::class);
        Route::apiResource('posts', PostController::class);
    });
```

## Translation Keys

### Translation Files Structure

```php
// ✅ CORRECT - lang/en/messages.php
return [
    'welcome' => 'Welcome to our application',
    'error_occurred' => 'An error occurred',
];

// ✅ CORRECT - lang/en/validation.php
return [
    'required' => 'This field is required',
    'email' => 'Please enter a valid email address',
];

// ✅ CORRECT - lang/en/auth.php
return [
    'login' => 'Login',
    'logout' => 'Logout',
    'register' => 'Register',
];
```

### Usage in Code

```php
<?php

declare(strict_types=1);

class UserController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        // ✅ CORRECT - Translation keys
        return redirect()->back()
            ->with('success', __('user::messages.created'))
            ->withErrors(__('user::validation.errors'));
    }
}
```

## Package and Library Naming

### Composer Packages

```json
{
    "name": "organization/package-name",
    "description": "Package description",
    "autoload": {
        "psr-4": {
            "Organization\\PackageName\\": "src/"
        }
    }
}
```

### Configuration Files

```php
// ✅ CORRECT - config files in kebab-case
// config/user-settings.php
return [
    'default-role' => 'user',
    'session-timeout' => 7200,
];

// config/api-settings.php
return [
    'rate-limiting' => true,
    'throttle-attempts' => 60,
];
```

---

title: "README"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "README"
issues: []
discussions: []
**Version**: 4.0
**Last Updated**: December 2025
**Standard**: PSR-12 + Laraxot conventions


---

## Fonte: `docs/claude/conventions/structure/README.md`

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

### Service Provider Configuration

```php
<?php

declare(strict_types=1);

namespace Modules\ModuleName\Providers;

use Modules\Xot\Providers\XotBaseServiceProvider;

class ModuleNameServiceProvider extends XotBaseServiceProvider
{
    /**
     * Module name identifier.
     */
    public string $name = 'ModuleName';

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        parent::boot();

        // Only add module-specific customizations here
        // XotBaseServiceProvider handles all standard bootstrapping
    }

    /**
     * Register services.
     */
    public function register(): void
    {
        parent::register();

        // Only register module-specific services
        // XotBaseServiceProvider handles standard registrations
    }
}
```

## Routing and Middleware

### Modular Routes Structure

```php
<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'verified'])
    ->prefix('module-name')
    ->name('module-name.')
    ->group(__DIR__.'/routes/web.php');

Route::middleware(['api'])
    ->prefix('api/module-name')
    ->name('api.module-name.')
    ->group(__DIR__.'/routes/api.php');
```

### Controller Authorization

```php
<?php

declare(strict_types=1);

namespace Modules\ModuleName\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Modules\ModuleName\Models\ModelName;

class ModelNameController extends Controller
{
    /**
     * Update the specified resource.
     */
    public function update(Request $request, ModelName $model): RedirectResponse
    {
        $this->authorize('update', $model);

        // Controller logic here
        $model->update($request->validated());

        return redirect()->back()
            ->with('success', __('module-name::messages.updated'));
    }
}
```

## Validation Patterns

### Form Request Classes

```php
<?php

declare(strict_types=1);

namespace Modules\ModuleName\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CreateModelRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()->can('create', ModelName::class);
    }

    /**
     * Get the validation rules.
     *
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'unique:model_names,email',
                'max:255'
            ],
            'description' => ['nullable', 'string', 'max:1000'],
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => __('module-name::validation.name.required'),
            'email.unique' => __('module-name::validation.email.unique'),
        ];
    }
}
```

### Inline Validation in Controllers

```php
<?php

declare(strict_types=1);

namespace Modules\ModuleName\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ModelNameController extends Controller
{
    /**
     * Store a new resource.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                Rule::unique('model_names', 'email'),
                'max:255'
            ],
        ]);

        // Create model with validated data
        ModelName::create($validated);

        return redirect()->route('module-name.index')
            ->with('success', __('module-name::messages.created'));
    }
}
```

---

title: "README"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "README"
issues: []
discussions: []
**Version**: 4.0
**Last Updated**: December 2025
**Applies to**: Laravel Framework conventions


---

## Fonte: `docs/claude/conventions/validation/README.md`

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
 * Validates user creation data and ensures proper authorization.
 */
class CreateUserRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        // Check if user can create users in general
        // or specific business logic
        return $this->user()->can('create', User::class);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            // Basic field validations
            'name' => [
                'required',
                'string',
                'min:2',
                'max:255',
                'regex:/^[a-zA-Z\s\-\'\.]+$/u'
            ],

            'email' => [
                'required',
                'email:rfc,dns',
                'max:255',
                Rule::unique('users', 'email')
            ],

            'password' => [
                'required',
                'string',
                'min:8',
                'max:255',
                'regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]+$/',
                'confirmed'
            ],

            'password_confirmation' => [
                'required',
                'string'
            ],

            // Conditional validations
            'company_id' => [
                'nullable',
                'integer',
                'exists:companies,id',
                Rule::requiredIf(function (): bool {
                    return $this->input('user_type') === 'employee';
                })
            ],

            'department_id' => [
                'nullable',
                'integer',
                Rule::requiredIf(function (): bool {
                    return !is_null($this->input('company_id'));
                }),
                Rule::exists('departments', 'id')->where(function ($query) {
                    $query->where('company_id', $this->input('company_id'));
                })
            ],

            // Array validations
            'roles' => [
                'nullable',
                'array',
                'min:1',
                'max:5'
            ],

            'roles.*' => [
                'integer',
                'exists:roles,id',
                'distinct'
            ],

            // File validations
            'avatar' => [
                'nullable',
                'image',
                'mimes:jpeg,png,jpg,gif,webp',
                'max:2048', // 2MB
                'dimensions:min_width=100,min_height=100,max_width=2000,max_height=2000'
            ],

            // Date validations
            'birth_date' => [
                'nullable',
                'date',
                'before:today',
                'after:1900-01-01'
            ],

            'start_date' => [
                'nullable',
                'date',
                'after_or_equal:today',
                'before:' . now()->addYears(2)->format('Y-m-d')
            ],
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => __('validation.name.required'),
            'name.regex' => __('validation.name.invalid_characters'),
            'email.unique' => __('validation.email.already_exists'),
            'password.min' => __('validation.password.too_short'),
            'password.regex' => __('validation.password.weak'),
            'password.confirmed' => __('validation.password.confirmation_mismatch'),
            'company_id.required' => __('validation.company.required_for_employees'),
            'department_id.required' => __('validation.department.required'),
            'roles.min' => __('validation.roles.at_least_one'),
            'roles.max' => __('validation.roles.too_many'),
            'avatar.image' => __('validation.avatar.must_be_image'),
            'avatar.max' => __('validation.avatar.too_large'),
            'avatar.dimensions' => __('validation.avatar.invalid_dimensions'),
            'birth_date.before' => __('validation.birth_date.must_be_past'),
            'start_date.after_or_equal' => __('validation.start_date.must_be_future'),
        ];
    }

    /**
     * Get custom attributes for validator errors.
     *
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'name' => __('fields.name.label'),
            'email' => __('fields.email.label'),
            'password' => __('fields.password.label'),
            'company_id' => __('fields.company.label'),
            'department_id' => __('fields.department.label'),
            'roles' => __('fields.roles.label'),
            'avatar' => __('fields.avatar.label'),
            'birth_date' => __('fields.birth_date.label'),
            'start_date' => __('fields.start_date.label'),
        ];
    }

    /**
     * Configure the validator instance.
     */
    public function withValidator($validator): void
    {
        $validator->after(function ($validator): void {
            // Custom validation logic after all other validations pass
            if ($this->hasValidRolesForCompany()) {
                $validator->errors()->add('roles', __('validation.roles.invalid_for_company'));
            }
        });
    }

    /**
     * Check if selected roles are valid for the chosen company.
     */
    private function hasValidRolesForCompany(): bool
    {
        $companyId = $this->input('company_id');
        $roleIds = $this->input('roles', []);

        if (!$companyId || empty($roleIds)) {
            return false;
        }

        return Role::where('company_id', $companyId)
            ->whereIn('id', $roleIds)
            ->count() === count($roleIds);
    }
}
```

## Model Validation Rules

### Validation in Models

```php
<?php

declare(strict_types=1);

namespace Modules\ModuleName\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\Rule;

/**
 * User model with validation rules.
 */
class User extends BaseModel
{
    /**
     * Get validation rules for this model.
     *
     * @param array<string, mixed> $data
     * @param bool $isCreating
     * @return array<string, array<int, mixed>>
     */
    public static function getValidationRules(array $data = [], bool $isCreating = true): array
    {
        $userId = $isCreating ? null : ($data['id'] ?? null);

        return [
            'name' => ['required', 'string', 'min:2', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($userId)
            ],
            'password' => $isCreating ? ['required', 'string', 'min:8'] : ['nullable', 'string', 'min:8'],
            'company_id' => ['nullable', 'integer', 'exists:companies,id'],
            'department_id' => ['nullable', 'integer', 'exists:departments,id'],
        ];
    }

    /**
     * Validate model data before saving.
     */
    protected static function boot(): void
    {
        parent::boot();

        static::saving(function (self $model): void {
            $rules = self::getValidationRules($model->toArray(), $model->exists);

            $validator = validator($model->toArray(), $rules);

            if ($validator->fails()) {
                throw new ValidationException($validator);
            }
        });
    }
}
```

## API Validation

### API Resource Validation

```php
<?php

declare(strict_types=1);

namespace Modules\Api\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * API request for user creation/update.
 */
class UserApiRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true; // API authentication handled by middleware
    }

    /**
     * Get the validation rules.
     *
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'data' => ['required', 'array'],
            'data.name' => ['required', 'string', 'max:255'],
            'data.email' => [
                'required',
                'email',
                Rule::unique('users', 'email')->ignore($this->route('user'))
            ],
            'data.password' => [
                $this->isMethod('post') ? 'required' : 'nullable',
                'string',
                'min:8'
            ],
            'data.roles' => ['array'],
            'data.roles.*' => ['integer', 'exists:roles,id'],
        ];
    }

    /**
     * Get validated data with proper structure.
     *
     * @return array<string, mixed>
     */
    public function validatedData(): array
    {
        $validated = parent::validated();

        return [
            'name' => $validated['data']['name'],
            'email' => $validated['data']['email'],
            'password' => $validated['data']['password'] ?? null,
            'roles' => $validated['data']['roles'] ?? [],
        ];
    }
}
```

## Custom Validation Rules

### Creating Custom Rules

```php
<?php

declare(strict_types=1);

namespace Modules\ModuleName\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

/**
 * Custom validation rule for strong passwords.
 */
class StrongPassword implements ValidationRule
{
    /**
     * Run the validation rule.
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (!is_string($value)) {
            $fail(__('validation.password.must_be_string'));
            return;
        }

        if (strlen($value) < 8) {
            $fail(__('validation.password.too_short'));
            return;
        }

        if (!preg_match('/[a-z]/', $value)) {
            $fail(__('validation.password.missing_lowercase'));
            return;
        }

        if (!preg_match('/[A-Z]/', $value)) {
            $fail(__('validation.password.missing_uppercase'));
            return;
        }

        if (!preg_match('/[0-9]/', $value)) {
            $fail(__('validation.password.missing_number'));
            return;
        }

        if (!preg_match('/[^a-zA-Z0-9]/', $value)) {
            $fail(__('validation.password.missing_special'));
            return;
        }
    }
}
```

### Using Custom Rules

```php
<?php

declare(strict_types=1);

use Modules\ModuleName\Rules\StrongPassword;

class CreateUserRequest extends FormRequest
{
    /**
     * Get the validation rules.
     *
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'password' => ['required', 'string', new StrongPassword()],
            // Other rules...
        ];
    }
}
```

## Validation in Livewire Components

### Livewire Validation

```php
<?php

declare(strict_types=1);

namespace Modules\ModuleName\Http\Livewire;

use Livewire\Component;
use Modules\ModuleName\Models\User;

/**
 * User creation component with real-time validation.
 */
class CreateUser extends Component
{
    public string $name = '';
    public string $email = '';
    public string $password = '';
    public string $password_confirmation = '';

    /**
     * Validation rules.
     *
     * @return array<string, array<int, string>>
     */
    protected function rules(): array
    {
        return [
            'name' => ['required', 'string', 'min:2', 'max:255'],
            'email' => ['required', 'email', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ];
    }

    /**
     * Custom validation messages.
     *
     * @return array<string, string>
     */
    protected function messages(): array
    {
        return [
            'name.required' => __('user::validation.name.required'),
            'email.unique' => __('user::validation.email.unique'),
            'password.confirmed' => __('user::validation.password.confirmed'),
        ];
    }

    /**
     * Real-time validation for specific fields.
     */
    public function updated($propertyName): void
    {
        $this->validateOnly($propertyName);
    }

    /**
     * Create the user.
     */
    public function save(): void
    {
        $validatedData = $this->validate();

        User::create([
            'name' => $validatedData['name'],
            'email' => $validatedData['email'],
            'password' => bcrypt($validatedData['password']),
        ]);

        $this->reset();
        $this->dispatch('user-created');
    }

    /**
     * Render the component.
     */
    public function render(): View
    {
        return view('module-name::livewire.create-user');
    }
}
```

---

title: "README"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "README"
issues: []
discussions: []
**Version**: 4.0
**Last Updated**: December 2025
**Focus**: Comprehensive validation patterns


---

## Fonte: `docs/claude/patterns/README.md`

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

# Code Patterns

This section contains proven patterns and solutions for common development challenges in the PTVX Laraxot project.

## DRY (Don't Repeat Yourself)

### [Helper Methods](domain-08.md#helper-methods-797e7fe137)
- Extract method pattern for eliminating code duplication
- Business logic consolidation
- Testable, maintainable helper methods

### [Consolidation](domain-08.md#consolidation-edebaf48f7)
- Date handling normalization
- Type casting standardization
- Collection processing patterns

## KISS (Keep It Simple, Stupid)

### [Simplification](domain-08.md#simplification-b9ac4ef467)
- Method complexity reduction
- View resolution simplification
- Focused, single-responsibility methods

### [Clean Code](domain-08.md#clean-code-7848069587)
- Dead code removal
- Debug code elimination
- Code formatting standards

## Special Patterns

### [Magic Numbers](domain-08.md#magic-numbers-f53fcefb52)
- Named constants for hardcoded values
- Configuration-driven values
- Self-documenting business rules

### [Checklist](architecture-01.md)
- Comprehensive refactoring checklist
- DRY + KISS violation detection
- Implementation priority guidelines

## Pattern Categories

| Category | Purpose | Examples |
|----------|---------|----------|
| **DRY** | Eliminate duplication | Helper methods, consolidation |
| **KISS** | Simplify complexity | Method splitting, clean code |
| **SOLID** | Design principles | Single responsibility, dependency inversion |
| **Performance** | Optimize execution | Caching, query optimization |
| **Security** | Protect applications | Input validation, authorization |

## Implementation Guidelines

### When to Apply Patterns
- **DRY**: Code repeated 3+ times
- **KISS**: Methods > 30 lines or complex logic
- **SOLID**: Class with multiple responsibilities
- **Performance**: Slow operations or N+1 queries
- **Security**: Any user input or data exposure

### Pattern Selection Process
1. **Identify Problem**: What specific issue are you solving?
2. **Assess Complexity**: How complex is the current implementation?
3. **Choose Pattern**: Select the most appropriate pattern
4. **Apply Consistently**: Use the same pattern throughout the codebase
5. **Test Thoroughly**: Ensure the pattern works correctly
6. **Document Usage**: Add examples to this documentation

## Benefits

### Code Quality
- **Maintainability**: Easier to modify and extend
- **Readability**: Clear intent and structure
- **Testability**: Isolated, focused units

### Developer Experience
- **Consistency**: <nome progetto>able code patterns
- **Productivity**: Faster development with proven solutions
- **Onboarding**: Easier for new developers to understand

### Business Value
- **Reliability**: Fewer bugs from complexity
- **Scalability**: Patterns support growth
- **Maintainability**: Long-term cost reduction

---

title: "README"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "README"
issues: []
discussions: []
**Version**: 4.0
**Last Updated**: December 2025
**Focus**: Proven patterns for clean, maintainable code


---

## Fonte: `docs/claude/patterns/checklist.md`

---
title: "checklist"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "checklist"
issues: []
discussions: []
---

# DRY + KISS Refactoring Checklist

## DRY (Don't Repeat Yourself) Violations

### Code Duplication
- [ ] **Same code pattern** repeated 3+ times → Extract to helper method
- [ ] **Database queries** duplicated → Create repository/query scope
- [ ] **Validation rules** repeated → Extract to form request class
- [ ] **Business logic** scattered → Create service/action class
- [ ] **API responses** formatted multiple ways → Use API resource class

### Data Transformation
- [ ] **Date formatting** repeated → Create date helper
- [ ] **Type casting** repeated → Create casting helper
- [ ] **Array manipulation** repeated → Create collection helper
- [ ] **String formatting** repeated → Create formatting helper

### Configuration
- [ ] **Hardcoded values** in multiple places → Move to config file
- [ ] **Magic numbers** scattered → Create named constants
- [ ] **Email templates** inline → Extract to blade templates
- [ ] **SQL snippets** repeated → Create query builder methods

## KISS (Keep It Simple, Stupid) Violations

### Method Complexity
- [ ] **Methods > 30 lines** → Split into smaller methods
- [ ] **Cyclomatic complexity > 10** → Simplify conditional logic
- [ ] **Nested if/else > 3 levels** → Use early returns or polymorphism
- [ ] **Multiple responsibilities** in one method → Extract to separate methods
- [ ] **Complex algorithms** → Delegate to dedicated classes

### Class Complexity
- [ ] **Classes > 300 lines** → Split into smaller classes
- [ ] **Too many dependencies** → Apply dependency injection principles
- [ ] **God classes** with everything → Separate concerns
- [ ] **Mixed responsibilities** → Apply single responsibility principle

### Code Clarity
- [ ] **Unclear variable names** → Use descriptive names
- [ ] **Complex expressions** → Break into intermediate variables
- [ ] **Magic numbers** → Replace with named constants
- [ ] **Long parameter lists** → Use data objects or parameter objects
- [ ] **Confusing logic** → Add explanatory comments or extract methods

## Clean Code Violations

### Dead Code
- [ ] **Commented-out code** → Delete (use Git for history)
- [ ] **Unused imports** → Remove
- [ ] **Unused variables** → Remove
- [ ] **Unused private methods** → Remove
- [ ] **Empty catch blocks** → Add proper error handling

### Debug Code
- [ ] **dd()/var_dump()** statements → Remove
- [ ] **console.log()** in production → Remove
- [ ] **Temporary logging** → Remove or make conditional
- [ ] **Development-only code** → Remove or make environment-specific

### Code Formatting
- [ ] **Inconsistent indentation** → Use PSR-12
- [ ] **Missing spaces** around operators → Fix formatting
- [ ] **Long lines** (>120 chars) → Break into multiple lines
- [ ] **Inconsistent brace placement** → Follow PSR-12

## SOLID Principles Check

### Single Responsibility
- [ ] **Classes doing too many things** → Split responsibilities
- [ ] **Methods with multiple purposes** → Extract focused methods
- [ ] **Mixed concerns** → Separate into different classes

### Open/Closed
- [ ] **Modifying existing code for new features** → Use inheritance/extension
- [ ] **Hardcoded conditionals** → Use polymorphism
- [ ] **Switch statements for types** → Use strategy pattern

### Liskov Substitution
- [ ] **Subclasses breaking parent contracts** → Fix method signatures
- [ ] **Inconsistent behavior** in inheritance hierarchies → Align behavior
- [ ] **Type violations** in subtypes → Ensure compatibility

### Interface Segregation
- [ ] **Fat interfaces** → Split into smaller interfaces
- [ ] **Unused interface methods** → Create specific interfaces
- [ ] **Forced implementations** → Use role interfaces

### Dependency Inversion
- [ ] **Direct class instantiations** → Use dependency injection
- [ ] **Tight coupling** → Depend on abstractions
- [ ] **Concrete dependencies** → Use interfaces/contracts

## Performance Issues

### N+1 Queries
- [ ] **Missing eager loading** → Add `with()` clauses
- [ ] **Looping queries** → Use eager loading or batch operations
- [ ] **Individual record updates** → Use batch updates

### Memory Usage
- [ ] **Large collections in memory** → Use chunking/pagination
- [ ] **Unnecessary data loading** → Select only needed columns
- [ ] **Memory leaks** → Properly dispose resources

### Caching Opportunities
- [ ] **Expensive operations** not cached → Add caching layer
- [ ] **Repeated computations** → Cache results
- [ ] **Database calls** → Cache query results

## Security Issues

### Input Validation
- [ ] **Missing validation** → Add comprehensive validation
- [ ] **Weak validation rules** → Strengthen rules
- [ ] **Mass assignment** vulnerabilities → Use fillable/guarded

### Authentication & Authorization
- [ ] **Missing authorization checks** → Add proper gates/policies
- [ ] **Insecure direct object references** → Use authorization
- [ ] **Session fixation** → Implement proper session handling

### Data Exposure
- [ ] **Sensitive data in logs** → Sanitize log data
- [ ] **API responses** with sensitive data → Use API resources
- [ ] **Debug information** in production → Disable debug mode

## Testing Gaps

### Unit Tests
- [ ] **Untested business logic** → Add unit tests
- [ ] **Untested helper methods** → Test utilities
- [ ] **Untested validation rules** → Test custom rules

### Feature Tests
- [ ] **Untested user flows** → Add feature tests
- [ ] **Untested API endpoints** → Test API responses
- [ ] **Untested form submissions** → Test form handling

### Integration Tests
- [ ] **Untested module interactions** → Add integration tests
- [ ] **Untested database operations** → Test data persistence
- [ ] **Untested external service calls** → Mock and test

## Documentation Needs

### Code Documentation
- [ ] **Missing PHPDoc** → Add comprehensive documentation
- [ ] **Outdated comments** → Update to reflect current code
- [ ] **Missing parameter descriptions** → Document all parameters

### API Documentation
- [ ] **Undocumented endpoints** → Add OpenAPI/Swagger docs
- [ ] **Missing response schemas** → Document response formats
- [ ] **Unclear error responses** → Document error codes

### User Documentation
- [ ] **Missing user guides** → Create usage documentation
- [ ] **Outdated screenshots** → Update visual documentation
- [ ] **Incomplete feature docs** → Document all features

---

title: "checklist"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "checklist"
issues: []
discussions: []
## Implementation Priority

### 🚨 Critical (Fix Immediately)
- Security vulnerabilities
- Data corruption bugs
- Performance bottlenecks affecting production
- Breaking API changes

### ⚠️ High Priority (Fix This Sprint)
- Code duplication affecting maintenance
- Missing critical tests
- Complex methods blocking development
- Database performance issues

### 📋 Medium Priority (Fix When Possible)
- Code style inconsistencies
- Missing non-critical documentation
- Minor performance optimizations
- Test coverage gaps

### 📝 Low Priority (Technical Debt)
- Old TODO comments
- Minor code style issues
- Optimization opportunities
- Additional documentation

---

**Purpose**: Comprehensive checklist for code quality improvement
**Usage**: Run through this checklist during code reviews and refactoring sessions


---

## Fonte: `docs/conventions/translations.md`

---
title: "translations"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "translations"
issues: []
discussions: []
---

# Convenzioni di Traduzione

## Struttura Base
```php
return [
    'navigation' => [
        'name' => 'Nome Singolare',
        'plural' => 'Nome Plurale',
        'group' => [
            'name' => 'Gruppo di Appartenenza',
            'description' => 'Descrizione del gruppo',
        ],
        'label' => 'identificativo', // senza .navigation
        'sort' => 99, // ordine di visualizzazione
        'icon' => 'prefisso-identificativo', // prefisso specifico per modulo
    ],
    'fields' => [...],
    'actions' => [...],
    'messages' => [...],
];
```

## Prefissi Icone
- Performance: `performance-`
- Xot: `xot-`
- Altri moduli: `[nome-modulo]-`

## Struttura Campi
```php
'fields' => [
    'nome_campo' => [
        'label' => 'Etichetta',
        'placeholder' => 'Testo placeholder',
        'help' => 'Testo di aiuto',
        'options' => [ // se necessario
            'key' => 'Valore',
        ],
    ],
],
```

## Struttura Azioni
```php
'actions' => [
    'nome_azione' => [
        'label' => 'Etichetta Azione',
        'success' => 'Messaggio di successo',
        'error' => 'Messaggio di errore',
    ],
],
```

## Struttura Messaggi
```php
'messages' => [
    'validation' => [...],
    'errors' => [...],
    'warnings' => [...],
    'info' => [...],
],
```

## Regole Generali
1. Non usare suffissi `.navigation` nei label
2. Usare nomi descrittivi e coerenti
3. Raggruppare i campi logicamente
4. Fornire help text informativi
5. Mantenere coerenza nelle traduzioni
6. Usare prefissi standard per le icone

## SVG Animati
- Creare nella directory `Resources/svg/`
- Nominare con l'identificativo dell'icona
- Includere animazioni hover
- Mantenere dimensioni 24x24
- Usare currentColor per il riempimento


---

## Fonte: `docs/development/conventions.md`

---
title: "conventions"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "conventions"
issues: []
discussions: []
---

# Code Conventions and Standards

## 🎯 Coding Standards

### PSR Compliance
- **PSR-12**: Extended coding style guide (MANDATORY)
- **PSR-4**: Autoloading standard (enforced by Composer)
- **PSR-1**: Basic coding standard

### File Structure
```php
<?php
declare(strict_types=1);

namespace Modules\ModuleName\SubNamespace;

use Specific\Import\Class;
use Another\Import\Class;

class ClassName
{
    // Class implementation
}
```

## 📝 Naming Conventions

### Classes and Interfaces
```php
// PascalCase for all class types
class UserRepository implements UserRepositoryInterface
interface DataTransformerInterface
abstract class BaseServiceProvider
trait LoggableTrait
enum StatusEnum
```

### Methods and Functions
```php
// camelCase, verb + noun
public function createUser(array $data): User
public function getActiveUsers(): Collection
public function isUserActive(User $user): bool
private function validateUserData(array $data): array
```

### Variables and Properties
```php
// camelCase
private string $userName;
public int $maxRetries = 3;
protected ?User $currentUser = null;

// Constructor property promotion (PHP 8.0+)
public function __construct(
    private readonly UserRepository $userRepository,
    private readonly LoggerInterface $logger,
) {}
```

### Constants
```php
// SCREAMING_SNAKE_CASE
const MAX_LOGIN_ATTEMPTS = 5;
const DEFAULT_CACHE_TTL = 3600;
const API_VERSION = 'v1.0';
```

## 🔧 Language Features

### Strict Types (MANDATORY)
```php
<?php
declare(strict_types=1); // ALWAYS required

function add(int $a, int $b): int
{
    return $a + $b; // Strict type checking
}
```

### Type Declarations
```php
// Return types (always)
public function findUser(int $id): ?User
private function processData(array $data): array

// Parameter types (always)
public function updateUser(User $user, array $data): bool

// Property types (PHP 7.4+)
private string $name;
protected ?Carbon $createdAt;
public array $tags = [];
```

### Union Types (PHP 8.0+)
```php
public function findEntity(int|string $id): Model|null
private function processValue(string|int|float $value): string
```

### Nullable Types
```php
public function findUser(?int $id): ?User
private function getUserName(?User $user): ?string
```

## 🏗️ Architecture Patterns

### Actions (Business Logic)
```php
<?php
declare(strict_types=1);

namespace Modules\ModuleName\Actions;

use Modules\ModuleName\Data\UserData;

class CreateUserAction
{
    use QueueableAction;

    public function __construct(
        private readonly UserRepository $repository,
    ) {}

    public function execute(UserData $data): User
    {
        // Business logic here
        return $this->repository->create($data->toArray());
    }
}
```

### Data Objects (DTOs)
```php
<?php
declare(strict_types=1);

namespace Modules\ModuleName\Data;

use Spatie\LaravelData\Data;

class UserData extends Data
{
    public function __construct(
        public readonly string $name,
        public readonly string $email,
        public readonly ?string $phone = null,
    ) {}
}
```

### Repository Pattern
```php
<?php
declare(strict_types=1);

namespace Modules\ModuleName\Repositories;

use Modules\ModuleName\Models\User;
use Illuminate\Database\Eloquent\Collection;

interface UserRepositoryInterface
{
    public function find(int $id): ?User;
    public function findByEmail(string $email): ?User;
    public function all(): Collection;
    public function create(array $data): User;
}

class EloquentUserRepository implements UserRepositoryInterface
{
    public function find(int $id): ?User
    {
        return User::find($id);
    }

    // ... other methods
}
```

## 🎨 Code Style

### Indentation and Spacing
```php
// 4 spaces indentation (PSR-12)
class ExampleClass
{
    public function exampleMethod(): void
    {
        if ($condition) {
            $this->doSomething();
        } elseif ($anotherCondition) {
            $this->doSomethingElse();
        } else {
            $this->doDefault();
        }
    }
}
```

### Array Formatting
```php
// Short array syntax
$array = [
    'key' => 'value',
    'another_key' => 'another_value',
];

// Multi-line for readability
$users = [
    ['name' => 'John', 'email' => 'john@example.com'],
    ['name' => 'Jane', 'email' => 'jane@example.com'],
];
```

### String Concatenation
```php
// Use interpolation when possible
$message = "Welcome {$user->name} to {$app->name}!";

// Use concatenation for complex expressions
$query = 'SELECT * FROM users WHERE '
       . 'email = ? AND '
       . 'active = ?';
```

## 📚 Documentation Standards

### Class Documentation
```php
/**
 * User management service.
 *
 * Handles user-related business operations including
 * creation, updates, and authentication workflows.
 *
 * @author Development Team
 * @version 1.0.0
 */
class UserService
{
    // Implementation
}
```

### Method Documentation
```php
/**
 * Create a new user account.
 *
 * Validates input data, creates the user record,
 * and sends welcome email if requested.
 *
 * @param UserData $data Validated user data
 * @param bool $sendWelcomeEmail Whether to send welcome email
 * @return User The created user instance
 * @throws ValidationException When data validation fails
 * @throws DatabaseException When user creation fails
 */
public function createUser(UserData $data, bool $sendWelcomeEmail = true): User
```

## 🧪 Testing Conventions

### Test File Structure
```php
<?php
declare(strict_types=1);

namespace Modules\ModuleName\Tests\Unit\Services;

use Tests\TestCase;
use Modules\ModuleName\Services\UserService;
use Modules\ModuleName\Models\User;

class UserServiceTest extends TestCase
{
    private UserService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = app(UserService::class);
    }

    /** @test */
    public function it_creates_user_successfully(): void
    {
        // Arrange, Act, Assert pattern
        $data = ['name' => 'John', 'email' => 'john@example.com'];

        $user = $this->service->createUser($data);

        $this->assertInstanceOf(User::class, $user);
        $this->assertEquals('John', $user->name);
    }
}
```

## 🚫 Anti-Patterns to Avoid

### Service Classes (Use Actions Instead)
```php
// ❌ WRONG
class UserService
{
    public function create(array $data): User
    {
        // Business logic mixed with data access
    }
}

// ✅ CORRECT
class CreateUserAction
{
    use QueueableAction;

    public function execute(UserData $data): User
    {
        // Clean business logic
    }
}
```

### Static Methods for Business Logic
```php
// ❌ WRONG
class UserHelper
{
    public static function formatName(User $user): string
    {
        return $user->first_name . ' ' . $user->last_name;
    }
}

// ✅ CORRECT
class UserData extends Data
{
    public function fullName(): string
    {
        return $this->firstName . ' ' . $this->lastName;
    }
}
```

---

title: "conventions"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "conventions"
issues: []
discussions: []
**Related**: [Common Pitfalls](../pitfalls.md) | [SOLID Principles](solid.md) | [DRY + KISS Patterns](../dry-kiss.md)


---

## Fonte: `docs/fundamentals/architecture-rules.md`

---
title: "architecture rules"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "architecture rules"
issues: []
discussions: []
---

# Critical Architecture Rules

> **⚠️ CRITICAL**: These are the most important rules that must always be followed.

## 🚨 Never Break These Rules

### 1. NEVER Extend Filament Classes Directly

```php
// ❌ WRONG
class MyPage extends Filament\Pages\Page
class MyResource extends Filament\Resources\Resource

// ✅ CORRECT
class MyPage extends Modules\Xot\Filament\Pages\XotBasePage
class MyResource extends Modules\Xot\Filament\Resources\XotBaseResource
```

### 2. NEVER Use Hardcoded Labels

```php
// ❌ WRONG
TextInput::make('name')->label('Nome')->placeholder('Inserisci nome')

// ✅ CORRECT
TextInput::make('name') // Translation handled automatically via lang files
```

### 3. NEVER Use Services Directly - Always Use Actions

```php
// ❌ WRONG
class UserService {
    public function create(array $data) { /* logic */ }
}

// ✅ CORRECT
class CreateUserAction {
    use QueueableAction;

    public function execute(UserData $data): User { /* logic */ }
}
```

### 4. NEVER Use property_exists() with Eloquent Models

```php
// ❌ WRONG
if (property_exists($model, 'email')) {
    return $model->email;
}

// ✅ CORRECT
if (isset($model->email)) {
    return $model->email;
}
```

## 🏗️ Module Architecture Requirements

### Namespace Structure

```php
// ✅ CORRECT - Clean module namespaces
namespace Modules\User\Models;
namespace Modules\Ptv\Filament\Resources;

// ❌ WRONG - Avoid 'app' segment
namespace Modules\User\App\Models;
```

### Required Base Classes

```php
// ✅ CORRECT - Always extend XotBase classes
class UserServiceProvider extends XotBaseServiceProvider
class UserResource extends XotBaseResource
class User extends BaseModel  // From specific module

// ✅ CORRECT - Migrations
return new class extends XotBaseMigration {
    public function up(): void { /* ... */ }
}

// ✅ CORRECT - Actions over Services
class ProcessUserDataAction {
    use QueueableAction;
}
```

## 📋 Pre-Commit Critical Checklist

**MANDATORY** - Check these before every commit:

- [ ] **Base Classes**: All classes extend appropriate XotBase classes
- [ ] **No Hardcoded Text**: No labels, placeholders, or help text in components
- [ ] **Strict Types**: `declare(strict_types=1);` at top of every PHP file
- [ ] **Type Hints**: All parameters and return values have explicit types
- [ ] **No property_exists()**: Never use with Eloquent models
- [ ] **Translation Structure**: Lang files follow proper hierarchical structure
- [ ] **Actions not Services**: Business logic in Actions, not Services

## 🔗 Related Documentation

- [Module Structure](domain-11.md#module-structure-c23e2dbf37) - How modules should be organized
- [Code Conventions](architecture-01.md) - Detailed coding standards
- [Common Pitfalls](../development/pitfalls.md) - Mistakes to avoid
- [Eloquent Properties](domain-14.md#eloquent-properties-a3a4796276) - Model best practices

---

title: "architecture rules"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "architecture rules"
issues: []
discussions: []
**Priority**: 🔴 Critical (Read First)  
**Version**: 3.0 (DRY + KISS Refactor)


---

## Fonte: `docs/gdpr/docs/architecture-rules.md`

# Architectural Rules & Guidelines

This module adheres to the **Laraxot Architecture** and **Super Cow Methodology**.

For strict coding standards, Filament extension rules, and PHPStan guidelines, please refer to the central documentation in the **Xot Module**:

-   [Super Cow Methodology](../../Xot/docs/super_cow_methodology.md)
-   [PHP Quality Guide](../../Xot/docs/php_quality_guide.md)
-   [Filament Extension Rules](domain-15.md#filament-extension-rules-7839f03c51)

**Key Principles:**
1.  **DRY & KISS**: Don't repeat yourself, keep it simple.
2.  **Zero Errors**: PHPStan Level 10 compliance is mandatory.
3.  **XotBase**: Always extend `XotBase` classes, never Filament classes directly.
4.  **Translations**: Use `LangServiceProvider` for automatic label resolution.


---

## Fonte: `docs/migration-naming.md`

---
title: "migration naming"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-11-23
qmd: "migration naming"
issues: []
discussions: []
module: theme
topic: migration-naming
canonical: ../../../Themes/docs/shared-components/migration-naming-pattern.md
---

See canonical documentation: ../../../Themes/docs/shared-components/migration-naming-pattern.md


---

## Fonte: `docs/models/model-inheritance-pattern.md`

---
title: "model inheritance pattern"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "model inheritance pattern"
issues: []
discussions: []
---

# Principio di Ereditarietà nei Modelli

## Analisi del Pattern di Ereditarietà

Il pattern di ereditarietà utilizzato nei modelli del modulo Geo rappresenta un principio architetturale fondamentale che riflette diversi livelli di comprensione: tecnico, filosofico, organizzativo e spirituale.

### Livello Tecnico: Architettura a Strati

La scelta di estendere `\Modules\Geo\Models\BaseModel` invece di `Illuminate\Database\Eloquent\Model` direttamente implementa un'architettura a strati che:

1. **Incapsula configurazioni comuni**: `BaseModel` definisce configurazioni condivise da tutti i modelli del modulo:
   - Connessione specifica al database `geo`
   - Configurazioni di incrementing, timestamps, e snake_case
   - Trait comuni come `Updater` del modulo Xot

2. **Semplifica la manutenzione**: Modificare un comportamento per tutti i modelli richiede un cambio in un solo file

3. **Rafforza la coesione**: I modelli del modulo sono accomunati dalle stesse caratteristiche di base

4. **Riduce la duplicazione**: Evita ripetizioni di configurazioni tra i modelli

### Livello Filosofico: Principi DRY e SOLID

A livello filosofico, questa scelta riflette:

1. **Principio DRY (Don't Repeat Yourself)**: 
   - Le configurazioni comuni sono definite una sola volta
   - Ogni conoscenza ha una rappresentazione singola e autorevole

2. **Principio di Responsabilità Singola**:
   - `BaseModel` ha la responsabilità di configurare il comportamento base
   - I modelli specifici si concentrano sulla loro logica di dominio

3. **Principio Open/Closed**:
   - `BaseModel` è aperto all'estensione ma chiuso alla modifica
   - Nuovi modelli estendono senza alterare il comportamento base

4. **Coesione Logica**:
   - Tutti i modelli del modulo condividono un'origine comune
   - L'appartenenza al modulo è esplicita attraverso l'ereditarietà

### Livello Organizzativo: Governance e Standard

Dal punto di vista della governance del codice:

1. **Standardizzazione**:
   - Tutti i modelli seguono uno standard uniforme
   - Ogni sviluppatore è vincolato a rispettare le convenzioni del modulo

2. **Controllo e Prevedibilità**:
   - Comportamento prevedibile e coerente dei modelli
   - Controllo centralizzato sulle configurazioni di base

3. **Identità Modulare**:
   - Il modulo mantiene la sua identità e coerenza
   - Separazione netta tra i confini dei moduli

### Livello Zen: L'Unità nella Diversità

A un livello più profondo, questo pattern riflette:

1. **Unità nella Diversità**:
   - Ogni modello è unico ma parte di un tutto più grande
   - La diversità è accolta all'interno di una struttura unificante

2. **Via di Mezzo**:
   - Equilibrio tra standardizzazione e specializzazione
   - Né troppo rigido (tutto in un unico modello) né troppo caotico (nessuna struttura comune)

3. **Riduzione del Caos**:
   - L'ordine emerge naturalmente dalla struttura
   - La semplicità sorge dalla complessità attraverso pattern chiari

4. **Consapevolezza dell'Interdipendenza**:
   - Ogni modello è consapevole della sua dipendenza dal BaseModel
   - La relazione è esplicita e visibile, non nascosta

## Implicazioni Pratiche

### 1. Connessione al Database

`BaseModel` imposta:

```php
protected $connection = 'geo';
```

Questo garantisce che tutti i modelli del modulo utilizzino la stessa connessione, facilitando:
- Separazione dei dati per modulo
- Possibilità di utilizzare database diversi per diversi tipi di dati
- Ottimizzazione delle query per dati geografici

### 2. Trait Updater

`BaseModel` incorpora:

```php
use Modules\Xot\Traits\Updater;
```

Questo aggiunge funzionalità di tracciamento delle modifiche a tutti i modelli del modulo, garantendo:
- Audit trail uniforme
- Tracciamento di chi ha creato/modificato i record
- Coerenza nella gestione della responsabilità

### 3. Configurazioni Predefinite

`BaseModel` standardizza:
- Incrementing
- Timestamps
- Gestione del snake_case
- Paginazione

### 4. Preparazione per Funzionalità Future

`BaseModel` è predisposto per:
- Caching (Cachable trait)
- Indicizzazione (Searchable trait)

Questi sono attualmente commentati ma pronti per essere attivati quando necessario.

## Conseguenze della Non Conformità

Non estendere `BaseModel` causerebbe:

1. **Incoerenza Tecnica**:
   - Configurazione diversa della connessione
   - Assenza delle funzionalità comuni

2. **Incoerenza Filosofica**:
   - Violazione del principio DRY
   - Violazione dell'identità modulare

3. **Incoerenza Organizzativa**:
   - Modello fuori standard
   - Maggiore difficoltà di manutenzione

4. **Disarmonia Zen**:
   - Rottura dell'unità nella diversità
   - Creazione di caos invece di ordine

## Conclusione

L'estensione di `BaseModel` invece di `Model` direttamente non è una scelta superficiale o arbitraria, ma riflette una profonda comprensione dell'architettura software, dei principi di design, della governance del codice e persino di principi filosofici più ampi.

Questa scelta crea un'architettura più robusta, manutenibile e coerente, che rispecchia l'identità del modulo e facilita sia lo sviluppo che la manutenzione a lungo termine.

In essenza, estendere `BaseModel` è un atto di rispetto verso:
- Il codice esistente
- I principi di design
- I futuri sviluppatori
- L'armonia dell'intero sistema


---

## Fonte: `docs/modules/indennitaresponsabilita/architecture.md`

---
title: "architecture"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "architecture"
issues: []
discussions: []
---

# Architettura del modulo `IndennitaResponsabilita`

## Panoramica
Il modulo `IndennitaResponsabilita` implementa la logica di calcolo e gestione delle indennità di responsabilità per i dipendenti. L'architettura è pensata per:

- **Modularità**: separare le responsabilità in layer ben distinti.
- **Riutilizzabilità**: condividere logica comune tramite traits e scope Eloquent.
- **Manutenibilità**: documentare regole, pattern e convenzioni (DRY + KISS).

## Struttura dei file

```
laravel/
 └─ Modules/
     └─ IndennitaResponsabilita/
         ├─ app/
         │   └─ Models/
         │       ├─ Traits/
         │       │   ├─ Relationships/
         │       │   │   └─ EnteMatrRelationship.php
         │       │   └─ Scopes/
         │       │       └─ CommonScope.php
         │       └─ IndennitaResponsabilita.php
         ├─ Http/
         │   └─ Controllers/
         ├─ Resources/
         │   └─ Views/
         ├─ database/
         │   └─ migrations/
         └─ docs/
             └─ concepts/
                 ├─ relationship-patterns.md
                 └─ architecture-overview.md
```

## Principi chiave

| Principio | Descrizione | Implementazione |
|-----------|-------------|-----------------|
| **DRY + KISS** | Evitare duplicazioni e mantenere il codice semplice. | Centralizzare logiche di relazione (`qua00f*`, `rep00f*`) in traits e scope. |
| **Single Source of Truth** | Tutti i nomi di campi e regole devono trovarsi in un unico punto. | Interfacce `SigmaEnteMatrFields` e `SigmaDateRangeFields` definiscono i contratti. |
| **Explicit over Implicit** | I metodi devono avere nomi auto‑descrittivi. | `qua00fDateRange()` invece di `qua00fRetribuzioneDateRange()`. |
| **Separazione delle preoccupazioni** | Logica di accesso dati, business rule e presentazione sono separati. | Model → Trait → Scope → Controller/Action. |

## Documentazione correlata

- `docs/wiki/concepts/relationship-patterns.md` – schemi di relazione tra modelli.
- `docs/wiki/rules/00-TRIGGER_MAP.md` – mappa dei trigger di evento.
- `docs/wiki/how-to/github-issue-agent-discipline.md` – disciplina degli issue‑agent.

## Regole di naming dei metodi di relazione

1. **Preferire suffissi descrittivi** (`DateRange`, `ByYear`, `Simple`).  
2. **Evitare ridondanze** (`Retribuzione` è implicito quando si lavora con `qua00f`).  
3. **Consistenza di caso**: usare `camelCase` per metodi pubblici, `snake_case` solo per proprietà.

## Buone pratiche di refactoring

- **Rimuovere duplicate** di `whereRaw` usando scope o traits.  
- **Evitare proprietà “magic”**: usa metodi getter/setter con naming chiaro.  
- **Documentare ogni nuovo scope/trait** in `docs/wiki/relationship-patterns.md`.  

---  

title: "architecture"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "architecture"
issues: []
discussions: []
*Document updated on 2025‑11‑03.*  

---

## Fonte: `docs/naming-conventions.md`

---
title: "naming conventions"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "naming conventions"
issues: []
discussions: []
---

# Convenzioni di Naming nel Modulo Geo

## Principi Guida

Questo documento descrive le convenzioni di naming adottate nel modulo Geo, con particolare attenzione alla rimozione dei prefissi ridondanti e all'allineamento con gli standard internazionali.

## Evitare Prefissi Ridondanti

### Il Problema

In molti database è comune vedere prefissi ridondanti nei nomi dei campi, ad esempio:
- Tabella `addresses` con campi come `address_locality`, `address_region`, ecc.
- Tabella `users` con campi come `user_name`, `user_email`, ecc.

Questo approccio viola il principio DRY (Don't Repeat Yourself) e crea diverse problematiche:

1. **Ridondanza semantica**: Il prefisso non aggiunge informazioni significative
2. **Verbosità**: Nomi più lunghi senza valore aggiunto
3. **Inconsistenza**: Spesso alcuni campi hanno il prefisso e altri no
4. **Difficoltà di refactoring**: Cambiare il nome della tabella richiede cambiare tutti i nomi dei campi

### La Soluzione

Nel modulo Geo, seguiamo la best practice di **omettere il prefisso del nome della tabella nei nomi dei campi**:

```php
// ❌ Con prefissi ridondanti (da evitare)
$table->string('address_locality', 100);
$table->string('address_region', 100);
$table->string('address_country', 2);

// ✅ Senza prefissi ridondanti (corretto)
$table->string('locality', 100);
$table->string('administrative_area_level_2', 100); // Regione
$table->string('country', 2);
```

## Allineamento con API Esterne

### Google Maps API

Per massimizzare la compatibilità con Google Maps Geocoding API, utilizziamo la stessa nomenclatura per i componenti dell'indirizzo:

```php
// Campi allineati con Google Maps API address_components
'street_number'               // Numero civico
'route'                       // Via/Piazza
'locality'                    // Comune/Città
'administrative_area_level_3' // Provincia
'administrative_area_level_2' // Regione
'administrative_area_level_1' // Stato/Paese
'country'                     // Codice paese
'postal_code'                 // CAP
```

Questo permette:
1. Mappatura diretta dei dati dall'API ai nostri modelli
2. Interoperabilità con altre librerie geocoding
3. Chiarezza semantica universale

### Schema.org

Per supportare lo standard Schema.org PostalAddress, forniamo una mappatura diretta tramite il metodo `toSchemaOrg()`:

```php
// Mappatura da campi del database a Schema.org
'route' + 'street_number'      → 'streetAddress'
'locality'                     → 'addressLocality'
'administrative_area_level_3'  → 'addressSubregion' (estensione per province italiane)
'administrative_area_level_2'  → 'addressRegion'
'country'                      → 'addressCountry'
'postal_code'                  → 'postalCode'
```

## Convenzioni per Relazioni Polimorfiche

Per le relazioni polimorfiche, utilizziamo `model_type` e `model_id` invece dei tradizionali `{nome}_type` e `{nome}_id`:

```php
$table->nullableMorphs('model');
// Crea:
// - model_type (string)
// - model_id (bigint)
```

Vantaggi:
1. Standardizzazione delle relazioni polimorfiche in tutto il progetto
2. Chiarezza sul ruolo della relazione (è sempre un "modello" collegato)
3. Convenzione riconosciuta nell'ecosistema Laravel

## Gerarchia Geografica Italiana

Per gli indirizzi italiani, seguiamo questa mappatura specifica:

```
Comune/Città              → locality
Provincia                 → administrative_area_level_3
Regione                   → administrative_area_level_2
Italia (nome esteso)      → administrative_area_level_1
IT (codice ISO del paese) → country
```

## Esempi Pratici

### Esempio 1: Indirizzo italiano completo

```php
$address = new Address();
$address->route = 'Via Roma';
$address->street_number = '123';
$address->locality = 'Milano';
$address->administrative_area_level_3 = 'Milano'; // Provincia
$address->administrative_area_level_2 = 'Lombardia'; // Regione
$address->administrative_area_level_1 = 'Italia'; // Paese (nome esteso)
$address->country = 'IT'; // Codice ISO
$address->postal_code = '20100';
```

### Esempio 2: Indirizzo estero

```php
$address = new Address();
$address->route = 'Broadway';
$address->street_number = '123';
$address->locality = 'New York';
$address->administrative_area_level_2 = 'New York'; // Stato USA
$address->administrative_area_level_1 = 'United States'; // Paese (nome esteso)
$address->country = 'US'; // Codice ISO
$address->postal_code = '10001';
```

## Considerazioni di Migrazione

Quando si migra da vecchi schemi che utilizzano prefissi ridondanti, è importante:

1. Aggiornare tutte le query esistenti
2. Verificare la compatibilità con i form esistenti
3. Aggiornare eventuali validazioni
4. Creare una migrazione che rinomini i campi in modo appropriato

---

## Fonte: `docs/on-demand-pattern.md`

---
qmd: "on demand pattern"
issues: []
discussions: []
title: "On-Demand Pattern — Module Geo"
type: documentation
created: 2026-05-11
updated: 2026-12-24
tags: [on-demand, pattern, wiki, qmd]
related:
  - ../../../../docs/wiki/rules/on-demand-pattern.md
  - ../../../../docs/wiki/concepts/llm-wiki-operational-discipline.md
---

# On-Demand Pattern — Module **Geo**

**Fonte canonica**: [../../docs/wiki/rules/on-demand-pattern.md](../../../../docs/wiki/rules/on-demand-pattern.md)

## Principio

Questo Module segue il **pattern on-demand** per rules, skills, commands e memories:

- ✅ **Vivono solo nel wiki** — ../../docs/wiki/
- ✅ **Caricati on-demand** — via trigger map o 
- ❌ **NON pre-caricati** — mai embeddare nei bootstrap files
- ❌ **Nessuna duplicazione** — wiki = sorgente di verità unica

## Perché On-Demand?

1. **Contesto minimo** — Carico solo le regole pertinenti al task corrente
2. **Token efficient** — Nessun carico inutile all'avvio (~50K → ~2K token)
3. **Scalabile** — Aggiungere nuove rules non richiede modifiche ai bootstrap
4. **Manutenibile** — Una sola fonte di verità (wiki)

## Come Funziona

### Step-by-Step

```bash
# 1. Identifico il trigger nel task
# 2. Consulto la trigger map globale
Read ../../docs/wiki/rules/00-TRIGGER_MAP.md

# 3. Carico on-demand la risorsa
Read docs/wiki/rules/<file>.md
# OPPURE
qmd search "<topic>"

# 4. Applico la regola/skill/command/memory
```

### Local vs Global

- **Locali** → Usa  (module-specific)
- **Globali** → Usa  (project-wide)

## Struttura di Questo Modulo

```
./laravel/Modules/Geo/docs/
├── wiki/                    # Knowledge base locale
│   ├── rules/index.md      # Indice rules modulo-specifiche
│   ├── skills/index.md     # Indice skills modulo-specifiche
│   ├── commands/index.md   # Indici commands
│   └── memories/index.md   # Indice memories
└── on-demand-pattern.md     # Questo file
```

## Quick Reference

| Bisogno | Azione |
|---------|--------|
| Trigger map globale | `Read ../../docs/wiki/rules/00-TRIGGER_MAP.md` |
| Pattern on-demand | `Read ../../docs/wiki/rules/on-demand-pattern.md` |
| Ricerca locale | `qmd search "topic" -c Geo` |
| Wiki locale | `Read ./laravel/Modules/Geo/docs/wiki/index.md` |

## Regole Critiche per Module

1. **Nessun bootstrap pesante** — Non elencare rules in AGENTS.md o CLAUDE.md
2. **Carica only what you need** — Ogni task carica max 3-5 file
3. **Mantieni la wiki aggiornata** — Dopo ogni task, aggiorna ./laravel/Modules/Geo/docs/wiki/log.md
4. **Rispetta la trigger map** — Se esiste, usala; altrimenti usa qmd search

## Eccezioni

- **Emergency fixes**: Puoi caricare regole aggiuntive se bloccante
- **Cross-module**: Quando un task tocca più moduli, carica i rispettivi local wiki

## Riferimenti

- [Global On-Demand Pattern](../../../../docs/wiki/rules/on-demand-pattern.md)
- [LLM Wiki Operational Discipline](../../../../docs/wiki/concepts/llm-wiki-operational-discipline.md)
- [Trigger Map](../../../../docs/wiki/rules/00-TRIGGER_MAP.md)
- [Module Wiki Index](domain-06.md)

---
*Ultimo aggiornamento: 2026-05-11 | Pattern: on-demand via QMD*


---

## Fonte: `docs/patterns/README.md`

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

# 🏗️ Design Patterns PTVX

> **Index**: Guida ai pattern architetturali utilizzati in PTVX.

## 🎯 Core Patterns

| Pattern | Descrizione | File |
|---------|-------------|------|
| **Repository** | Astrazione accesso dati | [repository.md](domain-07.md#repository-ab4bc385f1) |
| **Service** | Business Logic complessa | [service-layer.md](domain-07.md#service-layer-4884c21124) |
| **Action** | Single Responsibility Logic | [action.md](domain-07.md#action-58e52065b6) |
| **DTO** | Data Transfer Objects | [dto.md](domain-07.md#dto-5701dc3137) |

## 🚀 Framework Patterns

| Pattern | Descrizione | File |
|---------|-------------|------|
| **Laravel** | Events, Listeners, Notifications | [laravel.md](domain-07.md#laravel-dae502a205) |
| **Utility** | Cache, Queue, Jobs | [utility.md](domain-07.md#utility-7faf063aac) |
| **Checklist** | Standard di qualità | [checklist.md](architecture-01.md) |

---
title: "README"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "README"
issues: []
discussions: []
**Torna a**: [Documentazione Principale](domain-02.md)


---

## Fonte: `docs/patterns/checklist.md`

---
title: "checklist"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "checklist"
issues: []
discussions: []
---

# 📋 Checklist Pattern

> **CHECKLIST PATTERN**: Liste di controllo standardizzate per garantire la qualità del codice.

## 🎯 Scopo

Le checklist servono a:
- ✅ Ridurre errori umani
- ✅ Garantire consistenza
- ✅ Documentare i requisiti non funzionali
- ✅ Facilitare la code review

## 🏗️ Checklists

### Repository Pattern
- [ ] Interface definita con metodi chiari
- [ ] Implementazione con tipizzazione rigorosa
- [ ] Metodi per operazioni CRUD base
- [ ] Metodi per query complesse
- [ ] Eager loading per relazioni

### Service Pattern
- [ ] Logica di business centralizzata
- [ ] Dependency injection per repository
- [ ] Gestione eventi e notifiche
- [ ] Validazione e gestione errori
- [ ] Transazioni database quando necessario

### Action Pattern
- [ ] Estende Spatie QueueableAction
- [ ] Metodo execute con tipizzazione
- [ ] Gestione errori appropriata
- [ ] Notifiche quando necessario
- [ ] Possibilità di accodamento

### Data Pattern
- [ ] Estende Spatie Laravel Data
- [ ] Attributi di validazione appropriati
- [ ] Metodi fromModel e toModel
- [ ] Tipizzazione rigorosa
- [ ] Immutabilità garantita

### Filament Pattern
- [ ] Estende classi base Xot
- [ ] Metodi get*Schema implementati
- [ ] Traduzioni tramite file (no ->label())
- [ ] Azioni personalizzate in setUp()
- [ ] Testing appropriato

---
title: "checklist"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "checklist"
issues: []
discussions: []
**Vedi anche**: [Action Pattern](domain-07.md#action-58e52065b6), [Repository Pattern](domain-07.md#repository-ab4bc385f1)


---

## Fonte: `docs/performance/Performance/docs/architecture-rules.md`

# Architectural Rules & Guidelines

This module adheres to the **Laraxot Architecture** and **Super Cow Methodology**.

For strict coding standards, Filament extension rules, and PHPStan guidelines, please refer to the central documentation in the **Xot Module**:

-   [Super Cow Methodology](../../Xot/docs/super_cow_methodology.md)
-   [PHP Quality Guide](../../Xot/docs/php_quality_guide.md)
-   [Filament Extension Rules](domain-15.md#filament-extension-rules-7839f03c51)

**Key Principles:**
1.  **DRY & KISS**: Don't repeat yourself, keep it simple.
2.  **Zero Errors**: PHPStan Level 10 compliance is mandatory.
3.  **XotBase**: Always extend `XotBase` classes, never Filament classes directly.
4.  **Translations**: Use `LangServiceProvider` for automatic label resolution.


---

## Fonte: `docs/project/structure.md`

---
title: "structure"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "structure"
issues: []
discussions: []
---

# Project Structure & Modules

## Root Directory Roles
- `bashscripts/`: All automation, maintenance, and quality scripts.
- `docs/`: Centralized project-wide documentation.
- `.claude/docs/`, `.gemini/docs/`, `.iflow/docs/`: AI-specific context and instructions.
- `laravel/`: The main application root.
- `public_html/`: Web root for assets (includes symlinks to theme assets).

## Laravel Directory Breakdown
- `laravel/Modules/`: Core business logic divided into modules.
- `laravel/Themes/`: Frontend themes (e.g., Meetup, Sixteen).
- `laravel/bashscripts/`: (Legacy/Divergence) Scripts here should be moved to the root `bashscripts/`.
- `laravel/phpstan-stubs/`: Custom stubs for PHPStan Level 10 compliance.

## Module Structure (Standard)
Each module follows a strict internal structure:
- `app/Actions/`: Spatie Queueable Actions.
- `app/Filament/`: Resources, Pages, and Widgets.
- `app/Models/`: Eloquent models extending `XotBaseModel`.
- `app/Providers/`: Service Providers.
- `config/`: Configuration files.
- `database/migrations/`: Authoritative migrations (1 Table = 1 File).
- `docs/`: Module-specific documentation ("The Bible").
- `lang/`: JSON-driven translations.
- `tests/`: Pest PHP tests.


---

## Fonte: `docs/project-structure.md`

---
qmd: "PROJECT STRUCTURE"
issues: []
discussions: []
title: "Project Structure — Module Geo"
type: documentation
created: 2026-05-11
updated: 2026-12-24
tags: [structure, architecture, module]
---

# Project Structure — Module **Geo**

## Directory Structure

\`\`\`
./laravel/Modules/Geo/docs/
├── wiki/                          # Knowledge base locale (LLM Wiki)
│   ├── index.md                  # Master catalog
│   ├── log.md                    # Activity log
│   ├── concepts/                 # Topic/theme pages
│   ├── entities/                 # Organization/person pages
│   ├── rules/                    # ⚠️ 151+ regole progettuali
│   │   ├── 00-index.md          # Indice regole
│   │   ├── 00-TRIGGER_MAP.md    # Trigger map (link a globale)
│   │   └── *.md                 # Regole specifiche modulo
│   ├── skills/                   # Skill progettuali
│   │   ├── index.md
│   │   └── *.md
│   ├── commands/                 # Comandi progettuali
│   │   ├── index.md
│   │   └── *.md
│   ├── memories/                 # Memorie progettuali
│   │   ├── index.md
│   │   └── *.md
│   ├── decisions/                # Architecture decision records
│   └── troubleshooting/          # Bug fixes, error resolutions
├── on-demand-pattern.md          # 🌟 QUESTO FILE — Pattern on-demand
├── qmd-setup.md                  # Configurazione QMD
├── performance-optimization.md    # Metriche e best practice
├── architecture.md               # (opzionale) Architettura modulo
└── README.md                     # (opzionale) Overview modulo
\`\`\`

## File Chiave

| File | Purpose |
|------|---------|
| `wiki/index.md` | Catalogo di tutto il sapere del modulo |
| `wiki/log.md` | Storico attività (ingest/query/lint) |
| `wiki/rules/` | Regole + trigger map locale |
| `wiki/concepts/` | Concetti specifici del modulo |
| `on-demand-pattern.md` | **Leggi prima** — pattern da seguire |

## Convenzioni

### Naming

- **Filenames**: lowercase-kebab-case.md
- **Directories**: lowercase
- **Titles**: Title Case

### Frontmatter Schema

\`\`\`yaml
---
title: "Page Title"
type: concept|entity|source|comparison|decision|troubleshooting
sources: []  # Solo per raw sources
confidence: high|medium|low
created: YYYY-MM-DD
updated: YYYY-MM-DD
tags: [tag1, tag2]
related:
  - ../concepts/related.md
---
\`\`\`

### Link Rules

- **Interno modulo**: `[[concepts/page]]` o `[link](./concepts/page.md)`
- **Modulo altro**: `[[../../OtherModule/docs/wiki/concepts/page]]`
- **Project wiki**: `[Global rule](../../docs/wiki/rules/rule.md)`

## Workflow con On-Demand Pattern

\`\`\`mermaid
graph TD
    A[Task Received] --> B{Has trigger?}
    B -->|Yes| C[Read trigger_map]
    C --> D[Load specific file]
    B -->|No| E[qmd search]
    E --> D
    D --> F[Apply knowledge]
    F --> G[Update wiki/log]
\`\`\`

## Riferimenti Globali

- [Project Wiki Root](../../docs/wiki/)
- [Global Rules](wiki/rules)
- [Global Skills](wiki/skills)
- [Global Commands](wiki/commands)
- [Global Memories](wiki/memories)
- [Global Rules — wiki globale](../../../../bashscripts/ai/wiki/rules/)
- [Global Skills — wiki globale](../../../../bashscripts/ai/wiki/skills/)
- [Global Commands — wiki globale](../../../../bashscripts/ai/wiki/commands/)
- [Global Memories — wiki globale](../../../../bashscripts/ai/wiki/memories/)

## Setup Iniziale (per nuovi moduli)

\`\`\`bash
# 1. Crea struttura wiki
mkdir -p docs/wiki/{rules,skills,commands,memories,concepts,entities,decisions,troubleshooting}

# 2. Crea INDEX files (già creati)
cp docs/wiki/rules/index.md docs/wiki/rules/
# ... etc

# 3. Aggiungi a QMD collection (opzionale, già incluso global)
# Il .qmd/index.yml include automaticamente docs/**/wiki/

# 4. Committa
git add docs/
git commit -m "docs: add wiki structure for Geo"
\`\`\`

---
*Pattern: On-Demand | Source: docs/wiki/*


---

## Fonte: `docs/structure.md`

---
title: "structure"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "structure"
issues: []
discussions: []
---

# Modulo Geo


## Informazioni generali

- **Namespace principale**: Modules\\Geo
Modules\\Geo\\Database\\Factories
Modules\\Geo\\Database\\Seeders
- **Pacchetto Composer**: laraxot/module_geo_fila5
Marco Sottana
- **Dipendenze**: cheesegrits/filament-google-maps ^3.0 dotswan/filament-map-picker ^1.2 webbingbrasil/filament-maps ^3.0@beta repositories type path url ../Xot type path url ../Tenant type path url ../UI scripts post-autoload-dump_comment
- **Totale file PHP**: 197
- **Totale classi/interfacce**: 129

## Struttura delle directory

```

.git
.git/branches
.git/hooks
.git/info
.git/logs
.git/logs/refs
.git/logs/refs/heads
.git/logs/refs/remotes
.git/logs/refs/remotes/aurmich
.git/objects
.git/objects/00
.git/objects/01
.git/objects/02
.git/objects/03
.git/objects/04
.git/objects/05
.git/objects/06
.git/objects/07
.git/objects/08
.git/objects/09
.git/objects/0a
.git/objects/0b
.git/objects/0c
.git/objects/0d
.git/objects/0e
.git/objects/0f
.git/objects/10
.git/objects/11
.git/objects/12
.git/objects/13
.git/objects/14
.git/objects/15
.git/objects/16
.git/objects/17
.git/objects/18
.git/objects/19
.git/objects/1a
.git/objects/1b
.git/objects/1d
.git/objects/1e
.git/objects/1f
.git/objects/20
.git/objects/21
.git/objects/22
.git/objects/23
.git/objects/24
.git/objects/25
.git/objects/26
.git/objects/27
.git/objects/28
.git/objects/29
.git/objects/2a
.git/objects/2b
.git/objects/2c
.git/objects/2d
.git/objects/2e
.git/objects/2f
.git/objects/30
.git/objects/31
.git/objects/32
.git/objects/33
.git/objects/34
.git/objects/35
.git/objects/36
.git/objects/37
.git/objects/38
.git/objects/39
.git/objects/3a
.git/objects/3b
.git/objects/3c
.git/objects/3d
.git/objects/3f
.git/objects/40
.git/objects/41
.git/objects/42
.git/objects/43
.git/objects/44
.git/objects/45
.git/objects/46
.git/objects/47
.git/objects/48
.git/objects/49
.git/objects/4a
.git/objects/4b
.git/objects/4c
.git/objects/4e
.git/objects/4f
.git/objects/50
.git/objects/51
.git/objects/52
.git/objects/53
.git/objects/54
.git/objects/55
.git/objects/56
.git/objects/57
.git/objects/58
.git/objects/59
.git/objects/5a
.git/objects/5b
.git/objects/5c
.git/objects/5d
.git/objects/5e
.git/objects/5f
.git/objects/60
.git/objects/61
.git/objects/62
.git/objects/63
.git/objects/64
.git/objects/65
.git/objects/66
.git/objects/67
.git/objects/69
.git/objects/6a
.git/objects/6b
.git/objects/6d
.git/objects/6e
.git/objects/6f
.git/objects/70
.git/objects/71
.git/objects/72
.git/objects/74
.git/objects/75
.git/objects/76
.git/objects/77
.git/objects/78
.git/objects/79
.git/objects/7a
.git/objects/7b
.git/objects/7c
.git/objects/7d
.git/objects/7f
.git/objects/80
.git/objects/81
.git/objects/82
.git/objects/83
.git/objects/84
.git/objects/85
.git/objects/86
.git/objects/87
.git/objects/88
.git/objects/89
.git/objects/8a
.git/objects/8b
.git/objects/8c
.git/objects/8d
.git/objects/8e
.git/objects/8f
.git/objects/90
.git/objects/91
.git/objects/92
.git/objects/93
.git/objects/94
.git/objects/95
.git/objects/96
.git/objects/97
.git/objects/98
.git/objects/99
.git/objects/9a
.git/objects/9b
.git/objects/9c
.git/objects/9d
.git/objects/9e
.git/objects/9f
.git/objects/a0
.git/objects/a1
.git/objects/a2
.git/objects/a3
.git/objects/a4
.git/objects/a5
.git/objects/a6
.git/objects/a7
.git/objects/a8
.git/objects/a9
.git/objects/aa
.git/objects/ab
.git/objects/ac
.git/objects/ad
.git/objects/af
.git/objects/b0
.git/objects/b1
.git/objects/b2
.git/objects/b3
.git/objects/b4
.git/objects/b5
.git/objects/b6
.git/objects/b7
.git/objects/b8
.git/objects/b9
.git/objects/ba
.git/objects/bb
.git/objects/bc
.git/objects/bd
.git/objects/be
.git/objects/bf
.git/objects/c0
.git/objects/c1
.git/objects/c2
.git/objects/c3
.git/objects/c4
.git/objects/c5
.git/objects/c6
.git/objects/c7
.git/objects/c8
.git/objects/c9
.git/objects/ca
.git/objects/cb
.git/objects/cc
.git/objects/cd
.git/objects/ce
.git/objects/d0
.git/objects/d1
.git/objects/d2
.git/objects/d3
.git/objects/d4
.git/objects/d5
.git/objects/d6
.git/objects/d7
.git/objects/d8
.git/objects/d9
.git/objects/da
.git/objects/db
.git/objects/dc
.git/objects/dd
.git/objects/de
.git/objects/df
.git/objects/e0
.git/objects/e1
.git/objects/e2
.git/objects/e3
.git/objects/e4
.git/objects/e5
.git/objects/e6
.git/objects/e7
.git/objects/e8
.git/objects/e9
.git/objects/ea
.git/objects/eb
.git/objects/ec
.git/objects/ed
.git/objects/ee
.git/objects/ef
.git/objects/f0
.git/objects/f1
.git/objects/f2
.git/objects/f3
.git/objects/f4
.git/objects/f5
.git/objects/f6
.git/objects/f7
.git/objects/f8
.git/objects/f9
.git/objects/fa
.git/objects/fb
.git/objects/fc
.git/objects/fd
.git/objects/fe
.git/objects/ff
.git/objects/info
.git/objects/pack
.git/refs
.git/refs/heads
.git/refs/remotes
.git/refs/remotes/aurmich
.git/refs/tags
.github
.github/ISSUE_TEMPLATE
.github/workflows
.vscode
_docs
_dump
_menuxml
_menuxml/Admin
app
app/Actions
app/Actions/Bing
app/Actions/BingMaps
app/Actions/Elevation
app/Actions/GoogleMaps
app/Actions/Here
app/Actions/IPGeolocation
app/Actions/LocationIQ
app/Actions/Mapbox
app/Actions/Nominatim
app/Actions/OpenCage
app/Actions/OpenStreetMap
app/Actions/Photon
app/Actions/TimeZone
app/Actions/Weather
app/Bus
app/Console
app/Console/Commands
app/Contracts
app/Datas
app/Datas/GoogleMaps
app/Datas/HereMap
app/Datas/Map
app/Datas/Photon
app/Exceptions
app/Exceptions/GoogleMaps
app/Filament
app/Filament/Blocks
app/Filament/Columns
app/Filament/Fields
app/Filament/Pages
app/Filament/Resources
app/Filament/Resources/LocationResource
app/Filament/Resources/LocationResource/Pages
app/Filament/Resources/Pages
app/Filament/Widgets
app/Http
app/Http/Controllers
app/Http/Livewire
app/Http/Middleware
app/Http/Requests
app/Models
app/Models/Policies
app/Models/Traits
app/Providers
app/Providers/Filament
app/Repositories
app/Rules
app/Services
app/Traits
app/Transformers
app/View
app/View/Components
app/View/Components/Card
app/View/Components/Dashboard
bashscripts
config
database
database/factories
database/migrations
database/seeders
docs
docs/phpstan
lang
lang/en
lang/it
resources
resources/assets
resources/assets/js
resources/assets/sass
resources/css
resources/css/images
resources/icons
resources/img
resources/js
resources/js/components
resources/js/components/map
resources/markdown
resources/sass
resources/svg
resources/svg/navigation
resources/views
resources/views/admin
resources/views/admin/dashboard
resources/views/admin/home
resources/views/admin/home/acts
resources/views/components
resources/views/components/blocks
resources/views/components/blocks/article_list
resources/views/components/blocks/map
resources/views/components/card
resources/views/contribute
resources/views/contribute/css
resources/views/contribute/img
resources/views/contribute/js
resources/views/contribute/locales
resources/views/contribute/locales/de
resources/views/data
resources/views/data/undefined
resources/views/filament
resources/views/filament/pages
resources/views/filament/widgets
resources/views/fonts
resources/views/home
resources/views/layouts
resources/views/layouts/partials
resources/views/livewire
resources/views/maps
resources/views/maps/farmshops
resources/views/maps/farmshops/contribute
resources/views/maps/farmshops/contribute/css
resources/views/maps/farmshops/contribute/img
resources/views/maps/farmshops/contribute/js
resources/views/maps/farmshops/contribute/locales
resources/views/maps/farmshops/contribute/locales/de
resources/views/maps/farmshops/css
resources/views/maps/farmshops/css/images
resources/views/maps/farmshops/dist
resources/views/maps/farmshops/dist/css
resources/views/maps/farmshops/dist/js
resources/views/maps/farmshops/icons
resources/views/maps/farmshops/img
resources/views/maps/farmshops/js
resources/views/maps/farmshops/resources
resources/views/maps/farmshops/resources/css
resources/views/maps/farmshops/resources/js
resources/views/maps/farmshops/resources/sass
resources/views/maps/farmshops/webfonts
resources/views/webfonts
routes
tests
tests/Feature
tests/Unit
```

## Namespace e autoload

```json
    "autoload": {
        "psr-4": {
            "Modules\\Geo\\": "app/",
            "Modules\\Geo\\Database\\Factories\\": "database/factories/",
            "Modules\\Geo\\Database\\Seeders\\": "database/seeders/"
        }
    },
    "require": {
        "cheesegrits/filament-google-maps": "^3.0",
        "dotswan/filament-map-picker": "^1.2",
        "webbingbrasil/filament-maps": "^3.0@beta"
    },
    "repositories": [
        {
            "type": "path",
            "url": "../Xot"
--
        "post-autoload-dump_comment": [
            "@php vendor/bin/testbench package:discover --ansi"
        ],
        "post-update-cmd_comment": [
            "Illuminate\\Foundation\\ComposerScripts::postUpdate"
        ],
        "analyse": "vendor/bin/phpstan analyse",
        "test": "./vendor/bin/pest --no-coverage",
        "test-coverage": "vendor/bin/pest --coverage-html coverage",
        "format": "vendor/bin/php-cs-fixer fix --allow-risky=yes"
    },
    "config": {
        "sort-packages": true,
        "allow-plugins": {
            "phpstan/extension-installer": true,
            "pestphp/pest-plugin": true,
```

## Dipendenze da altri moduli

-       8 Modules\Xot\Filament\Pages\XotBasePage;
-       4 Modules\Xot\Traits\Updater;
-       2 Modules\Xot\Database\Migrations\XotBaseMigration;
-       2 Modules\Xot\Actions\GetViewAction;
-       1 Modules\Xot\View\Components\XotBaseComponent;
-       1 Modules\Xot\Providers\XotBaseServiceProvider;
-       1 Modules\Xot\Providers\XotBaseRouteServiceProvider;
-       1 Modules\Xot\Providers\XotBaseEventServiceProvider;
-       1 Modules\Xot\Providers\Filament\XotBasePanelProvider;
-       1 Modules\Xot\Filament\Widgets\EnvWidget;

## Collegamenti alla documentazione generale

- [Analisi strutturale complessiva](/project_docs/phpstan/modules_structure_analysis.md)
- [Report PHPStan](/project_docs/phpstan/)


---

## Fonte: `docs/wiki/architecture/document-root-security.md`

---
title: "document root security"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "document root security"
issues: []
discussions: []
---

# Architettura Web Root: public_html vs laravel/public

## Panoramica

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
## Razionale Tecnico

### 1. Isolamento del Codice Sorgente (Security Isolation)
Il cuore dell'applicazione, il framework Laravel, i file di configurazione (`.env`), i log e il codice sorgente risiedono in una directory (`laravel/`) che è **fisicamente al di fuori** della portata del server web. 
- **Vantaggio**: Impedisce l'esposizione accidentale di segreti (chiavi API, password DB) in caso di errori di configurazione del server (es. file `.php` serviti come testo piano).

### 2. Riduzione della Superficie di Attacco (Attack Surface Reduction)
Poiché solo gli asset compilati e l'entry point (`index.php`) sono esposti, un attaccante non può tentare di accedere direttamente a file sensibili come `composer.json`, `package.json` o file di configurazione dei moduli.
- **Vantaggio**: Protezione contro attacchi di tipo *Direct File Inclusion* (DFI) o *Path Traversal* puntati ai file di sistema del framework.

### 3. Allineamento con gli Standard di Produzione (Production Parity)
Molti ambienti di hosting professionale, server Linux gestiti tramite cPanel/Plesk e architetture enterprise utilizzano directory come `public_html`, `www` o `web` come root. 
- **Vantaggio**: Il passaggio dall'ambiente di sviluppo alla produzione è trasparente e non richiede modifiche strutturali ai percorsi degli asset o alla configurazione del server.

### 4. Gestione Centralizzata degli Asset
Gli asset di vari moduli e temi vengono copiati atomicamente in `public_html/assets/`. Questo permette di gestire le versioni e il caching in modo indipendente dal codice PHP, facilitando l'uso di CDN o proxy per le performance.

---

## Regole per gli Agenti AI

1. **Mai** puntare a `laravel/public` per il caricamento di immagini, JS o CSS.
2. **Sempre** utilizzare percorsi relativi o assoluti che puntino a `public_html`.
3. In caso di build Vite/Mix, assicurarsi che l'output (`outDir`) sia configurato correttamente per popolare le sottodirectory di `public_html`.
4. La costante `LARAVEL_DIR` definita in `public_html/index.php` deve essere l'unico punto di contatto tra il mondo pubblico e il cuore dell'app.

---

*Ultimo aggiornamento: Aprile 2026*


---

## Fonte: `docs/wiki/conventions/README.md`

---
title: "README"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "README"
issues: []
discussions: []
module: theme
topic: README
canonical: ../../../../../Themes/docs/shared-components/README-Modules.md
---

See canonical documentation: ../../../../../Themes/docs/shared-components/README-Modules.md


---

## Fonte: `docs/wiki/coordinate-picker-filament5-save-pattern.md`

---
title: "coordinate picker filament5 save pattern"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "coordinate picker filament5 save pattern"
issues: []
discussions: []
---

# CoordinatePicker Multi-Column Save Pattern (Filament 5)

## Problem

When using `CoordinatePicker` component in back-office forms (e.g. `/fixcity/admin/tickets`), the location data is stored across two separate database columns (`latitude` / `longitude`) instead of a single `location` JSON column. This creates a data persistence problem:

- Filament's `$this->fill(['location' => [...])` receives an array `{latitude, longitude, address}`
- If the model has no `location` column, the data is silently lost
- No model mutator exists to split the array into separate columns
- The `HasCoordinatePicker` trait handles state hydration but provides no save-side transformation

## Solution: Eloquent Mutator

Create an Eloquent mutator named `location()` in your model. This mutator intercepts the array sent by Filament and maps it to the correct database columns.

### Implementation

```php
use Illuminate\Database\Eloquent\Casts\Attribute;

// In your model (e.g. Tickets.php)
protected function location(): Attribute
{
    return Attribute::set(function (mixed $value): array {
        if (! is_array($value)) {
            return [];
        }

        return [
            'latitude'  => isset($value['latitude'])  ? (string) $value['latitude']  : null,
            'longitude' => isset($value['longitude']) ? (string) $value['longitude'] : null,
        ];
    });
}
```

### Key Points

- **Mutator name**: Must be exactly `location()` (matches the `$fillable` / field name used in Forms)
- **Return type**: Returns an **array** with keys `latitude` and `longitude`
- **Casts configuration**: **Remove** `'location' => 'array'` from `$casts` — the mutator handles this, a redundant cast can cause confusion
- **Works for both create and update**: The mutator is invoked on every `fill()` / `save()`

## Why This Works

1. Filament calls `$model->fill(['location' => $state])` where `$state` is `{latitude, longitude, address}`
2. The `location()` mutator intercepts this value
3. The mutator returns an array with only `latitude` and `longitude` (as strings)
4. Eloquent persists these values to the respective `latitude` / `longitude` columns

## Files Involved

- `Ticket.php` (already has the mutator from story 8-64)
- `CoordinatePicker.php` (uses `HasCoordinatePicker` trait)
- `HasCoordinatePicker.php` (trait with `afterStateHydrated` and state management; no save-side logic needed)

## Related

- [CoordinatePicker Multi-Column Save Rule](bashscripts/ai/.claude/rules/coordinatepicker-multi-column-save.md)
- [Story 8-64: Implementation artifacts](_bmad-output/implementation-artifacts/8-64-coordinatepicker-filament5-custom-field-save-fix-and-docs.md)
- [Wiki: concepts/coordinate-picker-filament5-save-pattern.md]( (indexed))
