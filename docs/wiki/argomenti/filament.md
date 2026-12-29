---
title: "Geo · Filament"
type: reference
status: active
created: 2026-12-24
updated: 2026-12-24
tags: [wiki, geo, filament]
qmd: "Geo Filament"
---

# Geo · Filament

Note del modulo su questo argomento. Ogni sezione vale alla data scritta nei metadati della sua fonte: prima di applicarla va confrontata con il codice, le decisioni in `docs/adr/` e i contratti.

- [Filament Blueprint — Geo](#filament-blueprint-82c6c23695) · `bmad/filament-blueprint.md` · stato active

<a id="filament-blueprint-82c6c23695"></a>

## Filament Blueprint — Geo

Fonte `bmad/filament-blueprint.md` · stato active

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Filament Blueprint — Geo"
type: filament-blueprint
status: active
module: Geo
created: 2026-10-16
updated: 2026-10-20
tags: [bmad, filament, blueprint, geo]
qmd: "filament blueprint geo xotbase resource widget"
related:
  - ../bmad-planning.md
  - ../bmad-brainstorming.md
~~~

</details>

Contratto Filament del modulo **Geo**: chrome BO e/o widget FO senza violare
i confini di dominio.

#### Regole non negoziabili

1. Estendere solo `XotBaseResource` / `XotBaseWidget` / basi Xot — mai classi Filament dirette.
2. Nessun `->label()` hardcoded: chiavi in `lang/<locale>/` del modulo.
3. Business logic nelle Actions del modulo, non nei form hooks grassi.
4. FO: widget montati esplicitamente; non abusare `discoverWidgets` per chrome.

#### Resource / widget

- `AddressResource`
- `LocationResource`

#### Form / Table / Infolist

Preferire triad schema dedicati (`*Form`, `*Table`, `*Infolist`) quando la Resource
cresce oltre pochi campi. Enum tipizzati al posto di option array.

#### Policy e tenant

Ogni query Filament rispetta tenant + policy del modello owner. Nessun elenco
cross-tenant per comodita admin.

#### PHPStan

Actions al posto di `*Service` (cartella assente): errori statici si risolvono su `app/Actions/` e test, mai ricreando Service. Gate unico e ordine permanente: [phpstan-modules-zero-standing-order](../../../../Xot/docs/wiki/reference/raccolta-verifiche.md#phpstan-modules-zero-standing-order-470eb105ab).

#### Related

- Planning: [bmad-planning.md](../reference/raccolta-storie-e-requisiti.md#bmad-planning-225477bf64)
- Brainstorming: [bmad-brainstorming.md](../reference/raccolta-storie-e-requisiti.md#bmad-brainstorming-e796c49dcf)
