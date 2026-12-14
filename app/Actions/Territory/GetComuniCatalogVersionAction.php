<?php

declare(strict_types=1);

namespace Modules\Geo\Actions\Territory;

use Modules\Geo\Models\Comune;
use Spatie\QueueableAction\QueueableAction;

use function Safe\file_get_contents;
use function Safe\filemtime;
use function Safe\filesize;
use function Safe\json_decode;
use function Safe\preg_replace;

/**
 * La versione del catalogo dei comuni su cui e' calcolato un numero (REQ-12, laraxot/module_quaeris_fila5#145).
 *
 * Il catalogo e' un file JSON senza data ne' fonte e senza storia: aggiornarlo cambia il passato insieme al
 * presente. Qui non si inventa una versione: si prende l'impronta SHA-256 del contenuto, che identifica quel
 * file e nessun altro, e si leggono `source` e `reference_date` dal file accanto `<catalogo>.meta.json`, dove
 * il proprietario del dato li dichiara quando li conosce. Finche' non li dichiara restano `null`: «fonte non
 * dichiarata» e' la risposta onesta, e un export che cita l'impronta permette di dire quale file ha prodotto
 * quale numero.
 *
 * `version` e' `sha256:` + i primi 12 caratteri dell'impronta, da citare negli export e nei report.
 */
final class GetComuniCatalogVersionAction
{
    use QueueableAction;

    /** @var array<string, array{version: string, sha256: string, comuni: int, source: string|null, reference_date: string|null}> */
    private static array $memo = [];

    /**
     * @param  string|null  $path  null = il file letto da `Comune`
     * @return array{version: string, sha256: string, comuni: int, source: string|null, reference_date: string|null}
     */
    public function execute(?string $path = null): array
    {
        $path ??= (new Comune)->getJsonFile();
        $stamp = $path.'|'.filemtime($path).'|'.filesize($path);

        return self::$memo[$stamp] ??= $this->read($path);
    }

    /**
     * @return array{version: string, sha256: string, comuni: int, source: string|null, reference_date: string|null}
     */
    private function read(string $path): array
    {
        $content = file_get_contents($path);
        $sha256 = hash('sha256', $content);
        $decoded = json_decode($content, true);
        $meta = $this->meta($path);

        return [
            'version' => 'sha256:'.substr($sha256, 0, 12),
            'sha256' => $sha256,
            'comuni' => is_array($decoded) ? count($decoded) : 0,
            'source' => $meta['source'],
            'reference_date' => $meta['reference_date'],
        ];
    }

    /**
     * @return array{source: string|null, reference_date: string|null}
     */
    private function meta(string $path): array
    {
        $metaPath = preg_replace('/\.json\z/', '', $path).'.meta.json';
        if (! is_file($metaPath)) {
            return ['source' => null, 'reference_date' => null];
        }

        $meta = json_decode(file_get_contents($metaPath), true);
        if (! is_array($meta)) {
            return ['source' => null, 'reference_date' => null];
        }

        $source = $meta['source'] ?? null;
        $date = $meta['reference_date'] ?? null;

        return [
            'source' => is_string($source) && trim($source) !== '' ? $source : null,
            'reference_date' => is_string($date) && trim($date) !== '' ? $date : null,
        ];
    }
}
