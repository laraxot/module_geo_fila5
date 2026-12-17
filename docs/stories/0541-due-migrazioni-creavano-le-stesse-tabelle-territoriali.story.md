---
document_type: story
title: "STORY — Due migrazioni creavano le stesse due tabelle territoriali, e la seconda aggiungeva deleted_at di nascosto"
status: review
updated: 2026-12-16
module: Geo
qmd: "Geo territorial_levels territorial_level_members migrazioni duplicate tableCreate tableUpdate updateTimestamps soft delete deleted_at TerritorialLevelSchemaTest"
related:
  - 0062-livelli-territoriali-modelli-migrazioni-e-import-csv.story.md
  - 0110-livelli-territoriali-i-model-che-mancavano.story.md
issues:
  - laraxot/module_quaeris_fila5#142
  - laraxot/module_quaeris_fila5#145
  - laraxot/module_quaeris_fila5#81
---

# Due migrazioni creavano le stesse due tabelle territoriali

## Context and Problem Statement

Misurato il 2026-12-16 su `origin/dev` (`git ls-tree origin/dev`, non solo sul working tree):
`Modules/Geo/database/migrations/` conteneva **quattro** migrazioni di creazione per **due** tabelle.

| File | Tabella |
|---|---|
| `2026_12_11_000001_create_territorial_levels_table.php` | `territorial_levels` |
| `2026_12_15_000001_create_territorial_levels_table.php` | `territorial_levels` |
| `2026_12_11_000002_create_territorial_level_members_table.php` | `territorial_level_members` |
| `2026_12_15_000002_create_territorial_level_members_table.php` | `territorial_level_members` |

`TerritorialLevelSchemaTest` pretende esattamente una migrazione per tabella, e cercava i file con
`glob()`: ne trovava due e falliva. La guardia c'era gia' ed era giusta; mancava la bonifica.

Il guasto vero non e' il doppione in se'. `XotBaseMigration::tableCreate()` esce se la tabella
esiste, quindi la seconda creazione non crea niente e la migrazione **sembra** innocua. Ma il suo
`tableUpdate()` viene eseguito lo stesso, e passava `updateTimestamps($table, true)`: aggiungeva
`deleted_at` a tutte e due le tabelle. Nessuno dei due model usa `SoftDeletes`, quindi una
cancellazione resta **definitiva** mentre lo schema promette il contrario: chi guarda la tabella
crede di avere la storia e non ce l'ha. Ed e' il contrario esatto di come questi dati sono stati
progettati — una riga e' una **versione**, non si cancella, si chiude con `valid_to` (#145).

Le due coppie divergevano anche su altro: la 12_11 dichiara inline gli unique
`(type, code, valid_from)` e `(territorial_level_id, comune_code, valid_from)`, la 12_15 no (gli
unique arrivano dalle additive `000003`/`000004`); la 12_15 dei membri dichiara una chiave esterna
verso `territorial_levels` che la 12_11 non ha.

## Decision Drivers

- Una tabella, una migrazione che la crea: e' la regola che la guardia gia' scritta pretende.
- Si tiene quella che su un database vuoto viene applicata davvero, altrimenti si cambia lo schema
  reale invece di togliere un doppione.
- Niente migrazioni distruttive: `deleted_at` dove e' gia' stato creato non si butta giu' qui.

## Considered Options

1. **Tenere la coppia `2026_12_11_*` e togliere la `2026_12_15_*`.**
2. Tenere la 12_15 e togliere la 12_11: su un database vuoto la 12_11 gira per prima, quindi e' la
   12_15 a non aver mai creato nulla. Tenerla significherebbe promuovere a schema un file mai
   applicato, soft delete compreso.
3. Lasciare le quattro e allentare la guardia: toglie l'allarme, non il doppio `tableUpdate`.

## Decision Outcome

Scelta la 1: rimossi `2026_12_15_000001_create_territorial_levels_table.php` e
`2026_12_15_000002_create_territorial_level_members_table.php`. Restano la coppia `2026_12_11_*` che
crea, e le additive `2026_12_15_000003`, `2026_12_15_000004`, `2026_12_16_000001` che aggiungono
`source` e gli unique con le loro guardie `hasColumn` / `hasIndex` — idempotenti, quindi valide sia
su un database vuoto sia su uno dove la 12_11 ha gia' girato.

A `TerritorialLevelSchemaTest` e' stata aggiunta la guardia che mancava: nessuna migrazione di queste
due tabelle accende il soft delete. Contare le migrazioni non bastava — e' il `tableUpdate` di un
doppione a fare il danno, non la sua esistenza.

### Consequences

- Su un database vuoto lo schema non cambia: la 12_15 non creava niente.
- Su un database dove ha gia' girato, `deleted_at` resta in tabella. Non fa danno (nessun
  `SoftDeletes` sui model, quindi nessuna riga viene nascosta) e toglierla e' una migrazione
  distruttiva su dati che non sono nostri: va decisa da chi opera quel database, non qui.
- La chiave esterna `territorial_level_members.territorial_level_id -> territorial_levels.id`
  **non esiste** e non e' una perdita di oggi: con la 12_11 applicata per prima non e' mai stata
  creata. Resta aperta, vedi sotto.

## Verifica

- `ls Modules/Geo/database/migrations/ | grep -i territor`: una creazione per tabella piu' le tre
  additive.
- `TerritorialLevelSchemaTest`: la guardia sul conteggio ora puo' passare, piu' il test nuovo sul
  soft delete.
- PHPStan sui file toccati: `[OK] No errors`. Pint: `passed`. Pest in questo ambiente esce 1 senza
  stampare niente (story 225), quindi non e' stato eseguito.

## Cosa resta

La chiave esterna sulle appartenenze. Aggiungerla con una migrazione additiva richiede una guardia
«questa FK esiste gia'?» che su SQLite non si scrive con `hasIndex()` (SQLite non crea un indice
nominato per una chiave esterna), e i test girano anche su SQLite: una guardia che risponde sempre
«no» proverebbe ad aggiungerla a ogni esecuzione. Da decidere insieme alla connessione `geo` del
tenant quaeris, che e' l'altro residuo di #142.
