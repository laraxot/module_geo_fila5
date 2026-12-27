# domain-18

Pagina consolidata lossless (cap docs: max 100 .md e 10 sottocartelle ricorsive): ogni sezione riporta il percorso sorgente originale.


---

## Fonte: `docs/wiki/reference/raccolta-storie-e-requisiti-parte-b.md`

---
title: "Geo · Storie e requisiti parte b"
type: reference
qmd: "Geo Storie e requisiti parte b indice delle fonti consolidate"
tags: [wiki, reference, laraxot]
updated: 2026-12-23
---

# Geo · Storie e requisiti parte b

Le sezioni conservano i testi delle fonti elencate. Le indicazioni storiche vanno confrontate con le decisioni e i contratti correnti.

- [performance migration update](#performance-migration-update-5b432c41b4) · `raw/history/performance-migration-update.md`
- [performance optimization](#performance-optimization-895ac7bb78) · `raw/history/performance-optimization.md`
- [performance organizzativa colonne](#performance-organizzativa-colonne-1491957131) · `raw/history/performance-organizzativa-colonne.md`
- [performance organizzativa valutatore id](#performance-organizzativa-valutatore-id-51a0965d86) · `raw/history/performance-organizzativa-valutatore-id.md`
- [php strict types](#php-strict-types-7bf60ecf71) · `raw/history/php-strict-types.md`

<a id="performance-migration-update-5b432c41b4"></a>

## performance migration update

Fonte `raw/history/performance-migration-update.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "performance migration update"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "performance migration update"
issues: []
discussions: []
~~~

</details>




<a id="performance-optimization-895ac7bb78"></a>

## performance optimization

Fonte `raw/history/performance-optimization.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "performance optimization"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "performance optimization"
issues: []
discussions: []
~~~

</details>




<a id="performance-organizzativa-colonne-1491957131"></a>

## performance organizzativa colonne

Fonte `raw/history/performance-organizzativa-colonne.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "performance organizzativa colonne"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "performance organizzativa colonne"
issues: []
discussions: []
~~~

</details>




<a id="performance-organizzativa-valutatore-id-51a0965d86"></a>

## performance organizzativa valutatore id

Fonte `raw/history/performance-organizzativa-valutatore-id.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "performance organizzativa valutatore id"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "performance organizzativa valutatore id"
issues: []
discussions: []
~~~

</details>




<a id="php-strict-types-7bf60ecf71"></a>

## php strict types

Fonte `raw/history/php-strict-types.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "php strict types"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "php strict types"
issues: []
discussions: []
~~~

</details>

# PHP Strict Types Convention

## Regola Generale

Tutti i file PHP del progetto che contengono logica di business DEVONO iniziare con la dichiarazione `declare(strict_types=1);` subito dopo il tag di apertura PHP.

### File che Richiedono strict_types
- Controllers
- Models
- Actions
- Services
- Traits
- Interfaces
- Tests
- Helpers

### File che NON Richiedono strict_types
- File di vista Blade (.blade.php)
- File di configurazione (config/*.php)
- File di routing (routes/*.php)
- File di traduzione (lang/*.php)

## Formato Corretto

```php
<?php

declare(strict_types=1);

namespace Example;
// ... resto del codice
```

## Motivazione

L'uso di `declare(strict_types=1);` offre diversi vantaggi:

1. **Type Safety**: Forza il type checking rigoroso per:
   - Parametri delle funzioni
   - Valori di ritorno delle funzioni
   - Assegnazioni di proprietà tipizzate

2. **Prevenzione Errori**: Aiuta a catturare errori di tipo in fase di sviluppo invece che in runtime

3. **Codice Più Pulito**: Rende esplicite le intenzioni riguardo ai tipi di dati attesi

4. **Migliore Integrazione con Tools**: Facilita l'analisi statica del codice con strumenti come PHPStan

## Implementazione

- Tutti i nuovi file PHP devono includere questa dichiarazione
- I file esistenti devono essere aggiornati per includere questa dichiarazione quando vengono modificati
- La dichiarazione deve essere posizionata immediatamente dopo il tag di apertura PHP e prima di qualsiasi altro codice

## Verifica

È possibile verificare la presenza di questa dichiarazione usando il seguente comando grep:

```bash
find Modules -name "*.php" -type f -exec grep -L "declare(strict_types=1)" {} \;
```

Questo comando mostrerà tutti i file PHP che non hanno la dichiarazione `strict_types`.
