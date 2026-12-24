<?php

declare(strict_types=1);

namespace Modules\Geo\Tests\Unit\Models;

use PHPUnit\Framework\Assert;
use Symfony\Component\Finder\Finder;

use function Safe\file_get_contents;
use function Safe\glob;
use function Safe\mb_chr;
use function Safe\preg_match;
use function Safe\preg_replace;
use function Safe\preg_replace_callback;

/*
 * module_quaeris_fila5#146 (REQ-12): una gerarchia territoriale sola.
 *
 * La gerarchia canonica e' il catalogo Sushi/JSON (`Comune`, `Region`, `Province`,
 * `Locality`, un solo resolver `GetItalianMunicipalitiesPathAction`) piu' i livelli
 * piatti versionati di ADR 0009 (`TerritorialLevel`, `TerritorialLevelMember`: ATO e
 * perimetri sono dati `type`, non classi). La corrispondenza CAP -> comune legge lo
 * stesso catalogo (`GetComuneByCapAction`, #144): `geonames_cap`/`GeoNamesCap` sono
 * stati eliminati e non devono tornare come seconda fonte.
 *
 * I modelli a tabella dell'altra gerarchia (`State`, `County`, `Place`, `PlaceType`,
 * `Location`, `Address`) e la facciata JSON (`ComuneJson`, `GeoJsonModel`) restano sul
 * disco con tabelle e migrazioni: rimuoverli richiede la decisione #70 sui perimetri
 * ufficiali e un censimento dei lettori in produzione e negli altri progetti che
 * condividono Geo, che da questo repo non si vede. Quello che questa guardia fissa e'
 * il censimento dei lettori di produzione misurato il 2026-12-16: l'elenco puo' solo
 * scendere. Un nuovo lettore legacy fa fallire il test invece di allargare in silenzio
 * la gerarchia che #146 deve chiudere; chi ne rimuove uno aggiorna l'elenco.
 *
 * Censimento 2026-12-16 (solo `app/` di produzione, commenti esclusi):
 * - `State`, `County`: ramo morto (contesto USA/geonames, nessuna relazione con
 *   `Address`); D46 opzione B: modelli, policy, factory e seeder rimossi dopo il
 *   censimento degli altri progetti laraxot (nessun lettore). Restano tabelle e
 *   migrazioni storiche plain, senza modello.
 * - `Place`, `PlaceType`, `Location`, `Address`: dominio indirizzi/mappe, lettori solo
 *   dentro Geo (widget, resource, trait, due Action). `Address` risolve gia'
 *   regione/provincia/localita' sul catalogo `Comune`, non sulle tabelle legacy.
 * - `ComuneJson`, `GeoJsonModel`: seconda facciata sullo stesso catalogo (resolver
 *   unico); un solo lettore di produzione fuori dalla policy, `LocationForm`.
 * - Fuori da Geo nessun modulo importa nessuno di questi otto modelli.
 * Factory, seeder e migrazioni non sono lettori di produzione e non stanno qui.
 * Dal secondo giro #146 gli orchestratori non chiamano piu' `StateSeeder`/
 * `CountySeeder`; da D46 quei seeder e i modelli non esistono piu'.
 *
 * Test puro: legge i sorgenti, nessuna applicazione e nessun database.
 */

/*
 * Quinto giro #146 (QA avversaria): le evasioni misurate con probe
 * temporanee verdi sulle guardie del quarto giro erano nomi di classe e
 * metodi in minuscolo (PHP e' case-insensitive: DB::Table, Models\\state),
 * group use annidato (Modules\\Geo\\{Models\\state}), concatenazione con
 * virgolette miste ("sta" . 'tes'), DB::connection()->table(), SQL grezzo
 * (from states), escape stringa ("\\u{53}tateSeeder", "\\x73tates"),
 * lettori legacy in routes/config e un seeder chiamato da una migrazione.
 * Qui il sorgente si normalizza (escape decodificati, concatenazioni
 * ricucite) e i pattern sono case-insensitive dove il linguaggio lo e'.
 */
