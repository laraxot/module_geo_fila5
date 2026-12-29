---
title: "Geo — manuale superadmin"
type: user-manual
status: active
module: Geo
updated: 2026-12-28
issues: [1337]
---

# Geo — manuale superadmin

Il `super-admin` bypassa le policy Geo (`GeoBasePolicy`) e vede le stesse
schermate dell'admin ([admin.md](admin.md)), più:

1. `SettingPage` (slug `setting`, solo super-admin): impostazioni tenant
   del modulo in `config/{tenant}/geo.php`. In ambiente locale la pagina
   mostra anche il widget ambiente con `debugbar_enabled` e
   `google_maps_api_key`; in produzione il `.env` non si tocca dal pannello
   (`EnvWidget::canView()` richiede ambiente locale).
2. Chiavi dei provider di geocoding in configurazione server
   (`config/config.php`, sezione `api_keys`, valori da variabili
   d'ambiente `GOOGLE_MAPS_API_KEY`, `BING_MAPS_API_KEY`, `MAPBOX_API_KEY`,
   `HERE_API_KEY`, `OPENCAGE_API_KEY`, `LOCATIONIQ_API_KEY`,
   `OPENWEATHER_API_KEY`): mai scriverle in documenti o screenshot.
3. Driver preferito `GEO_DRIVER` (default `google_maps`; `nominatim` è
   l'unico senza API key), proxy OSM (`GEO_OSM_CONTACT`,
   `GEO_NOMINATIM_ENABLED`), vista mappa di partenza
   (`GEO_MAP_DEFAULT_LAT/LNG/ZOOM`).
4. Accesso al pannello (modulo User) e aggiornamento dei dati geografici di
   riferimento con fonte dichiarata: nessun perimetro ATO ufficiale è
   incluso, le tabelle partono vuote.

Schermate: nel [manuale utente](manuale-utente.md). Mai fotografare chiavi o dati reali.

— Enigmista, corsia manuals gruppo A
