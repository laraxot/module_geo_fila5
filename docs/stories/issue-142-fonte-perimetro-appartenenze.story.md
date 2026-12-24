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

## Secondo giro (2026-12-16): perimetri aggirabili chiusi in codice

QA avversaria sul caricamento, tre varchi riprodotti con test prima della correzione:

1. **La guardia sulla fonte stava solo nel comando.** `ImportTerritorialLevelsAction`
   e' pubblica e queueable: con `apply=true` e `source=null` scriveva livelli e
   appartenenze senza fonte, aggirando `--source` obbligatoria. Ora l'Action stessa
   rifiuta (`InvalidArgumentException`, fail-closed); la prova senza `--apply` resta
   libera senza fonte. Conseguenza dichiarata: anche una correzione ridichiara la
   fonte (prima una correzione senza fonte la conservava in silenzio); i due test che
   usavano quella strada sono stati aggiornati, la riga storica senza fonte si simula
   scrivendola diretta.
2. **File vuoto o solo intestazione = successo a vuoto.** `TerritorialCsv::parse`
   tornava `rows=[]`, `rejected=[]` e il comando rispondeva SUCCESS «0 da creare»:
   un perimetro troncato sembrava caricato. Ora scarto esplicito `empty_file`.
3. **Colonna duplicata in intestazione** sovrascriveva in silenzio il primo valore
   col secondo. Ora scarto `duplicate_column:<nome>`, tutto-o-niente come il resto.

Prove (worktree swarm-143b da `laraxot/dev` `1be202ae56`): rosso prima (3 failed),
poi territorio Geo (`TerritorialCsvTest`, `TerritorialLevelTest`,
`TerritorialRowsValidatorTest`, `ResolvePerimeterAtDateActionTest`):
**49 passed (134 assertions)**. Pint e PHPStan puliti sui file toccati.

Residuo invariato ed esterno: perimetri ATO reali e atto che li fonda (discussione
#70); tabelle vuote, nessun perimetro inventato. **Completamento #142: 75% (3/4
criteri)** — questi erano varchi sul quarto criterio, non il quarto criterio.

## Terzo giro (2026-12-16): fonte travestita e identita' del livello senza maiuscole

QA avversaria su perimetri e fonte, varchi riprodotti con test rossi prima
(14 failed), poi chiusi:

1. **Fonte travestita.** La fonte era obbligatoria ma bastava un carattere:
   `--source="-"`, `n/a`, `...`, il solo anno o il solo ente scrivevano un
   perimetro con una dichiarazione vuota. La forma documentata e' (ente,
   atto, data): ora `ImportTerritorialLevelsAction::sourceIsDeclared()`
   esige almeno un nome e un anno, nell'Action (anche in prova se la fonte
   viene passata, cosi' si scopre prima di scrivere) e nel comando con
   errore leggibile. La verita' della dichiarazione resta di chi la firma.
2. **Livello gemello per maiuscole.** Il tipo si normalizzava minuscolo, il
   codice no: `ato;A1` e `ato;a1` creavano due livelli, le versioni
   sovrapposte in maiuscole diverse non si vedevano e i membri si
   agganciavano a seconda della maiuscola digitata. L'identita' (tipo,
   codice) si confronta ora senza maiuscole in validator e resolver
   (duplicato normalizzato respinto, riscrittura aggiorna la riga esistente
   conservandone la forma, membri agganciano lo stesso livello).
3. **Comune assegnato e non assegnato insieme.** Una appartenenza scritta a
   mano con comune `1001` usciva dal resolver con chiave `1001`, mentre
   catalogo, aggregazione e comuni non assegnati cercano `001001`: il comune
   risultava in un ATO e insieme fra i non assegnati. Chiavi e liste del
   resolver e `ListUnassignedComuniAction::diff()` ora sono canoniche a sei
   cifre; anche il tipo chiesto al resolver (`ATO`) trova `ato` su SQLite.

Prove (worktree swarm-143c da `laraxot/dev` `e702e581c2`): rosso prima
(14 failed, tutti nuovi), poi suite territorio Geo+Quaeris con gara
istat/allowlist/coverage: **231 passed (552 assertions)**; nessuna regressione
su ordine righe/versioni sovrapposte (#145) ne' CAP severo (#144). Pint e
PHPStan puliti sui file toccati, nessuna baseline alzata.

Residuo invariato ed esterno: perimetri ATO reali e atto che li fonda
(discussione #70); tabelle vuote, nessun perimetro inventato, caricamento
fail-closed pronto con fonte dichiarata per intero. **Completamento #142:
75% (3/4 criteri)** — varchi sul quarto criterio, non il quarto criterio.
Non chiudibile da codice.

## Quarto giro (2026-12-17): fonte intera, CSV allowlist, membri non orfani

QA avversaria, varchi riprodotti con test rossi prima, poi chiusi:

1. **Segnaposto con anno appeso.** `n/a 2020`, `x 2020`, `TBD 2026`,
   `da definire 2026`, anno futuro e caratteri di controllo passavano il
   controllo nome+anno del terzo giro. `sourceIsDeclared()` ora esige un
   nome di almeno tre lettere, anno non futuro, niente
   parole-segnaposto ne' caratteri di controllo.
2. **Colonna ignota persa in silenzio.** Una colonna `fonte` per riga
   veniva ignorata. L'intestazione CSV e' un'allowlist: colonna ignota =
   scarto `unknown_column:<nome>` tutto-o-niente.
3. **Chiusura che orfana i membri.** Accorciare un livello sotto le
   appartenenze gia' caricate le escludeva dal resolver senza scarto.
   Ora e' `members_outside_level_validity`: prima si chiudono i membri,
   poi il livello. Un membro gia' fuori prima non blocca una riscrittura
   che non accorcia.

Story di giro (modulo Quaeris):
`0697-campo-territoriale-perimetri-qa-avversaria-quarto-giro-143-142`.

Residuo invariato ed esterno: perimetri ATO reali e atto (discussione
#70), tabelle vuote, nessun perimetro inventato. **Completamento #142:
75% (3/4 criteri)**. Non chiudibile da codice.
