<?php

declare(strict_types=1);

namespace Modules\Geo\Support;

use function Safe\preg_match;

/**
 * Controlla le righe di un CSV di perimetri prima di scrivere (laraxot/module_quaeris_fila5#142, #145). Funzioni
 * pure: le righe esistenti arrivano come argomento, niente database.
 *
 * Il file si applica TUTTO o NIENTE (lo decide `ImportTerritorialLevelsAction`): un perimetro caricato a meta'
 * e' un perimetro sbagliato che nessuno vede. Ogni motivo di scarto e' un codice stabile, con la riga del file.
 *
 * Formato `levels`: `tipo;codice;nome;valid_from;valid_to`. Formato `members`: `tipo;codice;comune;valid_from;valid_to`.
 * Le date sono `Y-m-d`, `valid_to` e' l'ultimo giorno di validita' e puo' mancare. I tipi `comune`, `provincia` e
 * `regione` sono riservati: vengono dal catalogo ISTAT e una riga qui li oscurerebbe.
 *
 * Invariante dei membri: dentro lo stesso tipo di livello un comune sta in un solo livello alla volta (i livelli
 * di un tipo sono una partizione). Con due appartenenze in sovrapposizione la somma dei livelli supererebbe il
 * totale e un comune verrebbe contato due volte.
 *
 * @phpstan-type LevelRecord array{type: string, code: string, name: string, valid_from: string, valid_to: string|null}
 * @phpstan-type LevelRow array{id: int, type: string, code: string, name: string, source?: string|null, valid_from: string, valid_to: string|null}
 * @phpstan-type MemberRow array{level_id: int, type: string, code: string, comune_code: string, source?: string|null, valid_from: string, valid_to: string|null}
 * @phpstan-type Rejected array{line: int, reason: string}
 */
final class TerritorialRowsValidator
{
    /** I tipi che esistono gia' come livelli del catalogo. */
    public const array RESERVED_TYPES = ['comune', 'provincia', 'regione'];

    public const array LEVEL_COLUMNS = ['tipo', 'codice', 'nome', 'valid_from', 'valid_to'];

    public const array MEMBER_COLUMNS = ['tipo', 'codice', 'comune', 'valid_from', 'valid_to'];

    /**
     * @param  list<array{line: int, values: array<string, string>}>  $rows
     * @param  list<LevelRow>  $existing  le versioni di livello gia' in tabella
     * @return array{rows: list<array{line: int, action: 'create'|'update'|'unchanged', level: LevelRecord}>, rejected: list<Rejected>}
     */
    public static function levels(array $rows, array $existing, ?string $source = null): array
    {
        /** @var array<string, array<string, ValidityPeriod>> $periods type|code => chiave versione => periodo */
        $periods = [];
        /** @var array<string, LevelRow> $existingByKey */
        $existingByKey = [];
        foreach ($existing as $level) {
            $key = self::levelKey($level['type'], $level['code'], $level['valid_from']);
            $existingByKey[$key] = $level;
            $periods[$level['type'].'|'.$level['code']][$key] = new ValidityPeriod($level['valid_from'], $level['valid_to']);
        }

        $accepted = [];
        $rejected = [];
        $seen = [];
        foreach ($rows as $row) {
            $record = self::levelRecord($row['values']);
            if (is_string($record)) {
                $rejected[] = ['line' => $row['line'], 'reason' => $record];

                continue;
            }

            $key = self::levelKey($record['type'], $record['code'], $record['valid_from']);
            if (isset($seen[$key])) {
                $rejected[] = ['line' => $row['line'], 'reason' => 'duplicate_in_file'];

                continue;
            }
            $seen[$key] = true;

            $period = new ValidityPeriod($record['valid_from'], $record['valid_to']);
            if (self::overlapsOther($periods[$record['type'].'|'.$record['code']] ?? [], $key, $period)) {
                $rejected[] = ['line' => $row['line'], 'reason' => 'overlaps_other_version'];

                continue;
            }
            $periods[$record['type'].'|'.$record['code']][$key] = $period;

            $current = $existingByKey[$key] ?? null;
            // Una fonte nuova su una riga altrimenti identica e' un update, non `unchanged`:
            // altrimenti dichiarare la fonte su righe gia' caricate non la scriverebbe mai (#142).
            $action = match (true) {
                $current === null => 'create',
                $current['name'] === $record['name'] && $current['valid_to'] === $record['valid_to']
                    && ($source === null || ($current['source'] ?? null) === $source) => 'unchanged',
                default => 'update',
            };
            $accepted[] = ['line' => $row['line'], 'action' => $action, 'level' => $record];
        }

        return ['rows' => $accepted, 'rejected' => $rejected];
    }

