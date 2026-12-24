---
document_type: story
title: "STORY — Lo stesso file di perimetri passava o non passava a seconda di come erano ordinate le righe"
status: review
updated: 2026-12-16
module: Geo
qmd: "Geo TerritorialRowsValidator overlapsOther comune_already_in_level_of_type overlaps_other_version import tutto-o-niente ordine righe CSV perimetri ATO"
related:
  - 0062-livelli-territoriali-modelli-migrazioni-e-import-csv.story.md
  - 0053-perimetri-validi-alla-data-e-versione-del-catalogo.story.md
issues:
  - laraxot/module_quaeris_fila5#142
  - laraxot/module_quaeris_fila5#145
---

# Lo stesso file di perimetri passava o non passava a seconda dell'ordine delle righe

## Context and Problem Statement

Spostare un comune da un ATO a un altro e' l'operazione piu' normale che ci sia su un perimetro: si
chiude l'appartenenza vecchia con `valid_to` e se ne apre una nuova dal giorno dopo. Due righe nello
stesso file.

`TerritorialRowsValidator::members()` costruiva la mappa delle appartenenze gia' in tabella e poi
scorreva le righe del file una per una, controllando per ciascuna la sovrapposizione contro quella
mappa. Ma una riga che **riscrive** un'appartenenza gia' esistente aggiornava la mappa solo quando
veniva il suo turno. Quindi:

- chiusura scritta sopra, apertura sotto: quando si controlla l'apertura la mappa contiene gia' il
  periodo chiuso, nessuna sovrapposizione, **file accettato**;
- apertura sopra, chiusura sotto: quando si controlla l'apertura la mappa contiene ancora il periodo
  **vecchio**, aperto e senza fine, quindi sovrapposizione, riga scartata con
  `comune_already_in_level_of_type`.

Misurato il 2026-12-16 eseguendo il validatore in isolamento (classe pura, nessun database):

```
chiusura prima   accettate=2 scartate=[]
apertura prima   accettate=1 scartate=[{"line":3,"reason":"comune_already_in_level_of_type"}]
```

Il danno non e' una riga in meno. `ImportTerritorialLevelsAction::report()` scrive solo se
`$rejected === []`: **una riga scartata ferma tutto il file**. Un perimetro corretto, con la fonte
dichiarata, veniva rifiutato per intero, e il messaggio diceva che un comune era gia' in un livello
di quel tipo — cosa vera solo fino al giorno prima, e proprio per la riga che il file stava
chiudendo. L'unico modo di capirlo era riordinare il foglio e riprovare.

Lo stesso difetto stava su `levels()`, con `overlaps_other_version` al posto dell'altro codice:
chiudere una versione di livello e aprire la successiva funzionava solo in un ordine.

## Decision Drivers

- Un perimetro e' un fatto, non una sequenza: lo stesso insieme di righe deve dare lo stesso esito.
- L'import e' tutto-o-niente per scelta (un perimetro caricato a meta' e' un perimetro sbagliato che
  nessuno vede): proprio per questo un falso scarto costa l'intero file.
- La guardia anti-sovrapposizione non va ammorbidita: e' lei che impedisce di contare due volte un
  comune nella somma dei livelli di un tipo.

## Considered Options

1. **Pre-passata che sostituisce i periodi riscritti dal file** prima di controllare le
   sovrapposizioni.
2. Caricare nella mappa tutte le righe del file e poi controllare: renderebbe l'esito indipendente
   dall'ordine anche fra due righe nuove in conflitto, ma scarterebbe **entrambe** invece della
   seconda, e si perderebbe quale riga segnalare.
3. Ordinare le righe per data prima di validare: non risolve (il conflitto e' fra file e tabella, non
   fra date) e cambia la numerazione delle righe nei messaggi di scarto.

## Decision Outcome

Scelta la 1. Prima del ciclo di validazione, ogni riga del file la cui chiave compare gia' fra le
righe in tabella sostituisce il periodo di quella riga nella mappa. Il controllo di sovrapposizione
lavora quindi sullo stato che la tabella avra' **dopo** l'import, non su quello che aveva prima.

Resta «vince la prima» fra due righe **nuove** dello stesso file che si sovrappongono: quelle non
riscrivono niente, sono il file che contraddice se' stesso, e la seconda va segnalata con il suo
numero di riga perche' chi ha preparato il foglio sappia dove guardare.

La regola e il perche' stanno scritti su `overlapsOther()`, dove vive il confronto.

### Consequences

- Chiudere e riaprire un'appartenenza o una versione di livello passa in qualunque ordine.
- Nessuna sovrapposizione reale diventa accettabile: il periodo sostituito e' quello dichiarato dal
  file, non uno piu' permissivo.
- `memberRecord()` / `levelRecord()` vengono chiamate due volte per riga. Sono funzioni pure senza
  I/O e il file di un perimetro ha l'ordine di grandezza dei comuni di un ambito: il costo non si
  misura, e il prezzo e' una pre-passata leggibile invece di una macchina a due fasi con i rifiuti da
  riordinare per numero di riga.

## Verifica

- `TerritorialRowsValidatorTest`: tre test nuovi — membri nei due ordini, livelli nei due ordini, e
  la guardia che due righe nuove in sovrapposizione restano un errore del file con la riga giusta.
- Scenari eseguiti anche fuori da Pest, istanziando il validatore sul solo autoloader, perche' in
  questo ambiente Pest esce 1 senza stampare niente (story 225): esiti sopra.
- PHPStan sui file toccati: `[OK] No errors`. Pint: `passed`.

## Cosa resta

I perimetri ATO veri e l'atto che li fonda (decisione #70): le tabelle restano vuote. Questa story
riguarda solo il giorno in cui quei dati arriveranno in un CSV.
