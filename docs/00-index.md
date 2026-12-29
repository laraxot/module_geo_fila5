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

> **Superseded: vedi [index.md](./index.md).** Questo file resta per cronologia e non viene aggiornato.

# Geo Module — Documentation Index

## Architecture

| Documento | Descrizione |
|-----------|-------------|
| [Filament Forms Components](wiki/reference/raccolta-interfaccia.md#filament-forms-components-421e593ffe) | **Guida principale** per componenti form: AddressInput, AddressSection, MapInput, ecc. |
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
| [ponytail-audit-over-engineering.md](wiki/reference/raccolta-verifiche-parte-b.md#ponytail-audit-over-engineering-3b0962b141) | Findings Ponytail Geo (multi-provider, Bing duplicato) |
| [ADR: driver geocoding configurabile + pulizia duplicati orfani](wiki/argomenti/mappe-e-geocodifica.md#geo-geocoding-driver-consolidation-2d5ce3a0f9) | Consolidamento G1/G2: `geo.driver` config, dispatcher unico, `.bak` su duplicati orfani |
| [Hub repo](../../../../docs/qualita/audit/ponytail-audit.md) | Audit repo-wide |

## Actions

- [Da Services a Queueable Actions](./wiki/concepts/no-app-support-queueable-actions.md) — contratto `QueueableAction`, `execute()` e composizione tra use case.
- [Geo no-services architecture](./wiki/concepts/geo-no-services-migration.md) — responsabilità migrate da `app/Services` ad Actions e Adapters.


| Action | Path | Descrizione |
|--------|------|-------------|
| GetCoordinatesAction | `app/Actions/GetCoordinatesAction.php` | Geocoding indirizzo → coordinate |
| GetAddressDataFromFullAddressAction | `app/Actions/GetAddressDataFromFullAddressAction.php` | Dispatcher unico multi-provider, `config('geo.driver')` preferito anteposto alla catena di fallback |
| ReverseGeocodeAction | `app/Actions/Nominatim/ReverseGeocodeAction.php` | Coordinate → indirizzo (Nominatim) |
| SearchPlacesAction | `app/Actions/Nominatim/SearchPlacesAction.php` | Ricerca luoghi (Nominatim) |

> `app/Actions/FilterCoordinatesInRadius.php` (duplicato con la condizione invertita, mai chiamato) è stato tolto il
> 24/12/2026 (#1314): si usa `FilterCoordinatesInRadiusAction`.

## Models

| Documento | Descrizione |
|-----------|-------------|
| [Analisi dominio modelli (sovrapposizioni, raccomandazioni)](wiki/reference/raccolta-architettura-parte-a.md#geo-models-domain-analysis-a6395a4cfd) | **Partenza consigliata**: Address vs Location vs Place, Comune vs ComuneJson, IT vs US |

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
| **[daisyui.md](wiki/reference/raccolta-funzionalita.md#daisyui-05e21afe44)** | DaisyUI nel modulo Geo: perché non è installato, pro/contro, metriche |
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

## 📚 **Indice Documentazione Modulo Geo**

**Status**: ✅ PHPStan Level 10 Compliant
**Module Version**: 2.3.0

### 🎯 **Scopo**

Gestisce tutto ciò che riguarda la geolocalizzazione: geocoding multi-provider (9 provider), database ANPR italiano (8000+ comuni), query spaziali, widget mappa interattivi per Filament.

### 🎯 **Lettura Essenziale**
1. [README.md](./README.md) - Panoramica completa, Multi-API e Comuni Italiani.
2. [roadmap.md](wiki/reference/raccolta-storie-e-requisiti-parte-f.md#roadmap-51abe96bc4) - Obiettivi 2026 e miglioramenti geocoding.
3. [philosophy.md](wiki/reference/raccolta-conoscenza.md#philosophy-7b0270b522) - Visione architetturale dei dati geografici.

### 🏗️ **Geocoding & Indirizzi**
- 🏠 **[Address Implementation](wiki/reference/raccolta-funzionalita.md#address-implementation-6500a25a36)** - Guida al modello Address e ai trait.
- 🎯 **[Geocoding Services](./geocoding-services-integration.md)** - Google Maps, Mapbox, Here.
- 🚚 **[Bulk Actions](wiki/reference/raccolta-funzionalita.md#bulk-coordinate-updates-f8e6525cfd)** - Aggiornamento massivo di coordinate.

### 🇮🇹 **Dati Italiani (Anpr/Sushi)**
- 🍕 **[Comuni Sushi](wiki/reference/raccolta-funzionalita.md#comune-sushi-analysis-8a72d94b1c)** - Gestione database comuni italiani in-memory.
- 🗺️ **[Polygon Data](wiki/reference/raccolta-funzionalita-parte-a.md#polygon-integration-d231c728fa)** - Gestione coordinate poligonali e MySQL Spatial.

### 🎨 **Filament & UI Components**
- 📍 **[Location Selector](wiki/reference/raccolta-funzionalita-parte-a.md#location-select-80c3d8557c)** - Componenti di selezione visiva della mappa.
- 🛠️ **[Address Field](wiki/reference/raccolta-funzionalita.md#address-field-78b3472c9c)** - Form field personalizzati per indirizzi.

### 🧪 **Qualità e Sviluppo**
- ✅ **[PHPStan Level 10](./phpstan-level10-compliance.md)** - Conformità e fix specifici per Geo.
- 🔬 **[Testing Guidelines](wiki/reference/raccolta-verifiche-parte-b.md#testing-guidelines-bfcc93d9ee)** - Strategie di test geografico.
- 🧹 **[PHPMD & Complexity](wiki/reference/raccolta-funzionalita.md#cyclomatic-complexity-report-021c74e22e)** - Analisi della pulizia del codice.

### 📦 **Pacchetti Composer**
- [Riferimento](../../../../docs/composer-packages-reference.md) | [Inventario 312 pacchetti](../../../../docs/architettura/architecture/composer-packages-full-inventory.md) - Nessuna dipendenza diretta; usa Xot, Sushi (via Xot)

### 📄 Documenti Aggiuntivi

#### Address & Location
| File | Scopo |
|------|-------|
| [address-resource.md](wiki/reference/raccolta-funzionalita.md#address-resource-e6540504d1) | Filament Resource |
| [address-column-implementation.md](wiki/reference/raccolta-funzionalita.md#address-column-implementation-a70c3a7816) | Colonne geografiche |

#### Geocoding
| File | Scopo |
|------|-------|
| [geocoding-implementation.md](./geocoding-implementation.md) | Geocoding multi-provider |
| [provider-integration.md](./provider-integration.md) | Integrazione provider |

#### Database ANPR
| File | Scopo |
|------|-------|
| [comune-model.md](wiki/reference/raccolta-architettura.md#comune-model-63df37f9a6) | Modello Comune ANPR |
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

*Documentazione conforme agli standard Laraxot - DRY + KISS + SOLID*

### Dependency Intelligence

- [Dependency intelligence](wiki/reference/raccolta-funzionalita.md#dependency-intelligence-535a24e29f)
