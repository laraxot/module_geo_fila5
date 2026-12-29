---
title: "Geo — manuale utente normale"
type: user-manual
status: active
module: Geo
updated: 2026-12-28
issues: [1337]
---

# Geo — manuale utente normale

Scopo: inserire un indirizzo corretto e vedere un luogo su mappa, senza
conoscere coordinate o provider.

Accesso: dentro i form dell'applicazione ospitante (campo indirizzo,
selettore posizione, mappa), se la base li attiva. Geo non ha un pannello
proprio per l'utente normale e nessun permesso cittadino speciale.

Operazioni:
1. Scrivi l'indirizzo e scegli il suggerimento: comune, CAP e coordinate
   vengono compilati dal geocoding. La ricerca è un'azione esplicita, non
   un autocompletamento implicito a ogni tasto.
2. Se la mappa mostra il segnaposto, spostalo solo se il form lo consente e
   l'indirizzo è impreciso.
3. Controlla comune e CAP proposti prima di salvare.

Privacy: il browser chiama il dominio applicativo (proxy
`/api/geo/tiles/osm/...` e `/api/geo/nominatim/...`), non direttamente
OpenStreetMap: il tuo IP non va a terzi prima del consenso.

Cosa non puoi fare: gestire l'elenco indirizzi/luoghi, cambiare provider
di geocoding, entrare nel pannello admin.

Errori frequenti: indirizzo senza numero civico geocodificato al centro del
comune; CAP che appartiene a un altro comune; ricerca troppo corta
rifiutata senza chiamare il fornitore.

Nessuna schermata qui: le pagine del sito pubblico non sono ancora fotografate. Il manuale utente copre il pannello.

— Enigmista, corsia manuals gruppo A
