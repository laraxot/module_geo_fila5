# Geo — manuali, indice

Scopo: indirizzi, comuni, coordinate, geocoding multi-provider,
distanze, cluster e mappe per gli altri moduli.

## Stato reale e pianificato

Reale nel codice censito: modelli `Address`, `Location`, `Place`,
`Comune`, `Province`, `Region`, `Locality` e livelli territoriali;
Actions di geocoding (Google Maps, Bing, HERE, Mapbox, LocationIQ),
distanza, bounding box, filtro per raggio, cluster, comune da CAP;
servizi `GeoService`, `GeocodingService`, `MapService`; componenti
Filament (Fields, Columns, Widgets), `AddressResource`,
`LocationResource`, pagine mappa e mappe Leaflet con componente Lit.

Non presente / non promesso: GIS completo, routing e navigazione,
provider attivi senza chiavi configurate nella base ospitante. Le
pagine mappa censite sono più d'una (LocationMap, LocationMapTable,
OSMMap, DotswanMap, WebbingbrasilMap, LatLng): quale sia montata e
usata lo decide la base; non tutte vanno presentate come attive.

## Ruoli veri

Il modulo non definisce ruoli propri nel codice censito (nessuna
cartella `app/Policies`, nessun riferimento a superadmin): chi entra
nel pannello `admin` lo decide la base ospitante con il modulo User.

| Ruolo | Interagisce? | Dove |
|---|---|---|
| Utente normale | Sì, dentro i form della base | Campo indirizzo, selettore posizione, mappa: [user.md](user.md) |
| Admin della base | Sì | `AddressResource`, `LocationResource`, pagine mappa: [admin.md](admin.md) |
| Superadmin della base | Come admin, nessuna funzione in più | [superadmin.md](superadmin.md) |
| Utente di un modulo che non usa indirizzi | No | Nessuna schermata Geo |
| Provider di geocoding | Non è un ruolo umano | Servizio esterno configurato dalla base |

## Confini

Anagrafica clienti e sedi stanno in Customer, che usa Geo per gli
indirizzi; la logica di dominio (commesse, segnalazioni) resta nei
moduli di dominio. Documenti e firma stanno in Media, non qui.

## Screenshot

In repo esiste solo `docs/manuals/assets/front-office-home.png`,
superficie condivisa e non una schermata Geo: non usarla come prova
del modulo. Nessuno screenshot Geo reale presente: elenco esatto da
catturare nei manuali di ruolo.

| File da produrre | Ruolo | Schermata | Dati | Deve vedersi |
|---|---|---|---|---|
| `assets/geo-address-field-autocomplete.webp` | Utente normale | Form ospitante con campo indirizzo | Indirizzo di esempio | Suggerimenti aperti con comune/CAP |
| `assets/geo-address-map-pin.webp` | Utente normale | Stesso form, mappa | Indirizzo di esempio | Segnaposto sulla posizione scelta |
| `assets/geo-addresses-list.webp` | Admin della base | Elenco `AddressResource` | 3 indirizzi sintetici | Indirizzo, comune, CAP, coordinate |
| `assets/geo-address-detail-map.webp` | Admin della base | Scheda indirizzo | 1 indirizzo sintetico | Mappa coerente con le coordinate |
| `assets/geo-location-map.webp` | Admin della base | Pagina mappa attiva nella base | Luoghi sintetici | Segnaposti/cluster |
| `assets/geo-setting.webp` | Admin della base | `SettingPage` | Nessuna chiave API visibile | Solo opzioni esposte in UI |

## Ospite non loggato e cap docs

- [Ospite non loggato (guest)](guest.md)

Regola: `docs/` max 100 file `.md` ricorsivi e 10 sottocartelle ricorsive; guard `scripts/check-docs-cap.mjs` da eseguire prima di ogni push che tocca `docs/`.

## Prototipo manuals (28/12/2026)

File minimi obbligatori in `docs/manuals/`: `README.md` (indice),
`guest.md`, `user.md`, `admin.md`, `superadmin.md`,
`assets/README.md` (indice catture: reali esistenti citati + capture
list mancanti esatta). `commercialista.md` solo dove il ruolo è reale
(base e modulo Fabrino: `accountant_readonly`). Pagine argomento extra
solo se già reali in repo, linkate da questo indice, mai duplicati
`manuale-utente.md`/`user-manual.md`. Cap: `docs/` max 100 `.md`
ricorsivi e 10 sottocartelle ricorsive, guard
`scripts/check-docs-cap.sh`. Screenshot solo reali (app accesa, seed
sintetico dichiarato), nessun mockup presentato come reale.
