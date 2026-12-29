---
title: "ADR — integrazioni Geo come Actions"
type: decision
status: accepted
module: Geo
decision-makers: [team back office]
created: 2026-11-23
updated: 2026-12-23
---

# Integrazioni Geo come Actions

## Contesto

`BaseGeoService` era una base astratta non referenziata dal codice di
produzione. Le integrazioni operative sono già esposte dalle Queueable Actions
in `app/Actions`, mentre la regola architetturale del progetto vieta di
aggiungere use case nelle cartelle `app/Services`.

Domanda: dove vive la logica d'integrazione geografica, e cosa si fa della base astratta senza chiamanti?

## Driver della decisione

- La regola architetturale vieta use case in `app/Services`: una base lì è una violazione, non un'eccezione.
- Una classe astratta senza chiamanti verificati inganna chi la legge e suggerisce un'estensione che non esiste.
- Le integrazioni esistenti sono già Queueable Actions con contratto: il punto di estensione c'è già.

## Alternative scartate

- Conservare la classe come base futura: avrebbe mantenuto una violazione
  architetturale senza chiamanti verificati.
- Spostarla in `Support`: avrebbe solo nascosto la responsabilità condivisa
  senza risolvere l'assenza di un contratto concreto.
- Reintrodurre un Service wrapper: duplicava le Actions esistenti.

## Decisione

Il codice morto `BaseGeoService` viene rimosso. Le responsabilità HTTP,
cache, rate limiting e trasformazione delle risposte restano nelle Actions
owner, ciascuna con il proprio contratto in `docs/contracts/`.

## Conseguenze

- `Modules/Geo/app/Services` non contiene più questa base obsoleta.
- Le nuove integrazioni devono essere Queueable Actions e documentare input,
  output, invarianti, effetti collaterali, errori e limiti.
- I consumer legacy devono migrare verso l'Action specifica, non verso una
  nuova classe base generica.

## Stato attuale

Nel monorepo i riferimenti eseguibili alle quattro classi residue erano confinati a test e inventario del debito. La chiave `services` in [debt.php](../../tests/Arch/debt.php) è vuota. I pacchetti esterni che importavano direttamente queste classi devono migrare.

| Classe rimossa | Contratto disponibile |
|---|---|
| `GeoService` | `Distance/CalculateGeoDistanceAction` e `Distance/BuildHaversineSqlAction` ricevono i dati per chiamata, inclusi i nomi delle colonne SQL. Per i poligoni usare `Polygon/IsPointInPolygonAction` con array o `Math/CheckPointInPolygonJsonAction` con JSON. |
| `GoogleMapsService` | [GoogleMapsHttpAction](../contracts/google-maps.md#google-maps-http-action-66e8191bf2) espone le tre operazioni HTTP. Il vecchio `execute()` era vuoto. `GoogleMapsAction` conserva anche i nomi originari dei tre metodi. |
| `GeocodingService` | `Geocoding/GeocodeAddressAction` continua a sollevare un'eccezione di funzionalità non implementata. `GetGeocodingSuggestionsAction` restituisce una lista vuota. |
| `MapService` | `Map/GetMapMarkersAction` e `Map/GetMapStatsAction` restituiscono array vuoti. `ExportMapDataAction` serializza il risultato vuoto nel formato richiesto. Il vecchio metodo restituiva sempre un array vuoto. |

## Conferma

- [NoServicesTest](../../../Xot/tests/Unit/Architecture/NoServicesTest.php) controlla cartelle, namespace e import di produzione nell'intero monorepo.
- [GeoActionsSmokeTest](../../tests/Unit/Actions/GeoActionsSmokeTest.php) verifica la risoluzione dal container.
- [GoogleMapsActionTest](../../tests/Unit/Actions/GoogleMapsActionTest.php) verifica gli URL e la visibilità dei metodi originali. [GoogleMapsHttpActionTest](../../tests/Unit/Actions/GoogleMaps/GoogleMapsHttpActionTest.php) controlla i metodi della nuova interfaccia e il rifiuto delle richieste senza chiave.
- [MapActionsTest](../../tests/Unit/Actions/Map/MapActionsTest.php) distingue l'array vuoto dei marker dai formati di esportazione.
