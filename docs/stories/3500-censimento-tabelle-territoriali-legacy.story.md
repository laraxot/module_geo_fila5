---
title: "Censimento in sola lettura delle tabelle territoriali legacy prima di un drop"
document_type: story
status: review
date: 2026-12-17
module: Geo
issues: [146]
updated: 2026-12-17
---

# 3500 — Censimento delle tabelle territoriali legacy

Issue: laraxot/module_quaeris_fila5#146, voce «una gerarchia territoriale sola».

## Contesto

La decisione D46 (opzione B, commit `490ae10f6c`) ha tolto il codice di `State` e `County`
(modelli, policy, factory, seeder) e ha lasciato le tabelle `states` e `counties` con le loro
migrazioni. Il residuo dichiarato: «eventuale drop delle tabelle dopo verifica dati in
produzione». La verifica non si fa da qui, ma lo strumento per farla si'.

Prova che nessun altro progetto legge `State`/`County` (ricerca di codice GitHub
nell'organizzazione `laraxot`, 2026-12-17): `"Modules\Geo\Models\State"`,
`"Modules\Geo\Models\County"`, `"Models\State;"`, `"Models\County;"` danno 25 risultati
ciascuna, **tutti dentro `laravel/Modules/Geo/`** delle copie del modulo (laravelpizza.com,
base_workorder_fila5, base_predict_fila5, base_fixcity_fila5, base_techplanner_fila5):
policy, factory, seeder, migrazioni e test del modulo stesso. `State::query` e
`County::query`: zero risultati. Limiti: solo repository indicizzati, branch di default,
niente database.

## Cosa fa

- `Modules\Geo\Actions\Territory\CensusLegacyTerritorialTablesAction`: per `states` e
  `counties` (candidate) e per `places`, `place_types`, `locations`, `addresses` (contesto,
  dominio indirizzi per D46) dice se la tabella esiste, quante righe ha, quante cancellate
  logicamente e l'ultima modifica. Solo letture.
- Verdetto: `assente`, `vuota`, `contiene dati`, `non leggibile`, `in uso (dominio indirizzi)`.
  Un conteggio non letto non diventa mai `vuota`; una riga con `deleted_at` conta come dato.
- Comando `php artisan geo:legacy-tables-census [--connection=geo] [--json]`. Esce con 1 solo se
  una tabella candidata non si legge (censimento non fatto).

## Cosa non fa

Non cancella niente e non propone il drop: lo decide il responsabile del modulo Geo, in ogni
installazione, dopo questo controllo. Le migrazioni restano additive.

## Verifica

`tests/Unit/Territory/Issue146LegacyTablesCensusTest.php`: verdetti, nessuna scrittura nel
codice, registrazione in `_components.json`. **Scritti, non eseguiti** (PHP 8.3 in sessione,
PHPUnit vuole 8.4; CI ferma). `php -l` pulito.
