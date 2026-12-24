---
title: "Territorio: ventidue caselle gia' vere nel codice, e i tre dati che restano fuori dal repository"
document_type: story
status: review
date: 2026-12-17
updated: 2026-12-17
module: Geo
issues:
  - laraxot/module_quaeris_fila5#138
  - laraxot/module_quaeris_fila5#142
  - laraxot/module_quaeris_fila5#143
  - laraxot/module_quaeris_fila5#144
  - laraxot/module_quaeris_fila5#145
  - laraxot/module_quaeris_fila5#146
  - laraxot/module_quaeris_fila5#81
related:
  - ../adr/0009-livelli-territoriali-piatti-con-appartenenza-e-validita.md
  - ../../../Quaeris/docs/adr/0251-chiave-territoriale-istat-e-inventario-attributi.md
qmd: "territorio 138 142 143 144 145 146 81 riconciliazione caselle istat_code provenienza esito cap comune geonames eliminata catalogo impronta sha256 perimetri alla data gerarchia unica soglia riservatezza 130 perimetri ato 70"
---

# Territorio: ventidue caselle gia' vere, e tre dati esterni

## Context and Problem Statement

Le sette issue del territorio dichiaravano percentuali fra il 75% e il 97%, con 26 caselle
aperte fra «Cosa serve». Diverse note di correzione del 15 dicembre dicevano gia' che il corpo
era invecchiato, ma **le caselle erano rimaste vuote**: chi legge l'issue vede le caselle, non
le note. Serviva verificare ciascuna sul codice di oggi e spuntare quelle gia' vere, con
l'evidenza accanto, senza proporre nessuna chiusura.

## Decision Drivers

* Una casella vuota su una cosa fatta fa sottostimare lo stato; una spuntata su una cosa non
  fatta e' una dichiarazione falsa in un documento di gara.
* I numeri di riga nei corpi delle issue sono invecchiati: vanno rimisurati, non ricopiati.
* Un grep negativo prova l'assenza della stringa, non della cosa.
* Perimetro: `Modules/Geo/**` e `Modules/Quaeris/app/Actions/Territory/**`.

## Considered Options

* Fidarsi delle note di correzione del 2026-12-15 e spuntare di conseguenza.
* Rimisurare ogni casella sui file di oggi (migrazioni, model, Action, chiamanti, guardie) e
  spuntare solo con riferimento verificato.
* Riscrivere i corpi delle issue allineandoli al codice.

## Decision Outcome

Chosen option: "rimisurare e spuntare con riferimento verificato", lasciando i corpi
intoccati tranne le caselle, because le note di correzione erano giuste ma non sempre
complete, e due riferimenti su tre erano da aggiornare.

**Spuntate 22 caselle su 26**, con l'evidenza nei commenti. Le piu' significative:

- **#138** (4 su 5): `contacts.istat_code` `string(6)` nullable **con indice**; chiave decisa e
  motivata nell'ADR `0251-chiave-territoriale-istat-e-inventario-attributi.md`; `Geo` dichiarato in
  `Quaeris/module.json` (e non in `composer.json`, con la ragione scritta); «non classificato»
  che resta visibile grazie a `istat_code_source`/`istat_code_outcome` e a
  `quaeris:istat-coverage`, che non conta mai come classificato un codice fuori catalogo.
- **#142** (3 su 4): le due tabelle con il tipo come **dato**; il pivot che ammette piu' livelli
  per lo stesso comune, con l'errore nominato quando due unita' dello stesso tipo valgono alla
  stessa data; il comune non assegnato visibile da tre strade, fra cui il comando
  `geo:territory:unassigned`.
- **#143** (3 su 4): il campo nel contratto OpenAPI con pattern **ed esempio** (`"028060"`);
  la validazione contro il catalogo ai tre ingressi; nessun campo chiesto al rispondente,
  perche' la classificazione e' server-side per costruzione.
