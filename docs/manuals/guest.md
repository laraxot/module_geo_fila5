# Geo — manuale ospite (guest, senza login)

Non hai una schermata Geo autonoma. Interagisci solo se la base
ospitante espone al pubblico un form con campo indirizzo, selettore
posizione o una mappa: in quel caso scrivi l'indirizzo, scegli il
suggerimento e controlla comune/CAP proposti prima di inviare il form,
come l'utente normale ([user.md](user.md)).

## Cosa non puoi fare

Gestire indirizzi o luoghi, cambiare provider di geocoding, entrare
nel pannello admin ([admin.md](admin.md)). Se la base non espone campi
Geo pubblici, con questo modulo non interagisci affatto: dirlo è il
manuale onesto, nessuna funzione inventata.

## Screenshot

Reali in repo: nessuno Geo (solo `assets/front-office-home.png`,
superficie condivisa, non prova del modulo). Da catturare, solo se la
base espone la superficie pubblica:

| File da produrre | Ruolo | Schermata | Dati | Deve vedersi |
|---|---|---|---|---|
| `assets/geo-address-field-guest.webp` | Ospite, senza login | Form pubblico con campo indirizzo | Indirizzo di esempio | Suggerimenti con comune/CAP |
| `assets/geo-public-map-guest.webp` | Ospite | Mappa pubblica della base, se esiste | Luoghi sintetici | Segnaposti/cluster |

Indice manuali: [README.md](README.md).
