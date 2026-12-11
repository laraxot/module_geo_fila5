---
status: accepted
date: 2026-12-11
decision-makers: [owner]
---

# ADR — Lookup per chiave: `Get{Entita}By{Chiave}Action`, non `Resolve{Entita}From{Chiave}Action`

## Contesto e problema

Issue #144 (CAP → Comune): creata `ResolveComuneFromCapAction` perché il problema è
"risolvere" un CAP in comune. Ma l'Action fa un lookup diretto: normalizza la chiave
(`execute(string $cap)`), filtra `Comune` per campo `cap`, restituisce la lista. Stesso
prototipo, stesso namespace: `GetCoordinatesByAddressAction::execute(string $address)`.
Censimento monorepo: ~51 `Get*By*Action` (lookup per chiave) contro 22 `Resolve*Action`,
usati per risoluzione da contesto/configurazione (fallback, default, selezione provider,
derivazioni da request/auth), mai per `WHERE campo = chiave`.

## Driver della decisione

- Ricerca per convenzione: chi cerca "il comune dato il CAP" guarda `GetComuneByCap*`, non `Resolve*From*`.
- `Resolve` promette risoluzione di ambiguità/contesto; `From` promette trasformazione da sorgente (es. `GetPropertiesFromMethodsByModelAction`: From = sorgente, By = chiave).
- La classe era untracked e senza caller: rinominare ora costa zero, dopo il wiring sarebbe breaking.

## Alternative considerate

- Tenere `ResolveComuneFromCapAction` (nome del problema #144): respinta, descrive l'intento dell'issue, non la semantica dell'Action.
- `GetComuniByCapAction` (plurale, restituisce Collection): respinta per direttiva owner 2026-12-11 — singolare come il modello `Comune` e gli altri prototipi `Get{Entita}By*` (es. `GetModelClassByModelNameAction`).

## Decisione

Scelta: **`GetComuneByCapAction`** (`Modules\Geo\app\Actions\GetComuneByCapAction`), perché è un lookup per chiave scalare, prototipo `GetCoordinatesByAddressAction`.

Criterio generale: lookup deterministico per chiave → `Get{Entita}By{Chiave}Action`;
risoluzione con fallback/contesto/config → `Resolve*Action`; estrazione/parse da input →
`Get*From*Action` solo se il valore è derivato, non interrogato.

Audit degli altri 21 `Resolve*Action` (AI, Cms, Lang, Media, Tenant, Activity, UI, Quaeris):
nessuno è un lookup `WHERE campo = chiave` — selezioni provider, fallback locale, valori
config con default, path, meta da request, chiavi derivate da auth. Nessun rename: il
criterio si applica alle Action nuove e ai rinomina senza caller, non impone churn su
classi committate con binding attivi.

## Conseguenze

- Positiva: naming allineato al prototipo; `grep GetComuneByCap` ritrova classe, story, backlog, ADR.
- Negativa/debito: il titolo dell'issue/story #144 resta "resolver" (è il nome del problema, non della classe); il wiring di `uniqueIstatCode()` resta decisione aperta (#144 decision-needed invariata).

## Conferma

- `rg ResolveComuneFromCap` in `app/` e `tests/` → 0 occorrenze (solo menzioni storiche in questo ADR e nella story #144).
- `php -l app/Actions/GetComuneByCapAction.php` OK; PHPStan sul file senza errori.
- Corpo dell'Action invariato: rinomina pura (file untracked, nessun caller/test da aggiornare).
