---
type: contract
status: accepted
action: Modules\Geo\Actions\Geolocation\RecordGeolocationReportAction
created: 2026-12-09
updated: 2026-12-10
---

# Esito anonimo di una richiesta di posizione — contratto comportamentale

Classe o superficie: `Modules\Geo\Actions\Geolocation\RecordGeolocationReportAction`, esposta da
`POST /api/geo/location-reports` (`GeolocationReportController`, gruppo `api`, `throttle:20,1`).
Riferimento nel codice: `@see ../../../docs/contracts/record-geolocation-report-action.md`.
Perche': [ADR 0006](../adr/0006-mobile-geolocation-strategy.md), punto «sapere quali telefoni falliscono».

## Input

- Corpo JSON mandato da `reportLocationOutcome()` (`geolocation-strategy.js`): `outcome` (`precise`, `approximate`,
  `error`), `error_code` (1-3), `accuracy` (metri), `stage` (`fast`, `precise`, `refine`), `permission` (`granted`,
  `prompt`, `denied`, `unknown`), `duration_ms` (0-120000), `in_app`, `native`, `explicit` (booleani).
- Gli elenchi ammessi sono backed enum (ADR Xot 0053): `GeolocationOutcomeEnum`, `GeolocationStageEnum`,
  `GeolocationPermissionEnum` in `app/Enums/`. Nel log va il valore stringa (`->value`), identico a prima; etichette in
  `lang/{it,en,de,es,fr,pl}/geolocation_*_enum.php`, verificate da `tests/Unit/Enums/GeolocationReportEnumsTest.php`.
- User agent dall'intestazione della richiesta.
- Qualsiasi altro campo (anche coordinate) viene ignorato.

## Output

- La riga scritta (array), oppure `null` se `outcome` non e' riconoscibile (niente scritto).
- HTTP: sempre `204` senza corpo.

## Invarianti

| ID | Regola | Verifica |
|---|---|---|
| `GEO-REPORT-INV-1` | Mai coordinate, IP o utente nel log: solo i campi elencati. | `GeolocationReportTest` «scrive nel log…» |
| `GEO-REPORT-INV-2` | Valori fuori elenco o fuori limite diventano `null` o `false`; user agent al massimo 300 caratteri. | «ignora un esito sconosciuto…» |
| `GEO-REPORT-INV-3` | Precisione arrotondata a due cifre significative sopra 100 m; `error_code` solo con `outcome = error`. | «tiene il codice d'errore…» |

## Effetti collaterali

- Una riga `info` `geo.location_report` nel canale di log predefinito.

## Errori

- Nessuna eccezione verso il chiamante: input sbagliato → niente scritto, risposta comunque `204`.
- Oltre 20 richieste al minuto dallo stesso IP: `429` (throttle), la pagina lo ignora.

## Non fa

- Non salva su database, non aggrega, non manda nulla a servizi esterni.
- Non registra l'IP (il log di Laravel non lo aggiunge; il throttle lo usa solo in cache, per un minuto).

## Come leggere i dati

```bash
grep 'geo.location_report' storage/logs/laravel*.log | grep '"outcome":"error"'
```