$normalizeCode = static function (string $code): string {
    $decoded = preg_replace_callback(
        '/\\\\u\{([0-9a-fA-F]{1,6})\}|\\\\x([0-9a-fA-F]{2})|\\\\([0-7]{1,3})/',
        static function (array $matches): string {
            $unicode = isset($matches[1]) && is_string($matches[1]) ? $matches[1] : '';
            $hex = isset($matches[2]) && is_string($matches[2]) ? $matches[2] : '';
            $octal = isset($matches[3]) && is_string($matches[3]) ? $matches[3] : '';
            $codepoint = $unicode !== ''
                ? (int) hexdec($unicode)
                : ($hex !== '' ? (int) hexdec($hex) : (int) octdec($octal));
            $whole = isset($matches[0]) && is_string($matches[0]) ? $matches[0] : '';

            return $codepoint <= 0x10FFFF && ($codepoint < 0xD800 || $codepoint > 0xDFFF)
                ? mb_chr($codepoint, 'UTF-8')
                : $whole;
        },
        $code,
    );
    Assert::assertIsString($decoded);
    // Settimo giro #146: 'sta'.chr(116).'es' ricuciva il nome della
    // tabella senza mai scriverlo: chr()/mb_chr() con codice numerico
    // diventano il carattere tra virgolette, poi la ricucitura sotto
    // rimette insieme la parola.
    $decoded = preg_replace_callback(
        '/\b(?:chr|mb_chr)\s*\(\s*(\d{1,7})\s*\)/',
        static function (array $matches): string {
            // Le catture si leggono come nel callback sopra: `$matches` qui e'
            // `array` senza tipo delle chiavi, quindi un cast diretto sarebbe un
            // cast da `mixed` (PHPStan `cast.int`/`cast.string`), cioe' una
            // conversione decisa dal caso e non dal dato.
            $digits = isset($matches[1]) && is_string($matches[1]) ? $matches[1] : '';
            $whole = isset($matches[0]) && is_string($matches[0]) ? $matches[0] : '';
            $codepoint = $digits === '' ? 0 : (int) $digits;

            return $codepoint <= 0x10FFFF && ($codepoint < 0xD800 || $codepoint > 0xDFFF)
                ? "'".mb_chr($codepoint, 'UTF-8')."'"
                : $whole;
        },
        $decoded,
    );
    Assert::assertIsString($decoded);
    $joined = preg_replace('/[\'"]\s*\)?\s*\.\s*\(?\s*[\'"]/', '', $decoded);
    Assert::assertIsString($joined);

    return $joined;
};

/** Tabella del ramo morto toccata in qualunque forma: DB::table/connection, query builder, SQL grezzo. */
// Settimo giro #146: alias (`states as s`), schema (`public.states`),
// virgolette interne ("`states`"), SQL grezzo con virgolette o truncate e
// un modello nuovo con $table sul ramo morto aggiravano il pattern.
// Undicesimo giro #146: Schema::table/dropIfExists, named argument
// DB::table(table: ...), delete senza from, from"states" senza spazio e
// $table con schema/alias aggiravano il pattern.
$deadTablePattern = '/(?:\b(?:DB|Schema)::(?:table|dropIfExists|drop|connection\s*\([^)]*\)\s*->\s*table)|->\s*(?:table|from|join|leftJoin|rightJoin|innerJoin|crossJoin))\s*\(\s*(?:table\s*:\s*)?[\'"][`"]?(?:\w+\.)?(?:states|counties)(?:\s+(?:as\s+)?\w+)?[`"]?[\'"]|\b(?:from|into|update|join|delete|truncate(?:\s+table)?)\s*[`"]?(?:\w+\.)?(?:states|counties)\b|\$table\s*=\s*[\'"][`"]?(?:\w+\.)?(?:states|counties)(?:\s+(?:as\s+)?\w+)?[`"]?[\'"]/i';

