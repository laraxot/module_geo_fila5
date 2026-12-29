---
title: "Geo · Story concluse"
type: reference
status: active
created: 2026-12-24
updated: 2026-12-24
tags: [wiki, geo, storie-concluse]
qmd: "Geo Story concluse"
---

# Geo · Story concluse

Note del modulo su questo argomento. Ogni sezione vale alla data scritta nei metadati della sua fonte: prima di applicarla va confrontata con il codice, le decisioni in `docs/adr/` e i contratti.

- [Geo — PHPStan static call fix](#0002-geo-phpstan-fix-e64742002d) · `stories/0002-geo-phpstan-fix.story.md` · stato done
- [12.1 Ritiro Test](#0006-retire-geo-test-livewire-fda3ea6716) · `stories/0006-retire-geo-test-livewire.story.md` · stato done
- [Via le traduzioni segnaposto dai file di lingua](#0034-placeholder-translations-cleanup-c83befb660) · `stories/0034-placeholder-translations-cleanup.story.md` · stato done
- [Issue #144 — Resolver CAP/indirizzo → Comune](#0041-issue-144-cap-comune-resolver-e118ea4dfc) · `stories/0041-issue-144-cap-comune-resolver.story.md` · stato implemented
- [Le mappe Leaflet non coprono più i modali di Filament](#0045-mappe-sotto-i-modali-dd2bb0b6be) · `stories/0045-mappe-sotto-i-modali.story.md` · stato done

<a id="0002-geo-phpstan-fix-e64742002d"></a>

## Geo — PHPStan static call fix

Fonte `stories/0002-geo-phpstan-fix.story.md` · stato done

<details><summary>Metadati della fonte</summary>

~~~yaml
qmd: "01.Geo phpstan fix.story"
issues: []
discussions: []
id: geo-phpstan-static-call-getformschema-fix
slug: geo-phpstan-static-call-getformschema-fix
title: "Geo module — PHPStan static call su getFormSchema() (Schemas Form + Enum, 3 errori)"
type: story
module: Geo
scope: [module:Geo, project:base_workorder_fila5]
status: done
priority: High
created: 2026-09-07
updated: 2026-09-10
tags: [phpstan, geo, method.staticCall, filament, schemas, enum]
~~~

</details>

Riferimenti correlati (story precedenti sullo stesso modulo, non cancellate, questa
le aggiorna): `Modules/Geo/docs/stories/0001-phpstan-geo-fix.md`,
`Modules/Geo/docs/stories/0015-phpstan-batch.story.md`,
`Modules/Geo/docs/stories/0016-phpstan-fix-1788762467.story.md` (stub vuoti, mai
completati da chi li ha creati).

#### Contesto

Campagna "PHPStan zero" (`bashscripts/docs/prompts/03-quality-gates.md`). Ultimo
numero noto in `docs/chat/phpstan-modules-zero.md` per Geo era **105 errori**
(nessun owner). Al momento di questo task, uno swarm parallelo (Epic 4,
"filament-canonical-structure") aveva già in corso l'estrazione Schemas/Tables sulle
Resource `AddressResource`/`LocationResource` (working tree con ~50 file `.md`/
Resources modificati non miei, non toccati da questa story). Uno scan isolato fresco
ha mostrato che quel lavoro concorrente aveva già silenziosamente ridotto gli errori
reali del modulo da 105 a **2**.

#### Problema

`./vendor/bin/phpstan analyse Modules/Geo --memory-limit=-1` (cache pulita): **2
errori**, entrambi `method.staticCall`:

1. `app/Filament/Forms/Components/AddressField.php:41`
2. `app/Filament/Forms/Components/AddressesField.php:100`

Entrambi chiamavano `AddressForm::getFormSchema()` in forma statica.
`Modules\Xot\...\Schemas\XotBaseResourceForm::getFormSchema()` è dichiarato
`abstract public function` (istanza, mai `static`) — contratto corretto e
volutamente non statico (vedi memoria `pattern_xotbase_schemas_wrong_namespace_fatal`
e la memoria collegata `xotbaseresource-inline-delegate-static-call-bug.md`).
`AddressField`/`AddressesField` sono componenti Filament riutilizzabili
(`XotBaseSection`/`XotBaseRepeater`), non la Resource proprietaria dello schema: la
chiamata è riuso legittimo e raggiunto a runtime da `setUp()`, non un override-ponte
morto da cancellare.

#### Root cause

Chiamata statica su un metodo di istanza astratto — bug meccanico introdotto durante
una migrazione precedente che ha reso `getFormSchema()` non-statico su
`XotBaseResourceForm`/`AddressForm` senza aggiornare i due consumer esterni.

#### Fix

```php
// Prima
$baseSchema = AddressForm::getFormSchema();

// Dopo
$baseSchema = app(AddressForm::class)->getFormSchema();
```

Applicato identico in entrambi i file. Nessun `@phpstan-ignore`, nessun cast, nessuna
modifica a `phpstan.neon` (di sola proprietà utente), nessun `mixed` introdotto.
Pattern verificato contro l'uso già esistente nel modulo Activity
(`app(SnapshotForm::class)->getFormSchema()` nei test).

Corretto anche un bug pre-esistente e bloccante in `Modules/Geo/phpunit.xml`:
`bootstrap="vendor/autoload.php"` (relativo alla cwd, sbagliato) →
`bootstrap="../../vendor/autoload.php"` (relativo al file, come già in
Notify/Xot/UI/Lang/Tenant/Gdpr) — senza questo fix `./vendor/bin/pest -c
Modules/Geo/phpunit.xml` non parte affatto ("Cannot open bootstrap script").
Necessario per eseguire il quality gate Pest richiesto da questa stessa story, non
tema di lavoro parallelo di altri agenti.

#### File toccati

- `app/Filament/Forms/Components/AddressField.php` (1 riga)
- `app/Filament/Forms/Components/AddressesField.php` (1 riga)
- `phpunit.xml` (bootstrap path)
- `docs/coverage.md` (aggiornato prima/dopo)
- `docs/stories/0002-geo-phpstan-fix.story.md` (questo file)
- `bashscripts/ai/wiki/memories/geo-addressform-schema-reuse-static-call-bug.md` (nuova nota)

Non toccati (WIP di un altro agente, non miei da validare/committare):
`AddressResource.php`, `AddressResource/Pages/ViewAddress.php`,
`AddressResource/Schemas/AddressForm.php`, `AddressResource/Schemas/AddressInfolist.php`,
`LocationResource.php` e pagine/schemi collegati, tutti i `.md` sotto `docs/` diversi
da `coverage.md` e questa story.

#### Verifica

- [x] `./vendor/bin/phpstan analyse Modules/Geo --memory-limit=-1` (cache pulita):
      **105 → 2 → 0 errori**.
- [x] `declare(strict_types=1);` presente in entrambi i file toccati (non modificato,
      già presente).
- [x] Nessun riferimento diretto a `User`/`Profile` introdotto (n/a, file non li
      usano).
- [x] `./tools/phpmd.sh Modules/Geo/app/Filament/Forms/Components/AddressField.php text Modules/Geo/phpmd.ruleset.xml`
      e l'equivalente per `AddressesField.php`: nessun nuovo finding introdotto dal
      diff (verificato riga per riga contro `git diff`); i 2 finding esistenti
      (`BooleanArgumentFlag` su `disableLiveUpdates`, `UnusedLocalVariable $address`
      in un metodo diverso) sono pre-esistenti, fuori scope.
- [x] `./tools/phpinsights.sh` — NON eseguito: non installato in questo repo
      (rimosso, incompatibile con Pest 5 — vedi memoria second-brain
      `pest5-incompatibile-con-phpinsights`), confermato dall'hook di verifica
      post-edit di questa sessione. Non è un blocco imputabile a questa story.
- [x] `./vendor/bin/pest Modules/Geo/tests -c Modules/Geo/phpunit.xml --no-coverage`:
      test mirato `FilamentComponentsTest.php::"AddressField can be instantiated"`
      passa (instanzia `AddressField::make('address')`, esercita
      `getAddressFormSchema()` → `app(AddressForm::class)->getFormSchema()` a
      runtime, non solo staticamente). Suite completa del modulo: numerosi
      fallimenti pre-esistenti e non correlati (chiamate a Google Maps/Bing
      Maps/Mapbox reali senza mock di rete, `GeoMapWidgetTest` blade,
      messaggi di eccezione disallineati) — già documentati in
      `docs/coverage.md` prima di questo fix, non regressioni introdotte da
      questa story. Vedi `docs/coverage.md` per il conteggio aggiornato.
- [x] Coverage: non ridotto (vedi `docs/coverage.md`).
- [x] BMAD story aggiornata (questo file), nessuna story esistente cancellata o
      rinumerata.

#### Aggiornamento 2026-09-10 — variante enum, `AddressSection.php` (sigla: subagent-geo-notify-lang)

Nuovo giro PHPStan (run repo-wide 42 errori, fetta assegnata Geo+Notify+Lang).
`./vendor/bin/phpstan analyse Modules/Geo --no-progress --memory-limit=-1`: 1
errore reale, `method.staticCall` in
`app/Filament/Forms/Components/AddressSection.php:39`. Non e' lo stesso file
gia' corretto sopra (`AddressField.php`/`AddressesField.php`, gia' 0) ma una
variante dello stesso pattern: qui il chiamante e' un enum (`AddressItemEnum`,
tramite `EnumTrait::getFormSchema()`), non una classe `Schemas/{Model}Form`.
`EnumTrait::getFormSchema()` (`Modules/Xot/app/Traits/EnumTrait.php:57`) e'
`public function` di istanza (usa `static::cases()` internamente, non `$this`),
mai statica — coerente con il pattern gia' verificato in
`Modules/Xot/tests/Unit/Traits/EnumTraitTest.php:44`
(`TestEnum::ALPHA->getFormSchema()`).

Fix (causa radice, nessun `@phpstan-ignore`/cast/mixed):

```php
// Prima
return AddressItemEnum::getFormSchema();

// Dopo
return AddressItemEnum::NAME->getFormSchema();
```

Il case scelto (`NAME`, il primo dichiarato) e' irrilevante a runtime: il
metodo itera su `static::cases()` indipendentemente dall'istanza su cui viene
chiamato, stesso motivo per cui il test Xot usa `ALPHA` come case qualsiasi.

Verifica: `./vendor/bin/phpstan analyse Modules/Geo Modules/Notify Modules/Lang
--no-progress --memory-limit=-1` → `[OK] No errors` dopo il fix (insieme ai
fix paralleli su Notify/Lang nella stessa sessione, vedi
`01.Notify-phpstan-fix.story.md` e
`7.4.phpstan-canonical-schemas-static-call-fix.story.md`).

File toccato: `laravel/Modules/Geo/app/Filament/Forms/Components/AddressSection.php`
(1 riga).


<a id="0006-retire-geo-test-livewire-fda3ea6716"></a>

## 12.1 Ritiro Test

Fonte `stories/0006-retire-geo-test-livewire.story.md` · stato done

<details><summary>Metadati della fonte</summary>

~~~yaml
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "12.1.retire geo test livewire.story"
issues: []
discussions: []
id: "12.1"
epic: 12
title: "Ritiro Geo Http/Livewire Test"
slug: retire-geo-test-livewire
status: done
scope: module:Geo
github:
  repository: https://github.com/laraxot/module_geo_fila5
  issues: https://github.com/laraxot/module_geo_fila5/issues/88
  discussions: https://github.com/laraxot/module_geo_fila5/discussions/89
  issue_status: "aperta"
related:
  - ../bmad/livewire-inventory.md
~~~

</details>

Ritiro del componente Livewire HTTP `Test`: residuo di sviluppo, vista disallineata, zero chiamanti. `FormSearchAddressCategories` resta HTTP. Map widgets FQCN intatti.

#### GitHub (tracciamento)

| Risorsa | Ruolo |
|---------|-------|
| [#88](https://github.com/laraxot/module_geo_fila5/issues/88) | issue |
| [#89](https://github.com/laraxot/module_geo_fila5/discussions/89) | discussion |

```bash
gh -R laraxot/module_geo_fila5 issue create --title "12.1 Ritiro Http/Livewire Test" --body "Canon: laravel/Modules/Geo/docs/stories/0006-retire-geo-test-livewire.story.md"
```

#### Acceptance Criteria

1. [x] `Test.php` assente (vista `livewire/test.blade.php` assente).
2. [x] FormSearchAddressCategories **non** convertito a widget in questa story.
3. [x] Map widgets FQCN intatti.
4. [x] `_components.json` senza voce `test` (resta `form-search-address-categories`).
5. [x] Pest: `class_exists('Modules\\Geo\\Http\\Livewire\\Test', false)` + file assente.

#### Dev Agent Record

##### Agent Model Used

php-backend-agent (Cursor Grok 4.6)

##### Completion Notes List

- Ritirato `Http/Livewire/Test` (PHP + vista + copie `.test` orfane). Nessun Pest preesistente referenziava la classe: aggiunto `HttpLivewireTestRetiredTest` con assert di ritiro (`class_exists(..., false)` + file assente) per classmap Composer stale.
- `FormSearchAddressCategories` non toccato, non convertito a widget KPI. `_components.json` aggiornato alla sola voce restante (altrimenti `GetComponentsAction` cacha `[]` e non registra il form FO).
- Map widgets: FQCN `LocationMapWidget` / `LocationMapTableWidget` invariati nelle tre viste `blocks/map*`.
- Non toccati User/Lang/UI/Job/Cms/Media/XotBaseComponent.

##### File List

- `laravel/Modules/Geo/app/Http/Livewire/Test.php` (deleted)
- `laravel/Modules/Geo/app/Http/Livewire/Test.test` (deleted)
- `laravel/Modules/Geo/app/Http/Livewire/test.test` (deleted)
- `laravel/Modules/Geo/resources/views/livewire/test.blade.php` (deleted)
- `laravel/Modules/Geo/app/Http/Livewire/_components.json` (updated)
- `laravel/Modules/Geo/tests/Unit/HttpLivewireTestRetiredTest.php` (added)
- `laravel/Modules/Geo/docs/bmad/livewire-inventory.md` (updated)
- `laravel/Modules/Geo/docs/bmad/livewire-widget-epics.md` (updated)
- `laravel/Modules/Geo/docs/bmad/livewire-widget-tech-spec.md` (updated)
- `laravel/Modules/Geo/docs/stories/0006-retire-geo-test-livewire.story.md` (updated)

##### Residui

- `FormSearchAddressCategories` resta Cluster C HTTP FO; nessuna story di ritiro/ripristino aperta qui.
- Inventario Xot cita ancora l'alias `test` → Geo: fuori scope (modulo Xot).


<a id="0034-placeholder-translations-cleanup-c83befb660"></a>

## Via le traduzioni segnaposto dai file di lingua

Fonte `stories/0034-placeholder-translations-cleanup.story.md` · stato done

<details><summary>Metadati della fonte</summary>

~~~yaml
type: story
slug: placeholder-translations-cleanup
title: "Via le traduzioni segnaposto dai file di lingua"
status: done
created: 2026-11-10
updated: 2026-11-10
related:
  - "../../../Lang/docs/wiki/argomenti/storie-concluse.md"
~~~

</details>

Rimosse le voci `helper_text`, `placeholder`, `description`, `tooltip`, `label`, `heading` e `hint` uguali al nome del
campo. Le aveva scritte il salvataggio automatico delle chiavi mancanti (`AutoLabelAction`, solo in locale) e
comparivano in produzione come testo sotto e dentro i campi. Eliminati anche i file `.php` senza nome.

Strumento: `php artisan lang:clean-placeholders {Modulo} [--dry-run]` (modulo Lang). Tocca solo i file di soli
dati: quelli che chiamano funzioni restano come sono.


<a id="0041-issue-144-cap-comune-resolver-e118ea4dfc"></a>

## Issue #144 — Resolver CAP/indirizzo → Comune

Fonte `stories/0041-issue-144-cap-comune-resolver.story.md` · stato implemented

<details><summary>Metadati della fonte</summary>

~~~yaml
document_type: story
updated: 2026-12-16
title: "Issue #144 — Resolver CAP/indirizzo → Comune"
issue: https://github.com/laraxot/module_quaeris_fila5/issues/144
status: implemented
date: 2026-12-11
owner: Geo
~~~

</details>

#### Contesto

REQ-11 ammette due strade per associare il Comune della fornitura: dato dai sistemi del
gestore, oppure «regole di classificazione configurate nella piattaforma». Verificato nel
codice:

- Nessuna regola CAP/indirizzo → comune esiste in nessuna forma.
- Il materiale c'è: tabella `geonames_cap`
  (`Modules/Geo/database/migrations/2025_07_24_000003_create_geonames_cap_table.php`:
  `postal_code`, `admin_name3/code3`, lat/lng, `accuracy`) e modello
  `Modules/Geo/app/Models/GeoNamesCap.php`. Nella fixture locale la tabella ha 0 righe.
- `Locality` espone `postal_code` come lista JSON di CAP per comune (verificato:
  `Modules/Geo/app/Models/Locality.php:50,113`); `Comune` ha il campo `cap` JSON.
- La geocodifica esterna (Google/Nominatim/OSM/Photon) restituisce coordinate, mai un codice
  ISTAT; un solo punto risale dall'indirizzo al codice
  (`Modules/Geo/app/Models/Address.php` con `Comune::where('codice', ...)`).

#### Decisione

Decisioni aperte (dettaglio nel decision doc
`Modules/Geo/docs/issue-144-cap-comune-resolver-decision.md`):

1. **Fonte della corrispondenza**: popolare `geonames_cap` da una fonte dichiarata, oppure
   eliminarla e derivare tutto da `Locality.postal_code` (catalogo già presente). Raccomandata
   la seconda: una fonte sola, quella ISTAT già validata in #143.
2. **CAP su più comuni**: gestione esplicita richiesta dall'issue — mai risolto a caso.
   Proposta: esito `ambiguous` senza assegnazione, con lista dei comuni candidati e
   risoluzione manuale tracciata; mai primo-risultato silenzioso.
3. **Esito tracciato**: quale regola, confidenza (univoco/ambiguo/non trovato), fonte
   (catalogo vs geonames). Finisce in un dato di gara: va difeso.
4. **Nessuna chiamata esterna** per un dato che il catalogo locale contiene già; privacy: il
   resolver non deve esporre indirizzi a servizi terzi.

#### Implementazione

Nessun codice in questa wave: scrivere il resolver prima delle decisioni su ambiguità e
fonte fisserebbe policy non approvate. Deliverable: decision doc con la proposta completa
(Action di risoluzione su `Locality`, esiti tassonomizzati, destino di `geonames_cap`) e i
criteri di accettazione per l'implementazione centrale. Nessun test Pest nuovo (nessun codice
toccato); la suite esistente del modulo è la baseline da mantenere verde.

#### Verifica

Passi per l'integrazione centrale:

1. Approvare fonte (Locality vs geonames_cap) e politica di ambiguità; aggiornare il
   decision doc con la decisione.
2. Implementare l'Action in Geo (resolver puro sul catalogo locale, nessun HTTP esterno),
   collegarla alla classificazione dei contatti/rilevazioni e registrare l'esito.
3. Test Pest mirati: CAP univoco → codice ISTAT atteso; CAP multi-comune → esito `ambiguous`
   senza assegnazione; CAP ignoto → `not_found`; nessun servizio esterno invocato.
   Lanciati solo con via libera (DB condivisi); `php -l` sui file toccati.

#### Correzione naming (2026-12-11)

L'Action creata in wave successiva si chiamava `ResolveComuneFromCapAction`: rinominata
**`GetComuneByCapAction`** (`Modules/Geo/app/Actions/GetComuneByCapAction.php`) — lookup
deterministico per chiave CAP, prototipo `GetCoordinatesByAddressAction`; `Resolve*` e'
vietato per ogni Action (ADR Xot 0016), non solo per i lookup. Razionale e correzione:
`docs/adr/0008-get-by-vs-resolve-naming.md`. Rinomina pura: file untracked, nessun caller.
Resta decision-needed su fonte (Locality vs geonames_cap) e politica di ambiguità:
`execute()` restituisce la lista candidati, `uniqueIstatCode()` il codice solo se univoco.

#### Implementazione effettiva (2026-12-15)

Decisione registrata in `docs/issue-144-cap-comune-resolver-decision.md` (fonte: catalogo
`Comune`; `geonames_cap` eliminata perche' inutilizzata). `classify()` restituisce
`ComuneByCapResult` (`unique`/`ambiguous`/`not_found`, candidati, regola, fonte), test in
`tests/Unit/Actions/GetComuneByCapActionTest.php`. Residuo: wiring nell'import contatti e
risoluzione manuale degli `ambiguous` (flusso operatore, fuori da questa wave).

#### Stato (verifica regola)

Regola CAP → comune gia' in `GetComuneByCapAction` (catalogo via
`GetItalianMunicipalitiesPathAction`; `comuni_json_path` null = bundled). Pest copre
fixture e bundled: CAP noto → ISTAT, ignoto → `not_found` senza invenzione, ambiguo →
nessun codice a caso. Issue #144 resta aperta per wiring import e tracciamento esito.

#### Wiring ingressi e tracciamento (2026-12-16, swarm-144)

La regola e' ora collegata a tutti gli ingressi contatto, con una sola
verita' (`Modules/Quaeris/app/Actions/Territory/GetContactIstatClassificationAction`):

- campo facoltativo `cap` (5 cifre) in API bulk (`CreateContactsRequest` +
  `SurveyController::normalizeContacts`, contratto `docs/api/openapi.yaml`),
  canale file CSV (`ImportContactsFromCsvAction`, zeri Excel ripristinati),
  import Filament (`ContactImporter`, colonna transitoria) e creazione
  singola (`CreateContactFromArrayAction`);
- `istat_code` fornito vince sempre: `istat_code_source=gestore`,
  `istat_code_outcome=provided`; solo CAP univoco assegna con
  `source=cap`, `outcome=unique`; `ambiguous`/`not_found` non assegnano
  niente ma l'esito resta sul contatto (migrazione additiva nullable
  `2026_12_16_190000_add_istat_code_provenance_to_contacts_table`);
- il CAP grezzo non si conserva: nessuna colonna, fuori dal payload
  persistito del bulk; provenienza/esito li scrive solo il server (input
  con quei nomi viene scartato nella creazione singola);
- backfill da attributo (#138) dichiara `gestore`/`provided`;
- confronto CAP reso esatto in `GetComuneByCapAction` (niente
  `str_contains`: sequenza a cavallo di CAP concatenati non corrisponde).

Residuo onesto: risoluzione manuale degli `ambiguous` (flusso operatore,
candidati non conservati sul contatto), indirizzo testuale (nessuna
geocodifica esterna per scelta), righe preesistenti senza provenienza
(non si inventa a posteriori), migrazione da applicare in deploy.

#### Secondo giro: manuale, indirizzo testuale, preesistenti (2026-12-16, swarm-144b)

I tre residui implementabili del primo giro sono chiusi nel codice:

- **Indirizzo testuale, in locale**: `GetComuneByCapAction::classifyAddress()`
  legge il CAP come token isolato di cinque cifre e applica la stessa regola
  del CAP; se il CAP e' condiviso e nell'indirizzo compare il nome di un
  solo candidato, assegna con regola `cap_indirizzo`. Nessun CAP nel testo:
  `not_found`, nessuna geocodifica esterna (il nome di una via puo' essere
  il nome di un comune). Piu' CAP distinti nel testo: `ambiguous`.
- **Nome del comune dichiarato**: restringe un CAP ambiguo se e' fra i
  candidati (regola `cap_comune`); da solo assegna solo se esatto e univoco
  nel catalogo (regola `comune_nome`), omonimo/ignoto senza assegnazione.
- **Ingressi**: `indirizzo` e `comune_nome` facoltativi su API bulk
  (contratto `docs/api/openapi.yaml`), canale file CSV, import Filament
  (colonne transitorie dopo `cap`, senza declassare un esito gia' tracciato)
  e creazione singola. Grezzi mai conservati sul contatto ne' nel payload
  persistito, come il CAP. Provenienze nuove: `cap_comune`, `indirizzo`,
  `comune_nome`, `manuale`.
- **Risoluzione manuale degli ambigui**: azione in tabella contatti
  «Assegna comune», visibile solo senza codice, autorizzata come
  `ContactPolicy::update`, codice validato sul catalogo;
  `AssignContactIstatCodeManuallyAction` scrive provenienza `manuale`/esito
  `manual` con query scoped e condizione sul vuoto, mai sovrascrivendo un
  codice presente. Colonne codice/provenienza/esito e filtro «Senza comune»
  in tabella per trovare i non classificati. I candidati non sono conservati
  (CAP grezzo mai conservato): la scelta e' dell'operatore e la provenienza
  la dichiara.
- **Righe preesistenti**: `quaeris:backfill-istat-code --from=address
  --attribute=attribute_N` (dry-run di default, `--apply` per scrivere)
  ricava il comune dall'attributo-indirizzo dei contatti senza codice di una
  rilevazione: assegna solo l'univoco con provenienza `indirizzo`, traccia
  `ambiguous`/`not_found`, risultato di soli conteggi. Righe con codice ma
  senza provenienza: non toccate, l'origine non si inventa a posteriori.

Residuo onesto, non chiudibile da qui: migrazione provenienza/esito da
applicare in deploy e sul DB di test condiviso (feature bulk/CSV falliscono
`Unknown column` finche' non e' applicata; DB condiviso non mutato);
indirizzo senza CAP non risolto per scelta (niente servizi esterni su PII);
preesistenti senza attributo-indirizzo e senza codice restano alla
risoluzione manuale. Completamento stimato 97%: issue da non chiudere
finche' la migrazione non e' applicata e verificata in deploy.

#### Terzo giro (2026-12-16, swarm-162c): campo CAP severo

Misurato su `laraxot/dev` (bb31850cb1): `normalizeCap()` prendeva ancora le
prime cinque cifre di qualunque sequenza. `200911` diventava `20091` e
`Via Roma 12, 35031` diventava `12350`: comune assegnato con fonte dichiarata
a un dato che non era un CAP. Chiuso nel codice:

- Una sola regola `capTokens()` per campo CAP e indirizzo: gruppi distinti
  di esattamente cinque cifre isolate. Un token = CAP; zero token =
  `not_found`; piu' token distinti = `ambiguous` senza codice (anche se uno
  solo e' noto: mai il primo a caso), candidati uniti per la risoluzione
  manuale. `execute()`/`uniqueIstatCode()` sullo stesso input malformato
  non assegnano niente.
- Restano validi `20091`, ` IT-20091 `, `20091 Bresso`, `CAP 20091 (MI)`,
  `Via Roma 12, 20091`. Diventano `not_found`: `200911`, `020091`,
  `1220091`. Conseguenza vera: su dati reali la copertura ISTAT dichiarata
  puo' scendere, perche' spariscono codici che non dovevano esserci.

Percentuale onesta: regola CAP chiusa nel codice; residuo invariato e non
chiudibile da qui: migrazione provenienza/esito da applicare in deploy e sul
DB condiviso, poi verifica. 97% finche' deploy/DB non sono verificati:
issue non chiudibile da questo worktree.

#### Quarto giro (2026-12-17, swarm-144d): conflitti e canali allineati

QA avversaria con prove negative prima del fix (7 test Geo rossi, 3/4
classificazione rossi). Chiusi: conflitto CAP/nome, CAP/indirizzo con
altro CAP e localita' di altro comune (`ambiguous` senza codice, mai
scelta silenziosa); via intitolata a un candidato non disambigua piu'
(conta il segmento localita' dopo il CAP o dopo l'ultima virgola);
fallback `not_found` verso indirizzo/nome dichiarati con `ambiguous`
che resta ambiguo; import Filament a classificazione unica in
`afterFill()` come gli altri canali; `Comune::findByCap` esatto senza
LIKE/wildcard; catalogo duplicato deduplicato e codice non numerico
mai `unique` senza codice; nome dichiarato con sigla provincia
riconosciuto. Dettaglio: story Quaeris 0691. Residuo invariato:
migrazione in deploy/DB condiviso e verifica, ricognizione dati di
produzione (#138/#143). 97% confermata, issue non chiudibile da qui.


<a id="0045-mappe-sotto-i-modali-dd2bb0b6be"></a>

## Le mappe Leaflet non coprono più i modali di Filament

Fonte `stories/0045-mappe-sotto-i-modali.story.md` · stato done

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Le mappe Leaflet non coprono più i modali di Filament"
type: story
module: Geo
status: done
updated: 2026-12-14
issue: 433
~~~

</details>

#### Problema (Marco, 14/12/2026)

Su `/techplanner/admin/clients?search=…` il modale «Invia notifiche» si apriva **sotto** la mappa dei clienti:
inutilizzabile. Leaflet dà ai suoi pane z-index 400–1000, i modali di Filament stanno a 40 (`.fi-modal-window-ctn`);
il contenitore della mappa non creava un contesto di impilamento, quindi i pane competevano con l'intera pagina.

#### Decisione

`isolation: isolate` sul contenitore di **ogni** mappa Leaflet condivisa: i pane restano ordinati fra loro dentro la
mappa e la mappa intera sta a livello 0 rispetto alla pagina. Niente z-index più alti sul modale (rincorsa infinita),
niente correzioni nel solo TechPlanner (il difetto è delle viste condivise, vale per ogni progetto).

Viste: Geo `filament/widgets/base-map`, `filament/widgets/geo-map-widget`, `filament/forms/components/location-map`,
`filament/forms/components/leaflet-marker-map-input`; UI `livewire/components/map/interactive-map`.
Lo schermo intero di `base-map` resta sopra tutto: `.is-fullscreen-fallback` è `position: fixed; z-index: 9999`
sullo stesso elemento, non dentro il contesto isolato.

#### Verifica

`Modules/Geo/tests/Feature/Filament/MapStaysBelowModalsTest.php` (rosso prima, verde dopo) — una nuova mappa
Leaflet va aggiunta al dataset del test.
