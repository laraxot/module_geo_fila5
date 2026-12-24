# Geo — manuale utente normale

Scopo: inserire un indirizzo corretto e vedere un luogo su mappa,
senza conoscere coordinate o provider.

Accesso: dentro i form dell'applicazione ospitante (campo indirizzo
con autocomplete, selettore posizione, mappa), se la base li attiva.

Operazioni:
1. Scrivi l'indirizzo e scegli il suggerimento: comune, CAP e
   coordinate vengono compilati dal geocoding.
2. Se la mappa mostra il segnaposto, spostalo solo se il form lo
   consente e l'indirizzo è impreciso.
3. Controlla comune e CAP proposti prima di salvare.

Cosa non puoi fare: gestire l'elenco indirizzi/luoghi, cambiare
provider di geocoding, entrare nel pannello admin.

Errori frequenti: indirizzo senza numero civico geocodificato al
centro del comune; CAP che appartiene a un altro comune.

Screenshot da catturare: campo indirizzo con suggerimenti aperti
(utente normale, form ospitante con indirizzo di esempio);
mappa con segnaposto in form (stesso ruolo e dati).
