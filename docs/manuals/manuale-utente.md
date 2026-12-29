---
created: 2026-11-23
title: "Manuale utente — Pannello Geo"
document_type: guide
type: user-manual
status: active
module: Geo
updated: 2026-12-28
qmd: "manuale utente geo pannello admin indirizzi localita mappa coordinate impostazioni"
---

# Manuale utente — Pannello Geo

Questo manuale descrive il pannello del modulo **Geo**, su `/geo/admin`. Ogni schermata è una cattura reale, con data e
rotta nella didascalia e la sua impronta in `screenshots.json`.

## Scopo

Il pannello serve a tenere in ordine **indirizzi** e **località** (luoghi con latitudine e longitudine) usati dalle
mappe dell'applicazione. Il modulo fornisce anche mappe e ricerca di indirizzi agli altri moduli. Non assegna ruoli.

## Accesso

1. Apri `/geo/admin/login`.
2. Scrivi **Email** e **Password**. **Mostra password** fa vedere quello che scrivi.
3. Spunta **Ricordami** solo su un computer tuo.
4. Premi **Accedi**.

Se non ricordi la password, premi **Hai smarrito la password?**.

![Pagina di accesso al pannello Geo](assets/geo-admin-login.webp)

*Figura: pagina di accesso al pannello Geo — schermata reale del 28 dicembre 2026 (`/geo/admin/login`), istanza di prova con
dati sintetici; manifesto `screenshots.json`.*

## Dashboard

Rotta: `/geo/admin`. Mostra la **Mappa dei luoghi**: sopra la mappa ci sono il numero di elementi, punti e zone e le
categorie. I punti vicini sono raggruppati in un cerchio con il loro numero. **+** e **−** cambiano lo zoom, il
pulsante a strati cambia cosa si vede.

![Dashboard del pannello Geo con la mappa dei luoghi](assets/geo-admin-dashboard.webp)

*Figura: dashboard del pannello Geo con la mappa dei luoghi — schermata reale del 28 dicembre 2026 (`/geo/admin`), istanza di prova con
dati sintetici (sfondo grigio: la rete di prova non raggiunge OpenStreetMap); manifesto `screenshots.json`.*

I punti vengono da un file di esempio del modulo (`resources/data/geo-map-widget.geojson`), non dagli indirizzi
inseriti. Se lo sfondo è grigio, il server dell'applicazione non raggiunge OpenStreetMap (il browser non lo contatta mai
direttamente): i punti restano visibili.

Ogni elenco funziona allo stesso modo: **Cerca** filtra le righe, l'occhio apre il dettaglio, la matita la modifica, il
cestino elimina. I pulsanti compaiono solo se hai il permesso.

## Indirizzi

Rotta: `/geo/admin/addresses`. Colonne: **Nome indirizzo**, **Via**, **Comune**, **Frazione / area**, **Provincia**,
**CAP**, **Tipo**, **Indirizzo principale**. Con **Filtra** scegli il tipo o solo gli indirizzi principali.

![Elenco degli indirizzi](assets/geo-admin-addresses.webp)

*Figura: elenco degli indirizzi — schermata reale del 28 dicembre 2026 (`/geo/admin/addresses`), istanza di prova con
dati sintetici; manifesto `screenshots.json`.*

### Creare un indirizzo

1. Premi **Crea indirizzo**.
2. Se vuoi, scrivi il **Nome** e accendi **Indirizzo principale**.
3. Scegli la **Regione**, poi la **Provincia**, poi **Comune** e **CAP**. Ogni campo si sblocca dopo quello prima.
4. Scrivi **Via o piazza** e **Numero civico**. Solo il nome e il numero civico sono facoltativi.
5. Premi **Salva**.

![Modulo per creare un indirizzo](assets/geo-admin-addresses-create.webp)

*Figura: modulo per creare un indirizzo — schermata reale del 28 dicembre 2026 (`/geo/admin/addresses/create`), istanza di prova con
dati sintetici; manifesto `screenshots.json`.*

Se cambi regione o provincia, i campi che ne dipendono si svuotano: riscegli comune e CAP.

### Vedere e correggere un indirizzo

L'occhio apre il dettaglio con dati principali, indirizzo e posizione. Da lì **Modifica** apre il modulo e **Indietro**
torna all'elenco.

Se un indirizzo finisce nel posto sbagliato sulla mappa:

1. Controlla in ordine regione, provincia, località e CAP. Se cambi la località, scegli di nuovo il CAP.
2. Aggiungi il numero civico se manca: senza, il segnaposto può fermarsi al centro del comune.
3. Salva e ricontrolla. L'indirizzo scritto deve bastare anche a chi non può usare la mappa.

