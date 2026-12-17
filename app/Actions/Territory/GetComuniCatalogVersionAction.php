<?php

declare(strict_types=1);

namespace Modules\Geo\Actions\Territory;

use Modules\Geo\Models\Comune;
use Modules\Geo\Support\ValidityPeriod;
use Spatie\QueueableAction\QueueableAction;

use function Safe\file_get_contents;
use function Safe\filemtime;
use function Safe\filesize;
use function Safe\hash_file;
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
        // Anche il meta nella chiave (quarto giro #145): dichiarare fonte
        // e data dopo la prima lettura non deve restare invisibile fino
        // al riavvio del worker, o l'export cita «non dichiarata» a vuoto.
        $metaPath = preg_replace('/\.json\z/', '', $path).'.meta.json';
        // Impronta del meta nella chiave (D59, #145): riscritto nello
        // stesso secondo e con la stessa dimensione (data corretta
        // 2999 -> 2020) restava invisibile al worker fino al riavvio.
        $metaStamp = is_file($metaPath) ? hash_file('sha256', $metaPath) : 'none';
        $stamp = $path.'|'.filemtime($path).'|'.filesize($path).'|'.$metaStamp;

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
        $meta = $this->meta($path, $sha256);

        return [
            'version' => 'sha256:'.substr($sha256, 0, 12),
            'sha256' => $sha256,
            'comuni' => is_array($decoded) && array_is_list($decoded) ? count($decoded) : 0,
            'source' => $meta['source'],
            'reference_date' => $meta['reference_date'],
        ];
    }

    /**
     * La provenienza si cita solo se il meta porta l'impronta di
     * questo file (D59, #145): catalogo sostituito senza aggiornare
     * il meta, o meta senza impronta, e l'export citava fonte e
     * data di un altro file. Senza coincidenza restano null onesti,
     * come quando il meta non c'e'.
     *
     * @return array{source: string|null, reference_date: string|null}
     */
    private function meta(string $path, string $sha256): array
    {
        $metaPath = preg_replace('/\.json\z/', '', $path).'.meta.json';
        if (! is_file($metaPath)) {
            return ['source' => null, 'reference_date' => null];
        }

        $meta = json_decode(file_get_contents($metaPath), true);
        if (! is_array($meta)) {
            return ['source' => null, 'reference_date' => null];
        }

        $declaredSha = $meta['sha256'] ?? null;
        if (! is_string($declaredSha) || ! hash_equals($sha256, strtolower(trim($declaredSha)))) {
            return ['source' => null, 'reference_date' => null];
        }

        $source = $meta['source'] ?? null;
        $date = $meta['reference_date'] ?? null;

        // Una data meta che non e' una data vera non si cita in export
        // (quarto giro #145): «ieri» non e' la versione del catalogo.
        $date = is_string($date) ? trim($date) : null;

        return [
            'source' => is_string($source) && trim($source) !== '' ? trim($source) : null,
            // Una data futura non e' la data di un catalogo esistente.
            'reference_date' => $date !== null && ValidityPeriod::isDate($date) && $date <= date('Y-m-d') ? $date : null,
        ];
    }
}