/** @return array<string, list<string>> modello legacy => file di produzione che lo leggono, relativi alla radice di laravel/ */
$legacyReaders = static function () use ($normalizeCode): array {
    $root = dirname(__DIR__, 5);
    $directories = [];
    // Quarto giro: anche le viste blade sono lettori di produzione (un
    // @php con il modello legacy aggirava il censimento guardando solo app/).
    // Quinto giro: anche routes/ e config/ sono lettori di produzione
    // (closure di rotta, morph map, registrazione resource): fuori dal
    // censimento aggiravano la guardia senza importare in app/.
    foreach ([...glob($root.'/Modules/*/app'), ...glob($root.'/Modules/*/resources/views'), ...glob($root.'/Modules/*/routes'), ...glob($root.'/Modules/*/config'), ...glob($root.'/Themes/*/app'), ...glob($root.'/Themes/*/src'), ...glob($root.'/Themes/*/resources/views'), ...glob($root.'/app'), $root.'/routes', $root.'/config', $root.'/bootstrap'] as $directory) {
        if (is_string($directory)) {
            $directories[] = $directory;
        }
    }

    $models = ['State', 'County', 'Place', 'PlaceType', 'Location', 'Address', 'ComuneJson', 'GeoJsonModel'];
    $readers = array_fill_keys($models, []);

    foreach (Finder::create()->files()->name('*.php')->in($directories) as $file) {
        $relative = substr($file->getPathname(), strlen($root) + 1);

        // I commenti non sono lettori: si tolgono con il tokenizer, come in CatalogPathSingleDecisionTest.
        $code = '';
        foreach (token_get_all(file_get_contents($file->getPathname())) as $token) {
            if (is_array($token) && in_array($token[0], [T_COMMENT, T_DOC_COMMENT], true)) {
                continue;
            }
            $code .= is_array($token) ? $token[1] : $token;
        }
        $code = $normalizeCode($code);

        foreach ($models as $model) {
            if ($relative === 'Modules/Geo/app/Models/'.$model.'.php') {
                continue;
            }

            // Quarto giro, evasioni misurate: group use
            // (use Modules\Geo\Models\{State, County};), FQCN come stringa
            // con doppio escape ('Modules\\Geo\\Models\\State') e, dentro
            // Geo, riferimento relativo Models\State dal namespace
            // Modules\Geo\... . Il pattern singolo Geo\Models\X le perdeva.
            $importsModel = preg_match('/Geo\\\\+(?:Models\\\\+(?:'.$model.'\b|\{[^}]*\b'.$model.'\b)|\{[^}]*Models\\\\+'.$model.'\b)/si', $code) === 1;
            $relativeReference = str_starts_with($relative, 'Modules/Geo/app/')
                && ! str_starts_with($relative, 'Modules/Geo/app/Models/')
                && preg_match('/\bModels\\\\'.$model.'\b/i', $code) === 1;
            // Dentro Modules/Geo/app/Models i fratelli si citano senza namespace (Place -> PlaceType, ComuneJson extends GeoJsonModel).
            // La forma minuscola si cerca solo in contesto di classe
            // (state::, new state, extends/instanceof): la parola nuda
            // state/place/address e' anche inglese comune.
            $siblingReference = str_starts_with($relative, 'Modules/Geo/app/Models/')
                && (preg_match('/\b'.$model.'\b/', $code) === 1
                    || preg_match('/(?:\b'.$model.'\s*::|\bnew\s+'.$model.'\b|\bextends\s+'.$model.'\b|\binstanceof\s+'.$model.'\b)/i', $code) === 1);

            if ($importsModel || $relativeReference || $siblingReference) {
                $readers[$model][] = $relative;
            }
        }
    }

    foreach ($readers as $model => $files) {
        sort($files);
        $readers[$model] = $files;
    }

    return $readers;
};

