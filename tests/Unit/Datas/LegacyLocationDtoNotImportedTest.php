<?php

declare(strict_types=1);

namespace Modules\Geo\Tests\Unit\Datas;

use PHPUnit\Framework\Assert;
use Symfony\Component\Finder\Finder;

use function Safe\file_get_contents;
use function Safe\glob;
use function Safe\preg_match;

/*
 * module_quaeris_fila5#146 (REQ-12): le due copie di `LocationDTO` (`Datas` e `DataTransferObjects`) sono state tolte
 * perche' nessun codice di produzione le importava, solo i loro test. Questa guardia ne impedisce il ritorno: il codice
 * che serve una posizione importa `Datas\LocationData`. Solo sorgenti, nessuna applicazione e nessun database.
 */

/**
 * @return list<string> i file di produzione che importano una copia legacy, relativi alla radice di laravel/
 */
function filesImportingLegacyLocationDto(): array
{
    $root = dirname(__DIR__, 5);
    $directories = [];
    foreach ([...glob($root.'/Modules/*/app'), ...glob($root.'/Themes/*/app'), ...glob($root.'/Themes/*/src'), ...glob($root.'/app')] as $directory) {
        if (is_string($directory)) {
            $directories[] = $directory;
        }
    }

    $legacyFiles = [
        $root.'/Modules/Geo/app/Datas/LocationDTO.php',
        $root.'/Modules/Geo/app/DataTransferObjects/LocationDTO.php',
    ];

    $offenders = [];
    foreach (Finder::create()->files()->name('*.php')->in($directories) as $file) {
        if (in_array($file->getPathname(), $legacyFiles, true)) {
            continue;
        }

        if (preg_match('/Geo\\\\(?:Datas|DataTransferObjects)\\\\LocationDTO\b/', file_get_contents($file->getPathname())) === 1) {
            $offenders[] = substr($file->getPathname(), strlen($root) + 1);
        }
    }
    sort($offenders);

    return $offenders;
}

test('nessun file di produzione importa una copia di LocationDTO', function (): void {
    Assert::assertSame([], filesImportingLegacyLocationDto());
});

test('le due copie di LocationDTO non esistono piu', function (): void {
    $root = dirname(__DIR__, 5).'/Modules/Geo/app';

    Assert::assertFileDoesNotExist($root.'/Datas/LocationDTO.php');
    Assert::assertFileDoesNotExist($root.'/DataTransferObjects/LocationDTO.php');
});
