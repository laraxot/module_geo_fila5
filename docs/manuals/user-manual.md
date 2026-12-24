---
title: "Manuale utente Geo"
type: user-manual
status: active
module: Geo
updated: 2026-11-23
---

# Manuale utente Geo

Integra il [manuale actor-oriented](../wiki/reference/raccolta-funzionalita-parte-b.md#manuale-uso-attori-6680cd78d3). Geo espone dati geografici e proxy OSM/Nominatim.

## Attori e uso

| Attore | Uso verificato |
|---|---|
| Utente/utente di gruppo | Usa mappe e geocoding attraverso gli endpoint del dominio. |
| Operatore/admin | Gestisce luoghi e località con i permessi specifici. |
| Super-admin | Bypassa le policy Geo secondo il contratto User. |

Il browser non deve chiamare direttamente OSM.

## Evidenza visuale reale

![Schermata reale documentata del flusso geografico](../../img/debug-segnalazione-crea.png)

Screenshot reale presente nella documentazione del modulo.
