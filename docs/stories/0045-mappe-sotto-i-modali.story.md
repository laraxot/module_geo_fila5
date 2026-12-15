---
title: "Le mappe Leaflet non coprono più i modali di Filament"
type: story
module: Geo
status: done
updated: 2026-12-14
issue: 433
---

# Le mappe Leaflet non coprono più i modali di Filament

## Problema (Marco, 14/12/2026)

Su `/techplanner/admin/clients?search=…` il modale «Invia notifiche» si apriva **sotto** la mappa dei clienti:
inutilizzabile. Leaflet dà ai suoi pane z-index 400–1000, i modali di Filament stanno a 40 (`.fi-modal-window-ctn`);
il contenitore della mappa non creava un contesto di impilamento, quindi i pane competevano con l'intera pagina.

## Decisione

`isolation: isolate` sul contenitore di **ogni** mappa Leaflet condivisa: i pane restano ordinati fra loro dentro la
mappa e la mappa intera sta a livello 0 rispetto alla pagina. Niente z-index più alti sul modale (rincorsa infinita),
niente correzioni nel solo TechPlanner (il difetto è delle viste condivise, vale per ogni progetto).

Viste: Geo `filament/widgets/base-map`, `filament/widgets/geo-map-widget`, `filament/forms/components/location-map`,
`filament/forms/components/leaflet-marker-map-input`; UI `livewire/components/map/interactive-map`.
Lo schermo intero di `base-map` resta sopra tutto: `.is-fullscreen-fallback` è `position: fixed; z-index: 9999`
sullo stesso elemento, non dentro il contesto isolato.

## Verifica

`Modules/Geo/tests/Feature/Filament/MapStaysBelowModalsTest.php` (rosso prima, verde dopo) — una nuova mappa
Leaflet va aggiunta al dataset del test.
