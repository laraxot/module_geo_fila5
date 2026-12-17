---
title: "Una sola DTO di posizione: le due copie legacy di LocationDTO ritirate"
status: review
date: 2026-12-15
module: Geo
epic: gara-viveracqua-territorio
issues: [146]
related:
  - ./0110-livelli-territoriali-i-model-che-mancavano.story.md
qmd: "Geo LocationDTO LocationData duplicazione tre copie DataTransferObjects Datas rimozione DRY REQ-12 issue 146"
---

# Una sola DTO di posizione: le due copie legacy di LocationDTO ritirate

Issue: [laraxot/module_quaeris_fila5#146](https://github.com/laraxot/module_quaeris_fila5/issues/146)
(«Il modulo Geo ha due gerarchie e tre copie di LocationDTO», REQ-12), secondo e terzo criterio.
Fase BMAD: implementazione (Dev).

## Context and Problem Statement

Il modulo aveva tre classi per lo stesso valore — una posizione — con campi diversi e due
convenzioni di cartella. Il danno non e' il disordine: e' che un valore che passa da un'Action
all'altra perde campi a seconda della copia che incontra, e nessuno se ne accorge finche' il campo
perduto non serve. La configurabilita' territoriale che REQ-12 chiede si costruisce sopra questo
modulo, e si costruisce peggio su tre tipi che dicono la stessa cosa in tre modi.

## Fatti verificati sul codice

Misurato il 2026-12-15 su `dev`, prima della correzione:

- Le tre classi e i loro campi:
  - `Modules/Geo/app/Datas/LocationData.php` — estende `Spatie\LaravelData\Data`:
    `latitude`, `longitude`, `name`, `address`; ha `toArray()` e `fromArray()`.
  - `Modules/Geo/app/Datas/LocationDTO.php` — `readonly class`:
    `latitude`, `longitude`, `address`, `city`, `country`.
  - `Modules/Geo/app/DataTransferObjects/LocationDTO.php` — `readonly class`:
    `latitude`, `longitude`, `name`, piu' `fromLocationData()` e `toLocationData()`.
- **Chi le usava davvero.** Contati i riferimenti in tutto `Modules/`, fuori dalla definizione:
  - `Datas\LocationData`: **41**, in codice di produzione.
  - `Datas\LocationDTO`: **2**, ed entrambi sono test
    (`tests/Unit/Datas/LocationDTOTest.php`, `tests/Unit/Datas/DatasTest.php:17`).
  - `DataTransferObjects\LocationDTO`: **1**, ed e' un test
    (`tests/Unit/DataTransferObjects/LocationDTOTest.php`).

  Cioe': nessuna delle due copie era usata da una riga di codice di produzione. Erano tenute in vita
  dai propri test — il che e' peggio di non averle, perche' i test facevano credere che servissero.
- La perdita di campi era **scritta in un test e difesa come se fosse giusta**:
  `DataTransferObjects\LocationDTO::toLocationData()` non riporta `address`, e
  `tests/Unit/DataTransferObjects/LocationDTOTest.php:65` asseriva
  `Assert::assertNull($locationData->address)` dopo il giro di andata e ritorno. Un test che
  certifica la perdita del dato invece di segnalarla.
- Il lavoro era gia' stato preparato: `tests/Unit/Datas/Issue146LocationDataCanonicalTest.php`
  esiste, dichiara `LocationData` canonica e ne fissa il contratto. Mancava solo la rimozione.

## Decision Drivers

- `LocationData` e' l'unica con utilizzatori reali: la scelta la fanno i 41 import, non il gusto
- non si aggiungono campi che nessuno legge, nemmeno per «non perdere niente»
- una classe rimossa porta via il suo test: un test per la classe che resta
- il contratto della classe che resta deve essere gia' coperto prima di togliere le altre

## Considered Options

- rimuovere le due copie e portare i chiamanti su `LocationData`
- fonderle, aggiungendo `city` e `country` a `LocationData`
- lasciare tutto e documentare quale usare

## Decision Outcome

Chosen option: **rimuovere le due copie**, senza aggiungere campi.

`city` e `country` esistevano solo su `Datas\LocationDTO`, che nessun codice di produzione
istanziava: nessun dato li attraversa oggi. Portarli su `LocationData` avrebbe significato
aggiungere due proprieta' a una classe con 41 utilizzatori per conservare un'astrazione che non e'
mai stata usata. Quando serviranno si aggiungeranno, con il chiamante che le chiede. La terza
opzione — documentare quale usare — e' la ragione per cui ce n'erano tre.

### Cosa e' stato fatto

- Rimossi `Modules/Geo/app/Datas/LocationDTO.php` e
  `Modules/Geo/app/DataTransferObjects/LocationDTO.php` (con la cartella
  `app/DataTransferObjects/`, che conteneva solo quel file).
- Rimossi i loro due test dedicati, `tests/Unit/Datas/LocationDTOTest.php` e
  `tests/Unit/DataTransferObjects/LocationDTOTest.php`, e con essi l'asserzione che difendeva la
  perdita di `address`.
- `tests/Unit/Datas/DatasTest.php`: il caso `LocationDTO can be instantiated` e' ora
  `LocationData e l unica DTO di posizione`, e oltre a costruire la DTO verifica che le due copie
  **non** esistano piu'. E' la rete che impedisce che tornino: `class_exists()` su un nome ritirato
  e' la forma piu' semplice di «questa strada e' chiusa».
- `tests/Unit/Datas/Issue146LocationDataCanonicalTest.php` resta il contratto della classe che vive.

### Consequences

- Good, because una posizione ha un tipo solo, e un valore che passa fra due Action non puo' piu'
  perdere campi per la strada.
- Good, because `app/DataTransferObjects/` sparisce: resta una convenzione di cartella sola,
  `app/Datas/`.
- Neutral, because `city` e `country` non esistono piu' come concetto nel modulo. Nessun chiamante
  li leggeva; se serviranno, si aggiungono a `LocationData`.
- Bad, because i test non sono stati eseguiti in questo ambiente (vedi sotto): la verifica e'
  statica e sui riferimenti, non una corsa verde.

### Confirmation

- `grep -rn "LocationDTO" --include=*.php --include=*.blade.php --include=*.json Modules Themes app config`,
  escluse le due definizioni e la documentazione: solo i tre test detti sopra. Dopo la rimozione e
  la correzione di `DatasTest.php` non resta nessun riferimento a codice che non esiste.
- `php -l` su `DatasTest.php`: pulito.
- **Non eseguiti: PHPStan e Pest.** Quando ho lavorato, `laravel/vendor/` era vuoto e
  `composer install` non arrivava in fondo (il proxy di rete rifiuta con 403
  `codeload.github.com`, da cui composer scarica gli archivi dei pacchetti GitHub; l'installazione
  dai sorgenti e' lenta ed e' in corso al centro). «Non verificato» e non «verde»: i quality gate
  li lancia il coordinatore quando l'ambiente e' pronto.

## Blocker

Il primo criterio di #146 — una sola gerarchia territoriale, l'altra dichiarata morta e rimossa con
le sue migrazioni — **non** e' stato toccato qui, ed e' il piu' pesante dei tre: `states`,
`counties`, `places`, `place_types`, `locations`, `addresses`, `geonames_cap` da una parte, i
modelli Sushi dall'altra. Va deciso insieme al destino di `geonames_cap` (#144) e non si fa con una
rimozione a vista.
