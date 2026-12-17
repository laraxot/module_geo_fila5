<?php

declare(strict_types=1);

namespace Modules\Geo\Actions\Territory;

use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Spatie\QueueableAction\QueueableAction;

/**
 * Quante righe stanno nelle tabelle del ramo territoriale legacy, in sola lettura
 * (laraxot/module_quaeris_fila5#146, decisione D46 opzione B).
 *
 * D46 ha tolto il codice di `State` e `County` (nessun lettore in nessun progetto
 * laraxot, censimento di codice del 2026-12-17) e ha lasciato le tabelle `states` e
 * `counties`: se in produzione contengono dati, una migrazione non li cancella. Il
 * passo che resta e' guardare quei dati. Questa Action e' lo strumento per farlo:
 * chi ha accesso alla produzione la lancia (comando `geo:legacy-tables-census`) e
 * riporta il risultato nella issue.
 *
 * Non cancella niente e non propone un drop da sola: il verdetto dice solo se la
 * tabella e' vuota. Il drop, se mai, e' una decisione del responsabile del modulo
 * Geo, condiviso con altri progetti, e va fatto in ogni installazione dopo lo
 * stesso controllo.
 *
 * Le altre tabelle a gerarchia (`places`, `place_types`, `locations`, `addresses`)
 * compaiono per contesto ma non sono candidate: secondo D46 sono il dominio degli
 * indirizzi, e TechPlanner e module_food le usano.
 *
 * @phpstan-type TableCensus array{table: string, candidate: bool, exists: bool, rows: int|null, trashed: int|null, last_change: string|null, verdict: string}
 */
final class CensusLegacyTerritorialTablesAction
{
    use QueueableAction;

    public const string CONNECTION = 'geo';

    /** Tabelle senza modello dopo D46: le sole candidate a un eventuale drop. */
    public const array CANDIDATES = ['states', 'counties'];

    /** Tabelle a gerarchia ancora con modello e lettori: solo contesto. */
    public const array CONTEXT = ['places', 'place_types', 'locations', 'addresses'];

    public const string VERDICT_ABSENT = 'assente';

    public const string VERDICT_EMPTY = 'vuota';

    public const string VERDICT_HAS_DATA = 'contiene dati';

    public const string VERDICT_UNREADABLE = 'non leggibile';

    public const string VERDICT_IN_USE = 'in uso (dominio indirizzi)';

    /**
     * @return list<TableCensus>
     */
    public function execute(?string $connection = null): array
    {
        $connection ??= self::CONNECTION;
        $out = [];

        foreach ([...self::CANDIDATES, ...self::CONTEXT] as $table) {
            $out[] = $this->censusOf($connection, $table);
        }

        return $out;
    }

    /**
     * Passo puro: il verdetto di una tabella dai suoi numeri.
     *
     * Una riga cancellata logicamente (`deleted_at`) e' ancora un dato: conta. Un
     * conteggio non letto (`null`) non e' zero: la tabella resta «non leggibile»,
     * mai «vuota».
     */
    public static function verdict(bool $candidate, bool $exists, ?int $rows): string
    {
        if (! $exists) {
            return self::VERDICT_ABSENT;
        }
        if ($rows === null) {
            return self::VERDICT_UNREADABLE;
        }
        if (! $candidate) {
            return self::VERDICT_IN_USE;
        }

        return $rows === 0 ? self::VERDICT_EMPTY : self::VERDICT_HAS_DATA;
    }

    /**
     * @return TableCensus
     */
    private function censusOf(string $connection, string $table): array
    {
        $candidate = in_array($table, self::CANDIDATES, true);

        try {
            $schema = Schema::connection($connection);
            $exists = $schema->hasTable($table);
        } catch (QueryException) {
            return self::row($table, $candidate, false, null, null, null, self::VERDICT_UNREADABLE);
        }

        if (! $exists) {
            return self::row($table, $candidate, false, null, null, null, self::VERDICT_ABSENT);
        }

        $rows = null;
        $trashed = null;
        $lastChange = null;
        try {
            $query = DB::connection($connection)->table($table);
            // Tutte le righe, anche quelle con `deleted_at`: sono dati che un drop toglierebbe.
            $rows = $query->count();
            if ($schema->hasColumn($table, 'deleted_at')) {
                $trashed = DB::connection($connection)->table($table)->whereNotNull('deleted_at')->count();
            }
            if ($schema->hasColumn($table, 'updated_at')) {
                $max = DB::connection($connection)->table($table)->max('updated_at');
                $lastChange = is_scalar($max) ? (string) $max : null;
            }
        } catch (QueryException) {
            $rows = null;
        }

        return self::row($table, $candidate, true, $rows, $trashed, $lastChange, self::verdict($candidate, true, $rows));
    }

    /**
     * @return TableCensus
     */
    private static function row(string $table, bool $candidate, bool $exists, ?int $rows, ?int $trashed, ?string $lastChange, string $verdict): array
    {
        return [
            'table' => $table,
            'candidate' => $candidate,
            'exists' => $exists,
            'rows' => $rows,
            'trashed' => $trashed,
            'last_change' => $lastChange,
            'verdict' => $verdict,
        ];
    }
}
