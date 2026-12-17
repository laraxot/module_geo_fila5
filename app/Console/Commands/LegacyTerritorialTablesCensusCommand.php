<?php

declare(strict_types=1);

namespace Modules\Geo\Console\Commands;

use Illuminate\Console\Command;
use Modules\Geo\Actions\Territory\CensusLegacyTerritorialTablesAction;

use function Safe\json_encode;

/**
 * Censimento in sola lettura delle tabelle territoriali legacy (laraxot/module_quaeris_fila5#146, D46).
 *
 * Da lanciare in ogni installazione che usa Geo prima di decidere un drop di `states`/`counties`.
 * Non scrive niente. Esce con 0 anche se trova dati: trovare dati e' un risultato, non un errore.
 * Esce con 1 solo se una tabella candidata non si legge, perche' in quel caso il censimento non e' fatto.
 */
final class LegacyTerritorialTablesCensusCommand extends Command
{
    protected $signature = 'geo:legacy-tables-census
                            {--connection=geo : Connessione del database di Geo}
                            {--json : Stampa il risultato in JSON, da incollare nella issue}';

    protected $description = 'Conta le righe delle tabelle territoriali legacy (states, counties e contesto), in sola lettura';

    public function handle(CensusLegacyTerritorialTablesAction $census): int
    {
        $connectionOption = $this->option('connection');
        $connection = is_string($connectionOption) && $connectionOption !== ''
            ? $connectionOption
            : CensusLegacyTerritorialTablesAction::CONNECTION;

        $rows = $census->execute($connection);

        if ($this->option('json') === true) {
            $this->line(json_encode([
                'connection' => $connection,
                'measured_at' => date('Y-m-d H:i:s'),
                'tables' => $rows,
            ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
        } else {
            $this->table(
                ['tabella', 'candidata al drop', 'righe', 'di cui cancellate', 'ultima modifica', 'verdetto'],
                array_map(static fn (array $row): array => [
                    $row['table'],
                    $row['candidate'] ? 'si' : 'no',
                    $row['rows'] === null ? '-' : (string) $row['rows'],
                    $row['trashed'] === null ? '-' : (string) $row['trashed'],
                    $row['last_change'] ?? '-',
                    $row['verdict'],
                ], $rows),
            );
            $this->line('Solo lettura. Riportare il risultato in laraxot/module_quaeris_fila5#146: il drop lo decide il responsabile del modulo Geo.');
        }

        foreach ($rows as $row) {
            if ($row['candidate'] && $row['verdict'] === CensusLegacyTerritorialTablesAction::VERDICT_UNREADABLE) {
                return self::FAILURE;
            }
        }

        return self::SUCCESS;
    }
}
