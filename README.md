---
<<<<<<< HEAD
title: "README"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "README"
issues: []
discussions: []
---

# 🗺️ Geo

[![Domain-Geo](https://img.shields.io/badge/Domain-Maps%20%26%20Geo-2E7D32.svg)](#)
[![Laravel 12](https://img.shields.io/badge/Laravel-12-red.svg)](https://laravel.com/)
[![Filament 5](https://img.shields.io/badge/Filament-5-ffab00.svg)](https://filamentphp.com/)
[![PHP 8.4+](https://img.shields.io/badge/PHP-8.4+-777BB4.svg)](https://php.net/)
[![PHPStan Level 10](https://img.shields.io/badge/PHPStan-Level%2010-brightgreen.svg)](https://phpstan.org/)
[![PSR-12](https://img.shields.io/badge/Code-PSR--12-blue.svg)](https://www.php-fig.org/psr/psr-12/)
[![Strict Types](https://img.shields.io/badge/PHP-strict__types-1-informational.svg)](#)
[![Laraxot Modules](https://img.shields.io/badge/Architecture-Modular-purple.svg)](#)
[![FixCity Platform](https://img.shields.io/badge/Platform-FixCity-008758.svg)](#)

> **Ogni indirizzo ha coordinate. Ogni ticket ha un punto sulla mappa.** Geocoding multi-provider e `map-lit` in Lit — production-grade.

---

title: "README"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "README"
issues: []
discussions: []
## Perché esiste

Unico owner dello spazio geografico: ANPR Italia, geocoder, marker, popup ticket, cluster Leaflet.

## Superpoteri

- 9+ provider geocoding (Nominatim, Mapbox, Google, …)
- Web Component `map-lit` (Lit v3) + `popup-ticket.js`
- Modelli Sushi comuni/address — dati Italia pronti
- Filament AddressInput e form geo riusabili

## Certificazioni

| Certificazione | Stato |
|----------------|-------|
| PHPStan livello 10 | Target progetto |
| `declare(strict_types=1)` | Su nuovo codice PHP |
| Filament 5 + XotBase | Admin enterprise |
| Test PHPUnit / Pest | Suite modulo |
| Documentazione wiki | Cartella `docs/` |

## Vuoi entrare nel team?

Amanti di **mappe, coordinate e performance JS** — benvenuti nel modulo più visibile del progetto.

Stack frontoffice: **Tailwind · Alpine · Lit · DaisyUI · Flowbite · Filament v5** — vedi [STORY-133](../../../docs/stories/STORY-133-frontend-stack-religion-tailwind-alpine-lit.md).

---

## Documentazione

| Lingua | Link |
|--------|------|
| 🇮🇹 Presentazione | Questo file (`README.md`) |
| 🇬🇧 Business card | [docs/readme-en.md](./docs/readme-en.md) |
| 📚 Wiki tecnica | [./docs/wiki/](./docs/) |

---

**Modulo** `geo` · **Laraxot** · **FixCity Platform** · PHPStan 10 · Filament 5
=======
title: "Geo — Geocoding, Mappe e Posizioni"
type: module-readme
module: Geo
status: active
created: 2026-09-26
updated: 2026-11-26
---

<p align="center">
  <h1 align="center">Geo</h1>
  <p align="center"><em>Servizi geografici per geocoding, mappe e gestione posizioni.</em></p>
</p>

<p align="center">
  <a href="https://img.shields.io/badge/PHP-8.4-777BB4?logo=php&logoColor=white"><img src="https://img.shields.io/badge/PHP-8.4-777BB4?logo=php&logoColor=white" alt="PHP 8.4"></a>
  <a href="https://laravel.com/"><img src="https://img.shields.io/badge/Laravel-13-FF2D20?logo=laravel&logoColor=white" alt="Laravel 13"></a>
  <a href="https://filamentphp.com/"><img src="https://img.shields.io/badge/Filament-5-ffab00?logo=laravel&logoColor=white" alt="Filament 5"></a>
  <a href="LICENSE"><img src="https://img.shields.io/badge/License-MIT-green.svg" alt="License MIT"></a>
  <a href="https://github.com/laraxot/module_geo_fila5/pulls"><img src="https://img.shields.io/badge/PRs-welcome-brightgreen.svg" alt="PRs welcome"></a>
</p>

Modulo Composer standalone per lo spazio geografico delle applicazioni Laravel
dell'ecosistema Laraxot. Il modulo possiede geocoding, mappe e dati di posizione;
theme, tenant e dominio restano al progetto ospitante, che decide branding, ruoli
e configurazione.

## Cosa fa

- **Geocoding multi-provider** — provider preferito con fallback automatico
  (Nominatim/OpenStreetMap, Mapbox, Google Maps e altri), orchestrato dalle
  Action del modulo.
- **Proxy OSM** — tile e geocoding OpenStreetMap passano dal proxy del modulo
  (`/api/geo/...`), mai direttamente dal browser.
- **Componenti mappa** — Web Component `map-lit` (Lit, light DOM) con marker,
  popup e cluster Leaflet, più form geo riusabili in Filament.
- **Dati geografici** — modelli e strutture per indirizzi e posizioni.
- **Pannello Filament** — risorse admin per la gestione dei dati geografici.

## Documentazione

- [Indice documentazione](docs/README.md) · [Wiki del modulo](docs/wiki/index.md)
- [Contratti delle Action](docs/contracts/) · [ADR](docs/adr/) · [Story BMAD](docs/stories/)

## Sviluppo

- Branch di lavoro: `dev`. I test girano nel contesto dell'app Laravel
  ospitante (`vendor/bin/pest Modules/Geo`, `phpstan analyse Modules/Geo`).
- La documentazione resta sotto `docs/` (massimo 100 file `.md`); le decisioni
  vanno in `docs/adr/` e i contratti in `docs/contracts/`.

## Contribuire

Issue e pull request su
[GitHub](https://github.com/laraxot/module_geo_fila5). I commit seguono
[Conventional Commits](https://www.conventionalcommits.org/) e citano sempre
l'issue di riferimento (`#N`).
>>>>>>> laraxot/dev