![Dettaglio di un indirizzo con posizione](assets/geo-admin-addresses-view.webp)

*Figura: dettaglio di un indirizzo con posizione — schermata reale del 28 dicembre 2026 (`/geo/admin/addresses/{id}`), istanza di prova con
dati sintetici; manifesto `screenshots.json`.*

## Località

Rotta: `/geo/admin/locations`. Colonne: **Nome**, **Città**, **Indirizzo completo**, **Creata il**. L'ID è nascosto: si
accende dal pulsante delle colonne.

![Elenco delle località](assets/geo-admin-locations.webp)

*Figura: elenco delle località — schermata reale del 28 dicembre 2026 (`/geo/admin/locations`), istanza di prova con
dati sintetici; manifesto `screenshots.json`.*

1. Premi **Crea località**.
2. Scrivi **Nome**, **Latitudine** e **Longitudine**: sono obbligatori.
3. Se vuoi, compila via, città, stato o regione, CAP e indirizzo completo.
4. Premi **Salva**.

![Modulo per creare una località](assets/geo-admin-locations-create.webp)

*Figura: modulo per creare una località — schermata reale del 28 dicembre 2026 (`/geo/admin/locations/create`), istanza di prova con
dati sintetici; manifesto `screenshots.json`.*

Attenzione a non scambiare latitudine e longitudine: in Italia la latitudine è fra 35 e 47, la longitudine fra 6 e 19.

## Coordinate GPS e Mappa OSM

- **Coordinate GPS** (`/geo/admin/lat-lng`) legge la posizione del dispositivo. Il browser chiede il permesso; se lo
  neghi compare «Permesso negato: consenti l'accesso alla posizione nelle impostazioni del browser e ricarica la
  pagina.» Serve una connessione `https://`. Nella prova si è visto solo il caso del permesso negato.
- **Mappa OSM** (`/geo/admin/o-s-m-map`) è una pagina di prova: c'è solo in ambiente locale, con la stessa mappa della
  dashboard.

## Impostazioni

Rotta: `/geo/admin/setting`. Solo per il **super-admin**. Nell'ambiente locale mostra l'interruttore **Debugbar attiva**
e il campo **Google Maps API key**. Fuori dall'ambiente locale questo riquadro non compare e le chiavi si cambiano sul
server. Non fotografare mai una chiave vera.

![Impostazioni del modulo Geo in ambiente locale, con la chiave vuota](assets/geo-admin-setting.webp)

*Figura: impostazioni del modulo Geo in ambiente locale, con la chiave vuota — schermata reale del 28 dicembre 2026 (`/geo/admin/setting`), istanza di prova con
dati sintetici; manifesto `screenshots.json`.*

## Attori e capacità effettive

| Attore | Dominio | Capacità verificata |
| --- | --- | --- |
| Ospite | Cittadino/front office | Usa mappe e geocodifica tramite il dominio applicativo, se il layout e la configurazione li attivano. |
| Utente autenticato | Cittadino/front office | Come l'ospite per le capacità Geo esposte; non è dichiarato un permesso cittadino speciale. |
| Gruppo/ruolo con permessi | Backoffice | Gestisce i modelli con permessi `address.*`, `location.*` e analoghi permessi specifici del modello. |
| `geo::admin` | Backoffice | Bypass delle policy Geo. |
| `super-admin` | Backoffice | Bypass delle policy Geo. |
| Operatore/moderatore | — | N/A: nessun ruolo di questo nome è dichiarato dal modulo. |

## Come lavora fuori dal pannello

### Front office cittadino

Il browser richiede al dominio applicativo i tile
`/api/geo/tiles/osm/{z}/{x}/{y}.png` e la ricerca o il reverse geocoding su
`/api/geo/nominatim/{search,reverse}`. Le route sono API senza sessione; la
ricerca è un'azione esplicita, non un'autocompletamento implicito. Il layout
deve dichiarare gli URL `data-geo-tile-url` e `data-geo-nominatim-url`; il
proxy Nominatim può essere disattivato dalla configurazione.

### Backoffice geografico

Per un modello Geo il controllo passa dalla policy: `super-admin` o
`geo::admin` bypassano; altrimenti servono i permessi dell'oggetto e
dell'abilità, per esempio `address.viewAny`, `address.view`, `address.create`,
`address.update`, `address.delete` e relativi restore/forceDelete.

## Prerequisiti e limiti

