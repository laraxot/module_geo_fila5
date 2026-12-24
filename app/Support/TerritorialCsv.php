<?php

declare(strict_types=1);

namespace Modules\Geo\Support;

use function Safe\fclose;
use function Safe\fgetcsv;
use function Safe\fopen;
use function Safe\fwrite;
use function Safe\preg_replace;
use function Safe\rewind;

/**
 * Legge il CSV dei perimetri territoriali (laraxot/module_quaeris_fila5#142): una riga di intestazione e poi
 * una riga per voce. Separatore `;` (quello dei fogli di calcolo italiani) o `,`, deciso dall'intestazione;
 * BOM di UTF-8 ignorato; righe vuote saltate. Le righe sono indicizzate per nome di colonna, minuscolo.
 *
 * Il numero di riga che restituisce e' quello del file (l'intestazione e' la 1), cosi' chi corregge il file
 * trova la riga dove gli si dice.
 *
 * Un file senza righe dati e' uno scarto (`empty_file`), non un caricamento riuscito a vuoto: un
 * perimetro troncato non deve sembrare caricato. Una colonna duplicata in intestazione e' uno scarto
 * (`duplicate_column:<nome>`): prima il secondo valore sovrascriveva il primo in silenzio. Anche una
 * colonna non dichiarata e' uno scarto (`unknown_column:<nome>`, quarto giro #142): una colonna
 * `fonte` per riga veniva ignorata e chi caricava credeva di averla dichiarata. L'intestazione e'
 * un'allowlist, come il payload dei contatti. Solo UTF-8 (quinto giro #142): un file Windows-1252
 * da Excel in italiano e uno scarto `invalid_encoding`, non un nome grezzo verso il database.
 * Campi quotati multilinea letti come un record solo, intestazioni NBSP/fullwidth normalizzate (sesto giro).
 */
final class TerritorialCsv
{
    /**
     * @param  list<string>  $required  colonne che l'intestazione deve avere
     * @return array{rows: list<array{line: int, values: array<string, string>}>, rejected: list<array{line: int, reason: string}>}
     */
    public static function parse(string $content, array $required): array
    {
        if (! mb_check_encoding($content, 'UTF-8')) {
            return ['rows' => [], 'rejected' => [['line' => 1, 'reason' => 'invalid_encoding']]];
        }
        $content = preg_replace('/\A\xEF\xBB\xBF/', '', $content);

        // Lettura a stream con fgetcsv (sesto giro #142): un campo
        // quotato con a capo interno e' un record solo, come nel CSV
        // contatti; lo split per righe fisiche lo spezzava in due
        // righe malformate. La numerazione resta quella del file.
        $firstLine = explode("\n", $content, 2)[0];
        $delimiter = str_contains($firstLine, ';') ? ';' : ',';

        $stream = fopen('php://temp', 'r+b');
        try {
            if ($content !== '') {
                fwrite($stream, $content);
            }
            rewind($stream);

            $headerRecord = fgetcsv($stream, null, $delimiter, '"', '');
            $header = \is_array($headerRecord)
                ? array_map(static fn ($name): string => self::normalizeHeaderName(is_string($name) ? $name : ''), $headerRecord)
                : [];

            $missing = array_values(array_diff($required, $header));
            if ($missing !== []) {
                return ['rows' => [], 'rejected' => [['line' => 1, 'reason' => 'missing_column:'.implode(',', $missing)]]];
            }

            $duplicates = array_keys(array_filter(array_count_values($header), static fn (int $count): bool => $count > 1));
            if ($duplicates !== []) {
                return ['rows' => [], 'rejected' => [['line' => 1, 'reason' => 'duplicate_column:'.implode(',', $duplicates)]]];
            }

            $unknown = array_values(array_diff($header, $required));
            if ($unknown !== []) {
                $names = array_map(static fn (string $name): string => $name === '' ? '(vuota)' : $name, $unknown);

                return ['rows' => [], 'rejected' => [['line' => 1, 'reason' => 'unknown_column:'.implode(',', $names)]]];
            }

            $rows = [];
            $rejected = [];
            $nextLine = 2 + substr_count(implode('', array_filter(\is_array($headerRecord) ? $headerRecord : [], 'is_string')), "\n");
            while (($fields = fgetcsv($stream, null, $delimiter, '"', '')) !== false) {
                $lineNumber = $nextLine;
                $nextLine += 1 + substr_count(implode('', array_filter($fields, 'is_string')), "\n");
                if ($fields === [null]
                    || (\count($fields) === 1 && is_string($fields[0]) && trim($fields[0]) === '')) {
                    continue;
                }
                if (\count($fields) !== \count($header)) {
                    $rejected[] = ['line' => $lineNumber, 'reason' => 'malformed_row'];

                    continue;
                }

                $values = [];
                foreach ($header as $position => $name) {
                    $values[$name] = self::trimUnicode(is_string($fields[$position]) ? $fields[$position] : '');
                }
                $rows[] = ['line' => $lineNumber, 'values' => $values];
            }
        } finally {
            fclose($stream);
        }

        if ($rows === [] && $rejected === []) {
            $rejected[] = ['line' => 1, 'reason' => 'empty_file'];
        }

        return ['rows' => $rows, 'rejected' => $rejected];
    }

    /**
     * Intestazione in forma canonica (sesto giro #142): NFKC (fullwidth
     * = stessa colonna), bordi Unicode (NBSP) ripuliti, controlli e
     * caratteri di formato rimossi cosi' il motivo di scarto non
     * trasporta byte grezzi dell'intestazione.
     */
    private static function normalizeHeaderName(string $name): string
    {
        if (class_exists(\Normalizer::class)) {
            $normalized = \Normalizer::normalize($name, \Normalizer::FORM_KC);
            if (\is_string($normalized)) {
                $name = $normalized;
            }
        }
        $name = preg_replace('/[\p{Cc}\p{Cf}]/u', '', $name) ?? $name;

        return strtolower(self::trimUnicode($name));
    }

    private static function trimUnicode(string $value): string
    {
        return preg_replace('/\A[\s\p{Z}\x{FEFF}]+|[\s\p{Z}\x{FEFF}]+\z/u', '', $value) ?? trim($value);
    }
}
