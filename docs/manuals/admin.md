# Geo — manuale admin

Scopo: tenere indirizzi e luoghi puliti perché mappe, distanze e
ricerche degli altri moduli siano affidabili.

Accesso: pannello Filament della base, sezione Geo (ruoli e permessi
li decide la base con User; il modulo non definisce ruoli propri).

## Operazioni (risorse e pagine reali)

1. Indirizzi (`AddressResource`): cerca, apri e correggi indirizzo,
   comune, CAP e coordinate; ricontrolla dopo ogni correzione.
2. Luoghi (`LocationResource`): luoghi nominati con posizione.
3. Pagine mappa censite: LocationMap, LocationMapTable, OSMMap,
   DotswanMap, WebbingbrasilMap, LatLng. Verifica quali sono
   effettivamente montate nella base prima di usarle come riferimento:
   l'elenco del codice non prova che siano tutte attive.
4. Widget `GeoMapWidget`/`LocationMapWidget` in dashboard se attivi.
5. Impostazioni (`SettingPage`): opzioni del modulo esposte in UI;
   provider e chiavi stanno in configurazione server, non qui.

## Cosa non puoi fare

Assegnare ruoli; modificare a mano i dati geografici di riferimento
(comuni/province/regioni sono dati da aggiornare con procedura, non
anagrafiche da editare liberamente).

## Errori frequenti

Coordinate invertite lat/lng; duplicati dello stesso indirizzo con
CAP diversi.

## Screenshot

Nessuno reale in repo (`front-office-home.png` non è una schermata
Geo). Da catturare: elenco e scheda `AddressResource`, pagina mappa
attiva, `SettingPage` (tabella in [README.md](README.md)).
