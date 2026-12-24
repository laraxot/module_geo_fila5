---
title: "Censimento Della Gerarchia Legacy Di Geo Negli Altri Progetti"
type: analysis
tags: [geo, gerarchia-territoriale, modulo-condiviso]
created: 2026-12-17
updated: 2026-12-17
issues: ["laraxot/module_quaeris_fila5#146"]
discussions: []
---

# Censimento della gerarchia legacy di Geo negli altri progetti

La guardia `tests/Unit/Models/TerritorialHierarchyCanonicalTest.php` fissa chi legge la gerarchia
legacy **in questo repository**. Per decidere se rimuoverla serviva l'altra meta': chi la legge
negli altri progetti che montano Geo. Questa e' quella misura.

## Come e' stata fatta

Ricerca di codice GitHub (`gh api search/code`) nell'organizzazione `laraxot`, 17/12/2026, per il
nome completo di ogni modello: `"Modules\Geo\Models\State" org:laraxot`, e cosi' per `County`,
`Place`, `PlaceType`, `Location`, `Address`. Poi si separano i risultati dentro
`laravel/Modules/Geo/` (le copie del modulo stesso) da quelli fuori.

Limiti, da dire: la ricerca vede solo i repository indicizzati e il loro branch di default; non
vede un uso per nome corto dentro lo stesso namespace, ne' i database di produzione.

## Risultato

| Modello | File che lo nominano | Fuori da `Modules/Geo/` | Lettori di codice fuori da Geo |
|---|---|---|---|
| `State` | 30 | 0 | nessuno |
| `County` | 30 | 0 | nessuno |
| `Place` | 216 | 39 | `laraxot/module_food` (`Models/Place.php`, `Profile.php`, un componente Livewire), `laraxot/module_geo_fila3` (vecchia copia del modulo), una migrazione di `TechPlanner` in `base_techplanner_fila5` |
| `PlaceType` | 38 | 2 | nessuno (solo report PHPStan) |
| `Location` | 99 | 14 | solo `laraxot/module_geo_fila3` |
| `Address` | 242 | 45 | `base_techplanner_fila5`: `Modules/TechPlanner/app/Models/Client.php` |

I 30 file di `State` e `County` sono gli stessi cinque in sei progetti (`base_fixcity_fila5`,
`base_predict_fila5`, `base_quaeris_fila5`, `base_techplanner_fila5`, `base_workorder_fila5`,
`laravelpizza.com`): policy, factory, seeder, migrazione e `tests/Unit/Models/AdditionalModelsTest.php`.
Nessun lettore applicativo. Gli altri risultati fuori da Geo sono documenti e report.

## Cosa ne segue

- **`Address`, `Place`, `Location` non sono una seconda gerarchia territoriale da togliere**: sono il
  dominio indirizzi e mappe, e `TechPlanner` e `module_food` li usano. Rimuoverli romperebbe altri
  progetti. Qui gia' oggi `Address` risolve regione, provincia e localita' sul catalogo `Comune`.
- **`State` e `County` sono il solo ramo davvero parallelo e davvero morto**: nessun lettore in
  nessun progetto indicizzato. Sono i candidati alla rimozione.
- La rimozione resta comunque una decisione: togliere modelli, policy, factory e seeder e' reversibile
  con git; togliere le **tabelle** no. Proposta: togliere il codice dei due modelli in tutti i
  progetti insieme (Geo e' condiviso), lasciare le tabelle `states` e `counties` dove esistono, e
  cancellarle solo dopo un controllo dei dati in produzione.

Chi decide: il responsabile del modulo Geo, sentiti i progetti elencati sopra.
