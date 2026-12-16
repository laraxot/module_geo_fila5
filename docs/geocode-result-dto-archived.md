---
title: GeocodeResultDto archiviato — duplicato di AddressData/GeoData
type: decision
tags: [datas, dto, archive, duplicate]
created: 2026-07-14
---

# GeocodeResultDto archiviato

`laravel/app/DTOs/GeocodeResultDto.php` (root, zero utilizzatori) duplicava
funzionalità già coperta da `Modules\Geo\Datas\AddressData` (lat/lng, country,
`getFormattedAddress()`) e `Modules\Geo\Datas\GeoData`.

## Azione

Spostato e rinominato in
`Modules/Geo/app/Datas/GeocodeResultDto.php.old` (suffisso `.old`, non
cancellato — regola repo-wide: mai `rm` su file superati, solo rinomina).

## Perché non ricreato come Data class attivo

YAGNI/ponytail: creare `GeocodeResultData` sarebbe un doppione immediato di
`AddressData`. Se in futuro serve un value object dedicato al risultato grezzo
di un provider di geocoding (prima della normalizzazione in `AddressData`),
usare quello come base — non reintrodurre questo file.

## Nota debiti correlati (non risolti in questa sessione)

Trovati altri duplicati nello stesso modulo, da analizzare separatamente
(richiede tracciare gli usage uno per uno prima di consolidare):
- ~~`Modules/Geo/app/Datas/LocationDTO.php`~~ **rimossa il 2026-12-15**
  (laraxot/module_quaeris_fila5#146): nessun codice di produzione la istanziava, solo i suoi test.
- ~~`Modules/Geo/app/datatransferobjects/LocationDTO.php` (cartella minuscola, altra violazione)~~
  non esiste piu' al 2026-12-15: resta una sola cartella, `app/Datas/`.
- ~~`Modules/Geo/app/DataTransferObjects/LocationDTO.php`~~ **rimossa il 2026-12-15**, con la
  cartella, che conteneva solo quel file. La DTO di posizione canonica e'
  `Modules/Geo/app/Datas/LocationData.php`; il suo contratto sta in
  `tests/Unit/Datas/Issue146LocationDataCanonicalTest.php`.
- `Modules/Geo/app/Datas/ElevationResultDTO.php` e `Modules/Geo/app/Datas/Elevation/ElevationResultDTO.php`
  — **ancora da consolidare.**

Vedi `docs/chat/dtos-to-datas-cleanup-2026-07-14.md` per il tracking.