/** @var array<string, list<string>> $allowlist censimento 2026-12-16: puo' solo scendere */
$allowlist = [
    // D46 (#146 opzione B): modelli e policy rimossi, nessun lettore.
    'State' => [],
    'County' => [],
    'Place' => [
        'Modules/Geo/app/Actions/Maps/BuildGeoMapWidgetPayloadAction.php',
        'Modules/Geo/app/Actions/UpdateCoordinatesAction.php',
        'Modules/Geo/app/Filament/Pages/DotswanMap.php',
        'Modules/Geo/app/Filament/Widgets/LocationMapWidget.php',
        'Modules/Geo/app/Filament/Widgets/OSMMapWidget.php',
        'Modules/Geo/app/Models/Policies/PlacePolicy.php',
        'Modules/Geo/app/Models/Traits/HasPlaceTrait.php',
    ],
    'PlaceType' => [
        'Modules/Geo/app/Models/Place.php',
        'Modules/Geo/app/Models/Policies/PlaceTypePolicy.php',
    ],
    'Location' => [
        'Modules/Geo/app/Filament/Resources/LocationResource.php',
        'Modules/Geo/app/Filament/Widgets/LocationMapTableWidget.php',
        'Modules/Geo/app/Models/Policies/LocationPolicy.php',
    ],
    'Address' => [
        'Modules/Geo/app/Actions/Address/FormatAddressAction.php',
        'Modules/Geo/app/Actions/UpdateClientCoordinatesBulkAction.php',
        'Modules/Geo/app/Filament/Resources/AddressResource.php',
        'Modules/Geo/app/Models/Place.php',
        'Modules/Geo/app/Models/Policies/AddressPolicy.php',
        'Modules/Geo/app/Models/Traits/HasAddress.php',
        'Modules/Geo/app/Traits/HasAddresses.php',
    ],
    'ComuneJson' => [
        'Modules/Geo/app/Filament/Forms/LocationForm.php',
        'Modules/Geo/app/Models/Policies/ComuneJsonPolicy.php',
    ],
    'GeoJsonModel' => [
        'Modules/Geo/app/Models/ComuneJson.php',
    ],
];

test('i lettori di produzione della gerarchia legacy possono solo scendere', function () use ($legacyReaders, $allowlist): void {
    foreach ($legacyReaders() as $model => $files) {
        Assert::assertSame(
            [],
            array_values(array_diff($files, $allowlist[$model])),
            $model.': nuovo lettore legacy fuori dal censimento #146; la gerarchia canonica e\' catalogo Sushi + TerritorialLevel (ADR 0009)',
        );
    }
});

test('nessun modulo fuori da Geo importa un modello della gerarchia legacy', function () use ($legacyReaders): void {
    foreach ($legacyReaders() as $model => $files) {
        foreach ($files as $file) {
            Assert::assertStringStartsWith('Modules/Geo/', $file, $model.' letto fuori da Geo: '.$file);
        }
    }
});

test('State e County rimossi come codice e senza lettori (D46, #146 opzione B)', function () use ($legacyReaders): void {
    $readers = $legacyReaders();
    $geo = dirname(__DIR__, 3);

    Assert::assertSame([], $readers['State']);
    Assert::assertSame([], $readers['County']);
    foreach (['app/Models/State.php', 'app/Models/County.php', 'app/Models/Policies/StatePolicy.php', 'app/Models/Policies/CountyPolicy.php', 'database/factories/StateFactory.php', 'database/factories/CountyFactory.php', 'database/seeders/StateSeeder.php', 'database/seeders/CountySeeder.php'] as $removed) {
        Assert::assertFileDoesNotExist($geo.'/'.$removed, $removed.' deve restare rimosso (#146)');
    }
    // Tabelle e migrazioni storiche restano: i dati in produzione non si
    // cancellano da qui e una nuova installazione ricrea lo schema.
    Assert::assertFileExists($geo.'/database/migrations/2025_07_24_000001_create_states_table.php');
    Assert::assertFileExists($geo.'/database/migrations/2025_07_24_000002_create_counties_table.php');
});

