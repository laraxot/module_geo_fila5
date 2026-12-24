---
title: "Lookup per chiave: `Get{Entita}By{Chiave}Action`, non `Resolve{Entita}From{Chiave}Action`"
status: "accepted"
date: 2026-12-11
decision-makers: [owner]
qmd: "ADR 0008 get by vs resolve naming quaeris"
---

# ADR — Lookup per chiave: `Get{Entita}By{Chiave}Action`, non `Resolve{Entita}From{Chiave}Action`

## Context and Problem Statement

Decisioni tecniche registrate il 2026-12-11: il testo originale e' conservato sotto Decision Outcome.

## Decision Drivers

- Ricerca per convenzione: chi cerca "il comune dato il CAP" guarda `GetComuneByCap*`, non `Resolve*From*`.
- `Resolve` promette risoluzione di ambiguità/contesto; `From` promette trasformazione da sorgente (es. `GetPropertiesFromMethodsByModelAction`: From = sorgente, By = chiave).
- La classe era untracked e senza caller: rinominare ora costa zero, dopo il wiring sarebbe breaking.

## Considered Options

- Tenere `ResolveComuneFromCapAction` (nome del problema #144): respinta, descrive l'intento dell'issue, non la semantica dell'Action.
- `GetComuniByCapAction` (plurale, restituisce Collection): respinta per direttiva owner 2026-12-11 — singolare come il modello `Comune` e gli altri prototipi `Get{Entita}By*` (es. `GetModelClassByModelNameAction`).

## Decision Outcome

Chosen option: "le decisioni elencate di seguito", because ogni voce dichiara la scelta adottata e il testo originale e' conservato senza modifiche.

Scelta: **`GetComuneByCapAction`** (`Modules\Geo\app\Actions\GetComuneByCapAction`), perché è un lookup per chiave scalare, prototipo `GetCoordinatesByAddressAction`.

Criterio generale: lookup deterministico per chiave → `Get{Entita}By{Chiave}Action`;
ogni altra lettura o derivazione (fallback, contesto, config) → `Get*Action`, mai `Resolve*` (ADR Xot 0016); estrazione/parse da input →
`Get*From*Action` solo se il valore è derivato, non interrogato.

Audit degli altri 21 `Resolve*Action` (AI, Cms, Lang, Media, Tenant, Activity, UI, Quaeris):
nessuno è un lookup `WHERE campo = chiave`. Questa versione dell'ADR ne concludeva «nessun
rename» e teneva `Resolve*` per le risoluzioni da contesto: **superato**, vedi
«Correzione 2026-12-11» in fondo.

### Contesto e problema

Issue #144 (CAP → Comune): creata `ResolveComuneFromCapAction` perché il problema è
"risolvere" un CAP in comune. Ma l'Action fa un lookup diretto: normalizza la chiave
(`execute(string $cap)`), filtra `Comune` per campo `cap`, restituisce la lista. Stesso
prototipo, stesso namespace: `GetCoordinatesByAddressAction::execute(string $address)`.
Censimento monorepo: ~51 `Get*By*Action` (lookup per chiave) contro 22 `Resolve*Action`,
usati per risoluzione da contesto/configurazione (fallback, default, selezione provider,
derivazioni da request/auth), mai per `WHERE campo = chiave`.

### Correzione 2026-12-11 (issue #320)

Il criterio sopra ammetteva `Resolve*Action` per le risoluzioni da contesto. Non e' consentito:
l'[ADR Xot 0016](../../../Xot/docs/adr/0016-action-names-get-not-resolve.md) (2026-11-25) vieta
`Resolve*` per **ogni** Action e `Resolves*` per trait e concern, e prevale su questo ADR in tutto il
monorepo. La decisione qui presa (`GetComuneByCapAction`) resta valida; il criterio generale e' quello
dell'ADR Xot 0016, piu' `Get{Entita}By{Chiave}Action` per i lookup per chiave scalare.

Le classi `Resolve*Action` che qui si lasciavano in pace non erano "usate per risoluzioni da contesto":
erano rimaste su `dev` perche' il commit `fcacb90d63` (2026-11-30) le aveva **copiate** in `Get*` invece
di spostarle. Il 2026-12-11 le 25 classi ancora presenti (8 con il gemello `Get*` duplicato) sono state
spostate o tolte, e il test guardia di Xot e' stato esteso a trait e concern.

### Consequences

- Positiva: naming allineato al prototipo; `grep GetComuneByCap` ritrova classe, story, backlog, ADR.
- Negativa/debito: il titolo dell'issue/story #144 resta "resolver" (è il nome del problema, non della classe); il wiring di `uniqueIstatCode()` resta decisione aperta (#144 decision-needed invariata).

### Confirmation

- `rg ResolveComuneFromCap` in `app/` e `tests/` → 0 occorrenze (solo menzioni storiche in questo ADR e nella story #144).
- `php -l app/Actions/GetComuneByCapAction.php` OK; PHPStan sul file senza errori.
- Corpo dell'Action invariato: rinomina pura (file untracked, nessun caller/test da aggiornare).