    /**
     * @param  list<array{line: int, values: array<string, string>}>  $rows
     * @param  list<LevelRow>  $levels  le versioni di livello in tabella: i membri si agganciano a queste
     * @param  list<MemberRow>  $existing  le appartenenze gia' in tabella
     * @param  array<string, mixed>  $catalogCodes  i codici ISTAT del catalogo, come chiavi
     * @return array{rows: list<array{line: int, action: 'create'|'update'|'unchanged', level_id: int, comune_code: string, valid_from: string, valid_to: string|null}>, rejected: list<Rejected>}
     */
    public static function members(array $rows, array $levels, array $existing, array $catalogCodes, ?string $source = null): array
    {
        /** @var array<string, list<array{id: int, period: ValidityPeriod}>> $versions type|code => versioni */
        $versions = [];
        foreach ($levels as $level) {
            $versions[$level['type'].'|'.$level['code']][] = ['id' => $level['id'], 'period' => new ValidityPeriod($level['valid_from'], $level['valid_to'])];
        }

        /** @var array<string, array<string, ValidityPeriod>> $partition type|comune => chiave appartenenza => periodo */
        $partition = [];
        /** @var array<string, MemberRow> $existingByKey */
        $existingByKey = [];
        foreach ($existing as $member) {
            $key = self::memberKey($member['level_id'], $member['comune_code'], $member['valid_from']);
            $existingByKey[$key] = $member;
            $partition[$member['type'].'|'.$member['comune_code']][$key] = new ValidityPeriod($member['valid_from'], $member['valid_to']);
        }

        $accepted = [];
        $rejected = [];
        $seen = [];
        foreach ($rows as $row) {
            $result = self::memberRecord($row['values'], $versions, $catalogCodes);
            if (is_string($result)) {
                $rejected[] = ['line' => $row['line'], 'reason' => $result];

                continue;
            }

            $key = self::memberKey($result['level_id'], $result['comune_code'], $result['valid_from']);
            if (isset($seen[$key])) {
                $rejected[] = ['line' => $row['line'], 'reason' => 'duplicate_in_file'];

                continue;
            }
            $seen[$key] = true;

            $period = new ValidityPeriod($result['valid_from'], $result['valid_to']);
            $partitionKey = $result['type'].'|'.$result['comune_code'];
            if (self::overlapsOther($partition[$partitionKey] ?? [], $key, $period)) {
                $rejected[] = ['line' => $row['line'], 'reason' => 'comune_already_in_level_of_type'];

                continue;
            }
            $partition[$partitionKey][$key] = $period;

            $current = $existingByKey[$key] ?? null;
            $accepted[] = [
                'line' => $row['line'],
                'action' => match (true) {
                    $current === null => 'create',
                    $current['valid_to'] === $result['valid_to']
                        && ($source === null || ($current['source'] ?? null) === $source) => 'unchanged',
                    default => 'update',
                },
                'level_id' => $result['level_id'],
                'comune_code' => $result['comune_code'],
                'valid_from' => $result['valid_from'],
                'valid_to' => $result['valid_to'],
            ];
        }

        return ['rows' => $accepted, 'rejected' => $rejected];
    }

