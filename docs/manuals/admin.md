---
title: "Geo — manuale admin"
type: user-manual
status: active
module: Geo
updated: 2026-12-28
issues: [1337]
---

# Geo — manuale admin

Scopo: tenere indirizzi e luoghi puliti perché mappe, distanze e ricerche
degli altri moduli siano affidabili.

Accesso: pannello `/geo/admin`. Servono i permessi
granulari (`address.*`, `location.*` e analoghi per modello) oppure il ruolo
`geo::admin` / `super-admin` che bypassa le policy Geo
(`app/Models/Policies/GeoBasePolicy.php`).

Operazioni (risorse reali, `app/Filament/Resources/`):
1. Indirizzi (`AddressResource`): cerca, apri e correggi indirizzo, comune,
   CAP e coordinate. Il form a cascata regione → provincia → località
   azzera i campi dipendenti a ogni cambio: ricontrolla CAP e comune dopo
   ogni correzione.
2. Località (`LocationResource`): luoghi nominati con coordinate; elenco,
   creazione, vista e modifica.
3. Impostazioni (`SettingPage`, slug `setting`): solo super-admin
   (`SuperAdminOnlyTrait`); provider e chiavi stanno in configurazione
   server, non in questa pagina.

Cosa non puoi fare: assegnare ruoli (modulo User), modificare a mano i dati
geografici di riferimento (comuni/province/regioni sono catalogo, si
aggiornano con procedura e fonte dichiarata).

Errori frequenti: coordinate invertite lat/lng; duplicati dello stesso
indirizzo con CAP diversi; comune omonimo in un'altra provincia.

Schermate: nel [manuale utente](manuale-utente.md). Mai fotografare chiavi o dati reali.

— Enigmista, corsia manuals gruppo A
