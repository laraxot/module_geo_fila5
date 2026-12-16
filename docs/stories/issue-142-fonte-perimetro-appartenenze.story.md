---
updated: 2026-12-16
title: "STORY — #142: la fonte del perimetro anche sulle appartenenze, e il comando che non esisteva"
type: story
status: review
date: 2026-12-16
module: Geo
issue: https://github.com/laraxot/module_quaeris_fila5/issues/142
related: [0040-issue-142-territorio-ato.story.md, 0044-issue-81-territorio-comune-ato.story.md, 0042-issue-145-validita-temporale-perimetri.story.md, 0043-issue-146-geo-consolidation.story.md]
qmd: "Geo ATO territorial_levels territorial_level_members source geo:territory:import module_dir GeoServiceProvider"
---

# #142 — Livelli ATO configurabili: fonte dichiarata su tutto il perimetro

## Contesto (BMAD, ripresa)

#142 era al 75% (3/4 criteri, commento 16/12): tabella livelli con tipo come dato, pivot
comune -> livello con piu' livelli per comune, comuni non assegnati visibili. Manca il quarto:
perimetri ATO reali e fonte (discussione #70, input Viveracqua/ente d'ambito). Nessun perimetro
inventato: le tabelle restano vuote. Limite noto dichiarato nel commento: «se il file risulta
`unchanged`, `--source` non viene scritta sulle righe gia' presenti».

Verificando quel limite sul codice sono emersi tre guasti che tenevano il caricamento non
eseguibile o non difendibile, tutti riprodotti con test prima della correzione:

1. **`geo:territory:import` non esisteva.** `GeoServiceProvider` non dichiara `$module_dir`
   (ogni altro modulo lo fa): la base `XotBaseServiceProvider` usa il suo `__DIR__` e registra
   comandi e migrazioni di **Xot** invece di Geo. `Artisan::call('geo:territory:import')` ->
   `CommandNotFoundException`.
2. **Le appartenenze non avevano fonte.** Il livello dichiarava `source`, ma il perimetro vero
   e' comune -> ATO: un file `members --apply` poteva spostare un comune senza `--source` e
   senza lasciare scritto in base a quale atto.
3. **Import `members` esplodeva su MySQL** appena esistevano appartenenze: `id` e
   `territorial_level_id` arrivano stringa da PDO e `TerritorialRowsValidator::memberKey(int)`
   riceveva stringa (`TypeError`). I test puri del validator usano int sintetici e non lo vedevano.

## Decisione

- `GeoServiceProvider`: `protected string $module_dir = __DIR__;` (pattern di tutti i moduli).
  Registra comandi e migrazioni Geo; nessun altro comportamento cambia.
- Migrazione additiva `2026_12_16_000001_add_source_to_territorial_level_members_table`:
  `territorial_level_members.source` nullable, `fillable` e docblock sul model. Le righe
  esistenti restano senza fonte finche' chi le ha caricate non la dichiara.
- Comando fail-closed: `--apply` richiede `--source="ente, atto, data"` per **entrambi** i
  formati (`levels` e `members`), non solo per i livelli.
- Fonte nuova su riga identica = `update`, non `unchanged` (validator, livelli e membri):
  rilanciare lo stesso file con la fonte la scrive sulle righe gia' caricate; stessa fonte =
  davvero `unchanged`; senza fonte la correzione non cancella quella scritta. Chiude il limite
  noto del commento 16/12.
- Cast `(int)` su `id`/`territorial_level_id` in `ImportTerritorialLevelsAction` quando legge
  le righe esistenti per il validator.
- Isolamento test: lo schema di test si crea con DDL, su MySQL commit implicito che rompe il
  rollback di `DatabaseTransactions`; le fixture A1 restavano e il secondo giro della suite
  moriva sull'unique. `TerritorialLevelTest::beforeEach` svuota le due tabelle (solo fixture
  sintetiche) dopo aver assicurato lo schema.

## Verifica (misurata, worktree swarm-142)

- Pest mirato territorio Geo: **46 passed (118 asserzioni)** —
  `TerritorialLevelTest` (7, inclusi fonte su righe esistenti, membri con fonte, comando senza
  `--source` rifiutato per entrambi i formati), `TerritorialRowsValidatorTest` (27, inclusi
  source-only update), `TerritorialCsvTest` (5), `ResolvePerimeterAtDateActionTest` (7).
  Rilanciato `TerritorialLevelTest` da solo: 7 passed (ripetibilita' dopo la pulizia fixture).
- `php -l` pulito sui 9 file PHP toccati; Pint `--test` PASS 9 file; PHPStan (config di
  progetto) `[OK] No errors` sui file toccati.
- Non toccato, gia' noto: `TerritorialLevelSchemaTest` segnala le due migrazioni di creazione
  doppie `2026_12_11`/`2026_12_15` (bonifica #181, migrazioni forse gia' eseguite).

## Residuo (invariato, esterno)

Perimetri ATO reali (codice ISTAT -> ATO) e atto che li fonda: li procura chi tiene i rapporti
con Viveracqua (discussione #70). Si caricano con
`geo:territory:import levels|members <file> --apply --source="ente, atto, data"`, prima in
prova senza `--apply`. Completamento #142: **75% (3/4 criteri)** — il quarto non e' codice.