    /**
     * @param  array<string, string>  $values
     * @return LevelRecord|string il record, o il codice del motivo di scarto
     */
    private static function levelRecord(array $values): array|string
    {
        $type = strtolower($values['tipo'] ?? '');
        if (preg_match('/\A[a-z][a-z0-9_]{1,31}\z/', $type) !== 1) {
            return 'type_invalid';
        }
        if (in_array($type, self::RESERVED_TYPES, true)) {
            return 'type_reserved';
        }

        $code = $values['codice'] ?? '';
        if ($code === '' || mb_strlen($code) > 32) {
            return 'code_invalid';
        }

        $name = $values['nome'] ?? '';
        if ($name === '' || mb_strlen($name) > 255) {
            return 'name_invalid';
        }

        $period = self::period($values['valid_from'] ?? '', $values['valid_to'] ?? '');
        if (is_string($period)) {
            return $period;
        }

        return ['type' => $type, 'code' => $code, 'name' => $name, 'valid_from' => $period->validFrom, 'valid_to' => $period->validTo];
    }

    /**
     * @param  array<string, string>  $values
     * @param  array<string, list<array{id: int, period: ValidityPeriod}>>  $versions
     * @param  array<string, mixed>  $catalogCodes
     * @return array{level_id: int, type: string, comune_code: string, valid_from: string, valid_to: string|null}|string
     */
    private static function memberRecord(array $values, array $versions, array $catalogCodes): array|string
    {
        $type = strtolower($values['tipo'] ?? '');
        $code = $values['codice'] ?? '';

        $period = self::period($values['valid_from'] ?? '', $values['valid_to'] ?? '');
        if (is_string($period)) {
            return $period;
        }

        $found = array_values(array_filter(
            $versions[$type.'|'.$code] ?? [],
            static fn (array $version): bool => $version['period']->contains($period->validFrom),
        ));
        if (count($found) !== 1) {
            return 'level_not_found';
        }

        $comune = self::istatCode($values['comune'] ?? '');
        if ($comune === null || ! array_key_exists($comune, $catalogCodes)) {
            return 'comune_unknown';
        }

        if (! $found[0]['period']->covers($period)) {
            return 'outside_level_validity';
        }

        return ['level_id' => $found[0]['id'], 'type' => $type, 'comune_code' => $comune, 'valid_from' => $period->validFrom, 'valid_to' => $period->validTo];
    }

    /**
     * Sei cifre; quattro o cinque si completano con lo zero che un foglio di calcolo toglie (`28060` -> `028060`),
     * come fa l'import dei contatti. Qualunque altra cosa non e' un codice ISTAT.
     */
    private static function istatCode(string $raw): ?string
    {
        $code = trim($raw);
        if (preg_match('/\A\d{4,5}\z/', $code) === 1) {
            $code = str_pad($code, 6, '0', STR_PAD_LEFT);
        }

        return preg_match('/\A\d{6}\z/', $code) === 1 ? $code : null;
    }

    private static function period(string $from, string $to): ValidityPeriod|string
    {
        if (! ValidityPeriod::isDate($from)) {
            return 'valid_from_invalid';
        }

        if ($to !== '' && (! ValidityPeriod::isDate($to) || $to < $from)) {
            return 'valid_to_invalid';
        }

        return new ValidityPeriod($from, $to === '' ? null : $to);
    }

    /**
     * @param  array<string, ValidityPeriod>  $others  chiave => periodo
     */
    private static function overlapsOther(array $others, string $selfKey, ValidityPeriod $period): bool
    {
        foreach ($others as $key => $other) {
            if ($key !== $selfKey && $other->overlaps($period)) {
                return true;
            }
        }

        return false;
    }

    private static function levelKey(string $type, string $code, string $from): string
    {
        return $type.'|'.$code.'|'.$from;
    }

    private static function memberKey(int $levelId, string $comune, string $from): string
    {
        return $levelId.'|'.$comune.'|'.$from;
    }
}
