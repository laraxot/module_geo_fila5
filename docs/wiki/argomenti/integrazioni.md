---
title: "Geo · Integrazioni e API"
type: reference
status: active
created: 2026-12-24
updated: 2026-12-24
tags: [wiki, geo, integrazioni]
qmd: "Geo Integrazioni e API"
---

# Geo · Integrazioni e API

Note del modulo su questo argomento. Ogni sezione vale alla data scritta nei metadati della sua fonte: prima di applicarla va confrontata con il codice, le decisioni in `docs/adr/` e i contratti.

- [](#-d9bf8f22ac) · `_integration/.md`
- [here_com](#here-com-5664393de2) · `_integration/here_com.md`
- [Integrazione con Squire per dati geografici](#squire-integration-1-7781b70298) · `squire-integration-1.md`
- [Funzionalità Avanzate](#advanced-80d8589d27) · `gdpr/docs/html2pdf/advanced.md`
- [Html2Pdf - Panoramica e Installazione](#index-651be1cb24) · `gdpr/docs/html2pdf/index.md`
- [Integrazione con Laravel e Best Practices](#laravel-aca1afaf68) · `gdpr/docs/html2pdf/laravel.md`
- [Configurazione della Sicurezza](#security-1dfdf0fcf8) · `gdpr/docs/html2pdf/security.md`
- [Guida agli Stili, Tabelle e Immagini](#styling-9d12df43de) · `gdpr/docs/html2pdf/styling.md`
- [Utilizzo Base e Layout](#usage-551edd806e) · `gdpr/docs/html2pdf/usage.md`
- [Configurazione della Sicurezza](#security-c13e293260) · `presenze-assenze/docs/html2pdf/security.md`
- [Configurazione della Sicurezza](#security-c8c54ebbb3) · `questionari/docs/html2pdf/security.md`

<a id="-d9bf8f22ac"></a>

## 

Fonte `_integration/.md`

See canonical documentation: ../../../../Themes/docs/shared-components/--eloquent-Modules.md


<a id="here-com-5664393de2"></a>

## here_com

Fonte `_integration/here_com.md`

<!-- Contenuto migrato da _docs/here_com.txt -->

Depending on your authentication method you either need to add an Authorization header with a Bearer token or a query parameter


<a id="squire-integration-1-7781b70298"></a>

## Integrazione con Squire per dati geografici

Fonte `squire-integration-1.md`

#### Contesto
Squire è una libreria PHP che fornisce dati geografici per vari paesi. Per l'Italia, fornisce:
- Regioni
- Province
- Comuni
- CAP

#### Installazione
```bash
composer require squirephp/squire
```

#### Configurazione
1. Pubblicare la configurazione:
```bash
php artisan vendor:publish --provider="Squire\SquireServiceProvider"
```

2. Configurare il file `config/squire.php`:
```php
return [
    'models' => [
        'region' => \Modules\Geo\Models\Region::class,
        'province' => \Modules\Geo\Models\Province::class,
        'city' => \Modules\Geo\Models\City::class,
        'cap' => \Modules\Geo\Models\Cap::class,
    ],
    'seeds' => [
        'region' => true,
        'province' => true,
        'city' => true,
        'cap' => true,
    ],
];
```

#### Utilizzo in Filament

##### 1. Select per Regioni
```php
use Modules\Geo\Models\Region;

Select::make('region')
    ->options(fn () => Region::all()->pluck('name', 'id'))
    ->searchable()
    ->required()
    ->live()
    ->afterStateUpdated(fn (Set $set) => $set('province', null))
    ->selectablePlaceholder(false)
```

##### 2. Select per Province
```php
use Modules\Geo\Models\Province;

Select::make('province')
    ->options(fn (Get $get) =>
        Province::where('region_id', $get('region'))
            ->orderBy('name')
            ->pluck('name', 'id')
    )
    ->searchable()
    ->required()
    ->live()
    ->afterStateUpdated(fn (Set $set) => $set('city', null))
    ->visible(fn (Get $get) => filled($get('region')))
    ->selectablePlaceholder(false)
```

##### 3. Select per Città
```php
use Modules\Geo\Models\City;

Select::make('city')
    ->options(fn (Get $get) =>
        City::where('province_id', $get('province'))
            ->orderBy('name')
            ->pluck('name', 'id')
    )
    ->searchable()
    ->required()
    ->live()
    ->afterStateUpdated(fn (Set $set) => $set('cap', null))
    ->visible(fn (Get $get) => filled($get('province')))
    ->selectablePlaceholder(false)
```

##### 4. Select per CAP
```php
use Modules\Geo\Models\Cap;

Select::make('cap')
    ->options(fn (Get $get) =>
        Cap::where('city_id', $get('city'))
            ->orderBy('code')
            ->pluck('code', 'id')
    )
    ->searchable()
    ->required()
    ->visible(fn (Get $get) => filled($get('city')))
    ->selectablePlaceholder(false)
```

#### Best Practices

1. **Performance**
   - Utilizzare indici sui campi di ricerca
   - Implementare caching per le query frequenti
   - Limitare il numero di risultati per select

2. **UX**
   - Aggiungere placeholder informativi
   - Implementare validazione in tempo reale
   - Fornire feedback visivo durante il caricamento

3. **Validazione**
   - Verificare la coerenza tra regioni e province
   - Validare i CAP in base alla città
   - Gestire i casi di errore

4. **Caching**
```php
use Illuminate\Support\Facades\Cache;

// Cache per 24 ore
$regions = Cache::remember('regions', 86400, function () {
    return Region::all()->pluck('name', 'id');
});
```

#### Esempio Completo

```php
use Filament\Forms\Components\Select;
use Filament\Forms\Get;
use Filament\Forms\Set;
use Modules\Geo\Models\{Region, Province, City, Cap};

public function getFormSchema(): array
{
    return [
        'location' => Fieldset::make('location')
            ->schema([
                'region' => Select::make('region')
                    ->options(fn () => Region::all()->pluck('name', 'id'))
                    ->searchable()
                    ->required()
                    ->live()
                    ->afterStateUpdated(fn (Set $set) => $set('province', null))
                    ->selectablePlaceholder(false),

                'province' => Select::make('province')
                    ->options(fn (Get $get) =>
                        Province::where('region_id', $get('region'))
                            ->orderBy('name')
                            ->pluck('name', 'id')
                    )
                    ->searchable()
                    ->required()
                    ->live()
                    ->afterStateUpdated(fn (Set $set) => $set('city', null))
                    ->visible(fn (Get $get) => filled($get('region')))
                    ->selectablePlaceholder(false),

                'city' => Select::make('city')
                    ->options(fn (Get $get) =>
                        City::where('province_id', $get('province'))
                            ->orderBy('name')
                            ->pluck('name', 'id')
                    )
                    ->searchable()
                    ->required()
                    ->live()
                    ->afterStateUpdated(fn (Set $set) => $set('cap', null))
                    ->visible(fn (Get $get) => filled($get('province')))
                    ->selectablePlaceholder(false),

                'cap' => Select::make('cap')
                    ->options(fn (Get $get) =>
                        Cap::where('city_id', $get('city'))
                            ->orderBy('code')
                            ->pluck('code', 'id')
                    )
                    ->searchable()
                    ->required()
                    ->visible(fn (Get $get) => filled($get('city')))
                    ->selectablePlaceholder(false),
            ]),
    ];
}
```

#### Note Aggiuntive

1. **Gestione dei dati**
   - I dati vengono caricati automaticamente da Squire
   - È possibile personalizzare i dati tramite seeders
   - Mantenere i dati aggiornati è importante

2. **Personalizzazione**
   - È possibile estendere i modelli per aggiungere funzionalità
   - Implementare scopes per query comuni
   - Aggiungere metodi di utilità

3. **Manutenzione**
   - Monitorare le performance
   - Aggiornare i dati periodicamente
   - Mantenere la documentazione aggiornata

#### Collegamenti
- [Documentazione Squire](https://github.com/squirephp/squire)
- [Best Practices Filament](../../../../../../docs/progetto/project/filament-best-practices.md)
- [Clean Code](../../../../../../docs/progetto/project/clean-code.md)

**Nota:** Il namespace corretto per LocationForm è `Modules\Geo\Filament\Forms\LocationForm`. Non usare mai `Modules\Geo\App\Filament\Forms\LocationForm`.


<a id="advanced-80d8589d27"></a>

## Funzionalità Avanzate

Fonte `gdpr/docs/html2pdf/advanced.md`

Questa sezione copre funzionalità avanzate come la generazione di codici a barre, QR code, la creazione di segnalibri (bookmark), indici e altri metodi utili della libreria.

**Menu di Navigazione:**
*   [Panoramica e Installazione](#index-651be1cb24)
*   [Utilizzo Base e Layout](#usage-551edd806e)
*   [Guida agli Stili](#styling-9d12df43de)
*   [Integrazione con Laravel e Best Practices](#laravel-aca1afaf68)
*   [Configurazione della Sicurezza](#security-1dfdf0fcf8)

---

#### 📋 Codici a Barre e QR Code

##### Barcode
Html2Pdf può generare diversi tipi di codici a barre direttamente nel PDF.

```html
<barcode type="C39" value="HTML2PDF" style="width: 40mm; height: 10mm; color: #000;"></barcode>
```

###### Tipi di Barcode Supportati
| Tipo | Descrizione |
|---|---|
| C39 | Code 39 |
| C128 | Code 128 |
| EAN13 | EAN-13 (richiede 12 cifre) |
| UPC-A | UPC-A (richiede 11 cifre) |
| ... e altri | (Vedi documentazione TCPDF) |

##### QR Code
È possibile generare QR code per URL, testi o altri dati.

```html
<qrcode value="https://html2pdf.fr/" ec="H" style="width: 20mm; border: none;"></qrcode>
```

###### Attributi `qrcode`
- `value`: Il contenuto da codificare.
- `ec`: Livello di correzione d'errore (L, M, Q, H). `H` è il più alto.
- `style`: Per definire dimensioni, bordi, etc.

---

#### 🔖 Segnalibri e Indice

##### Creare Segnalibri (Bookmark)
I segnalibri creano un sommario navigabile nel lettore PDF.

```html
<bookmark title="Capitolo 1" level="0"></bookmark>
<h1>Capitolo 1</h1>
<p>Contenuto del capitolo 1...</p>

<bookmark title="Sezione 1.1" level="1"></bookmark>
<h2>Sezione 1.1</h2>
<p>Contenuto della sezione 1.1...</p>
```
L'attributo `level` definisce il livello di annidamento nell'indice.

##### Generazione Automatica di un Indice
È possibile inserire un indice generato automaticamente basato sui segnalibri creati.

```html
<!-- Inserisci questo tag dove vuoi che appaia l'indice -->
<bookmarkcreate title="Indice Documento" />

<!-- I segnalibri successivi verranno aggiunti all'indice -->
<bookmark title="Introduzione" level="0"></bookmark>
<h1>Introduzione</h1>
```

---

#### ⚙️ Metodi Utili della Classe `Html2Pdf`

##### Modalità Debug
Attiva una modalità che mostra gli errori di parsing HTML in modo dettagliato.
```php
$html2pdf = new Html2Pdf();
$html2pdf->setModeDebug();
```

##### Gestione delle Immagini
```php
// Disabilita il controllo sull'esistenza delle immagini (utile per test)
$html2pdf->setTestIsImage(false);

// Imposta un'immagine di fallback se un'immagine non viene trovata
$html2pdf->setFallbackImage('/path/to/fallback.png');
```

##### Controllo Contenuto Tabelle
Per impostazione predefinita, Html2Pdf verifica che il contenuto di una cella `<td>` non superi una pagina. Questo può essere disabilitato, ma con cautela.
```php
// Disabilita il controllo (può causare problemi di layout)
$html2pdf->setTestTdInOnePage(false);
```

##### Aggiungere Font Personalizzati
È possibile aggiungere e utilizzare font TrueType (.ttf) personalizzati.
```php
// Aggiunge un nuovo font
$html2pdf->addFont('MyCustomFont', '', '/path/to/myfont.ttf');

// Imposta il font come predefinito per il documento
$html2pdf->setDefaultFont('MyCustomFont');
```
Ora puoi usare `font-family: MyCustomFont;` nel tuo CSS inline.

##### Impostare il Titolo del Documento
Imposta il titolo visibile nelle proprietà del file PDF.
```php
$html2pdf->pdf->SetTitle('Il Mio Bel Documento');
```


<a id="index-651be1cb24"></a>

## Html2Pdf - Panoramica e Installazione

Fonte `gdpr/docs/html2pdf/index.md`

Testo uguale o quasi a [Html2Pdf - Panoramica e Installazione](documentazione-e-agenti.md#index-974903b146). Originale: `git cat-file -p b0ff9b04f43ed7136eddd9b7e2b416673ebb6624`.


<a id="laravel-aca1afaf68"></a>

## Integrazione con Laravel e Best Practices

Fonte `gdpr/docs/html2pdf/laravel.md`

Questa guida si concentra su come integrare e utilizzare `Html2Pdf` in un'applicazione Laravel, seguendo le best practice specifiche del progetto Laraxot.

**Menu di Navigazione:**
*   [Panoramica e Installazione](#index-651be1cb24)
*   [Utilizzo Base e Layout](#usage-551edd806e)
*   [Guida agli Stili](#styling-9d12df43de)
*   [Funzionalità Avanzate](#advanced-80d8589d27)
*   [Configurazione della Sicurezza](#security-1dfdf0fcf8)

---

#### 🔗 Integrazione con Laravel

##### Service Provider
È consigliabile registrare `Html2Pdf` nel container di servizi di Laravel per una facile dependency injection.

```php
// In un ServiceProvider, ad esempio PdfServiceProvider.php
public function register()
{
    $this->app->bind(Html2Pdf::class, function () {
        // Imposta qui la configurazione di default per tutto il progetto
        return new Html2Pdf('P', 'A4', 'it', true, 'UTF-8', [10, 15, 10, 15]);
    });
}
```

##### Facade (Opzionale)
Se preferisci un accesso statico, puoi creare una Facade.

```php
// 1. Crea la classe Facade
// app/Facades/Pdf.php
namespace App\Facades;
use Illuminate\Support\Facades\Facade;
use Spipu\Html2Pdf\Html2Pdf;

class Pdf extends Facade
{
    protected static function getFacadeAccessor() { return Html2Pdf::class; }
}

// 2. Registra l'alias in config/app.php
'aliases' => Facade::defaultAliases()->merge([
    'Pdf' => App\Facades\Pdf::class,
])->toArray(),
```

---

#### 🎯 Best Practices in Laraxot

##### 1. Template Blade Puliti e Riusabili
Crea template Blade specifici per i PDF, separando la logica dalla presentazione.

```blade
{{-- resources/views/pdf/documento.blade.php --}}
<page backtop="15mm" backbottom="15mm" backleft="20mm" backright="20mm">
    <page_header>
        @include('pdf.partials.header')
    </page_header>
    <page_footer>
        @include('pdf.partials.footer')
    </page_footer>

    <h1 style="font-size: 18pt; text-align: center;">{{ $title }}</h1>

    <div style="margin: 10mm 0;">
        {!! $content !!}
    </div>
</page>
```

##### 2. Gestione delle Immagini
Converti sempre le immagini in Base64 prima di passarle alla view per evitare problemi di path e permessi.

```php
// In un Controller o Action
public function generatePdf()
{
    $logoPath = public_path('images/logo.png');
    $logoBase64 = file_exists($logoPath)
        ? 'data:image/png;base64,' . base64_encode(file_get_contents($logoPath))
        : null;

    $view = view('pdf.report', compact('logoBase64'))->render();
    // ... genera PDF
}
```

##### 3. Test di Generazione PDF
Includi test automatici per verificare che i PDF vengano generati correttamente.

```php
/** @test */
public function it_generates_a_valid_pdf_document()
{
    // Prepara i dati per la view
    $data = ['title' => 'Test Report', 'content' => '<p>Test content</p>'];

    // Usa l'Action di progetto per generare il contenuto del PDF
    $pdfContent = app(ContentPdfAction::class)->execute(
        view: 'pdf.documento',
        data: $data
    );

    // Asserzioni base
    $this->assertIsString($pdfContent);
    $this->assertStringStartsWith('%PDF', $pdfContent); // Controlla l'header del file PDF
    $this->assertGreaterThan(1000, strlen($pdfContent)); // Controlla che il file non sia vuoto
}
```

##### 4. Gestione dell'Output
Utilizza i diversi metodi di output in base al contesto.

```php
// Per il download diretto
$html2pdf->output('documento.pdf', 'D');

// Per salvare il file sul server
$html2pdf->output(storage_path('app/pdfs/documento.pdf'), 'F');

// Per allegarlo a una email
$pdfContent = $html2pdf->output(null, 'S');
Mail::to('user@example.com')->send(new ReportMail($pdfContent));
```

---

#### 🚨 Troubleshooting Comune

##### Errore: "Too many tag closures found for [style]"
**Causa:** Presenza di tag `<style>` nel codice HTML.
**Soluzione:** Rimuovi tutti i tag `<style>` e utilizza solo CSS inline (`style="..."`).

##### Errore: Immagine non trovata o non visualizzata
**Causa:** Path errato o problemi di permessi del server web.
**Soluzione:** Usa immagini in formato Base64 embedded nell'HTML.

##### Errore: HTML Parsing Exception / Tag non bilanciati
**Causa:** HTML malformato (es. `<div>` non chiuso, `<table>` senza `</table>`).
**Soluzione:** Assicurati che l'HTML sia valido e ben formato. Strumenti come `tidy` possono aiutare a identificare gli errori prima di passarlo a Html2Pdf.

##### Problema: Il testo o una tabella vengono spezzati male tra le pagine
**Causa:** Contenuto troppo grande per rimanere in una singola pagina.
**Soluzione:** Usa il tag `<nobreak>` per forzare un blocco di contenuto a rimanere unito, oppure rivedi la struttura per renderla più flessibile.


<a id="security-1dfdf0fcf8"></a>

## Configurazione della Sicurezza

Fonte `gdpr/docs/html2pdf/security.md`

A partire dalla versione 5.3, `Html2Pdf` ha introdotto un `Security Service` per controllare l'accesso a risorse esterne (immagini, fogli di stile, etc.) e prevenire vulnerabilità.

**Menu di Navigazione:**
*   [Panoramica e Installazione](#index-651be1cb24)
*   [Utilizzo Base e Layout](#usage-551edd806e)
*   [Guida agli Stili](#styling-9d12df43de)
*   [Funzionalità Avanzate](#advanced-80d8589d27)
*   [Integrazione con Laravel e Best Practices](#laravel-aca1afaf68)

---

#### 🛡️ Security Service

Il servizio di sicurezza permette di definire policy per validare gli URI delle risorse esterne.

##### Implementazione di una Policy di Sicurezza Personalizzata
È possibile creare una classe che implementa `Spipu\Html2Pdf\Security\SecurityInterface` per definire la propria logica di validazione.

```php
<?php
use Spipu\Html2Pdf\Security\SecurityInterface;

class LaraxotSecurityService implements SecurityInterface
{
    private array $allowedHosts = [];

    public function __construct()
    {
        // Definisci qui gli host considerati sicuri per il progetto
        $this->allowedHosts = [
            'cdn.laraxot.com',
            'images.ptvx.local',
            'fonts.googleapis.com',
        ];
    }

    public function isUriValid(string $uri): bool
    {
        $parsedUrl = parse_url($uri);
        if (!$parsedUrl) {
            return false;
        }

        // Permetti sempre gli URI di tipo 'data' (per immagini Base64)
        if (($parsedUrl['scheme'] ?? '') === 'data') {
            return true;
        }

        // Controlla che lo schema sia http o https
        if (!in_array($parsedUrl['scheme'] ?? '', ['http', 'https'])) {
            return false;
        }

        // Controlla che l'host sia nella whitelist
        $host = $parsedUrl['host'] ?? '';
        return $this->isHostAllowed($host);
    }

    public function isHostAllowed(string $host): bool
    {
        foreach ($this->allowedHosts as $allowedHost) {
            // Usa str_contains per permettere anche sottodomini se necessario
            if (str_contains($host, $allowedHost)) {
                return true;
            }
        }
        return false;
    }

    public function addAllowedHost(string $host): void
    {
        if (!in_array($host, $this->allowedHosts)) {
            $this->allowedHosts[] = $host;
        }
    }
}
```

##### Applicare il Servizio di Sicurezza
Una volta creata la classe, puoi associarla all'istanza di `Html2Pdf`.

```php
// In un Service Provider o dove istanzi Html2Pdf
use Spipu\Html2Pdf\Html2Pdf;

$html2pdf = new Html2Pdf('P', 'A4', 'it');

// Applica il servizio di sicurezza personalizzato
$securityService = new LaraxotSecurityService();
$html2pdf->setSecurityService($securityService);
```

##### Metodi del Security Service

###### Aggiungere un Host alla Whitelist
```php
// Aggiunge un host specifico dinamicamente
$html2pdf->getSecurityService()->addAllowedHost('special.trusted-site.com');
```

###### Disabilitare il Controllo (Sconsigliato)
Usare questa opzione solo se strettamente necessario e se si ha pieno controllo dell'HTML, poiché espone a rischi.
```php
// DISABILITA il controllo degli host (USA CON ESTREMA CAUTELA)
$html2pdf->getSecurityService()->disableCheckAllowedHosts();
```

---

#### 🎯 Best Practices di Sicurezza

###### 1. Usa Whitelist Selettive
Sii il più specifico possibile con gli host consentiti. Evita wildcard ampie.
```php
// ✅ SICURO
$security->addAllowedHost('cdn.trusted-domain.com');

// ❌ RISCHIOSO
// Non c'è un supporto diretto per i wildcard, ma una logica permissiva
// in `isHostAllowed` potrebbe essere pericolosa.
```

###### 2. Privilegia Immagini in Base64
Il metodo più sicuro per includere immagini è tramite URI `data` (Base64), perché non richiede accessi a risorse esterne e viene validato automaticamente come sicuro.
```html
<!-- ✅ RACCOMANDATO -->
<img src="data:image/png;base64,{{ base64_encode($imageData) }}" />
```

###### 3. Sanitizza sempre l'HTML
Se l'HTML proviene da input dell'utente, è **obbligatorio** sanitizzarlo prima di passarlo a `Html2Pdf` per prevenire attacchi XSS o rotture del layout.
```php
// Esempio con una libreria di sanitizzazione
$sanitizedHtml = HtmlSanitizer::sanitize($userInput);

$html2pdf->writeHTML($sanitizedHtml);
```

###### 4. Logging dei Tentativi Falliti
È utile registrare i tentativi di accesso a URI non validi per monitorare potenziali abusi.
```php
// All'interno del metodo isUriValid
public function isUriValid(string $uri): bool
{
    // ... logica di validazione ...

    if (!$isValid) {
        Log::warning('Tentativo di accesso a URI non valido in Html2Pdf', ['uri' => $uri]);
        return false;
    }
    return true;
}
```


<a id="styling-9d12df43de"></a>

## Guida agli Stili, Tabelle e Immagini

Fonte `gdpr/docs/html2pdf/styling.md`

Questa guida illustra come applicare stili CSS, creare layout con tabelle e gestire le immagini nei PDF generati con Html2Pdf.

**Menu di Navigazione:**
*   [Panoramica e Installazione](#index-651be1cb24)
*   [Utilizzo Base e Layout](#usage-551edd806e)
*   [Funzionalità Avanzate](#advanced-80d8589d27)
*   [Integrazione con Laravel e Best Practices](#laravel-aca1afaf68)
*   [Configurazione della Sicurezza](#security-1dfdf0fcf8)

---

#### 🎨 Stili e CSS

Html2Pdf ha un supporto limitato per i CSS. La regola fondamentale è utilizzare **esclusivamente CSS inline** tramite l'attributo `style`. Tag `<style>` e fogli di stile esterni (`<link>`) non sono supportati.

###### ✅ CSS Inline Corretto
```html
<div style="font-family: Arial; font-size: 12pt; color: #333;">
    <h1 style="font-size: 18pt; text-align: center;">Titolo</h1>
    <p style="margin: 10pt 0;">Paragrafo con <strong style="font-weight: bold;">testo grassetto</strong></p>
</div>
```

###### ❌ Esempi di CSS Non Supportato
```html
<!-- NON FUNZIONA -->
<style>
    .title { font-size: 18pt; }
</style>
<link rel="stylesheet" href="styles.css">
```

##### Proprietà CSS Principali

###### Testo e Font
```html
<p style="font-family: Arial; font-size: 12pt; font-weight: bold; font-style: italic; color: #FF0000; text-decoration: underline;">
    Testo formattato
</p>
```

###### Bordi e Sfondo
```html
<div style="border: 1px solid #000; background-color: #F0F0F0; padding: 5mm;">
    Contenuto con bordo e sfondo
</div>
```

###### Dimensioni e Allineamento
```html
<div style="width: 50%; text-align: right; margin: auto;">
    Contenuto allineato a destra, largo al 50%.
</div>
```

---

#### 📊 Tabelle e Layout

Le tabelle HTML sono il metodo più affidabile per creare layout complessi e multi-colonna.

##### Layout a Colonne con Tabelle
```html
<table style="width: 100%; border-collapse: collapse;">
    <thead>
        <tr style="background-color: #E0E0E0;">
            <th style="border: 1px solid #000; padding: 5pt; text-align: left;">Colonna 1</th>
            <th style="border: 1px solid #000; padding: 5pt; text-align: left;">Colonna 2</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td style="border: 1px solid #000; padding: 5pt;">Dato 1</td>
            <td style="border: 1px solid #000; padding: 5pt;">Dato 2</td>
        </tr>
    </tbody>
</table>
```

##### Tabelle Nidificate per Layout Complessi
```html
<table style="width: 100%;">
    <tr>
        <td style="width: 50%; vertical-align: top;">
            <table style="width: 100%; border: 1px solid #000;">
                <tr><td>Tabella interna 1</td></tr>
            </table>
        </td>
        <td style="width: 50%; vertical-align: top;">
            <table style="width: 100%; border: 1px solid #000;">
                <tr><td>Tabella interna 2</td></tr>
            </table>
        </td>
    </tr>
</table>
```

---

#### 🖼️ Immagini

##### Formati Supportati
- **JPEG/JPG**
- **PNG** (con trasparenza)
- **GIF**
- **SVG** (supporto limitato, la conversione in Base64 è consigliata)

##### Metodi di Inclusione

###### 1. Path Relativo al Filesystem
```html
<img src="./images/logo.png" style="width: 50mm;" />
```

###### 2. URL Assoluta (più lenta e richiede configurazione di sicurezza)
```html
<img src="https://example.com/logo.png" style="width: 50mm;" />
```

###### 3. Base64 Embedded (Raccomandato per performance e portabilità)
Questo metodo include l'immagine direttamente nel codice HTML, evitando richieste esterne.
```html
<img src="data:image/png;base64,iVBORw0KGgoAAAANS..." style="width: 50mm;" />
```

##### Generazione Base64 da Laravel
È buona pratica convertire le immagini in Base64 prima di passarle alla view.

```php
// In un Controller o Action
$imagePath = public_path('images/logo.png');
$imageData = base64_encode(file_get_contents($imagePath));
$src = 'data:image/png;base64,' . $imageData;

// Passa la stringa $src alla view
return view('pdf.template', compact('src'));
```


<a id="usage-551edd806e"></a>

## Utilizzo Base e Layout

Fonte `gdpr/docs/html2pdf/usage.md`

Questa sezione descrive l'utilizzo di base della libreria, come istanziare la classe `Html2Pdf` e come gestire il layout delle pagine con i tag speciali.

**Menu di Navigazione:**
*   [Panoramica e Installazione](#index-651be1cb24)
*   [Guida agli Stili](#styling-9d12df43de)
*   [Funzionalità Avanzate](#advanced-80d8589d27)
*   [Integrazione con Laravel e Best Practices](#laravel-aca1afaf68)
*   [Configurazione della Sicurezza](#security-1dfdf0fcf8)

---

#### 🔧 Utilizzo Base

##### Istanza Html2Pdf
```php
use Spipu\Html2Pdf\Html2Pdf;

$html2pdf = new Html2Pdf(
    orientation: 'P',              // P=Portrait, L=Landscape
    format: 'A4',                 // A4, Letter, Legal, A3, etc.
    lang: 'it',                   // Lingua per traduzioni
    unicode: true,                // Supporto Unicode
    encoding: 'UTF-8',            // Encoding
    margins: [10, 10, 10, 10]     // Margini [top, right, bottom, left] mm
);
```

##### Generazione PDF Semplice
```php
use Spipu\Html2Pdf\Exception\Html2PdfException;
use Spipu\Html2Pdf\Exception\ExceptionFormatter;

try {
    $html2pdf = new Html2Pdf('P', 'A4', 'it');
    $html2pdf->writeHTML('<h1>Hello World</h1><p>Contenuto PDF</p>');
    $html2pdf->output('documento.pdf');
} catch (Html2PdfException $e) {
    $formatter = new ExceptionFormatter($e);
    echo $formatter->getHtmlMessage();
}
```

---

#### 📄 Gestione Pagine e Layout

##### Tag Speciali Html2Pdf

###### `<page>` - Controllo Pagina
Il tag `<page>` è il contenitore principale per ogni pagina del documento e permette di definirne le proprietà.

```html
<page backtop="10mm" backbottom="10mm" backleft="15mm" backright="15mm"
      orientation="P" format="A4">
    <page_header>
        <h1>Intestazione</h1>
    </page_header>

    <page_footer>
        <p>Pagina [[page_cu]] di [[page_nb]]</p>
    </page_footer>

    <h1>Contenuto Principale</h1>
    <p>Testo del documento...</p>
</page>
```

###### Attributi `<page>`
| Attributo | Default | Descrizione |
|-----------|---------|-------------|
| `backtop` | 0 | Margine superiore (mm, px, pt, %) |
| `backbottom` | 0 | Margine inferiore |
| `backleft` | 0 | Margine sinistro |
| `backright` | 0 | Margine destro |
| `orientation` | - | P=Portrait, L=Landscape |
| `format` | - | A4, Letter, Legal, A3, etc. |
| `pageset` | new | `old` riutilizza il layout della pagina precedente. |
| `pagegroup` | old | `new` crea un nuovo gruppo di pagine. |

###### `<page_header>` e `<page_footer>`
Questi tag definiscono contenuti che verranno ripetuti in cima e in fondo a ogni pagina.

```html
<page backtop="20mm" backbottom="20mm">
    <page_header>
        <table style="width: 100%;">
            <tr>
                <td style="width: 50%;">Logo Azienda</td>
                <td style="width: 50%; text-align: right;">Data: [[date_d/m/Y]]</td>
            </tr>
        </table>
    </page_header>

    <page_footer>
        <table style="width: 100%;">
            <tr>
                <td style="width: 50%;">Documento Confidenziale</td>
                <td style="width: 50%; text-align: right;">Pag. [[page_cu]]/[[page_nb]]</td>
            </tr>
        </table>
    </page_footer>

    <!-- Contenuto principale -->
</page>
```

###### `<nobreak>` - Evita Interruzioni Pagina
Il contenuto all'interno di questo tag non verrà spezzato tra due pagine.

```html
<nobreak>
    <h2>Sezione Importante</h2>
    <table>
        <tr><td>Riga 1</td></tr>
        <tr><td>Riga 2</td></tr>
        <!-- Questa sezione rimarrà unita -->
    </table>
</nobreak>
```


<a id="security-c13e293260"></a>

## Configurazione della Sicurezza

Fonte `presenze-assenze/docs/html2pdf/security.md`

Testo uguale o quasi a [Configurazione della Sicurezza](#security-1dfdf0fcf8). Originale: `git cat-file -p 9aebead396cb644e61b24e510a470905da1764f1`.


<a id="security-c8c54ebbb3"></a>

## Configurazione della Sicurezza

Fonte `questionari/docs/html2pdf/security.md`

Testo uguale o quasi a [Configurazione della Sicurezza](#security-1dfdf0fcf8). Originale: `git cat-file -p 9aebead396cb644e61b24e510a470905da1764f1`.