- Il proxy deve essere caricato dal `GeoServiceProvider`; le route non
  richiedono cookie o sessione.
- Tile: throttling dichiarato `1200/minuto`; Nominatim: `30/minuto` per
  route, validazione dei parametri e limite globale di una richiesta al
  secondo verso il fornitore.
- Query troppo corte, coordinate fuori intervallo ed endpoint non ammessi
  sono rifiutati senza chiamare Nominatim; il servizio disabilitato risponde
  `503`.
- La capacità del widget Filament `OSMMapWidget` non è attribuita ai cittadini:
  la fonte lo indica disabilitato per compatibilità Filament 4.
- N/A: Geo non definisce autenticazione cittadina, ruoli PA o gestione del
  consenso; il suo proxy è una capacità tecnica utilizzabile dal front office.

## Riferimenti verificabili

- `routes/api.php:21-38` — route, middleware/throttle e controller proxy.
- `app/Providers/GeoServiceProvider.php:26-34` — registrazione del provider
  di route Geo.
- `app/Models/Policies/GeoBasePolicy.php:10-27` — bypass di ruolo.
- `app/Models/Policies/AddressPolicy.php:13-67` e
  `app/Models/Policies/LocationPolicy.php:13-67` — permessi effettivi.
- `docs/adr/osm-proxy-tile-nominatim.md:31-43` — contratto front office,
  privacy e configurazione.
- `tests/Feature/OsmProxyTest.php:48-60,105-149` — proxy, cache, limiti e
  disattivazione verificati.

## Configurazione

Chiavi e leve stanno in `config/config.php` del modulo, valori da ambiente
server (mai in questo manuale): `api_keys.*` (provider mappe),
`driver`/`GEO_DRIVER` (default `google_maps`, fallback photon, nominatim,
bing_maps, here, mapbox, opencage), `google_maps.language/region`
(`it`/`IT`), `comuni_json_path` (null = catalogo versionato
`resources/json/comuni-istat.json`), `territory_perimeters` (tipi default
ato/distretto/bacino/perimetro_rendicontazione, fonte obbligatoria),
`cache` (TTL 86400s), `map.default_view` (Italia 42.5/12.5 zoom 6, env
`GEO_MAP_DEFAULT_*`), `osm_proxy` (contatto `GEO_OSM_CONTACT`, tile cache
minima 7 giorni, Nominatim disattivabile con `GEO_NOMINATIM_ENABLED=false`).
Le impostazioni tenant si modificano dalla `SettingPage` super-admin
(`config/{tenant}/geo.php`).

## Accessibilità, performance, sicurezza

- La mappa non si apre mai sul mondo intero: senza punto salvato vale la
  vista territorio configurata, anche senza GPS/HTTPS.
- Tile e Nominatim passano dal proxy con cache e throttling: se la mappa è
  lenta, non ricaricare in loop; il limite Nominatim è 30/minuto per route
  e 1 richiesta/secondo verso il fornitore.
- Il browser non contatta terzi: niente IP del visitatore a OSMF prima del
  consenso. Le chiavi provider non devono mai comparire in screenshot o
  documenti.

## Da telefono

Da telefono il menu si apre dalle tre righe in alto a sinistra e ogni riga degli elenchi diventa una scheda.

![Elenco degli indirizzi da telefono, ogni riga diventa una scheda](assets/geo-admin-addresses-mobile.webp)

*Figura: elenco degli indirizzi da telefono — schermata reale del 28 dicembre 2026 (`/geo/admin/addresses`, 390x844), istanza di prova con
dati sintetici; manifesto `screenshots.json`.*

## Troubleshooting

| Sintomo | Causa verificabile | Azione |
|---|---|---|
| Ricerca indirizzo 503 | Proxy Nominatim disattivato in configurazione | Super-admin: `GEO_NOMINATIM_ENABLED` |
| Ricerca rifiutata subito | Query troppo corta o coordinate fuori intervallo | Aggiungi comune/numero civico |
| Segnaposto al centro del comune | Civico mancante nel geocoding | Correggi indirizzo in AddressResource |
| CAP incoerente | Cascata regione/provincia/località cambiata | Riseleziona località e CAP nel form |
| Mappa vuota nel front office | Layout senza `data-geo-tile-url`/`data-geo-nominatim-url` | Dichiarare gli URL proxy nel layout |

Le schermate sono di un super-admin: gli altri ruoli non sono stati provati a video.

Guide per figura: [user.md](user.md), [admin.md](admin.md), [superadmin.md](superadmin.md), indice [README.md](index.md).
