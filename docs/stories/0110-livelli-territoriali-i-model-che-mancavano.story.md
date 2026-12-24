---
title: "Livelli territoriali: i due model che l'Action importava non esistevano"
status: review
date: 2026-12-15
module: Geo
epic: gara-viveracqua-territorio
issues: [142, 145]
related:
  - ./0053-perimetri-validi-alla-data-e-versione-del-catalogo.story.md
  - ../../../Quaeris/docs/stories/0111-territorio-la-configurazione-mai-scritta.story.md
qmd: "Geo territorial_levels territorial_level_members model migrazione mancante ResolvePerimeterAtDateAction classe inesistente ATO perimetro valid_from valid_to REQ-11 REQ-12 issue 142 145"
---

# Livelli territoriali: i due model che l'Action importava non esistevano

Issue: [laraxot/module_quaeris_fila5#142](https://github.com/laraxot/module_quaeris_fila5/issues/142)
(«ATO non esiste: nessuna tabella di livelli territoriali», REQ-11) e
[#145](https://github.com/laraxot/module_quaeris_fila5/issues/145)
(«I perimetri territoriali non hanno validita' nel tempo», REQ-12).
Fase BMAD: implementazione (Dev). Porta a termine la story
[053](../wiki/reference/raccolta-storie-e-requisiti-parte-i.md#0053-perimetri-validi-alla-data-e-versione-del-catalogo-stor-a9e62b568f), che decise la struttura
ma consegno' solo la meta' che non tocca il database.

## Context and Problem Statement

La story 053 e il commit `8cc300610` hanno scritto `ResolvePerimeterAtDateAction`,
`ListUnassignedComuniAction` e `GetComuniCatalogVersionAction`, con i loro test. Sembrava fatto.
Non lo era: l'Action importa due classi che nel repository **non esistevano**, e nessuna migrazione
creava le tabelle che la sua query interroga. Il perimetro ATO alla data — cioe' REQ-11 e REQ-12
nella parte che non e' documentazione — non poteva funzionare in nessun caso: la prima chiamata a
`execute()` sarebbe morta con «Class "Modules\Geo\Models\TerritorialLevel" not found».

Non se n'era accorto nessuno perche' i test coprono solo i metodi statici puri
(`filterAtDate`, `comuniByLevel`, `levelsByComune`, `diff`), che ricevono le righe gia' pronte e non
toccano un model. Un test cosi' prova la regola «valido alla data», che e' giusta, e non prova che
esista qualcosa da cui leggerla.

## Fatti verificati sul codice

Misurato il 2026-12-15 su `dev`, prima della correzione:

- `Modules/Geo/app/Actions/Territory/ResolvePerimeterAtDateAction.php:7-8` importa
  `Modules\Geo\Models\TerritorialLevel` e `Modules\Geo\Models\TerritorialLevelMember`, e le usa alle
  righe 108-109 (`(new TerritorialLevelMember)->getTable()`, `(new TerritorialLevel)->getTable()`).
- `find Modules -iname '*TerritorialLevel*'` non trovava **nessun file**. `grep -rn TerritorialLevel
  Modules --include=*.php -l` dava **un solo file**: l'Action che le importa.
- Nessuna migrazione: `Modules/Geo/database/migrations/` conteneva `place_types`, `places`,
  `locations`, `addresses`, `states`, `counties`, `geonames_cap`, e nient'altro.
- `git log --all -- '*TerritorialLevel*'` era vuoto: i model non sono stati cancellati, non sono mai
  stati scritti. Il commit `8cc300610` ha aggiunto l'Action e i test, non i model.
- La catena a valle era morta con loro: `Modules/Quaeris/app/Actions/Territory/ResolveTerritoryComuniAction.php:40`
  chiama `ResolvePerimeterAtDateAction` per ogni livello che non sia comune, provincia o regione — cioe'
  per l'ATO, cioe' per il motivo per cui la classe esiste.

## Decision Drivers

- il tipo di livello e' un **dato**, non una sottoclasse: un perimetro nuovo definito da ARERA si
  carica, non si programma (REQ-12)
- un comune sta in piu' livelli insieme (un ATO *e* una provincia): serve un pivot, non una colonna
- la validita' sta su **tutte e due** le tabelle, perche' un comune puo' cambiare ATO senza che
  nessuno dei due perimetri cambi versione
- lo schema non si inventa: le colonne sono esattamente quelle che la `select()` dell'Action nomina
- comune, provincia e regione **non** entrano in tabella: vengono dal catalogo ISTAT, e duplicarli
  qui vorrebbe dire allinearli a mano

## Considered Options

- due tabelle (`territorial_levels` + `territorial_level_members`) con validita' su entrambe
- una tabella sola con il comune come colonna del livello
- togliere l'import dall'Action e rimandare il perimetro ATO

## Decision Outcome

Chosen option: **due tabelle con validita' su entrambe**, perche' e' l'unica forma che regge insieme
«un comune in piu' livelli» e «com'era il perimetro il giorno D», ed e' quella che l'Action gia'
scritta presuppone riga per riga.

Scartare l'import e rimandare era l'alternativa onesta se la struttura fosse stata in dubbio. Non lo
era: la story 053 l'aveva gia' decisa e il codice che la legge era gia' scritto e provato. Mancava
solo la parte che tocca il database.

### Cosa e' stato scritto

- `Modules/Geo/app/Models/TerritorialLevel.php` — `territorial_levels`: `type`, `code`, `name`,
  `source` (la fonte dichiarata del perimetro: senza, in gara non e' difendibile), `valid_from`,
  `valid_to`. Unico su `(type, code, valid_from)`: due versioni dello stesso perimetro si
  distinguono per la data d'inizio.
- `Modules/Geo/app/Models/TerritorialLevelMember.php` — `territorial_level_members`:
  `territorial_level_id`, `comune_code`, `valid_from`, `valid_to`. Unico su
  `(territorial_level_id, comune_code, valid_from)`, indice su `comune_code` perche' si legge nei
  due versi.
- Le due migrazioni omonime del 2026-12-15, additive, su `XotBaseMigration`.
- `comune_code` e' il codice ISTAT a sei cifre, **non** una chiave esterna: il catalogo e' un file
  Sushi senza id stabili, e il codice e' l'unica cosa che resta uguale fra due versioni del file. I
  comuni che non stanno in nessun livello non spariscono: li mostra `ListUnassignedComuniAction`.
- Le date restano stringhe `Y-m-d` anche sui model (`casts()`), perche' l'Action le legge con una
  query grezza e le confronta come stringhe: due forme dello stesso valore sono due modi di
  sbagliare il confronto.

### Consequences

- Good, because `ResolvePerimeterAtDateAction` ha finalmente qualcosa da leggere, e con essa il
  filtro e l'aggregazione per ATO del modulo Quaeris.
- Good, because il terzo criterio di #142 («un comune non assegnato e' un dato visibile») diventa
  eseguibile: `ListUnassignedComuniAction` con la tabella vuota restituisce tutti i comuni, ed e' la
  risposta giusta.
- Bad, because la scrittura su database non e' stata provata: in questo tenant la connessione `geo`
  non e' configurata (vedi sotto), quindi non c'e' modo di applicare la migrazione qui.
- Neutral, because la tabella nasce vuota. I perimetri ATO reali e la loro fonte restano da
  procurare (quarto criterio di #142, discussione #70): e' una decisione di prodotto, non di codice.

### Quello che resta aperto, e non va nascosto

`Modules/Geo/app/Models/BaseModel.php:16` dichiara `$connection = 'geo'`. Quella connessione esiste
in `config/localhost/database.php:139` (con prefisso `liveuser_`, che spiega il nome
`liveuser_geonames_cap` visto nel fixture) e **non** esiste in `config/it/quaeris/database.php`, che
definisce `mysql`, `mariadb`, `user*`, `limesurvey`, `sqlite`. Finche' resta cosi', ogni model Geo su
tabella — non solo questi due: anche `addresses`, `states`, `counties` — non ha un database su questo
tenant. Non e' un difetto che nasce qui e non si ripara indovinando quale database sia: va deciso con
chi conosce il deployment.

### Confirmation

- `php -l` su model e migrazioni: pulito.
- `Modules/Geo/tests/Unit/Models/TerritorialLevelSchemaTest.php`, nuovo: le classi esistono, i nomi
  di tabella sono quelli, ogni colonna della `select()` dell'Action compare nella migrazione, e le
  due validita' si leggono separatamente. **Perche' prova qualcosa:** senza la correzione il file
  non arriva nemmeno a eseguire, perche' importa due classi che non esistono — quindi il test non
  puo' restare verde togliendo la correzione. Questo e' il ragionamento; la corsa non l'ho fatta
  (vedi la riga sotto), quindi il test e' **scritto e non lanciato**.
- **Non eseguiti: PHPStan e Pest.** Quando ho lavorato, `laravel/vendor/` era vuoto e
  `composer install` non arrivava in fondo (il proxy rifiuta con 403 `codeload.github.com`, da cui
  composer scarica gli archivi dei pacchetti GitHub). Il test nuovo e' **scritto e non lanciato**:
  «non verificato», non «verde». I quality gate li lancia il coordinatore quando l'ambiente e'
  pronto.
- Non provato: la lettura reale dal database, per la connessione mancante detta sopra.

## Blocker

I perimetri ATO reali e la fonte da dichiarare (discussione #70). Senza, la tabella resta vuota —
che e' uno stato legittimo e visibile, non un guasto.
