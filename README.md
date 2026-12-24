---
title: "Geo — Indirizzi, coordinate e mappe"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "Geo indirizzi geocoding mappe comuni"
issues: []
discussions: []
---

# Geo — Indirizzi, coordinate e mappe

## Scopo: perché esiste

Ogni indirizzo ha coordinate e ogni commessa, cliente o segnalazione
ha un punto sulla mappa. Geo è il mattoncino unico Laraxot per
indirizzi, territorio italiano e geocoding, così le basi non
reinventano comuni, CAP, distanze e mappe ciascuna a modo suo.

## Cosa fa

Verificato nel codice: modelli `Address`, `Location`, `Place`,
`Comune`, `Province`, `Region`, `Locality`, livelli territoriali;
Actions di geocoding multi-provider (Google Maps, Bing, HERE,
Mapbox, LocationIQ), distanza, bounding box, filtro per raggio,
cluster di punti, comune da CAP; servizi `GeoService`,
`GeocodingService`, `MapService`; componenti Filament (Fields,
Columns, Widgets) e mappe Leaflet con componente Lit.

- Indirizzi strutturati con coordinate e autocomplete.
- Geocoding e reverse geocoding con più provider.
- Distanze, raggio, cluster e selezione su mappa.
- Dati territoriali italiani: comuni, province, regioni.

## Confini: cosa non fa

Non è un GIS completo né un servizio di routing/navigazione: fornisce
indirizzi, coordinate e mappe alle basi. Anagrafica clienti e sedi
stanno in Customer, che usa Geo per gli indirizzi; la logica di
dominio (commesse, segnalazioni) resta nei moduli di dominio.

## Installazione (submodule Laraxot)

Non è un pacchetto standalone da installare da solo: è un mattoncino
Laraxot, montato come submodule git nella base che lo usa.

```bash
git submodule add git@github.com:laraxot/module_geo_fila5.git laravel/Modules/Geo
git submodule update --init --recursive
```

Poi attivare il modulo in `laravel/modules_statuses.json` della base,
eseguire le migrazioni e verificare l'avvio con `php artisan about` e
`php artisan module:list` (se disponibile nella base). Dipendenze e
provider seguono le convenzioni Laraxot/Xot della base ospitante.

## Stack

PHP, Laravel, Filament 5, Leaflet e Lit lato mappa, convenzioni
Laraxot/Xot. Provider e chiavi API si configurano nella base
ospitante; versioni esatte in `composer.json` e `package.json`.

## Documentazione

- Indice: [docs/README.md](docs/README.md)
- Nota: `docs/` è molto ampia e contiene materiale storico da
  consolidare; partire dall'indice, non dai singoli file datati.
