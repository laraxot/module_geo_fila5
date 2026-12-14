---
title: "Geo: perimetri validi a una data di riferimento, comuni non assegnati visibili, versione del catalogo dei comuni"
status: review
date: 2026-12-11
module: Geo
epic: gara-viveracqua-territorio
issues: [145, 142]
related:
  - ../../../../../../docs/planning-artifacts/triage-issue-module-quaeris/verifica-territorio-arera.md
  - ./051-livelli-territoriali-generici-con-import-csv.story.md
  - ./052-comune-da-istat-cap-nome-senza-indovinare.story.md
qmd: "Geo perimetro alla data valid_from valid_to versione catalogo comuni sha256 comuni non assegnati REQ-12 issue 145"
---

# Geo: perimetri validi a una data di riferimento, comuni non assegnati visibili, versione del catalogo dei comuni

Issue: [laraxot/module_quaeris_fila5#145](https://github.com/laraxot/module_quaeris_fila5/issues/145)
(«I perimetri territoriali non hanno validita' nel tempo», REQ-12). Consegna anche il terzo criterio di
[#142](https://github.com/laraxot/module_quaeris_fila5/issues/142) (comune non assegnato = dato visibile),
perche' «non assegnato» ha senso solo a una data.

## Context and Problem Statement

L'ARERA puo' cambiare perimetri e livelli di rendicontazione durante il contratto, e i comuni cambiano da soli
(fusioni, passaggi di provincia). Un report rifatto a distanza di tempo deve dare lo stesso numero, oppure dire
perche' no. Oggi i tre livelli effettivi sono tabelle Sushi ricostruite dal JSON dei comuni: cambiando il file
cambia il passato insieme al presente, di quello precedente non resta traccia, e nessun export dichiara su
quale catalogo e' stato calcolato. Come si risponde «com'era il perimetro il giorno D» e «su quale catalogo
siamo»?

## Decision Drivers

- stessa data di riferimento + stessi dati caricati = stesso risultato, anche dopo un aggiornamento successivo
- un perimetro che cambia si CHIUDE (`valid_to`) e se ne apre un altro: mai riscrivere una riga esistente
- il catalogo dei comuni non ha ne' fonte ne' data ne' storia: non se ne inventano
- nessun costo di lettura per il database: poche migliaia di righe

## Considered Options

- `ResolvePerimeterAtDateAction` che filtra in PHP le righe di livelli e membri validi alla data
- uno scope SQL `validAt($date)` sui modelli
- una copia del catalogo per versione (snapshot dei comuni)

## Decision Outcome

Chosen option: "filtro in PHP sulla coppia livello + appartenenza", because una sola definizione di «valido
alla data» (`ValidityPeriod`, estremi compresi, `valid_to` nullo = aperto) e' provabile senza database e non puo'
divergere da una seconda scritta in SQL.

- `ResolvePerimeterAtDateAction::execute($date, ?$type)`: le righe (livello, comune) in cui sia la versione del
  livello sia l'appartenenza valgono alla data; `comuniByLevel` e `levelsByComune` le raggruppano. Una data
  non valida e' un errore (`InvalidArgumentException`), non un perimetro vuoto; una data precedente a ogni
  versione da un perimetro vuoto.
- `ListUnassignedComuniAction` e comando `geo:territory:unassigned {type} {--date=} {--limit=50}`: i comuni del
  catalogo che alla data non stanno in nessun livello del tipo. Il conteggio e' sempre completo, l'elenco e'
  limitato da `--limit`. Sola lettura.
- `GetComuniCatalogVersionAction`: `version` = `sha256:` + 12 caratteri dell'impronta del file del catalogo,
  `comuni` = quante righe, `source` e `reference_date` letti dal file accanto `comuni-istat.meta.json` (oggi
  entrambi `null`: «fonte non dichiarata»). Memorizzata per percorso, data e dimensione del file.

### Decisione provvisoria

- **Versione del catalogo = impronta del contenuto**, non una data o un numero scelti da me: identifica il file
  che ha prodotto un numero e cambia da sola se il file cambia. Chi puo' ribaltare: il proprietario del dato,
  dichiarando `source` e `reference_date` nel file `.meta.json` (nessun codice da cambiare).
- **Il catalogo resta senza storia.** Questa story rende riproducibili i perimetri caricati dalla tabella, non
  il catalogo dei comuni: se il JSON cambia, l'elenco dei comuni di ieri non si ricostruisce. Residuo
  dichiarato: serve o uno storico dei comuni (fusioni, cambi provincia, sigle) con fonte ISTAT, o la
  conservazione dell'impronta nei report cosi' che si veda almeno CHE il catalogo e' cambiato.
- **La data di riferimento e' un parametro esplicito**, senza valore predefinito nelle Action di aggregazione:
  «oggi» silenzioso renderebbe i report non ripetibili. Il comando `unassigned` usa oggi perche' e' un controllo
  operativo, non un report.

### Consequences

- Good, because lo stesso perimetro alla stessa data da lo stesso risultato prima e dopo un aggiornamento
  (test di non regressione): l'aggiornamento chiude e aggiunge, non riscrive.
- Good, because un export puo' citare l'impronta del catalogo e dire con precisione quale file l'ha prodotto.
- Bad, because senza perimetri reali (#142) l'interrogazione restituisce sempre vuoto e tutti i comuni risultano
  non assegnati.
- Bad, because il catalogo dei comuni non e' ancora storico: la riproducibilita' del catalogo e' parziale.
- Neutral, because `AnswersAggregatedExport` e gli export esistenti non citano ancora la versione: lo fa il
  nuovo export territoriale (#141); modificare gli esistenti cambierebbe colonne gia' consegnate.

### Confirmation

`Modules/Geo/tests/Unit/Actions/Territory/ResolvePerimeterAtDateActionTest.php` (perimetro alla data, giorno del
cambio, non regressione prima/dopo aggiornamento, data non valida, non assegnati) e
`GetComuniCatalogVersionActionTest.php` (impronta diversa per file diversi, meta dichiarato o assente) con righe
e cataloghi SINTETICI. Eseguiti il 2026-12-11 con un runner minimo locale (non Pest): tutti passati. PHPStan
livello 10 e Pint puliti. NON eseguito: Pest vero, `execute()` contro un database (la join tra le due tabelle
non ha un test con database).

## Acceptance Criteria

- [x] `valid_from` e `valid_to` sui livelli e sul pivot comune -> livello (story 051, migrazioni non eseguite)
- [x] Una Action che da il perimetro valido a una data di riferimento; la usa l'aggregazione territoriale (#141)
- [x] Versione del catalogo dichiarata nel file (`.meta.json`, impronta calcolata) e citata nell'export
      territoriale; NON citata negli export esistenti
- [x] Test di non regressione sul perimetro: stessa data, stesso risultato prima e dopo aver chiuso una riga e
      aggiunta un'altra
- [ ] Non regressione sul CATALOGO dei comuni: richiede uno storico che oggi non esiste

## Esito

Il perimetro e' riproducibile alla data; il catalogo no. Parte chiudibile solo quando esistono perimetri reali
e una fonte (data e origine) per il catalogo: la issue resta aperta.