- **#144** (4 su 4): la regola CAP → comune **ora ha chiamanti** (tre ingressi via
  `GetContactIstatClassificationAction`); `geonames_cap` eliminata, con una guardia che
  impedisce il ritorno; l'esito tracciato come coppia provenienza+esito invece che come
  punteggio; nessuna chiamata esterna, dichiarata in entrambe le Action.
- **#145** (4 su 4): validita' su entrambe le tabelle; data di riferimento nelle query;
  versione del catalogo come impronta SHA-256 citata nell'export e nell'aggregazione; e il
  test di non-regressione che chiedeva esattamente quello che chiedeva la casella.
- **#146** (3 su 4): una sola `LocationData`, un solo test, e **un solo punto che decide il
  catalogo** — `Comune::getJsonFile()` ora delega a `GetItalianMunicipalitiesPathAction`.
- **#81** (1 su 1): aggregazione per comune e per livello presente **sia** nella dashboard
  (widget registrato in `Dashboard.php:141-142`) **sia** nell'export (tipo
  `xls_answers_by_territory`).

**Le quattro caselle rimaste non sono implementabili da qui**, e sono tre dati esterni:

1. l'inventario `attribute_* -> comune` per gestore (#138, #143): esce da
   `quaeris:backfill-istat-code` lanciato sui dati veri; sul fixture `contacts` ha 0 righe;
2. i perimetri ATO reali con la fonte dichiarata e la data da cui valgono (#142, e la
   discussione #70): l'import c'e' (`geo:territory:import`, in prova e tutto-o-niente), la
   tabella nasce vuota **per correttezza**;
3. il censimento dei lettori legacy in produzione e negli altri progetti che montano Geo
   (#146): senza quello, cancellare le sei tabelle dell'altra gerarchia e' irreversibile a
   scatola chiusa. Il censimento di `app/` e' gia' fatto e congelato in una guardia.

Non e' stata proposta nessuna chiusura. #81, #144 e #145 hanno ora zero caselle vuote, e nei
commenti e' scritto a chiare lettere che non significa chiudibili: su #81 mancano la soglia di
riservatezza (#130, decisione con Viveracqua: con `null` l'aggregazione e' **spenta**) e i
perimetri (#70); su #144 mancano la migrazione applicata in produzione e il backfill dei dati
storici.

### Consequences

* Good, because la lettura delle sette issue ora corrisponde al codice: chi apre #144 non legge
  piu' «zero chiamanti» con quattro caselle vuote sotto.
* Good, because tre riferimenti di riga sbagliati sono stati rimisurati e corretti nei commenti
  (`CreateContactsRequest.php:241` e non `:84`, `CreateContactFromArrayAction.php:177` e non
  `:78`, `ContactImporter.php:137` e non `:85`).
* Bad, because una spunta e' un giudizio dichiarato: quella sulla versione del catalogo (#145)
  vale per l'impronta citata negli export, mentre `source` e `reference_date` del
  `.meta.json` restano `null`. E' scritto nel commento, e togliere la `x` resta una scelta
  legittima.
* Neutral, because i corpi restano invecchiati nelle parti che non sono caselle: non sono state
  toccate per non sovrascrivere il lavoro delle altre corsie.

### Confirmation

PHPStan sul perimetro: sette errori trovati in tre test di Geo e chiusi alla radice —
cinque `assertTrue(true)` dentro un `catch` (una riga vera comunque, che non provava il
rifiuto: ora l'eccezione catturata si asserisce con `assertInstanceOf`, mantenendo il
messaggio con l'esadecimale) e due cast da `mixed` nelle catture di
`preg_replace_callback` (ora lette con `is_string`, come il callback gemello dello stesso
file). Dopo le correzioni: `[OK] No errors`; Pint sui tre file: `passed`. Nessuna
soppressione. **Pest non e' eseguibile in questa corsia** (story 225): nessun esito di test
dichiarato.
