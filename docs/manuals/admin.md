# Geo — manuale admin

Scopo: tenere indirizzi e luoghi puliti perché mappe, distanze e
ricerche degli altri moduli siano affidabili.

Accesso: pannello Filament della base, sezione Geo.

Operazioni (risorse e pagine reali):
1. Indirizzi (AddressResource): cerca, apri e correggi indirizzo,
   comune, CAP e coordinate; ricontrolla dopo ogni correzione.
2. Luoghi (LocationResource): luoghi nominati con posizione.
3. Pagine mappa: LocationMap, LocationMapTable, OSMMap, DotswanMap,
   WebbingbrasilMap e LatLng per verificare coordinate e resa.
4. Widget GeoMapWidget/LocationMapWidget in dashboard se attivi.
5. Impostazioni (SettingPage): opzioni del modulo esposte in UI;
   provider e chiavi stanno in configurazione server, non qui.

Cosa non puoi fare: assegnare ruoli, modificare i dati geografici
di riferimento (comuni/province/regioni sono dati, non anagrafiche
da editare a mano senza procedura).

Errori frequenti: coordinate invertite lat/lng; duplicati dello
stesso indirizzo con CAP diversi.

Screenshot da catturare: elenco AddressResource (admin, 3 indirizzi
sintetici), scheda indirizzo con mappa, LocationMap con segnaposti,
SettingPage. Nessuno screenshot Geo reale presente in repo.
