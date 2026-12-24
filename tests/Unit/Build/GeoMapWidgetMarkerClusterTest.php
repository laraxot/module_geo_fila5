<?php

declare(strict_types=1);

use Webmozart\Assert\Assert;

use function Safe\file;
use function Safe\file_get_contents;
use function Safe\json_decode;
use function Safe\preg_match;

/*
 * #1284: leaflet.markercluster 2.x (aggiornamento Dependabot) e' un modulo ES.
 * Non distribuisce piu' `dist/MarkerCluster.css` e non aggiunge
 * `L.markerClusterGroup` a Leaflet: la build si fermava sul CSS e, anche
 * superato quello, la mappa della dashboard avrebbe dato TypeError al primo
 * disegno. La classe si importa per nome e il CSS delle animazioni e' la copia
 * del modulo.
 */
test('la mappa della dashboard usa leaflet.markercluster come modulo ES', function (): void {
    $root = dirname(__DIR__, 3);
    $widget = file_get_contents($root.'/resources/js/widgets/geo-map-widget.js');

    expect($widget)->toContain("import { MarkerClusterGroup } from 'leaflet.markercluster';")
        ->and($widget)->toContain('new MarkerClusterGroup(')
        ->and($widget)->not->toContain('L.markerClusterGroup(')
        ->and($widget)->not->toContain('leaflet.markercluster/dist/MarkerCluster.css');

    preg_match("/import markerClusterCss from '([^'?]+)\\?inline';/", $widget, $css);
    $cssPath = $css[1] ?? null;
    expect($cssPath)->toBeString();
    Assert::string($cssPath);
    expect(file_exists($root.'/resources/js/widgets/'.$cssPath))->toBeTrue();
});

/*
 * #1284: la regola `assets/` del .gitignore della radice non era ancorata e
 * ignorava `Modules/Geo/public/assets`: era versionato solo il manifest, che
 * puntava a file assenti dopo ogni clone. Il server non compila, quindi in
 * produzione mancavano gli script delle mappe.
 */
test('gli asset compilati del modulo non sono ignorati da git', function (): void {
    $repo = dirname(__DIR__, 6);
    $gitignore = $repo.'/.gitignore';
    if (! is_file($gitignore)) {
        $this->markTestSkipped('.gitignore della radice non trovato');
    }
    $lines = array_map('trim', file($gitignore));
    expect($lines)->not->toContain('assets/')
        ->and($lines)->toContain('/assets/');

    $manifest = json_decode(file_get_contents(dirname(__DIR__, 3).'/public/manifest.json'), true);
    expect($manifest)->toBeArray();
    Assert::isArray($manifest);
    foreach ($manifest as $entry) {
        Assert::isArray($entry);
        $file = $entry['file'] ?? null;
        Assert::string($file);
        expect(is_file(dirname(__DIR__, 3).'/public/'.$file))->toBeTrue($file);
    }
});
