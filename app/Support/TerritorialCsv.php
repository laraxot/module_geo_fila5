<?php

declare(strict_types=1);

namespace Modules\Geo\Support;

use function Safe\preg_replace;
use function Safe\preg_split;

/**
 * Legge il CSV dei perimetri territoriali (laraxot/module_quaeris_fila5#142): una riga di intestazione e poi
 * una riga per voce. Separatore `;` (quello dei fogli di calcolo italiani) o `,`, deciso dall'intestazione;
 * BOM di UTF-8 ignorato; righe vuote saltate. Le righe sono indicizzate per nome di colonna, minuscolo.
 *
 * Il numero di riga che restituisce e' quello del file (l'intestazione e' la 1), cosi' chi corregge il file
 * trova la riga dove gli si dice.
 */
final class TerritorialCsv
{
    /**
     * @param  list<string>  $required  colonne che l'intestazione deve avere
     * @return array{rows: list<array{line: int, values: array<string, string>}>, rejected: list<array{line: int, reason: string}>}
     */
    public static function parse(string $content, array $required): array
    {
        $content = preg_replace('/\A\xEF\xBB\xBF/', '', $content);
        $lines = array_map(static fn (mixed $line): string => is_string($line) ? $line : '', preg_split('/\r\n|\n|\r/', $content));

        $headerLine = $lines[0] ?? '';
        $delimiter = str_contains($headerLine, ';') ? ';' : ',';
        $header = array_map(static fn (?string $name): string => strtolower(trim((string) $name)), str_getcsv($headerLine, $delimiter, '"', ''));

        $missing = array_values(array_diff($required, $header));
        if ($missing !== []) {
            return ['rows' => [], 'rejected' => [['line' => 1, 'reason' => 'missing_column:'.implode(',', $missing)]]];
        }

        $rows = [];
        $rejected = [];
        foreach (array_slice($lines, 1, null, true) as $index => $line) {
            if (trim($line) === '') {
                continue;
            }

            $fields = str_getcsv($line, $delimiter, '"', '');
            if (count($fields) !== count($header)) {
                $rejected[] = ['line' => $index + 1, 'reason' => 'malformed_row'];

                continue;
            }

            $values = [];
            foreach ($header as $position => $name) {
                $values[$name] = trim((string) $fields[$position]);
            }
            $rows[] = ['line' => $index + 1, 'values' => $values];
        }

        return ['rows' => $rows, 'rejected' => $rejected];
    }
}