test('la gerarchia canonica esiste e la seconda fonte CAP non e tornata', function (): void {
    $models = dirname(__DIR__, 5).'/Modules/Geo/app/Models';

    foreach (['Comune', 'Region', 'Province', 'Locality', 'TerritorialLevel', 'TerritorialLevelMember'] as $canonical) {
        Assert::assertFileExists($models.'/'.$canonical.'.php', 'modello canonico mancante: '.$canonical);
    }

    // #144: geonames_cap eliminata, il CAP si risolve sul catalogo Comune.
    Assert::assertFileDoesNotExist($models.'/GeoNamesCap.php');
});

test('nessun codice di produzione tocca le tabelle del ramo morto via DB::table (quarto e quinto giro #146)', function () use ($normalizeCode, $deadTablePattern): void {
    // Il censimento dei lettori guarda i modelli: DB::table('states') legge
    // e scrive il ramo morto senza importare State, anche col nome
    // concatenato. Solo states/counties: places/addresses sono dominio
    // indirizzi vivo e tabelle generiche di altri moduli.
    $root = dirname(__DIR__, 5);
    $directories = array_filter(
        [...glob($root.'/Modules/*/app'), ...glob($root.'/Modules/*/routes'), ...glob($root.'/Modules/*/config'), ...glob($root.'/Themes/*/app'), ...glob($root.'/Themes/*/src'), $root.'/app', $root.'/routes', $root.'/config', $root.'/bootstrap'],
        static fn (mixed $directory): bool => is_string($directory) && is_dir($directory),
    );

    $offenders = [];
    foreach (Finder::create()->files()->name('*.php')->in($directories) as $file) {
        $code = '';
        foreach (token_get_all(file_get_contents($file->getPathname())) as $token) {
            if (is_array($token) && in_array($token[0], [T_COMMENT, T_DOC_COMMENT], true)) {
                continue;
            }
            $code .= is_array($token) ? $token[1] : $token;
        }
        $joined = $normalizeCode($code);
        if (preg_match($deadTablePattern, $joined) === 1) {
            $offenders[] = substr($file->getPathname(), strlen($root) + 1);
        }
    }

    Assert::assertSame([], $offenders, 'DB::table sul ramo morto State/County (#146)');
});

test('gli orchestratori seeder non popolano il ramo morto State e County', function (): void {
    $seeders = dirname(__DIR__, 5).'/Modules/Geo/database/seeders';
    foreach (['GeoDatabaseSeeder.php', 'GeoDataSeeder.php'] as $file) {
        $code = file_get_contents($seeders.'/'.$file);
        Assert::assertStringNotContainsString('StateSeeder::class', $code, $file.' chiama ancora StateSeeder (#146)');
        Assert::assertStringNotContainsString('CountySeeder::class', $code, $file.' chiama ancora CountySeeder (#146)');
    }
});

