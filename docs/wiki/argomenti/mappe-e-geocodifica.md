---
title: "Geo · Mappe, indirizzi e geocodifica"
type: reference
status: active
created: 2026-12-24
updated: 2026-12-24
tags: [wiki, geo, mappe-e-geocodifica]
qmd: "Geo Mappe, indirizzi e geocodifica"
---

# Geo · Mappe, indirizzi e geocodifica

Note del modulo su questo argomento. Ogni sezione vale alla data scritta nei metadati della sua fonte: prima di applicarla va confrontata con il codice, le decisioni in `docs/adr/` e i contratti.

- [Correzioni Traduzioni Address - Gennaio 2025](#address-translation-fixes-1-e6f086cd6b) · `address-translation-fixes-1.md`
- [Product Roadmap Template](#product-roadmap-template-be253737e0) · `templates/product-roadmap-template.md`
- [Module/Theme Name - Roadmap](#roadmap-dbee945822) · `templates/roadmap.md`
- [ADR: Geocoding driver configurabile + pulizia duplicati orfani](#geo-geocoding-driver-consolidation-2d5ce3a0f9) · `wiki/decisions/geo-geocoding-driver-consolidation.md`

<a id="address-translation-fixes-1-e6f086cd6b"></a>

## Correzioni Traduzioni Address - Gennaio 2025

Fonte `address-translation-fixes-1.md`

#### Problema Identificato

Il file `laravel/Modules/Geo/lang/it/address.php` conteneva problemi critici:

##### 1. **Helper Text Uguale alla Chiave**
```php
'region' => [
    'label' => 'region',
    'placeholder' => 'region',
    'helper_text' => 'region', // ❌ ERRORE: uguale alla chiave
],
'province' => [
    'label' => 'province',
    'placeholder' => 'province',
    'helper_text' => 'province', // ❌ ERRORE: uguale alla chiave
],
```

##### 2. **Label Uguale alla Chiave - NUOVO PROBLEMA**
```php
'cap' => [
    'label' => 'cap', // ❌ ERRORE: uguale alla chiave
    'placeholder' => 'cap', // ❌ ERRORE: uguale alla chiave
    'description' => 'cap', // ❌ ERRORE: uguale alla chiave
],
'region' => [
    'label' => 'region', // ❌ ERRORE: uguale alla chiave
    'placeholder' => 'region', // ❌ ERRORE: uguale alla chiave
    'description' => 'region', // ❌ ERRORE: uguale alla chiave
],
'province' => [
    'label' => 'province', // ❌ ERRORE: uguale alla chiave
    'placeholder' => 'province', // ❌ ERRORE: uguale alla chiave
    'description' => 'province', // ❌ ERRORE: uguale alla chiave
],
```

##### 3. **Valori Non Tradotti**
- `'label' => 'region'` invece di `'label' => 'Regione'`
- `'placeholder' => 'region'` invece di `'placeholder' => 'Inserisci la regione'`
- `'label' => 'cap'` invece di `'label' => 'CAP'`

##### 4. **Sintassi Obsoleta**
- Uso di `array()` invece di `[]`
- Mancanza di `declare(strict_types=1)`

##### 5. **Sintassi Obsoleta Array() - Gennaio 2025**
- **Problema**: Uso di `array()` invece di sintassi breve `[]`
- **Motivazione**: La sintassi `array()` è obsoleta e meno leggibile
- **Standard**: Utilizzare sempre sintassi breve `[]` per coerenza
- **Beneficio**: Codice più moderno e mantenibile

#### Motivazioni delle Correzioni

##### 1. **Evitare Duplicazione**
- **Problema**: Mostrare lo stesso testo due volte nell'interfaccia
- **Soluzione**: Impostare `helper_text = ''` quando uguale alla chiave
- **Beneficio**: Interfacce pulite e professionali

##### 2. **Localizzazione Completa**
- **Problema**: Valori non tradotti nelle interfacce
- **Soluzione**: Tradurre sempre i valori in italiano appropriato
- **Beneficio**: Interfacce completamente localizzate

##### 3. **Coerenza UX**
- **Regola**: Mantenere standard di design moderni
- **Motivazione**: Evitare confusione nell'utente
- **Coerenza**: Struttura uniforme in tutte le traduzioni

##### 4. **Standard PHP Moderni**
- **Problema**: Sintassi obsoleta `array()`
- **Soluzione**: Utilizzare sintassi breve `[]`
- **Beneficio**: Codice più leggibile e mantenibile

#### Soluzioni Applicate

##### 1. **Correzione Label Uguale alla Chiave**
```php
// PRIMA (Errato)
'cap' => [
    'label' => 'cap', // Uguale alla chiave
    'placeholder' => 'cap', // Uguale alla chiave
    'description' => 'cap', // Uguale alla chiave
],

// DOPO (Corretto)
'cap' => [
    'label' => 'CAP',
    'placeholder' => 'Inserisci il CAP',
    'help' => 'Codice di avviamento postale',
    'description' => 'Codice di avviamento postale',
    'helper_text' => '',
],
```

##### 2. **Correzione Helper Text**
```php
// PRIMA (Errato)
'region' => [
    'label' => 'region',
    'placeholder' => 'region',
    'helper_text' => 'region', // Uguale alla chiave
],

// DOPO (Corretto)
'region' => [
    'label' => 'Regione',
    'placeholder' => 'Inserisci la regione',
    'help' => 'Regione amministrativa',
    'description' => 'Regione di appartenenza',
    'helper_text' => '', // Vuoto perché diverso da 'region'
],
```

##### 3. **Traduzioni Appropriate**
- `'region'` → `'Regione'`
- `'province'` → `'Provincia'`
- `'cap'` → `'CAP'`

---

title: "address translation fixes 1"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "address translation fixes 1"
issues: []
discussions: []
### CORREZIONI CRITICHE - 6 Agosto 2025

#### Errori Gravissimi Identificati e Corretti

##### 1. Label in Inglese nel File Italiano
PROBLEMA CRITICO: Nel file `it/address.php` erano presenti etichette in inglese invece che in italiano.

##### 2. Sintassi Array() Obsoleta
PROBLEMA: Presenza di sintassi `array()` invece di `[]`.

#### Correzioni Applicate

##### 1. Traduzioni Corrette
- `'cap'` → `'CAP'` con placeholder e help appropriati
- `'region'` → `'Regione'` con traduzioni complete
- `'province'` → `'Provincia'` con traduzioni complete

##### 2. Struttura Standardizzata
- Sintassi convertita da `array()` a `[]`
- Ordine standardizzato delle proprietà
- Aggiunti `help` mancanti
- Struttura uniforme per tutti i campi

#### Regole Applicate

1. MAI etichette in inglese nei file di traduzione italiana
2. SEMPRE sintassi array breve `[]`
3. SEMPRE struttura espansa completa
4. SEMPRE `helper_text` vuoto quando uguale alla chiave
5. SEMPRE aggiungere `help` descrittivo

**Data correzione**: 6 Agosto 2025
**Status**: RISOLTO
- `'aaa'` → Rimossi (campi di test)

##### 4. **Sintassi Moderna**
- Convertito da `array()` a `[]`
- Aggiunto `declare(strict_types=1)`

##### 5. **Correzione Sintassi Obsoleta Array() - Gennaio 2025**
```php
// PRIMA (Obsoleto)
return array (
  'singular' => 'Indirizzo',
  'fields' => array (
    'administrative_area_level_1' => array (
      'label' => 'Regione',
    ),
  ),
);

// DOPO (Moderno)
<?php
declare(strict_types=1);

return [
  'singular' => 'Indirizzo',
  'fields' => [
    'administrative_area_level_1' => [
      'label' => 'Regione',
    ],
  ],
];
```

**Benefici della correzione**:
- ✅ **Leggibilità**: Sintassi più pulita e moderna
- ✅ **Coerenza**: Uniformità con il resto del progetto
- ✅ **Manutenibilità**: Codice più facile da mantenere
- ✅ **Standard**: Rispetto degli standard PHP moderni

#### Regola Critica Applicata

**MAI togliere contenuto dalle traduzioni, solo aggiungere o migliorare**

- ✅ **Aggiunto**: Traduzioni appropriate per tutti i campi
- ✅ **Migliorato**: Helper text e descrizioni
- ✅ **Mantenuto**: Tutti i campi esistenti
- ✅ **Corretto**: Sintassi e struttura

#### Applicazione Multilingua

Le stesse correzioni sono state applicate a:
- `laravel/Modules/Geo/lang/it/address.php` - Italiano
- `laravel/Modules/Geo/lang/en/address.php` - Inglese
- `laravel/Modules/Geo/lang/de/address.php` - Tedesco

#### Collegamenti

- [README Modulo Geo](../../README.md) - Documentazione principale
- [Translation Standards](../../../../Lang/docs/wiki/reference/raccolta-funzionalita-parte-c.md#translation-helper-text-standards-b5aa1eeda1) - Standard traduzioni
- [Address Implementation](../reference/raccolta-funzionalita.md#address-implementation-6500a25a36) - Implementazione indirizzi

---

**Ultimo aggiornamento**: 27 Gennaio 2025


<a id="product-roadmap-template-be253737e0"></a>

## Product Roadmap Template

Fonte `templates/product-roadmap-template.md`

> **Template Standardizzato** - Basato su [Notion Product Roadmap Templates](https://www.notion.com/templates/category/product-roadmap)
> 
> **Tipo:** {MODULE|THEME}
> **Nome:** {Name}
> **Data Creazione:** {YYYY-MM-DD}
> **Ultimo Aggiornamento:** {YYYY-MM-DD}
> **Stato:** {Draft|In Review|Active|Archived}
> **Owner:** {Team/Person}

---

title: "product roadmap template"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "product roadmap template"
issues: []
discussions: []
#### Panoramica

Questo roadmap traduce il PRD in sequenza di rilascio per **{Module/Theme Name}**, che nel progetto copre: {brief description of scope and purpose}.

#### Stato Attuale

| Metrica | Valore | Target | Gap |
|---------|--------|--------|-----|
| Implementazione | {XX}% | 100% | {YY}% |
| Documentazione | {XX}% | 100% | {YY}% |
| Test Coverage | {XX}% | {ZZ}% | {AA}% |
| Quality Gates | {XX}% | 100% | {YY}% |

---

#### Orizzonte Temporale

##### Orizzonte 0-30 giorni (Immediate)

**Focus:** {Primary focus area}

- [ ] {Priority task 1} - {Expected outcome}
- [ ] {Priority task 2} - {Expected outcome}
- [ ] {Priority task 3} - {Expected outcome}
- [ ] {Priority task 4} - {Expected outcome}
- [ ] {Priority task 5} - {Expected outcome}

**Success Criteria:**
- {Measurable outcome 1}
- {Measurable outcome 2}
- {Measurable outcome 3}

##### Orizzonte 30-90 giorni (Short-term)

**Focus:** {Primary focus area}

- [ ] {Medium-term task 1} - {Expected outcome}
- [ ] {Medium-term task 2} - {Expected outcome}
- [ ] {Medium-term task 3} - {Expected outcome}
- [ ] {Medium-term task 4} - {Expected outcome}
- [ ] {Medium-term task 5} - {Expected outcome}

**Success Criteria:**
- {Measurable outcome 1}
- {Measurable outcome 2}
- {Measurable outcome 3}

##### Orizzonte 90-180 giorni (Long-term)

**Focus:** {Primary focus area}

- [ ] {Long-term task 1} - {Expected outcome}
- [ ] {Long-term task 2} - {Expected outcome}
- [ ] {Long-term task 3} - {Expected outcome}
- [ ] {Long-term task 4} - {Expected outcome}
- [ ] {Long-term task 5} - {Expected outcome}

**Success Criteria:**
- {Measurable outcome 1}
- {Measurable outcome 2}
- {Measurable outcome 3}

---

#### Milestone

##### M1 - {Milestone Name}

**Target Date:** {YYYY-MM-DD}
**Status:** {Not Started|In Progress|Completed|Blocked}

**Focus:** {Primary focus area}

**Deliverables:**
- {Deliverable 1}
- {Deliverable 2}
- {Deliverable 3}

**Completion Criteria:**
- {Criterion 1}
- {Criterion 2}
- {Criterion 3}

**Target Completion:** {XX}%

##### M2 - {Milestone Name}

**Target Date:** {YYYY-MM-DD}
**Status:** {Not Started|In Progress|Completed|Blocked}

**Focus:** {Primary focus area}

**Deliverables:**
- {Deliverable 1}
- {Deliverable 2}
- {Deliverable 3}

**Completion Criteria:**
- {Criterion 1}
- {Criterion 2}
- {Criterion 3}

**Target Completion:** {XX}%

##### M3 - {Milestone Name}

**Target Date:** {YYYY-MM-DD}
**Status:** {Not Started|In Progress|Completed|Blocked}

**Focus:** {Primary focus area}

**Deliverables:**
- {Deliverable 1}
- {Deliverable 2}
- {Deliverable 3}

**Completion Criteria:**
- {Criterion 1}
- {Criterion 2}
- {Criterion 3}

**Target Completion:** {XX}%

---

#### Dipendenze

##### Documenti Correlati

| Documento | Link | Stato |
|-----------|------|-------|
| PRD | {Link} | {Status} |
| Product Strategy | {Link} | {Status} |
| User Research | {Link} | {Status} |
| Sprint Planning | {Link} | {Status} |
| Product Launch Plan | {Link} | {Status} |

##### Dipendenze Esterne

| Dipendenza | Tipo | Impatto | Mitigazione |
|------------|------|---------|-------------|
| {Dependency 1} | {Internal/External} | {High/Medium/Low} | {Mitigation strategy} |
| {Dependency 2} | {Internal/External} | {High/Medium/Low} | {Mitigation strategy} |
| {Dependency 3} | {Internal/External} | {High/Medium/Low} | {Mitigation strategy} |

---

#### Rischi e Blocchi

| Rischio | Probabilità | Impatto | Mitigazione | Owner |
|---------|-------------|---------|-------------|-------|
| {Risk 1} | {High/Medium/Low} | {High/Medium/Low} | {Mitigation} | {Owner} |
| {Risk 2} | {High/Medium/Low} | {High/Medium/Low} | {Mitigation} | {Owner} |
| {Risk 3} | {High/Medium/Low} | {High/Medium/Low} | {Mitigation} | {Owner} |

---

#### Metriche di Progresso

##### Development Metrics

| Metrica | Baseline | Current | Target | Trend |
|---------|----------|---------|--------|-------|
| Features Completed | {X} | {Y} | {Z} | {📈/📉/➡️} |
| Bug Count | {X} | {Y} | {Z} | {📈/📉/➡️} |
| Test Coverage | {X}% | {Y}% | {Z}% | {📈/📉/➡️} |
| Documentation % | {X}% | {Y}% | {Z}% | {📈/📉/➡️} |

##### Quality Metrics

| Metrica | Baseline | Current | Target | Trend |
|---------|----------|---------|--------|-------|
| PHPStan Level | {X} | {Y} | {Z} | {📈/📉/➡️} |
| Code Coverage | {X}% | {Y}% | {Z}% | {📈/📉/➡️} |
| Performance Score | {X} | {Y} | {Z} | {📈/📉/➡️} |
| Accessibility Score | {X} | {Y} | {Z} | {📈/📉/➡️} |

---

#### Revision History

| Version | Date | Author | Changes | Review Status |
|---------|------|--------|---------|---------------|
| 1.0 | {YYYY-MM-DD} | {Name} | Initial roadmap | {Draft/Reviewed/Approved} |
| {1.1} | {YYYY-MM-DD} | {Name} | {Changes} | {Status} |

---

#### Approvazioni

| Ruolo | Nome | Data | Firma |
|-------|------|------|-------|
| Product Owner | {Name} | {Date} | |
| Tech Lead | {Name} | {Date} | |
| Stakeholder | {Name} | {Date} | |

---

#### Note

{Additional notes, context, or references}

---

*Template basato su Notion Product Roadmap Templates - 204+ templates available*
*Ultimo aggiornamento: {YYYY-MM-DD}*


<a id="roadmap-dbee945822"></a>

## [Module/Theme Name] - Roadmap

Fonte `templates/roadmap.md`

**Status PHPStan**: ✅ 0 errori (Level 10)

#### 🎯 CURRENT STATUS
- [x] PHPStan Level 10 Compliance
- [x] Filment 4/5 Integration
- [ ] [Feature A] - In Progress

#### 🧭 NEXT STEPS
##### Immediate (Short Term)
- [ ] [Task 1]
- [ ] [Task 2]

##### Future (Medium/Long Term)
- [ ] [Task 3]
- [ ] [Task 4]

#### 📊 KPIs
- PHPStan Level: 10
- Code Coverage: [X]%
- Performance: [< value] ms overhead


<a id="geo-geocoding-driver-consolidation-2d5ce3a0f9"></a>

## ADR: Geocoding driver configurabile + pulizia duplicati orfani

Fonte `wiki/decisions/geo-geocoding-driver-consolidation.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: Geocoding — driver configurabile + pulizia duplicati orfani
type: decision
tags: [geo, geocoding, ponytail, config, actions]
created: 2026-06-30
updated: 2026-06-30
qmd: false
issues: https://github.com/laraxot/base_predict_fila5/issues/221
discussions: https://github.com/laraxot/base_predict_fila5/discussions/222
~~~

</details>

#### Status

Accepted (2026-06-30)

#### Contesto

L'audit ponytail (`docs/qualita/audit/ponytail-audit.md`, finding G1/G2 in
`Modules/Geo/docs/ponytail-audit-over-engineering.md`) segnala che
`app/Actions/` contiene ~44 action di geocoding multi-provider, dove
l'orchestratore (`GetAddressDataFromFullAddressAction`) prova in sequenza 7
provider hardcoded (Google, Photon, Nominatim, BingMaps, Here, Mapbox,
OpenCage) tramite un array scritto nel codice.

Verifica caller (regola d'oro, `rg` su tutto il repo, non solo su
`Modules/Geo/`): **nessuna** delle ~44 action in `app/Actions/` è invocata da
altri moduli, Blade, Livewire o Filament al di fuori del modulo Geo stesso.
Gli unici chiamanti sono: la catena interna
`GetAddressDataFromFullAddressAction` → 7 provider, qualche action-su-action
interna (es. `CalculateDistanceAction` → `GoogleMaps\CalculateDistanceMatrixAction`),
e i rispettivi test Pest one-to-one. Le mappe in produzione (Theme Two,
Sixteen) usano embed Google Maps lato JS/Blade, non queste action PHP.

Nessuna chiave API risulta configurata in `.env`/`.env.example` del repo per
nessun provider (`google_maps`, `bing_maps`, `mapbox`); questo non esclude
chiavi impostate solo sul server di produzione, quindi non si è assunto che
nessun provider sia "vivo".

#### Decisione

1. **Driver configurabile**: aggiunta `geo.driver` (env `GEO_DRIVER`, default
   `google_maps` — stesso ordine preesistente, nessun cambio di
   comportamento runtime) in `Modules/Geo/config/config.php`.
2. **Un solo dispatcher**: `GetAddressDataFromFullAddressAction::execute()`
   antepone il provider preferito (`config('geo.driver')`) alla catena di
   fallback, invece di provarli sempre nello stesso ordine fisso. La mappa
   `provider-key => Action::class` resta letterale dentro l'Action (non in
   config) per un vincolo di type-safety: Larastan tipizza
   `app($class)->execute()` come istanza concreta solo se `$class` è un
   `class-string<T>` letterale risolto nello stesso method-scope del
   try/catch che lo consuma — passarlo attraverso `config()` o un metodo
   separato lo fa collassare a `mixed` (verificato con repro isolati, vedi
   commento nel codice). `geo.driver` resta comunque l'unico punto di
   configurazione per scegliere il provider preferito, da env.
   Nessun'altra action provider è stata toccata: ognuna implementa
   un'integrazione API esterna realmente diversa (firme, parsing risposta,
   campi disponibili differiscono per provider), quindi forzare un'unica
   classe "driver" generica per tutti i 44 file avrebbe richiesto riscrivere
   tutte le integrazioni — fuori scope per un task "senza rompere nulla" e
   YAGNI finché nessuna in produzione le usa comunque.
3. **Duplicati orfani rinominati `.bak`** (mai cancellati), perché senza
   alcun chiamante in tutto il repo (verificato con `rg`) ed effettivamente
   ridondanti rispetto a un'altra classe già attiva:
   - `app/Actions/FilterCoordinatesInRadius.php` → `.bak`: duplicato non
     suffissato (manca `Action`) di `FilterCoordinatesInRadiusAction`, con
     **bug di logica invertita** (`>= $raggio` invece di `<= $raggio`, tiene
     le coordinate FUORI dal raggio) e codice morto commentato in coda. La
     classe realmente usata da `app/Rules/FilterCoordinatesInRadius.php` è
     già `FilterCoordinatesInRadiusAction`, non questa.
   - `app/Actions/ClusterLocationsAction.wip` e
     `app/Actions/clusterlocationsaction.wip` → `.bak`: due copie identiche
     fra loro, estensione `.wip` quindi mai caricate da Composer/PSR-4,
     versione superata di `ClusterLocationsAction.php` (DTO/import diversi,
     già sostituiti).
4. **Non toccato, segnalato per decisione prodotto**: `Bing\GetAddressFromBingMapsAction`
   (reverse geocode, coordinate → indirizzo) vs
   `BingMaps\GetAddressFromBingMapsAction` (forward geocode, indirizzo →
   coordinate, usata dal dispatcher). Stesso nome di classe, namespace
   diversi, **comportamento diverso** (non sono duplicati funzionali).
   `Bing\...` non ha chiamanti fuori dal proprio test. L'audit G2 suggeriva
   di "tenere `BingMaps\`", ma rinominare `Bing\...` in `.bak` rimuoverebbe
   l'unica implementazione di reverse-geocode via Bing — una decisione di
   prodotto, non un refactor sicuro. Lasciato così, documentato qui.

#### Conseguenze

- **Positive**: il provider preferito si cambia da env (`GEO_DRIVER`) senza
  toccare codice; zero rischio di rottura perché l'ordine di default replica
  esattamente quello hardcoded precedente; un solo duplicato buggato e due
  file scratch `.wip` in meno nel modulo.
- **Negative**: le ~40 action provider "vive ma mai chiamate da nessuno"
  restano nel modulo — non sono state toccate perché nessuna era
  funzionalmente ridondante rispetto a un'altra (ogni provider integra
  un'API esterna diversa) e tutte hanno un test Pest dedicato. Una vera
  riduzione del numero di file richiederebbe una decisione di prodotto su
  quali provider servono davvero in produzione (nessuno ha chiavi API
  visibili nel repo).
- **Neutro**: `app/Actions/Bing/GetAddressFromBingMapsAction.php` resta
  un'ambiguità di naming (stesso nome, namespace diverso, comportamento
  diverso da `BingMaps\...`) da risolvere in un task successivo con input di
  prodotto.

#### Partecipanti

- Claude (agente di consolidamento, sessione 2026-06-30)
