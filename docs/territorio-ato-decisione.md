# #142 — Livelli territoriali configurabili (ATO): schema proposto, fonte ufficiale da procurare

> Documento decisionale (batch BMAD B3, 2026-12-11). Nessuna migrazione è stata scritta:
> #145 chiede esplicitamente una tech-spec **prima** delle migrazioni, e senza la fonte
> ufficiale dei perimetri ATO le tabelle resterebbero vuote. Qui schema proposto,
> stato reale e template di richiesta della fonte.

## Stato verificato sul codice e sul fixture (2026-12-11)

- I livelli geografici del modulo sono tre modelli **Sushi** (JSON, nessun DB):
  `Region` (`id`, `name`), `Province` (`region_id`, `id`, `name`), `Locality`
  (`region_id`, `province_id`, `id`, `name`, `postal_code`). Tre livelli fissi, nessun
  tipo di livello, nessun ATO.
- `Locality::getRows()` usa il campo `codice` del JSON come `id`: è il **codice ISTAT
  del comune**. Da questo batch è dichiarato nel docblock del modello
  (`Modules/Geo/app/Models/Locality.php`), dove prima nessuna parte del modulo lo diceva.
- Nel fixture `quaeris_data_test` non esiste tabella territoriale (solo
  `liveuser_geonames_cap`, 0 righe): è un fixture, lo zero non misura la produzione.
- La stringa "ATO" non compare in codice PHP/migrazioni dei moduli (solo nei docs gara).

## Schema proposto (tech-spec minima, da approvare)

```text
territory_levels
  id            bigint PK
  type          varchar(32)   -- 'ATO', 'distretto', 'bacino', ... è un DATO, non una classe
  code          varchar(64)   -- codice ufficiale del livello (fonte dichiarata)
  name          varchar(255)
  source        varchar(255)  -- fonte ufficiale del perimetro (ente + atto/data)
  valid_from    date          -- validità temporale (rimanda a #145, non duplicarla)
  valid_to      date nullable

locality_levels (pivot comune -> livello, più livelli per comune ammessi)
  istat_code    varchar(8)    -- codice ISTAT del comune (Locality.id)
  level_id      bigint FK -> territory_levels.id
  PRIMARY KEY (istat_code, level_id)
```

- Un comune sta in un ATO **e** in una provincia insieme: il pivot è molti-a-molti per
  disegno. Le gerarchie fisse Sushi (regione/provincia) restano comode per gli indirizzi;
  i livelli configurabili sono una tabella relazionale vera, non un quarto modello Sushi.
- **Comune non assegnato = dato visibile**: una query "comuni senza livello di tipo ATO"
  deve poter produrre l'elenco per la bonifica, non un silenzio. Test di accettazione:
  caro un livello e un comune, l'associazione si legge; un comune senza associazione
  compare nella lista dei non assegnati.

## Template — richiesta della fonte ufficiale dei perimetri

Destinatario: Viveracqua / ente competente d'ambito. Oggetto: perimetri ATO e livelli
territoriali per REQ-11.

- [ ] Elenco ufficiale degli ATO competenti (codice, denominazione) con fonte e atto.
- [ ] Mapping comune (codice ISTAT) → ATO, in formato machine-readable (CSV/JSON).
- [ ] Altri livelli richiesti oltre l'ATO (distretti, bacini, perimetri di rendicontazione):
      definizioni, codici, mapping.
- [ ] Data di riferimento del dato e regola di aggiornamento (frequenza, ente emittente).
- [ ] Comuni a cavallo di più ambiti o non assegnati: come trattarli.

## Condizione di completamento

Approvati schema + fonte (anche vuota ma dichiarata: "nessun perimetro disponibile alla
data X") → migrazione, modelli in Geo, test di associazione/non-assegnazione (#145
aggiunge la validità temporale piena). Fino ad allora: `decision-needed` #142, tech-spec #145.

## Addendum 2026-12-15 — schema atterrato (nomi diversi dalla proposta)

Atterrano su `dev` i nomi `territorial_levels` / `territorial_level_members` (non
`territory_levels` / `locality_levels` qui proposti): il pivot è
`comune_code` (codice ISTAT a sei cifre, non chiave esterna verso `Locality` Sushi)
→ `territorial_level_id`, con validità temporale su entrambe le tabelle. La colonna
`source` (fonte ufficiale per riga) e gli unique
`(type, code, valid_from)` / `(territorial_level_id, comune_code, valid_from)` sono
aggiunti dalle migrazioni additive `2026_12_15_000003` e `_000004`. I comuni non
assegnati a un tipo alla data si leggono con `ListUnassignedComuniAction`. Resta
esterno e aperto solo il caricamento dei perimetri ATO reali con fonte dichiarata
(discussione #70): le tabelle nascono vuote.
