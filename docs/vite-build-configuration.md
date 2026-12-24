---
title: "vite build configuration"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-12-23
qmd: "vite build configuration npm ci npm run build manifest geo-map-widget coordinate-picker asset modulo"
issues: [114, 1284]
discussions: []
---

# Geo Module Vite Build Configuration

## Come si costruiscono oggi gli asset di Geo (valido dal 2026-12-08)

1. `cd laravel/Modules/Geo && npm ci && npm run build` (dipendenze del modulo, non della root).
2. L'output va in `Modules/Geo/public/` (`assets/*.js|css|png` + `manifest.json`) ed e' **versionato**:
   il server di produzione non compila.
3. `public_html/assets/geo` e' un symlink a quella cartella (`php artisan xot:module-link`).
4. Il pannello Geo (`Providers/Filament/AdminPanelProvider`) registra con `FilamentAsset` ogni
   componente letto dal manifest (`Vite::asset(..., 'assets/geo')`): `coordinate-picker-lit.js` e
   `widgets/geo-map-widget.js` (mappa della dashboard).

### Correzioni del 2026-12-23 (#1284)

- **Gli asset compilati non erano davvero versionati.** La regola `assets/` del `.gitignore` della
  radice non era ancorata e ignorava anche `Modules/Geo/public/assets`: nel repository c'era solo
  `manifest.json`, che puntava a file assenti. Ora la regola e' `/assets/` e i file compilati sono
  committati insieme al manifest. Dopo ogni `npm run build` vanno committati entrambi.
- **leaflet.markercluster 2.x.** L'aggiornamento di Dependabot ha portato un modulo ES che non
  distribuisce piu' `dist/MarkerCluster.css` (la build si fermava li') e non aggiunge
  `L.markerClusterGroup` a Leaflet. `widgets/geo-map-widget.js` importa `{ MarkerClusterGroup }` e
  prende il CSS delle animazioni da `resources/css/MarkerCluster.css` (copia del modulo); l'alias
  verso il file sparito e' stato tolto da `vite.config.js`. Gli altri file sotto
  `resources/js/components/` che importano ancora `dist/MarkerCluster.css` non sono tra gli
  `input` della build: se tornano in uso vanno aggiornati allo stesso modo.
- Guardia: `tests/Unit/Build/GeoMapWidgetMarkerClusterTest.php`.

