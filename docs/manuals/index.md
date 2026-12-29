---
title: "Manuale Geo"
type: manuals-index
status: active
module: Geo
audience: utente, amministratore, super-admin, agente AI
created: 2026-12-26
updated: 2026-12-29
issues: [1337, 1290]
qmd: "manuale geo indice ingresso pannello ruoli menu problemi"
---

# Manuale Geo

Geo gestisce **indirizzi, località e coordinate** e fornisce mappe e ricerca indirizzi agli altri moduli.

## In breve

- **Dove**: pannello `/geo/admin`, accesso da `/geo/admin/login`; per tutti, i campi indirizzo e le mappe negli altri moduli
- **Per chi**: chi cura i dati geografici
- **Privacy**: mappe e ricerche passano dal server dell'applicazione (`/api/geo/…`): il browser non chiama OpenStreetMap

## Cosa vuoi fare?

| Voglio… | Vai a |
|---|---|
| Correggere un indirizzo nel posto sbagliato | [Vedere e correggere un indirizzo](manuale-utente.md#vedere-e-correggere-un-indirizzo) |
| Inserire bene un indirizzo | [Guida utente](user.md) |
| Configurare fornitori e chiavi | [Guida super-admin](superadmin.md) |

## Chi può fare cosa

| Chi sei | Cosa puoi fare |
|---|---|
| Visitatore senza accesso | Nessuna pagina propria: incontra Geo solo se un modulo pubblico mostra un campo indirizzo o una mappa |
| Utente dell'applicazione | Usa campi indirizzo e mappe: [guida](user.md) |
| Chi ha i permessi `address.*`, `location.*` | Le sole azioni corrispondenti: [guida](admin.md) |
| `geo::admin` | Entra nel pannello e supera le policy del modulo |
| `super-admin` | Come sopra, più le Impostazioni: [guida](superadmin.md) |

## Voci del pannello

| Voce del menu | A cosa serve | Codice |
|---|---|---|
| Indirizzi | Indirizzo, comune, CAP e coordinate | [AddressResource](../../app/Filament/Resources/AddressResource.php) |
| Località | Luoghi con nome e coordinate | [LocationResource](../../app/Filament/Resources/LocationResource.php) |
| Coordinate GPS | Pagina delle coordinate | [LatLng](../../app/Filament/Pages/LatLng.php) |
| Impostazioni | Impostazioni del modulo. Solo super-admin | [SettingPage](../../app/Filament/Pages/SettingPage.php) |

La pagina `OSMMap` esiste solo in ambiente locale.

## Se qualcosa non va

| Cosa vedi | Perché | Cosa fare |
|---|---|---|
| Il punto cade al centro del comune | Manca il numero civico | Completa l'indirizzo e ripeti la ricerca |
| Il punto è lontanissimo | Latitudine e longitudine invertite | Scambiale |
| Altri problemi | Dipende dal caso | [Troubleshooting](manuale-utente.md#troubleshooting) |

## Limiti e stato delle prove

- 9 schermate reali del 28 dicembre 2026, con dati sintetici, nel [manuale completo](manuale-utente.md). Provano che le pagine si aprono, non che salvataggi e invii riescano. Una è da telefono.
- Nelle schermate manca lo sfondo della mappa: la rete di prova non raggiungeva OpenStreetMap.
- Le schermate sono state fatte solo da super-admin: prova con gli altri ruoli e prova di accessibilità non ancora eseguite.

## Altre pagine

- [Attori e permessi](../manuale-uso-attori.md)

## Dove guardare nel codice

Percorsi dalla radice del repository, utili anche agli agenti AI.

- `laravel/Modules/Geo/app/Models/Policies/GeoBasePolicy.php`: chi supera i permessi
- `laravel/Modules/Geo/config/config.php`: fornitori e chiavi, lette dall'ambiente

## PDF derivato

`manuale-utente.pdf` in questa cartella e' rigenerato il 2026-12-28 da `manuale-utente.md` con `bin/build-manuals-pdf.py` (base dev 383b461ce3, sha256 fonte: 47b2d9a29db2790e68e557b00f352b9ef47fdc5311e49ba38cb0628cf9f3a7ae); la fonte canonica resta il Markdown.

## Pagine confluite qui

Il 2026-12-28 (#1337) i contenuti ancora validi di `README.md`, `user-manual.md` sono stati riuniti in questa pagina. I testi originali si leggono con
`git show 383b461ce3:<percorso del file>`.

Il 2026-12-29 (#1314) sono state tolte le pagine modello tornate con la sincronizzazione dei moduli (nessuna schermata, ruoli di altri progetti): elenco e testi in `docs/qualita/audits/documenti-consolidati-nelle-raccolte.csv`.

---

[Tutti i manuali](../../../../../docs/manuals/index.md) · [Regole dei file Markdown](../../../../../docs/agenti-e-operazioni/rules/convenzione-file-md-rule.md)
