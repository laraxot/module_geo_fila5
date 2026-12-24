---
document_type: story
updated: 2026-12-16
title: "Issue #144 — Resolver CAP/indirizzo → Comune"
issue: https://github.com/laraxot/module_quaeris_fila5/issues/144
status: implemented
date: 2026-12-11
owner: Geo
---

# Issue #144 — Resolver CAP/indirizzo → Comune

## Contesto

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

## Decisione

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

## Implementazione

Nessun codice in questa wave: scrivere il resolver prima delle decisioni su ambiguità e
fonte fisserebbe policy non approvate. Deliverable: decision doc con la proposta completa
(Action di risoluzione su `Locality`, esiti tassonomizzati, destino di `geonames_cap`) e i
criteri di accettazione per l'implementazione centrale. Nessun test Pest nuovo (nessun codice
toccato); la suite esistente del modulo è la baseline da mantenere verde.

## Verifica

Passi per l'integrazione centrale:

1. Approvare fonte (Locality vs geonames_cap) e politica di ambiguità; aggiornare il
   decision doc con la decisione.
2. Implementare l'Action in Geo (resolver puro sul catalogo locale, nessun HTTP esterno),
   collegarla alla classificazione dei contatti/rilevazioni e registrare l'esito.
3. Test Pest mirati: CAP univoco → codice ISTAT atteso; CAP multi-comune → esito `ambiguous`
   senza assegnazione; CAP ignoto → `not_found`; nessun servizio esterno invocato.
   Lanciati solo con via libera (DB condivisi); `php -l` sui file toccati.

## Correzione naming (2026-12-11)

L'Action creata in wave successiva si chiamava `ResolveComuneFromCapAction`: rinominata
**`GetComuneByCapAction`** (`Modules/Geo/app/Actions/GetComuneByCapAction.php`) — lookup
deterministico per chiave CAP, prototipo `GetCoordinatesByAddressAction`; `Resolve*` e'
vietato per ogni Action (ADR Xot 0016), non solo per i lookup. Razionale e correzione:
`docs/adr/0008-get-by-vs-resolve-naming.md`. Rinomina pura: file untracked, nessun caller.
Resta decision-needed su fonte (Locality vs geonames_cap) e politica di ambiguità:
`execute()` restituisce la lista candidati, `uniqueIstatCode()` il codice solo se univoco.

## Implementazione effettiva (2026-12-15)

Decisione registrata in `docs/issue-144-cap-comune-resolver-decision.md` (fonte: catalogo
`Comune`; `geonames_cap` eliminata perche' inutilizzata). `classify()` restituisce
`ComuneByCapResult` (`unique`/`ambiguous`/`not_found`, candidati, regola, fonte), test in
`tests/Unit/Actions/GetComuneByCapActionTest.php`. Residuo: wiring nell'import contatti e
risoluzione manuale degli `ambiguous` (flusso operatore, fuori da questa wave).

## Stato (verifica regola)

Regola CAP → comune gia' in `GetComuneByCapAction` (catalogo via
`GetItalianMunicipalitiesPathAction`; `comuni_json_path` null = bundled). Pest copre
fixture e bundled: CAP noto → ISTAT, ignoto → `not_found` senza invenzione, ambiguo →
nessun codice a caso. Issue #144 resta aperta per wiring import e tracciamento esito.

## Wiring ingressi e tracciamento (2026-12-16, swarm-144)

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


## Secondo giro: manuale, indirizzo testuale, preesistenti (2026-12-16, swarm-144b)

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

## Terzo giro (2026-12-16, swarm-162c): campo CAP severo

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

## Quarto giro (2026-12-17, swarm-144d): conflitti e canali allineati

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
