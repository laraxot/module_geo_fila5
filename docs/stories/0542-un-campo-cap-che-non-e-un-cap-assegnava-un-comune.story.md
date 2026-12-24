---
document_type: story
title: "STORY — Un campo CAP che non conteneva un CAP assegnava comunque un comune, con la fonte dichiarata"
status: review
updated: 2026-12-16
module: Geo
qmd: "Geo GetComuneByCapAction normalizeCap capTokens CAP cinque cifre isolate istat_code_outcome not_found copertura ISTAT gara"
related:
  - 0041-issue-144-cap-comune-resolver.story.md
issues:
  - laraxot/module_quaeris_fila5#144
  - laraxot/module_quaeris_fila5#138
---

# Un campo CAP che non conteneva un CAP assegnava comunque un comune

## Context and Problem Statement

`GetComuneByCapAction::normalizeCap()` prendeva le **prime cinque cifre** di qualunque sequenza
numerica trovata nell'input: `preg_replace('/\D+/', '', $cap)` e poi `substr(..., 0, 5)`.

Misurato il 2026-12-16 riproducendo la funzione in isolamento:

| input | prime cinque cifre | gruppo isolato di cinque cifre |
|---|---|---|
| `20091` | `20091` | `20091` |
| ` IT-20091 ` | `20091` | `20091` |
| `200911` | `20091` | nessuno |
| `20091/20100` | `20091` | nessuno (due) |
| `Via Roma 12, 35031` | `12350` | `35031` |

Le ultime tre righe sono il guasto. `200911` — una cifra di troppo battuta a mano — diventava
`20091` in silenzio. `Via Roma 12, 35031` — un indirizzo finito nel campo CAP, cosa che succede in
un import da CRM — diventava `12350`, che e' un CAP vero di un altro comune a centinaia di
chilometri. In nessuno dei due casi l'esito era `not_found`: era `unique`, con
`istat_code_source` valorizzato, cioe' un comune assegnato **con la fonte dichiarata**.

Il percorso dell'indirizzo testuale era gia' severo: `classifyAddress()` cerca
`(?<!\d)(\d{5})(?!\d)`, cioe' un gruppo di cinque cifre non attaccato ad altre cifre, e con due CAP
distinti risponde `ambiguous`. Le due strade dicevano cose diverse sullo stesso dato.

Perche' importa oltre il singolo contatto: `GetContactIstatClassificationAction` chiama
`classify($cap, $comuneNome, $indirizzo)` ogni volta che il campo CAP non e' nullo, e da li' escono
`istat_code` e `istat_code_outcome`, che sono i numeri con cui si dichiara la copertura territoriale
in gara (#138). Una copertura dichiarata su codici sbagliati e' peggio di una copertura bassa:
quella si vede.

## Decision Drivers

- «Un valore non riconosciuto resta visibile come non classificato, non silenziosamente nullo» —
  e tanto meno silenziosamente **sbagliato**.
- Un CAP e' un CAP: cinque cifre, non le prime cinque di qualcosa.
- Una sola definizione di «qui dentro c'e' un CAP», valida sia per il campo CAP sia per
  l'indirizzo.

## Considered Options

1. **Una sola regola, quella gia' severa di `classifyAddress()`**: il CAP e' il gruppo isolato di
   cinque cifre, e se ce n'e' piu' d'uno o nessuno non si assegna niente.
2. Pretendere che il campo contenga **solo** cinque cifre: rifiuterebbe ` IT-20091 ` e
   `20091 Bresso`, che oggi si risolvono e sono scritture legittime, e romperebbe un test esistente
   sulla normalizzazione del rumore.
3. Lasciare il troncamento e segnalare a valle: il dato sbagliato sarebbe gia' stato scritto nel
   contatto con una fonte, e a valle non si distingue piu' da uno giusto.

## Decision Outcome

Scelta la 1. `normalizeCap()` usa ora `capTokens()`, estratta da `classifyAddress()` e condivisa
dalle due strade: restituisce i gruppi distinti di cinque cifre isolate, e il campo CAP si risolve
se e solo se ce n'e' esattamente uno. `classifyAddress()` chiama la stessa funzione, quindi la
regola e' scritta una volta sola.

### Consequences

- `20091 Bresso`, ` IT-20091 `, `CAP 20091 (MI)` e `Via Roma 12, 20091` si risolvono (il primo e il
  secondo gia' prima, il quarto **adesso**: prima dava `12200`).
- `200911`, `020091`, `1220091`, `20091/20100` diventano `not_found`: nessun codice, esito visibile,
  risoluzione manuale possibile con `AssignContactIstatCodeManuallyAction`.
- La copertura ISTAT dichiarata puo' **scendere** rispetto a prima su dati reali. E' il punto: i
  codici che spariscono sono quelli che non avrebbero dovuto esserci.

## Verifica

- Due test nuovi in `GetComuneByCapActionTest`: il campo che non contiene un CAP resta non
  classificato; il CAP si legge come gruppo isolato anche dentro altro testo.
- Nessun test esistente cambia esito: gli input gia' coperti (`''`, `abc`, `201`, ` IT-20091 `,
  `20091`, `20100`, `99999`, `09120`, `26834`) danno lo stesso risultato di prima, verificato
  riproducendo le due normalizzazioni a confronto.
- PHPStan sui file toccati: `[OK] No errors`. Pint: `passed`. Pest in questo ambiente esce 1 senza
  stampare niente (story 225), quindi non e' stato eseguito.

## Cosa resta

La ricognizione su quali `attribute_*` portino oggi un dato territoriale per ciascun gestore resta
un'operazione sui dati di produzione (#138, #143): qui si e' solo tolto un modo di sbagliarla.
