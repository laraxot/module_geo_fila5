# Geo — manuale utente normale

Scopo: inserire un indirizzo corretto e vedere un luogo su mappa,
senza conoscere coordinate o provider.

Accesso: dentro i form dell'applicazione ospitante (campo indirizzo
con autocomplete, selettore posizione, mappa), se la base li attiva.
Non hai un pannello Geo proprio.

## Operazioni

1. Scrivi l'indirizzo e scegli il suggerimento: comune, CAP e
   coordinate vengono compilati dal geocoding.
2. Se la mappa mostra il segnaposto, spostalo solo se il form lo
   consente e l'indirizzo è impreciso.
3. Controlla comune e CAP proposti prima di salvare.

## Cosa non puoi fare

Gestire l'elenco indirizzi/luoghi, cambiare provider di geocoding,
entrare nel pannello admin. Se il form ospitante non espone campi
Geo, con questo modulo non interagisci affatto.

## Errori frequenti

Indirizzo senza numero civico geocodificato al centro del comune;
CAP che appartiene a un altro comune.

## Screenshot

Nessuno reale in repo. Da catturare:
`assets/geo-address-field-autocomplete.webp` e
`assets/geo-address-map-pin.webp` (tabella in [README.md](README.md)).
