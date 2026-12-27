# domain-01

Pagina consolidata lossless (cap docs: max 100 .md e 10 sottocartelle ricorsive): ogni sezione riporta il percorso sorgente originale.


---

## Fonte: `docs/00-index.md`

---
title: "00 Index"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-12-24
qmd: "00 INDEX"
issues: []
discussions: []
---

> **Superseded: vedi [index.md](domain-04.md).** Questo file resta per cronologia e non viene aggiornato.

# Geo Module — Documentation Index

## Architecture

| Documento | Descrizione |
|-----------|-------------|
| [Filament Forms Components](domain-15.md#filament-forms-components-421e593ffe) | **Guida principale** per componenti form: AddressInput, AddressSection, MapInput, ecc. |
| [Module Philosophy](./module-philosophy.md) | Perché Geo possiede la geolocalizzazione e come i moduli la consumano |

## Components

| Componente | Tipo | Path | Descrizione |
|-----------|------|------|-------------|
| **AddressInput** | Filament Field | `app/Filament/Forms/Components/AddressInput.php` | ✅ Campo indirizzo con pulsante geolocalizzazione |
| **AddressSection** | Filament Section | `app/Filament/Forms/Components/AddressSection.php` | Sezione campi indirizzo separati (via, civico, città, CAP) |
| **LatitudeLongitudeInput** | Filament Field | `app/Filament/Forms/Components/LatitudeLongitudeInput.php` | Coppia input testuali lat/lng (schema interno; mappa opzionale futura) |
| **LeafletMarkerMapInput** | Filament Field | `app/Filament/Forms/Components/LeafletMarkerMapInput.php` | Mappa Leaflet OSM, marker trascinabile, sync su due campi sibling lat/lng |
| AddressField | Filament Field | `app/Filament/Forms/Components/AddressField.php` | Legacy (verificare se deprecare) |
| AddressesField | Filament Field | `app/Filament/Forms/Components/AddressesField.php` | Multi-indirizzo (repeater-like) |

## Audit over-engineering

| Documento | Scopo |
|-----------|--------|
| [ponytail-audit-over-engineering.md](domain-29.md#ponytail-audit-over-engineering-3b0962b141) | Findings Ponytail Geo (multi-provider, Bing duplicato) |
| [ADR: driver geocoding configurabile + pulizia duplicati orfani](domain-09.md#geo-geocoding-driver-consolidation-8ec9bdc022) | Consolidamento G1/G2: `geo.driver` config, dispatcher unico, `.bak` su duplicati orfani |
| [Hub repo](../../../../docs/audit/ponytail-audit.md) | Audit repo-wide |

## Actions

- [Da Services a Queueable Actions](./wiki/concepts/no-app-support-queueable-actions.md) — contratto `QueueableAction`, `execute()` e composizione tra use case.
- [Geo no-services architecture](./wiki/concepts/geo-no-services-migration.md) — responsabilità migrate da `app/Services` ad Actions e Adapters.


| Action | Path | Descrizione |
|--------|------|-------------|
| GetCoordinatesAction | `app/Actions/GetCoordinatesAction.php` | Geocoding indirizzo → coordinate |
| GetAddressDataFromFullAddressAction | `app/Actions/GetAddressDataFromFullAddressAction.php` | Dispatcher unico multi-provider, `config('geo.driver')` preferito anteposto alla catena di fallback |
| ReverseGeocodeAction | `app/Actions/Nominatim/ReverseGeocodeAction.php` | Coordinate → indirizzo (Nominatim) |
| SearchPlacesAction | `app/Actions/Nominatim/SearchPlacesAction.php` | Ricerca luoghi (Nominatim) |

> **2026-06-30**: `app/Actions/FilterCoordinatesInRadius.php` (duplicato buggato, mai chiamato) e
> `app/Actions/ClusterLocationsAction.wip` / `clusterlocationsaction.wip` (scratch superati, mai
> autoloadati) rinominati `.bak` — mai cancellati. Dettagli nell'ADR sopra.

## Models

| Documento | Descrizione |
|-----------|-------------|
| [Analisi dominio modelli (sovrapposizioni, raccomandazioni)](domain-03.md) | **Partenza consigliata**: Address vs Location vs Place, Comune vs ComuneJson, IT vs US |

| Modello | Path | Descrizione breve |
|---------|------|-------------------|
| Address | `app/Models/Address.php` | Indirizzo PostalAddress persistito, morph, integrazione comuni IT |
| Location | `app/Models/Location.php` | Punto + campi testo semplificati (legacy/leggero) |
| Place | `app/Models/Place.php` | Snapshot geocoding / Places |
| Comune | `app/Models/Comune.php` | Comuni IT (Sushi + JSON) |

## Enums

| Enum | Path | Descrizione |
|------|------|-------------|
| AddressItemType | `app/Enums/AddressItemType.php` | Tipi di indirizzo (home, work, etc.) |

## Translations

| Lingua | Path | Namespace |
|--------|------|-----------|
| Italiano | `lang/it/address.php` | `geo::address.*` |
| English | `lang/en/address.php` | `geo::address.*` |
| Geolocation | `lang/it/geolocation.php` | `geo::geolocation.*` |

## Widgets

| Widget | Path | Descrizione |
|--------|------|-------------|
| LocationWidget | `app/Filament/Widgets/LocationWidget.php` | Widget mappa per admin panel |
| OSMMapWidget | `app/Filament/Widgets/OSMMapWidget.php` | Widget OpenStreetMap |

## Frontend & UI

| Documento | Descrizione |
|-----------|-------------|
| **[daisyui.md](domain-02.md)** | DaisyUI nel modulo Geo: perché non è installato, pro/contro, metriche |
| **[Sixteen/docs/DAISYUI-APPLY.md](../Sixteen/docs/DAISYUI-APPLY.md)** | DaisyUI + `@apply` nel tema Sixteen: guida pratica, percentuali, opinione |

## Zen: Domain-Driven Design

**Geo possiede tutto ciò che è geo-spaziale.** I moduli consumatori (Fixcity, Municipal, User, etc.) importano i componenti da Geo.

### Nota UX geolocalizzazione

`AddressInput` espone stato di caricamento durante "use my location" (spinner + stato accessibile), per evitare click ripetuti e incertezza utente.

```php
// ✅ CORRETTO: importa da Geo
use Modules\Geo\Filament\Forms\Components\AddressInput;

AddressInput::make('address')
    ->label('Indirizzo')
    ->required()

// ❌ SBAGLIATO: reinventare geolocalizzazione nel modulo dominio
Placeholder::make('address')
    ->content(new HtmlString(\Blade::render('...')))
```

**Perché**:
- **Single Responsibility**: Geo = posizione, Fixcity = ticket
- **DRY**: Un solo componente, molti consumatori
- **Consistency**: Stesso comportamento in tutti i moduli
- **Maintainability**: Fix in un posto, beneficio ovunque

## Indice per argomento

> **Superseded: vedi [index.md](domain-04.md).** Questo file resta per cronologia e non viene aggiornato.

## 📚 **Indice Documentazione Modulo Geo**

**Status**: ✅ PHPStan Level 10 Compliant
**Module Version**: 2.3.0

### 🎯 **Scopo**

Gestisce tutto ciò che riguarda la geolocalizzazione: geocoding multi-provider (9 provider), database ANPR italiano (8000+ comuni), query spaziali, widget mappa interattivi per Filament.

### 🎯 **Lettura Essenziale**
1. [README.md](domain-01.md) - Panoramica completa, Multi-API e Comuni Italiani.
2. [roadmap.md](domain-05.md) - Obiettivi 2026 e miglioramenti geocoding.
3. [philosophy.md](domain-05.md) - Visione architetturale dei dati geografici.

### 🏗️ **Geocoding & Indirizzi**
- 🏠 **[Address Implementation](domain-01.md)** - Guida al modello Address e ai trait.
- 🎯 **[Geocoding Services](./geocoding-services-integration.md)** - Google Maps, Mapbox, Here.
- 🚚 **[Bulk Actions](domain-14.md#bulk-coordinate-updates-f8e6525cfd)** - Aggiornamento massivo di coordinate.

### 🇮🇹 **Dati Italiani (Anpr/Sushi)**
- 🍕 **[Comuni Sushi](domain-14.md#comune-sushi-analysis-8a72d94b1c)** - Gestione database comuni italiani in-memory.
- 🗺️ **[Polygon Data](domain-12.md#polygon-integration-d231c728fa)** - Gestione coordinate poligonali e MySQL Spatial.

### 🎨 **Filament & UI Components**
- 📍 **[Location Selector](domain-04.md)** - Componenti di selezione visiva della mappa.
- 🛠️ **[Address Field](domain-01.md)** - Form field personalizzati per indirizzi.

### 🧪 **Qualità e Sviluppo**
- ✅ **[PHPStan Level 10](./phpstan-level10-compliance.md)** - Conformità e fix specifici per Geo.
- 🔬 **[Testing Guidelines](domain-06.md)** - Strategie di test geografico.
- 🧹 **[PHPMD & Complexity](domain-11.md#cyclomatic-complexity-report-021c74e22e)** - Analisi della pulizia del codice.

### 📦 **Pacchetti Composer**
- [Riferimento](../../../../docs/composer-packages-reference.md) | [Inventario 312 pacchetti](../../../../docs/architecture/composer-packages-full-inventory.md) - Nessuna dipendenza diretta; usa Xot, Sushi (via Xot)

### 📄 Documenti Aggiuntivi

#### Address & Location
| File | Scopo |
|------|-------|
| [address-resource.md](domain-14.md#address-resource-e6540504d1) | Filament Resource |
| [address-column-implementation.md](domain-14.md#address-column-implementation-a70c3a7816) | Colonne geografiche |

#### Geocoding
| File | Scopo |
|------|-------|
| [geocoding-implementation.md](./geocoding-implementation.md) | Geocoding multi-provider |
| [provider-integration.md](./provider-integration.md) | Integrazione provider |

#### Database ANPR
| File | Scopo |
|------|-------|
| [comune-model.md](domain-08.md#comune-model-63df37f9a6) | Modello Comune ANPR |
| [region-province-model.md](./region-province-model.md) | Modelli territoriali |

### 📊 Metriche Modulo

| Aspetto | Valore |
|---------|--------|
| Modelli | 13 |
| Azioni | 51 |
| Provider Geocoding | 9 |
| Widget Filament | 6 |
| Comuni ANPR | 8000+ |
| PHPStan Level | 10 |

### 🔗 Riferimenti

- [AGENTS.md](../../../../AGENTS.md) - Project guidelines

### 🔗 **Moduli Correlati**
- [Xot](../../Xot/docs/README.md) - Core framework e Base Models.
- [UI](../../UI/docs/README.md) - Componenti grafici e widget mappa.

---
title: "00 index"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "00 index"
issues: []
discussions: []
*Documentazione conforme agli standard Laraxot - DRY + KISS + SOLID*

### Dependency Intelligence

- [Dependency intelligence](domain-11.md#dependency-intelligence-535a24e29f)


---

## Fonte: `docs/BEST_PRACTICES.md`

---
title: "BEST PRACTICES"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "BEST PRACTICES"
issues: []
discussions: []
---

# Best Practices – Geo Module

## Principi DRY/KISS

- **DRY**: Centralizza la logica di geolocalizzazione in `GeoService`. Usa metodi statici solo per costanti.
- **KISS**: Mantieni i componenti Leaflet leggeri; usa `L.divIcon` con SVG inline per evitare dipendenze CDN esterne.
- **Clean Code**: Segui la regola `CoordinatePicker Multi-Column Save` – evita `dehydrated(false)` e usa `dehydrateStateUsing()`.

## Componenti

- Usa `LatitudeLongitudeInput` per campi diretti lat/lng (non estendere `CoordinatePicker`).
- Usa `CoordinatePicker` per selezione interattiva mappa con stato composito.
- Usa `AddressInput` per input testuale con suggerimenti e geocodifica.

## Test

- Implementa test unitari per `GeoService::geocode()`.
- Implementa test E2E per componenti Lit.
- Verifica assenza di `unpkg` o `L.Icon.Default` in bundle JS.

## Documentazione

- Aggiorna sempre `docs/index.md` quando aggiungi file.
- Riferisciti alle regole in `bashscripts/ai/.claude/rules/` per approfondimenti.


---

## Fonte: `docs/DOCS-MIGRATION-MAP.md`

---
title: "Mappa di migrazione della radice di docs"
type: migration-map
status: proposed
updated: 2026-11-23
tags: [docs, migration-map, geo, p4-docs-geo]
qmd: "geo docs migration map root cleanup"
---

# Mappa di migrazione della radice di `docs/`

Fase BMAD: documentazione/qualita. Questa mappa e una **proposta**: nessun file e stato spostato, rinominato o cancellato. Ogni riga ha stato `proposto` finche una persona non decide (vedi sezione "Decisioni richieste").

File lungo per costruzione (una riga per ognuno dei 622 file della radice): e una tabella di dati, non prosa.

Punto d ingresso: [index.md](domain-04.md). Registro decisioni: [decision-log.md](domain-02.md).

## Misura di partenza

- File nella radice di `docs/` (misurati prima di creare questo file): **622**, di cui **575** `.md` e **47** non documentazione (configurazione, tooling, file senza estensione).
- Copie byte-identiche (stesso md5) di un altro file della radice: **62** (in **62** gruppi). Per ciascun gruppo e indicato un canonico; le altre copie sono proposte per `wiki/_archive/duplicates/`.
- Destinazioni gia occupate da un file con lo stesso nome: **78** (**59** identici, **19** diversi). Per i diversi lo spostamento sovrascriverebbe contenuto: la nota della riga lo segnala e serve un confronto.
- Indici concorrenti nella radice: `INDEX.md`, `00-INDEX.md`, `00-index.md`, `index.md` (indice PTVX generico, non di Geo), `indice-documentazione.md`, `indice-documentazione.md`, `indiceocumentazione.md`, `documentation-index.md`, `rules-index.md`, `start-here.md`, `modules-optimization-index.md`, `testing-supreme-index.md`.
- Link relativi (strumento `bashscripts/tools/docs/docs-organizer.py links`, escluse `raw/` e `stories/`): vedi `docs/decision-log.md`, voce del 2026-10-14, per i numeri prima e dopo.
- Il filesystem di sviluppo distingue le maiuscole ma Windows/macOS no: molte coppie (`PRD.md`/`prd.md`, `bad-practices.md`/`bad-practices.md`) collidono su un clone case-insensitive. Il file `case-conflicts.md` ne parla.

## Riepilogo per gruppo

| Gruppo | Descrizione | File | Destinazione proposta |
|---|---|---|---|
| R | Resta in radice (punto d ingresso) | 4 | `(radice)` |
| A | Indici e navigazione | 12 | `wiki/_archive/indexes/` |
| B | Contratti, regole e policy | 42 | `rules/` |
| C | Piani di prodotto, roadmap e sprint | 31 | `roadmap/` |
| D | Report PHPStan e qualita del codice | 82 | `phpstan/` |
| E | Conflitti git e merge | 19 | `merge-conflicts/` |
| F | Audit ridondanza e duplicati | 64 | `analysis/` |
| G | Provider geocoding e integrazioni | 23 | `integrations/` |
| H | Strumenti AI, MCP e agenti | 18 | `ai/` |
| I | Azioni e logica applicativa | 10 | `actions/` |
| J | Modello indirizzo, comuni, Sushi e JSON | 127 | `models/` |
| K | Componenti Filament, indirizzo e mappa | 65 | `filament/` |
| L | Testing | 13 | `testing/` |
| M | Architettura, filosofia e guide | 48 | `architecture/` |
| N | Report di sessione e riepiloghi | 8 | `wiki/_archive/reports/` |
| Z | File di configurazione e tooling copiati nella radice | 50 | `config/` |
| Y | Da classificare (revisione umana) | 6 | varie, riga per riga |

Le destinazioni sono cartelle **gia esistenti** in `docs/` (`rules/`, `phpstan/`, `roadmap/`, `merge-conflicts/`, `analysis/`, `integrations/`, `ai/`, `mcp/`, `actions/`, `models/`, `filament/`, `testing/`, `architecture/`, `config/`, `_integration/`, `wiki/_archive/`) tranne le sottocartelle `wiki/_archive/{indexes,duplicates,reports,unclassified}/`. Nessuna cartella nuova di primo livello.

## Decisioni richieste prima di eseguire

1. **Duplicati**: approvare `wiki/_archive/duplicates/` come destinazione delle 62 copie byte-identiche (oppure marcarle `status: superseded` con `docs-organizer.py dups --fix` e lasciarle dove sono).
2. **Configurazione nella radice**: i 50 file del gruppo Z non sono documentazione. 7 esistono anche nella radice del modulo ma con contenuto diverso (`.gitattributes`, `.gitignore`, `composer.json`, `module.json`, `package.json`, `vite.config.js`, `webpack.mix.js`); gli altri 43 non esistono nel modulo. Decidere se sono copie obsolete (archivio) o se vanno ripristinati nel modulo.
3. **Riscrittura dei link**: ogni spostamento rompe i link relativi verso e dal file. Procedura: spostare per gruppo con `git mv`, poi `python3 bashscripts/tools/docs/docs-organizer.py links laravel/Modules/Geo/docs --fix` e rimisurare fino a zero link correggibili.
4. **Gruppo Y**: sei file senza bersaglio certo (quattro scratch di test e due file dal nome malformato) richiedono una decisione umana.
5. **Destinazioni occupate**: le 19 righe con "DESTINAZIONE GIA OCCUPATA" non vanno spostate con `git mv` senza prima confrontare i due file (rinominare, fondere o archiviare); le 59 con file identico si risolvono archiviando la copia in radice.
6. **Nomi corrotti**: i file con la nota "nome corrotto o sospetto" derivano da una sostituzione di massa (lettere perse, suffisso `-sumy`, trattino finale). Se hanno un omonimo con nome corretto e contenuto uguale vanno archiviati; se il contenuto e unico, serve un nome corretto deciso da una persona.

## Come leggere le tabelle

`Vecchio` e il percorso attuale rispetto a `docs/`; `Nuovo proposto` il percorso di destinazione; `Scopo` e il titolo `#` del file (o il campo `title`); `Nota` riporta le prove misurate (md5, link in ingresso dai `.md` di `docs/`, dimensione). Percorsi in `code` e non link, cosi la mappa non genera link rotti.

## Gruppo R: Resta in radice (punto d ingresso) (4)

Motivo del gruppo: punti d ingresso e registri da tenere in radice. Stato: `proposto` (nessun cambiamento).

| Vecchio | Nuovo proposto | Scopo | Nota | Stato |
|---|---|---|---|---|
| `CHANGELOG.md` | `CHANGELOG.md` | Changelog | omonimo con contenuto diverso: `changelog.md`; link in ingresso: 0 | proposto |
| `decision-log.md` | `decision-log.md` | Decision Log - Geo | link in ingresso: 2 | proposto |
| `INDEX.md` | `INDEX.md` | Geo Module Documentation Index | omonimo con contenuto diverso: `index.md`; link in ingresso: 5 | proposto |
| `README.md` | `README.md` | Modulo Geo | link in ingresso: 43 | proposto |

## Gruppo A: Indici e navigazione (12)

Motivo del gruppo: indice doppio: il punto d ingresso unico e index.md. Stato di tutte le righe: `proposto`.

| Vecchio | Nuovo proposto | Scopo | Nota | Stato |
|---|---|---|---|---|
| `00-INDEX.md` | `wiki/_archive/indexes/00-INDEX.md` | Geo Module - Documentation Index | omonimo con contenuto diverso: `00-index.md`; collisione di maiuscole nella destinazione; link in ingresso: 1 | proposto |
| `00-index.md` | `wiki/_archive/indexes/00-index.md` | Indice Documentazione Modulo Geo | omonimo con contenuto diverso: `00-INDEX.md`; collisione di maiuscole nella destinazione; link in ingresso: 5 | proposto |
| `docs-health.md` | `wiki/_archive/indexes/docs-health.md` | Docs Health - Geo | link in ingresso: 0 | proposto |
| `documentation-index.md` | `wiki/_archive/indexes/documentation-index.md` | Indice della Documentazione del Modulo Geo | link in ingresso: 0 | proposto |
| `index.md` | `wiki/_archive/indexes/index.md` | PTVX - Documentazione Completa | omonimo con contenuto diverso: `INDEX.md`; link in ingresso: 1 | proposto |
| `indice-documentazione.md` | `wiki/_archive/indexes/indice-documentazione.md` | Indice della Documentazione del Modulo Geo | canonico delle copie byte-identiche; link in ingresso: 0 | proposto |
| `indice-documentazione.md` | `wiki/_archive/duplicates/indice-documentazione.md` | Indice della Documentazione del Modulo Geo | copia byte-identica di `indice-documentazione.md`; link in ingresso: 0 | proposto |
| `indiceocumentazione.md` | `wiki/_archive/indexes/indiceocumentazione.md` | indiceocumentazione | stub (<200 caratteri); nome corrotto o sospetto; link in ingresso: 0 | proposto |
| `modules-optimization-index.md` | `wiki/_archive/indexes/modules-optimization-index.md` | Indice Completo - Analisi e Ottimizzazioni Moduli | link in ingresso: 0 | proposto |
| `rules-index.md` | `wiki/_archive/indexes/rules-index.md` | rules index | stub (<200 caratteri); link in ingresso: 0 | proposto |
| `start-here.md` | `wiki/_archive/indexes/start-here.md` | START HERE - PTVX Project Documentation | link in ingresso: 0 | proposto |
| `testing-supreme-index.md` | `wiki/_archive/indexes/testing-supreme-index.md` | INDICE SUPREMO: Testing Business Behavior Rules | identico anche a `testing/testing-supreme-index.md`; link in ingresso: 0 | proposto |

## Gruppo B: Contratti, regole e policy (42)

Motivo del gruppo: regola o convenzione normativa: casa naturale rules/. Stato di tutte le righe: `proposto`.

| Vecchio | Nuovo proposto | Scopo | Nota | Stato |
|---|---|---|---|---|
| `anti-patterns.md` | `rules/anti-patterns.md` | Anti-Pattern Comuni in Laraxot | link in ingresso: 1 | proposto |
| `bad-practices.md` | `rules/bad-practices.md` | Bad Practices - Geo Module | canonico delle copie byte-identiche; link in ingresso: 0 | proposto |
| `bad-practices.md` | `rules/bad-practices.md` | Bad Practices - Geo Module | omonimo con contenuto diverso: `bad-practices.md`; link in ingresso: 0 | proposto |
| `bad-practices.md` | `wiki/_archive/duplicates/bad-practices.md` | Bad Practices - Geo Module | copia byte-identica di `bad-practices.md`; link in ingresso: 0 | proposto |
| `best-practices.md` | `rules/best-practices.md` | Best Practices - Geo Module | canonico delle copie byte-identiche; link in ingresso: 9 | proposto |
| `BEST_PRACTICES.md` | `rules/BEST_PRACTICES.md` | Best Practices - Geo Module | omonimo con contenuto diverso: `best-practices.md`; link in ingresso: 0 | proposto |
| `best-practices.md` | `wiki/_archive/duplicates/best-practices.md` | Best Practices - Geo Module | copia byte-identica di `best-practices.md`; link in ingresso: 0 | proposto |
| `boy-scout-rule.md` | `rules/boy-scout-rule.md` | Regola del Buon Boy Scout - Progetto nome progetto | link in ingresso: 0 | proposto |
| `contracts-naming.md` | `rules/contracts-naming.md` | Contracts Naming & Placement in Geo | link in ingresso: 0 | proposto |
| `dependabot-security-policy.md` | `rules/dependabot-security-policy.md` | Dependabot & Security Policy | link in ingresso: 0 | proposto |
| `factory-best-practices.md` | `rules/factory-best-practices.md` | Factory Best Practices - Laraxot nome progetto | link in ingresso: 1 | proposto |
| `factory-email-rule.md` | `rules/factory-email-rule.md` | Regola Critica: Email nelle Factory - Progetto nome progetto | link in ingresso: 0 | proposto |
| `false-friends.md` | `rules/false-friends.md` | False Friends - Geo Module | canonico delle copie byte-identiche; link in ingresso: 0 | proposto |
| `false-friends.md` | `rules/false-friends.md` | False Friends - Geo Module | omonimo con contenuto diverso: `false-friends.md`; link in ingresso: 0 | proposto |
| `false-friends.md` | `wiki/_archive/duplicates/false-friends.md` | False Friends - Geo Module | copia byte-identica di `false-friends.md`; link in ingresso: 0 | proposto |
| `filament-extension-rules.md` | `rules/filament-extension-rules.md` | Filament Class Extension Rules | omonimo con contenuto diverso: `filament_extension_rules.md`; link in ingresso: 0 | proposto |
| `filament_extension_rules.md` | `rules/filament_extension_rules.md` | filament extension rules | stub (<200 caratteri); omonimo con contenuto diverso: `filament-extension-rules.md`; link in ingresso: 4 | proposto |
| `file-naming-rules.md` | `rules/file-naming-rules.md` | file naming rules | stub (<200 caratteri); link in ingresso: 0 | proposto |
| `folio-volt-best-practices.md` | `rules/folio-volt-best-practices.md` | folio volt best practices | stub (<200 caratteri); link in ingresso: 0 | proposto |
| `forbidden-docs-directories-rule.md` | `rules/forbidden-docs-directories-rule.md` | Forbidden Documentation Directories Rule | link in ingresso: 1 | proposto |
| `inheritance-analysis-rule.md` | `rules/inheritance-analysis-rule.md` | Inheritance Analysis Rule - Critical Requirement | link in ingresso: 0 | proposto |
| `laraxot-architecture-principles.md` | `rules/laraxot-architecture-principles.md` | Principi Architetturali Laraxot: DRY + KISS + SOLID + ROBUST + INTELLIGENT | link in ingresso: 1 | proposto |
| `laraxot-migration-principles-uuid-polymorphism.md` | `rules/laraxot-migration-principles-uuid-polymorphism.md` | Principi Migrazioni Laraxot: UUID e Polimorfismo Context-Aware | link in ingresso: 0 | proposto |
| `migration-naming-pattern.md` | `rules/migration-naming-pattern.md` | Convenzione di Naming e Gestione delle Migrazioni | nome corrotto o sospetto; link in ingresso: 0 | proposto |
| `migration-naming-pattern.md` | `rules/migration-naming-pattern.md` | migration naming pattern | stub (<200 caratteri); omonimo con contenuto diverso: `migration-naming-pattern.md`; link in ingresso: 0 | proposto |
| `migration-naming.md` | `rules/migration-naming.md` | migration naming | stub (<200 caratteri); link in ingresso: 0 | proposto |
| `migration-naming-pattern.md` | `rules/migration-naming-pattern.md` | Convenzione di Naming e Gestione delle Migrazioni | omonimo con contenuto diverso: `migration-naming-pattern.md`; link in ingresso: 0 | proposto |
| `naming-conventions.md` | `rules/naming-conventions.md` | Convenzioni di Naming nel Modulo Geo | canonico delle copie byte-identiche; link in ingresso: 0 | proposto |
| `naming-conventions.md` | `wiki/_archive/duplicates/naming-conventions.md` | Convenzioni di Naming nel Modulo Geo | copia byte-identica di `naming-conventions.md`; link in ingresso: 0 | proposto |
| `nestedset-migration-best-practices.md` | `rules/nestedset-migration-best-practices.md` | NestedSet Migration Best Practices - Geo Module | link in ingresso: 0 | proposto |
| `no-ai-tool-scaffold-dirs.md` | `rules/no-ai-tool-scaffold-dirs.md` | Perché queste cartelle non devono esistere qui | link in ingresso: 0 | proposto |
| `no-phpstan-probe-policy.md` | `rules/no-phpstan-probe-policy.md` | No PHPStan probe files in Geo | link in ingresso: 1 | proposto |
| `rules-testing-no-migrate-fresh.md` | `rules/rules-testing-no-migrate-fresh.md` | rules testing no migrate fresh | stub (<200 caratteri); link in ingresso: 0 | proposto |
| `script-organization.md` | `rules/script-organization.md` | Organizzazione Script - Regole Fondamentali | link in ingresso: 0 | proposto |
| `scripts-location-convention.md` | `rules/scripts-location-convention.md` | Convenzione Posizione Script | canonico delle copie byte-identiche; link in ingresso: 0 | proposto |
| `scripts-location-convention.md` | `wiki/_archive/duplicates/scripts-location-convention.md` | Convenzione Posizione Script | copia byte-identica di `scripts-location-convention.md`; link in ingresso: 0 | proposto |
| `testing-best-practices.md` | `rules/testing-best-practices.md` | Best Practices Testing Globali - nome progetto | link in ingresso: 1 | proposto |
| `testing-business-behavior-supreme-rule.md` | `rules/testing-business-behavior-supreme-rule.md` | REGOLA SUPREMA: TESTING BUSINESS BEHAVIOR ONLY | identico anche a `testing/testing-business-behavior-supreme-rule.md`; link in ingresso: 1 | proposto |
| `testing-principles.md` | `rules/testing-principles.md` | Principi di Testing | identico anche a `testing/testing-principles.md`; link in ingresso: 0 | proposto |
| `testing-priority-rule.md` | `rules/testing-priority-rule.md` | REGOLA ASSOLUTA: Priorità dei Test in Laraxot | link in ingresso: 4 | proposto |
| `testing-rules.md` | `rules/testing-rules.md` | testing rules | identico anche a `testing/testing-rules.md`; stub (<200 caratteri); link in ingresso: 1 | proposto |
| `windsurf-rules-update.md` | `rules/windsurf-rules-update.md` | Windsurf Rules Update - Forbidden Documentation Directories | link in ingresso: 0 | proposto |

## Gruppo C: Piani di prodotto, roadmap e sprint (31)

Motivo del gruppo: piano/roadmap/sprint: casa naturale roadmap/ (prodotto in project/). Stato di tutte le righe: `proposto`.

| Vecchio | Nuovo proposto | Scopo | Nota | Stato |
|---|---|---|---|---|
| `launch.md` | `roadmap/launch.md` | Product Launch Plan - Geo Module | stub (<200 caratteri); link in ingresso: 0 | proposto |
| `PRD.md` | `roadmap/PRD.md` | Product Requirements Document (PRD) - Geo Module | omonimo con contenuto diverso: `prd.md`; collisione di maiuscole nella destinazione; link in ingresso: 0 | proposto |
| `prd.md` | `roadmap/prd.md` | Geo - Product Requirements Document (PRD) | omonimo con contenuto diverso: `PRD.md`; collisione di maiuscole nella destinazione; link in ingresso: 1 | proposto |
| `product-launch-plan.md` | `roadmap/product-launch-plan.md` | product launch plan | stub (<200 caratteri); omonimo con contenuto diverso: `product_launch_plan.md`; link in ingresso: 0 | proposto |
| `product-roadmap.md` | `roadmap/product-roadmap.md` | product roadmap | stub (<200 caratteri); omonimo con contenuto diverso: `product_roadmap.md`; link in ingresso: 1 | proposto |
| `product-strategy.md` | `roadmap/product-strategy.md` | Geo - Product Strategy | omonimo con contenuto diverso: `product_strategy.md`; link in ingresso: 0 | proposto |
| `product_launch_plan.md` | `roadmap/PRODUCT_LAUNCH_PLAN.md` | Geo Module - Product Launch Plan | omonimo con contenuto diverso: `product-launch-plan.md`; collisione di maiuscole nella destinazione; link in ingresso: 0 | proposto |
| `product_launch_plan.md` | `roadmap/product_launch_plan.md` | product launch plan | stub (<200 caratteri); omonimo con contenuto diverso: `product-launch-plan.md`; collisione di maiuscole nella destinazione; link in ingresso: 0 | proposto |
| `product_roadmap.md` | `roadmap/PRODUCT_ROADMAP.md` | Geo Module - Product Roadmap | omonimo con contenuto diverso: `product-roadmap.md`; collisione di maiuscole nella destinazione; link in ingresso: 1 | proposto |
| `product_roadmap.md` | `roadmap/product_roadmap.md` | product roadmap | stub (<200 caratteri); omonimo con contenuto diverso: `product-roadmap.md`; collisione di maiuscole nella destinazione; link in ingresso: 0 | proposto |
| `product_strategy.md` | `roadmap/PRODUCT_STRATEGY.md` | Geo Module - Product Strategy | omonimo con contenuto diverso: `product-strategy.md`; collisione di maiuscole nella destinazione; link in ingresso: 1 | proposto |
| `product_strategy.md` | `roadmap/product_strategy.md` | product strategy | stub (<200 caratteri); omonimo con contenuto diverso: `product-strategy.md`; collisione di maiuscole nella destinazione; link in ingresso: 0 | proposto |
| `project-backup.md` | `roadmap/project-backup.md` | project backup | stub (<200 caratteri); omonimo con contenuto diverso: `project.md`; link in ingresso: 0 | proposto |
| `PROJECT.md` | `roadmap/PROJECT.md` | PROJECT | omonimo con contenuto diverso: `project.md`; collisione di maiuscole nella destinazione; link in ingresso: 1 | proposto |
| `project.md` | `roadmap/project.md` | project | stub (<200 caratteri); omonimo con contenuto diverso: `PROJECT.md`; collisione di maiuscole nella destinazione; link in ingresso: 359 | proposto |
| `project.md` | `roadmap/PROJECT.md` | project backup | omonimo con contenuto diverso: `project-backup.md`; link in ingresso: 0 | proposto |
| `research.md` | `roadmap/research.md` | User Research - Geo Module | stub (<200 caratteri); link in ingresso: 0 | proposto |
| `roadmap-and-issues.md` | `roadmap/roadmap-and-issues.md` | Geo Module - Roadmap, Issues & Optimization | link in ingresso: 0 | proposto |
| `roadmap-vision.md` | `roadmap/roadmap-vision.md` | Geo Module Roadmap 2026 | link in ingresso: 0 | proposto |
| `ROADMAP.md` | `roadmap/ROADMAP.md` | ROADMAP - Modulo Geo | omonimo con contenuto diverso: `roadmap.md`; collisione di maiuscole nella destinazione; link in ingresso: 0 | proposto |
| `roadmap.md` | `roadmap/roadmap.md` | Roadmap (Module Geo) | omonimo con contenuto diverso: `ROADMAP.md`; collisione di maiuscole nella destinazione; link in ingresso: 370 | proposto |
| `sprint-planning.md` | `roadmap/sprint-planning.md` | sprint planning | stub (<200 caratteri); omonimo con contenuto diverso: `sprint_planning.md`; link in ingresso: 0 | proposto |
| `sprint.md` | `roadmap/sprint.md` | Sprint Planning Meeting - Geo Module | stub (<200 caratteri); link in ingresso: 0 | proposto |
| `sprint_planning.md` | `roadmap/SPRINT_PLANNING.md` | Geo Module - Sprint Planning | omonimo con contenuto diverso: `sprint-planning.md`; collisione di maiuscole nella destinazione; link in ingresso: 1 | proposto |
| `sprint_planning.md` | `roadmap/sprint_planning.md` | sprint planning | stub (<200 caratteri); omonimo con contenuto diverso: `sprint-planning.md`; collisione di maiuscole nella destinazione; link in ingresso: 0 | proposto |
| `stabilization-roadmap.md` | `roadmap/stabilization-roadmap.md` | Stabilization Roadmap - Geo Module | link in ingresso: 1 | proposto |
| `strategy.md` | `roadmap/strategy.md` | Product Strategy Doc - Geo Module | link in ingresso: 0 | proposto |
| `todo.md` | `roadmap/todo.md` | Geo Module - PHPStan Error Resolution Roadmap | link in ingresso: 0 | proposto |
| `user-research.md` | `roadmap/user-research.md` | user research | stub (<200 caratteri); omonimo con contenuto diverso: `user_research.md`; link in ingresso: 0 | proposto |
| `user_research.md` | `roadmap/USER_RESEARCH.md` | Geo Module - User Research | omonimo con contenuto diverso: `user-research.md`; collisione di maiuscole nella destinazione; link in ingresso: 2 | proposto |
| `user_research.md` | `roadmap/user_research.md` | user research | stub (<200 caratteri); omonimo con contenuto diverso: `user-research.md`; collisione di maiuscole nella destinazione; link in ingresso: 0 | proposto |

## Gruppo D: Report PHPStan e qualita del codice (82)

Motivo del gruppo: report puntuale di una sessione di correzione: obsoleto, storico. Stato di tutte le righe: `proposto`.

| Vecchio | Nuovo proposto | Scopo | Nota | Stato |
|---|---|---|---|---|
| `class-not-found-errors.md` | `phpstan/class-not-found-errors.md` | PHPStan Class Not Found Errors - Legacy Module References | omonimo con contenuto diverso: `class_not_found_errors.md`; link in ingresso: 0 | proposto |
| `class-not-founds.md` | `phpstan/class-not-founds.md` | class not founds | stub (<200 caratteri); link in ingresso: 0 | proposto |
| `class_not_found_errors.md` | `phpstan/class_not_found_errors.md` | PHPStan Class Not Found Errors - Legacy Module References | omonimo con contenuto diverso: `class-not-found-errors.md`; link in ingresso: 2 | proposto |
| `code-quality-analysis.md` | `phpstan/code-quality-analysis.md` | Geo Module - Code Quality Analysis Report | link in ingresso: 0 | proposto |
| `code-quality-improvement-report.md` | `phpstan/code-quality-improvement-report.md` | Code Quality Improvement Report - Geo | link in ingresso: 0 | proposto |
| `code-quality-report.md` | `phpstan/code-quality-report.md` | Code quality - modulo Geo | link in ingresso: 0 | proposto |
| `code-quality.md` | `phpstan/code-quality.md` | Geo Module - Code Quality Analysis Report | link in ingresso: 0 | proposto |
| `codex-error-fix.md` | `phpstan/codex-error-fix.md` | codex error fix | stub (<200 caratteri); link in ingresso: 0 | proposto |
| `complexity-refactoring-plan.md` | `phpstan/complexity-refactoring-plan.md` | Geo Module - Complexity Refactoring Plan | link in ingresso: 0 | proposto |
| `correzioni-phpstan-multiple-completate.md` | `phpstan/correzioni-phpstan-multiple-completate.md` | correzioni phpstan multiple completate | stub (<200 caratteri); omonimo con contenuto diverso: `correzioni_phpstan_multiple_completate.md`; link in ingresso: 0 | proposto |
| `correzioni_phpstan_multiple_completate.md` | `phpstan/correzioni_phpstan_multiple_completate.md` | CORREZIONI PHPStan MULTIPLE COMPLETATE | omonimo con contenuto diverso: `correzioni-phpstan-multiple-completate.md`; collisione di maiuscole nella destinazione; link in ingresso: 0 | proposto |
| `correzioni_phpstan_multiple_completate.md` | `phpstan/correzioni_phpstan_multiple_completate.md` | CORREZIONI PHPStan MULTIPLE COMPLETATE | omonimo con contenuto diverso: `correzioni-phpstan-multiple-completate.md`; collisione di maiuscole nella destinazione; link in ingresso: 0 | proposto |
| `coverage-full.md` | `phpstan/coverage-full.md` | coverage full | omonimo con contenuto diverso: `coverage_full.md`; link in ingresso: 0 | proposto |
| `coverage.md` | `phpstan/coverage.md` | Code Coverage: Geo | link in ingresso: 0 | proposto |
| `coverage_clean.md` | `phpstan/coverage_clean.md` | Coverage Clean | link in ingresso: 0 | proposto |
| `coverage_full.md` | `phpstan/coverage_full.md` | Coverage Full | omonimo con contenuto diverso: `coverage-full.md`; link in ingresso: 0 | proposto |
| `cyclomatic-complexity-report.md` | `phpstan/cyclomatic-complexity-report.md` | Cyclomatic Complexity Report - Module: Geo | link in ingresso: 1 | proposto |
| `deprecated-form-method-upgrade.md` | `phpstan/deprecated-form-method-upgrade.md` | Deprecated Form Method Upgrade | link in ingresso: 0 | proposto |
| `dry-kiss-analysis.md` | `phpstan/dry-kiss-analysis.md` | DRY & KISS Analysis - Geo | link in ingresso: 0 | proposto |
| `dry-kiss-improvements.md` | `phpstan/dry-kiss-improvements.md` | Geo Module - DRY + KISS Improvements | link in ingresso: 0 | proposto |
| `factory-phpstan-fixes.md` | `phpstan/factory-phpstan-fixes.md` | Factory PHPStan Fixes - Geo Module | link in ingresso: 0 | proposto |
| `google-maps-service-provider-error.md` | `phpstan/google-maps-service-provider-error.md` | Errore FilamentGoogleMapsServiceProvider - Risoluzione | link in ingresso: 0 | proposto |
| `inheritance-violations-fixed.md` | `phpstan/inheritance-violations-fixed.md` | Violazioni Ereditarietà Corrette - Modulo Geo | canonico delle copie byte-identiche; link in ingresso: 0 | proposto |
| `inheritance-violationsed.md` | `phpstan/inheritance-violationsed.md` | inheritance violationsed | stub (<200 caratteri); nome corrotto o sospetto; link in ingresso: 0 | proposto |
| `inheritance-violations-fixed.md` | `wiki/_archive/duplicates/inheritance-violations-fixed.md` | Violazioni Ereditarietà Corrette - Modulo Geo | copia byte-identica di `inheritance-violations-fixed.md`; link in ingresso: 0 | proposto |
| `model-casting-fix.md` | `phpstan/model-casting-fix.md` | Correzione Model Casting - Modulo Geo | identico anche a `models/model-casting-fix.md`; link in ingresso: 0 | proposto |
| `phpstan-activity-fixes-complete.md` | `phpstan/phpstan-activity-fixes-complete.md` | Correzioni PHPStan Modulo Activity Completate | destinazione gia occupata da un file IDENTICO: la copia in radice e superflua; identico anche a `phpstan/phpstan-activity-fixes-complete.md`; link in ingresso: 0 | proposto |
| `phpstan-activity-fixes-completed.md` | `phpstan/phpstan-activity-fixes-completed.md` | Correzioni PHPStan Modulo Activity Completate | destinazione gia occupata da un file IDENTICO: la copia in radice e superflua; canonico delle copie byte-identiche; identico anche a `phpstan/phpstan-activity-fixes-completed.md`; link in ingresso: 0 | proposto |
| `phpstan-activityesd.md` | `phpstan/phpstan-activityesd.md` | phpstan activityesd | destinazione gia occupata da un file IDENTICO: la copia in radice e superflua; identico anche a `phpstan/phpstan-activityesd.md`; stub (<200 caratteri); nome corrotto o sospetto; link in ingresso: 0 | proposto |
| `phpstan-analysis-business-logic.md` | `phpstan/phpstan-analysis-business-logic.md` | PHPStan Analysis - Business Logic & Factory Issues | DESTINAZIONE GIA OCCUPATA da un file diverso: confrontare prima di spostare; link in ingresso: 0 | proposto |
| `phpstan-analysis-geo.md` | `phpstan/phpstan-analysis-geo.md` | PHPStan Analysis - Geo Module | destinazione gia occupata da un file IDENTICO: la copia in radice e superflua; identico anche a `phpstan/phpstan-analysis-geo.md`; link in ingresso: 0 | proposto |
| `phpstan-analysis-pattern.md` | `phpstan/phpstan-analysis-pattern.md` | PHPStan Analysis Pattern - Lock & Dispatch | destinazione gia occupata da un file IDENTICO: la copia in radice e superflua; identico anche a `phpstan/phpstan-analysis-pattern.md`; link in ingresso: 0 | proposto |
| `phpstan-bing-maps-action-fix-completion.md` | `phpstan/phpstan-bing-maps-action-fix-completion.md` | PHPStan Fix Completion - GetAddressFromBingMapsAction - Gennaio 2026 | DESTINAZIONE GIA OCCUPATA da un file diverso: confrontare prima di spostare; link in ingresso: 0 | proposto |
| `phpstan-bing-maps-action-fix-roadmap.md` | `phpstan/phpstan-bing-maps-action-fix-roadmap.md` | PHPStan Fix Roadmap - GetAddressFromBingMapsAction - Gennaio 2026 | DESTINAZIONE GIA OCCUPATA da un file diverso: confrontare prima di spostare; link in ingresso: 3 | proposto |
| `phpstan-class-references-fix.md` | `phpstan/phpstan-class-references-fix.md` | PHPStan Class References Fix - Geo Module | destinazione gia occupata da un file IDENTICO: la copia in radice e superflua; identico anche a `phpstan/phpstan-class-references-fix.md`; link in ingresso: 0 | proposto |
| `phpstan-compliance-status.md` | `phpstan/phpstan-compliance-status.md` | PHPStan Level 10 Compliance Status | destinazione gia occupata da un file IDENTICO: la copia in radice e superflua; identico anche a `phpstan/phpstan-compliance-status.md`; link in ingresso: 3 | proposto |
| `phpstan-compliance.md` | `phpstan/phpstan-compliance.md` | PHPStan Compliance - Geo Module | destinazione gia occupata da un file IDENTICO: la copia in radice e superflua; identico anche a `phpstan/phpstan-compliance.md`; link in ingresso: 0 | proposto |
| `phpstan-corrections.md` | `phpstan/phpstan-corrections.md` | PHPStan Corrections - Geo Module | destinazione gia occupata da un file IDENTICO: la copia in radice e superflua; identico anche a `phpstan/phpstan-corrections.md`; link in ingresso: 0 | proposto |
| `phpstan-critical-rule.md` | `phpstan/phpstan-critical-rule.md` | Regola Critica PHPStan - NON Modificare phpstan.neon | destinazione gia occupata da un file IDENTICO: la copia in radice e superflua; identico anche a `phpstan/phpstan-critical-rule.md`; link in ingresso: 0 | proposto |
| `phpstan-error-resolution-roadmap.md` | `phpstan/phpstan-error-resolution-roadmap.md` | PHPStan Error Resolution Roadmap - Modulo Geo - Gennaio 2026 | destinazione gia occupata da un file IDENTICO: la copia in radice e superflua; identico anche a `phpstan/phpstan-error-resolution-roadmap.md`; link in ingresso: 2 | proposto |
| `phpstan-error-resolution.md` | `phpstan/phpstan-error-resolution.md` | Risoluzione Errori PHPStan - 8 Gennaio 2025 | destinazione gia occupata da un file IDENTICO: la copia in radice e superflua; identico anche a `phpstan/phpstan-error-resolution.md`; link in ingresso: 0 | proposto |
| `phpstan-errors-resolution-roadmap.md` | `phpstan/phpstan-errors-resolution-roadmap.md` | Geo Module - PHPStan Level 10 Errors Resolution Roadmap | destinazione gia occupata da un file IDENTICO: la copia in radice e superflua; identico anche a `phpstan/phpstan-errors-resolution-roadmap.md`; link in ingresso: 1 | proposto |
| `phpstan-errors-roadmap-.md` | `phpstan/phpstan-errors-roadmap-.md` | PHPStan Level Max Errors Roadmap - Geo Module | destinazione gia occupata da un file IDENTICO: la copia in radice e superflua; identico anche a `phpstan/phpstan-errors-roadmap-.md`; omonimo con contenuto diverso: `phpstan-errors-roadmap.md`; link in ingresso: 0 | proposto |
| `phpstan-errors-roadmap-2026-01-12.md` | `phpstan/phpstan-errors-roadmap-2026-01-12.md` | PHPStan Level Max Errors Roadmap - Geo Module | destinazione gia occupata da un file IDENTICO: la copia in radice e superflua; identico anche a `phpstan/phpstan-errors-roadmap-2026-01-12.md`; link in ingresso: 1 | fatto: entrambe le copie datate tolte, resta `phpstan-errors-roadmap.md` |
| `phpstan-errors-roadmap.md` | `phpstan/phpstan-errors-roadmap.md` | PHPStan Level Max Errors Roadmap - Geo Module | destinazione gia occupata da un file IDENTICO: la copia in radice e superflua; identico anche a `phpstan/phpstan-errors-roadmap.md`; omonimo con contenuto diverso: `phpstan-errors-roadmap-.md`; link in ingresso: 1 | proposto |
| `phpstan-errors.md` | `phpstan/phpstan-errors.md` | PHPStan Errors - Geo Module | destinazione gia occupata da un file IDENTICO: la copia in radice e superflua; identico anche a `phpstan/phpstan-errors.md`; link in ingresso: 0 | proposto |
| `phpstan-fixes-.md` | `phpstan/phpstan-fixes-.md` | Correzioni PHPStan Modulo Geo - 2025-01-27 | destinazione gia occupata da un file IDENTICO: la copia in radice e superflua; identico anche a `phpstan/phpstan-fixes-.md`; omonimo con contenuto diverso: `phpstan-fixes.md`; link in ingresso: 0 | proposto |
| `phpstan-fixes-2.md` | `phpstan/phpstan-fixes-2.md` | PHPStan Fixes for Geo Module | destinazione gia occupata da un file IDENTICO: la copia in radice e superflua; identico anche a `phpstan/phpstan-fixes-2.md`; link in ingresso: 0 | proposto |
| `phpstan-fixes-3.md` | `phpstan/phpstan-fixes-3.md` | Correzioni PHPStan Modulo Geo - (DATE) | destinazione gia occupata da un file IDENTICO: la copia in radice e superflua; identico anche a `phpstan/phpstan-fixes-3.md`; link in ingresso: 0 | proposto |
| `phpstan-fixes-gennaio.md` | `phpstan/phpstan-fixes-gennaio.md` | PHPStan Fixes - Modulo Geo - Gennaio 2025 | destinazione gia occupata da un file IDENTICO: la copia in radice e superflua; identico anche a `phpstan/phpstan-fixes-gennaio.md`; link in ingresso: 1 | proposto |
| `phpstan-fixes-gennaio-2025.md` | `phpstan/phpstan-fixes-gennaio-2025.md` | PHPStan Fixes - Modulo Geo - Gennaio 2025 | destinazione gia occupata da un file IDENTICO: la copia in radice e superflua; identico anche a `phpstan/phpstan-fixes-gennaio-2025.md`; link in ingresso: 1 | proposto |
| `phpstan-fixes-gennaio.md` | `phpstan/phpstan-fixes-gennaio.md` | PHPStan Fixes - Modulo Geo - Gennaio 2025 | DESTINAZIONE GIA OCCUPATA da un file diverso: confrontare prima di spostare; link in ingresso: 0 | proposto |
| `phpstan-fixes-january.md` | `phpstan/phpstan-fixes-january.md` | PHPStan Fixes - Modulo Geo - Gennaio 2025 | destinazione gia occupata da un file IDENTICO: la copia in radice e superflua; identico anche a `phpstan/phpstan-fixes-january.md`; link in ingresso: 0 | proposto |
| `phpstan-fixes-notify-module.md` | `phpstan/phpstan-fixes-notify-module.md` | PHPStan Fixes for Notify Module | destinazione gia occupata da un file IDENTICO: la copia in radice e superflua; identico anche a `phpstan/phpstan-fixes-notify-module.md`; link in ingresso: 0 | proposto |
| `phpstan-fixes-renamed.md` | `phpstan/phpstan-fixes-renamed.md` | PHPStan Fixes - Modulo Geo - Gennaio 2025 | destinazione gia occupata da un file IDENTICO: la copia in radice e superflua; identico anche a `phpstan/phpstan-fixes-renamed.md`; link in ingresso: 0 | proposto |
| `phpstan-fixes-roadmap.md` | `phpstan/phpstan-fixes-roadmap.md` | PHPStan Level 10 Fixes Roadmap - Modulo Geo | destinazione gia occupata da un file IDENTICO: la copia in radice e superflua; identico anche a `phpstan/phpstan-fixes-roadmap.md`; link in ingresso: 1 | proposto |
| `phpstan-fixes-saluteora.md` | `phpstan/phpstan-fixes-saluteora.md` | Correzioni PHPStan nome progetto - Uso Azioni Cast Xot | destinazione gia occupata da un file IDENTICO: la copia in radice e superflua; identico anche a `phpstan/phpstan-fixes-saluteora.md`; link in ingresso: 0 | proposto |
| `phpstan-fixes-uppercase.md` | `phpstan/phpstan-fixes-uppercase.md` | phpstan fixes uppercase | destinazione gia occupata da un file IDENTICO: la copia in radice e superflua; identico anche a `phpstan/phpstan-fixes-uppercase.md`; stub (<200 caratteri); omonimo con contenuto diverso: `phpstanes.md`; link in ingresso: 0 | proposto |
| `phpstan-fixes.md` | `phpstan/phpstan-fixes.md` | Correzioni PHPStan Modulo Geo - 2025-01-27 | destinazione gia occupata da un file IDENTICO: la copia in radice e superflua; identico anche a `phpstan/phpstan-fixes.md`; omonimo con contenuto diverso: `phpstan-fixes-.md`; link in ingresso: 0 | proposto |
| `phpstan-immediate-fixes.md` | `phpstan/phpstan-immediate-fixes.md` | Geo Module - Immediate PHPStan Fixes | destinazione gia occupata da un file IDENTICO: la copia in radice e superflua; identico anche a `phpstan/phpstan-immediate-fixes.md`; link in ingresso: 0 | proposto |
| `phpstan-multiple-corrections-complete.md` | `phpstan/phpstan-multiple-corrections-complete.md` | CORREZIONI PHPStan MULTIPLE COMPLETATE | destinazione gia occupata da un file IDENTICO: la copia in radice e superflua; identico anche a `phpstan/phpstan-multiple-corrections-complete.md`; link in ingresso: 0 | proposto |
| `phpstan-return-type-errors.md` | `phpstan/phpstan-return-type-errors.md` | PHPStan Return Type Mismatch Errors | destinazione gia occupata da un file IDENTICO: la copia in radice e superflua; canonico delle copie byte-identiche; identico anche a `phpstan/phpstan-return-type-errors.md`; link in ingresso: 0 | proposto |
| `phpstan-return-types.md` | `phpstan/phpstan-return-types.md` | phpstan return types | destinazione gia occupata da un file IDENTICO: la copia in radice e superflua; identico anche a `phpstan/phpstan-return-types.md`; stub (<200 caratteri); link in ingresso: 0 | proposto |
| `phpstan-roadmap-geo.md` | `phpstan/phpstan-roadmap-geo.md` | PHPStan Level 10 - Roadmap Modulo Geo | destinazione gia occupata da un file IDENTICO: la copia in radice e superflua; identico anche a `phpstan/phpstan-roadmap-geo.md`; link in ingresso: 2 | proposto |
| `phpstan-roadmap.md` | `phpstan/phpstan-roadmap.md` | PHPStan Roadmap - Geo Module | destinazione gia occupata da un file IDENTICO: la copia in radice e superflua; identico anche a `phpstan/phpstan-roadmap.md`; link in ingresso: 1 | proposto |
| `phpstan-session-4-5-fixes-complete.md` | `phpstan/phpstan-session-4-5-fixes-complete.md` | Geo Module - PHPStan Session 4 & 5 Fixes Complete | destinazione gia occupata da un file IDENTICO: la copia in radice e superflua; identico anche a `phpstan/phpstan-session-4-5-fixes-complete.md`; link in ingresso: 0 | proposto |
| `phpstan-stabilization.md` | `phpstan/phpstan-stabilization.md` | PHPStan Stabilization - Geo Module | destinazione gia occupata da un file IDENTICO: la copia in radice e superflua; identico anche a `phpstan/phpstan-stabilization.md`; link in ingresso: 0 | proposto |
| `phpstan-standards.md` | `phpstan/phpstan-standards.md` | PHPStan Level 10 Standards - Geo Module | destinazione gia occupata da un file IDENTICO: la copia in radice e superflua; identico anche a `phpstan/phpstan-standards.md`; link in ingresso: 0 | proposto |
| `phpstan-sushitojson-contract.md` | `phpstan/phpstan-sushitojson-contract.md` | PHPStan: SushiToJsonContract per Comune | DESTINAZIONE GIA OCCUPATA da un file diverso: confrontare prima di spostare; link in ingresso: 0 | proposto |
| `phpstan.md` | `phpstan/phpstan.md` | PHPStan Level 10 Roadmap - Geo Module | link in ingresso: 0 | proposto |
| `phpstan-activity-fixes-completed.md` | `wiki/_archive/duplicates/phpstan-activity-fixes-completed.md` | Correzioni PHPStan Modulo Activity Completate | copia byte-identica di `phpstan-activity-fixes-completed.md`; identico anche a `phpstan/phpstan-activity-fixes-completed.md`; link in ingresso: 0 | proposto |
| `phpstanes.md` | `phpstan/phpstanes.md` | PHPStan Fixes for Geo Module | omonimo con contenuto diverso: `phpstan-fixes-.md`; collisione di maiuscole nella destinazione; link in ingresso: 2 | proposto |
| `phpstanes.md` | `phpstan/phpstanes.md` | PHPStan Fixes for Geo Module | destinazione gia occupata da un file IDENTICO: la copia in radice e superflua; identico anche a `phpstan/phpstanes.md`; omonimo con contenuto diverso: `phpstan-fixes-.md`; collisione di maiuscole nella destinazione; link in ingresso: 2 | proposto |
| `phpstanes.md` | `phpstan/phpstanes.md` | PHPStan Fixes for Geo Module | destinazione gia occupata da un file IDENTICO: la copia in radice e superflua; identico anche a `phpstan/phpstanes.md`; omonimo con contenuto diverso: `phpstan-fixes-uppercase.md`; link in ingresso: 0 | proposto |
| `phpstan-return-type-errors.md` | `wiki/_archive/duplicates/phpstan-return-type-errors.md` | PHPStan Return Type Mismatch Errors | copia byte-identica di `phpstan-return-type-errors.md`; identico anche a `phpstan/phpstan-return-type-errors.md`; link in ingresso: 0 | proposto |
| `phpstanes-uppercase.md` | `phpstan/phpstanes-uppercase.md` | phpstanes uppercase | destinazione gia occupata da un file IDENTICO: la copia in radice e superflua; identico anche a `phpstan/phpstanes-uppercase.md`; stub (<200 caratteri); nome corrotto o sospetto; link in ingresso: 0 | proposto |
| `phpstanes.md` | `phpstan/phpstanes.md` | PHPStan Fixes for Geo Module | destinazione gia occupata da un file IDENTICO: la copia in radice e superflua; identico anche a `phpstan/phpstanes.md`; nome corrotto o sospetto; link in ingresso: 0 | proposto |
| `quality-improvements.md` | `phpstan/quality-improvements.md` | Quality Improvements - Geo Module | link in ingresso: 0 | proposto |
| `sintassi-array-correzione-.md` | `phpstan/sintassi-array-correzione-.md` | Correzione Sintassi Obsoleta Array() - Modulo Geo | omonimo con contenuto diverso: `sintassi-array-correzione.md`; link in ingresso: 0 | proposto |
| `sintassi-array-correzione.md` | `phpstan/sintassi-array-correzione.md` | Correzione Sintassi Obsoleta Array() - Modulo Geo | omonimo con contenuto diverso: `sintassi-array-correzione-.md`; link in ingresso: 0 | proposto |
| `syntax-array-correction.md` | `phpstan/syntax-array-correction.md` | Correzione Sintassi Obsoleta Array() - Modulo Geo | link in ingresso: 0 | proposto |
| `verification-report.md` | `phpstan/verification-report.md` | Verification Report - Compliance and XotBase Refactoring | omonimo con contenuto diverso: `verification_report.md`; link in ingresso: 0 | proposto |
| `verification_report.md` | `phpstan/verification_report.md` | Verification Report - Compliance and XotBase Refactoring | omonimo con contenuto diverso: `verification-report.md`; link in ingresso: 0 | proposto |

## Gruppo E: Conflitti git e merge (19)

Motivo del gruppo: report di risoluzione conflitti: casa naturale merge-conflicts/. Stato di tutte le righe: `proposto`.

| Vecchio | Nuovo proposto | Scopo | Nota | Stato |
|---|---|---|---|---|
| `case-conflicts.md` | `merge-conflicts/case-conflicts.md` | Case-Insensitive File Conflicts | link in ingresso: 0 | proposto |
| `conflict-resolution-1.md` | `merge-conflicts/conflict-resolution-1.md` | Risoluzione Conflitti Git - Modulo Geo | nome corrotto o sospetto; link in ingresso: 0 | proposto |
| `conflict-resolution-fixes.md` | `merge-conflicts/conflict-resolution-fixes.md` | Risoluzione Conflitti Git - Modulo Geo | canonico delle copie byte-identiche; link in ingresso: 0 | proposto |
| `conflict-resolution.md` | `merge-conflicts/conflict-resolution.md` | Risoluzione Conflitti Git - Modulo Geo | omonimo con contenuto diverso: `conflict_resolution.md`; link in ingresso: 0 | proposto |
| `conflict-resolution-fixes.md` | `merge-conflicts/conflict-resolution-fixes.md` | Risoluzione Conflitti Git - Modulo Geo | nome corrotto o sospetto; link in ingresso: 0 | proposto |
| `conflict_resolution.md` | `merge-conflicts/conflict_resolution.md` | Risoluzione Conflitti Git - Modulo Geo | omonimo con contenuto diverso: `conflict-resolution.md`; link in ingresso: 1 | proposto |
| `conflict_resolution_fixes.md` | `wiki/_archive/duplicates/conflict_resolution_fixes.md` | Risoluzione Conflitti Git - Modulo Geo | copia byte-identica di `conflict-resolution-fixes.md`; link in ingresso: 0 | proposto |
| `git-conflict-resolution.md` | `merge-conflicts/git-conflict-resolution.md` | Audit collisioni Git committate in bashscripts | link in ingresso: 1 | proposto |
| `git-conflicts-report.md` | `merge-conflicts/git-conflicts-report.md` | Global Git Conflict Report | identico anche a `git/git-conflicts-report.md`; link in ingresso: 0 | proposto |
| `git-conflicts-resolution-guide.md` | `merge-conflicts/git-conflicts-resolution-guide.md` | Guida alla Risoluzione Conflitti Git - nome progetto | link in ingresso: 1 | proposto |
| `merge-conflict-files-list.md` | `merge-conflicts/merge-conflict-files-list.md` | merge conflict files list | destinazione gia occupata da un file IDENTICO: la copia in radice e superflua; identico anche a `merge-conflicts/merge-conflict-files-list.md`; stub (<200 caratteri); link in ingresso: 0 | proposto |
| `merge-conflict-marker-cleanup.md` | `merge-conflicts/merge-conflict-marker-cleanup.md` | Merge Conflict Marker Cleanup | destinazione gia occupata da un file IDENTICO: la copia in radice e superflua; identico anche a `merge-conflicts/merge-conflict-marker-cleanup.md`; link in ingresso: 0 | proposto |
| `merge-conflicts-analysis.md` | `merge-conflicts/merge-conflicts-analysis.md` | Analisi Conflitti di Merge - Modulo Geo | destinazione gia occupata da un file IDENTICO: la copia in radice e superflua; canonico delle copie byte-identiche; identico anche a `merge-conflicts/merge-conflicts-analysis.md`; link in ingresso: 0 | proposto |
| `merge-conflicts-list.md` | `merge-conflicts/merge-conflicts-list.md` | merge conflicts list | destinazione gia occupata da un file IDENTICO: la copia in radice e superflua; identico anche a `merge-conflicts/merge-conflicts-list.md`; stub (<200 caratteri); link in ingresso: 0 | proposto |
| `merge-conflicts-resolution.md` | `merge-conflicts/merge-conflicts-resolution.md` | Risoluzione Conflitti di Merge - Modulo Geo | DESTINAZIONE GIA OCCUPATA da un file diverso: confrontare prima di spostare; omonimo con contenuto diverso: `merge_conflicts_resolution.md`; link in ingresso: 0 | proposto |
| `merge-conflicts-analysis.md` | `wiki/_archive/duplicates/merge-conflicts-analysis.md` | Analisi Conflitti di Merge - Modulo Geo | copia byte-identica di `merge-conflicts-analysis.md`; identico anche a `merge-conflicts/merge-conflicts-analysis.md`; link in ingresso: 0 | proposto |
| `merge_conflicts_resolution.md` | `merge-conflicts/merge_conflicts_resolution.md` | Risoluzione Conflitti di Merge - Modulo Geo | DESTINAZIONE GIA OCCUPATA da un file diverso: confrontare prima di spostare; omonimo con contenuto diverso: `merge-conflicts-resolution.md`; link in ingresso: 0 | proposto |
| `merges-resolution.md` | `merge-conflicts/merges-resolution.md` | merges resolution | destinazione gia occupata da un file IDENTICO: la copia in radice e superflua; identico anche a `merge-conflicts/merges-resolution.md`; stub (<200 caratteri); link in ingresso: 0 | proposto |
| `merges.md` | `merge-conflicts/merges.md` | merges | destinazione gia occupata da un file IDENTICO: la copia in radice e superflua; identico anche a `merge-conflicts/merges.md`; stub (<200 caratteri); link in ingresso: 0 | proposto |

## Gruppo F: Audit ridondanza e duplicati (64)

Motivo del gruppo: analisi di duplicati e ridondanza: casa naturale analysis/. Stato di tutte le righe: `proposto`.

| Vecchio | Nuovo proposto | Scopo | Nota | Stato |
|---|---|---|---|---|
| `analisi-completa-modelli-factory-seeder.md` | `analysis/analisi-completa-modelli-factory-seeder.md` | Analisi Completa Modelli, Factory e Seeder - Sistema nome progetto | link in ingresso: 0 | proposto |
| `analisi-modelli-doppi.md` | `analysis/analisi-modelli-doppi.md` | Analisi Modelli Doppi nel Geo Module | link in ingresso: 2 | proposto |
| `analisi-moduli-completata.md` | `analysis/analisi-moduli-completata.md` | ANALISI MODULI COMPLETATA - Report Finale | link in ingresso: 0 | proposto |
| `analisi-moduli-ottimizzazioni.md` | `analysis/analisi-moduli-ottimizzazioni.md` | Analisi Completa Moduli - Ottimizzazioni e Miglioramenti | link in ingresso: 1 | proposto |
| `audit-relazioni-duplicate-sigma.md` | `analysis/audit-relazioni-duplicate-sigma.md` | Audit Metodi Relazioni Duplicate - Modulo Sigma | link in ingresso: 0 | proposto |
| `business-logic-analysis.md` | `analysis/business-logic-analysis.md` | Business Logic Analysis - Progetto nome progetto | link in ingresso: 0 | proposto |
| `business-logic-consolidated.md` | `analysis/business-logic-consolidated.md` | Business Logic Consolidata - Progetto nome progetto | link in ingresso: 0 | proposto |
| `business-logic-factory-seeder-audit.md` | `analysis/business-logic-factory-seeder-audit.md` | Business Logic Factory & Seeder Audit Completo | link in ingresso: 1 | proposto |
| `business-logic-overview.md` | `analysis/business-logic-overview.md` | Geo Module - Business Logic Overview | link in ingresso: 0 | proposto |
| `copilot-redundancy-audit.md` | `analysis/copilot-redundancy-audit-2026-05-25.md` | copilot redundancy audit 2026 05 25 | link in ingresso: 0 | proposto |
| `copilot-redundancy-audit.md` | `analysis/copilot-redundancy-audit.md` | copilot redundancy audit | link in ingresso: 0 | proposto |
| `data-consolidation.md` | `analysis/DATA-CONSOLIDATION-2026-06-30.md` | Geo Module - Data Consolidation Report | link in ingresso: 0 | proposto |
| `data-consolidation.md` | `analysis/data-consolidation.md` | Geo Module - Data Consolidation Report | omonimo con contenuto diverso: `data-consolidation.md`; collisione di maiuscole nella destinazione; link in ingresso: 0 | proposto |
| `data-consolidation.md` | `analysis/data-consolidation.md` | Geo Module - Data Consolidation Report | omonimo con contenuto diverso: `data-consolidation.md`; collisione di maiuscole nella destinazione; link in ingresso: 0 | proposto |
| `duplicate-analysis.md` | `analysis/duplicate-analysis.md` | Geo Models Duplicate Analysis | link in ingresso: 0 | proposto |
| `duplicate-methods-analysis.md` | `analysis/duplicate-methods-analysis.md` | ANALISI METODI DUPLICATI - SUPER MUCCA EDITION | link in ingresso: 0 | proposto |
| `duplicate-relationship-methods.md` | `analysis/duplicate-relationship-methods.md` | Censimento Metodi Relazione Duplicati | link in ingresso: 0 | proposto |
| `duplicate_methods_report.md` | `analysis/duplicate_methods_report.md` | Report: Metodi con nome duplicato nei moduli e nei temi | link in ingresso: 0 | proposto |
| `elenco-relazioni-metodi-duplicate.md` | `analysis/elenco-relazioni-metodi-duplicate.md` | Elenco metodi che restituiscono relazioni duplicate | link in ingresso: 0 | proposto |
| `geo-models-domain-analysis.md` | `analysis/geo-models-domain-analysis.md` | Analisi dominio modelli Geo (app/Models) | link in ingresso: 3 | proposto |
| `metodi-duplicati-analisi.md` | `analysis/metodi-duplicati-analisi.md` | metodi duplicati analisi | stub (<200 caratteri); omonimo con contenuto diverso: `metodi_duplicati_analisi.md`; link in ingresso: 0 | proposto |
| `metodi-duplicati-report.md` | `analysis/metodi-duplicati-report.md` | Analisi Metodi Duplicati | link in ingresso: 0 | proposto |
| `metodi-relazione-duplicati.md` | `analysis/metodi-relazione-duplicati.md` | Metodi Relazione Duplicati | link in ingresso: 0 | proposto |
| `metodi_duplicati_analisi.md` | `analysis/METODI_DUPLICATI_ANALISI.md` | METODI DUPLICATI ANALISI | stub (<200 caratteri); omonimo con contenuto diverso: `metodi-duplicati-analisi.md`; collisione di maiuscole nella destinazione; link in ingresso: 0 | proposto |
| `metodi_duplicati_analisi.md` | `analysis/metodi_duplicati_analisi.md` | ANALISI METODI DUPLICATI - SUPER MUCCA EDITION | omonimo con contenuto diverso: `metodi-duplicati-analisi.md`; collisione di maiuscole nella destinazione; link in ingresso: 0 | proposto |
| `metodiuplicati-analisi.md` | `analysis/metodiuplicati-analisi.md` | metodiuplicati analisi | stub (<200 caratteri); nome corrotto o sospetto; link in ingresso: 0 | proposto |
| `model-analysis.md` | `analysis/model-analysis.md` | Geo Models Analysis: Address vs Place | identico anche a `models/model-analysis.md`; link in ingresso: 0 | proposto |
| `models-analysis.md` | `analysis/models-analysis.md` | Models Analysis - Geo Module | identico anche a `models/models-analysis.md`; link in ingresso: 0 | proposto |
| `modularity-audit-summary.md` | `analysis/modularity-audit-summary.md` | Audit di Modularità - Riepilogo Completo | link in ingresso: 0 | proposto |
| `modularity-audit-sumy.md` | `analysis/modularity-audit-sumy.md` | Audit di Modularità - Riepilogo Completo | nome corrotto o sospetto; link in ingresso: 0 | proposto |
| `modularity-hardcoded-names.md` | `analysis/modularity-hardcoded-names.md` | Regola Critica: Mai Hardcodare Nomi di Progetto nei Moduli Riutilizzabili | link in ingresso: 4 | proposto |
| `module-analysis-and-optimization-plan.md` | `analysis/module-analysis-and-optimization-plan.md` | Module Analysis and Optimization Plan | link in ingresso: 1 | proposto |
| `module-analysis-complete.md` | `analysis/module-analysis-complete.md` | Analisi Completa Modulo Geo - Factory, Seeder e Test | link in ingresso: 1 | proposto |
| `module-analysis.md` | `analysis/module-analysis.md` | Modulo Geo - Geolocalizzazione e Mappe | omonimo con contenuto diverso: `module_analysis.md`; link in ingresso: 0 | proposto |
| `module_analysis.md` | `analysis/module_analysis.md` | Modulo Geo - Geolocalizzazione e Mappe | omonimo con contenuto diverso: `module-analysis.md`; link in ingresso: 0 | proposto |
| `modules-analysis-and-optimization.md` | `analysis/modules-analysis-and-optimization.md` | Analisi e Ottimizzazioni Moduli Laraxot - nome progetto | link in ingresso: 0 | proposto |
| `modules-optimization-summary.md` | `analysis/modules-optimization-summary.md` | Riepilogo Analisi Ottimizzazione - Tutti i Moduli nome progetto | link in ingresso: 0 | proposto |
| `modules-optimization-sumy.md` | `analysis/modules-optimization-sumy.md` | Riepilogo Analisi Ottimizzazione - Tutti i Moduli nome progetto | nome corrotto o sospetto; link in ingresso: 0 | proposto |
| `optimization-analysis.md` | `analysis/optimization-analysis.md` | Analisi di Ottimizzazione - Modulo Geo | link in ingresso: 2 | proposto |
| `optimization-recommendations.md` | `wiki/_archive/duplicates/optimization-recommendations.md` | Raccomandazioni di Ottimizzazione - Modulo Geo | copia byte-identica di `optimization-recommendations.md`; link in ingresso: 0 | proposto |
| `optimization-sumy-report.md` | `analysis/optimization-sumy-report.md` | Report di Sintesi - Analisi e Ottimizzazioni Moduli | link in ingresso: 0 | proposto |
| `optimization-sumy-report.md` | `analysis/optimization-sumy-report.md` | Report di Sintesi - Analisi e Ottimizzazioni Moduli | nome corrotto o sospetto; link in ingresso: 0 | proposto |
| `optimization-recommendations.md` | `analysis/optimization-recommendations.md` | Raccomandazioni di Ottimizzazione - Modulo Geo | canonico delle copie byte-identiche; link in ingresso: 1 | proposto |
| `PERFORMANCE-OPTIMIZATION.md` | `analysis/PERFORMANCE-OPTIMIZATION.md` | Performance Optimization - Module Geo | omonimo con contenuto diverso: `performance-optimization.md`; collisione di maiuscole nella destinazione; link in ingresso: 0 | proposto |
| `performance-optimization.md` | `analysis/performance-optimization.md` | Performance Optimization - Module Geo | omonimo con contenuto diverso: `PERFORMANCE-OPTIMIZATION.md`; collisione di maiuscole nella destinazione; link in ingresso: 3 | proposto |
| `ponytail-audit.md` | `analysis/ponytail-audit-2026-07-02.md` | Ponytail-audit 2026-07-02: Geo module findings | link in ingresso: 0 | proposto |
| `ponytail-audit-over-engineering.md` | `analysis/ponytail-audit-over-engineering.md` | Ponytail audit - Geo (over-engineering) | link in ingresso: 2 | proposto |
| `ponytail-audit-plan.md` | `analysis/ponytail-audit-plan.md` | Ponytail audit - planning | link in ingresso: 4 | proposto |
| `ponytail-audit-report.md` | `analysis/ponytail-audit-report.md` | Ponytail audit - report | link in ingresso: 2 | proposto |
| `ponytail-audit.md` | `analysis/ponytail-audit.md` | Ponytail-audit 2026-07-02: Geo module findings | link in ingresso: 0 | proposto |
| `redundancy-analysis.md` | `analysis/redundancy-analysis.md` | redundancy analysis | canonico delle copie byte-identiche; stub (<200 caratteri); link in ingresso: 0 | proposto |
| `redundancy-audit.md` | `analysis/redundancy-audit-2026-05-21.md` | Geo redundancy audit 2026-05-21 | link in ingresso: 0 | proposto |
| `redundancy-audit.md` | `analysis/redundancy-audit.md` | Geo redundancy audit 2026-05-21 | link in ingresso: 0 | proposto |
| `redundancy-report.md` | `analysis/redundancy-report.md` | Redundancy Report - Geo Module | omonimo con contenuto diverso: `redundancy_report.md`; link in ingresso: 0 | proposto |
| `redundancy_analysis.md` | `analysis/REDUNDANCY_ANALYSIS.md` | REDUNDANCY ANALYSIS | stub (<200 caratteri); omonimo con contenuto diverso: `redundancy-analysis.md`; link in ingresso: 0 | proposto |
| `redundancy_analysis.md` | `wiki/_archive/duplicates/redundancy_analysis.md` | redundancy analysis | copia byte-identica di `redundancy-analysis.md`; stub (<200 caratteri); link in ingresso: 0 | proposto |
| `redundancy_report.md` | `analysis/redundancy_report.md` | Analisi di Codice Ridondante | omonimo con contenuto diverso: `redundancy-report.md`; link in ingresso: 0 | proposto |
| `relationship-methods-duplicate-list.md` | `analysis/relationship-methods-duplicate-list.md` | Elenco metodi relazione duplicate | canonico delle copie byte-identiche; link in ingresso: 0 | proposto |
| `relationship-methods-duplicate-list.md` | `analysis/relationship-methods-duplicate-list.md` | Elenco metodi relazione duplicate | omonimo con contenuto diverso: `relationship-methods-duplicate-list.md`; link in ingresso: 0 | proposto |
| `relationship-methods-duplicate-list.md` | `wiki/_archive/duplicates/relationship-methods-duplicate-list.md` | Elenco metodi relazione duplicate | copia byte-identica di `relationship-methods-duplicate-list.md`; link in ingresso: 0 | proposto |
| `relazioni-duplicati.md` | `analysis/relazioni-duplicati.md` | Elenco Metodi di Relazione Duplicati | link in ingresso: 0 | proposto |
| `unified-comune-model-analysis.md` | `analysis/unified-comune-model-analysis.md` | Analisi: Unificazione Modelli Geografici in Comune | canonico delle copie byte-identiche; link in ingresso: 3 | proposto |
| `unified-comune-model.md` | `analysis/unified-comune-model.md` | unified comune model | stub (<200 caratteri); link in ingresso: 0 | proposto |
| `unified-comune-model-analysis.md` | `wiki/_archive/duplicates/unified-comune-model-analysis.md` | Analisi: Unificazione Modelli Geografici in Comune | copia byte-identica di `unified-comune-model-analysis.md`; link in ingresso: 0 | proposto |

## Gruppo G: Provider geocoding e integrazioni (23)

Motivo del gruppo: integrazione con servizio esterno: casa naturale integrations/. Stato di tutte le righe: `proposto`.

| Vecchio | Nuovo proposto | Scopo | Nota | Stato |
|---|---|---|---|---|
| `farmshops-analysis.md` | `integrations/farmshops-analysis.md` | ANALISI PROGETTO FARMSHOPS.EU | link in ingresso: 0 | proposto |
| `farmshops-integration-analysis.md` | `integrations/farmshops-integration-analysis.md` | Farmshops.eu Integration Analysis | link in ingresso: 1 | proposto |
| `farmshops-integration.md` | `integrations/farmshops-integration.md` | FARMSHOPS.EU - INTEGRATION GUIDE | link in ingresso: 1 | proposto |
| `here-com-integration.md` | `integrations/here-com-integration.md` | here_com | stub (<200 caratteri); link in ingresso: 0 | proposto |
| `here-com.md` | `wiki/_archive/duplicates/here-com.md` | here com | copia byte-identica di `here_com.md`; stub (<200 caratteri); link in ingresso: 0 | proposto |
| `here-integration.md` | `integrations/here-integration.md` | here | link in ingresso: 0 | proposto |
| `here.md` | `integrations/here.md` | here | link in ingresso: 3 | proposto |
| `here_com.md` | `integrations/here_com.md` | here com | canonico delle copie byte-identiche; stub (<200 caratteri); link in ingresso: 3 | proposto |
| `link2-integration.md` | `integrations/link2-integration.md` | link2 | link in ingresso: 0 | proposto |
| `link2.md` | `integrations/link2.md` | link2 | stub (<200 caratteri); link in ingresso: 3 | proposto |
| `link3-integration.md` | `integrations/link3-integration.md` | link3 | link in ingresso: 0 | proposto |
| `link3.md` | `integrations/link3.md` | link3 | stub (<200 caratteri); link in ingresso: 3 | proposto |
| `mappe-integrazione.md` | `integrations/mappe-integrazione.md` | Integrazione Mappe - Geo Module | link in ingresso: 0 | proposto |
| `mappe-solo-gratuite.md` | `integrations/mappe-solo-gratuite.md` | Regola Critica: Solo Servizi Mappe Gratuiti | link in ingresso: 0 | proposto |
| `research-farmshops-architecture.md` | `integrations/research-farmshops-architecture.md` | Research: farmshops.eu Architecture Study | link in ingresso: 0 | proposto |
| `squire-integration.md` | `integrations/squire-integration-1.md` | Integrazione con Squire per dati geografici | nome corrotto o sospetto; link in ingresso: 0 | proposto |
| `squire-integration.md` | `integrations/squire-integration.md` | Integrazione con Squire per dati geografici | canonico delle copie byte-identiche; link in ingresso: 12 | proposto |
| `squire-integration.md` | `wiki/_archive/duplicates/squire-integration.md` | Integrazione con Squire per dati geografici | copia byte-identica di `squire-integration.md`; link in ingresso: 0 | proposto |
| `tips-and-links-integration.md` | `integrations/tips-and-links-integration.md` | tips_and_links | link in ingresso: 0 | proposto |
| `tips-and-links.md` | `integrations/tips-and-links.md` | tips and links | stub (<200 caratteri); omonimo con contenuto diverso: `tips_and_links.md`; link in ingresso: 0 | proposto |
| `tips_and_links.md` | `integrations/tips_and_links.md` | tips and links | omonimo con contenuto diverso: `tips-and-links.md`; link in ingresso: 3 | proposto |
| `tomtom-com.md` | `integrations/tomtom-com.md` | tomtom com | stub (<200 caratteri); omonimo con contenuto diverso: `tomtom_com.md`; link in ingresso: 0 | proposto |
| `tomtom_com.md` | `integrations/tomtom_com.md` | tomtom com | stub (<200 caratteri); omonimo con contenuto diverso: `tomtom-com.md`; link in ingresso: 3 | proposto |

## Gruppo H: Strumenti AI, MCP e agenti (18)

Motivo del gruppo: strumenti agente: casa naturale ai/ (mcp/ per MCP). Stato di tutte le righe: `proposto`.

| Vecchio | Nuovo proposto | Scopo | Nota | Stato |
|---|---|---|---|---|
| `AGENT_GUIDE.md` | `ai/AGENT_GUIDE.md` | AGENT GUIDE | stub (<200 caratteri); omonimo con contenuto diverso: `agent_guide.md`; collisione di maiuscole nella destinazione; link in ingresso: 0 | proposto |
| `agent_guide.md` | `ai/agent_guide.md` | agent guide | identico anche a `raw/root-import/agent-guide.md`; stub (<200 caratteri); omonimo con contenuto diverso: `AGENT_GUIDE.md`; collisione di maiuscole nella destinazione; link in ingresso: 0 | proposto |
| `ai-methodologies.md` | `ai/ai-methodologies.md` | ai methodologies | stub (<200 caratteri); link in ingresso: 0 | proposto |
| `mcp-server-recommended-uppercase.md` | `ai/mcp-server-recommended-uppercase.md` | mcp server recommended uppercase | stub (<200 caratteri); omonimo con contenuto diverso: `mcp_server_recommended.md`; link in ingresso: 0 | proposto |
| `mcp-server-recommended.md` | `ai/mcp-server-recommended.md` | mcp server recommended | stub (<200 caratteri); omonimo con contenuto diverso: `mcp_server_recommended.md`; link in ingresso: 0 | proposto |
| `mcp-tools-integration.md` | `ai/mcp-tools-integration.md` | MCP Tools Integration - Geo Module | canonico delle copie byte-identiche; link in ingresso: 0 | proposto |
| `mcp_server_recommended.md` | `ai/mcp_server_recommended.md` | MCP Server Consigliati per il Modulo Geo | omonimo con contenuto diverso: `mcp-server-recommended.md`; collisione di maiuscole nella destinazione; link in ingresso: 1 | proposto |
| `mcp_server_recommended.md` | `ai/mcp_server_recommended.md` | MCP Server Consigliati per il Modulo Geo | omonimo con contenuto diverso: `mcp-server-recommended.md`; collisione di maiuscole nella destinazione; link in ingresso: 0 | proposto |
| `mcp_server_recommended.md` | `ai/mcp_server_recommended.md` | MCP Server Consigliati per il Modulo Geo | omonimo con contenuto diverso: `mcp-server-recommended-uppercase.md`; link in ingresso: 0 | proposto |
| `mcp_tools_integration.md` | `ai/mcp_tools_integration.md` | MCP Tools Integration - Geo Module | omonimo con contenuto diverso: `mcp-tools-integration.md`; link in ingresso: 0 | proposto |
| `mcp_tools_integration.md` | `wiki/_archive/duplicates/mcp_tools_integration.md` | MCP Tools Integration - Geo Module | copia byte-identica di `mcp-tools-integration.md`; link in ingresso: 0 | proposto |
| `ON-DEMAND-PATTERN.md` | `ai/ON-DEMAND-PATTERN.md` | On-Demand Pattern - Module Geo | omonimo con contenuto diverso: `on-demand-pattern.md`; collisione di maiuscole nella destinazione; link in ingresso: 2 | proposto |
| `on-demand-pattern.md` | `ai/on-demand-pattern.md` | On-Demand Pattern - Module Geo | omonimo con contenuto diverso: `ON-DEMAND-PATTERN.md`; collisione di maiuscole nella destinazione; link in ingresso: 0 | proposto |
| `QMD-SETUP.md` | `ai/QMD-SETUP.md` | QMD SETUP | stub (<200 caratteri); omonimo con contenuto diverso: `qmd-setup.md`; collisione di maiuscole nella destinazione; link in ingresso: 2 | proposto |
| `qmd-setup.md` | `ai/qmd-setup.md` | qmd setup | stub (<200 caratteri); omonimo con contenuto diverso: `QMD-SETUP.md`; collisione di maiuscole nella destinazione; link in ingresso: 0 | proposto |
| `visual-tools.md` | `ai/visual-tools.md` | Visual Regression & Documentation Tool (Playwright) | link in ingresso: 0 | proposto |
| `windsurf-enums.md` | `ai/windsurf-enums.md` | Regole per gli Enum nel Modulo Geo (Windsurf) | link in ingresso: 0 | proposto |
| `windsurf.md` | `ai/windsurf.md` | Entità Geografiche - Windsurf | link in ingresso: 0 | proposto |

## Gruppo I: Azioni e logica applicativa (10)

Motivo del gruppo: Actions/cast: casa naturale actions/. Stato di tutte le righe: `proposto`.

| Vecchio | Nuovo proposto | Scopo | Nota | Stato |
|---|---|---|---|---|
| `bulk-coordinate-updates.md` | `actions/bulk-coordinate-updates.md` | Bulk Coordinate Updates | link in ingresso: 1 | proposto |
| `cast-actions-centralized.md` | `actions/cast-actions-centralized.md` | Azioni Cast Centralizzate - Regola di Progetto | link in ingresso: 0 | proposto |
| `casting-actions-usage.md` | `actions/casting-actions-usage.md` | Uso delle Azioni di Cast Xot | link in ingresso: 1 | proposto |
| `geo-actions-sumy.md` | `actions/geo-actions-sumy.md` | Geo Actions Summary | link in ingresso: 0 | proposto |
| `geo-actions-sumy.md` | `actions/geo-actions-sumy.md` | Geo Actions Summary | nome corrotto o sospetto; link in ingresso: 0 | proposto |
| `geo-actions.md` | `actions/geo-actions.md` | Geo Actions Architecture | link in ingresso: 0 | proposto |
| `queueable-action-testing.md` | `actions/queueable-action-testing.md` | Testare le QueueableAction: convenzione di chiamata | link in ingresso: 0 | proposto |
| `queueable-actions.md` | `actions/queueable-actions.md` | Queueable Actions - Geo Module Doctrine | link in ingresso: 0 | proposto |
| `update-coordinates-bulk-action.md` | `actions/update-coordinates-bulk-action.md` | UpdateCoordinatesBulkAction - Azione Riutilizzabile per Aggiornamento Coord | link in ingresso: 0 | proposto |
| `update-coordinates-refactoring-completed.md` | `actions/update-coordinates-refactoring-completed.md` | Refactoring Update Coordinates Bulk Action | link in ingresso: 0 | proposto |

## Gruppo J: Modello indirizzo, comuni, Sushi e JSON (127)

Motivo del gruppo: modello dati geografico: casa naturale models/. Stato di tutte le righe: `proposto`.

| Vecchio | Nuovo proposto | Scopo | Nota | Stato |
|---|---|---|---|---|
| `address-column-implementation-complete.md` | `models/address-column-implementation-complete.md` | AddressColumn Implementation Complete | link in ingresso: 0 | proposto |
| `address-column-implementation.md` | `models/address-column-implementation.md` | AddressColumn Implementation Plan | link in ingresso: 1 | proposto |
| `address-implementation.md` | `models/address-implementation.md` | Implementazione del Modello Address | canonico delle copie byte-identiche; link in ingresso: 14 | proposto |
| `address-item-enum-guide.md` | `models/address-item-enum-guide.md` | AddressItemEnum - Comprehensive Guide | link in ingresso: 0 | proposto |
| `address-migration-guide.md` | `wiki/_archive/duplicates/address-migration-guide.md` | Guida alla Migrazione del Modello Address | copia byte-identica di `address-migration-guide.md`; link in ingresso: 0 | proposto |
| `address-migration.md` | `models/address-migration.md` | address migration | stub (<200 caratteri); link in ingresso: 0 | proposto |
| `address-model-italian.md` | `models/address-model-italian.md` | Modello Address per Indirizzi Italiani | canonico delle copie byte-identiche; link in ingresso: 3 | proposto |
| `address-relationships.md` | `models/address-relationships.md` | Relazioni del Modello Address | canonico delle copie byte-identiche; link in ingresso: 0 | proposto |
| `address-translation-fixes-.md` | `models/address-translation-fixes-.md` | Correzioni Traduzioni Address - Gennaio 2025 | omonimo con contenuto diverso: `address-translation-fixes.md`; link in ingresso: 0 | proposto |
| `address-translation-fixes.md` | `models/address-translation-fixes.md` | Correzioni Traduzioni Address - Gennaio 2025 | nome corrotto o sospetto; link in ingresso: 0 | proposto |
| `address-translation-fixes-1.md` | `models/address-translation-fixes-1.md` | Correzioni Traduzioni Address - Gennaio 2025 | nome corrotto o sospetto; link in ingresso: 0 | proposto |
| `address-translation-fixes.md` | `models/address-translation-fixes.md` | Correzioni Traduzioni Address - Gennaio 2025 | omonimo con contenuto diverso: `address-translation-fixes-.md`; link in ingresso: 1 | proposto |
| `address-translationes.md` | `models/address-translationes.md` | Correzioni Traduzioni Address - Gennaio 2025 | nome corrotto o sospetto; link in ingresso: 0 | proposto |
| `address-implementation.md` | `wiki/_archive/duplicates/address-implementation.md` | Implementazione del Modello Address | copia byte-identica di `address-implementation.md`; link in ingresso: 0 | proposto |
| `address-migration-guide.md` | `models/address-migration-guide.md` | Guida alla Migrazione del Modello Address | canonico delle copie byte-identiche; link in ingresso: 1 | proposto |
| `address-model-italian.md` | `wiki/_archive/duplicates/address-model-italian.md` | Modello Address per Indirizzi Italiani | copia byte-identica di `address-model-italian.md`; link in ingresso: 0 | proposto |
| `address-relationships.md` | `wiki/_archive/duplicates/address-relationships.md` | Relazioni del Modello Address | copia byte-identica di `address-relationships.md`; link in ingresso: 0 | proposto |
| `addressitemenum-translations-complete.md` | `models/addressitemenum-translations-complete.md` | AddressItemEnum Translations - Complete Implementation | link in ingresso: 0 | proposto |
| `complete-models-factory-seeder.md` | `models/complete-models-factory-seeder.md` | complete models factory seeder | stub (<200 caratteri); link in ingresso: 0 | proposto |
| `comune-implementation.md` | `models/comune-implementation.md` | Implementazione del Modello Comune | canonico delle copie byte-identiche; link in ingresso: 0 | proposto |
| `comune-model.md` | `models/comune-model.md` | Modello Comune | canonico delle copie byte-identiche; link in ingresso: 14 | proposto |
| `comune-sushi-analisi.md` | `models/comune-sushi-analisi.md` | Analisi: Comune.php come modello Laravel Sushi | canonico delle copie byte-identiche; link in ingresso: 11 | proposto |
| `comune-sushi-analysis.md` | `models/comune-sushi-analysis.md` | Analisi: Comune.php come modello Laravel Sushi | link in ingresso: 1 | proposto |
| `comune-sushi-conversion.md` | `models/comune-sushi-conversion.md` | Analisi: Conversione del Modello Comune a Laravel Sushi | canonico delle copie byte-identiche; link in ingresso: 9 | proposto |
| `comune-sushi-implementation.md` | `models/comune-sushi-implementation.md` | Implementazione Sushi per il Modello Comune | nome corrotto o sospetto; link in ingresso: 0 | proposto |
| `comune-sushi-implementation.md` | `models/comune-sushi-implementation.md` | comune sushi implementation | stub (<200 caratteri); omonimo con contenuto diverso: `comune-sushi-implementation.md`; link in ingresso: 3 | proposto |
| `comune-sushi-implementazione.md` | `models/comune-sushi-implementazione.md` | Implementazione di Comune.php con Laravel Sushi | canonico delle copie byte-identiche; link in ingresso: 12 | proposto |
| `comune-unification-analysis.md` | `models/comune-unification-analysis.md` | Analisi: Unificazione dei modelli geografici in Comune.php | link in ingresso: 0 | proposto |
| `comune-unificazione-analisi.md` | `models/comune-unificazione-analisi.md` | Analisi: Unificazione dei modelli geografici in Comune.php | canonico delle copie byte-identiche; link in ingresso: 14 | proposto |
| `comune-unificazione-analysis.md` | `models/comune-unificazione-analysis.md` | comune unificazione analysis | stub (<200 caratteri); link in ingresso: 0 | proposto |
| `comune-implementation.md` | `wiki/_archive/duplicates/comune-implementation.md` | Implementazione del Modello Comune | copia byte-identica di `comune-implementation.md`; link in ingresso: 0 | proposto |
| `comune-model.md` | `wiki/_archive/duplicates/comune-model.md` | Modello Comune | copia byte-identica di `comune-model.md`; link in ingresso: 0 | proposto |
| `comune-sushi-analisi.md` | `wiki/_archive/duplicates/comune-sushi-analisi.md` | Analisi: Comune.php come modello Laravel Sushi | copia byte-identica di `comune-sushi-analisi.md`; link in ingresso: 0 | proposto |
| `comune-sushi-conversion.md` | `wiki/_archive/duplicates/comune-sushi-conversion.md` | Analisi: Conversione del Modello Comune a Laravel Sushi | copia byte-identica di `comune-sushi-conversion.md`; link in ingresso: 0 | proposto |
| `comune-sushi-implementation.md` | `models/comune-sushi-implementation.md` | Implementazione Sushi per il Modello Comune | omonimo con contenuto diverso: `comune-sushi-implementation.md`; link in ingresso: 0 | proposto |
| `comune-sushi-implementazione.md` | `wiki/_archive/duplicates/comune-sushi-implementazione.md` | Implementazione di Comune.php con Laravel Sushi | copia byte-identica di `comune-sushi-implementazione.md`; link in ingresso: 0 | proposto |
| `comune-unificazione-analisi.md` | `wiki/_archive/duplicates/comune-unificazione-analisi.md` | Analisi: Unificazione dei modelli geografici in Comune.php | copia byte-identica di `comune-unificazione-analisi.md`; link in ingresso: 3 | proposto |
| `comuni-json-usage.md` | `models/comuni-json-usage.md` | Using comuni.json for Location Data | canonico delle copie byte-identiche; link in ingresso: 6 | proposto |
| `comuni-json-usage.md` | `wiki/_archive/duplicates/comuni-json-usage.md` | Using comuni.json for Location Data | copia byte-identica di `comuni-json-usage.md`; link in ingresso: 0 | proposto |
| `consolidamento-modelli-geografici.md` | `models/consolidamento-modelli-geografici.md` | Analisi del Consolidamento dei Modelli Geografici | canonico delle copie byte-identiche; link in ingresso: 12 | proposto |
| `consolidamento-modelli-geografici.md` | `wiki/_archive/duplicates/consolidamento-modelli-geografici.md` | Analisi del Consolidamento dei Modelli Geografici | copia byte-identica di `consolidamento-modelli-geografici.md`; link in ingresso: 3 | proposto |
| `database-population-guide.md` | `models/database-population-guide.md` | Guida al Popolamento Database - Laraxot nome progetto | link in ingresso: 0 | proposto |
| `database-seeding.md` | `models/database-seeding.md` | Database Seeding - Moduli nome modulo e nome progetto | link in ingresso: 1 | proposto |
| `databases.md` | `models/databases.md` | databases | stub (<200 caratteri); link in ingresso: 3 | proposto |
| `enums-implementation.md` | `models/enums-implementation.md` | Implementazione degli Enum nel Modulo Geo | canonico delle copie byte-identiche; link in ingresso: 1 | proposto |
| `enums.md` | `models/enums.md` | Regole per gli Enum nel Modulo Geo | link in ingresso: 0 | proposto |
| `enums-implementation.md` | `wiki/_archive/duplicates/enums-implementation.md` | Implementazione degli Enum nel Modulo Geo | copia byte-identica di `enums-implementation.md`; link in ingresso: 0 | proposto |
| `factory-creation-geo-module.md` | `models/factory-creation-geo-module.md` | Factory Creation - Geo Module | link in ingresso: 1 | proposto |
| `factory-seeder-consolidated.md` | `models/factory-seeder-consolidated.md` | Factory e Seeder Consolidati - Progetto nome progetto | link in ingresso: 0 | proposto |
| `geo-entities.md` | `wiki/_archive/duplicates/geo-entities.md` | Entità Geografiche | copia byte-identica di `geo-entities.md`; link in ingresso: 2 | proposto |
| `geo-json-model.md` | `models/geo-json-model.md` | Modello GeoJsonModel (ispirato a Squire) per Laravel | nome corrotto o sospetto; link in ingresso: 0 | proposto |
| `geo-json-model-1.md` | `models/geo-json-model-1.md` | Modello GeoJsonModel (ispirato a Squire) per Laravel | nome corrotto o sospetto; link in ingresso: 0 | proposto |
| `geo-json-model.md` | `models/geo-json-model.md` | geo json model | stub (<200 caratteri); omonimo con contenuto diverso: `geo-json-model.md`; link in ingresso: 33 | proposto |
| `geo-json-vs-sushi-comparison.md` | `models/geo-json-vs-sushi-comparison.md` | GeoJsonModel vs Laravel Sushi: Analisi e Confronto | canonico delle copie byte-identiche; link in ingresso: 9 | proposto |
| `geo-sushi-comparison-1.md` | `models/geo-sushi-comparison-1.md` | Confronto: GeoJsonModel (readonly JSON) vs Laravel Sushi | nome corrotto o sospetto; link in ingresso: 0 | proposto |
| `geo-sushi-comparison.md` | `models/geo-sushi-comparison.md` | Confronto: GeoJsonModel (readonly JSON) vs Laravel Sushi | canonico delle copie byte-identiche; link in ingresso: 19 | proposto |
| `geo-entities.md` | `models/geo-entities.md` | Entità Geografiche | canonico delle copie byte-identiche; link in ingresso: 16 | proposto |
| `geo-json-model.md` | `models/geo-json-model.md` | Modello GeoJsonModel (ispirato a Squire) per Laravel | omonimo con contenuto diverso: `geo-json-model.md`; link in ingresso: 3 | proposto |
| `geo-json-vs-sushi-comparison.md` | `wiki/_archive/duplicates/geo-json-vs-sushi-comparison.md` | GeoJsonModel vs Laravel Sushi: Analisi e Confronto | copia byte-identica di `geo-json-vs-sushi-comparison.md`; link in ingresso: 0 | proposto |
| `geo-sushi-comparison.md` | `wiki/_archive/duplicates/geo-sushi-comparison.md` | Confronto: GeoJsonModel (readonly JSON) vs Laravel Sushi | copia byte-identica di `geo-sushi-comparison.md`; link in ingresso: 0 | proposto |
| `geographic-data-management-compendium.md` | `models/geographic-data-management-compendium.md` | Compendio sulla Gestione dei Dati Geografici in main module | link in ingresso: 0 | proposto |
| `geographic-models-consolidation.md` | `models/geographic-models-consolidation.md` | Analisi del Consolidamento dei Modelli Geografici | link in ingresso: 0 | proposto |
| `geojson-model-vs-sushi.md` | `models/geojson-model-vs-sushi.md` | Analisi Comparativa: GeoJsonModel vs Laravel Sushi | omonimo con contenuto diverso: `geojsonmodel-vs-sushi.md`; link in ingresso: 0 | proposto |
| `geojson-vs-sushi-comparison.md` | `models/geojson-vs-sushi-comparison.md` | GeoJsonModel vs Laravel Sushi: Analisi e Confronto | omonimo con contenuto diverso: `geo-json-vs-sushi-comparison.md`; link in ingresso: 0 | proposto |
| `geojsonmodel-vs-sushi.md` | `models/geojsonmodel-vs-sushi.md` | Analisi Comparativa: GeoJsonModel vs Laravel Sushi | canonico delle copie byte-identiche; link in ingresso: 9 | proposto |
| `geojsonmodel-vs-sushi.md` | `wiki/_archive/duplicates/geojsonmodel-vs-sushi.md` | Analisi Comparativa: GeoJsonModel vs Laravel Sushi | copia byte-identica di `geojsonmodel-vs-sushi.md`; link in ingresso: 0 | proposto |
| `gestione-dati-geografici-compendio.md` | `models/gestione-dati-geografici-compendio.md` | Compendio sulla Gestione dei Dati Geografici in main module | canonico delle copie byte-identiche; link in ingresso: 3 | proposto |
| `gestione-dati-geografici-compendio.md` | `wiki/_archive/duplicates/gestione-dati-geografici-compendio.md` | Compendio sulla Gestione dei Dati Geografici in main module | copia byte-identica di `gestione-dati-geografici-compendio.md`; link in ingresso: 0 | proposto |
| `gestioneati-geografici-compendio.md` | `models/gestioneati-geografici-compendio.md` | gestioneati geografici compendio | stub (<200 caratteri); nome corrotto o sospetto; link in ingresso: 0 | proposto |
| `has-address-trait.md` | `models/has-address-trait.md` | Trait HasAddress | canonico delle copie byte-identiche; link in ingresso: 3 | proposto |
| `has-address-trait.md` | `wiki/_archive/duplicates/has-address-trait.md` | Trait HasAddress | copia byte-identica di `has-address-trait.md`; link in ingresso: 0 | proposto |
| `json-database.md` | `models/json-database.md` | JSON come Database per Dati Geografici | canonico delle copie byte-identiche; link in ingresso: 11 | proposto |
| `json-usage.md` | `models/json-usage-1.md` | Utilizzo del file JSON dei comuni | nome corrotto o sospetto; link in ingresso: 0 | proposto |
| `json-usage.md` | `models/json-usage.md` | Utilizzo del file JSON dei comuni | canonico delle copie byte-identiche; link in ingresso: 3 | proposto |
| `json-database.md` | `wiki/_archive/duplicates/json-database.md` | JSON come Database per Dati Geografici | copia byte-identica di `json-database.md`; link in ingresso: 0 | proposto |
| `json-usage.md` | `wiki/_archive/duplicates/json-usage.md` | Utilizzo del file JSON dei comuni | copia byte-identica di `json-usage.md`; link in ingresso: 0 | proposto |
| `jsonatabase.md` | `models/jsonatabase.md` | jsonatabase | stub (<200 caratteri); nome corrotto o sospetto; link in ingresso: 0 | proposto |
| `laravel-sushi-analysis.md` | `models/laravel-sushi-analysis.md` | Laravel Sushi: Analisi Approfondita | canonico delle copie byte-identiche; link in ingresso: 11 | proposto |
| `laravel-sushi-guide.md` | `models/laravel-sushi-guide.md` | Laravel Sushi: Guida Completa | canonico delle copie byte-identiche; link in ingresso: 0 | proposto |
| `laravel-sushi.md` | `models/laravel-sushi.md` | laravel sushi | stub (<200 caratteri); link in ingresso: 0 | proposto |
| `laravel-sushi-analysis.md` | `wiki/_archive/duplicates/laravel-sushi-analysis.md` | Laravel Sushi: Analisi Approfondita | copia byte-identica di `laravel-sushi-analysis.md`; link in ingresso: 0 | proposto |
| `laravel-sushi-guide.md` | `wiki/_archive/duplicates/laravel-sushi-guide.md` | Laravel Sushi: Guida Completa | copia byte-identica di `laravel-sushi-guide.md`; link in ingresso: 0 | proposto |
| `migration-guide.md` | `models/migration-guide.md` | Migration Guide: Moving from main module to Geo Module | canonico delle copie byte-identiche; link in ingresso: 7 | proposto |
| `migration-morphs-strategy.md` | `models/migration-morphs-strategy.md` | Strategia Migrazioni e Morphs Polymorphic - nome progetto | link in ingresso: 0 | proposto |
| `migration.md` | `models/migration.md` | migration | stub (<200 caratteri); link in ingresso: 0 | proposto |
| `migration-guide.md` | `wiki/_archive/duplicates/migration-guide.md` | Migration Guide: Moving from main module to Geo Module | copia byte-identica di `migration-guide.md`; link in ingresso: 0 | proposto |
| `missing-factories-audit.md` | `models/missing-factories-audit.md` | Factory Mancanti - Modulo Geo | link in ingresso: 0 | proposto |
| `model-classification.md` | `models/model-classification.md` | Geo Module - Model Classification | destinazione gia occupata da un file IDENTICO: la copia in radice e superflua; identico anche a `models/model-classification.md`; link in ingresso: 0 | proposto |
| `model-factory-seeder-audit.md` | `models/model-factory-seeder-audit.md` | Model/Factory/Seeder Audit | destinazione gia occupata da un file IDENTICO: la copia in radice e superflua; identico anche a `models/model-factory-seeder-audit.md`; link in ingresso: 0 | proposto |
| `model-inheritance-pattern.md` | `models/model-inheritance-pattern.md` | Principio di Ereditarietà nei Modelli | destinazione gia occupata da un file IDENTICO: la copia in radice e superflua; canonico delle copie byte-identiche; identico anche a `models/model-inheritance-pattern.md`; link in ingresso: 0 | proposto |
| `model-inheritance.md` | `models/model-inheritance.md` | model inheritance | destinazione gia occupata da un file IDENTICO: la copia in radice e superflua; identico anche a `models/model-inheritance.md`; stub (<200 caratteri); link in ingresso: 0 | proposto |
| `model-testing-philosophy.md` | `models/model-testing-philosophy.md` | Filosofia dei Test: Modelli "Slim" - NO Test Inutili | destinazione gia occupata da un file IDENTICO: la copia in radice e superflua; identico anche a `models/model-testing-philosophy.md`; link in ingresso: 3 | proposto |
| `model-inheritance-pattern.md` | `wiki/_archive/duplicates/model-inheritance-pattern.md` | Principio di Ereditarietà nei Modelli | copia byte-identica di `model-inheritance-pattern.md`; identico anche a `models/model-inheritance-pattern.md`; link in ingresso: 0 | proposto |
| `modelli-factory-seeder-analisi.md` | `wiki/_archive/duplicates/modelli-factory-seeder-analisi.md` | Analisi Modelli, Factory e Seeder - Modulo Geo | copia byte-identica di `modelli-factory-seeder-analisi.md`; link in ingresso: 0 | proposto |
| `modelli-factory-seeder-analisi.md` | `models/modelli-factory-seeder-analisi.md` | Analisi Modelli, Factory e Seeder - Modulo Geo | canonico delle copie byte-identiche; link in ingresso: 1 | proposto |
| `models-factory-seeder-analysis.md` | `models/models-factory-seeder-analysis.md` | Analisi Modelli, Factory e Seeder - Modulo Geo | DESTINAZIONE GIA OCCUPATA da un file diverso: confrontare prima di spostare; link in ingresso: 0 | proposto |
| `models-migrations-status.md` | `models/models-migrations-status.md` | Geo - Stato Modelli / Migration / Seeder / Factory | destinazione gia occupata da un file IDENTICO: la copia in radice e superflua; identico anche a `models/models-migrations-status.md`; link in ingresso: 0 | proposto |
| `modules-factory-seeder-analysis.md` | `models/modules-factory-seeder-analysis.md` | Complete Modules Factory & Seeder Analysis | link in ingresso: 0 | proposto |
| `modules-factory-seeder.md` | `models/modules-factory-seeder.md` | Analisi Completa Modelli, Factory e Seeder - Sistema nome progetto | link in ingresso: 0 | proposto |
| `morphs-relationship-patterns.md` | `models/morphs-relationship-patterns.md` | Pattern di Relazioni Polimorfiche nell'Ecosistema main module | canonico delle copie byte-identiche; link in ingresso: 5 | proposto |
| `morphs-relationships.md` | `models/morphs-relationships.md` | morphs relationships | stub (<200 caratteri); link in ingresso: 0 | proposto |
| `morphs-relationship-patterns.md` | `wiki/_archive/duplicates/morphs-relationship-patterns.md` | Pattern di Relazioni Polimorfiche nell'Ecosistema main module | copia byte-identica di `morphs-relationship-patterns.md`; link in ingresso: 0 | proposto |
| `place-address-schemaorg.md` | `models/place-address-schemaorg.md` | Place, Address e la separazione Regione/Provincia negli indirizzi italiani | canonico delle copie byte-identiche; link in ingresso: 3 | proposto |
| `place-address-schemaorg.md` | `wiki/_archive/duplicates/place-address-schemaorg.md` | Place, Address e la separazione Regione/Provincia negli indirizzi italiani | copia byte-identica di `place-address-schemaorg.md`; link in ingresso: 0 | proposto |
| `poligon.md` | `models/poligon.md` | poligon | stub (<200 caratteri); link in ingresso: 3 | proposto |
| `polygon-integration.md` | `models/polygon-integration.md` | poligon | link in ingresso: 1 | proposto |
| `polygon-mysql-integration.md` | `models/polygon-mysql-integration.md` | polygon_mysql | link in ingresso: 0 | proposto |
| `polygon-mysql.md` | `models/polygon-mysql.md` | polygon mysql | stub (<200 caratteri); omonimo con contenuto diverso: `polygon_mysql.md`; link in ingresso: 0 | proposto |
| `polygon.md` | `models/polygon.md` | polygon | link in ingresso: 0 | proposto |
| `polygon_mysql.md` | `models/polygon_mysql.md` | polygon mysql | omonimo con contenuto diverso: `polygon-mysql.md`; link in ingresso: 3 | proposto |
| `principi-migrazioni-laraxot-uuid-polimorfismo.md` | `models/principi-migrazioni-laraxot-uuid-polimorfismo.md` | principi migrazioni laraxot uuid polimorfismo | stub (<200 caratteri); link in ingresso: 0 | proposto |
| `refactoring-bashscriptsatabase-seeding.md` | `models/refactoring-bashscriptsatabase-seeding.md` | Refactoring Bashscripts Database Seeding - Rimozione Riferimenti Specifici | nome corrotto o sospetto; link in ingresso: 0 | proposto |
| `structure.md` | `models/structure.md` | Modulo Geo | link in ingresso: 9 | proposto |
| `sushi-command.md` | `models/sushi-command.md` | sushi command | canonico delle copie byte-identiche; stub (<200 caratteri); link in ingresso: 4 | proposto |
| `sushi-configuration.md` | `models/sushi-configuration.md` | Configurazione Sushi | canonico delle copie byte-identiche; link in ingresso: 2 | proposto |
| `sushi-implementation-analysis.md` | `models/sushi-implementation-analysis.md` | Analisi Implementazione Comune con Laravel Sushi | canonico delle copie byte-identiche; link in ingresso: 6 | proposto |
| `sushi-implementation-guide.md` | `models/sushi-implementation-guide.md` | Sushi Implementation for Comune Model | canonico delle copie byte-identiche; link in ingresso: 0 | proposto |
| `sushi-implementation.md` | `models/sushi-implementation.md` | sushi implementation | stub (<200 caratteri); omonimo con contenuto diverso: `sushi_implementation.md`; link in ingresso: 1 | proposto |
| `sushi-models-dependency-cycle-fix.md` | `models/sushi-models-dependency-cycle-fix.md` | Sushi Models - Dependency Cycle Fix | canonico delle copie byte-identiche; link in ingresso: 0 | proposto |
| `sushi-modelsependency-cycle.md` | `models/sushi-modelsependency-cycle.md` | sushi modelsependency cycle | stub (<200 caratteri); nome corrotto o sospetto; link in ingresso: 0 | proposto |
| `sushi-to-jsons-analysis.md` | `models/sushi-to-jsons-analysis.md` | Analisi di SushiToJsons per il Modello Comune | canonico delle copie byte-identiche; link in ingresso: 14 | proposto |
| `sushi-to-jsons.md` | `models/sushi-to-jsons.md` | sushi to jsons | stub (<200 caratteri); link in ingresso: 0 | proposto |
| `sushi_command.md` | `wiki/_archive/duplicates/sushi_command.md` | sushi command | copia byte-identica di `sushi-command.md`; stub (<200 caratteri); link in ingresso: 0 | proposto |
| `sushi-configuration.md` | `wiki/_archive/duplicates/sushi-configuration.md` | Configurazione Sushi | copia byte-identica di `sushi-configuration.md`; link in ingresso: 0 | proposto |
| `sushi_implementation.md` | `models/sushi_implementation.md` | Implementazione di Sushi nel Modulo Geo | omonimo con contenuto diverso: `sushi-implementation.md`; link in ingresso: 0 | proposto |
| `sushi-implementation-analysis.md` | `wiki/_archive/duplicates/sushi-implementation-analysis.md` | Analisi Implementazione Comune con Laravel Sushi | copia byte-identica di `sushi-implementation-analysis.md`; link in ingresso: 0 | proposto |
| `sushi-implementation-guide.md` | `wiki/_archive/duplicates/sushi-implementation-guide.md` | Sushi Implementation for Comune Model | copia byte-identica di `sushi-implementation-guide.md`; link in ingresso: 0 | proposto |
| `sushi-models-dependency-cycle-fix.md` | `wiki/_archive/duplicates/sushi-models-dependency-cycle-fix.md` | Sushi Models - Dependency Cycle Fix | copia byte-identica di `sushi-models-dependency-cycle-fix.md`; link in ingresso: 0 | proposto |
| `sushi-to-jsons-analysis.md` | `wiki/_archive/duplicates/sushi-to-jsons-analysis.md` | Analisi di SushiToJsons per il Modello Comune | copia byte-identica di `sushi-to-jsons-analysis.md`; link in ingresso: 0 | proposto |

## Gruppo K: Componenti Filament, indirizzo e mappa (65)

Motivo del gruppo: componente/risorsa Filament, picker, mappa: casa naturale filament/. Stato di tutte le righe: `proposto`.

| Vecchio | Nuovo proposto | Scopo | Nota | Stato |
|---|---|---|---|---|
| `address-autocomplete-integration.md` | `filament/address-autocomplete-integration.md` | address_autocomplete | link in ingresso: 0 | proposto |
| `address-autocomplete.md` | `wiki/_archive/duplicates/address-autocomplete.md` | address autocomplete | copia byte-identica di `address-autocomplete.md`; link in ingresso: 1 | proposto |
| `address-field-component.md` | `filament/address-field-component.md` | Geo Module - AddressInput Component | link in ingresso: 2 | proposto |
| `address-field.md` | `filament/address-field.md` | Address Field Component - Geolocalizzazione con Reverse Geocoding | link in ingresso: 1 | proposto |
| `address-input-component.md` | `filament/address-input-component.md` | AddressInput Component - Filament Field con Geolocalizzazione | link in ingresso: 3 | proposto |
| `address-input-implementation-summary.md` | `filament/address-input-implementation-summary.md` | AddressInput Component Implementation Summary | link in ingresso: 0 | proposto |
| `address-resource.md` | `filament/address-resource.md` | Risorsa Filament per il Modello Address | nome corrotto o sospetto; link in ingresso: 0 | proposto |
| `address-resource.md` | `filament/address-resource.md` | Risorsa Filament per il Modello Address | nome corrotto o sospetto; link in ingresso: 0 | proposto |
| `address-resource-analysis.md` | `filament/address-resource-analysis.md` | Analisi AddressResource.php | omonimo con contenuto diverso: `addressresource-analysis.md`; link in ingresso: 0 | proposto |
| `address-resource-improvements.md` | `filament/address-resource-improvements.md` | Suggerimenti di Miglioramento per AddressResource.php | omonimo con contenuto diverso: `addressresource-improvements.md`; link in ingresso: 0 | proposto |
| `address-resource-summary.md` | `filament/address-resource-summary.md` | Sintesi Analisi AddressResource - Modulo Geo | omonimo con contenuto diverso: `addressresource-summary.md`; link in ingresso: 0 | proposto |
| `address-resource-sumy.md` | `filament/address-resource-sumy.md` | Sintesi Analisi AddressResource - Modulo Geo | nome corrotto o sospetto; omonimo con contenuto diverso: `addressresource-sumy.md`; link in ingresso: 0 | proposto |
| `address-resource.md` | `filament/address-resource.md` | address resource | DESTINAZIONE GIA OCCUPATA da un file diverso: confrontare prima di spostare; stub (<200 caratteri); omonimo con contenuto diverso: `address-resource.md`; link in ingresso: 4 | proposto |
| `address-autocomplete.md` | `filament/address-autocomplete.md` | address autocomplete | canonico delle copie byte-identiche; link in ingresso: 3 | proposto |
| `address-resource.md` | `filament/address-resource.md` | Risorsa Filament per il Modello Address | omonimo con contenuto diverso: `address-resource.md`; link in ingresso: 0 | proposto |
| `addressresource-analysis.md` | `filament/addressresource-analysis.md` | Analisi AddressResource.php | omonimo con contenuto diverso: `address-resource-analysis.md`; link in ingresso: 0 | proposto |
| `addressresource-improvements.md` | `filament/addressresource-improvements.md` | Suggerimenti di Miglioramento per AddressResource.php | omonimo con contenuto diverso: `address-resource-improvements.md`; link in ingresso: 0 | proposto |
| `addressresource-summary.md` | `filament/addressresource-summary.md` | addressresource summary | stub (<200 caratteri); omonimo con contenuto diverso: `address-resource-summary.md`; link in ingresso: 0 | proposto |
| `addressresource-sumy.md` | `filament/addressresource-sumy.md` | Sintesi Analisi AddressResource - Modulo Geo | nome corrotto o sospetto; omonimo con contenuto diverso: `address-resource-sumy.md`; link in ingresso: 0 | proposto |
| `addressresource.md` | `filament/addressresource.md` | addressresource | stub (<200 caratteri); omonimo con contenuto diverso: `address-resource.md`; link in ingresso: 0 | proposto |
| `addressresource_analysis.md` | `filament/addressresource_analysis.md` | Analisi AddressResource.php | omonimo con contenuto diverso: `address-resource-analysis.md`; link in ingresso: 3 | proposto |
| `addressresource_improvements.md` | `filament/addressresource_improvements.md` | Suggerimenti di Miglioramento per AddressResource.php | omonimo con contenuto diverso: `address-resource-improvements.md`; link in ingresso: 3 | proposto |
| `addressresource_summary.md` | `filament/addressresource_summary.md` | Sintesi Analisi AddressResource - Modulo Geo | omonimo con contenuto diverso: `address-resource-summary.md`; link in ingresso: 3 | proposto |
| `addresssection-philosophy.md` | `filament/addresssection-philosophy.md` | AddressSection - Filosofia del Componente Riutilizzabile | link in ingresso: 0 | proposto |
| `autocomplete-integration.md` | `filament/autocomplete-integration.md` | autocomplete | link in ingresso: 0 | proposto |
| `autocomplete.md` | `filament/autocomplete.md` | autocomplete | link in ingresso: 3 | proposto |
| `coordinate-picker-blade-fix.md` | `filament/coordinate-picker-blade-fix.md` | Coordinate Picker Blade Template Fix | link in ingresso: 0 | proposto |
| `coordinate-picker-purpose.md` | `filament/coordinate-picker-purpose.md` | Scopo e Utilità del Coordinate Picker nella Creazione Ticket | link in ingresso: 3 | proposto |
| `DAISYUI.md` | `filament/DAISYUI.md` | Geo Module - daisyUI Documentation | omonimo con contenuto diverso: `daisyui.md`; collisione di maiuscole nella destinazione; link in ingresso: 1 | proposto |
| `daisyui.md` | `filament/daisyui.md` | Geo Module - daisyUI Documentation | omonimo con contenuto diverso: `DAISYUI.md`; collisione di maiuscole nella destinazione; link in ingresso: 0 | proposto |
| `filament-4x-compatibility.md` | `filament/filament-4x-compatibility.md` | Compatibilità Filament 4.x - Modulo Geo | omonimo con contenuto diverso: `filament_4x_compatibility.md`; link in ingresso: 0 | proposto |
| `filament-5x-compatibility.md` | `filament/filament-5x-compatibility.md` | Filament 5.x compatibility - modulo Geo | link in ingresso: 0 | proposto |
| `filament-forms-components.md` | `filament/filament-forms-components.md` | Geo Module - Filament Forms Components | link in ingresso: 3 | proposto |
| `filament-geo-pickers-philosophy.md` | `filament/filament-geo-pickers-philosophy.md` | Geo Filament Pickers - Filosofia, Visione e Regole | link in ingresso: 1 | proposto |
| `filament-integration.md` | `filament/filament-integration.md` | Integrazione con Filament | canonico delle copie byte-identiche; link in ingresso: 12 | proposto |
| `filament-v4-upgrade-notes.md` | `filament/filament-v4-upgrade-notes.md` | Geo Module - Filament v4 Upgrade Notes | link in ingresso: 0 | proposto |
| `filament-view-record-implementation.md` | `filament/filament-view-record-implementation.md` | Filament ViewRecord Implementation - Geo Module | link in ingresso: 0 | proposto |
| `filament.md` | `filament/filament.md` | filament | link in ingresso: 9 | proposto |
| `filament_4x_compatibility.md` | `filament/filament_4x_compatibility.md` | Compatibilità Filament 4.x - Modulo Geo | omonimo con contenuto diverso: `filament-4x-compatibility.md`; link in ingresso: 3 | proposto |
| `filament-integration.md` | `wiki/_archive/duplicates/filament-integration.md` | Integrazione con Filament | copia byte-identica di `filament-integration.md`; link in ingresso: 0 | proposto |
| `form-schema-reuse.md` | `filament/form-schema-reuse.md` | Riutilizzo degli Schemi Form tra Moduli | canonico delle copie byte-identiche; link in ingresso: 6 | proposto |
| `form-schema-reuse.md` | `wiki/_archive/duplicates/form-schema-reuse.md` | Riutilizzo degli Schemi Form tra Moduli | copia byte-identica di `form-schema-reuse.md`; link in ingresso: 0 | proposto |
| `geo-map-widget.md` | `filament/geo-map-widget.md` | GeoMapWidget | link in ingresso: 0 | proposto |
| `helper-text-normalization-fix-.md` | `filament/helper-text-normalization-fix-.md` | Helper Text Normalization Fix - Modulo Geo | omonimo con contenuto diverso: `helper-text-normalization-fix.md`; link in ingresso: 0 | proposto |
| `helper-text-normalization-fix.md` | `filament/helper-text-normalization-fix.md` | Helper Text Normalization Fix - Modulo Geo | omonimo con contenuto diverso: `helper-text-normalization-fix-.md`; link in ingresso: 0 | proposto |
| `helper-text-normalization.md` | `filament/helper-text-normalization.md` | Helper Text Normalization Fix - Modulo Geo | link in ingresso: 0 | proposto |
| `homepage-architecture-overview.md` | `filament/homepage-architecture-overview.md` | Architettura Homepage - Panoramica Sistema | link in ingresso: 0 | proposto |
| `icon-design.md` | `filament/icon-design.md` | Geo Module - Icon Design | link in ingresso: 0 | proposto |
| `leaflet-marker-map-input.md` | `filament/leaflet-marker-map-input.md` | LeafletMarkerMapInput Componente Filament | link in ingresso: 1 | proposto |
| `location-select.md` | `filament/location-select.md` | Location Select Component | canonico delle copie byte-identiche; link in ingresso: 10 | proposto |
| `location-spinner-ux.md` | `filament/location-spinner-ux.md` | Location Spinner UX Pattern | link in ingresso: 1 | proposto |
| `location-select.md` | `wiki/_archive/duplicates/location-select.md` | Location Select Component | copia byte-identica di `location-select.md`; link in ingresso: 0 | proposto |
| `map-lit-lessons-learned.md` | `filament/map-lit-lessons-learned.md` | Map-Lit: Lessons Learned & Error Resolution | link in ingresso: 1 | proposto |
| `map-picker-lit.md` | `filament/map-picker-lit.md` | CoordinatePickerLit Component Implementation | link in ingresso: 0 | proposto |
| `map-positioner.md` | `filament/map-positioner.md` | MapPositioner (Filament v5) | link in ingresso: 0 | proposto |
| `map-test-integration.md` | `filament/map-test-integration.md` | map_test | link in ingresso: 0 | proposto |
| `map-test.md` | `filament/map-test.md` | map test | stub (<200 caratteri); omonimo con contenuto diverso: `map_test.md`; link in ingresso: 0 | proposto |
| `map-vista-di-default-e-posizione-non-disponibile.md` | `filament/map-vista-di-default-e-posizione-non-disponibile.md` | Mappa del picker: vista di default e posizione non disponibile | link in ingresso: 0 | proposto |
| `map_test.md` | `filament/map_test.md` | map test | stub (<200 caratteri); omonimo con contenuto diverso: `map-test.md`; link in ingresso: 3 | proposto |
| `navigation-translations-fixes.md` | `filament/navigation-translations-fixes.md` | Correzioni Traduzioni Navigation - Modulo Geo | link in ingresso: 0 | proposto |
| `nested-resources.md` | `filament/nested-resources.md` | Geo Module - Nested Resource Implementation Guide | link in ingresso: 0 | proposto |
| `static-map-clickable-implementation.md` | `filament/static-map-clickable-implementation.md` | Mappa Statica Cliccabile - Implementazione | link in ingresso: 1 | proposto |
| `story-map-component-analysis.md` | `filament/story-map-component-analysis.md` | Analisi del Componente Mappa per Ticket Wizard | link in ingresso: 4 | proposto |
| `translation-structure-expanded.md` | `filament/translation-structure-expanded.md` | translation structure expanded | stub (<200 caratteri); link in ingresso: 0 | proposto |
| `translation.md` | `filament/translation.md` | Translation Audit Report - (DATE) | link in ingresso: 0 | proposto |
| `wizard-location-data-flow.md` | `filament/wizard-location-data-flow.md` | Wizard Location Data Flow - Fix Documentation | link in ingresso: 0 | proposto |

## Gruppo L: Testing (13)

Motivo del gruppo: documentazione di test: casa naturale testing/. Stato di tutte le righe: `proposto`.

| Vecchio | Nuovo proposto | Scopo | Nota | Stato |
|---|---|---|---|---|
| `architecture-testing-env.md` | `testing/architecture-testing-env.md` | Testing Environment | link in ingresso: 0 | proposto |
| `basemodel-testing-lessons-learned.md` | `testing/basemodel-testing-lessons-learned.md` | BaseModel Testing - Lessons Learned (Gennaio 2025) | link in ingresso: 0 | proposto |
| `module-testing-analysis.md` | `testing/module-testing-analysis.md` | Analisi Completa Testing e Factory Moduli - nome progetto | link in ingresso: 0 | proposto |
| `testatabase-elimination-strategy.md` | `testing/testatabase-elimination-strategy.md` | Strategia di Eliminazione Database dai Test - nome progetto | nome corrotto o sospetto; link in ingresso: 0 | proposto |
| `testing-architecture-overview.md` | `testing/testing-architecture-overview.md` | Architettura di Testing - nome progetto | destinazione gia occupata da un file IDENTICO: la copia in radice e superflua; identico anche a `testing/testing-architecture-overview.md`; link in ingresso: 3 | proposto |
| `testing-guide.md` | `testing/testing-guide.md` | nome progetto Testing Guide | destinazione gia occupata da un file IDENTICO: la copia in radice e superflua; identico anche a `testing/testing-guide.md`; link in ingresso: 0 | proposto |
| `testing-guidelines.md` | `testing/testing-guidelines.md` | Geo Module - Testing Guidelines | destinazione gia occupata da un file IDENTICO: la copia in radice e superflua; identico anche a `testing/testing-guidelines.md`; link in ingresso: 5 | proposto |
| `testing-implementation-complete.md` | `testing/testing-implementation-complete.md` | Implementazione Completa Test Pest per Moduli nome progetto | DESTINAZIONE GIA OCCUPATA da un file diverso: confrontare prima di spostare; link in ingresso: 0 | proposto |
| `testing-psr4-standards.md` | `testing/testing-psr4-standards.md` | Standard PSR-4 per i Test in Laraxot nome progetto | destinazione gia occupata da un file IDENTICO: la copia in radice e superflua; identico anche a `testing/testing-psr4-standards.md`; link in ingresso: 0 | proposto |
| `testing-resolution.md` | `testing/testing-resolution.md` | Testing Error Resolution Guide - nome progetto Project | destinazione gia occupata da un file IDENTICO: la copia in radice e superflua; identico anche a `testing/testing-resolution.md`; link in ingresso: 0 | proposto |
| `testing-strategy-modules.md` | `testing/testing-strategy-modules.md` | Strategia di Testing per i Moduli nome progetto | DESTINAZIONE GIA OCCUPATA da un file diverso: confrontare prima di spostare; link in ingresso: 1 | proposto |
| `testing-testcase-database-connection-fix.md` | `testing/testing-testcase-database-connection-fix.md` | Fix: Geo TestCase - Database Connection Configuration | DESTINAZIONE GIA OCCUPATA da un file diverso: confrontare prima di spostare; link in ingresso: 0 | proposto |
| `testing.md` | `testing/testing.md` | Testing in the Geo Module | destinazione gia occupata da un file IDENTICO: la copia in radice e superflua; identico anche a `testing/testing.md`; link in ingresso: 4 | proposto |

## Gruppo M: Architettura, filosofia e guide (48)

Motivo del gruppo: architettura/guida concettuale: casa naturale architecture/. Stato di tutte le righe: `proposto`.

| Vecchio | Nuovo proposto | Scopo | Nota | Stato |
|---|---|---|---|---|
| `about.md` | `architecture/about.md` | BashScripts Fila3 | link in ingresso: 0 | proposto |
| `advanced-features-backup.md` | `architecture/advanced-features-backup.md` | advanced features backup | stub (<200 caratteri); omonimo con contenuto diverso: `advanced_features.md`; link in ingresso: 0 | proposto |
| `advanced-features.md` | `architecture/advanced-features.md` | advanced features | stub (<200 caratteri); omonimo con contenuto diverso: `advanced_features.md`; link in ingresso: 0 | proposto |
| `advanced_features.md` | `architecture/advanced_features.md` | Funzionalità Avanzate del Modulo Geo | omonimo con contenuto diverso: `advanced-features.md`; collisione di maiuscole nella destinazione; link in ingresso: 1 | proposto |
| `advanced_features.md` | `architecture/advanced_features.md` | Funzionalità Avanzate del Modulo Geo | omonimo con contenuto diverso: `advanced-features.md`; collisione di maiuscole nella destinazione; link in ingresso: 3 | proposto |
| `advanced_features.md` | `architecture/advanced_features.md` | Funzionalità Avanzate del Modulo Geo | omonimo con contenuto diverso: `advanced-features-backup.md`; link in ingresso: 0 | proposto |
| `app-integration.md` | `architecture/app-integration.md` | app | link in ingresso: 3 | proposto |
| `app.md` | `architecture/app.md` | app | stub (<200 caratteri); link in ingresso: 3 | proposto |
| `architectural-philosophy.md` | `architecture/architectural-philosophy.md` | Architectural Philosophy - Geo Module | link in ingresso: 1 | proposto |
| `architectural-violation-fix-plan.md` | `architecture/architectural-violation-fix-plan.md` | PIANO DI CORREZIONE: Violazione Architetturale Critica | link in ingresso: 0 | proposto |
| `architecture.md` | `architecture/architecture.md` | Geo Module Architecture | link in ingresso: 29 | proposto |
| `comprehensive-backup.md` | `architecture/comprehensive-backup.md` | comprehensive backup | stub (<200 caratteri); link in ingresso: 0 | proposto |
| `comprehensive-guide-backup.md` | `architecture/comprehensive-guide-backup.md` | comprehensive guide backup | stub (<200 caratteri); omonimo con contenuto diverso: `comprehensive_guide.md`; link in ingresso: 0 | proposto |
| `comprehensive-guide.md` | `architecture/comprehensive-guide.md` | comprehensive guide | stub (<200 caratteri); omonimo con contenuto diverso: `comprehensive_guide.md`; link in ingresso: 0 | proposto |
| `comprehensive.md` | `architecture/comprehensive.md` | comprehensive | stub (<200 caratteri); link in ingresso: 0 | proposto |
| `comprehensive_guide.md` | `architecture/comprehensive_guide.md` | Comprehensive Guide for Geo Module | omonimo con contenuto diverso: `comprehensive-guide.md`; collisione di maiuscole nella destinazione; link in ingresso: 0 | proposto |
| `comprehensive_guide.md` | `architecture/comprehensive_guide.md` | Comprehensive Guide for Geo Module | omonimo con contenuto diverso: `comprehensive-guide.md`; collisione di maiuscole nella destinazione; link in ingresso: 3 | proposto |
| `comprehensive_guide.md` | `architecture/comprehensive_guide.md` | Comprehensive Guide for Geo Module | omonimo con contenuto diverso: `comprehensive-guide-backup.md`; link in ingresso: 0 | proposto |
| `dependencies.md` | `architecture/dependencies.md` | Dependencies (Module Geo) | link in ingresso: 1 | proposto |
| `dependency-intelligence.md` | `architecture/dependency-intelligence.md` | Dependency Intelligence - Module Geo | link in ingresso: 1 | proposto |
| `eloquent-integration.md` | `architecture/eloquent-integration.md` | __eloquent | link in ingresso: 0 | proposto |
| `eloquent.md` | `architecture/eloquent.md` | eloquent | stub (<200 caratteri); omonimo con contenuto diverso: `--eloquent.md`; link in ingresso: 0 | proposto |
| `implementation-summary-1.md` | `architecture/implementation-summary-1.md` | Riepilogo Implementazione AddressesField | nome corrotto o sospetto; link in ingresso: 0 | proposto |
| `implementation-summary.md` | `architecture/implementation-summary.md` | Riepilogo Implementazione AddressesField | omonimo con contenuto diverso: `implementation_summary.md`; link in ingresso: 0 | proposto |
| `implementation-sumy.md` | `architecture/implementation-sumy.md` | Riepilogo Implementazione AddressesField | canonico delle copie byte-identiche; nome corrotto o sospetto; link in ingresso: 0 | proposto |
| `implementation.md` | `architecture/implementation.md` | implementation | stub (<200 caratteri); link in ingresso: 0 | proposto |
| `implementation_summary.md` | `architecture/implementation_summary.md` | Riepilogo Implementazione AddressesField | omonimo con contenuto diverso: `implementation-summary.md`; link in ingresso: 0 | proposto |
| `implementation-sumy.md` | `wiki/_archive/duplicates/implementation-sumy.md` | Riepilogo Implementazione AddressesField | copia byte-identica di `implementation-sumy.md`; nome corrotto o sospetto; link in ingresso: 0 | proposto |
| `laravel-packages-integration.md` | `architecture/laravel-packages-integration.md` | laravel_packages | link in ingresso: 0 | proposto |
| `laravel-packages.md` | `wiki/_archive/duplicates/laravel-packages.md` | laravel packages | copia byte-identica di `laravel-packages.md`; link in ingresso: 0 | proposto |
| `laravel-packages.md` | `architecture/laravel-packages.md` | laravel packages | canonico delle copie byte-identiche; link in ingresso: 3 | proposto |
| `logging-performance.md` | `architecture/logging-performance.md` | Logging Performance Optimization | link in ingresso: 0 | proposto |
| `module-geo-1.md` | `architecture/module-geo-1.md` | Modulo Geo | nome corrotto o sospetto; link in ingresso: 0 | proposto |
| `module-geo.md` | `wiki/_archive/duplicates/module-geo.md` | Modulo Geo | copia byte-identica di `module-geo.md`; link in ingresso: 0 | proposto |
| `module-reusability-guidelines.md` | `architecture/module-reusability-guidelines.md` | Linee Guida per la Riusabilità dei Moduli Laraxot | link in ingresso: 0 | proposto |
| `module-reusability-implementation-plan.md` | `architecture/module-reusability-implementation-plan.md` | Piano di Implementazione Riusabilità Moduli | link in ingresso: 0 | proposto |
| `module.md` | `architecture/module.md` | module | stub (<200 caratteri); link in ingresso: 0 | proposto |
| `module-geo.md` | `architecture/module-geo.md` | Modulo Geo | canonico delle copie byte-identiche; link in ingresso: 16 | proposto |
| `PHILOSOPHY.md` | `architecture/PHILOSOPHY.md` | Geo Module Philosophy | omonimo con contenuto diverso: `philosophy.md`; collisione di maiuscole nella destinazione; link in ingresso: 0 | proposto |
| `philosophy.md` | `architecture/philosophy.md` | philosophy | stub (<200 caratteri); omonimo con contenuto diverso: `PHILOSOPHY.md`; collisione di maiuscole nella destinazione; link in ingresso: 1 | proposto |
| `PROJECT-STRUCTURE.md` | `architecture/PROJECT-STRUCTURE.md` | Project Structure - Module Geo | omonimo con contenuto diverso: `project-structure.md`; collisione di maiuscole nella destinazione; link in ingresso: 0 | proposto |
| `project-structure.md` | `architecture/project-structure.md` | Project Structure - Module Geo | omonimo con contenuto diverso: `PROJECT-STRUCTURE.md`; collisione di maiuscole nella destinazione; link in ingresso: 1 | proposto |
| `readme-en.md` | `architecture/readme-en.md` | Geo - English presentation | link in ingresso: 0 | proposto |
| `reusable-components-philosophy.md` | `architecture/reusable-components-philosophy.md` | Filosofia dei Componenti Riutilizzabili | link in ingresso: 1 | proposto |
| `TECHNICAL.md` | `architecture/TECHNICAL.md` | Documentazione Tecnica Modulo Geo | omonimo con contenuto diverso: `technical.md`; collisione di maiuscole nella destinazione; link in ingresso: 4 | proposto |
| `technical.md` | `architecture/technical.md` | technical | stub (<200 caratteri); omonimo con contenuto diverso: `TECHNICAL.md`; collisione di maiuscole nella destinazione; link in ingresso: 3 | proposto |
| `tutorial.md` | `architecture/tutorial.md` | tutorial | link in ingresso: 3 | proposto |
| `vite-build-configuration.md` | `architecture/vite-build-configuration.md` | Geo Module Vite Build Configuration | link in ingresso: 1 | proposto |

## Gruppo N: Report di sessione e riepiloghi (8)

Motivo del gruppo: riepilogo di lavoro passato: storico, da archiviare. Stato di tutte le righe: `proposto`.

| Vecchio | Nuovo proposto | Scopo | Nota | Stato |
|---|---|---|---|---|
| `changelog.md` | `wiki/_archive/reports/changelog.md` | Changelog | identico anche a `raw/root-import/changelog.md`; stub (<200 caratteri); omonimo con contenuto diverso: `CHANGELOG.md`; link in ingresso: 0 | proposto |
| `github-actions-setup.md` | `wiki/_archive/reports/github-actions-setup.md` | GitHub Actions Setup - Semantic Versioning & Auto-Release | link in ingresso: 0 | proposto |
| `github-interaction-log.md` | `wiki/_archive/reports/github-interaction-log.md` | GitHub Interaction Log - Module Geo | canonico delle copie byte-identiche; link in ingresso: 0 | proposto |
| `github_interaction_log.md` | `wiki/_archive/reports/github_interaction_log.md` | GitHub Interaction Log - Module Geo | omonimo con contenuto diverso: `github-interaction-log.md`; link in ingresso: 0 | proposto |
| `github_interaction_log.md` | `wiki/_archive/duplicates/github_interaction_log.md` | GitHub Interaction Log - Module Geo | copia byte-identica di `github-interaction-log.md`; link in ingresso: 0 | proposto |
| `session-summary-refactoring.md` | `wiki/_archive/reports/session-summary-refactoring.md` | SESSION SUMMARY - Refactoring Module Inheritance | canonico delle copie byte-identiche; link in ingresso: 0 | proposto |
| `SESSION_SUMMARY_REFACTORING.md` | `wiki/_archive/reports/SESSION_SUMMARY_REFACTORING.md` | SESSION SUMMARY - Refactoring Module Inheritance | omonimo con contenuto diverso: `session-summary-refactoring.md`; link in ingresso: 0 | proposto |
| `session-summary-refactoring.md` | `wiki/_archive/duplicates/session-summary-refactoring.md` | SESSION SUMMARY - Refactoring Module Inheritance | copia byte-identica di `session-summary-refactoring.md`; link in ingresso: 0 | proposto |

## Gruppo Z: File di configurazione e tooling copiati nella radice (50)

Motivo del gruppo: non e documentazione: copia di tooling del modulo. Stato di tutte le righe: `proposto`.

| Vecchio | Nuovo proposto | Scopo | Nota | Stato |
|---|---|---|---|---|
| `.dockerignore` | `config/.dockerignore` | (senza titolo, 30 byte) | assente nella radice del modulo; link in ingresso: 0 | proposto |
| `.env.example` | `config/.env.example` | (senza titolo, 31 byte) | assente nella radice del modulo; link in ingresso: 0 | proposto |
| `.gitattributes` | `config/.gitattributes` | CSS, SCSS, JS files are vendored | diverso dal file di pari nome nella radice del modulo; link in ingresso: 0 | proposto |
| `.gitignore` | `config/.gitignore` | (senza titolo, 27 byte) | DESTINAZIONE GIA OCCUPATA da un file diverso: confrontare prima di spostare; diverso dal file di pari nome nella radice del modulo; link in ingresso: 0 | proposto |
| `.gitkeep` | `config/.gitkeep` | (vuoto, 0 byte) | identico anche a `workbench/app/Models/.gitkeep`; assente nella radice del modulo; link in ingresso: 0 | proposto |
| `.md` | `config/.md` | (senza titolo, 298 byte) | nome corrotto o sospetto; assente nella radice del modulo; link in ingresso: 0 | proposto |
| `.php_cs` | `config/.php_cs` | (senza titolo, 938 byte) | assente nella radice del modulo; link in ingresso: 0 | proposto |
| `.windsurfrules` | `config/.windsurfrules` | Regole per i Trait del Modulo User | assente nella radice del modulo; link in ingresso: 0 | proposto |
| `.wslconfig` | `config/.wslconfig` | Ollama Optimization for i5-8400, 30GB RAM system | assente nella radice del modulo; link in ingresso: 0 | proposto |
| `a.git` | `config/a.git` | (senza titolo, 66 byte) | assente nella radice del modulo; link in ingresso: 0 | proposto |
| `bmm-workflow-status.yaml` | `config/bmm-workflow-status.yaml` | BMAD Method Workflow Status | assente nella radice del modulo; link in ingresso: 0 | proposto |
| `composer.json` | `config/composer.json` | (vuoto, 0 byte) | DESTINAZIONE GIA OCCUPATA da un file diverso: confrontare prima di spostare; identico anche a `workbench/app/Models/.gitkeep`; diverso dal file di pari nome nella radice del modulo; link in ingresso: 0 | proposto |
| `composer_6x.json` | `config/composer_6x.json` | (senza titolo, 2529 byte) | assente nella radice del modulo; link in ingresso: 0 | proposto |
| `cursor.mdc` | `config/cursor.mdc` | Cursor - Regole, Best Practice e Integrazione MCP | assente nella radice del modulo; link in ingresso: 0 | proposto |
| `enums.mdc` | `config/enums.mdc` | (senza titolo, 172 byte) | assente nella radice del modulo; link in ingresso: 0 | proposto |
| `index.html` | `config/index.html` | (senza titolo, 126 byte) | assente nella radice del modulo; link in ingresso: 0 | proposto |
| `LICENSE` | `config/LICENSE` | (senza titolo, 1063 byte) | omonimo con contenuto diverso: `license.md`; collisione di maiuscole nella destinazione; assente nella radice del modulo; link in ingresso: 4 | proposto |
| `LICENSE` | `config/license` | (senza titolo, 1063 byte) | omonimo con contenuto diverso: `license.md`; collisione di maiuscole nella destinazione; assente nella radice del modulo; link in ingresso: 0 | proposto |
| `license.md` | `config/license.md` | LICENSE | omonimo con contenuto diverso: `license.md`; collisione di maiuscole nella destinazione; assente nella radice del modulo; link in ingresso: 0 | proposto |
| `license.md` | `config/license.md` | LICENSE | identico anche a `raw/history/license.md`; omonimo con contenuto diverso: `license.md`; collisione di maiuscole nella destinazione; assente nella radice del modulo; link in ingresso: 0 | proposto |
| `location-select.mdc` | `config/location-select.mdc` | Regola: Path LocationForm | assente nella radice del modulo; link in ingresso: 0 | proposto |
| `mcp-config.json` | `config/mcp-config.json` | (senza titolo, 943 byte) | assente nella radice del modulo; link in ingresso: 0 | proposto |
| `module.json` | `config/module.json` | (senza titolo, 6629 byte) | diverso dal file di pari nome nella radice del modulo; link in ingresso: 0 | proposto |
| `package.json` | `config/package.json` | (senza titolo, 432 byte) | DESTINAZIONE GIA OCCUPATA da un file diverso: confrontare prima di spostare; diverso dal file di pari nome nella radice del modulo; link in ingresso: 0 | proposto |
| `phpmd.ruleset.xml` | `config/phpmd.ruleset.xml` | (senza titolo, 2376 byte) | assente nella radice del modulo; link in ingresso: 0 | proposto |
| `phpstan-baseline.neon` | `config/phpstan-baseline.neon` | (vuoto, 0 byte) | identico anche a `workbench/app/Models/.gitkeep`; assente nella radice del modulo; link in ingresso: 0 | proposto |
| `phpstan-sigma-ignore.neon` | `config/phpstan-sigma-ignore.neon` | Specifico per i problemi di covarianza nei modelli Eloquent | assente nella radice del modulo; link in ingresso: 0 | proposto |
| `phpstan-sigma-test.neon` | `config/phpstan-sigma-test.neon` | (senza titolo, 1275 byte) | assente nella radice del modulo; link in ingresso: 0 | proposto |
| `phpstan-single.neon` | `config/phpstan-single.neon` | (senza titolo, 862 byte) | assente nella radice del modulo; link in ingresso: 0 | proposto |
| `phpstan-temp.neon` | `config/phpstan-temp.neon` | (senza titolo, 2285 byte) | assente nella radice del modulo; link in ingresso: 0 | proposto |
| `phpstan.neon` | `config/phpstan.neon` | (senza titolo, 920 byte) | assente nella radice del modulo; link in ingresso: 0 | proposto |
| `phpstan.neon.dist` | `config/phpstan.neon.dist` | Template PHPStan per pacchetti sotto docs/ (adatta paths / includes a | assente nella radice del modulo; link in ingresso: 0 | proposto |
| `phpstan.neon.test` | `config/phpstan.neon.test` | (senza titolo, 1624 byte) | assente nella radice del modulo; link in ingresso: 0 | proposto |
| `phpunit.xml` | `config/phpunit.xml` | (senza titolo, 2544 byte) | DESTINAZIONE GIA OCCUPATA da un file diverso: confrontare prima di spostare; assente nella radice del modulo; link in ingresso: 0 | proposto |
| `phpunit.xml.dist` | `config/phpunit.xml.dist` | (senza titolo, 1011 byte) | assente nella radice del modulo; link in ingresso: 0 | proposto |
| `pint.json` | `config/pint.json` | (senza titolo, 1938 byte) | assente nella radice del modulo; link in ingresso: 0 | proposto |
| `postcss.config.js` | `config/postcss.config.js` | (vuoto, 0 byte) | DESTINAZIONE GIA OCCUPATA da un file diverso: confrontare prima di spostare; identico anche a `workbench/app/Models/.gitkeep`; assente nella radice del modulo; link in ingresso: 0 | proposto |
| `prd.json` | `config/prd.json` | (senza titolo, 1124 byte) | assente nella radice del modulo; link in ingresso: 0 | proposto |
| `psalm.xml` | `config/psalm.xml` | (senza titolo, 735 byte) | assente nella radice del modulo; link in ingresso: 0 | proposto |
| `ptvx.local.conf` | `config/ptvx.local.conf` | Deprecato - SSOT: laravel/config/vhost/ptvx.local.conf | assente nella radice del modulo; link in ingresso: 0 | proposto |
| `README.md.cleaned` | `config/README.md.cleaned` | Geo Module - Gestione Avanzata Dati Geografici | omonimo con contenuto diverso: `readme.md.cleaned`; collisione di maiuscole nella destinazione; assente nella radice del modulo; link in ingresso: 0 | proposto |
| `readme.md.cleaned` | `config/readme.md.cleaned` | Geo Module - Gestione Avanzata Dati Geografici | omonimo con contenuto diverso: `README.md.cleaned`; collisione di maiuscole nella destinazione; assente nella radice del modulo; link in ingresso: 0 | proposto |
| `sedhkvjre` | `config/sedhkvjre` | (senza titolo, 3730 byte) | assente nella radice del modulo; link in ingresso: 0 | proposto |
| `sprint-status.yaml` | `config/sprint-status.yaml` | BMAD Method Sprint Status (Claude layer) | assente nella radice del modulo; link in ingresso: 0 | proposto |
| `tailwind.config.js` | `config/tailwind.config.js` | (vuoto, 0 byte) | DESTINAZIONE GIA OCCUPATA da un file diverso: confrontare prima di spostare; identico anche a `workbench/app/Models/.gitkeep`; assente nella radice del modulo; link in ingresso: 0 | proposto |
| `testbench.yaml` | `config/testbench.yaml` | (senza titolo, 11 byte) | assente nella radice del modulo; link in ingresso: 0 | proposto |
| `vite.config.js` | `config/vite.config.js` | (vuoto, 0 byte) | identico anche a `workbench/app/Models/.gitkeep`; diverso dal file di pari nome nella radice del modulo; link in ingresso: 0 | proposto |
| `webpack.mix.js` | `config/webpack.mix.js` | (vuoto, 0 byte) | identico anche a `workbench/app/Models/.gitkeep`; diverso dal file di pari nome nella radice del modulo; link in ingresso: 0 | proposto |
| `windsurf-enums.mdc` | `config/windsurf-enums.mdc` | (senza titolo, 199 byte) | assente nella radice del modulo; link in ingresso: 0 | proposto |
| `windsurf.mdc` | `config/windsurf.mdc` | (senza titolo, 181 byte) | assente nella radice del modulo; link in ingresso: 0 | proposto |

## Gruppo Y: Da classificare (revisione umana) (6)

Motivo del gruppo: scratch di prova (file di test vuoti o quasi) o nome malformato: nessun bersaglio certo, serve una decisione umana. Stato di tutte le righe: `proposto`.

| Vecchio | Nuovo proposto | Scopo | Nota | Stato |
|---|---|---|---|---|
| `--eloquent.md` | `wiki/_archive/duplicates/--eloquent.md` | eloquent | copia byte-identica di `--eloquent.md`; nome corrotto o sospetto; link in ingresso: 0 | proposto |
| `--eloquent.md` | `_integration/--eloquent.md` | eloquent | DESTINAZIONE GIA OCCUPATA da un file diverso: confrontare prima di spostare; canonico delle copie byte-identiche; nome corrotto o sospetto; link in ingresso: 3 | proposto |
| `test.md` | `wiki/_archive/unclassified/test-27.md` | test 27 02 2024 | identico anche a `raw/root-import/test-27.md`; stub (<200 caratteri); link in ingresso: 0 | proposto |
| `test.md` | `wiki/_archive/unclassified/test-27-02.md` | test 27 02 2024 | identico anche a `raw/root-import/test-27-02.md`; stub (<200 caratteri); link in ingresso: 0 | proposto |
| `test.md` | `wiki/_archive/unclassified/test.md` | test | identico anche a `raw/root-import/test.md`; stub (<200 caratteri); link in ingresso: 0 | proposto |
| `test1.md` | `wiki/_archive/unclassified/test1.md` | test1 | identico anche a `raw/root-import/test1.md`; stub (<200 caratteri); link in ingresso: 0 | proposto |
| `test_27_02_2024.md` | `wiki/_archive/unclassified/test_27_02_2024.md` | Test 27 02 2024 | stub (<200 caratteri); link in ingresso: 0 | proposto |

## Come eseguire (dopo la decisione)

1. Una persona approva i gruppi uno alla volta e cambia lo stato in `approvato` nella riga o nel `decision-log.md`.
2. Per ogni gruppo approvato: `git mv` file per file (nessun comando che cancelli), poi `docs-organizer.py links ... --fix`.
3. Rimisurare: `docs-organizer.py links laravel/Modules/Geo/docs` deve restituire zero eventi `fixed`; gli `unresolved` residui puntano a file inesistenti e vanno annotati (`--annotate`) o riscritti, mai inventando bersagli.
4. Aggiornare `index.md` e `wiki/log.md` con la voce dello spostamento.


---

## Fonte: `docs/README.md`

---
qmd: "README"
issues: []
discussions: []
title: "Geo Module Documentation"
type: documentation
tags: [module, documentation, geospatial, mapping]
created: 2026-07-14
updated: 2026-11-19
---

<!-- Indice unico della documentazione del modulo Geo (issue #64): INDEX.md, 00-INDEX.md, 00-index.md e index.md sono stati rimossi. -->

## Navigazione

- [Story BMAD](product-stories-01.md) - cronologia e backlog delle story del modulo; audit qualita' in [stories/0038-audit-qualita.story.md](./stories/0038-audit-qualita.story.md)
- [Wiki del modulo](domain-06.md) - concept, regole e troubleshooting ([log](domain-06.md))
- [Coordinate picker](domain-09.md#coordinate-picker-54310856dc) - componente Lit/Leaflet, build Vite in `public/` servita da `public_html/assets/geo`
- [Ricostruzione mappa Leaflet/Lit](./wiki/concepts/geo-map-lit-reconstruction-guide.md)
- [Analisi dei modelli](domain-03.md)
- [Registro decisioni](domain-02.md)
- [Mappa di migrazione della radice di docs/](domain-01.md) - proposta di riordino dei file in radice

### Asset front-end

Gli asset vengono serviti solo da `Modules/Geo/public` (build Vite, link simbolico `public_html/assets/geo`):
`AssetAction` non copia piu' file da `resources/`. Il vecchio layout `geo::layouts.plane` (con i partial
`htmlheader`/`scripts`/`sidebar` e la vista `geo::home.index`) caricava `geo::css/geo.css` e `geo::js/*.js`
da `resources/` e quindi rispondeva 404; nessuna rotta, vista o classe lo usava, ed e' stato rimosso
insieme a `resources/css/geo.css` e `resources/js/jquery-3.3.1.js`, rimasti senza riferimenti.

# Modulo Geo

## Overview

Il modulo **Geo** gestisce tutte le funzionalità geospaziali della piattaforma Laraxot. Fornisce geocoding, calcolo distanze, map components, integrazione con provider di mappe (Google Maps, OpenStreetMap, etc) e gestione coordinate geografiche.

## Scopo

- Geocoding e reverse geocoding
- Calcolo distanze e route optimization
- Integrazione provider mappe multipli
- Filament form components per input geografici
- Map visualization e Web Components
- Location-based queries e radius filtering

## Funzionalità Principali

- **Geocoding**: Conversione indirizzi ↔ coordinate via Google Maps, OpenStreetMap, Nominatim
- **Distance Calculation**: Calcolo distanze usando formula haversine
- **Map Components**: Filament AddressInput, LatitudeLongitudeInput, LeafletMarkerMapInput
- **Web Components**: Map components via Lit + Leaflet
- **Location Filtering**: Filtra coordinate entro raggio specificato
- **Route Optimization**: Clustering e ottimizzazione percorsi
- **Elevation Data**: Recupero dati elevazione geografica
- **Multiple Providers**: Bing, Google, Here, Mapbox, LocationIQ, OpenCage, OpenStreetMap, Photon

## Struttura del Modulo

```
Modules/Geo/
├── app/
│   ├── Actions/
│   │   ├── GetCoordinatesAction.php
│   │   ├── CalculateDistanceAction.php
│   │   ├── FilterCoordinatesInRadiusAction.php
│   │   ├── OptimizeRouteAction.php
│   │   └── ClusterLocationsAction.php
│   ├── Services/
│   │   ├── GeocodingService.php
│   │   └── MapProviderService.php
│   ├── DataTransferObjects/
│   │   └── LocationDTO.php
│   ├── Exceptions/
│   │   └── InvalidLocationException.php
│   └── Filament/
│       ├── Fields/
│       │   ├── AddressInput.php
│       │   ├── LatitudeLongitudeInput.php
│       │   └── LeafletMarkerMapInput.php
│       └── Resources/
├── resources/
│   ├── views/
│   │   └── components/
│   └── js/
│       └── map-components/
├── tests/
├── docs/
│   └── README.md
├── module.json
└── composer.json
```

## Componenti Principali

| Classe | Scopo | Tipo |
|--------|-------|------|
| `GetCoordinatesAction` | Geocoding indirizzo → lat/lng | Action |
| `CalculateDistanceAction` | Distanza tra due punti | Action |
| `FilterCoordinatesInRadiusAction` | Query radius filtering | Action |
| `OptimizeRouteAction` | Route optimization | Action |
| `ClusterLocationsAction` | Clustering geografico | Action |
| `AddressInput` | Filament form field | Form Field |
| `LocationDTO` | Transfer object coordinate | DTO |

## Utilizzo Comune

### Scenario 1: Geocodare un Indirizzo

```php
use Modules\Geo\Actions\GetCoordinatesAction;

$location = GetCoordinatesAction::execute([
    'address' => 'Via Roma 1, Roma, Italia',
    'provider' => 'google', // google, nominatim, bing, etc
]);

// Result: LocationDTO con lat, lng, address, etc
echo $location->latitude;
echo $location->longitude;
```

### Scenario 2: Calcolare Distanza

```php
use Modules\Geo\Actions\CalculateDistanceAction;

$distance = CalculateDistanceAction::execute([
    'lat1' => 41.9028,
    'lng1' => 12.4964,
    'lat2' => 45.4642,
    'lng2' => 9.1900,
    'unit' => 'km', // km, mi, nm
]);

echo $distance; // 470.2 km
```

### Scenario 3: Filtrare Coordinate entro Raggio

```php
use Modules\Geo\Actions\FilterCoordinatesInRadiusAction;

$nearby = FilterCoordinatesInRadiusAction::execute([
    'center_lat' => 41.9028,
    'center_lng' => 12.4964,
    'radius' => 10, // km
    'points' => $locations, // array di LocationDTO
]);

// Result: solo locations entro 10km
```

### Scenario 4: Form Input Geografico

```php
use Modules\Geo\Filament\Fields\AddressInput;

$schema = [
    AddressInput::make('address')
        ->label('Indirizzo')
        ->required()
        ->provider('google') // Google Maps Geocoding
        ->storeCoordinates(true),
];
```

## Configuration

### Map Provider Configuration

Configurare provider in `laravel/config/local/geo/config.php`:

```php
return [
    'default_provider' => 'google',
    
    'providers' => [
        'google' => [
            'key' => env('GOOGLE_MAPS_KEY'),
            'secret' => env('GOOGLE_MAPS_SECRET'),
        ],
        'nominatim' => [
            'url' => 'https://nominatim.openstreetmap.org',
        ],
        'bing' => [
            'key' => env('BING_MAPS_KEY'),
        ],
    ],
    
    'distance_unit' => 'km', // km, mi, nm
    'default_radius' => 10, // km
];
```

## Filament Form Fields

### AddressInput

Campo input con auto-completo indirizzo e geolocalizzazione browser:

```php
AddressInput::make('address')
    ->label('Location')
    ->provider('google')
    ->storeCoordinates(true) // auto-popola lat/lng
    ->showMap(true)
```

### LatitudeLongitudeInput

Input lat/lng con validazione formato:

```php
LatitudeLongitudeInput::make('latitude', 'longitude')
    ->label('Coordinates')
    ->required()
```

### LeafletMarkerMapInput

Map picker con marker interattivo:

```php
LeafletMarkerMapInput::make('map')
    ->label('Seleziona posizione')
    ->storeAs('latitude', 'longitude')
```

## Testing

```bash
# Run Geo module tests
./vendor/bin/pest Modules/Geo/tests

# Run specific test
./vendor/bin/pest Modules/Geo/tests/Feature/GeocodingTest.php
./vendor/bin/pest Modules/Geo/tests/Unit/Actions/Bing/GetAddressFromBingMapsActionTest.php

# With coverage
./vendor/bin/pest Modules/Geo/tests --coverage
```

## Quality Standards

- **PHPStan**: livello max con Larastan e thecodingmachine/safe (0 errori, nessuna baseline)
- **Test Coverage**: Minimum 80%
- **Code Style**: PSR-12 via Pint

Run locally:
```bash
php -d memory_limit=-1 ./vendor/bin/phpstan analyse --level=max Modules/Geo
./vendor/bin/pest Modules/Geo/tests --coverage
./vendor/bin/pint Modules/Geo
```

## Design Principles

### Domain Ownership

Geo module possiede TUTTE le concern geospaziali:
- Geocoding, coordinate, mappe, timezone
- Form components per input geografici
- Map visualization components
- Non duplicare logica geo in altri moduli

### Component Reuse

- One `AddressInput`, many consumers
- Extend existing Geo components rather than duplicating
- Avoid reimplementing geolocation UX in other modules

### Provider Abstraction

- Interface unica per provider geocoding multipli
- Switch provider via configurazione, non codice
- Graceful fallback se provider non disponibile

## Dipendenze / Moduli Correlati

- [Xot - Framework Base](../../Xot/docs/README.md) — Always dependency
- [User - Authentication](../../User/docs/README.md) — For user locations
- [Tenant - Multi-tenancy](../../Tenant/docs/README.md) — For tenant-scoped geo data
- [Cms - Content](../../Cms/docs/README.md) — For location-based content

## Documenti Correlati

- [Geo Models Domain Analysis](domain-03.md)
- [Map Component Architecture](./map-component-architecture.md)
- [Geocoding Provider Integration](./geocoding-providers.md)
- [Leaflet/Lit Map Reconstruction](./wiki/concepts/geo-map-lit-reconstruction-guide.md)
- [PHPStan Configuration](../../../phpstan.neon)

## Regole Critiche

1. **Always extend Xot base classes** — Never extend Laravel/Filament directly
2. **Use namespace `Modules\Geo`** — Never `app\Geo`
3. **Strict typing** — `declare(strict_types=1);` in all files
4. **Geocoding tramite Actions** — tutte le chiamate ai provider passano dalle Action di `app/Actions/` (niente Services)
5. **Datas tipizzate** — le coordinate viaggiano in classi `app/Datas/` (Spatie Data), non in array
6. **No Log statements** — Let Laravel handle exceptions
7. **Provider agnostic** — Code should work with any provider

## Standard Rules & Workflow

- [[BMAD Method](../../../../docs/wiki/concepts/bmad-method.md)]
- [[Context Engineering](../../../../docs/wiki/concepts/context-engineering.md)]
- [[LLM Wiki Governance](../../../../docs/wiki/concepts/llm-wiki-governance.md)]
- Bootstrap agenti e regole: `bashscripts/ai/wiki/concepts/agent-bootstrap-compact.md`, `bashscripts/ai/wiki/rules/00-TRIGGER_MAP.md

---

**Status**: ✅ Production  
**Last Updated**: 2026-11-19  
**Requirements**: PHP 8.4+, Laravel 13, Filament 5  
**PHPStan Level**: max (0 errori)


---

## Fonte: `docs/actions/update-coordinates-action.md`

---
title: "update coordinates action"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "update coordinates action"
issues: []
discussions: []
---

# `UpdateCoordinatesAction` (Spatie Queueable Action)

This document describes the `UpdateCoordinatesAction`, a Spatie Queueable Action responsible for handling the core business logic of geocoding and updating the geographic coordinates (latitude/longitude) of a collection of Eloquent models. It is designed to be highly reusable, type-safe, and capable of processing large batches efficiently.

## Location

`laravel/Modules/Geo/app/Actions/UpdateCoordinatesAction.php`

## Purpose

To encapsulate the geocoding process and coordinate update logic for various Eloquent models. This action supports bulk processing, error tracking, and adheres to Laraxot principles by separating business logic from UI concerns.

## Key Features

*   **Spatie Queueable Action:** Can be dispatched as a job to the queue, allowing for asynchronous processing of large datasets.
*   **Bulk Processing:** Designed to process a `Collection` of models efficiently.
*   **Delegated Geocoding:** Utilizes `Modules\Geo\Actions\GetAddressDataFromFullAddressAction` for the actual geocoding, ensuring modularity.
*   **Error Tracking:** Collects detailed error messages for each model that fails to update, returning them as part of the `UpdateCoordinatesResult`.
*   **Configurable Address Attribute:** Allows specifying which model attribute contains the full address for geocoding (defaults to `'full_address'`).
*   **Type-Safe:** Fully type-hinted and PHPStan-compliant (Level 10) for robust code.

## Usage Example

The action is typically invoked by a Filament action (like `UpdateCoordinatesBulkAction`) or directly within services/commands:

```php
use Illuminate\Database\Eloquent\Collection;
use Modules\Geo\Actions\UpdateCoordinatesAction;
use Modules\TechPlanner\Models\Client;

// Example: Processing a collection of Clients
$clientsToUpdate = Client::whereNull('latitude')->orWhereNull('longitude')->get();

/** @var UpdateCoordinatesAction $action */
$action = app(UpdateCoordinatesAction::class);
$result = $action->execute($clientsToUpdate);

if ($result->isCompleteSuccess()) {
    // All models updated successfully
} else {
    // Handle partial success or failures
    foreach ($result->errors as $error) {
        // Log or notify about $error['model'] and $error['error']
    }
}
```

## Technical Details

*   **Extends:** Uses `Spatie\QueueableAction\QueueableAction` trait.
*   **`execute(Collection $models, string $addressAttribute = 'full_address'): UpdateCoordinatesResult`:**
    *   Main entry point for the action.
    *   Iterates through the provided `$models` collection.
    *   For each model:
        *   Retrieves the `full_address` from the specified `$addressAttribute`.
        *   Invokes `GetAddressDataFromFullAddressAction` to perform geocoding.
        *   Updates the model's `latitude` and `longitude` attributes based on the geocoding result.
        *   Collects success/failure counts and detailed error messages.
    *   Returns an `UpdateCoordinatesResult` object containing processing statistics and errors.
*   **`getModelName(Model $model): string`:** A private helper method to generate a human-readable name for models, used primarily in error messages. It attempts to use common name attributes ('name', 'company_name', 'title', 'id') before falling back to class name and ID.

## `UpdateCoordinatesResult` Data Structure

The `UpdateCoordinatesResult` object contains:
*   `totalProcessed`: Total number of models attempted.
*   `successCount`: Number of models successfully updated.
*   `failureCount`: Number of models that failed to update.
*   `errors`: A `Collection` of arrays, each containing `model` (identifier) and `error` (message).

## Adherence to Laraxot Principles

*   **DRY (Don't Repeat Yourself):** Centralizes geocoding and coordinate update logic, preventing duplication across different Filament resources or other parts of the application.
*   **KISS (Keep It Simple, Stupid):** The action provides a clear, focused responsibility.
*   **SOLID (Single Responsibility Principle):** The action is solely responsible for updating coordinates based on addresses.
*   **Modularization:** Resides within the `Geo` module, encapsulating geography-related business logic.
*   **Separation of Concerns:** Clearly separates the geocoding business logic from UI actions (e.g., `UpdateCoordinatesBulkAction`).

## Related Documentation

*   [`UpdateCoordinatesBulkAction` Documentation](`./filament/actions/update-coordinates-bulk-action.md`)
*   [`GetAddressDataFromFullAddressAction` Documentation](`./get-address-data-from-full-address-action.md`)
*   [Spatie Queueable Actions](https://github.com/spatie/laravel-queueable-action)


---

## Fonte: `docs/activity/aggregati.md`

---
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "aggregati"
issues: []
discussions: []
title: Aggregati
description: Aggregati
extends: _layouts.documentation
section: content
---

# Aggregati {#aggregati}
Facilitano il processo decisionale basato su eventi passati.  
Classe che decide di registrare eventi in base a eventi passati.  

Per crearli eseguire
```php
php artisan make:aggregate YourNameAggregate
``` 
che creerà nella cartella /Aggregates
```php
namespace App\Aggregates;

use Spatie\EventSourcing\AggregateRoots\AggregateRoot;


class YourNameAggregate extends AggregateRoot
{
}
``` 

## Recupero di un aggregato
Un aggregato può essere recuperato con metodo statico in questo modo:
```php
YourNameAggregate::retrieve($uuid)
``` 
oppure
```php
$myAggregate = new YourNameAggregate();
$myAggregate->loadUuid($uuid);
``` 
utile quando si inseriscono radici aggregate in costruttori o classi in cui è supportata l'iniezione del metodo
```php
public function handle(YourNameAggregate $aggregate) {
    $aggregate->load($uuid);
    
    // ...
}
``` 

---

## Fonte: `docs/address-field.md`

---
title: "address field"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "address field"
issues: []
discussions: []
---

# Address Field Component — Geolocalizzazione con Reverse Geocoding

**Status**: ✅ Production
**View Path**: `resources/views/filament/components/address-field.blade.php`
**Namespace**: `geo::filament.components.address-field`

## Cos'è

Un componente Blade riutilizzabile che fornisce:
- Input field per indirizzo con `wire:model.live="data.address"`
- Pulsante "Usa la mia posizione" con geolocalizzazione browser
- **Reverse geocoding** via Nominatim (OpenStreetMap) — gratuito, senza API key
- Integrazione Livewire per aggiornare lo stato del componente padre

## Filosofia

> "La geolocalizzazione appartiene al dominio Geo. Chiunque abbia bisogno di un indirizzo geolocalizzato, chieda a Geo."

Questo componente è **cross-cutting**: qualsiasi modulo può usarlo senza accoppiarsi a un dominio specifico.

## Busy Feedback Rule

- `Usa la tua posizione` è una azione asincrona con permessi browser + rete.
- Il componente deve quindi mostrare uno stato busy visibile e accessibile durante:
  - richiesta geolocalizzazione
  - eventuale reverse geocoding
- Lo stato busy appartiene a Geo, non ai moduli consumatori.
- Fixcity o altri moduli non devono duplicare spinner o JS per questo flusso.
- Testo e stato runtime devono arrivare da chiavi `geo::address.*`, non da stringhe hardcoded.

### Dependency Direction

```
Fixcity → Geo    ✅ Fixcity dipende da Geo (dominio specifico → dominio generico)
Geo → Fixcity    ❌ Geo NON deve mai dipendere da Fixcity
Geo → Xot        ✅ Geo dipende da Xot (dominio generico → base classes)
```

## Utilizzo

### In un Filament Widget/Resource

```php
use Filament\Forms\Components\Placeholder;
use Illuminate\Support\HtmlString;

protected function getAddressComponent(): Component
{
    return Placeholder::make('address_section')
        ->label('')
        ->content(new HtmlString(
            \Blade::render('geo::filament.components.address-field', [
                'sprite' => '/themes/Sixteen/design-comuni/assets/bootstrap-italia/dist/svg/sprites.svg',
            ])
        ));
}
```

### Nel Form Schema

```php
public function getFormSchema(): array
{
    return [
        Wizard::make([
            $this->makeStepPrivacy(),
            $this->makeStepData(), // ← qui si usa getAddressComponent()
            $this->makeStepSummary(),
        ]),
    ];
}
```

## Traduzioni

Le chiavi sono nel namespace `geo::address.*`:

### Italiano (`lang/it/address.php`)

```php
return [
    'fields' => [
        'address' => [
            'label' => 'Luogo del disservizio',
            'placeholder' => 'Inserisci il luogo del disservizio',
        ],
        'use_my_location' => [
            'label' => 'Usa la tua posizione',
        ],
    ],
    'geolocation' => [
        'not_supported' => 'Geolocalizzazione non supportata dal browser.',
        'address_not_found' => 'Indirizzo non trovato.',
        'error' => 'Errore durante la geolocalizzazione.',
        'permission_denied' => 'Permesso di geolocalizzazione negato.',
    ],
];
```

### English (`lang/en/address.php`)

```php
return [
    'fields' => [
        'address' => [
            'label' => 'Issue location',
            'placeholder' => 'Enter the issue location',
        ],
        'use_my_location' => [
            'label' => 'Use my location',
        ],
    ],
    'geolocation' => [
        'not_supported' => 'Geolocation is not supported by your browser.',
        'address_not_found' => 'Address not found.',
        'error' => 'Error during geolocation.',
        'permission_denied' => 'Geolocation permission denied.',
    ],
];
```

## Architettura Tecnica

### Livewire State Update

Il componente aggiorna lo stato del widget padre usando `window.Livewire` (non `@this`):

```javascript
const component = window.Livewire?.components?.components()?.find(c =>
    c.el.closest('.fi-sch-step') !== null || c.el.querySelector('#wizard-address') !== null
);
if (component) {
    component.set('data.address', data.display_name);
}
```

**Perché non `@this`**: Il componente viene renderizzato tramite `Blade::render()` fuori dal contesto Livewire del widget padre, quindi `@this` (che compila a `$_instance`) sarebbe undefined.

### Reverse Geocoding

```
Utente clicca "Usa la mia posizione"
    ↓
navigator.geolocation.getCurrentPosition()
    ↓
lat/lng ottenuti dal browser
    ↓
fetch() → Nominatim API (OpenStreetMap)
    ↓
display_name → aggiorna wire:model="data.address"
```

### Nominatim (OpenStreetMap)

- **Gratuito**, nessun API key richiesto
- Supporto multilingua tramite `accept-language` parameter
- Rate limit: 1 request/second (rispettato da Usage Policy)
- Alternative: Google Geocoding, Mapbox, LocationIQ (configurati in Geo Actions)

## Componenti Correlati

| Componente | Path | Scopo |
|------------|------|-------|
| `address-field.blade.php` | `views/filament/components/` | Input indirizzo + geolocalizzazione |
| `google-address-lookup.blade.php` | `views/components/` | Autocomplete con Google Places |
| `AddressSection.php` | `app/Filament/Forms/Components/` | Sezione Filament per indirizzo strutturato |
| `AddressesField.php` | `app/Filament/Forms/Components/` | Campo multiplo indirizzi |
| `AddressColumn.php` | `app/Filament/Tables/Columns/` | Colonna tabella per indirizzi |

## Moduli Che Lo Usano

| Modulo | Widget | Scopo |
|--------|--------|-------|
| **Fixcity** | `CreateTicketWizardWidget` | Indirizzo per segnalazione |
| *(altri moduli possono usarlo)* | | |

## Regola Architetturale

> **MAI** copiare questo componente in un altro modulo.
> **SEMPRE** usare `geo::filament.components.address-field`.
>
> Vedi: [`MODULE-BOUNDARY-PHILOSOPHY.md`](../../Fixcity/docs/MODULE-BOUNDARY-PHILOSOPHY.md)


---

## Fonte: `docs/address-implementation.md`

---
title: "address implementation"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "address implementation"
issues: []
discussions: []
---

# Implementazione del Modello Address

## Panoramica

Il modello `Address` è un'implementazione robusta e flessibile progettata per gestire indirizzi in vari contesti applicativi, conforme a schema.org/PostalAddress e ottimizzata per il contesto italiano.

## Migrazione

La migrazione del database crea una tabella `addresses` con la seguente struttura:

```php
Schema::create('addresses', function (Blueprint $table) {
    $table->id();
    $table->nullableMorphs('addressable'); // Relazione polimorfica
    
    // Campi informativi
    $table->string('name')->nullable()->comment('Nome identificativo dell\'indirizzo');
    $table->text('description')->nullable()->comment('Descrizione opzionale');
    
    // Campi indirizzo (evitando prefissi ridondanti)
    $table->string('route')->nullable()->comment('Via/Piazza');
    $table->string('street_number')->nullable()->comment('Numero civico');
    $table->string('locality')->nullable()->comment('Comune/Città');
    $table->string('administrative_area_level_3')->nullable()->comment('Provincia');
    $table->string('administrative_area_level_2')->nullable()->comment('Regione');
    $table->string('administrative_area_level_1')->nullable()->comment('Stato/Paese');
    $table->string('country', 2)->nullable()->comment('Codice paese ISO');
    $table->string('postal_code', 20)->nullable()->comment('CAP');
    
    // Dati di geocoding
    $table->text('formatted_address')->nullable();
    $table->string('place_id')->nullable()->comment('ID Google Places');
    $table->decimal('latitude', 15, 10)->nullable();
    $table->decimal('longitude', 15, 10)->nullable();
    
    // Campi tipo indirizzo
    $table->string('type', 50)->nullable()->index()->comment('Tipo indirizzo (home, work, etc.)');
    $table->boolean('is_primary')->default(false)->index();
    
    // Dati aggiuntivi
    $table->json('extra_data')->nullable();
    
    // Timestamps e soft delete
    $table->timestamps();
    $table->softDeletes();
});
```

## Modello Implementato

Il modello `Address` è implementato come segue:

```php
<?php

declare(strict_types=1);

namespace Modules\Geo\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Collection;
use Modules\Geo\Contracts\HasGeolocation;

/**
 * Class Address - Modello per gli indirizzi conforme a schema.org/PostalAddress.
 * 
 * @see https://schema.org/PostalAddress
 */
class Address extends BaseModel implements HasGeolocation
{
    use \Modules\Xot\Models\Traits\HasXotFactory;
    use SoftDeletes;

    /**
     * Gli attributi che sono mass assignable.
     *
     * @var array<string>
     */
    protected $fillable = [
        'addressable_type',
        'addressable_id',
        'name',
        'description',
        'route',
        'street_number',
        'locality',
        'administrative_area_level_3', // Provincia
        'administrative_area_level_2', // Regione
        'administrative_area_level_1', // Stato/Paese
        'country',
        'postal_code',
        'formatted_address',
        'place_id',
        'latitude',
        'longitude',
        'is_primary',
        'type',
        'extra_data',
    ];

    /**
     * Gli attributi che dovrebbero essere convertiti.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'latitude' => 'float',
        'longitude' => 'float',
        'is_primary' => 'boolean',
        'extra_data' => 'array',
    ];

    /**
     * Costanti per i tipi di indirizzo.
     */
    public const TYPE_HOME = 'home';
    public const TYPE_WORK = 'work';
    public const TYPE_BILLING = 'billing';
    public const TYPE_SHIPPING = 'shipping';
    public const TYPE_HEADQUARTER = 'headquarter';
    public const TYPE_BRANCH = 'branch';
    public const TYPE_OTHER = 'other';

    /**
     * I tipi di indirizzo disponibili.
     *
     * @return array<string, string>
     */
    public static function getTypes(): array
    {
        return [
            self::TYPE_HOME => 'Casa',
            self::TYPE_WORK => 'Lavoro',
            self::TYPE_BILLING => 'Fatturazione',
            self::TYPE_SHIPPING => 'Spedizione',
            self::TYPE_HEADQUARTER => 'Sede centrale',
            self::TYPE_BRANCH => 'Filiale',
            self::TYPE_OTHER => 'Altro',
        ];
    }

    /**
     * Relazione polimorfica con l'entità a cui appartiene l'indirizzo.
     */
    public function addressable(): MorphTo
    {
        return $this->morphTo();
    }
    
    /**
     * Ottiene la latitudine.
     */
    public function getLatitude(): ?float
    {
        return $this->latitude;
    }

    /**
     * Ottiene la longitudine.
     */
    public function getLongitude(): ?float
    {
        return $this->longitude;
    }

    /**
     * Ottiene l'indirizzo formattato.
     */
    public function getFormattedAddress(): string
    {
        return (string) $this->formatted_address;
    }

    /**
     * Getter per l'indirizzo completo in formato italiano.
     */
    public function getFullAddressAttribute(): string
    {
        $parts = array_filter([
            $this->route . ($this->street_number ? ', ' . $this->street_number : ''),
            $this->locality,
            $this->administrative_area_level_3 ? $this->administrative_area_level_3 : null,
            $this->administrative_area_level_2 ? $this->administrative_area_level_2 : null,
            $this->postal_code,
            $this->country
        ]);

        return implode(', ', $parts);
    }

    /**
     * Getter per l'indirizzo strada.
     */
    public function getStreetAddressAttribute(): string
    {
        return trim(($this->route ?? '') . ($this->street_number ? ', ' . ($this->street_number ?? '') : ''));
    }

    /**
     * Verifica se l'indirizzo ha coordinate valide.
     */
    public function hasValidCoordinates(): bool
    {
        return null !== $this->latitude
            && null !== $this->longitude
            && $this->latitude >= -90
            && $this->latitude <= 90
            && $this->longitude >= -180
            && $this->longitude <= 180;
    }

    /**
     * Generazione automatica dell'indirizzo formattato durante il salvataggio.
     */
    protected static function booted(): void
    {
        static::saving(function (self $address): void {
            if (empty($address->formatted_address)) {
                $address->formatted_address = $address->getFullAddressAttribute();
            }
        });
    }
    
    /**
     * Restituisce i dati in formato Schema.org PostalAddress.
     * 
     * @see https://schema.org/PostalAddress
     * 
     * @return array<string, mixed>
     */
    public function toSchemaOrg(): array
    {
        return [
            '@context' => 'https://schema.org',
            '@type' => 'PostalAddress',
            'name' => $this->name,
            'description' => $this->description,
            'streetAddress' => $this->street_address,
            'addressLocality' => $this->locality,
            'addressSubregion' => $this->administrative_area_level_3, // Provincia
            'addressRegion' => $this->administrative_area_level_2, // Regione
            'addressCountry' => $this->country,
            'postalCode' => $this->postal_code,
        ];
    }

    /**
     * Metodo statico per creare un indirizzo da risposta Google Maps.
     */
    public static function createFromGoogleMaps(array $googleData, ?string $name = null, ?string $description = null): self
    {
        $components = collect($googleData['address_components'] ?? [])
            ->keyBy(fn($component) => $component['types'][0] ?? 'unknown');

        return self::create([
            'name' => $name,
            'description' => $description,
            'street_number' => $components->get('street_number')['long_name'] ?? null,
            'route' => $components->get('route')['long_name'] ?? null,
            'locality' => $components->get('locality')['long_name'] ?? 
                         $components->get('administrative_area_level_3')['long_name'] ?? null,
            'administrative_area_level_3' => $components->get('administrative_area_level_2')['long_name'] ?? null, // Provincia
            'administrative_area_level_2' => $components->get('administrative_area_level_1')['long_name'] ?? null, // Regione
            'administrative_area_level_1' => $components->get('country')['long_name'] ?? null,
            'country' => $components->get('country')['short_name'] ?? null,
            'postal_code' => $components->get('postal_code')['long_name'] ?? null,
            'formatted_address' => $googleData['formatted_address'] ?? null,
            'place_id' => $googleData['place_id'] ?? null,
            'latitude' => $googleData['geometry']['location']['lat'] ?? null,
            'longitude' => $googleData['geometry']['location']['lng'] ?? null,
        ]);
    }

    /**
     * Scope per cercare indirizzi nelle vicinanze.
     */
    public function scopeNearby(Builder $query, float $latitude, float $longitude, float $radiusKm = 10): Builder
    {
        return $query->selectRaw("
            *,
            (6371 * acos(cos(radians(?)) * cos(radians(latitude)) * cos(radians(longitude) - radians(?)) + sin(radians(?)) * sin(radians(latitude)))) AS distance
        ", [$latitude, $longitude, $latitude])
        ->having('distance', '<', $radiusKm)
        ->orderBy('distance');
    }
}
```

## Spiegazione dei Campi

### 1. Relazione Polimorfica (`addressable_type`, `addressable_id`)

Questi campi consentono al modello di essere associato a qualsiasi altra entità del sistema (utenti, negozi, organizzazioni, ecc.) tramite relazione polimorfica.

### 2. Campi Informativi

- `name`: Nome identificativo dell'indirizzo (es. "Casa", "Ufficio centrale")
- `description`: Descrizione aggiuntiva dell'indirizzo
- `type`: Tipo di indirizzo (casa, lavoro, fatturazione, ecc.)
- `is_primary`: Indica se è l'indirizzo principale

### 3. Componenti dell'Indirizzo

- `route`: Via/Strada (es. "Via Roma")
- `street_number`: Numero civico (es. "123")
- `locality`: Località/Città (es. "Milano")
- `administrative_area_level_3`: Provincia (es. "MI")
- `administrative_area_level_2`: Regione (es. "Lombardia")
- `administrative_area_level_1`: Stato/Paese (es. "Italia")
- `country`: Codice paese ISO (es. "IT")
- `postal_code`: CAP (es. "20100")

### 4. Dati di Geocoding

- `formatted_address`: Indirizzo formattato completo
- `place_id`: ID del luogo (es. Google Place ID)
- `latitude`: Latitudine geografica
- `longitude`: Longitudine geografica

### 5. Dati Aggiuntivi

- `extra_data`: Campo JSON per memorizzare dati aggiuntivi non standard

## Metodi Principali

### 1. Getters e Accessors

- `getFullAddressAttribute()`: Restituisce l'indirizzo completo formattato
- `getStreetAddressAttribute()`: Restituisce solo la parte della via e numero civico
- `getLatitude()`, `getLongitude()`, `getFormattedAddress()`: Implementazioni dell'interfaccia HasGeolocation

### 2. Validazione

- `hasValidCoordinates()`: Verifica se le coordinate geografiche sono valide

### 3. Integrazione Schema.org

- `toSchemaOrg()`: Restituisce l'indirizzo in formato Schema.org PostalAddress

### 4. Integrazione Google Maps

- `createFromGoogleMaps()`: Crea un indirizzo a partire dai dati restituiti dalle API Google Maps

### 5. Query Geografiche

- `scopeNearby()`: Cerca indirizzi entro un certo raggio da un punto geografico

## Utilizzo

### 1. Associazione a un Modello

```php
// Associare un indirizzo a un utente
$user->addresses()->create([
    'type' => Address::TYPE_HOME,
    'route' => 'Via Roma',
    'street_number' => '123',
    'locality' => 'Milano',
    'administrative_area_level_3' => 'MI',
    'administrative_area_level_2' => 'Lombardia',
    'postal_code' => '20100',
    'country' => 'IT',
]);
```

### 2. Ricerca Geografica

```php
// Trova tutti i negozi entro 5 km da un punto
$nearbyShops = Shop::whereHas('addresses', function ($query) use ($lat, $lng) {
    $query->nearby($lat, $lng, 5);
})->get();
```

### 3. Output Schema.org

```php
// In una vista Blade
<script type="application/ld+json">
    {{ json_encode($address->toSchemaOrg()) }}
</script>
```

## Considerazioni sulla Scelta dei Nomi dei Campi

### 1. Evitare il Prefisso "address_"

Abbiamo scelto di evitare il prefisso "address_" nei nomi dei campi per diverse ragioni:

- **Ridondanza**: La tabella si chiama già "addresses", quindi il prefisso sarebbe ridondante
- **Leggibilità**: `addresses.locality` è più leggibile di `addresses.address_locality`
- **Integrazione API**: I nomi senza prefisso si allineano meglio con le API di geocoding
- **Convenzioni Laravel**: Segue le convenzioni di naming di Laravel

### 2. Uso dei Campi Specifici per l'Italia

Abbiamo scelto campi che supportano la struttura amministrativa italiana:

- `administrative_area_level_3`: Per la provincia italiana
- `administrative_area_level_2`: Per la regione italiana
- `administrative_area_level_1`: Per lo stato/paese

Questi nomi sono anche compatibili con la risposta delle API Google Maps, facilitando l'integrazione.

## Trait HasAddress: filosofia, logica e best practice

### Quando usare un trait per la gestione degli indirizzi?

Quando più modelli (es. Studio, User, Azienda, ecc.) devono gestire relazioni, metodi e logica comuni sugli indirizzi, è opportuno estrarre questa logica in un trait riusabile, chiamato ad esempio `HasAddress`.

### Cosa contiene il trait HasAddress?
- Relazione polimorfica addresses()
- Metodo primaryAddress() per ottenere l'indirizzo principale
- Metodo getFullAddress() per l'indirizzo completo formattato
- Altri metodi di utilità (getCity, getPostalCode, ecc.)

### Vantaggi
- **DRY**: nessuna duplicazione di codice tra modelli diversi
- **KISS**: la logica è centralizzata e facilmente manutenibile
- **Coerenza**: tutti i modelli che usano indirizzi espongono la stessa API
- **Testabilità**: i metodi comuni sono facilmente testabili e mockabili
- **Override**: ogni modello può estendere/overrideare i metodi se serve

### Filosofia
- Il trait è la via della riusabilità: un solo punto di verità per la logica degli indirizzi
- La relazione addresses() è sempre su 'model' (vedi architettura.md)
- La logica di formattazione e selezione dell'indirizzo principale è condivisa

### Religione
- "Non duplicare mai la logica degli indirizzi: il trait HasAddress è il tuo unico tempio"

### Politica
- Ogni modulo che gestisce entità con indirizzi deve usare il trait HasAddress
- La governance della logica degli indirizzi è centralizzata nel modulo Geo

### Zen
- "Un solo trait per domarli tutti, un solo trait per trovarli, un solo trait per portarli e nel database unirli"

### Esempio di implementazione

```php
namespace Modules\Geo\Models\Traits;

use Illuminate\Database\Eloquent\Relations\MorphMany;
use Modules\Geo\Models\Address;

trait HasAddress
{
    /**
     * Relazione polimorfica con Address.
     */
    public function addresses(): MorphMany
    {
        return $this->morphMany(Address::class, 'model');
    }

    /**
     * Ottiene l'indirizzo principale.
     */
    public function primaryAddress(): ?Address
    {
        return $this->addresses()->where('is_primary', true)->first();
    }

    /**
     * Ottiene l'indirizzo completo formattato.
     */
    public function getFullAddress(): ?string
    {
        $address = $this->primaryAddress();
        return $address ? $address->getFormattedAddress() : null;
    }

    // Altri metodi di utilità (getCity, getPostalCode, ecc.)
}
```

### Come usarlo in un modello

```php
use Modules\Geo\Models\Traits\HasAddress;

class Studio extends Model
{
    use HasAddress;
    // ...
}
```

### Collegamenti
- Vedi anche: [architecture.md](architecture-01.md), [place-address-schemaorg.md](domain-12.md#place-address-schemaorg-66a624cca9)
- Regole generali: Xot/project_docs/filosofia.md, Xot/project_docs/zen.md

## Best practice Filament

- La UI Filament per Address va sempre riusata tramite AddressResource::getFormSchema() nei moduli consumer (es. StudioResource, UserResource, ecc.).
- Aggiornare sempre la documentazione e i collegamenti relativi.

## Collegamenti
- [models/address.md](domain-04.md)
- [filament.md](domain-15.md#filament-d8de7d19cd)
- [has-address-trait.md](domain-11.md#has-address-trait-74fcb74ed6)

## Conclusione

Questo modello `Address` fornisce una struttura robusta, flessibile e riutilizzabile per gestire indirizzi in vari contesti applicativi, ottimizzata per il contesto italiano e conforme agli standard di schema.org.

## Perché i collegamenti sono sempre relativi?

- **Logica**: I link relativi rendono la documentazione portabile, versionabile e refactor-friendly.
- **Politica**: Ogni modulo deve essere autonomo e la sua documentazione navigabile anche se spostata.
- **Filosofia**: Un solo punto di verità, nessun path assoluto, nessun lock-in.
- **Religione**: "Non avrai altro path all'infuori del relativo".
- **Zen**: Serenità nella navigazione, nessun errore di path, nessun link rotto dopo un refactor.


---

## Fonte: `docs/address-translation-fixes-1.md`

---
title: "address translation fixes 1"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "address translation fixes 1"
issues: []
discussions: []
---

# Correzioni Traduzioni Address - Gennaio 2025

## Problema Identificato

Il file `laravel/Modules/Geo/lang/it/address.php` conteneva problemi critici:

### 1. **Helper Text Uguale alla Chiave**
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

### 2. **Label Uguale alla Chiave - NUOVO PROBLEMA**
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

### 3. **Valori Non Tradotti**
- `'label' => 'region'` invece di `'label' => 'Regione'`
- `'placeholder' => 'region'` invece di `'placeholder' => 'Inserisci la regione'`
- `'label' => 'cap'` invece di `'label' => 'CAP'`

### 4. **Sintassi Obsoleta**
- Uso di `array()` invece di `[]`
- Mancanza di `declare(strict_types=1)`

### 5. **Sintassi Obsoleta Array() - Gennaio 2025**
- **Problema**: Uso di `array()` invece di sintassi breve `[]`
- **Motivazione**: La sintassi `array()` è obsoleta e meno leggibile
- **Standard**: Utilizzare sempre sintassi breve `[]` per coerenza
- **Beneficio**: Codice più moderno e mantenibile

## Motivazioni delle Correzioni

### 1. **Evitare Duplicazione**
- **Problema**: Mostrare lo stesso testo due volte nell'interfaccia
- **Soluzione**: Impostare `helper_text = ''` quando uguale alla chiave
- **Beneficio**: Interfacce pulite e professionali

### 2. **Localizzazione Completa**
- **Problema**: Valori non tradotti nelle interfacce
- **Soluzione**: Tradurre sempre i valori in italiano appropriato
- **Beneficio**: Interfacce completamente localizzate

### 3. **Coerenza UX**
- **Regola**: Mantenere standard di design moderni
- **Motivazione**: Evitare confusione nell'utente
- **Coerenza**: Struttura uniforme in tutte le traduzioni

### 4. **Standard PHP Moderni**
- **Problema**: Sintassi obsoleta `array()`
- **Soluzione**: Utilizzare sintassi breve `[]`
- **Beneficio**: Codice più leggibile e mantenibile

## Soluzioni Applicate

### 1. **Correzione Label Uguale alla Chiave**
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

### 2. **Correzione Helper Text**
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

### 3. **Traduzioni Appropriate**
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
# CORREZIONI CRITICHE - 6 Agosto 2025

## Errori Gravissimi Identificati e Corretti

### 1. Label in Inglese nel File Italiano
PROBLEMA CRITICO: Nel file `it/address.php` erano presenti etichette in inglese invece che in italiano.

### 2. Sintassi Array() Obsoleta
PROBLEMA: Presenza di sintassi `array()` invece di `[]`.

## Correzioni Applicate

### 1. Traduzioni Corrette
- `'cap'` → `'CAP'` con placeholder e help appropriati
- `'region'` → `'Regione'` con traduzioni complete
- `'province'` → `'Provincia'` con traduzioni complete

### 2. Struttura Standardizzata
- Sintassi convertita da `array()` a `[]`
- Ordine standardizzato delle proprietà
- Aggiunti `help` mancanti
- Struttura uniforme per tutti i campi

## Regole Applicate

1. MAI etichette in inglese nei file di traduzione italiana
2. SEMPRE sintassi array breve `[]`
3. SEMPRE struttura espansa completa
4. SEMPRE `helper_text` vuoto quando uguale alla chiave
5. SEMPRE aggiungere `help` descrittivo

**Data correzione**: 6 Agosto 2025
**Status**: RISOLTO
- `'aaa'` → Rimossi (campi di test)

### 4. **Sintassi Moderna**
- Convertito da `array()` a `[]`
- Aggiunto `declare(strict_types=1)`

### 5. **Correzione Sintassi Obsoleta Array() - Gennaio 2025**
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

## Regola Critica Applicata

**MAI togliere contenuto dalle traduzioni, solo aggiungere o migliorare**

- ✅ **Aggiunto**: Traduzioni appropriate per tutti i campi
- ✅ **Migliorato**: Helper text e descrizioni
- ✅ **Mantenuto**: Tutti i campi esistenti
- ✅ **Corretto**: Sintassi e struttura

## Applicazione Multilingua

Le stesse correzioni sono state applicate a:
- `laravel/Modules/Geo/lang/it/address.php` - Italiano
- `laravel/Modules/Geo/lang/en/address.php` - Inglese
- `laravel/Modules/Geo/lang/de/address.php` - Tedesco

## Collegamenti

- [README Modulo Geo](domain-01.md) - Documentazione principale
- [Translation Standards](../../Lang/docs/wiki/reference/raccolta-funzionalita-parte-e.md#translation-helper-text-standards-b5aa1eeda1) - Standard traduzioni
- [Address Implementation](domain-01.md) - Implementazione indirizzi

---

**Ultimo aggiornamento**: 27 Gennaio 2025


---

## Fonte: `docs/address-translation-fixes.md`

---
title: "address translation fixes"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "address translation fixes"
issues: []
discussions: []
---

# Correzioni Traduzioni Address - Gennaio 2025

## Problema Identificato

Il file `laravel/Modules/Geo/lang/it/address.php` conteneva problemi critici:

### 1. **Helper Text Uguale alla Chiave**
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

### 2. **Label Uguale alla Chiave - NUOVO PROBLEMA**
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

### 3. **Valori Non Tradotti**
- `'label' => 'region'` invece di `'label' => 'Regione'`
- `'placeholder' => 'region'` invece di `'placeholder' => 'Inserisci la regione'`
- `'label' => 'cap'` invece di `'label' => 'CAP'`

### 4. **Sintassi Obsoleta**
- Uso di `array()` invece di `[]`
- Mancanza di `declare(strict_types=1)`

### 5. **Sintassi Obsoleta Array() - Gennaio 2025**
- **Problema**: Uso di `array()` invece di sintassi breve `[]`
- **Motivazione**: La sintassi `array()` è obsoleta e meno leggibile
- **Standard**: Utilizzare sempre sintassi breve `[]` per coerenza
- **Beneficio**: Codice più moderno e mantenibile

## Motivazioni delle Correzioni

### 1. **Evitare Duplicazione**
- **Problema**: Mostrare lo stesso testo due volte nell'interfaccia
- **Soluzione**: Impostare `helper_text = ''` quando uguale alla chiave
- **Beneficio**: Interfacce pulite e professionali

### 2. **Localizzazione Completa**
- **Problema**: Valori non tradotti nelle interfacce
- **Soluzione**: Tradurre sempre i valori in italiano appropriato
- **Beneficio**: Interfacce completamente localizzate

### 3. **Coerenza UX**
- **Regola**: Mantenere standard di design moderni
- **Motivazione**: Evitare confusione nell'utente
- **Coerenza**: Struttura uniforme in tutte le traduzioni

### 4. **Standard PHP Moderni**
- **Problema**: Sintassi obsoleta `array()`
- **Soluzione**: Utilizzare sintassi breve `[]`
- **Beneficio**: Codice più leggibile e mantenibile

## Soluzioni Applicate

### 1. **Correzione Label Uguale alla Chiave**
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

### 2. **Correzione Helper Text**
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

### 3. **Traduzioni Appropriate**
- `'region'` → `'Regione'`
- `'province'` → `'Provincia'`
- `'cap'` → `'CAP'`

---

title: "address translation fixes"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "address translation fixes"
issues: []
discussions: []
# CORREZIONI CRITICHE - 6 Agosto 2025

## Errori Gravissimi Identificati e Corretti

### 1. Label in Inglese nel File Italiano
PROBLEMA CRITICO: Nel file `it/address.php` erano presenti etichette in inglese invece che in italiano.

### 2. Sintassi Array() Obsoleta
PROBLEMA: Presenza di sintassi `array()` invece di `[]`.

## Correzioni Applicate

### 1. Traduzioni Corrette
- `'cap'` → `'CAP'` con placeholder e help appropriati
- `'region'` → `'Regione'` con traduzioni complete
- `'province'` → `'Provincia'` con traduzioni complete

### 2. Struttura Standardizzata
- Sintassi convertita da `array()` a `[]`
- Ordine standardizzato delle proprietà
- Aggiunti `help` mancanti
- Struttura uniforme per tutti i campi

## Regole Applicate

1. MAI etichette in inglese nei file di traduzione italiana
2. SEMPRE sintassi array breve `[]`
3. SEMPRE struttura espansa completa
4. SEMPRE `helper_text` vuoto quando uguale alla chiave
5. SEMPRE aggiungere `help` descrittivo

**Data correzione**: 6 Agosto 2025
**Status**: RISOLTO
- `'aaa'` → Rimossi (campi di test)

### 4. **Sintassi Moderna**
- Convertito da `array()` a `[]`
- Aggiunto `declare(strict_types=1)`

### 5. **Correzione Sintassi Obsoleta Array() - Gennaio 2025**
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

## Regola Critica Applicata

**MAI togliere contenuto dalle traduzioni, solo aggiungere o migliorare**

- ✅ **Aggiunto**: Traduzioni appropriate per tutti i campi
- ✅ **Migliorato**: Helper text e descrizioni
- ✅ **Mantenuto**: Tutti i campi esistenti
- ✅ **Corretto**: Sintassi e struttura

## Applicazione Multilingua

Le stesse correzioni sono state applicate a:
- `laravel/Modules/Geo/lang/it/address.php` - Italiano
- `laravel/Modules/Geo/lang/en/address.php` - Inglese  
- `laravel/Modules/Geo/lang/de/address.php` - Tedesco

## Collegamenti

- [README Modulo Geo](domain-01.md) - Documentazione principale
- [Translation Standards](../../Lang/docs/wiki/reference/raccolta-funzionalita-parte-e.md#translation-helper-text-standards-b5aa1eeda1) - Standard traduzioni
- [Address Implementation](domain-01.md) - Implementazione indirizzi

---

**Ultimo aggiornamento**: 27 Gennaio 2025  


---

## Fonte: `docs/addressresource-improvements.md`

---
title: "addressresource improvements"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "addressresource improvements"
issues: []
discussions: []
---

# Suggerimenti di Miglioramento per AddressResource.php

**File**: `/laravel/Modules/Geo/app/Filament/Resources/AddressResource.php`  
**Priorità**: Alta (per performance e manutenibilità)

## 🎯 Obiettivi di Miglioramento

1. **Performance**: Ridurre query N+1 e ottimizzare caricamento dati
2. **UX**: Migliorare esperienza utente con feedback e validazioni
3. **Codice**: Refactoring per maggiore leggibilità e manutenibilità
4. **Sicurezza**: Aggiungere validazioni e sanitizzazione
5. **Funzionalità**: Implementare features mancanti

## 🚀 Miglioramenti Prioritari

### 1. **Ottimizzazione Performance** (Priorità: ALTA)

#### Problema: Query N+1 nei Select dinamici
**Soluzione proposta:**
```php
// Implementare caching per opzioni geografiche
protected static function getCachedRegions(): array
{
    return Cache::remember('geo.regions', 3600, function () {
        return Region::orderBy('name')->pluck('name', 'id')->toArray();
    });
}

protected static function getCachedProvinces(int $regionId): array
{
    return Cache::remember("geo.provinces.{$regionId}", 3600, function () use ($regionId) {
        return Province::where('region_id', $regionId)
            ->orderBy('name')
            ->pluck('name', 'id')
            ->toArray();
    });
}
```

#### Problema: Query ripetute per CAP
**Soluzione proposta:**
- Implementare una tabella di lookup `postal_codes` con relazioni pre-calcolate
- Utilizzare eager loading per le relazioni geografiche

### 2. **Miglioramento UX/UI** (Priorità: ALTA)

#### Integrazione Google Maps
**Implementazione suggerita:**
```php
// Aggiungere campo mappa nel form
'map' => Map::make('location')
    ->mapControls([
        'mapTypeControl' => true,
        'scaleControl' => true,
        'streetViewControl' => true,
        'rotateControl' => true,
        'fullscreenControl' => true,
        'searchBoxControl' => false,
    ])
    ->height(fn () => '400px')
    ->defaultZoom(15)
    ->autocomplete('route')
    ->autocompleteReverse(true)
    ->reverseGeocode([
        'street_number' => '%n',
        'route' => '%S',
        'locality' => '%L',
        'administrative_area_level_2' => '%A1',
        'administrative_area_level_1' => '%A2',
        'postal_code' => '%z',
    ])
    ->columnSpanFull(),
```

#### Loading States e Feedback
**Implementazione suggerita:**
```php
// Aggiungere loading states ai Select
'administrative_area_level_2' => Select::make('administrative_area_level_2')
    ->options(function (Get $get) {
        // ... logica esistente
    })
    ->searchable()
    ->required()
    ->live()
    ->loadingMessage('Caricamento province...')
    ->noSearchResultsMessage('Nessuna provincia trovata')
    ->searchPrompt('Cerca una provincia...')
```

### 3. **Refactoring del Codice** (Priorità: MEDIA)

#### Estrazione della Logica in Service Classes
**Struttura proposta:**
```php
// App/Services/GeoDataService.php
class GeoDataService
{
    public function getRegionOptions(): array
    public function getProvinceOptions(int $regionId): array  
    public function getLocalityOptions(int $regionId, int $provinceId): array
    public function getPostalCodeOptions(int $regionId, int $provinceId, ?int $localityId = null): array
}

// Nel Resource
public static function getFormSchema(): array
{
    $geoService = app(GeoDataService::class);
    
    return [
        // Utilizzo del service per le opzioni
        'administrative_area_level_1' => Select::make('administrative_area_level_1')
            ->options(fn() => $geoService->getRegionOptions())
            // ...
    ];
}
```

#### Pulizia del Codice
**Miglioramenti specifici:**
1. **Rimuovere spazi vuoti** nelle linee 49-51
2. **Standardizzare formattazione** degli array
3. **Rinominare variabili** (`$res` → `$options`)
4. **Aggiungere type hints** completi
5. **Estrarre costanti** per valori magici

### 4. **Validazioni e Sicurezza** (Priorità: MEDIA)

#### Validazioni Geografiche
**Implementazione suggerita:**
```php
// Custom validation rules
'locality' => Select::make('locality')
    ->options(/* ... */)
    ->rules([
        'required',
        new ValidGeographicCombination('locality', 'administrative_area_level_2', 'administrative_area_level_1')
    ]),

'postal_code' => Select::make('postal_code')
    ->options(/* ... */)
    ->rules([
        'required',
        'regex:/^\d{5}$/',
        new ValidPostalCodeForLocality()
    ]),
```

#### Sanitizzazione Input
```php
'route' => Forms\Components\TextInput::make('route')
    ->required()
    ->maxLength(255)
    ->dehydrateStateUsing(fn ($state) => trim(strip_tags($state)))
    ->rules(['required', 'string', 'max:255', 'regex:/^[a-zA-Z0-9\s\.\,\-\']+$/u']),
```

### 5. **Nuove Funzionalità** (Priorità: BASSA)

#### Implementazione getSearchStep()
**Funzionalità proposta:**
```php
public static function getSearchStep(): array
{
    return [
        'search_address' => Forms\Components\TextInput::make('search_address')
            ->label('Cerca indirizzo')
            ->placeholder('Inserisci via, città o CAP...')
            ->suffixAction(
                Forms\Components\Actions\Action::make('search')
                    ->icon('heroicon-o-magnifying-glass')
                    ->action(function ($state, $set) {
                        // Integrazione con Google Geocoding API
                        $results = app(GeocodeService::class)->search($state);
                        // Popolare i campi con i risultati
                    })
            ),
    ];
}
```

#### Gestione Indirizzi Multipli
**Funzionalità proposta:**
- Wizard multi-step per inserimento guidato
- Validazione indirizzi in tempo reale
- Suggerimenti automatici basati su input parziali
- Import/Export indirizzi da CSV

## 🔧 Implementazione Graduale

### Fase 1 (Settimana 1-2): Ottimizzazioni Critiche
- [ ] Implementare caching per query geografiche
- [ ] Refactoring Select options con Service class
- [ ] Pulizia codice e formattazione
- [ ] Aggiungere loading states

### Fase 2 (Settimana 3-4): UX e Validazioni  
- [ ] Integrazione Google Maps nel form
- [ ] Implementare validazioni geografiche
- [ ] Aggiungere feedback utente migliorato
- [ ] Sanitizzazione input

### Fase 3 (Settimana 5-6): Funzionalità Avanzate
- [ ] Implementare getSearchStep() completo
- [ ] Aggiungere wizard multi-step
- [ ] Import/Export funzionalità
- [ ] Testing e ottimizzazioni finali

## 📈 Benefici Attesi

### Performance
- **-70%** tempo di caricamento Select dinamici
- **-50%** query database per form rendering
- **+90%** cache hit rate per dati geografici

### UX
- **+80%** facilità inserimento indirizzi
- **+60%** accuratezza dati geografici
- **-40%** errori di validazione

### Manutenibilità
- **+90%** leggibilità codice
- **+70%** facilità testing
- **-50%** complessità ciclomatica

## 🧪 Testing Strategy

### Unit Tests
- Service classes per logica geografica
- Validation rules personalizzate
- Cache mechanisms

### Integration Tests  
- Form submission completa
- Cascade updates tra Select
- Google Maps integration

### E2E Tests
- User journey completo inserimento indirizzo
- Validazione cross-browser
- Performance testing

## 📋 Checklist Pre-Implementazione

- [ ] Backup database esistente
- [ ] Setup ambiente di test
- [ ] Configurazione Google Maps API
- [ ] Preparazione dati di test geografici
- [ ] Review architetturale con team
- [ ] Pianificazione rollback strategy


---

## Fonte: `docs/addressresource_analysis.md`

---
title: "addressresource analysis"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "addressresource analysis"
issues: []
discussions: []
---

# Analisi AddressResource.php

**Data analisi**: 2025-07-30  
**File**: `/laravel/Modules/Geo/app/Filament/Resources/AddressResource.php`  
**Stato**: Analizzato completamente (404 righe)

## 📋 Panoramica Generale

La classe `AddressResource` è un Resource di Filament che gestisce l'interfaccia amministrativa per gli indirizzi nel modulo Geo. Estende `XotBaseResource` e fornisce funzionalità CRUD complete per la gestione degli indirizzi con integrazione geografica.

### Caratteristiche Principali
- **Modello**: `Address::class`
- **Gruppo di navigazione**: "Geo"
- **Ordinamento**: 3
- **Funzionalità**: Gestione indirizzi con gerarchia amministrativa italiana (Regione → Provincia → Località → CAP)

## 🏗️ Struttura della Classe

### Proprietà Statiche
```php
protected static ?string $model = Address::class;
protected static ?string $navigationGroup = "Geo";
protected static ?int $navigationSort = 3;
```

### Metodi Principali
1. **`getFormSchema()`** - Schema del form per creazione/modifica
2. **`getSearchStep()`** - Step di ricerca (non implementato completamente)
3. **`getTableColumns()`** - Colonne della tabella di visualizzazione
4. **`getTableFilters()`** - Filtri per la tabella
5. **`getTableActions()`** - Azioni disponibili sui record

## 📝 Analisi Dettagliata dei Metodi

### 1. getFormSchema() - Schema del Form

**Campi implementati:**
- **name**: TextInput per il nome dell'indirizzo (max 255 caratteri)
- **country**: TextInput nascosto, default "Italia"
- **administrative_area_level_1**: Select per Regioni (con dipendenze)
- **administrative_area_level_2**: Select per Province (dipende da Regione)
- **locality**: Select per Località/Comuni (dipende da Regione + Provincia)
- **postal_code**: Select per CAP (dipende da gerarchia completa)
- **route**: TextInput per via/strada (obbligatorio, max 255)
- **street_number**: TextInput per numero civico (max 20)
- **is_primary**: Toggle per indirizzo primario

**Logica delle Dipendenze:**
```
Regione → Province → Località → CAP
    ↓         ↓         ↓        ↓
   Reset   Reset    Reset   Finale
```

**Problemi Identificati:**
1. **Spazi vuoti inutili** nelle linee 49-51
2. **Inconsistenza nella formattazione** degli array
3. **Query N+1 potenziali** nei Select dinamici
4. **Mancanza di validazione** per combinazioni geografiche
5. **Gestione errori assente** nelle closure

### 2. getSearchStep() - Step di Ricerca
- **Stato**: Metodo vuoto, non implementato
- **Potenziale**: Integrazione con Google Maps per ricerca indirizzi

### 3. getTableColumns() - Colonne Tabella

**Colonne principali:**
- ID, Nome, Tipo indirizzo
- Gerarchia geografica (Località, Provincia, Regione)
- Via, numero civico, CAP
- Coordinate (lat/lng)
- Flags (primario, attivo)
- Timestamps

**Caratteristiche:**
- Colonne toggleable per personalizzazione vista
- Ordinamento disponibile
- Alcune colonne nascoste di default

### 4. getTableFilters() - Filtri

**Filtri implementati:**
- **type**: SelectFilter per tipo indirizzo (Fatturazione, Spedizione, Casa, Lavoro, Altro)
- **is_primary**: TernaryFilter per indirizzo primario
- **locality**: SelectFilter dinamico per località
- **administrative_area_level_3**: SelectFilter per province
- **administrative_area_level_2**: SelectFilter per regioni

### 5. getTableActions() - Azioni

**Azioni standard:**
- Edit, View, Delete

**Azione personalizzata:**
- **setPrimary**: Imposta indirizzo come primario
  - Visibile solo se non è già primario
  - Richiede conferma
  - Aggiorna automaticamente altri indirizzi dello stesso modello

## 🔍 Dipendenze e Relazioni

### Modelli Utilizzati
- `Address` - Modello principale
- `Region` - Regioni italiane
- `Province` - Province italiane  
- `Locality` - Comuni/Località
- `Comune` - Importato ma non utilizzato

### Enum e Tipi
- `AddressTypeEnum` - Tipi di indirizzo (BILLING, SHIPPING, HOME, WORK, OTHER)

### Pacchetti Esterni
- **Filament** - Framework admin panel
- **FilamentGoogleMaps** - Integrazione mappe (importato ma non utilizzato nel form)

## ⚠️ Problemi e Criticità Identificate

### 1. **Performance**
- Query ripetute nei Select dinamici
- Mancanza di caching per opzioni geografiche
- Possibili query N+1 nelle relazioni

### 2. **Codice**
- Spazi vuoti inutili
- Formattazione inconsistente
- Variabile `$res` ripetuta
- Mancanza di type hints in alcune closure

### 3. **Validazione**
- Nessuna validazione per combinazioni geografiche valide
- Mancanza di controlli su coordinate
- Assenza di validazione CAP-Località

### 4. **UX/UI**
- Mappa Google importata ma non utilizzata nel form
- Mancanza di feedback visivo durante caricamento Select
- Nessuna gestione errori per l'utente

### 5. **Sicurezza**
- Nessuna sanitizzazione input geografici
- Mancanza di rate limiting per query esterne

## 📊 Metriche del Codice

- **Righe totali**: 404
- **Metodi**: 5
- **Complessità ciclomatica**: Media-Alta (per le closure nei Select)
- **Dipendenze**: 11 import
- **Modelli coinvolti**: 5


---

## Fonte: `docs/addressresource_improvements.md`

---
title: "addressresource improvements"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "addressresource improvements"
issues: []
discussions: []
---

# Suggerimenti di Miglioramento per AddressResource.php

**Data**: 2025-07-30  
**File**: `/laravel/Modules/Geo/app/Filament/Resources/AddressResource.php`  
**Priorità**: Alta (per performance e manutenibilità)

## 🎯 Obiettivi di Miglioramento

1. **Performance**: Ridurre query N+1 e ottimizzare caricamento dati
2. **UX**: Migliorare esperienza utente con feedback e validazioni
3. **Codice**: Refactoring per maggiore leggibilità e manutenibilità
4. **Sicurezza**: Aggiungere validazioni e sanitizzazione
5. **Funzionalità**: Implementare features mancanti

## 🚀 Miglioramenti Prioritari

### 1. **Ottimizzazione Performance** (Priorità: ALTA)

#### Problema: Query N+1 nei Select dinamici
**Soluzione proposta:**
```php
// Implementare caching per opzioni geografiche
protected static function getCachedRegions(): array
{
    return Cache::remember('geo.regions', 3600, function () {
        return Region::orderBy('name')->pluck('name', 'id')->toArray();
    });
}

protected static function getCachedProvinces(int $regionId): array
{
    return Cache::remember("geo.provinces.{$regionId}", 3600, function () use ($regionId) {
        return Province::where('region_id', $regionId)
            ->orderBy('name')
            ->pluck('name', 'id')
            ->toArray();
    });
}
```

#### Problema: Query ripetute per CAP
**Soluzione proposta:**
- Implementare una tabella di lookup `postal_codes` con relazioni pre-calcolate
- Utilizzare eager loading per le relazioni geografiche

### 2. **Miglioramento UX/UI** (Priorità: ALTA)

#### Integrazione Google Maps
**Implementazione suggerita:**
```php
// Aggiungere campo mappa nel form
'map' => Map::make('location')
    ->mapControls([
        'mapTypeControl' => true,
        'scaleControl' => true,
        'streetViewControl' => true,
        'rotateControl' => true,
        'fullscreenControl' => true,
        'searchBoxControl' => false,
    ])
    ->height(fn () => '400px')
    ->defaultZoom(15)
    ->autocomplete('route')
    ->autocompleteReverse(true)
    ->reverseGeocode([
        'street_number' => '%n',
        'route' => '%S',
        'locality' => '%L',
        'administrative_area_level_2' => '%A1',
        'administrative_area_level_1' => '%A2',
        'postal_code' => '%z',
    ])
    ->columnSpanFull(),
```

#### Loading States e Feedback
**Implementazione suggerita:**
```php
// Aggiungere loading states ai Select
'administrative_area_level_2' => Select::make('administrative_area_level_2')
    ->options(function (Get $get) {
        // ... logica esistente
    })
    ->searchable()
    ->required()
    ->live()
    ->loadingMessage('Caricamento province...')
    ->noSearchResultsMessage('Nessuna provincia trovata')
    ->searchPrompt('Cerca una provincia...')
```

### 3. **Refactoring del Codice** (Priorità: MEDIA)

#### Estrazione della Logica in Service Classes
**Struttura proposta:**
```php
// App/Services/GeoDataService.php
class GeoDataService
{
    public function getRegionOptions(): array
    public function getProvinceOptions(int $regionId): array  
    public function getLocalityOptions(int $regionId, int $provinceId): array
    public function getPostalCodeOptions(int $regionId, int $provinceId, ?int $localityId = null): array
}

// Nel Resource
public static function getFormSchema(): array
{
    $geoService = app(GeoDataService::class);
    
    return [
        // Utilizzo del service per le opzioni
        'administrative_area_level_1' => Select::make('administrative_area_level_1')
            ->options(fn() => $geoService->getRegionOptions())
            // ...
    ];
}
```

#### Pulizia del Codice
**Miglioramenti specifici:**
1. **Rimuovere spazi vuoti** nelle linee 49-51
2. **Standardizzare formattazione** degli array
3. **Rinominare variabili** (`$res` → `$options`)
4. **Aggiungere type hints** completi
5. **Estrarre costanti** per valori magici

### 4. **Validazioni e Sicurezza** (Priorità: MEDIA)

#### Validazioni Geografiche
**Implementazione suggerita:**
```php
// Custom validation rules
'locality' => Select::make('locality')
    ->options(/* ... */)
    ->rules([
        'required',
        new ValidGeographicCombination('locality', 'administrative_area_level_2', 'administrative_area_level_1')
    ]),

'postal_code' => Select::make('postal_code')
    ->options(/* ... */)
    ->rules([
        'required',
        'regex:/^\d{5}$/',
        new ValidPostalCodeForLocality()
    ]),
```

#### Sanitizzazione Input
```php
'route' => Forms\Components\TextInput::make('route')
    ->required()
    ->maxLength(255)
    ->dehydrateStateUsing(fn ($state) => trim(strip_tags($state)))
    ->rules(['required', 'string', 'max:255', 'regex:/^[a-zA-Z0-9\s\.\,\-\']+$/u']),
```

### 5. **Nuove Funzionalità** (Priorità: BASSA)

#### Implementazione getSearchStep()
**Funzionalità proposta:**
```php
public static function getSearchStep(): array
{
    return [
        'search_address' => Forms\Components\TextInput::make('search_address')
            ->label('Cerca indirizzo')
            ->placeholder('Inserisci via, città o CAP...')
            ->suffixAction(
                Forms\Components\Actions\Action::make('search')
                    ->icon('heroicon-o-magnifying-glass')
                    ->action(function ($state, $set) {
                        // Integrazione con Google Geocoding API
                        $results = app(GeocodeService::class)->search($state);
                        // Popolare i campi con i risultati
                    })
            ),
    ];
}
```

#### Gestione Indirizzi Multipli
**Funzionalità proposta:**
- Wizard multi-step per inserimento guidato
- Validazione indirizzi in tempo reale
- Suggerimenti automatici basati su input parziali
- Import/Export indirizzi da CSV

## 🔧 Implementazione Graduale

### Fase 1 (Settimana 1-2): Ottimizzazioni Critiche
- [ ] Implementare caching per query geografiche
- [ ] Refactoring Select options con Service class
- [ ] Pulizia codice e formattazione
- [ ] Aggiungere loading states

### Fase 2 (Settimana 3-4): UX e Validazioni  
- [ ] Integrazione Google Maps nel form
- [ ] Implementare validazioni geografiche
- [ ] Aggiungere feedback utente migliorato
- [ ] Sanitizzazione input

### Fase 3 (Settimana 5-6): Funzionalità Avanzate
- [ ] Implementare getSearchStep() completo
- [ ] Aggiungere wizard multi-step
- [ ] Import/Export funzionalità
- [ ] Testing e ottimizzazioni finali

## 📈 Benefici Attesi

### Performance
- **-70%** tempo di caricamento Select dinamici
- **-50%** query database per form rendering
- **+90%** cache hit rate per dati geografici

### UX
- **+80%** facilità inserimento indirizzi
- **+60%** accuratezza dati geografici
- **-40%** errori di validazione

### Manutenibilità
- **+90%** leggibilità codice
- **+70%** facilità testing
- **-50%** complessità ciclomatica

## 🧪 Testing Strategy

### Unit Tests
- Service classes per logica geografica
- Validation rules personalizzate
- Cache mechanisms

### Integration Tests  
- Form submission completa
- Cascade updates tra Select
- Google Maps integration

### E2E Tests
- User journey completo inserimento indirizzo
- Validazione cross-browser
- Performance testing

## 📋 Checklist Pre-Implementazione

- [ ] Backup database esistente
- [ ] Setup ambiente di test
- [ ] Configurazione Google Maps API
- [ ] Preparazione dati di test geografici
- [ ] Review architetturale con team
- [ ] Pianificazione rollback strategy