test('nessun altro seeder ricrea il ramo morto State e County', function () use ($normalizeCode, $deadTablePattern): void {
    // Gli orchestratori sono gia' guardati sopra; qui si chiude l'evasione:
    // un seeder nuovo (di Geo, di un altro modulo o della radice) che chiami
    // StateSeeder/CountySeeder o i modelli, anche come stringa FQCN, farebbe
    // ripopolare il ramo morto sulle nuove installazioni (#146). Restano
    // fuori solo i due seeder del ramo stesso, in attesa della rimozione.
    // Quarto giro, evasioni misurate: DB::table('states')/('counties')
    // ripopola senza toccare modelli o seeder, anche col nome concatenato
    // ('sta'.'tes', 'State'.'Seeder'); un comando console puo' chiamare il
    // seeder come un orchestrator; i seeder dei temi non erano scansionati.
    $root = dirname(__DIR__, 5);
    $directories = array_filter(
        [
            ...glob($root.'/Modules/*/database/seeders'),
            ...glob($root.'/Themes/*/database/seeders'),
            ...glob($root.'/Modules/*/app/Console'),
            // Quinto giro: una migrazione che chiama il seeder ripopola
            // il ramo morto al deploy, e un comando puo' nascere in
            // routes/console.php o in una closure di rotta.
            ...glob($root.'/Modules/*/database/migrations'),
            ...glob($root.'/Modules/*/routes'),
            $root.'/database/seeders',
            $root.'/database/migrations',
            $root.'/app/Console',
            $root.'/routes',
        ],
        static fn (mixed $directory): bool => is_string($directory) && is_dir($directory),
    );

    $offenders = [];
    foreach (Finder::create()->files()->name('*.php')->in($directories) as $file) {
        $relative = substr($file->getPathname(), strlen($root) + 1);
        if (in_array($relative, [
            // Definizione stessa delle tabelle legacy (D46: modelli e
            // seeder rimossi, migrazioni storiche plain senza modello):
            // una migrazione nuova che le tocca resta segnalata.
            'Modules/Geo/database/migrations/2025_07_24_000001_create_states_table.php',
            'Modules/Geo/database/migrations/2025_07_24_000002_create_counties_table.php',
        ], true)) {
            continue;
        }

        $code = '';
        foreach (token_get_all(file_get_contents($file->getPathname())) as $token) {
            if (is_array($token) && in_array($token[0], [T_COMMENT, T_DOC_COMMENT], true)) {
                continue;
            }
            $code .= is_array($token) ? $token[1] : $token;
        }

        // Forma normalizzata: concatenazioni (anche virgolette miste) ed
        // escape stringa tornano parole intere prima dei pattern, e i
        // nomi di classe/metodo sono case-insensitive in PHP.
        $joined = $normalizeCode($code);

        if (preg_match('/\b(?:StateSeeder|CountySeeder)\b/i', $joined) === 1
            || preg_match('/Geo\\\\+(?:Models\\\\+(?:(?:State|County)\b|\{[^}]*\b(?:State|County)\b)|\{[^}]*Models\\\\+(?:State|County)\b)/si', $joined) === 1
            || preg_match($deadTablePattern, $joined) === 1) {
            $offenders[] = $relative;
        }
    }

    Assert::assertSame([], $offenders, 'seeder che ricrea il ramo morto State/County (#146)');
});

test('la guardia sul ramo morto vede alias, schema, virgolette e chr (settimo giro #146)', function () use ($normalizeCode, $deadTablePattern): void {
    $evasions = [
        "DB::table('states as s')",
        "DB::table('states s')",
        "DB::table('public.states')",
        'DB::table("`states`")',
        "DB::table('sta'.chr(116).'es')",
        'DB::select(\'select * from "states"\')',
        "DB::statement('truncate table states')",
        "DB::statement('delete from public.counties')",
        "protected \$table = 'states';",
        "protected \$table = 'counties';",
        // Undicesimo giro #146: schema nel $table, Schema::, named
        // argument e delete senza from aggiravano il pattern.
        "protected \$table = 'public.states';",
        "protected \$table = 'tenant.counties as c';",
        "Schema::table('states', function () {})",
        "Schema::dropIfExists('counties')",
        "DB::table(table: 'states')",
        "DB::statement('delete states')",
        'DB::select(\'select * from"states"\')',
    ];
    foreach ($evasions as $code) {
        Assert::assertSame(
            1,
            preg_match($deadTablePattern, $normalizeCode($code)),
            'evasione non vista dalla guardia #146: '.$code,
        );
    }

    // Le tabelle vive e i nomi che contengono solo il prefisso non sono il ramo morto.
    foreach (["DB::table('places')", "DB::table('states_history')", "protected \$table = 'addresses';"] as $code) {
        Assert::assertSame(
            0,
            preg_match($deadTablePattern, $normalizeCode($code)),
            'falso positivo della guardia #146: '.$code,
        );
    }
});
