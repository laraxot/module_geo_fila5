<?php

declare(strict_types=1);

namespace Modules\Geo\Tests\Unit\Models;

use PHPUnit\Framework\Assert;
use Symfony\Component\Finder\Finder;

use function Safe\file_get_contents;
use function Safe\glob;
use function Safe\preg_match;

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
 * - `State`, `County`: nessun lettore applicativo, solo la propria policy. E' il ramo
 *   morto della gerarchia (contesto USA/geonames, nessuna relazione con `Address`).
 * - `Place`, `PlaceType`, `Location`, `Address`: dominio indirizzi/mappe, lettori solo
 *   dentro Geo (widget, resource, trait, due Action). `Address` risolve gia'
 *   regione/provincia/localita' sul catalogo `Comune`, non sulle tabelle legacy.
 * - `ComuneJson`, `GeoJsonModel`: seconda facciata sullo stesso catalogo (resolver
 *   unico); un solo lettore di produzione fuori dalla policy, `LocationForm`.
 * - Fuori da Geo nessun modulo importa nessuno di questi otto modelli.
 * Factory, seeder e migrazioni non sono lettori di produzione e non stanno qui:
 * `StateSeeder`/`CountySeeder` restano chiamati da `GeoDatabaseSeeder` finche' le
 * tabelle esistono.
 *
 * Test puro: legge i sorgenti, nessuna applicazione e nessun database.
 */

/** @return array<string, list<string>> modello legacy => file di produzione che lo leggono, relativi alla radice di laravel/ */
$legacyReaders = static function (): array {
    $root = dirname(__DIR__, 5);
    $directories = [];
    foreach ([...glob($root.'/Modules/*/app'), ...glob($root.'/Themes/*/app'), ...glob($root.'/Themes/*/src'), ...glob($root.'/app')] as $directory) {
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

        foreach ($models as $model) {
            if ($relative === 'Modules/Geo/app/Models/'.$model.'.php') {
                continue;
            }

            $importsModel = preg_match('/Geo\\\\Models\\\\'.$model.'\b/', $code) === 1;
            // Dentro Modules/Geo/app/Models i fratelli si citano senza namespace (Place -> PlaceType, ComuneJson extends GeoJsonModel).
            $siblingReference = str_starts_with($relative, 'Modules/Geo/app/Models/')
                && preg_match('/\b'.$model.'\b/', $code) === 1;

            if ($importsModel || $siblingReference) {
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
    'State' => [
        'Modules/Geo/app/Models/Policies/StatePolicy.php',
    ],
    'County' => [
        'Modules/Geo/app/Models/Policies/CountyPolicy.php',
    ],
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

test('State e County non hanno lettori applicativi, solo la propria policy', function () use ($legacyReaders): void {
    $readers = $legacyReaders();

    Assert::assertSame([], array_values(array_diff($readers['State'], ['Modules/Geo/app/Models/Policies/StatePolicy.php'])));
    Assert::assertSame([], array_values(array_diff($readers['County'], ['Modules/Geo/app/Models/Policies/CountyPolicy.php'])));
});

test('la gerarchia canonica esiste e la seconda fonte CAP non e tornata', function (): void {
    $models = dirname(__DIR__, 5).'/Modules/Geo/app/Models';

    foreach (['Comune', 'Region', 'Province', 'Locality', 'TerritorialLevel', 'TerritorialLevelMember'] as $canonical) {
        Assert::assertFileExists($models.'/'.$canonical.'.php', 'modello canonico mancante: '.$canonical);
    }

    // #144: geonames_cap eliminata, il CAP si risolve sul catalogo Comune.
    Assert::assertFileDoesNotExist($models.'/GeoNamesCap.php');
});
