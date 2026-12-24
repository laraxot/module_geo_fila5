<?php

declare(strict_types=1);

use function Safe\file_get_contents;
use function Safe\preg_match;

/*
 * Un solo punto dice qual e' il catalogo dei comuni, module_quaeris_fila5#146 (REQ-12).
 *
 * Il percorso lo decide `GetItalianMunicipalitiesPathAction`: l'unico file con la stringa `comuni-istat.json`.
 * Il vecchio campione `comuni.json` (4 righe, `regione` come testo) resta citato da due file di
 * legacy (pipeline di contenuto tenant, non il catalogo), elencati qui: l'elenco puo' solo scendere.
 * Fino al 2026-12-16 questo test puntava a `tests/app` (dirname sbagliato) e falliva prima di
 * misurare: la guardia esisteva ma non aveva mai girato. Chi aggiunge un riferimento a un catalogo in un altro
 * file fa fallire il test, invece di creare un secondo punto che decide.
 *
 * Test puro: legge i sorgenti con il tokenizer, nessuna app e nessun DB. Le stringhe nei commenti non contano.
 */

/** @return array<string, list<string>> percorso relativo a `app/` => stringhe che nominano un catalogo */
$catalogLiteralsByFile = static function (): array {
    $root = dirname(__DIR__, 4).'/app';
    $found = [];

    $files = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($root, FilesystemIterator::SKIP_DOTS));
    foreach ($files as $file) {
        if (! $file instanceof SplFileInfo || $file->getExtension() !== 'php') {
            continue;
        }

        foreach (token_get_all(file_get_contents($file->getPathname())) as $token) {
            if (is_array($token) && $token[0] === T_CONSTANT_ENCAPSED_STRING && preg_match('/comuni(-istat)?\.json/', $token[1]) === 1) {
                $found[substr($file->getPathname(), strlen($root) + 1)][] = $token[1];
            }
        }
    }

    ksort($found);

    return $found;
};

test('solo GetItalianMunicipalitiesPathAction nomina il catalogo completo', function () use ($catalogLiteralsByFile): void {
    $withFullCatalog = [];
    foreach ($catalogLiteralsByFile() as $file => $literals) {
        foreach ($literals as $literal) {
            if (str_contains($literal, 'comuni-istat.json')) {
                $withFullCatalog[] = $file;
            }
        }
    }

    expect($withFullCatalog)->toBe(['Actions/GeoData/GetItalianMunicipalitiesPathAction.php']);
});

test('i riferimenti al vecchio campione comuni.json possono solo scendere', function () use ($catalogLiteralsByFile): void {
    $legacy = [
        'Console/Commands/SushiCommand.php',
        'Models/Traits/SushiToJsons.php',
    ];

    $withSample = [];
    foreach ($catalogLiteralsByFile() as $file => $literals) {
        foreach ($literals as $literal) {
            if (str_contains($literal, 'comuni.json')) {
                $withSample[] = $file;
            }
        }
    }

    expect(array_values(array_diff(array_unique($withSample), $legacy)))->toBe([]);
});
