# Manuali Geo — indice

Scopo: indirizzi, comuni, coordinate, geocoding multi-provider,
distanze, cluster e mappe per gli altri moduli. Pannello Filament
con AddressResource e LocationResource e pagine mappa.

Tipi di utente:
- Utente normale: usa campi indirizzo e mappe dentro le schermate
  dell'applicazione ospitante, non ha un pannello Geo proprio.
  Vedi [user.md](user.md).
- Admin: gestisce indirizzi e luoghi, verifica mappe e impostazioni.
  Vedi [admin.md](admin.md).
- Superadmin: nessuna funzione aggiuntiva nel modulo.
  Vedi [superadmin.md](superadmin.md).

Accesso: il modulo non definisce ruoli propri nel codice verificato
(nessuna cartella `app/Policies`, nessun riferimento a superadmin):
chi entra nel pannello `admin` lo decide la base ospitante con il
modulo User. Admin e superadmin qui sono quindi i ruoli della base,
non permessi inventati dal modulo.

Screenshot: in repo esiste solo `docs/manuals/assets/front-office-home.png`,
superficie condivisa e non una schermata Geo: non usarla come prova
del modulo. Elenco da catturare nei manuali.