Ogni componente JS usato da una vista va **sia** in `input` di `vite.config.js` **sia** registrato nel
pannello: la mappa della dashboard mancava da entrambi e la pagina mostrava un riquadro vuoto (#114).
`GeoMapWidgetTest` controlla manifest, file compilato e registrazione.

> **Obsoleto: `npm run copy` non esiste piu' (2026-11-11).** Gli asset dei temi
> arrivano nella document root con un symlink, non con una copia. Per il
> procedimento valido vedi
> [Xot/docs/theme-assets-workflow.md](/laravel/Modules/Xot/docs/theme-assets-workflow.md).
> Le istruzioni di copia qui sotto sono lasciate come documentazione storica.

> Configurazione Vite 7.x + Tailwind 4.x per moduli Laraxot

---

title: "vite build configuration"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "vite build configuration"
issues: []
discussions: []
## Stato Attuale

✅ **Build funzionante** - 2026-04-27

```bash
cd laravel/Modules/Geo
npm run build

> module_geo_fila5@0.0.0 build
> vite build

✓ 18 modules transformed
✓ built in 310ms
```

---

## File Configurazione

### package.json

```json
{
  "name": "module_geo_fila5",
  "version": "0.0.0",
  "type": "module",
  "scripts": {
    "dev": "vite",
    "build": "vite build",
    "copy": "cp -r ./public/* ../../../public_html/assets/geo"
  },
  "devDependencies": {
    "@tailwindcss/vite": "^4.0.0",
    "laravel-vite-plugin": "^2.0.0",
    "tailwindcss": "^4.0.0",
    "vite": "^7.0.7",
    "lit": "^3.3.2",
    "leaflet": "^1.9.4"
  }
}
```

**Key points**:
- `"type": "module"` - ESM required
- Vite 7.x - Latest stable
- Tailwind 4.x - Via Vite plugin
- `copy` script - Copia asset in public_html

---

### vite.config.js

```javascript
import { defineConfig } from 'vite';
import laravel, { refreshPaths } from 'laravel-vite-plugin';
import tailwindcss from '@tailwindcss/vite';
import { fileURLToPath } from 'url';
import { dirname, resolve } from 'path';

const __filename = fileURLToPath(import.meta.url);
const __dirname = dirname(__filename);

export default defineConfig({
    build: {
        outDir: './public',
        emptyOutDir: false,
        manifest: "manifest.json",
        rollupOptions: {
            output: {
                // chunking ottimizzato
            },
        },
    },
    plugins: [
        laravel({
            publicDirectory: '../../../public_html',
            buildDirectory: 'assets/geo',
            input: [
                resolve(__dirname, 'resources/css/app.css'),
                resolve(__dirname, 'resources/js/app.js'),
                resolve(__dirname, 'resources/js/components/coordinate-picker-lit.js')
            ],
            refresh: true,
        }),
        tailwindcss(),
    ],
});
```

**Key points**:
- `outDir: './public'` - Build locale
- `manifest: "manifest.json"` - Per Laravel Vite helper
- `publicDirectory: '../../../public_html'` - Root del progetto
- `buildDirectory: 'assets/geo'` - Namespace per modulo

---

### AdminPanelProvider.php

```php
use Filament\Support\Facades\Filament;
use Filament\Support\Assets\Js;
use Filament\Support\Assets\Css;

public function panel(Panel $panel): Panel
{
    $panel = parent::panel($panel);

    FilamentAsset::register([
        Js::make('coordinate-picker', 
            Vite::asset('resources/js/components/coordinate-picker-lit.js', 'assets/geo')
        )->module(),
        Css::make('coordinate-picker', 
            Vite::asset('resources/css/app.css', 'assets/geo')
        ),
    ]);

    return $panel;
}
```

**Key points**:
- `Vite::asset()` con secondo parametro `buildDirectory`
- `->module()` per ES modules
- Nome asset: `coordinate-picker` (matcha view)

---

## Asset Generati

```
public/assets/
├── map-picker-marker-fallback-Bu_stv-I.svg
├── layers-BWBAp2CZ.png / layers-2x-Bpkbi35X.png
├── marker-icon-hN30_KVU.png
├── manifest.json                    # Required
├── app-x1XGuNl0.css               # Tailwind styles
├── map-picker-marker-config-BUYAHFr5.css
├── map-picker-lit-BVoo2y5c.js     # Map picker component
├── coordinate-picker-lit-Bw9QhFFw.js  # Coordinate picker
└── map-picker-marker-config-B86ZfQ_m.js # Config + Leaflet
```

---

## Workflow Sviluppo

### 1. Setup Iniziale

```bash
cd laravel/Modules/Geo
npm install
```

### 2. Development

```bash
npm run dev
# Vite dev server + HMR
```

### 3. Build Produzione

```bash
npm run build
# Genera public/assets/ + manifest.json
```

### 4. Copy to Public (opzionale)

```bash
# niente npm run copy: public_html/themes/<Tema> è un symlink a ../../laravel/Themes/<Tema>/public
# Copia in public_html/assets/geo/
```

---

## Pattern per Altri Moduli

### Struttura Consigliata

```
Modules/{Nome}/
├── package.json
├── vite.config.js
├── resources/
│   ├── js/
│   │   └── components/
│   └── css/
└── public/          # Build output (versionato: manifest + assets/, #1284)
```

### Vite Config Template

```javascript
// vite.config.js
export default defineConfig({
    build: {
        outDir: './public',
        manifest: "manifest.json",
    },
    plugins: [
        laravel({
            publicDirectory: '../../../public_html',
            buildDirectory: 'assets/{nome}',
            input: [
                resolve(__dirname, 'resources/js/app.js'),
                resolve(__dirname, 'resources/css/app.css'),
            ],
        }),
        tailwindcss(),
    ],
});
```

---

## Troubleshooting

### "Cannot find module 'laravel-vite-plugin'"

```bash
npm install -D laravel-vite-plugin
```

### "manifest.json not found"

```bash
npm run build
# Verifica che public/manifest.json esista
```

### Asset 404 in browser

Verifica:
1. Build eseguito: `npm run build`
2. Path corretto in `Vite::asset()`
3. `publicDirectory` punta a `public_html`
4. `buildDirectory` matcha con URL

---

## Collegamenti

- [Vite Docs](https://vitejs.dev/)
- [Laravel Vite](https://laravel.com/docs/vite)
- [Tailwind 4.x](https://tailwindcss.com/)
- [Story 8-40](../../../.planning/stories/8-40-geo-module-vite-build-success.story.md)

---

**Data**: 2026-04-27
**Modulo**: Geo
**Stato**: ✅ Build funzionante
